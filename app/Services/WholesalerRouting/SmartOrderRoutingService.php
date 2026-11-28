<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting;

use App\Data\WholesalerRouting\WholesalerOrderPayload;
use App\Jobs\WholesalerRouting\DispatchResellerWebhookJob;
use App\Models\Reseller;
use App\Models\WholesalerRouting\OrderRouting;
use App\Models\WholesalerRouting\RoutedOrder;
use App\Models\WholesalerRouting\RoutedOrderItem;
use App\Models\WholesalerRouting\Wholesaler;
use App\Models\WholesalerRouting\WholesalerProduct;
use App\Services\WholesalerRouting\Adapters\WholesalerAdapterManager;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class SmartOrderRoutingService
{
    public function __construct(
        private readonly WholesalerAdapterManager $adapters,
        private readonly StockLedgerService $ledger,
        private readonly ResellerPricingService $pricing,
        private readonly WholesalerHealthService $health,
    ) {
    }

    public function route(RoutedOrder $order, bool $ignoreSlippage = false): RoutedOrder
    {
        $order->loadMissing(['reseller', 'items.masterProduct']);
        $reseller = $order->reseller;

        $order->forceFill([
            'status' => RoutedOrder::STATUS_ROUTING,
            'failure_reason' => null,
        ])->save();

        $allFulfilled = true;
        $anyFulfilled = false;
        $reviewRequired = false;
        $totalWholesaleCost = (float) $order->total_wholesale_cost;
        $firstTracking = $order->tracking_number;
        $firstCarrier = $order->carrier;
        $failureReasons = [];

        foreach ($order->items as $item) {
            $remaining = max(0, (int) $item->quantity - (int) $item->fulfilled_quantity);
            if ($remaining === 0) {
                $anyFulfilled = true;
                continue;
            }

            $outcome = $this->routeItem($order, $item, $reseller, $remaining, $ignoreSlippage);

            $totalWholesaleCost += $outcome['cost'];
            if ($outcome['tracking'] && ! $firstTracking) {
                $firstTracking = $outcome['tracking'];
            }
            if ($outcome['carrier'] && ! $firstCarrier) {
                $firstCarrier = $outcome['carrier'];
            }
            if ($outcome['fulfilled'] > 0) {
                $anyFulfilled = true;
            }
            if ($outcome['fulfilled'] < $remaining) {
                $allFulfilled = false;
            }
            if ($outcome['review_required']) {
                $reviewRequired = true;
            }
            if ($outcome['reason']) {
                $failureReasons[] = "{$item->master_sku}: {$outcome['reason']}";
            }
        }

        $successfulWholesalers = OrderRouting::query()
            ->where('routed_order_id', $order->id)
            ->where('status', OrderRouting::STATUS_SUCCESS)
            ->distinct('wholesaler_id')
            ->count('wholesaler_id');

        $finalStatus = match (true) {
            $reviewRequired && ! $anyFulfilled => RoutedOrder::STATUS_REVIEW_REQUIRED,
            $allFulfilled && $anyFulfilled => RoutedOrder::STATUS_PLACED,
            $anyFulfilled => RoutedOrder::STATUS_PARTIALLY_PLACED,
            default => RoutedOrder::STATUS_FAILED,
        };

        $order->forceFill([
            'status' => $finalStatus,
            'total_wholesale_cost' => round($totalWholesaleCost, 2),
            'tracking_number' => $firstTracking,
            'carrier' => $firstCarrier,
            'is_split' => $successfulWholesalers > 1,
            'failure_reason' => $failureReasons !== [] ? implode(' | ', $failureReasons) : null,
        ])->save();

        if (! empty($reseller?->webhook_url)) {
            DispatchResellerWebhookJob::dispatch($order->id);
        }

        return $order->fresh(['items', 'routings.wholesaler']);
    }

    /**
     * @return array{fulfilled: int, cost: float, tracking: ?string, carrier: ?string, review_required: bool, reason: ?string}
     */
    private function routeItem(
        RoutedOrder $order,
        RoutedOrderItem $item,
        Reseller $reseller,
        int $neededQty,
        bool $ignoreSlippage,
    ): array {
        $candidates = $this->rankedCandidates($item->master_product_id);
        if ($candidates->isEmpty()) {
            return [
                'fulfilled' => 0,
                'cost' => 0.0,
                'tracking' => null,
                'carrier' => null,
                'review_required' => false,
                'reason' => 'No active wholesaler with stock available.',
            ];
        }

        $attemptNo = (int) OrderRouting::query()->where('routed_order_item_id', $item->id)->max('attempt_number');
        $slippageBlocked = false;

        // Pass 1: Single-wholesaler fulfillment (stock >= neededQty), with automatic failover
        $singleCandidates = $candidates->filter(fn (WholesalerProduct $wp) => (int) $wp->current_stock >= $neededQty);
        foreach ($singleCandidates as $candidate) {
            if (! $ignoreSlippage && $this->pricing->exceedsSlippage($reseller, (float) $item->quoted_wholesale_price, (float) $candidate->wholesale_price)) {
                $slippageBlocked = true;
                OrderRouting::create([
                    'routed_order_id' => $order->id,
                    'routed_order_item_id' => $item->id,
                    'wholesaler_id' => $candidate->wholesaler_id,
                    'wholesaler_product_id' => $candidate->id,
                    'attempt_number' => ++$attemptNo,
                    'allocated_quantity' => $neededQty,
                    'actual_unit_cost' => (float) $candidate->wholesale_price,
                    'status' => OrderRouting::STATUS_FAILED,
                    'error_code' => 'SLIPPAGE_EXCEEDED',
                    'response_payload' => [
                        'quoted' => (float) $item->quoted_wholesale_price,
                        'live' => (float) $candidate->wholesale_price,
                        'slippage_pct' => $this->pricing->slippagePercent((float) $item->quoted_wholesale_price, (float) $candidate->wholesale_price),
                    ],
                ]);
                continue;
            }

            $placed = $this->attemptPlacement($order, $item, $candidate, $neededQty, ++$attemptNo);
            if ($placed['success']) {
                $item->increment('fulfilled_quantity', $neededQty);

                return [
                    'fulfilled' => $neededQty,
                    'cost' => $placed['cost'],
                    'tracking' => $placed['tracking'],
                    'carrier' => $placed['carrier'],
                    'review_required' => false,
                    'reason' => null,
                ];
            }
        }

        // Pass 2: Split-order fulfillment when split_allowed = true
        if ($reseller->split_allowed) {
            $remaining = $neededQty;
            $fulfilled = 0;
            $totalCost = 0.0;
            $tracking = null;
            $carrier = null;

            foreach ($candidates as $candidate) {
                if ($remaining <= 0) {
                    break;
                }

                $freshStock = (int) WholesalerProduct::query()->whereKey($candidate->id)->value('current_stock');
                if ($freshStock <= 0) {
                    continue;
                }

                if (! $ignoreSlippage && $this->pricing->exceedsSlippage($reseller, (float) $item->quoted_wholesale_price, (float) $candidate->wholesale_price)) {
                    $slippageBlocked = true;
                    continue;
                }

                $alloc = min($remaining, $freshStock);
                $placed = $this->attemptPlacement($order, $item, $candidate, $alloc, ++$attemptNo);
                if ($placed['success']) {
                    $fulfilled += $alloc;
                    $remaining -= $alloc;
                    $totalCost += $placed['cost'];
                    $tracking ??= $placed['tracking'];
                    $carrier ??= $placed['carrier'];
                    $item->increment('fulfilled_quantity', $alloc);
                }
            }

            if ($fulfilled > 0) {
                return [
                    'fulfilled' => $fulfilled,
                    'cost' => $totalCost,
                    'tracking' => $tracking,
                    'carrier' => $carrier,
                    'review_required' => false,
                    'reason' => $remaining > 0 ? "Only {$fulfilled}/{$neededQty} units fulfilled across split wholesalers." : null,
                ];
            }
        }

        if ($slippageBlocked) {
            return [
                'fulfilled' => 0,
                'cost' => 0.0,
                'tracking' => null,
                'carrier' => null,
                'review_required' => true,
                'reason' => 'Wholesale cost increase exceeded max_slippage_percent threshold; held for review.',
            ];
        }

        return [
            'fulfilled' => 0,
            'cost' => 0.0,
            'tracking' => null,
            'carrier' => null,
            'review_required' => false,
            'reason' => 'All eligible wholesalers failed or lacked stock.',
        ];
    }

    /**
     * Ranks active wholesaler listings:
     * Healthy wholesalers first -> Rule 1: Highest stock DESC -> Rule 2: Lowest cost ASC -> Rule 3: Priority/Health DESC
     *
     * @return Collection<int, WholesalerProduct>
     */
    public function rankedCandidates(string $masterProductId): Collection
    {
        $staleHours = (int) config('wholesaler-routing.routing.stale_stock_hours', 24);

        $rows = WholesalerProduct::query()
            ->with('wholesaler')
            ->where('master_product_id', $masterProductId)
            ->where('is_active', true)
            ->where('current_stock', '>', 0)
            ->whereHas('wholesaler', function ($q) use ($staleHours) {
                $q->where('status', Wholesaler::STATUS_ACTIVE)
                    ->whereNull('deleted_at')
                    ->where(function ($sub) use ($staleHours) {
                        $sub->where('adapter_driver', 'internal_warehouse')
                            ->orWhereNull('last_synced_at')
                            ->orWhere('last_synced_at', '>=', now()->subHours($staleHours));
                    });
            })
            ->get();

        return $rows->sort(function (WholesalerProduct $a, WholesalerProduct $b): int {
            $penA = $this->health->isPenalized($a->wholesaler) ? 1 : 0;
            $penB = $this->health->isPenalized($b->wholesaler) ? 1 : 0;
            if ($penA !== $penB) {
                return $penA <=> $penB;
            }

            // Rule 1: Highest current_stock first
            if ((int) $a->current_stock !== (int) $b->current_stock) {
                return (int) $b->current_stock <=> (int) $a->current_stock;
            }

            // Rule 2: Lowest wholesale_price tie-breaker
            if ((float) $a->wholesale_price !== (float) $b->wholesale_price) {
                return (float) $a->wholesale_price <=> (float) $b->wholesale_price;
            }

            // Rule 3: Higher priority_score & health_score
            $scoreA = (int) $a->wholesaler->priority_score + (float) $a->wholesaler->health_score;
            $scoreB = (int) $b->wholesaler->priority_score + (float) $b->wholesaler->health_score;

            return $scoreB <=> $scoreA;
        })->values();
    }

    /**
     * Pessimistic FOR UPDATE lock + reserve BEFORE external HTTP call,
     * followed by commit on success or release + health penalty on failure.
     *
     * @return array{success: bool, cost: float, tracking: ?string, carrier: ?string}
     */
    private function attemptPlacement(
        RoutedOrder $order,
        RoutedOrderItem $item,
        WholesalerProduct $candidate,
        int $quantity,
        int $attemptNumber,
    ): array {
        $reserved = false;
        $liveUnitCost = (float) $candidate->wholesale_price;

        try {
            DB::transaction(function () use ($candidate, $quantity, $order, &$reserved, &$liveUnitCost): void {
                $locked = WholesalerProduct::query()
                    ->whereKey($candidate->id)
                    ->where('is_active', true)
                    ->where('current_stock', '>=', $quantity)
                    ->lockForUpdate()
                    ->first();

                if (! $locked) {
                    return;
                }

                $liveUnitCost = (float) $locked->wholesale_price;
                $this->ledger->reserveLocked($locked, $quantity, $order->id);
                $reserved = true;
            });
        } catch (Throwable) {
            $reserved = false;
        }

        if (! $reserved) {
            OrderRouting::create([
                'routed_order_id' => $order->id,
                'routed_order_item_id' => $item->id,
                'wholesaler_id' => $candidate->wholesaler_id,
                'wholesaler_product_id' => $candidate->id,
                'attempt_number' => $attemptNumber,
                'allocated_quantity' => $quantity,
                'actual_unit_cost' => $liveUnitCost,
                'status' => OrderRouting::STATUS_FAILED,
                'error_code' => 'LOCK_OUT_OF_STOCK',
                'response_payload' => ['message' => 'Stock depleted under concurrent lock before placement.'],
            ]);

            return ['success' => false, 'cost' => 0.0, 'tracking' => null, 'carrier' => null];
        }

        $adapter = $this->adapters->resolve($candidate->wholesaler);
        $result = $adapter->placeOrder($candidate->wholesaler, new WholesalerOrderPayload(
            routedOrderId: $order->id,
            resellerOrderId: $order->reseller_order_id,
            wholesalerSku: $candidate->wholesaler_sku,
            quantity: $quantity,
            expectedUnitCost: $liveUnitCost,
            shippingAddress: $order->shipping_address ?? [],
            metadata: $candidate->raw_metadata ?? [],
        ));

        OrderRouting::create([
            'routed_order_id' => $order->id,
            'routed_order_item_id' => $item->id,
            'wholesaler_id' => $candidate->wholesaler_id,
            'wholesaler_product_id' => $candidate->id,
            'wholesaler_order_id' => $result->wholesalerOrderId ?: null,
            'attempt_number' => $attemptNumber,
            'allocated_quantity' => $quantity,
            'actual_unit_cost' => $liveUnitCost,
            'status' => $result->success ? OrderRouting::STATUS_SUCCESS : OrderRouting::STATUS_FAILED,
            'error_code' => $result->errorCode,
            'response_payload' => $result->rawResponse,
            'latency_ms' => $result->latencyMs,
        ]);

        if ($result->success) {
            $this->ledger->commitReservation($candidate->id, $quantity, $order->id);
            $this->health->recordSuccess($candidate->wholesaler_id);

            return [
                'success' => true,
                'cost' => round($liveUnitCost * $quantity, 2),
                'tracking' => $result->trackingNumber,
                'carrier' => $result->carrier,
            ];
        }

        $this->ledger->releaseReservation(
            $candidate->id,
            $quantity,
            $order->id,
            "Wholesaler attempt #{$attemptNumber} failed ({$result->errorCode})"
        );
        $this->health->recordFailure($candidate->wholesaler_id);

        return ['success' => false, 'cost' => 0.0, 'tracking' => null, 'carrier' => null];
    }
}

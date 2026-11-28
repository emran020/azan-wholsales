<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Jobs\WholesalerRouting\ProcessOrderRoutingJob;
use App\Models\Reseller;
use App\Models\WholesalerRouting\MasterProduct;
use App\Models\WholesalerRouting\RoutedOrder;
use App\Models\WholesalerRouting\RoutedOrderItem;
use App\Services\WholesalerRouting\ResellerPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(
        private readonly ResellerPricingService $pricing,
    ) {
    }

    public function store(Request $request): JsonResponse
    {
        /** @var Reseller $reseller */
        $reseller = $request->attributes->get('authenticated_reseller');

        $validated = $request->validate([
            'reseller_order_id' => ['required', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.master_sku' => ['required', 'string', 'max:64'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'shipping_address' => ['required', 'array'],
            'shipping_address.name' => ['required', 'string', 'max:150'],
            'shipping_address.street' => ['required', 'string', 'max:255'],
            'shipping_address.city' => ['required', 'string', 'max:100'],
            'shipping_address.zip' => ['nullable', 'string', 'max:30'],
            'shipping_address.phone' => ['required', 'string', 'max:30'],
        ]);

        // Idempotency check
        $existing = RoutedOrder::query()
            ->where('reseller_id', $reseller->id)
            ->where('reseller_order_id', $validated['reseller_order_id'])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'order_id' => $existing->id,
                'status' => $existing->status,
                'message' => 'Duplicate request matched existing order (idempotent response).',
            ], 200);
        }

        $skus = collect($validated['items'])->pluck('master_sku')->unique()->all();
        $products = MasterProduct::query()
            ->whereIn('master_sku', $skus)
            ->where('is_active', true)
            ->get()
            ->keyBy('master_sku');

        foreach ($validated['items'] as $row) {
            /** @var MasterProduct|null $product */
            $product = $products->get($row['master_sku']);
            if (! $product) {
                return response()->json([
                    'success' => false,
                    'message' => "Master SKU [{$row['master_sku']}] not found or inactive.",
                ], 422);
            }
            if (is_array($reseller->allowed_category_ids) && $reseller->allowed_category_ids !== [] && ! in_array($product->category_id, $reseller->allowed_category_ids, false)) {
                return response()->json([
                    'success' => false,
                    'message' => "Master SKU [{$row['master_sku']}] is not permitted for your account.",
                ], 403);
            }
            if ((int) $product->total_available_stock < (int) $row['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient aggregated stock for SKU [{$row['master_sku']}] (available: {$product->total_available_stock}).",
                ], 409);
            }
        }

        $order = DB::transaction(function () use ($reseller, $validated, $products): RoutedOrder {
            $order = RoutedOrder::create([
                'reseller_id' => $reseller->id,
                'reseller_order_id' => $validated['reseller_order_id'],
                'total_amount' => 0,
                'total_wholesale_cost' => 0,
                'currency' => (string) config('wholesaler-routing.routing.default_currency', 'BDT'),
                'status' => RoutedOrder::STATUS_PENDING,
                'shipping_address' => $validated['shipping_address'],
            ]);

            $grandTotal = 0.0;
            foreach ($validated['items'] as $row) {
                /** @var MasterProduct $product */
                $product = $products->get($row['master_sku']);
                $quote = $this->pricing->resolveQuote($reseller, $product);
                $lineTotal = round($quote['reseller_price'] * (int) $row['quantity'], 2);
                $grandTotal += $lineTotal;

                RoutedOrderItem::create([
                    'routed_order_id' => $order->id,
                    'master_product_id' => $product->id,
                    'master_sku' => $product->master_sku,
                    'quantity' => (int) $row['quantity'],
                    'fulfilled_quantity' => 0,
                    'quoted_wholesale_price' => $quote['base_wholesale_price'],
                    'unit_reseller_price' => $quote['reseller_price'],
                    'line_total' => $lineTotal,
                ]);
            }

            $order->forceFill(['total_amount' => round($grandTotal, 2)])->save();

            return $order;
        });

        ProcessOrderRoutingJob::dispatch($order->id);

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'status' => 'PROCESSING',
            'total_amount' => (float) $order->total_amount,
            'currency' => $order->currency,
            'message' => 'Order accepted and is being routed to the optimal supplier.',
        ], 202);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        /** @var Reseller $reseller */
        $reseller = $request->attributes->get('authenticated_reseller');

        $order = RoutedOrder::query()
            ->with(['items', 'routings.wholesaler:id,name'])
            ->where('id', $id)
            ->where('reseller_id', $reseller->id)
            ->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'reseller_order_id' => $order->reseller_order_id,
            'status' => $order->status,
            'is_split' => $order->is_split,
            'total_amount' => (float) $order->total_amount,
            'currency' => $order->currency,
            'tracking_number' => $order->tracking_number,
            'carrier' => $order->carrier,
            'failure_reason' => $order->failure_reason,
            'items' => $order->items->map(fn (RoutedOrderItem $i) => [
                'master_sku' => $i->master_sku,
                'quantity' => $i->quantity,
                'fulfilled_quantity' => $i->fulfilled_quantity,
                'unit_reseller_price' => (float) $i->unit_reseller_price,
                'line_total' => (float) $i->line_total,
            ])->values(),
            'created_at' => $order->created_at?->toIso8601String(),
        ]);
    }
}

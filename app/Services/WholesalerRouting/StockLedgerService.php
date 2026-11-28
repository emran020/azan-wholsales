<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting;

use App\Models\WholesalerRouting\MasterProduct;
use App\Models\WholesalerRouting\StockMovement;
use App\Models\WholesalerRouting\Wholesaler;
use App\Models\WholesalerRouting\WholesalerProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockLedgerService
{
    public function syncStock(
        WholesalerProduct $wp,
        int $reportedStock,
        ?string $referenceId = null,
        string $referenceType = 'sync_job',
        ?string $notes = null,
    ): StockMovement {
        return DB::transaction(function () use ($wp, $reportedStock, $referenceId, $referenceType, $notes): StockMovement {
            $locked = WholesalerProduct::query()->whereKey($wp->getKey())->lockForUpdate()->firstOrFail();
            $before = (int) $locked->current_stock;
            $after = max(0, $reportedStock - (int) $locked->reserved_stock);
            $delta = $after - $before;

            $locked->forceFill([
                'current_stock' => $after,
                'last_synced_at' => now(),
            ])->save();

            $movement = StockMovement::create([
                'wholesaler_product_id' => $locked->id,
                'movement_type' => StockMovement::TYPE_SYNC_IN,
                'quantity' => $delta,
                'before_stock' => $before,
                'after_stock' => $after,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $notes ?? 'Wholesaler inventory sync',
                'created_by' => Auth::id(),
                'created_at' => now(),
            ]);

            $this->recalculateMasterStock($locked->master_product_id);

            return $movement;
        });
    }

    /**
     * Must be called inside a DB transaction after lockForUpdate() on $wp.
     */
    public function reserveLocked(WholesalerProduct $lockedWp, int $quantity, string $orderId): StockMovement
    {
        if ($quantity <= 0 || $lockedWp->current_stock < $quantity) {
            throw new RuntimeException('Insufficient available stock to reserve.');
        }

        $before = (int) $lockedWp->current_stock;
        $after = $before - $quantity;

        $lockedWp->forceFill([
            'current_stock' => $after,
            'reserved_stock' => (int) $lockedWp->reserved_stock + $quantity,
        ])->save();

        $movement = StockMovement::create([
            'wholesaler_product_id' => $lockedWp->id,
            'movement_type' => StockMovement::TYPE_RESERVED,
            'quantity' => -$quantity,
            'before_stock' => $before,
            'after_stock' => $after,
            'reference_type' => 'routed_order',
            'reference_id' => $orderId,
            'notes' => 'Reserved for smart order routing',
            'created_at' => now(),
        ]);

        $this->recalculateMasterStock($lockedWp->master_product_id);

        return $movement;
    }

    public function commitReservation(string $wholesalerProductId, int $quantity, string $orderId): StockMovement
    {
        return DB::transaction(function () use ($wholesalerProductId, $quantity, $orderId): StockMovement {
            $locked = WholesalerProduct::query()->whereKey($wholesalerProductId)->lockForUpdate()->firstOrFail();
            $current = (int) $locked->current_stock;
            $locked->forceFill([
                'reserved_stock' => max(0, (int) $locked->reserved_stock - $quantity),
            ])->save();

            return StockMovement::create([
                'wholesaler_product_id' => $locked->id,
                'movement_type' => StockMovement::TYPE_COMMITTED,
                'quantity' => 0,
                'before_stock' => $current,
                'after_stock' => $current,
                'reference_type' => 'routed_order',
                'reference_id' => $orderId,
                'notes' => "Order placed with wholesaler ({$quantity} units committed)",
                'created_at' => now(),
            ]);
        });
    }

    public function releaseReservation(string $wholesalerProductId, int $quantity, string $orderId, string $reason = 'Routing failed/cancelled'): StockMovement
    {
        return DB::transaction(function () use ($wholesalerProductId, $quantity, $orderId, $reason): StockMovement {
            $locked = WholesalerProduct::query()->whereKey($wholesalerProductId)->lockForUpdate()->firstOrFail();
            $before = (int) $locked->current_stock;
            $after = $before + $quantity;

            $locked->forceFill([
                'current_stock' => $after,
                'reserved_stock' => max(0, (int) $locked->reserved_stock - $quantity),
            ])->save();

            $movement = StockMovement::create([
                'wholesaler_product_id' => $locked->id,
                'movement_type' => StockMovement::TYPE_RELEASED,
                'quantity' => $quantity,
                'before_stock' => $before,
                'after_stock' => $after,
                'reference_type' => 'routed_order',
                'reference_id' => $orderId,
                'notes' => $reason,
                'created_at' => now(),
            ]);

            $this->recalculateMasterStock($locked->master_product_id);

            return $movement;
        });
    }

    public function manualAudit(WholesalerProduct $wp, int $newStock, string $notes, ?int $userId = null): StockMovement
    {
        return DB::transaction(function () use ($wp, $newStock, $notes, $userId): StockMovement {
            $locked = WholesalerProduct::query()->whereKey($wp->getKey())->lockForUpdate()->firstOrFail();
            $before = (int) $locked->current_stock;
            $after = max(0, $newStock);
            $delta = $after - $before;

            $locked->forceFill(['current_stock' => $after])->save();

            $movement = StockMovement::create([
                'wholesaler_product_id' => $locked->id,
                'movement_type' => StockMovement::TYPE_AUDIT,
                'quantity' => $delta,
                'before_stock' => $before,
                'after_stock' => $after,
                'reference_type' => 'manual_audit',
                'reference_id' => (string) ($userId ?? Auth::id() ?? 'system'),
                'notes' => $notes,
                'created_by' => $userId ?? Auth::id(),
                'created_at' => now(),
            ]);

            $this->recalculateMasterStock($locked->master_product_id);

            return $movement;
        });
    }

    public function recalculateMasterStock(string $masterProductId): void
    {
        $summary = WholesalerProduct::query()
            ->join('wholesalers', 'wholesalers.id', '=', 'wholesaler_products.wholesaler_id')
            ->where('wholesaler_products.master_product_id', $masterProductId)
            ->where('wholesaler_products.is_active', true)
            ->where('wholesalers.status', Wholesaler::STATUS_ACTIVE)
            ->whereNull('wholesalers.deleted_at')
            ->selectRaw('COALESCE(SUM(wholesaler_products.current_stock), 0) as total_stock, MIN(CASE WHEN wholesaler_products.current_stock > 0 THEN wholesaler_products.wholesale_price END) as min_price')
            ->first();

        $updates = [
            'total_available_stock' => (int) ($summary->total_stock ?? 0),
        ];

        if ($summary && $summary->min_price !== null) {
            $updates['base_price'] = (float) $summary->min_price;
        }

        MasterProduct::query()->whereKey($masterProductId)->update($updates);
    }
}

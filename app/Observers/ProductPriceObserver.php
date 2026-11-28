<?php

namespace App\Observers;

use App\Jobs\Daraz\SyncDarazProductJob;
use App\Jobs\Daraz\SyncDarazStockJob;
use App\Models\ProductPrice;
use EurasiaCore\Models\Daraz\DarazProductMapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductPriceObserver
{
    /**
     * Handle the ProductPrice "created" event.
     * Note: ProductController::update() replaces prices via forcedelete() + createMany(),
     * so we sync Warehouse 1 price & stock to Daraz on create when a mapping exists.
     */
    public function created(ProductPrice $productPrice): void
    {
        $syncPrice = ((int) $productPrice->warehouse_id === 1);
        $this->dispatchDarazSync((int) $productPrice->product_id, null, true, $syncPrice);
    }

    /**
     * Handle the ProductPrice "updated" event.
     */
    public function updated(ProductPrice $productPrice): void
    {
        // Daraz stock sync across ALL warehouses; price sync from Warehouse 1 (price_2 / offer_price_2)
        $qtyChanged   = $productPrice->wasChanged('quantity');
        $priceChanged = ((int) $productPrice->warehouse_id === 1) && $productPrice->wasChanged(['price_2', 'offer_price_2']);

        if ($qtyChanged || $priceChanged) {
            $this->dispatchDarazSync(
                (int) $productPrice->product_id,
                null,
                $qtyChanged,
                $priceChanged
            );
        }

        if (!$productPrice->wasChanged('quantity')) {
            return;
        }

        $oldQuantity = $productPrice->getOriginal('quantity');
        $newQuantity = $productPrice->quantity;

        if ($oldQuantity == $newQuantity) {
            return;
        }

        $totalQuantity = $productPrice->product
            ->productPrices()
            ->sum('quantity');

        $action = $newQuantity > $oldQuantity ? 'increment' : 'decrement';
        $type   = $newQuantity > $oldQuantity ? 'purchase' : 'sale';

        if (($oldQuantity <= 5 && $totalQuantity > 5) || ($oldQuantity > 5 && $totalQuantity <= 5) || ($newQuantity < 5 && $action === 'decrement') || ($type === 'purchase')) {
            $product = $productPrice->product;
            DB::table('stock_notifications')->insert([
                'product_id'     => $product->id,
                'sku'            => $product->sku,
                'name'           => $product->name ?? '',
                'price'          => $product->wholesale_price,
                'old_quantity'   => $oldQuantity,
                'stock_quantity' => $totalQuantity,
                'type'           => $type,
                'action'         => $action,
                'created_at'     => now(),
            ]);
        }
    }

    /**
     * Handle the ProductPrice "deleted" event.
     */
    public function deleted(ProductPrice $productPrice): void
    {
        //
    }

    /**
     * Handle the ProductPrice "restored" event.
     */
    public function restored(ProductPrice $productPrice): void
    {
        //
    }

    /**
     * Handle the ProductPrice "force deleted" event.
     */
    public function forceDeleted(ProductPrice $productPrice): void
    {
        //
    }

    /**
     * Safely dispatch queued Daraz stock and/or price sync jobs if product is mapped.
     */
    private function dispatchDarazSync(int $productId, ?int $newQuantity, bool $syncStock, bool $syncPrice): void
    {
        try {
            if (!DarazProductMapping::where('product_id', $productId)->exists()) {
                return;
            }

            if ($syncStock) {
                SyncDarazStockJob::dispatch($productId, $newQuantity)->afterCommit();
            }

            if ($syncPrice) {
                SyncDarazProductJob::dispatch($productId, true)->afterCommit();
            }
        } catch (\Throwable $e) {
            Log::warning('Daraz price/stock observer dispatch failed', [
                'product_id' => $productId,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}

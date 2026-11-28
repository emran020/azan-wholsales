<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\Daraz\SyncDarazProductJob;
use App\Models\Product;
use EurasiaCore\Models\Daraz\DarazProductMapping;
use Illuminate\Support\Facades\Log;

class ProductObserver
{
    /**
     * Product columns whose change should trigger a Daraz product sync.
     */
    private const DARAZ_WATCHED_COLUMNS = [
        'name',
        'description',
        'short_description',
        'status_2',
        'weight',
        'brand_id',
        'product_type',
        'wholesale_price',
    ];

    public function updated(Product $product): void
    {
        if (!$product->wasChanged(self::DARAZ_WATCHED_COLUMNS)) {
            return;
        }

        try {
            if (!DarazProductMapping::where('product_id', $product->id)->exists()) {
                return;
            }

            SyncDarazProductJob::dispatch((int) $product->id, false)->afterCommit();
        } catch (\Throwable $e) {
            Log::warning('Daraz product observer dispatch failed', [
                'product_id' => $product->id,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}

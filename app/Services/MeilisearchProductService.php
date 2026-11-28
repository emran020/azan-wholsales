<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class MeilisearchProductService
{
    private const INDEX_NAME = 'products';

    public function indexProduct(Product $product): void
    {
        try {
            $host = rtrim((string) config('scout.meilisearch.host'), '/');

            if ($host !== '') {
                $key = config('scout.meilisearch.key');

                $response = Http::withHeaders(['Authorization' => 'Bearer ' . $key])
                    ->timeout(10)
                    ->post($host . '/indexes/' . self::INDEX_NAME . '/documents', [
                        $this->buildDocument($product),
                    ]);

                if ($response->failed()) {
                    Log::warning('Meilisearch indexing failed for product ' . $product->id . ': ' . $response->status());
                } else {
                    $taskUid = $response->json('taskUid');
                    if ($taskUid !== null) {
                        $this->waitForTask($host, (string) $key, (int) $taskUid);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Meilisearch indexing failed for product ' . $product->id . ': ' . $e->getMessage());
        } finally {
            $this->clearSearchCache();
        }
    }

    public function deleteProduct(int $productId): void
    {
        try {
            $host = rtrim((string) config('scout.meilisearch.host'), '/');

            if ($host !== '') {
                $key = config('scout.meilisearch.key');

                $response = Http::withHeaders(['Authorization' => 'Bearer ' . $key])
                    ->timeout(10)
                    ->delete($host . '/indexes/' . self::INDEX_NAME . '/documents/' . $productId);

                if ($response->failed()) {
                    Log::warning('Meilisearch delete failed for product ' . $productId . ': ' . $response->status());
                } else {
                    $taskUid = $response->json('taskUid');
                    if ($taskUid !== null) {
                        $this->waitForTask($host, (string) $key, (int) $taskUid);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Meilisearch delete failed for product ' . $productId . ': ' . $e->getMessage());
        } finally {
            $this->clearSearchCache();
        }
    }

    private function waitForTask(string $host, string $key, int $taskUid): void
    {
        try {
            for ($i = 0; $i < 20; $i++) {
                $taskResponse = Http::withHeaders(['Authorization' => 'Bearer ' . $key])
                    ->timeout(2)
                    ->get($host . '/tasks/' . $taskUid);

                if (!$taskResponse->successful()) {
                    break;
                }

                $status = $taskResponse->json('status');
                if (in_array($status, ['succeeded', 'failed', 'canceled'], true)) {
                    break;
                }

                usleep(25000); // 25ms
            }
        } catch (\Throwable $e) {
            // Non-blocking fallback
        }
    }

    public function clearSearchCache(): void
    {
        foreach (['cache', 'default'] as $connection) {
            try {
                $redis = Redis::connection($connection);
                $keys = $redis->keys('*product-search-data*');
                if (!empty($keys)) {
                    $redis->del($keys);
                }
            } catch (\Throwable $e) {
                Log::warning("Failed clearing search cache on redis connection {$connection}: " . $e->getMessage());
            }
        }
    }

    private function buildDocument(Product $product): array
    {
        $product->load('brand', 'categories', 'generic');

        $priceRecord = ProductPrice::where('product_id', $product->id)
            ->where('warehouse_id', 1)
            ->first();

        $warehouseQuantity = ProductPrice::where('product_id', $product->id)
            ->where('warehouse_id', 1)
            ->sum('quantity');

        $today = Carbon::today()->toDateString();
        $price = $priceRecord?->price ?? 0;
        $offerPrice = 0;

        if (
            $priceRecord
            && $priceRecord->offer_price > 0
            && $priceRecord->offer_start_date <= $today
            && $priceRecord->offer_end_date >= $today
        ) {
            $offerPrice = $priceRecord->offer_price;
        }

        $brand = $product->brand;
        $generic = $product->generic;

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku ?? '',
            'brand_id' => $product->brand_id,
            'brand_name' => $brand?->brand_name ?? '',
            'generic_id' => $product->generic_id,
            'generic_name' => $generic?->name ?? '',
            'product_type' => (int) $product->product_type,
            'group_display_type' => (int) ($product->group_display_type ?? 0),
            'status' => (int) $product->status,
            'status_2' => (int) ($product->status_2 ?? 0),
            'short_description' => $product->short_description ?? '',
            'meta_title' => $product->meta_title ?? '',
            'meta_keyword' => $product->meta_keyword ?? '',
            'meta_description' => $product->meta_description ?? '',
            'in_stock' => $warehouseQuantity > 0,
            'warehouse_quantity' => (int) $warehouseQuantity,
            'price' => (float) $price,
            'offer_price' => (float) $offerPrice,
            'category_ids' => $product->categories->pluck('id')->values()->toArray(),
            'category_names' => $product->categories->pluck('name')->filter()->values()->toArray(),
        ];
    }
}

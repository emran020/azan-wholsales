<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting\Adapters;

use App\Contracts\WholesalerRouting\WholesalerAdapterInterface;
use App\Data\WholesalerRouting\WholesalerCatalogItemData;
use App\Data\WholesalerRouting\WholesalerOrderPayload;
use App\Data\WholesalerRouting\WholesalerOrderResult;
use App\Data\WholesalerRouting\WholesalerStatusResult;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\WholesalerRouting\Wholesaler;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Exposes satronga.com's own local warehouses (products + product_prices)
 * as a native wholesaler inside the Multi-Wholesaler Smart Routing Engine.
 */
class InternalWarehouseAdapter implements WholesalerAdapterInterface
{
    public function fetchCatalog(Wholesaler $wholesaler, ?CarbonInterface $updatedSince = null): iterable
    {
        $warehouseId = (int) ($wholesaler->warehouse_id ?: 1);

        $rows = ProductPrice::query()
            ->join('products', 'products.id', '=', 'product_prices.product_id')
            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
            ->where('product_prices.warehouse_id', $warehouseId)
            ->where('products.status', 1)
            ->whereNull('products.deleted_at')
            ->whereNull('product_prices.deleted_at')
            ->when($updatedSince !== null, fn ($q) => $q->where('product_prices.updated_at', '>=', $updatedSince))
            ->select([
                'products.id as product_id',
                'products.sku',
                'products.name',
                'products.description',
                'products.brand_id',
                'brands.name as brand_name',
                'products.cost_price',
                'product_prices.price',
                'product_prices.wholesale_price',
                'product_prices.quantity',
            ])
            ->cursor();

        foreach ($rows as $row) {
            if (empty($row->sku)) {
                continue;
            }

            $price = (float) ($row->wholesale_price ?: $row->cost_price ?: $row->price ?: 0);

            yield new WholesalerCatalogItemData(
                wholesalerSku: (string) $row->sku,
                title: (string) $row->name,
                wholesalePrice: $price,
                currentStock: max(0, (int) $row->quantity),
                brandName: $row->brand_name ? (string) $row->brand_name : null,
                brandId: $row->brand_id ? (int) $row->brand_id : null,
                description: $row->description ? (string) $row->description : null,
                localProductId: (int) $row->product_id,
                rawMetadata: ['warehouse_id' => $warehouseId, 'source' => 'internal_warehouse'],
            );
        }
    }

    public function fetchStock(Wholesaler $wholesaler, array $wholesalerSkus): array
    {
        $warehouseId = (int) ($wholesaler->warehouse_id ?: 1);

        $rows = ProductPrice::query()
            ->join('products', 'products.id', '=', 'product_prices.product_id')
            ->where('product_prices.warehouse_id', $warehouseId)
            ->whereIn('products.sku', $wholesalerSkus)
            ->select('products.sku', 'product_prices.quantity', 'product_prices.wholesale_price', 'products.cost_price')
            ->get();

        $out = [];
        foreach ($rows as $row) {
            $out[$row->sku] = [
                'stock' => max(0, (int) $row->quantity),
                'price' => (float) ($row->wholesale_price ?: $row->cost_price ?: 0),
            ];
        }

        return $out;
    }

    public function placeOrder(Wholesaler $wholesaler, WholesalerOrderPayload $payload): WholesalerOrderResult
    {
        $start = microtime(true);
        $warehouseId = (int) ($wholesaler->warehouse_id ?: 1);

        try {
            $result = DB::transaction(function () use ($warehouseId, $payload): array {
                $product = Product::query()->where('sku', $payload->wholesalerSku)->first();
                if (! $product) {
                    return ['ok' => false, 'code' => 'SKU_NOT_FOUND', 'message' => 'Local product SKU not found.'];
                }

                $priceRow = ProductPrice::query()
                    ->where('product_id', $product->id)
                    ->where('warehouse_id', $warehouseId)
                    ->lockForUpdate()
                    ->first();

                if (! $priceRow || (int) $priceRow->quantity < $payload->quantity) {
                    return ['ok' => false, 'code' => 'OUT_OF_STOCK', 'message' => 'Insufficient local warehouse stock.'];
                }

                $priceRow->decrement('quantity', $payload->quantity);

                $internalOrderNo = 'STR-INT-'.strtoupper(Str::random(8));

                return [
                    'ok' => true,
                    'order_id' => $internalOrderNo,
                    'warehouse_id' => $warehouseId,
                ];
            });

            $latency = (int) round((microtime(true) - $start) * 1000);

            if (! $result['ok']) {
                return new WholesalerOrderResult(
                    success: false,
                    errorCode: $result['code'],
                    errorMessage: $result['message'],
                    httpStatus: 409,
                    latencyMs: $latency,
                    rawResponse: $result,
                );
            }

            return new WholesalerOrderResult(
                success: true,
                wholesalerOrderId: $result['order_id'],
                carrier: 'Satronga Internal',
                httpStatus: 200,
                latencyMs: $latency,
                rawResponse: $result,
            );
        } catch (\Throwable $e) {
            return new WholesalerOrderResult(
                success: false,
                errorCode: 'INTERNAL_ERROR',
                errorMessage: $e->getMessage(),
                httpStatus: 500,
                latencyMs: (int) round((microtime(true) - $start) * 1000),
                rawResponse: ['exception' => $e->getMessage()],
            );
        }
    }

    public function fetchOrderStatus(Wholesaler $wholesaler, string $wholesalerOrderId): WholesalerStatusResult
    {
        return new WholesalerStatusResult(found: true, status: 'PLACED', carrier: 'Satronga Internal');
    }

    public function cancelOrder(Wholesaler $wholesaler, string $wholesalerOrderId): bool
    {
        return true;
    }

    public function verifyWebhook(Wholesaler $wholesaler, Request $request): bool
    {
        return true;
    }

    public function parseWebhook(Wholesaler $wholesaler, Request $request): array
    {
        return [];
    }
}

<?php

namespace App\Services\Product;

use App\Services\StockHistoryService;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductService
{
    public function getProductWithWarehouse($productId, $warehouseId)
    {
        $product = Product::with([
                    'productPrice' => function ($q) use ($warehouseId) {
                        $q->where('warehouse_id', $warehouseId)
                            ->whereNull('deleted_at');
                    }
                ])->findOrFail($productId);

        return [
            'product_id'     => $product->id,
            'name'           => $product->name,
            'sku'            => $product->sku ?? null,
            'quantity'       => $product->productPrice->quantity,
            'price'          => optional($product->productPrice)->price2,
            'product'        => $product,
        ];
    }

    function updateStockAndGetInfo($productId, $warehouseId, $qty, $operation)
    {
        $product = Product::with([
            'productPrice' => function ($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId)
                ->whereNull('deleted_at');
            }
        ])->findOrFail($productId);

        $price = $product->productPrice;

        $previousQuantity = $price->quantity;
        $absQty = abs($qty);

        if ($operation === 'increment') {
            $price->quantity += $absQty;
        } else {
            $price->quantity -= $absQty;
        }

        $price->save();
        $currentQuantity = $price->quantity;

        return [
            'previous_quantity' => $previousQuantity,
            'current_quantity'  => $currentQuantity,
            'product_id'     => $product->id,
            'name'           => $product->name,
            'sku'            => $product->sku ?? null,
            'quantity'       => $product->productPrice->quantity,
            'price'          => optional($product->productPrice)->price2,
            'product' => $product,
        ];
    }

    private function processProductStock(
        ProductService $productService,
                       $orderId,
                       $productId,
                       $warehouseId,
                       $quantity,
                       $operation,
                       $costPrice
    ) {
        $data = $productService->updateStockAndGetInfo(
            $productId,
            $warehouseId,
            $quantity,
            $operation
        );

        $this->logStockHistory(
            $orderId,
            $productId,
            $warehouseId,
            $quantity,
            $data,
            $costPrice
        );
    }

    public function buildPayload(array $data)
    {
        return [
            "product_id"       => $data['product_id'],
            "sku"              => $data['sku'],
            "supplier"         => 'AzanWholeSale',
            "name"             => $data['name'],
            "price"            => $data['price'],
            "wholesale_price"  => $data['wholesale_price'] ?? null,
            "stock"            => $data['quantity'],
        ];
    }

    public function pushApiUpdates($warehouseId, $data, $payload)
    {
        if ($warehouseId != 1) {
            return;
        }
    }

    public function logStockHistory($orderId, $productId, $warehouseId, $quantity, $data, $costPrice, $note = null)
    {
        $historyData = [
            'reference_id'      => $orderId,
            'reference_type'    => 'sale',
            'action'            => 'update',
            'warehouse_id'      => $warehouseId,
            'product_id'        => $productId,
            'user_id'           => Auth::id(),
            'sku'               => $data['sku'],
            'old_cost_price'    => $data['product']->cost_price,
            'cost_price'        => convertToInt($costPrice),
            'change_quantity'   => $quantity,
            'old_quantity'      => $data['previous_quantity'],
            'current_quantity'  => $data['current_quantity'],
            'note'              => $note ?? "Stock change for product #{$productId}",
        ];

        StockHistoryService::log($historyData);
    }
}


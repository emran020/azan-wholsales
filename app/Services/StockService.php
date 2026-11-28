<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class StockService
{
    public static function buildProductData($productId, $quantity): array
    {
        $product = Product::withSum('productPrices as total_quantity', 'quantity')
                    ->where('id', $productId)
                    ->first();

        $totalQuantity = (int) $product->total_quantity + $quantity;

        DB::table('stock_notifications')->insert([
            'product_id' => $productId,
            'sku' => $product->sku,
            "name" => $product->name ?? '',
            'price' => $product->wholesale_price,
            'old_quantity' => $product->total_quantity,
            'stock_quantity' => $totalQuantity,
            'type' => 'purchase',
            'action' => 'increment',
            'created_at' => now(),
        ]);

        return [
            'product_id'       => $productId,
            'sku'              => $product->sku ?? '',
            'stock'            => $totalQuantity ?? 0,
        ];
    }
}

<?php

// app/Services/ApiService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\ProductPrice;

class ApiProductUpdateService
{
    public function updateProduct(Product $product, string $reason)
    {
        // Get the latest/default price (depends on your logic)
        $price = optional($product->productPrices()->latest('id')->first())->price ?? 0;

        $payload = [
            'product_id'      => $product->id,
            'name'            => $product->name,
            'slug'            => $product->slug,
            'wholesale_price' => $product->wholesale_price,
            'price'           => $price,
            'reason'          => $reason,
        ];

        $response = Http::post('https://example.com/api/update-product', $payload);

        if ($response->failed()) {
            \Log::error('Product API update failed', [
                'product_id' => $product->id,
                'reason'     => $reason,
                'response'   => $response->body(),
            ]);
        }
    }

    public function updateStock(ProductPrice $productPrice, string $reason)
    {
        $payload = [
            'product_id' => $productPrice->product_id,
            'quantity'   => $productPrice->quantity,
            'reason'     => $reason,
        ];

        $response = Http::post('https://example.com/api/update-stock', $payload);

        if ($response->failed()) {
            \Log::error('Stock API update failed', [
                'product_id' => $productPrice->product_id,
                'reason'     => $reason,
                'response'   => $response->body(),
            ]);
        }
    }
}

<?php

namespace App\Services;

use App\Models\ProductPrice;
use Illuminate\Support\Facades\Http;

class ApiProductPriceUpdateService
{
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

        return $response->json();
    }
}

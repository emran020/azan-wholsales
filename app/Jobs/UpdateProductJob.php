<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Services\ApiProductUpdateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $productId;
    public $reason;

    public function __construct(int $productId, string $reason)
    {
        $this->productId = $productId;
        $this->reason = $reason;
    }

    public function handle(ApiProductUpdateService $api)
    {
        $product = Product::with('productPrices')->where('warehouse_id', 1)->find($this->productId);
        if ($product) {
            $api->updateProduct($product, $this->reason);
        }
    }
}

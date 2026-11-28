<?php

namespace App\Jobs;

use App\Services\kireibdApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class KireibdProductUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $productData;

    /**
     * Create a new job instance.
     */
    public function __construct($productData)
    {
        $this->productData = $productData;
    }

    public function handle(): void
    {
        $kireiBdApiService = new kireibdApiService();
        $kireiBdApiService->updateProduct($this->productData);
    }
}

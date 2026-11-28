<?php

namespace App\Jobs;

use App\Models\ResellerData\ResellerStoresInfo;
use App\Services\RokomariApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Psr\SimpleCache\InvalidArgumentException;

class RokomariProductUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $productData;
    protected $type;
    protected $domain;

    /**
     * Create a new job instance.
     */
    public function __construct($type, array $productData, $domain)
    {

        $this->type = $type;
        $this->productData = $productData;
        $this->domain = $domain;
        $this->queue = 'domain_' . $domain;
    }
    /**
     * Execute the job.
     * @throws ConnectionException
     * @throws InvalidArgumentException
     */
    public function handle(): void
    {
        $reseller = ResellerStoresInfo::where('store_name', 'Rokomari')->first();

        $rokomariAPI = new RokomariApiService($reseller);
        $rokomariAPI->updateProductPrice($this->productData);
    }
}

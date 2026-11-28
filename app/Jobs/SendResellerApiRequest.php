<?php

namespace App\Jobs;

use App\Models\ResellerData\ResellerStoresInfo;
use App\Services\ResellerApiService;
use EurasiaCore\Services\Reseller\CalculateWholesalePrice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendResellerApiRequest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;      // retry count
    public $timeout = 30;   // max seconds per job
    public $endPoint;
    public $payload = [];
    public $domain;
    public $queue;

    public function __construct(string $endPoint, array $payload, $domain)
    {
        $this->endPoint    = $endPoint;
        $this->payload = $payload;
        $this->domain = $domain;
        $this->queue = 'domain_' . $domain;
    }

    public function handle(): void
    {
        $resellersStores = ResellerStoresInfo::with('reseller')
            ->where('is_api_enabled', true)
            ->where('status', 1)
            ->whereHas('reseller', function ($query) {
                $query->where('status', 1);
            })
            ->get();

        if (!$resellersStores->isEmpty()) {
            foreach ($resellersStores as $store) {
                $payload = $this->payload;
                if ($this->endPoint === 'update-product') {
                    if ($store->reseller->is_percentage) {
                        $calculatePercentage = new CalculateWholesalePrice();
                        $wholesalePrice = $calculatePercentage->applyPercentage($payload['wholesale_price'],
                            $store->reseller->is_percentage, $store->reseller->reseller_percentage);

                        $payload['wholesale_price'] = $wholesalePrice;
                        Log::info('Reseller percentage applied', [
                            'store'       => $store->store_name,
                            'wholesale_price' => $wholesalePrice,
                        ]);
                    }
                }

                $service = new ResellerApiService($this->endPoint, $store);

                if ($this->endPoint === 'update-stock') {
                    $service->request($payload);
                } elseif ($this->endPoint === 'update-product') {
                    $service->request($payload);
                } else {
                    Log::warning("Unknown endpoint '{$this->endPoint}' for reseller {$store->store_name}");
                }

            }
        }
    }
}

<?php

namespace App\Services;

use App\Models\ResellerData\ResellerStoresInfo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ResellerApiService
{
    protected $reseller;
    protected $endpoint;

    public function __construct(string $endpoint, ResellerStoresInfo $reseller)
    {
        $this->reseller = $reseller;
        $this->endpoint = $endpoint;
    }

    public function request(array $data)
    {
        $message = '';

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'App-ID' =>  $this->reseller->re_api_key,
                'Secret-Key' => $this->reseller->re_api_secret,
            ])->post($this->reseller->re_api_base_url . '/'. $this->endpoint, $data);

            $body = $response->json() ?? [];
            $message = $body['message'] ?? 'No message returned';
            Log::info('Reseller API call', [
                'store'       => $this->reseller->store_name,
                'endpoint'    => $this->endpoint,
                'status_code' => $response->status(),
                'message'     => $message,
            ]);

        } catch (\Exception $exception) {
            Log::warning('Reseller API call', [
                'store'       => $this->reseller->store_name,
                'endpoint'    => $this->endpoint,
                'message'     => $exception,
            ]);
        }

        return $message;
    }
}

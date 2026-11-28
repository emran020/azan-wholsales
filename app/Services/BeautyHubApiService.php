<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BeautyHubApiService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.beautyhub.production_url');
        $this->apiKey = config('services.beautyhub.api_key');
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    public function updateProductStock(array $data)
    {
        if ($data){
            foreach ($data as $item)
            {
                /*$response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'X-API-KEY' =>  $this->apiKey,
                ])->post($this->baseUrl . '/update-wholesale-product-stock', $item);

                $body = $response->json();

                //$message = $body['message'] ?? 'No message returned';

                if ($response->failed()) {
                    Log::warning("Beautyhub API Response for SKU:" .  $message);
                    return $body;
                }

                Log::info("Beautyhub API Response for SKU: " . json_encode($body));*/
            }
        }
    }

    public function updateProduct($data): void
    {
        if ($data){
            /*$response = Http::withHeaders([
                'Accept' => 'application/json',
                'X-API-KEY' =>  $this->apiKey,
            ])->post($this->baseUrl . '/update-wholesale-product', $data);

            $body = $response->json();
            $message = $body['message'] ?? 'No message returned';

            if ($response->failed()) {
                Log::warning("Beautyhub API Update Product:" .  $message);
            }

            Log::info("Beautyhub API Response for SKU: " . json_encode($body));*/
        }
    }
}

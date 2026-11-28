<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class kireibdApiService
{
    protected $baseUrl;
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.kireibd.production_url');
        $this->apiKey = config('services.kireibd.api_key');
        $this->apiSecret = config('services.kireibd.secret_Key');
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
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'App-ID' =>  $this->apiKey,
                    'Secret-Key' =>  $this->apiSecret
                ])->post($this->baseUrl . '/update-stock', $item);

                $body = $response->json();
                $message = $body['message'] ?? 'No message returned';

                if ($response->failed()) {
                    Log::warning("kireibd API Response for SKU:" .  $message);
                    return $body;
                }

                Log::info("kireibd API Response for SKU:" .  $message);
            }
        }
    }

    public function updateProduct($data): void
    {
        if ($data){
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'App-ID' =>  $this->apiKey,
                'Secret-Key' =>  $this->apiSecret
            ])->post($this->baseUrl . '/products/update', $data);

            $body = $response->json();
            $message = $body['message'] ?? 'No message returned';

            if ($response->failed()) {
                Log::warning("kireibd API Update Product:" .  $message);
            }

            Log::info("kireibd API Update Product:" .  $message);
        }
    }
}

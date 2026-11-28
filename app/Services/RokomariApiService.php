<?php

namespace App\Services;

use App\Models\ResellerData\ResellerStoresInfo;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;

class RokomariApiService
{
    protected $reseller;

    public function __construct(ResellerStoresInfo $reseller)
    {
        $this->reseller = $reseller;
    }

    /**
     * @throws InvalidArgumentException
     * @throws ConnectionException
     */
    public function getAccessToken(): string
    {
        if (Cache::has('rokomari_access_token')) {
            return Cache::get('rokomari_access_token');
        }

        return $this->refreshToken();
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function generateToken(): ?string
    {
        $response = Http::withHeaders([
            'Accept'        => 'application/json, text/plain, */*',
            'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
            'Referer'       => 'https://www.rokomari.com/',
            'Origin'        => 'https://www.rokomari.com',
        ])->post($this->reseller->re_api_base_url . '/auth/business/create-token', [
            'apiKey'    => $this->reseller->re_api_key,
            'apiSecret' => $this->reseller->re_api_secret,
        ]);

        if ($response->failed()) {
            $message = "Failed to generate token from Rokomari: " . $response->body();
            Log::error($message, [
                'url' => $this->reseller->re_api_base_url,
                'headers' => $response->headers(),
                'status' => $response->status(),
            ]);

            return null;
        }

        $data = $response->json()['data'] ?? null;

        if (!$data || !isset($data['accessToken'])) {
            Log::error("Rokomari response missing accessToken", [
                'response' => $response->json(),
            ]);
            return null;
        }

        Cache::put('rokomari_access_token', $data['accessToken'], now()->addDays(7));
        Cache::put('rokomari_refresh_token', $data['refreshToken'], now()->addDays(7));

        return $data['accessToken'];
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function refreshToken(): string
    {
        $refreshToken = Cache::get('rokomari_refresh_token');

        if (!$refreshToken) {
            $this->generateToken();
        }

        $response = Http::withHeaders([
            'Accept'        => 'application/json, text/plain, */*',
            'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
            'Referer'       => 'https://www.rokomari.com/',
            'Origin'        => 'https://www.rokomari.com',
        ])->post($this->reseller->re_api_base_url . '/auth/business/refresh-token', [
            'apiKey'    => $this->reseller->re_api_key,
            'apiSecret' => $this->reseller->re_api_secret,
        ]);

        if ($response->failed()) {
            return $this->generateToken();
        }

        $data = $response->json()['data'];

        Cache::put('rokomari_access_token', $data['accessToken'], now()->addDays(7));
        return $data['accessToken'];
    }


    /**
     * @throws ConnectionException
     * @throws \Exception
     * @throws InvalidArgumentException
     */
    public function updateStockStatus($type, $stockData)
    {
        $payloadMap = [
            'purchase' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'purchase_delete' => [
                'hasVariation' => true,
                'status'       => 'STOCK_OUT',
            ],
            'purchase_return' => [
                'hasVariation' => true,
                'status'       => 'STOCK_OUT',
            ],
            'sales_return' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'sales_delete' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'return' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'cancel' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'sales' => [
                'hasVariation' => false,
                'status'       => 'STOCK_OUT',
            ],
            'transfer' => [
                'hasVariation' => false,
                'status'       => 'STOCK_OUT',
            ],
            'transfer_departure' => [
                'hasVariation' => true,
                'status'       => 'STOCK_OUT',
            ],
            'transfer_receive' => [
                'hasVariation' => false,
                'status'       => 'AVAILABLE',
            ],
            'return_transfer' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'notify' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'addition' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'subtraction' => [
                'hasVariation' => true,
                'status'       => 'STOCK_OUT',
            ],
        ];

        $payload = $payloadMap[$type] ?? [
            'hasVariation' => false,
            'status'       => 'UNKNOWN',
        ];

        if ($stockData) {
            try {
                $url = "{$this->reseller->re_api_base_url}/v1/business/products/{$stockData['sku']}/edit-status";
                $response = Http::withHeaders([
                    'Accept'        => 'application/json, text/plain, */*',
                    'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
                    'Referer'       => 'https://www.rokomari.com/',
                    'Origin'        => 'https://www.rokomari.com',
                    'Authorization' => $this->generateToken(),
                ])->put($url, $payload);

                $body = $response->json();

                if (isset($body['message']) && $body['message'] === 'Invalid authorization token') {
                    Cache::forget('rokomari_access_token');
                    $this->getAccessToken();

                    $response = Http::withHeaders([
                        'Accept'        => 'application/json, text/plain, */*',
                        'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
                        'Referer'       => 'https://www.rokomari.com/',
                        'Origin'        => 'https://www.rokomari.com',
                        'Authorization' => $this->generateToken(),
                    ])->put($url, $payload);

                    $retryBody = $response->json();
                    Log::warning("Rokomari API Retried for SKU {$stockData['sku']}: " . ($retryBody['message'] ?? 'No message'));
                }

                $message = $body['message'] ?? 'No message returned';

                if (isset($body['message']) && $body['message'] === 'updated product status.') {
                    Log::info("Rokomari API Response for SKU {$stockData['sku']}: {$message}");
                }
            } catch (\Throwable $th) {
                if (isset($body['message']) && $body['message'] === 'No such product found.') {
                    Log::info("Rokomari API Response for SKU {$stockData['sku']}: {$th}");
                }
            }
        }
    }

    /**
     * @throws InvalidArgumentException
     * @throws ConnectionException
     */
    public function updateProductPrice($data): void
    {
        if ($data) {
            $data['wholesalePrice'] = $data['wholesale_price'] ?? 0;
            $data['hasVariation'] = false;

            $url = "{$this->reseller->re_api_base_url}/v1/business/products/{$data['sku']}/edit-price";

            $response = Http::withHeaders([
                'Accept'        => 'application/json, text/plain, */*',
                'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
                'Referer'       => 'https://www.rokomari.com/',
                'Origin'        => 'https://www.rokomari.com',
                'Authorization' => $this->generateToken(),
            ])->put($url, $data);

            $body = $response->json();
            $message = $body['message'] ?? 'No message returned';

            // Handle invalid token
            if (isset($body['message']) && $body['message'] === 'Invalid authorization token') {
                Cache::forget('rokomari_access_token');
                $this->getAccessToken();

                $response = Http::withHeaders([
                    'Accept'        => 'application/json, text/plain, */*',
                    'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
                    'Referer'       => 'https://www.rokomari.com/',
                    'Origin'        => 'https://www.rokomari.com',
                    'Authorization' => $this->generateToken(),
                ])->put($url, $data);

                $retryBody = $response->json();
                Log::warning("Rokomari API Retried for SKU {$data['sku']}: " . ($retryBody['message'] ?? 'No message'));
            }

            if (isset($body['message']) && $body['message'] === 'No such product found.') {
                Log::info("Rokomari API Response for SKU {$data['sku']}: {$message}");
            }

            Log::info("Rokomari API Response for SKU {$data['sku']}: {$message}");
        }
    }
}

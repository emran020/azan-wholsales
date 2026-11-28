<?php

namespace App\Services;

use GuzzleHttp\Client;

class RedxService
{
    protected Client $client;

    protected string $baseUrl;

    protected ?string $accessToken = null;
    protected ?string $accessToken_eurasia = null;
    protected ?string $accessToken_savers = null;

    public function __construct(?string $accessToken = null)
    {
        $this->accessToken_eurasia = config('redx.access_token_eurasia');
        $this->accessToken_savers = config('redx.access_token_savers');

        $this->accessToken = $accessToken ?: $this->accessToken_eurasia;

        $this->baseUrl = config('redx.sandbox')
            ? 'https://sandbox.redx.com.bd'
            : 'https://openapi.redx.com.bd';

        $this->initClient();
    }

    public function setToken(string $token): self
    {
        $this->accessToken = $token;
        $this->initClient();

        return $this;
    }

    public function setTokenByOrder(?int $warehouseId, ?int $webId): self
    {
        if ($warehouseId == 1 && $webId == 1) {
            $this->setToken($this->accessToken_savers ?: '');
        } elseif ($warehouseId == 1 && $webId == 2) {
            $this->setToken($this->accessToken_eurasia ?: '');
        } else {
            $token = ($webId == 1) ? $this->accessToken_savers : $this->accessToken_eurasia;
            $this->setToken($token ?: '');
        }

        return $this;
    }

    public function getToken(): ?string
    {
        return $this->accessToken;
    }

    protected function initClient(): void
    {
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'API-ACCESS-TOKEN' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    public function createOrder(array $data): mixed
    {
        $response = $this->client->post('/v1.0.0-beta/parcel', [
            'json' => $data,
        ]);

        return json_decode($response->getBody()->getContents());
    }

    public function listAreas(): mixed
    {
        $response = $this->client->get('/v1.0.0-beta/areas');

        return json_decode($response->getBody()->getContents());
    }
}

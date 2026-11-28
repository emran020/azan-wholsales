<?php

namespace App\Services\GoPro;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GoProAuthService
{
    protected $baseUrl = 'https://hems.goprocourier.com/api/v1';
    protected $clientId = 'hSOU59K4Ef';
    protected $clientSecret = '0homNCnJi86vLgxq1E3PO2WwUQsjBSDrfFGIl7bY';

    public function issueToken($username, $password)
    {
        $response = Http::post("{$this->baseUrl}/tanatani/issue-token", [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'username' => $username,
            'password' => $password,
            'grant_type' => 'client_credentials'
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $token = $data['data']['access_token'];
            
            // Cache token with expiration
            Cache::put('gopro_access_token', $token, now()->addMinutes(59));
            Cache::put('gopro_refresh_token', $data['data']['refresh_token'], now()->addDays(30));
            
            return $token;
        }

        throw new \Exception('Failed to issue GoPro token: ' . $response->body());
    }

    public function refreshToken()
    {
        $refreshToken = Cache::get('gopro_refresh_token');

        $response = Http::post("{$this->baseUrl}/tanatani/refresh-token", [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken
        ]);

        if ($response->successful()) {
            $data = $response->json();
            Cache::put('gopro_access_token', $data['data']['access_token'], now()->addMinutes(59));
            return $data['data']['access_token'];
        }

        throw new \Exception('Failed to refresh GoPro token');
    }

    public function getAccessToken()
    {
        $token = Cache::get('gopro_access_token');
        
        if (!$token) {
            return $this->issueToken('01300515151', 'eurasiasuppliesbd26');
        }

        return $token;
    }
}

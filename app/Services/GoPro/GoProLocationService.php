<?php

namespace App\Services\GoPro;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GoProLocationService
{
    protected $baseUrl = 'https://hems.goprocourier.com/api/v1';
    protected $authService;
    protected $districtsCache = null;
    protected $thanasCache = [];

    public function __construct(GoProAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function getDistricts()
    {
        if ($this->districtsCache !== null) {
            return $this->districtsCache;
        }

        $token = $this->authService->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/tanatani/districts");

        if ($response->successful()) {
            $this->districtsCache = $response->json()['data'] ?? [];
            return $this->districtsCache;
        }

        throw new \Exception('Failed to fetch districts');
    }

    public function getThanas($districtId)
    {
        if (isset($this->thanasCache[$districtId])) {
            return $this->thanasCache[$districtId];
        }

        $token = $this->authService->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/tanatani/thanas", [
                'district_id' => $districtId
            ]);

        if ($response->successful()) {
            $this->thanasCache[$districtId] = $response->json()['data'] ?? [];
            return $this->thanasCache[$districtId];
        }

        throw new \Exception("Failed to fetch thanas for district {$districtId}");
    }
    public function getAreasByDistrict($districtId)
    {
        if (isset($this->areasCache[$districtId])) {
            return $this->areasCache[$districtId];
        }

        $token = $this->authService->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/tanatani/areas", [
                'district_id' => $districtId
            ]);

        if ($response->successful()) {
            $this->thanasCache[$districtId] = $response->json()['data'] ?? [];
            return $this->thanasCache[$districtId];
        }

        throw new \Exception("Failed to fetch thanas for district {$districtId}");
    }
    public function getsearchAreas($districtId, $search = null)
    {
        $token = $this->authService->getAccessToken();

        $params = ['district_id' => $districtId];
        if (!empty($search)) {
            $params['search'] = $search;
        }

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/tanatani/areas", $params);

        if ($response->successful()) {
            return $response->json()['data'] ?? [];
        }

        throw new \Exception("Failed to fetch areas for district {$districtId}");
    }
}

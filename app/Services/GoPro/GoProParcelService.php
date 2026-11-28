<?php

namespace App\Services\GoPro;

use Illuminate\Support\Facades\Http;

class GoProParcelService
{
    protected $baseUrl = 'https://hems.goprocourier.com/api/v1';
    protected $authService;

    public function __construct(GoProAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function createParcel(array $data)
    {
        $token = $this->authService->getAccessToken();

        $payload = [
            'invoice_no' => $data['invoice_no'] ?? null,
            'name' => $data['name'],
            'mobile' => $data['mobile'],
            'mobile_2' => $data['mobile_2'] ?? '',
            'district_id' => $data['district_id'],
            'thana_id' => $data['thana_id'],
            'address' => $data['address'],
            'price' => $data['price'],
            'product_details' => $data['product_details'] ?? 'N/A',
            'instruction' => $data['instruction'] ?? 'N/A',
            'date' => $data['date'] ?? now()->format('Y-m-d'),
            'exchange' => $data['exchange'] ?? 2
        ];

        if (!empty($data['area_id'])) {
            $payload['area_id'] = $data['area_id'];
        }
        if (!empty($data['delivery_area_id'])) {
            $payload['delivery_area_id'] = $data['delivery_area_id'];
        }

        $response = Http::withToken($token)->post("{$this->baseUrl}/tanatani/parcel-store", $payload);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception('Failed to create GoPro parcel: ' . $response->body());
    }

    public function getParcelInfo($parcelId)
    {
        $token = $this->authService->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/tanatani/parcel-info/{$parcelId}");

        if ($response->successful()) {
            return $response->json()['data'] ?? null;
        }

        throw new \Exception('Failed to fetch parcel info');
    }

    public function calculatePrice($districtId, $thanaId, $weight)
    {
        $token = $this->authService->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/tanatani/price-calc", [
                'district_id' => $districtId,
                'thana_id' => $thanaId,
                'weight' => $weight
            ]);

        if ($response->successful()) {
            return $response->json()['data']['charge'] ?? 0;
        }

        throw new \Exception('Failed to calculate price');
    }
}

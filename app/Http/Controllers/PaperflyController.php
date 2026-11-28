<?php

namespace App\Http\Controllers;

use App\Models\ProductOrder;
use App\Services\GoPro\GoProParcelService;
use App\Services\GoPro\GoProLocationService;
use Illuminate\Http\Request;

class PaperflyController extends Controller
{
    public function create_new_parcel($id, GoProLocationService $locationService)
    {
        try {
            $districts = collect($locationService->getDistricts())->sortBy('name');
        } catch (\Exception $e) {
            $districts = collect([]);
            session()->flash('error', 'Could not load districts from GoPro Courier.');
        }

        $productOrder = ProductOrder::with('division', 'district', 'area')->findOrFail($id);
        
        return view('admin.pages.paperfly.create', compact('districts', 'productOrder'));
    }

    public function getThanasByDistrict(Request $request, GoProLocationService $locationService)
    {
        $districtId = $request->get('district_id');
        if (!$districtId) {
            return response()->json([]);
        }

        try {
            $thanas = $locationService->getThanas($districtId);
            return response()->json($thanas);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }
    public function getAreasByDistrict(Request $request, GoProLocationService $locationService)
    {
        $districtId = $request->get('district_id');
        if (!$districtId) {
            return response()->json([]);
        }

        try {
            $areas = $locationService->getAreasByDistrict($districtId);
            return response()->json($areas);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function parcel_store(Request $request, GoProParcelService $parcelService)
    {
        $request->validate([
            'delivery_district' => 'required',
            'delivery_area_id' => 'required',
            'cash_collection_amount' => 'required|numeric'
        ], [
            'delivery_district.required' => 'The delivery district field is required.',
            'delivery_area_id.required' => 'The delivery area field is required.',
        ]);

        $order_id = $request->order_id;
        $productOrder = ProductOrder::with('order_items.product')->findOrFail($order_id);

        $product_details = $productOrder->order_items->map(function ($item) {
            return $item->product->name . ' x' . $item->quantity;
        })->implode(', ');

        $thana_id = $request->thana_id ?? $request->delivery_area_id;

        $rawPhone = $request->recipient_phone ?? $productOrder->phone;
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone ?? '');
        if (strlen($cleanPhone) === 10 && str_starts_with($cleanPhone, '1')) {
            $cleanPhone = '0' . $cleanPhone;
        } elseif (strlen($cleanPhone) === 13 && str_starts_with($cleanPhone, '880')) {
            $cleanPhone = substr($cleanPhone, 2);
        }
        $finalPhone = (strlen($cleanPhone) === 11) ? $cleanPhone : ($rawPhone ?: '01000000000');

        $areaName = $productOrder->area->name ?? '';
        $districtName = $productOrder->district->district_name ?? ($productOrder->district->name ?? '');
        $fullAddress = trim(($productOrder->address ?? '') . ' ' . $areaName . ' ' . $districtName);

        $data = [
            "invoice_no"             => "ORD-" . $productOrder->id,
            "name"                   => $productOrder->name ?? 'Customer',
            "mobile"                 => $finalPhone,
            "mobile_2"               => $finalPhone,
            "district_id"            => $request->delivery_district,
            "thana_id"               => $thana_id,
            "area_id"                => $request->delivery_area_id,
            "delivery_area_id"       => $request->delivery_area_id,
            "address"                => $fullAddress ?: 'N/A',
            "price"                  => collect([$request->cash_collection_amount, 0])->max(),
            "product_details"        => substr($product_details, 0, 250),
            "instruction"            => $request->instruction ?? 'N/A',
            "exchange"               => 2
        ];

        try {
            $res = $parcelService->createParcel($data);
            \Log::info('Paperfly/GoPro Parcel Created', [
                'order_id' => $productOrder->id,
                'response' => $res,
            ]);
        } catch (\Exception $e) {
            $rawMsg = $e->getMessage();
            $apiErrorDetails = null;

            if (preg_match('/\{.*\}/s', $rawMsg, $matches)) {
                $decoded = json_decode($matches[0], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $apiErrorDetails = $decoded;
                }
            }

            return redirect()->back()
                ->with('error', $rawMsg)
                ->with('api_error_details', $apiErrorDetails)
                ->with('raw_api_error', $rawMsg)
                ->withInput();
        }

        try {
            $delivery_charge = $parcelService->calculatePrice($request->delivery_district, $thana_id, $request->parcel_weight ? ($request->parcel_weight / 1000) : 0.5);
        } catch (\Exception $e) {
            $delivery_charge = 150; // default
        }
        //dd($res);

        $productOrder->update([
            'paperfly_status' => 1,
            'paperfly_collection_amount' => $request->cash_collection_amount,
            'paperfly_delivery_charge' => $delivery_charge,
            'paperfly_tracking_id' => $res['data']['cn'] ?? null,
            
        ]);

        return redirect()->route("admin.sales.index")->withSuccess("Parcel has been Send to Paperfly Successfully");
    }

    public function searchAreas(Request $request, GoProLocationService $locationService)
    {
        $districtId = $request->get('district_id');
        $search = $request->get('search');
        
        if (!$districtId) {
            return response()->json([]);
        }

        try {
            $areas = $locationService->getsearchAreas($districtId, $search);
            return response()->json($areas);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }
}

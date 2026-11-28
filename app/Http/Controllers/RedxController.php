<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\ProductOrder;
use App\Services\RedxService;
use Illuminate\Http\Request;

class RedxController extends Controller
{
    public function create_new_parcel($id)
    {
        $districts = District::orderBy('district_name', 'ASC')->get();

        $productOrder = ProductOrder::with('division', 'district', 'area')->find($id);
        return view('admin.pages.redx.create', compact('districts', 'productOrder'));
    }

    public function parcel_store(Request $request, RedxService $redx)
    {
        $request->validate([
            'delivery_district' => 'required',
            'delivery_area_id' => 'required',
        ], [
            'delivery_district.required' => 'The delivery district field is required.',
            'delivery_area_id.required' => 'The delivery area field is required.',
        ]);

        $order_id = $request->order_id;
        $productOrder = ProductOrder::with('order_items.product')->findOrFail($order_id);

        // Select RedX access token based on warehouse_id and web_id
        if ($productOrder->warehouse_id == 1 && $productOrder->web_id == 1) {
            $redx->setToken(config('redx.access_token_savers'));
        } elseif ($productOrder->warehouse_id == 1 && $productOrder->web_id == 2) {
            $redx->setToken(config('redx.access_token_eurasia'));
        } else {
            if ($productOrder->web_id == 1) {
                $redx->setToken(config('redx.access_token_savers'));
            } else {
                $redx->setToken(config('redx.access_token_eurasia'));
            }
        }

        $parcel_details_json = $productOrder->order_items->map(function ($item) {
            return [
                'name' => $item->product->name,
                'sku' => $item->product->sku,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ];
        });

        $data = [
            "customer_name"          => $productOrder->name,
            "customer_phone"         => $productOrder->phone,
            "delivery_area"          => $request->delivery_area,
            "delivery_area_id"       => $request->delivery_area_id,
            "customer_address"       => $productOrder->address,
            "merchant_invoice_id"    => "$productOrder->id",
            "cash_collection_amount" => $request->cash_collection_amount,
            "parcel_weight"          => $request->parcel_weight,
            "instruction"            => $request->instruction,
            "value"                  => $request->cash_value,
            "parcel_details_json"    => $parcel_details_json,
        ];

        try {
            $res = $redx->createOrder($data);
            \Log::info('RedX Parcel Created', [
                'order_id' => $productOrder->id,
                'warehouse_id' => $productOrder->warehouse_id,
                'web_id' => $productOrder->web_id,
                'response' => $res,
            ]);
        } catch (\Exception $e) {
            $message = $e->getMessage();
            if ($e instanceof \GuzzleHttp\Exception\ClientException) {
                $responseBody = $e->getResponse()->getBody()->getContents();
                $error = json_decode($responseBody);
                if (isset($error->message)) {
                    $message = $error->message;
                    if (isset($error->validation_errors)) {
                        $messages = [];
                        foreach ($error->validation_errors as $err) {
                            foreach ($err as $val) {
                                $messages[] = $val;
                            }
                        }
                        if (count($messages) > 0) {
                            $message = implode(", ", $messages);
                        }
                    }
                }
            }
            return redirect()->back()->with('error', 'RedX API Error: ' . $message)->withInput();
        }

        $delivery_charge = 85; // default outside dhaka
        if ($productOrder->district && $productOrder->district->id == 65) {
            $delivery_charge = 45;
        }

        $productOrder->update([
            'redx_status' => 1,
            'redx_collection_amount' => $request->cash_collection_amount,
            'redx_delivery_charge' => $delivery_charge,
        ]);

        return redirect()->route("admin.sales.index")->withSuccess("Parcel has been Send RedX Successfully");
    }

    public function getAreasByDistrict($districtName, Request $request, RedxService $redx)
    {
        if ($request->filled('warehouse_id') && $request->filled('web_id')) {
            $redx->setTokenByOrder((int) $request->warehouse_id, (int) $request->web_id);
        }

        $areas = $redx->listAreas();

        $filteredAreas = collect($areas->areas)
            ->filter(function ($area) use ($districtName) {
                return strtolower($area->district_name ?? '') === strtolower($districtName ?? '');
            })
            ->sortBy('name')
            ->values()
            ->all();

        return $filteredAreas;
    }
}

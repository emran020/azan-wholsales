<?php

namespace App\Http\Controllers;

use App\Models\ProductPrice;
use App\Models\Suspense;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class SuspendPosController extends Controller
{
    public function store(Request $request)
    {


        $posCache = app(\App\Services\Pos\PosCacheService::class);
        $products = $posCache->getCartProducts();

        if (!empty($products)) {
            $product_items = [];
            foreach ($products as $product) {

                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => intval($product['warehouse_id']),
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],
                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],

                    'unit_price' => $product['unit_price'] ?? $product['price'],
                    'price' => $product['sale_price'],
                    'quantity' => $product['sale_quantity'],
                    'sale_quantity' => $product['sale_quantity'],
                    'total_amount' => $product['sale_price'] * $product['sale_quantity'],
                ];
                array_push($product_items, $product_item);
            }

            $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                'total_qty' => $request->sales_total_qty,
                'grand_total' => $request->g_total,
                'reference_note' => $request->reference_note,
                'created_by' => Auth::user()->id,
                // 'product_items' => $product_items


            ];

            // $checkQty = 1;
            // $sku_list = "";
            // foreach ($product_items as $item) {
            //     $result = ProductPrice::where('product_id', $item['product_id'])
            //         ->where('warehouse_id', $item['warehouse_id'])->first();

            //     if ($item['quantity'] > $result->quantity) {
            //         $checkQty = 0;
            //         $sku_list .= $item['product_sku'];
            //         $sku_list .= ",";
            //     }
            // }

            // if ($checkQty == 1) {

            $created_order = Suspense::create($product_order);
            $created_order->suspense_items()->createMany($product_items);


            $posCache->clearAll();
            return response()->json(['html' => 'Suspense Created Successfully!!']);
            // } else {

            // }
        } else {
            $posCache->clearAll();

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }
    public function show()
    {
		
			$result = Suspense::with('customer', 'suspense_items')
			->where('created_by', $user_info=Auth::user()->id)
			->latest()
			->get();
		
        $view = view('admin.pages.pos.suspendShow', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit($id)
    {
       return $result = Suspense::with('customer', 'suspense_items')
        ->where('id', $id)
        ->first();

    }
}

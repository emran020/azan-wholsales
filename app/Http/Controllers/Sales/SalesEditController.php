<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use App\Services\RecordLockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SalesEditController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales-edit', ['only' => ['__invoke']]);
    }
    public function __invoke(Request $request, $sales, RecordLockService $lockService)
    {
        $productOrder = ProductOrder::findOrFail($sales);

        $lockResult = $lockService->acquire($productOrder, auth()->id(), auth()->user()->name);
        if (!$lockResult['acquired']) {
            return redirect()->back()->with('error', "This Sales Order is currently being edited by {$lockResult['locked_by']}. Please try again later.");
        }

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        // $product_orders = ProductOrder::with('order_items', 'warehouse', 'product')->where('id', $id)->first();
        return $productOrder = ProductOrder::with(['order_items' => function ($query) {
            $query->where('quantity','!=',0)->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])->findOrFail($sales);

        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $districts = District::orderBy('id', 'ASC')->get();
        $packetSizes = PacketSize::orderBy('id', 'ASC')->get();

        $order_district_id = ProductOrder::where('id', $sales)->pluck('district_id')->first();
        $orderDistrictAreas = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

        // Clear the session if it exists
        if (Session::has('update_cart_product_list')) {
            $request->session()->forget('update_cart_product_list');
        }

        $is_web_2 = ($web_id == 2);
        $update_cart_product_list = [];

        foreach ($productOrder->order_items as $item) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)
                ->first();

            // Skip if product details are not found
            if (!$product_details) {
                continue;
            }


            // Check if the product is newly added
            $is_new_product = !$request->session()->has('update_cart_product_list') ||
                !collect($request->session()->get('update_cart_product_list'))->contains('product_id', $item->product_id);

            // Set sale_price to 0 for new products when warehouse_id is 2 or 3
            if ($is_new_product && ($warehouse_id == 2 || $warehouse_id == 3)) {
                $sales_price = 0;
            } else {
                // Use the existing sale_price for old products
                $sales_price = $type == 3 ? $sale_price : ($is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price);
            }

            // Calculate sub_total
            $sub_total = $sales_price * $item->quantity;

            $customer_price = $item->customer_price ?? ($product_details->customer_price ?? $sales_price);
            $customer_total_amount = $item->customer_total_amount ?? 0;
            // Add the product to the update_cart_product_list array
            $update_cart_product_list[] = [
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,
                "name" => $item->product_name,
                "sku" => $item->product_sku,
                "product_type" => $item->product_type,
                "cost_price" => $item->cost_price,
                "price" => $item->price,
                "last_cost_price" => $product_details->last_cost_price,
                "sale_price" => $item->price,
                "customer_price" => $customer_price,
                "customer_total_amount" => $customer_total_amount,
                "unit_discount" => $item->unit_discount,
                "offer_price" => $is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price,
                "available_quantity" => $product_details->quantity,
                "quantity" => $item->quantity,
                "sale_quantity" => $item->sale_quantity,
                "tax_rate" => $item->tax_rate,
                "offer_start_date" => $item->offer_start_date,
                "offer_end_date" => $item->offer_end_date,
                "customer_id" => $productOrder->customer_id,
                "sub_total" => $sub_total, // Set sub_total
                'reseller_package_type' => $request->reseller_package_type,
                'reseller_package_price' => $productOrder->reseller_package_price,
            ];

            // return $update_cart_product_list;
        }


        // Update the session with the new cart product list
        $request->session()->put('update_cart_product_list', $update_cart_product_list);
        // return $update_cart_product_list;
        return view('admin.pages.sales.edit-latest', compact('productOrder', 'taxes', 'districts', 'orderDistrictAreas', 'packetSizes'));
    }
}

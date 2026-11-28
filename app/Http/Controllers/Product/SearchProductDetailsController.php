<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;


class SearchProductDetailsController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->whereNull('product_prices.deleted_at')
            ->first();

        if ($product_details) {
            $cart_product_list = $request->session()->get('cart_product_list', []);

            $product_found = false;

            foreach ($cart_product_list as &$item) {
                if ($item['product_id'] == $product_id && $item['warehouse_id'] == $warehouse_id) {
                    $product_found = true;

                    // Update quantity or price
                    if ($type == 1) {
                        $item['sale_quantity'] += $sale_quantity;
                    } elseif ($type == 2) {
                        $item['sale_quantity'] = $sale_quantity;
                    } elseif ($type == 3) {
                        $item['sale_price'] = $sale_price;
                        $item['adminsaleing_price'] = $sale_price;
                        $item['offer_price'] = 0; // Disable offer price
                    }

                    // Update tier-based sale price
                    if ($type != 3) {
                        if ($web_id == 2) {
                            $item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], true);
                        } else {
                            $item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], false);
                        }
                    }
                    break;
                }
            }

            // Add product to cart if not found
            if (!$product_found) {
                $product_details['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
                //$new_product['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
                $order_warehouse_customer = $request->session()->get('order_warehouse_customer');
                if (!$order_warehouse_customer) {
                    $order_warehouse_customers = array(

                        "warehouse_id" => $warehouse_id,
                        "customer_id" => $customer_id,
                        "web_id" =>  $web_id ?? '',

                    );
                    $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
                }
                $new_product = $this->prepareProductData($product_details, $sale_quantity, $sale_price, $web_id, $type, $customer_id, $warehouse_id);
                $cart_product_list[] = $new_product;

                $request->session()->put('cart_product_list', $cart_product_list);
                return response()->json($new_product);
            }else{
                $item['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
                $request->session()->put('cart_product_list', $cart_product_list);
                return response()->json($item);

            }

        } else {
            return response()->json(['msg' => "Quantity not found!", 'data' => 0]);
        }
    }
}

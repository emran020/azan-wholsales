<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;


class SaleProductSearchController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $search_result = $request->term;
        $statusField = $request->webId == 1 ? 'status' : 'status_2';
        $products = collect();
        $results = [];

        $product = Product::select("id", "name", "sku")
            ->where($statusField, 1)
            ->whereIn('product_type', [1, 3, 4])
            ->where('sku', $search_result)
            ->first();

        if (!$product && strlen($search_result) >= 5) {
            $products = Product::select("id", "name", "sku")
                ->where($statusField, 1)
                ->whereIn('product_type', [1, 3, 4])
                ->where(function ($query) use ($search_result) {
                    $query->where('sku', 'like', '%' . substr($search_result, -5)) // Last 5 characters
                    ->orWhere('sku', 'like', '%' . $search_result . '-%'); // SKU with -1,-2, etc.
                })
                ->take(20)
                ->get();
        }

        if (!$product && $products->isEmpty()) {
            $products = Product::select("id", "name", "sku")
                ->where($statusField, 1)
                ->whereIn('product_type', [1, 3, 4])
                ->where(function ($query) use ($search_result) {
                    $query->where('name', 'LIKE', "%$search_result%")
                        ->orWhere('sku', 'LIKE', "%$search_result%");
                })
                ->take(20)
                ->get();
        }

        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
        } elseif (!$products->isEmpty()) { // If multiple products, return the list
            $total_items = $products->count();
            foreach ($products as $product) {
                $results[] = array('value' => $product->sku . ' - ' . $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
        } else {

            $results[] = array('value' => "Product Not Found!", 'data' => 0, 'total_item' => 0);
        }

        return response()->json($results);
    }
}

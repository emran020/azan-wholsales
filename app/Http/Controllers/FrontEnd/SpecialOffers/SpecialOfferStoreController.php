<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer\SpecialOffer;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecialOfferStoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-create');
    }

    public function __invoke(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:special_offers,slug',
            'web_id' => 'required',
            'text_visibility' => 'required|integer|in:0,1',
            // 'bg_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            // 'product_ids' => 'required|array|min:1',
            // 'product_ids.*' => 'exists:products,id',
            // 'start_date_time' => 'required|date',
            // 'end_date_time' => 'required|date|after:start_date_time',
            // 'button_text' => 'required|max:255',
            // 'button_link' => 'required|max:500',
            // 'status' => 'required|in:0,1',
        ]);

        DB::beginTransaction();
        try {
            // Both uploads are dropped from $data: the form input names match
            // SpecialOffer::$uploadFields, so HasS3Upload attaches them on
            // save. The legacy columns stay empty and only survive as a
            // fallback for offers not yet migrated to S3.
            $data = $request->except(['_token', 'product_ids', 'bg_image', 'app_bg_image']);
            $data['text_visibility'] = $request->boolean('text_visibility');

            // Set first product as featured if available
            $productsData = [];
            if ($request->filled('products_data')) {
                $productsData = json_decode($request->products_data, true);
                if (is_array($productsData) && count($productsData) > 0) {
                    $data['product_id'] = $productsData[0]['id'] ?? null;
                }
            }

            $data['created_by'] = auth()->id();
            $specialOffer = SpecialOffer::create($data);

            if (is_array($productsData) && count($productsData) > 0) {
                $attachData = [];
                foreach ($productsData as $product) {
                    $productId = $product['id'];
                    $attachData[$productId] = [
                        'priority' => $product['priority'] ?? 0
                    ];
                }
                $specialOffer->products()->attach($attachData);

                // Update special prices in product_prices table
                foreach ($productsData as $product) {
                    ProductPrice::where('product_id', $product['id'])->update([
                        'special_price_eu' => $product['special_price_eu'] ?? 0,
                        'special_price_start_date_eu' => !empty($product['start_date']) ? $product['start_date'] : null,
                        'special_price_end_date_eu' => !empty($product['end_date']) ? $product['end_date'] : null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.special-offers.index')->with('success', 'Special Offer created successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }
}

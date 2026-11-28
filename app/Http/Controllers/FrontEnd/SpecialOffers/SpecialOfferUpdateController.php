<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer\SpecialOffer;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SpecialOfferUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-edit');
    }

    public function __invoke(Request $request, $id)
    {
        $specialOffer = SpecialOffer::findOrFail($id);
        
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:special_offers,slug,'.$id,
            'web_id' => 'required',
            'text_visibility' => 'required|boolean',
            // 'bg_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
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
            $data = $request->except(['_token', '_method', 'product_ids', 'bg_image', 'app_bg_image']);
            $data['text_visibility'] = $request->boolean('text_visibility');

            // The uploads themselves are handled by HasS3Upload on save (the
            // form input names match SpecialOffer::$uploadFields). All that is
            // left here is retiring the legacy local file it replaces.
            foreach (['bg_image', 'app_bg_image'] as $field) {
                if (! $request->hasFile($field)) {
                    continue;
                }

                // getRawOriginal, not the accessor: a migrated offer reads back
                // as a signed S3 URL, and only the column value maps to a file.
                $legacyPath = (string) $specialOffer->getRawOriginal($field);

                if ($legacyPath !== '') {
                    $path = str_replace('/storage', 'public', $legacyPath);
                    if (Storage::exists($path)) {
                        Storage::delete($path);
                    }
                }

                $data[$field] = null;
            }

            $productsData = [];
            if ($request->filled('products_data')) {
                $productsData = json_decode($request->products_data, true);
                if (is_array($productsData) && count($productsData) > 0) {
                    $data['product_id'] = $productsData[0]['id'] ?? null;
                } else {
                    $data['product_id'] = null;
                }
            } else {
                $data['product_id'] = null;
            }

            $data['updated_by'] = auth()->id();
            $specialOffer->update($data);

            if (is_array($productsData) && count($productsData) > 0) {
                $syncData = [];
                foreach ($productsData as $product) {
                    $productId = $product['id'];
                    $syncData[$productId] = [
                        'priority' => $product['priority'] ?? 0
                    ];
                }
                $specialOffer->products()->sync($syncData);

                // Update special prices in product_prices table
                foreach ($productsData as $product) {
                    ProductPrice::where('product_id', $product['id'])->update([
                        'special_price_eu' => $product['special_price_eu'] ?? 0,
                        'special_price_start_date_eu' => !empty($product['start_date']) ? $product['start_date'] : $specialOffer->start_date_time,
                        'special_price_end_date_eu' => !empty($product['end_date']) ? $product['end_date'] : $specialOffer->end_date_time,
                    ]);
                }
            } else {
                $specialOffer->products()->detach();
            }

            DB::commit();
            return redirect()->route('admin.special-offers.index')->with('success', 'Special Offer updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }
}

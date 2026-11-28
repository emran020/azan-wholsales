<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\ProductPrice;
use App\Models\SpecialOffer\SpecialOffer;
use Illuminate\Support\Facades\Storage;

class SpecialOfferDeleteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-delete');
    }

    public function __invoke($id)
    {
        $specialOffer = SpecialOffer::with('products')->findOrFail($id);

        // Reset special prices for associated products
        $productIds = $specialOffer->products->pluck('id');
        if ($productIds->isNotEmpty()) {
            ProductPrice::whereIn('product_id', $productIds)->update([
                'special_price_start_date_sh' => null,
                'special_price_end_date_sh'   => null,
                'special_price_start_date_eu' => null,
                'special_price_end_date_eu'   => null,
            ]);
        }

        $path = str_replace('/storage', 'public', $specialOffer->bg_image);
        if (Storage::exists($path)) {
            Storage::delete($path);
        }
        $specialOffer->delete();
        return redirect()->back()->with('success', 'Special Offer deleted successfully');
    }
}

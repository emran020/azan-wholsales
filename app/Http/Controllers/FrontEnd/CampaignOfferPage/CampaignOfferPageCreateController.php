<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SpecialOffer\SpecialOffer;
use Illuminate\Http\Request;

class CampaignOfferPageCreateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-create');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $brands         = Brand::select('id', 'brand_name')->get();
        $categories     = Category::select('id', 'name')->get();
        $specialOffers  = SpecialOffer::where('status', 1)
                            ->select('id', 'title')
                            ->orderBy('title')
                            ->get();

        return view('admin.pages.frontend.campaignoffer.create',
            compact('brands', 'categories', 'specialOffers'));
    }
}

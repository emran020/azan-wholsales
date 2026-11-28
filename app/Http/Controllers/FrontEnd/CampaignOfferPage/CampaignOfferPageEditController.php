<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use App\Models\Campaign\CampaignOffer;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SpecialOffer\SpecialOffer;
use Illuminate\Http\Request;

class CampaignOfferPageEditController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-edit');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id)
    {
        $campaignOffer = CampaignOffer::with([
            // .files: the S3-first image accessors read that relation, so load
            // it up front instead of one query per banner/promo rendered.
            'campaignPromo.files',
            'campaignOfferProduct',
            'campaignSpecialOffers.files',
            'webBanners.files',
            'appBanners.files',
        ])->findOrFail($id);

        $brands        = Brand::select('id', 'brand_name')->get();
        $categories    = Category::select('id', 'name')->get();
        $specialOffers = SpecialOffer::select('id', 'title')
                            ->where('status', 1)
                            // ->where('start_date_time', '<=', now())
                            // ->where('end_date_time', '>=', now())
                            ->whereNull('deleted_at')
                            ->orderBy('title')
                            ->get();

        $promo                  = $campaignOffer->campaignPromo;
        $offerProducts          = $campaignOffer->campaignOfferProduct;
        $campaignSpecialOffers  = $campaignOffer->campaignSpecialOffers;
        $webBanners             = $campaignOffer->webBanners;
        $appBanners             = $campaignOffer->appBanners;
        $rawOfferData = $campaignOffer->special_offer_ids ?? [];
        $selectedSpecialOfferIds = [];
        $slugsToFetch = [];

        foreach ($rawOfferData as $item) {
            if (is_array($item)) {
                if (isset($item['id'])) {
                    $selectedSpecialOfferIds[] = $item['id'];
                } elseif (isset($item['slug'])) {
                    $slugsToFetch[] = $item['slug'];
                }
            } elseif (is_numeric($item)) {
                $selectedSpecialOfferIds[] = $item;
            } elseif (is_string($item)) {
                $slugsToFetch[] = $item;
            }
        }

        if (!empty($slugsToFetch)) {
            $fetchedIds = SpecialOffer::whereIn('slug', $slugsToFetch)->pluck('id')->toArray();
            $selectedSpecialOfferIds = array_merge($selectedSpecialOfferIds, $fetchedIds);
        }

        foreach ($offerProducts as $offerProduct) {
            if ($offerProduct->product_ids) {
                $offerProduct->selected_products = Product::whereIn('id', $offerProduct->product_ids)->get();
            } else {
                $offerProduct->selected_products = collect();
            }
        }

        return view('admin.pages.frontend.campaignoffer.edit', compact(
            'campaignOffer',
            'brands',
            'categories',
            'promo',
            'offerProducts',
            'campaignSpecialOffers',
            'webBanners',
            'appBanners',
            'specialOffers',
            'selectedSpecialOfferIds',
        ));
    }
}

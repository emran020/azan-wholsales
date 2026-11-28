<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use App\Models\Campaign\CampaignOffer;
use App\Models\Product;
use Illuminate\Http\Request;

class CampaignOfferPageShowController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-list|campaignoffer-create|campaignoffer-edit|campaignoffer-delete');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke($id)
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

        // Map product IDs to actual product names for the view
        foreach ($campaignOffer->campaignOfferProduct as $productSection) {
            if ($productSection->product_ids) {
                $productSection->selected_products = Product::whereIn('id', (array)$productSection->product_ids)->get(['id', 'name', 'sku']);
            } else {
                $productSection->selected_products = collect();
            }
        }

        return response()->json([
            'success' => true,
            'data'    => $campaignOffer,
        ]);

    }
}

<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use App\Models\Campaign\CampaignOffer;
use Illuminate\Http\Request;

class CampaignOfferPageIndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-list|campaignoffer-create|campaignoffer-edit|campaignoffer-delete');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $campaignOffers = CampaignOffer::orderBy('id', 'desc')->get();
        return view('admin.pages.frontend.campaignoffer.index', compact('campaignOffers'));
    }
}

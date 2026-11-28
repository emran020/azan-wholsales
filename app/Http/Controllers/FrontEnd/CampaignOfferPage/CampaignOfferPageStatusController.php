<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use App\Models\Campaign\CampaignOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampaignOfferPageStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-edit');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $campaignOffer = CampaignOffer::findOrFail($request->id);
        $campaignOffer->status = $request->status;
        $campaignOffer->updated_by = Auth::user()->id;
        $campaignOffer->save();
        return redirect()->route('admin.campaignoffer.index')->with('success', 'Campaign Offer status updated successfully');
    }
}

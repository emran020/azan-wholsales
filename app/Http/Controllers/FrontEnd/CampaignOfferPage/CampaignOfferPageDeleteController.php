<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign\CampaignOffer;
use Illuminate\Support\Facades\Storage;

class CampaignOfferPageDeleteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-delete');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id)
    {
        $campaignOffer = CampaignOffer::with(['campaignPromo', 'campaignOfferProduct'])->findOrFail($id);

        if ($campaignOffer->banner_image) {
            $path = str_replace('/storage', 'public', $campaignOffer->banner_image);
            if (Storage::exists($path)) {
                Storage::delete($path);
            }
        }

        foreach ($campaignOffer->campaignPromo as $promo) {
            if ($promo->promo_image) {
                $path = str_replace('/storage', 'public', $promo->promo_image);
                if (Storage::exists($path)) {
                    Storage::delete($path);
                }
            }
        }

        $campaignOffer->campaignPromo()->update(['status' => 0]);
        $campaignOffer->campaignPromo()->delete();

        $campaignOffer->campaignOfferProduct()->update(['status' => 0]);
        $campaignOffer->campaignOfferProduct()->delete();

        $campaignOffer->update(['status' => 0]);
        $campaignOffer->delete();
        return redirect()->route('admin.campaignoffer.index')->with('error', 'Campaign Offer and its associated data deleted successfully');
    }
}

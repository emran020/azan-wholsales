<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer\SpecialOffer;
use Illuminate\Http\Request;

class SpecialOfferStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-edit');
    }

    public function __invoke(Request $request)
    {
        $specialOffer = SpecialOffer::findOrFail($request->id);
        $specialOffer->status = $request->status;
        $specialOffer->save();
        return redirect()->back()->with('success', 'Special Offer status updated successfully');
    }
}

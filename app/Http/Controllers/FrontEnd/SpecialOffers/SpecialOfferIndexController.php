<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer\SpecialOffer;

class SpecialOfferIndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-list|special-offers-create|special-offers-edit|special-offers-delete');
    }

    public function __invoke()
    {
        $specialOffers = SpecialOffer::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.special-offers.index', compact('specialOffers'));
    }
}

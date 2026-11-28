<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;

class SpecialOfferCreateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-create');
    }

    public function __invoke()
    {
        return view('admin.pages.frontend.special-offers.create');
    }
}

<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer\SpecialOffer;

class SpecialOfferEditController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-edit');
    }

    public function __invoke($id)
    {
        $specialOffer = SpecialOffer::with(['products' => function($query) {
            $query->withPivot('priority');
            $query->withSum(['productPrices as quantity' => function($q) {
                $q->whereNull('deleted_at');
            }], 'quantity');
            $query->with(['productPrices' => function($q) {
                $q->whereNull('deleted_at');
            }]);
        }])->findOrFail($id);
        return view('admin.pages.frontend.special-offers.edit', compact('specialOffer'));
    }
}

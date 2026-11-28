<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer\SpecialOffer;

class SpecialOfferShowController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-list|special-offers-create|special-offers-edit|special-offers-delete');
    }

    public function __invoke($id)
    {
        $specialOffer = SpecialOffer::with(['products' => function($query) {
            $query->withSum(['productPrices as quantity' => function($q) {
                $q->whereNull('deleted_at');
            }], 'quantity');
            $query->with(['productPrices' => function($q) {
                $q->whereNull('deleted_at');
            }]);
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $specialOffer
        ]);
    }
}

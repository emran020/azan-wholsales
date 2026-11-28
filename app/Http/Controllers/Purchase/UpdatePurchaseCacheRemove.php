<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Services\Purchase\PurchaseCartService;

class UpdatePurchaseCacheRemove extends Controller
{
    public function __invoke($id, PurchaseCartService $cartService)
    {
        $cartService->clearEditCart($id);
        return back()->with('info', 'Session Clear Successfully!');
    }
}

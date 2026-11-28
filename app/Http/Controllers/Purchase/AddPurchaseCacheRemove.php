<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Services\Purchase\PurchaseCartService;
use Illuminate\Support\Facades\Redis;

class AddPurchaseCacheRemove extends Controller
{
    public function __invoke(PurchaseCartService $cartService)
    {
        $headerInfo = $cartService->getHeader();
        if ($headerInfo && isset($headerInfo['supplier_id'])) {
            $cartService->clearCart($headerInfo['supplier_id']);
        } else {
            Redis::del($cartService->purchaseHeaderKey());
        }

        return back()->with('info', 'Session Clear Successfully!');
    }
}

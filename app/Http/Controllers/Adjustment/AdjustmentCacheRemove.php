<?php

namespace App\Http\Controllers\Adjustment;

use App\Http\Controllers\Controller;
use App\Services\Adjustment\AdjustmentCartService;

class AdjustmentCacheRemove extends Controller
{
    public function __invoke(AdjustmentCartService $cartService)
    {
        $cartService->clearCart();

        return redirect()->route('admin.quantity-adjustments.create')
            ->with('info', 'Cart cleared successfully!');
    }
}

<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseReturnEnableController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Purchase $purchase)
    {
        $purchase->update([
            'edit_status' => $purchase->edit_status == 1 ? 0 : 1
        ]);

        return back()->with('success', 'Return ' . ($purchase->edit_status == 1 ? 'Enabled' : 'Disabled') . ' Successfully!');
    }
}

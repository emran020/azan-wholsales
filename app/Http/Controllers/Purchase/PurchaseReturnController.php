<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchase-return-create', ['only' => ['__invoke']]);
    }
    public function __invoke(Request $request)
    {
        $request->session()->forget('return_purchase_data');
        $billers = Auth::user();
        return view('admin.pages.purchases.return-invoice', compact('billers'));
    }
}

<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceReturnController extends Controller
{
 function __construct()
    {
       
        $this->middleware('permission:returns-create', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request)
    {
        if (!$request->session()->has('error') && !$request->session()->has('errors')) {
            $request->session()->forget('product_order_data');
        }
        $billers = Auth::user();
        return view('admin.pages.sales.return.create', compact('billers'));
    }
}

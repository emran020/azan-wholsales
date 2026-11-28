<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SalesCreateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales-create', ['only' => ['__invoke']]);
    }
    public function __invoke()
    {
        $key        = $this->ordersKey($userId, $orderId);
        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        // $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $districts = District::orderBy('district_name', 'ASC')->get();
        $packetsize = PacketSize::orderBy('id', 'ASC')->get();
        return view('admin.pages.sales.create', compact('billers', 'warehouses', 'products', 'taxes', 'districts', 'packetsize'));
    }
}

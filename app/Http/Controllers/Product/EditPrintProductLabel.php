<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorHTML;

class EditPrintProductLabel extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $product = Product::with('onlineProductPrice')->find($id);
        $warehouses = Warehouse::get();
        return view('admin.pages.product.edit-print-label', compact('product', 'warehouses'));
    }
}

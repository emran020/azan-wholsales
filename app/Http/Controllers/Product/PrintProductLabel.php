<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorSVG;


class PrintProductLabel extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $data['product'] = Product::with('onlineProductPrice')->find($id);
        $generator = new BarcodeGeneratorSVG();

        $data['berCode'] = $generator->getBarcode(
            $data['product']->sku,
            $generator::TYPE_CODE_128,
            2,
            24
        );

        return view('admin.pages.product.print-label', compact('data'));
    }
}

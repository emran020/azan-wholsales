<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Picqer\Barcode\BarcodeGeneratorSVG;

class PrintEditPrintProductLabel extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $data['product']['top_title'] = $request->top_title;
        $data['product']['bangla'] = $request->bangla;
        $data['product']['warehouse'] = $request->warehouse;
        $data['product']['address'] = $request->address;
        $data['product']['sku'] = $request->sku;
        $data['product']['show_sku'] = $request->show_sku;
        $data['product']['name'] = $request->name;
        $data['product']['mrp'] = $request->mrp;
        $data['product']['bsti'] = $request->bsti;
        $data['product']['mfg_date'] = $request->mfg_date;
        $data['product']['exp_date'] = $request->exp_date;
        $data['product']['bds_no'] = $request->bds_no;

        if (!empty($data['product']['sku'] && $data['product']['show_sku'])) {
            $generator = new BarcodeGeneratorSVG();
            $data['berCode'] = $generator->getBarcode(
                $data['product']['sku'],
                $generator::TYPE_CODE_128,
                2,
                24
            );
        }
        return view('admin.pages.product.print-edit-label', compact('data'));
    }
}

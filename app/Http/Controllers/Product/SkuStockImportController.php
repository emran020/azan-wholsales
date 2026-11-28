<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;

class SkuStockImportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:products-list|products-create|products-edit|products-delete');
    }

    public function __invoke()
    {
        return view('admin.pages.product.sku-stock-import');
    }
}

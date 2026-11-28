<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductQuantityAdjustmentReportExport implements FromView, ShouldAutoSize
{
    protected $data;
    protected $product;
    protected $filters;

    public function __construct($data, $product = null, $filters = [])
    {
        $this->data = $data;
        $this->product = $product;
        $this->filters = $filters;
    }

    public function view(): View
    {
        return view('admin.pages.product.product-quantity-adjustment-excel', [
            'data' => $this->data,
            'product' => $this->product,
            'filters' => $this->filters,
        ]);
    }
}

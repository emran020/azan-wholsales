<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ProductReportExport implements FromView
{
    public function __construct($data, $filters = [])
    {
        $this->data = $data;
        $this->filters = $filters;
    }
    public function view(): View
    {
        return view('admin.pages.reports.product.productReportExcel',[
            'data' => $this->data,
            'filters' => $this->filters,
        ]);

    }
}

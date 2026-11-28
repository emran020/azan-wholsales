<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SalesDetailsExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('admin.pages.product.sales-details-excel',
        [
            'data' => $this->data
        ]);
    }

    public function pdf(): View
    {
        return view('admin.pages.product.sales-details-excel',[
            'data' => $this->data
        ]);

    }

}

<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SalesExport implements  FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.reports.sales.sales-excel',[
            'data' => $this->data
        ]);

    }

    public function pdf(): View
    {
        return view('admin.pages.reports.sales.pdf',[
            'data' => $this->data
        ]);

    }
}

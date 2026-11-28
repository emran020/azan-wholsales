<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SalesItemExport implements FromView
{

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('admin.pages.reports.sales.item-excel',
        [
            'data' => $this->data
        ]);
    }

    public function pdf(): View
    {
        return view('admin.pages.reports.sales.item-pdf',[
            'data' => $this->data
        ]);

    }
}

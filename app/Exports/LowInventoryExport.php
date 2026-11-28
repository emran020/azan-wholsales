<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LowInventoryExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.reports.inventory.low-excel',[
            'data' => $this->data
        ]);
    }

    public function low_pdf(): View
    {
        return view('admin.pages.reports.inventory.low-pdf',[
            'data' => $this->data
        ]);

    }
}

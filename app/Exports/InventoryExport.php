<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InventoryExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.reports.inventory.excel',[
            'data' => $this->data
        ]);

    }

    public function inventory_pdf(): View
    {
        return view('admin.pages.reports.inventory.pdf',[
            'data' => $this->data
        ]);

    }


}

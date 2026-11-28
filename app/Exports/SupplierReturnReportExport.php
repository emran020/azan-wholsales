<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SupplierReturnReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.people.supplier.returnExel',[
            'data' => $this->data,
            'r_start_date' => $this->data['r_start_date'],
            'r_end_date' => $this->data['r_end_date'],
        ]);
    }
}

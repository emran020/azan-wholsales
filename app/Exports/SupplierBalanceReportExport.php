<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SupplierBalanceReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.people.supplier.balanceExel',[
            'data' => $this->data,
            'b_start_date' => $this->data['b_start_date'],
            'b_end_date' => $this->data['b_end_date']
        ]);
    }
}

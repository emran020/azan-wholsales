<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

use Maatwebsite\Excel\Concerns\FromCollection;

class ExpenseExport implements FromView
{
    
     public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.reports.balance_report.expense-excel',[
            'data' => $this->data
        ]);

    }

    public function pdf(): View
    {
        return view('admin.pages.reports.balance_report.expense-pdf',[
            'data' => $this->data
        ]);

    }
}

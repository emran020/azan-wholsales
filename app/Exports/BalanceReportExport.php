<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BalanceReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.reports.balance_report.balance-excel',[
            'data' => $this->data
        ]);

    }

    public function pdf(): View
    {
        return view('admin.pages.reports.balance_report.balance-pdf',[
            'data' => $this->data
        ]);

    }
}

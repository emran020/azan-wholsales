<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ResellerBalanceReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.people.reseller.balanceExel',[
            'data' => $this->data
        ]);
    }
}

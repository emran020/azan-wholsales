<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SupplierPurchaseReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.people.supplier.purchaseExel',[
            'data' => $this->data,
            's_start_date' => $this->data['s_start_date'],
            's_end_date' => $this->data['s_end_date']
        ]);
    }
}

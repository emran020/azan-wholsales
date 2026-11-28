<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AllCustomerReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
        $this->start_date = $data['start_date'];
        $this->end_date = $data['end_date'];
        $this->warehouse = $data['warehouse'];
        $this->payment_status = $data['payment_status'];
    }
    public function view(): View
    {
        return view('admin.pages.reports.customer.allCustomerReportExcel',[
            'data' => $this->data,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'warehouse' => $this->warehouse,
            'payment_status' => $this->payment_status
        ]);

    }
}

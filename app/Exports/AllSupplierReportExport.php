<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AllSupplierReportExport implements FromView
{
    public function __construct($data, $start_date, $end_date, $search_text, $payment_status)
    {
        $this->data = $data;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->search_text = $search_text;
        $this->payment_status = $payment_status;
    }
    public function view(): View
    {
        return view('admin.pages.reports.supplier.allSupplierReportExcel',[
            'data' => $this->data,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'search_text' => $this->search_text,
            'payment_status' => $this->payment_status,
        ]);

    }
}

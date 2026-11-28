<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SupplierPaymentReportExport implements FromView
{
    public function __construct($data, $payment_sum, $supplier = null, $p_start_date = null, $p_end_date = null)
    {
        $this->data = $data;
        $this->payment_sum = $payment_sum;
        $this->supplier = $supplier;
        $this->p_start_date = $p_start_date;
        $this->p_end_date = $p_end_date;
    }
    public function view(): View
    {
        return view('admin.pages.people.supplier.paymentExel',[
            'data' => $this->data,
            'payment_sum' => $this->payment_sum,
            'supplier' => $this->supplier,
            'p_start_date' => $this->p_start_date,
            'p_end_date' => $this->p_end_date
        ]);
    }
}

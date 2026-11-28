<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CustomerBalanceReportExport implements FromView
{
    public function __construct($data, $customer, $start_date, $end_date)
    {
        $this->data = $data;
        $this->customer = $customer;
        $this->start_date = $start_date;
        $this->end_date = $end_date;

    }
    public function view(): View
    {
        return view('admin.pages.people.customer.balanceExel', [
            'data' => $this->data,
            'customer' => $this->customer,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ]);
    }
}

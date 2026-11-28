<?php
namespace App\Exports\Payments\Customer;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\View\View;

class CustomerPaymentExport implements FromView
{
    protected $data;
    protected $totalPayment;
    protected $totalCount;

    public function __construct($data, $totalPayment, $totalCount)
    {
        $this->data = $data;
        $this->totalPayment = $totalPayment;
        $this->totalCount = $totalCount;
    }

 public function view(): View
{
    return view('admin.pages.people.customer-payment.excel', [
        'data' => $this->data,
        'totalPayment' => $this->totalPayment,
        'totalCount' => $this->totalCount
    ]);
}

}
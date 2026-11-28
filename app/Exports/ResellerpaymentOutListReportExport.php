<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ResellerpaymentOutListReportExport implements FromView, ShouldAutoSize
{
    protected $paymentout;

    public function __construct($paymentout)
    {
        $this->paymentout = $paymentout;
    }

    public function view(): View
    {
        return view('admin.pages.people.reseller.paymentout_excel', [
            'paymentout' => $this->paymentout,
        ]);
    }
}

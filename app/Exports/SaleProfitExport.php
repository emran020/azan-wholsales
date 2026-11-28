<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SaleProfitExport implements FromView, ShouldAutoSize
{
    public $data;
    public $totals;
    public $filters;

    public function __construct($data, $totals = [], $filters = [])
    {
        $this->data = $data;
        $this->totals = $totals;
        $this->filters = $filters;
    }

    public function view(): View
    {
        return view('admin.pages.reports.sales.sales-profit-excel', [
            'data'    => $this->data,
            'totals'  => $this->totals,
            'filters' => $this->filters,
        ]);
    }
}

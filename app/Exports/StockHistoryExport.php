<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StockHistoryExport implements FromView, ShouldAutoSize
{
    protected $histories;
    protected $product;
    protected $filters;

    public function __construct($histories, $product = null, $filters = [])
    {
        $this->histories = $histories;
        $this->product = $product;
        $this->filters = $filters;
    }

    public function view(): View
    {
        return view('admin.pages.product.stock-history-excel', [
            'histories' => $this->histories,
            'product' => $this->product,
            'filters' => $this->filters,
        ]);
    }
}


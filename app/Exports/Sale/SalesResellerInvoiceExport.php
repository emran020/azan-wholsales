<?php

namespace App\Exports\Sale;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class SalesResellerInvoiceExport extends DefaultValueBinder implements FromView, ShouldAutoSize, WithCustomValueBinder
{
    protected $data;
    protected $sales_return;

    public function __construct($data, $sales_return)
    {
        $this->data = $data;
        $this->sales_return = $sales_return;
    }

    public function bindValue(Cell $cell, $value)
    {
        // If the value is a long number (likely an EAN/SKU), force it to be a string
        if (is_numeric($value) && strlen((string)$value) > 10) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function view(): View
    {
        return view('admin.pages.sales.reseller-invoice-excel', [
            'data' => $this->data,
            'sales_return' => $this->sales_return
        ]);
    }
}

<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class ResellerInvoiceExport extends DefaultValueBinder implements FromView, ShouldAutoSize, WithCustomValueBinder
{
    protected $invoice;
    protected $orderDetails;

    public function __construct($invoice, $orderDetails)
    {
        $this->invoice = $invoice;
        $this->orderDetails = $orderDetails;
    }

    public function bindValue(Cell $cell, $value)
    {
        if (is_numeric($value) && strlen((string)$value) > 10) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function view(): View
    {
        return view('admin.pages.people.reseller.invoice-excel', [
            'invoice' => $this->invoice,
            'orderDetails' => $this->orderDetails,
        ]);
    }
}

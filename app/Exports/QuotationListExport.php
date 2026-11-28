<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class QuotationListExport extends DefaultValueBinder implements FromView, ShouldAutoSize, WithCustomValueBinder
{
    protected $quotes;
    protected $filters;

    public function __construct($quotes, $filters = [])
    {
        $this->quotes = $quotes;
        $this->filters = $filters;
    }

    public function bindValue(Cell $cell, $value)
    {
        if (is_numeric($value) && strlen((string) $value) > 10) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function view(): View
    {
        return view('admin.pages.quotation.list_excel', [
            'quotes' => $this->quotes,
            'filters' => $this->filters,
        ]);
    }
}


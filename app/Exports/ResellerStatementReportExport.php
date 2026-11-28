<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ResellerStatementReportExport extends DefaultValueBinder implements
    FromView,
    ShouldAutoSize,
    WithCustomValueBinder,
    WithColumnFormatting,
    WithStyles,
    WithTitle
{
    protected array $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    public function bindValue(Cell $cell, $value)
    {
        // Keep phone numbers / payment out transaction IDs with leading zeros or >10 digits as strings
        if (is_string($value)) {
            $trimmed = trim($value);
            if (
                (strlen($trimmed) > 1 && $trimmed[0] === '0' && ctype_digit($trimmed))
                || (ctype_digit($trimmed) && strlen($trimmed) > 10)
            ) {
                $cell->setValueExplicit($trimmed, DataType::TYPE_STRING);
                return true;
            }
        }

        return parent::bindValue($cell, $value);
    }

    public function columnFormats(): array
    {
        return [
            'F' => '"BDT"#,##0.00;"-BDT"#,##0.00',
            'G' => '"BDT"#,##0.00;"-BDT"#,##0.00',
            'H' => '"BDT"#,##0.00;"-BDT"#,##0.00',
            'I' => '"BDT"#,##0.00;"-BDT"#,##0.00',
            'J' => '"BDT"#,##0.00;"-BDT"#,##0.00',
            'K' => '"BDT"#,##0.00;"-BDT"#,##0.00',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestRow();
        if ($highestRow >= 7) {
            $sheet->getStyle("E7:E{$highestRow}")->getAlignment()->setWrapText(true);
        }

        return [];
    }

    public function title(): string
    {
        return 'Statement Report';
    }

    public function view(): View
    {
        return view('admin.pages.people.reseller.statementExcel', $this->reportData);
    }
}

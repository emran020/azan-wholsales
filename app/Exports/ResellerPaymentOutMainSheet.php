<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ResellerPaymentOutMainSheet implements FromArray, WithStyles, WithTitle
{
    protected $paymentout;
    protected array $rows = [];
    protected array $sectionRows = [];
    protected array $orderRows = [];
    protected array $productHeaderRows = [];
    protected array $negativeProfitRows = [];
    protected int $ordersHeaderRow = 0;
    protected int $totalsRow = 0;

    public function __construct($paymentout)
    {
        $this->paymentout = $paymentout;
    }

    public function array(): array
    {
        if (!empty($this->rows)) {
            return $this->rows;
        }

        $reseller = $this->paymentout->reseller;
        $store = $reseller?->resellerStores;
        $primaryAddress = $reseller?->resellerStoreAddresses->where('type', 'primary')->first();

        $this->rows[] = ['RESELLER PAYMENT OUT REPORT', '', '', '', '', '', '', ''];
        $this->rows[] = ['', '', '', '', '', '', '', ''];

        $this->addSection('RESELLER DETAILS');
        $this->rows[] = ['Reseller Name', $reseller?->name ?? 'N/A', '', '', 'Phone', $reseller?->phone ?? 'N/A', '', ''];
        $this->rows[] = ['Email', $reseller?->email ?? 'N/A', '', '', 'Store Name', $store?->store_name ?? 'N/A', '', ''];
        $this->rows[] = ['Store Phone', $store?->store_phone ?? 'N/A', '', '', 'Store Address', $primaryAddress?->address ?? 'N/A', '', ''];
        $this->rows[] = ['', '', '', '', '', '', '', ''];

        $this->addSection('PAYMENT OUT DETAILS');
        $this->rows[] = ['Payment Out No', $this->paymentout->payment_number, '', '', 'Payment Date', $this->paymentout->date, '', ''];
        $this->rows[] = ['Payment By', $this->paymentout->payment_by ?? 'N/A', '', '', 'Net Payment Amount', (float) $this->paymentout->amount, '', ''];
        $this->rows[] = ['Payment Info', $this->paymentInfo(), '', '', '', '', '', ''];
        $this->rows[] = ['Status', $this->getStatusLabel(), '', '', 'Adjusted', $this->hasAdjustedOrders() ? 'Adjusted' : '—', '', ''];
        $this->rows[] = ['', '', '', '', '', '', '', ''];

        $this->addSection('SELECTED ORDERS AND PRODUCTS');
        $this->ordersHeaderRow = count($this->rows) + 1;
        $this->rows[] = ['SL', 'Order ID', 'Date', 'Warehouse', 'Quantity', 'Reseller Total', 'Customer Total', 'Profit', 'Status'];

        foreach ($this->paymentout->payments->values() as $index => $payment) {
            $order = $payment->order;
            $profit = (float) $payment->amount;
            $orderRow = count($this->rows) + 1;
            $this->orderRows[] = $orderRow;

            if ($profit < 0) {
                $this->negativeProfitRows[] = $orderRow;
            }

            $this->rows[] = [
                $index + 1,
                $this->formatOrderNumber($order, $payment->sales_id),
                $order?->order_date ?? $payment->date,
                $order?->warehouse?->name ?? 'N/A',
                (float) ($order?->total_qty ?? 0),
                (float) (($order?->total_amount ?? 0) + ($order?->shipping_charge ?? 0)),
                (float) (($order?->customer_sub_total ?? 0) + ($order?->customer_shipping_charge ?? 0)),
                $profit,
                $order?->adjusted_at ? 'Adjusted' : '—',
            ];

            if ($order && $order->order_items->isNotEmpty()) {
                $this->productHeaderRows[] = count($this->rows) + 1;
                $this->rows[] = ['', 'Product Name', 'SKU', '', 'Quantity', 'Unit Price', 'Line Total', '', ''];

                foreach ($order->order_items as $item) {
                    $this->rows[] = [
                        '',
                        $item->product_name ?? $item->product?->name ?? 'N/A',
                        $item->product_sku ?? $item->product?->sku ?? 'N/A',
                        '',
                        (float) $item->quantity,
                        (float) $item->price,
                        (float) $item->total_amount,
                        '',
                        '',
                    ];
                }
            } else {
                $this->rows[] = ['', 'No products found for this order', '', '', '', '', '', '', ''];
            }

            $this->rows[] = ['', '', '', '', '', '', '', '', ''];
        }

        $this->totalsRow = count($this->rows) + 1;
        $this->rows[] = [
            'TOTALS',
            'Selected Orders',
            $this->paymentout->payments->count(),
            '',
            'Net Profit',
            (float) $this->paymentout->payments->sum('amount'),
            'Payment Out',
            (float) $this->paymentout->amount,
            $this->hasAdjustedOrders() ? 'Full Adjustment' : 'Partial Adjustment',
        ];

        return $this->rows;
    }

    public function title(): string
    {
        return 'Payment Out Report';
    }

    public function styles(Worksheet $sheet): array
    {
        $this->array();
        $lastRow = count($this->rows);

        $sheet->mergeCells('A1:I1');
        foreach ($this->sectionRows as $row) {
            $sheet->mergeCells("A{$row}:I{$row}");
            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '1E3A8A']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']],
            ]);
        }
        $sheet->mergeCells('B12:I12');

        $sheet->freezePane('A16');
        $sheet->getStyle("A1:I{$lastRow}")->getAlignment()->setVertical('top');
        $sheet->getStyle("B1:I{$lastRow}")->getAlignment()->setWrapText(true);
        $sheet->getStyle("E16:I{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle('F11')->getNumberFormat()->setFormatCode('#,##0.00');

        $sheet->getColumnDimension('A')->setWidth(17);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(16);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(16);
        $sheet->getColumnDimension('I')->setWidth(14);
        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->getRowDimension(12)->setRowHeight(32);

        foreach ($this->orderRows as $row) {
            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E8F1FB']],
                'borders' => ['bottom' => ['borderStyle' => 'thin', 'color' => ['rgb' => '9FBAD0']]],
            ]);
        }

        foreach ($this->productHeaderRows as $row) {
            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '166534']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DCFCE7']],
            ]);
        }

        foreach ($this->negativeProfitRows as $row) {
            $sheet->getStyle("H{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FEE2E2']],
            ]);
        }

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E3A8A']],
                'alignment' => ['horizontal' => 'center'],
            ],
            "A{$this->ordersHeaderRow}:I{$this->ordersHeaderRow}" => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E3A8A']],
                'alignment' => ['horizontal' => 'center'],
            ],
            "A{$this->totalsRow}:I{$this->totalsRow}" => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']],
                'borders' => ['top' => ['borderStyle' => 'medium', 'color' => ['rgb' => '1E3A8A']]],
            ],
            'A4:A7' => ['font' => ['bold' => true]],
            'E4:E7' => ['font' => ['bold' => true]],
            'A10:A12' => ['font' => ['bold' => true]],
            'E10:E11' => ['font' => ['bold' => true]],
        ];
    }

    private function addSection(string $title): void
    {
        $this->sectionRows[] = count($this->rows) + 1;
        $this->rows[] = [$title, '', '', '', '', '', '', ''];
    }

    private function paymentInfo(): string
    {
        $value = str_ireplace(['<br>', '<br/>', '<br />'], "\n", $this->paymentout->payment_info ?? '');

        return trim(strip_tags($value)) ?: 'N/A';
    }

    private function formatOrderNumber($order, $fallbackId): string
    {
        if (!$order) {
            return 'Order #' . $fallbackId;
        }

        $orderId = (string) $order->id;
        $padding = strlen($orderId) < 7
            ? substr('000000', 0, 7 - strlen($orderId))
            : '';

        return 'ORD-' . date('Ymd', strtotime($order->order_date)) . '-' . $padding . $order->id;
    }

    private function getStatusLabel(): string
    {
        return match ($this->paymentout->status) {
            1 => 'Paid',
            2 => 'Partial',
            default => 'Due',
        };
    }

    private function hasAdjustedOrders(): bool
    {
        return $this->paymentout->payments->contains('order.adjusted_at', '!=', null);
    }
}

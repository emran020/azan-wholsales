<?php

namespace App\Exports;

use App\Models\Transfer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class OnlineTransferExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $request;
    private $rowNumber = 0;
    private $grandTotal = 0;

    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $request = $this->request;
        $transfers_query = Transfer::with([
            'transfer_items.product:id,name,sku',
            'fromWarehouse:id,name',
            'toWarehouse:id,name',
        ]);

        if ($this->request->filled('status')) {
            $transfers_query->where('online_transfer', $this->request->status);
        } else {
            $transfers_query->whereIn('online_transfer', [1, 2, 3]);
        }

        // Same filtering logic as OnlineTransferList Controller
        if (!$this->request->start_date && !$this->request->end_date && !$this->request->keyword) {
            // Default to today and yesterday
            $transfers_query->where('created_at', '>=', now()->subDays(1)->toDateString());
        }

        if ($this->request->keyword) {
            $keyword = $this->request->keyword;
            $searchId = $keyword;

            // Handle TRF-YYYYMMDD-ID format or padded ID
            if (preg_match('/TRF-\d{8}-(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            } elseif (preg_match('/^0+(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            }

            $transfers_query->where(function ($q) use ($keyword, $searchId) {
                $q->where('id', 'LIKE', "%" . $searchId . '%')
                    ->orWhere('reference_no', 'LIKE', "%" . $keyword . '%');
            });
        }

        if ($this->request->warehouse_id) {
            $transfers_query->where('warehouse_id',  $this->request->warehouse_id);
        } elseif (!$this->request->keyword) {
            // Exclude Online Sales from From Warehouse by default in initial view
            $transfers_query->where('warehouse_id', '!=', 1);
        }

        if ($this->request->to_warehouse_id) {
            $transfers_query->where('to_warehouse_id',  $this->request->to_warehouse_id);
        } elseif (!$this->request->keyword) {
            // Force Online Sales as destination by default in initial view
            $transfers_query->where('to_warehouse_id', 1);
        }

        if ($request->start_date && !$request->keyword) {
            $transfers_query->where('created_at', '>=', $request->start_date);
        }
        if ($request->end_date && !$request->keyword) {
            $transfers_query->where('created_at', '<=', $request->end_date);
        }

        return $transfers_query->orderBy('id', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'SL',
            'Date',
            'Transfer ID',
            'Reference No',
            'Product SKU',
            'Product Name',
            'From Warehouse',
            'To Warehouse',
            'Total Quantity',
            'Status'
        ];
    }

    public function map($transfer): array
    {
        $firstItem = $transfer->transfer_items->first();
        $product = $firstItem ? $firstItem->product : null;
        
        // Formatted ID: TRF-YYYYMMDD-000000ID
        $extrastr = $transfer->id;
        if (strlen($transfer->id) < 6) {
            $extrastr = substr('000000', 0, floor(6 - strlen($transfer->id)));
        }
        $formattedId = 'TRF-' . $transfer->created_at->format('Ymd') . '-' . $extrastr . $transfer->id;

        // Status logic matching the UI
        $status = 'Pending';
        if ($transfer->online_transfer == 2) {
            $status = 'Forward To Online';
        } elseif ($transfer->online_transfer == 3) {
            $status = 'Received';
        }

        $this->rowNumber++;

        $totalQuantity = $transfer->transfer_items->sum('unit_quantity');
        $this->grandTotal += $totalQuantity;

        return [
            $this->rowNumber,
            $transfer->created_at->format('Y-m-d h:i:s A'),
            $formattedId,
            $transfer->reference_no,
            $product->sku ?? '',
            $product->name ?? '',
            $transfer->fromWarehouse->name ?? '',
            $transfer->toWarehouse->name ?? '',
            $totalQuantity,
            $status
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $startDate = $this->request->start_date ?: 'N/A';
                $endDate = $this->request->end_date ?: 'N/A';

                $event->sheet->insertNewRowBefore(1, 2);
                $event->sheet->mergeCells('A1:J1');
                $event->sheet->setCellValue('A1', "Report Period: $startDate to $endDate");
                $event->sheet->getDelegate()->getStyle('A1')->getFont()->setBold(true);

                $lastRow = $this->rowNumber + 4; 
                
                $event->sheet->append([
                    '', // SL
                    '', // Date
                    '', // Transfer ID
                    '', // Reference No
                    '', // SKU
                    '', // Name
                    '', // From
                    'Total =', // To
                    $this->grandTotal, // Total Quantity
                    '' // Status
                ]);

                // Bold the total row
                $event->sheet->getDelegate()->getStyle('A' . ($lastRow) . ':J' . ($lastRow))->getFont()->setBold(true);
            },
        ];
    }
}

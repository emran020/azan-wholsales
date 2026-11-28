<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class ProductStockBySkuExport implements FromCollection, WithHeadings, WithMapping, WithStrictNullComparison, WithEvents
{
    protected $products;
    protected $warehouses;
    protected $notFoundSkus;

    public function __construct($products, $warehouses, $notFoundSkus = [])
    {
        $this->products = $products;
        $this->warehouses = $warehouses;
        $this->notFoundSkus = $notFoundSkus;
    }

    public function collection()
    {
        return $this->products;
    }

    public function headings(): array
    {
        $headings = ['SKU', 'Product Name', 'Wholesale Price', 'Cost Price', 'Country'];
        foreach ($this->warehouses as $warehouse) {
            $headings[] = $warehouse->name;
        }
        $headings[] = 'Total Stock';

        return $headings;
    }

    public function map($product): array
    {
        $quantities = $product->productPrices->groupBy('warehouse_id')->map->sum('quantity');

        $row = [
            $product->sku,
            $product->name,
            $product->wholesale_price,
            $product->last_cost_price,
            $product->manufactureCountry?->name,
        ];
        foreach ($this->warehouses as $warehouse) {
            $row[] = (int) $quantities->get($warehouse->id, 0);
        }
        $row[] = (int) $quantities->sum();

        return $row;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                if (empty($this->notFoundSkus)) {
                    return;
                }

                $sheet = $event->sheet->getDelegate();
                $row = $sheet->getHighestRow() + 2;

                $sheet->setCellValueExplicit('A' . $row, 'SKUs Not Found:', DataType::TYPE_STRING);
                $row++;

                foreach ($this->notFoundSkus as $sku) {
                    $sheet->setCellValueExplicit('A' . $row, $sku, DataType::TYPE_STRING);
                    $row++;
                }
            },
        ];
    }
}

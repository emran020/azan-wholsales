<?php

namespace App\Http\Controllers\Product;

use App\Exports\ProductStockBySkuExport;
use App\Http\Controllers\Controller;
use App\Imports\SkuStockImport;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SkuStockExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:products-list|products-create|products-edit|products-delete');
    }

    public function __invoke(Request $request)
    {
        $request->validate([
            'sku_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $rows = Excel::toArray(new SkuStockImport, $request->file('sku_file'));

        $skus = [];
        foreach ($rows as $sheet) {
            foreach ($sheet as $rowIndex => $row) {
                if ($rowIndex === 0) {
                    continue;
                }
                foreach ($row as $cell) {
                    $cell = $this->normalizeSku($cell);
                    if ($cell === '' || strtolower($cell) === 'sku') {
                        continue;
                    }
                    if (!in_array($cell, $skus, true)) {
                        $skus[] = $cell;
                    }
                }
            }
        }

        if (empty($skus)) {
            return back()->with('error', 'No SKU found in the uploaded file.');
        }

        $exact = Product::with('productPrices', 'manufactureCountry')
            ->whereIn('sku', $skus)
            ->get();

        $skuMap = $exact->keyBy('sku');

        $strippedMap = [];
        foreach ($skus as $sku) {
            if ($skuMap->has($sku)) {
                continue;
            }
            $strip = ltrim($sku, '0');
            if ($strip === '' || preg_match('/^\d+$/', $strip) !== 1) {
                continue;
            }
            $strippedMap[$strip] = $sku;
        }

        $extra = collect();
        if ($strippedMap) {
            $extra = Product::with('productPrices', 'manufactureCountry')
                ->whereNotIn('sku', $skuMap->keys()->all())
                ->whereRaw(
                    "TRIM(LEADING '0' FROM sku) IN (" . implode(',', array_fill(0, count($strippedMap), '?')) . ")",
                    array_keys($strippedMap)
                )
                ->get()
                ->keyBy(fn($product) => ltrim($product->sku, '0'));
        }

        $products = collect();
        $seen = [];
        foreach ($skus as $sku) {
            $product = $skuMap->get($sku) ?? $extra->get(ltrim($sku, '0'));
            if ($product === null) {
                continue;
            }
            if (isset($seen[$product->id])) {
                continue;
            }
            $seen[$product->id] = true;
            $products->push($product);
        }

        if ($products->isEmpty()) {
            $unmatched = implode(', ', array_slice($skus, 0, 5));
            return back()->with('error', 'No product matched the uploaded SKUs (' . count($skus) . ' SKUs found, first: ' . $unmatched . '). Please make sure the SKU column contains valid product SKUs. Note: Excel drops leading zeros from numeric SKUs.');
        }

        $matchedSkusSet = $products->pluck('sku')->all();
        $strippedDbSet = collect($matchedSkusSet)->map(fn($sku) => ltrim($sku, '0'))->all();

        $notFoundSkus = [];
        foreach ($skus as $sku) {
            $strip = ltrim($sku, '0');
            $found = in_array($sku, $matchedSkusSet, true)
                || ($strip !== '' && preg_match('/^\d+$/', $strip) === 1 && in_array($strip, $strippedDbSet, true));

            if (!$found) {
                $notFoundSkus[] = $sku;
            }
        }

        $excludedWarehouses = ['DNCC Eurasia', 'Eurasia Supplies', 'SH Distribution'];

        $warehouses = Warehouse::orderBy('id')
            ->whereNotIn('name', $excludedWarehouses)
            ->get(['id', 'name']);

        return Excel::download(new ProductStockBySkuExport($products, $warehouses, $notFoundSkus), 'Product-Stock.xlsx');
    }

    private function normalizeSku($value)
    {
        if ($value === null) {
            return '';
        }
        if (is_int($value)) {
            return (string) $value;
        }
        if (is_float($value)) {
            $num = $value;
            if (is_finite($num) && abs($num) < PHP_INT_MAX && (float) (int) $num === $num) {
                return (string) (int) $num;
            }
            return (string) $num;
        }
        $cell = trim((string) $value);
        if (preg_match('/^[+-]?\d+(?:\.\d+)?E[+-]?\d+$/i', $cell)) {
            $num = (float) $cell;
            if (is_finite($num) && abs($num) < PHP_INT_MAX && (float) (int) $num === $num) {
                return (string) (int) $num;
            }
            return (string) $num;
        }
        if (preg_match('/^[+-]?\d+\.0+$/', $cell)) {
            $cell = rtrim(rtrim($cell, '0'), '.');
            if ($cell === '' || $cell === '-' || $cell === '+') {
                return '';
            }
        }
        return $cell;
    }
}

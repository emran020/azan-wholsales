<?php

namespace App\Http\Controllers\Report;

use App\Exports\BrandReportExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class BrandReportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:brands-report', ['only' => ['getBrandReport', 'getBrandProductReport', 'brandProductCsv', 'brandProductPdf']]);
    }

    public function getBrandReport(Request $request)
    {
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();

        $data['brand_report'] = Brand::with(['product_order_item' => function ($q) use ($request) {
            $q->whereHas('order', function ($oq) {
                $oq->where('order_status', '!=', 0);
            })
                ->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')
                ->WithBrandFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                );
        }, 'product_purchase_item' => function ($q) use ($request) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                ->WithBrandFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                );
        }])
            ->when($request->brand_id, function ($q) use ($request) {
                $q->where('id', $request->brand_id);
            })
            ->get(['id', 'brand_name']);

        $request->session()->put('brand_report',  $data['brand_report']);

        return view('admin.pages.reports.brand.brand-report', compact('data', 'brand', 'warehouse'));
    }

    private function shouldShowTransferColumn(Request $request): bool
    {
        return !empty($request->warehouse_id);
    }

    private function buildBrandProductQuery(Request $request)
    {
        $brandId = $request->brand_id;
        $warehouseId = $request->warehouse_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $groupBy = (string) $request->input('group_by', '1');
        $soldSort = strtolower((string) $request->input('sold_sort', ''));
        $purchaseSort = strtolower((string) $request->input('purchase_sort', ''));
        $showTransfer = $this->shouldShowTransferColumn($request);

        // Purchase Quantity is always grouped by product across all warehouses
        $purchaseSub = DB::table('purchase_items')
            ->select('product_id', DB::raw('SUM(quantity) as purchase_qty'))
            ->whereNull('deleted_at')
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate . ' 00:00:00'))
            ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate . ' 23:59:59'))
            ->groupBy('product_id');

        if ($groupBy === '0') {
            $soldSub = DB::table('product_order_items')
                ->join('product_orders', 'product_orders.id', '=', 'product_order_items.product_order_id')
                ->select('product_order_items.product_id', 'product_order_items.warehouse_id', DB::raw('SUM(product_order_items.quantity) as sold_qty'))
                ->whereNull('product_order_items.deleted_at')
                ->whereNull('product_orders.deleted_at')
                ->where('product_orders.order_status', '!=', 0)
                ->when($startDate, fn ($q) => $q->where('product_order_items.created_at', '>=', $startDate . ' 00:00:00'))
                ->when($endDate, fn ($q) => $q->where('product_order_items.created_at', '<=', $endDate . ' 23:59:59'))
                ->when($warehouseId, fn ($q) => $q->where('product_order_items.warehouse_id', $warehouseId))
                ->groupBy('product_order_items.product_id', 'product_order_items.warehouse_id');

            $comboSoldSub = DB::table('combo_products')
                ->join('product_order_items', 'product_order_items.product_id', '=', 'combo_products.combo_product_id')
                ->join('product_orders', 'product_orders.id', '=', 'product_order_items.product_order_id')
                ->select(
                    'combo_products.product_id',
                    'product_order_items.warehouse_id',
                    DB::raw('SUM(product_order_items.quantity * COALESCE(combo_products.offer_quantity, 1)) as combo_sold_qty')
                )
                ->whereNull('combo_products.deleted_at')
                ->whereNull('product_order_items.deleted_at')
                ->whereNull('product_orders.deleted_at')
                ->where('product_orders.order_status', '!=', 0)
                ->when($startDate, fn ($q) => $q->where('product_order_items.created_at', '>=', $startDate . ' 00:00:00'))
                ->when($endDate, fn ($q) => $q->where('product_order_items.created_at', '<=', $endDate . ' 23:59:59'))
                ->when($warehouseId, fn ($q) => $q->where('product_order_items.warehouse_id', $warehouseId))
                ->groupBy('combo_products.product_id', 'product_order_items.warehouse_id');

            $adjSub = DB::table('quantity_adjustment_items')
                ->select(
                    'product_id',
                    'warehouse_id',
                    DB::raw("SUM(CASE WHEN type = 'addition' THEN quantity ELSE 0 END) as adj_add_qty"),
                    DB::raw("SUM(CASE WHEN type = 'subtraction' THEN quantity ELSE 0 END) as adj_sub_qty")
                )
                ->whereNull('deleted_at')
                ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate . ' 00:00:00'))
                ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate . ' 23:59:59'))
                ->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
                ->groupBy('product_id', 'warehouse_id');

            $query = DB::table('product_prices')
                ->join('products', 'products.id', '=', 'product_prices.product_id')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
                ->leftJoinSub($purchaseSub, 'pi', 'pi.product_id', '=', 'products.id')
                ->leftJoinSub($soldSub, 'poi', function ($join) {
                    $join->on('poi.product_id', '=', 'products.id')
                        ->on('poi.warehouse_id', '=', 'product_prices.warehouse_id');
                })
                ->leftJoinSub($comboSoldSub, 'cpoi', function ($join) {
                    $join->on('cpoi.product_id', '=', 'products.id')
                        ->on('cpoi.warehouse_id', '=', 'product_prices.warehouse_id');
                })
                ->leftJoinSub($adjSub, 'qai', function ($join) {
                    $join->on('qai.product_id', '=', 'products.id')
                        ->on('qai.warehouse_id', '=', 'product_prices.warehouse_id');
                });

            if ($showTransfer) {
                $transferInSub = DB::table('transfer_items')
                    ->join('transfers', 'transfers.id', '=', 'transfer_items.transfer_id')
                    ->select(
                        'transfer_items.product_id',
                        'transfers.to_warehouse_id as warehouse_id',
                        DB::raw("SUM(CASE WHEN transfers.adjustment_status = 'completed' THEN COALESCE(transfers.send_quantity, 0) ELSE transfer_items.unit_quantity END) as transfer_in_qty")
                    )
                    ->whereNull('transfer_items.deleted_at')
                    ->whereNull('transfers.deleted_at')
                    ->where('transfers.action', '!=', 'cancelled')
                    ->where('transfers.to_warehouse_id', $warehouseId)
                    ->whereColumn('transfers.warehouse_id', '!=', 'transfers.to_warehouse_id')
                    ->when($startDate, fn ($q) => $q->where('transfer_items.created_at', '>=', $startDate . ' 00:00:00'))
                    ->when($endDate, fn ($q) => $q->where('transfer_items.created_at', '<=', $endDate . ' 23:59:59'))
                    ->groupBy('transfer_items.product_id', 'transfers.to_warehouse_id');

                $transferOutSub = DB::table('transfer_items')
                    ->join('transfers', 'transfers.id', '=', 'transfer_items.transfer_id')
                    ->select(
                        'transfer_items.product_id',
                        'transfers.warehouse_id as warehouse_id',
                        DB::raw("SUM(CASE WHEN transfers.adjustment_status = 'completed' THEN COALESCE(transfers.send_quantity, 0) ELSE transfer_items.unit_quantity END) as transfer_out_qty")
                    )
                    ->whereNull('transfer_items.deleted_at')
                    ->whereNull('transfers.deleted_at')
                    ->where('transfers.action', '!=', 'cancelled')
                    ->where('transfers.warehouse_id', $warehouseId)
                    ->whereColumn('transfers.to_warehouse_id', '!=', 'transfers.warehouse_id')
                    ->when($startDate, fn ($q) => $q->where('transfer_items.created_at', '>=', $startDate . ' 00:00:00'))
                    ->when($endDate, fn ($q) => $q->where('transfer_items.created_at', '<=', $endDate . ' 23:59:59'))
                    ->groupBy('transfer_items.product_id', 'transfers.warehouse_id');

                $query->leftJoinSub($transferInSub, 'tri', function ($join) {
                    $join->on('tri.product_id', '=', 'products.id')
                        ->on('tri.warehouse_id', '=', 'product_prices.warehouse_id');
                })->leftJoinSub($transferOutSub, 'tro', function ($join) {
                    $join->on('tro.product_id', '=', 'products.id')
                        ->on('tro.warehouse_id', '=', 'product_prices.warehouse_id');
                });
            }

            $query->whereNull('product_prices.deleted_at')
                ->whereNull('products.deleted_at')
                ->where('products.product_type', 1)
                ->when($brandId, fn ($q) => $q->where('products.brand_id', $brandId))
                ->when($warehouseId, fn ($q) => $q->where('product_prices.warehouse_id', $warehouseId))
                ->select([
                    'products.id',
                    'products.name as product_name',
                    'products.sku',
                    'brands.brand_name',
                    'warehouses.name as warehouse_name',
                    DB::raw('COALESCE(pi.purchase_qty, 0) as purchase_qty'),
                    DB::raw($showTransfer ? 'COALESCE(tri.transfer_in_qty, 0) as transfer_in_qty' : '0 as transfer_in_qty'),
                    DB::raw($showTransfer ? 'COALESCE(tro.transfer_out_qty, 0) as transfer_out_qty' : '0 as transfer_out_qty'),
                    DB::raw('COALESCE(poi.sold_qty, 0) as sold_qty'),
                    DB::raw('COALESCE(cpoi.combo_sold_qty, 0) as combo_sold_qty'),
                    DB::raw('(COALESCE(poi.sold_qty, 0) + COALESCE(cpoi.combo_sold_qty, 0)) as total_sold_qty'),
                    DB::raw('COALESCE(qai.adj_add_qty, 0) as adj_add_qty'),
                    DB::raw('COALESCE(qai.adj_sub_qty, 0) as adj_sub_qty'),
                    DB::raw('COALESCE(product_prices.quantity, 0) as remaining_qty'),
                ])
                ->where(function ($q) use ($showTransfer) {
                    $q->whereRaw('COALESCE(pi.purchase_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(poi.sold_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(cpoi.combo_sold_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(qai.adj_add_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(qai.adj_sub_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(product_prices.quantity, 0) > 0');
                    if ($showTransfer) {
                        $q->orWhereRaw('COALESCE(tri.transfer_in_qty, 0) > 0')
                            ->orWhereRaw('COALESCE(tro.transfer_out_qty, 0) > 0');
                    }
                });
        } else {
            $soldSub = DB::table('product_order_items')
                ->join('product_orders', 'product_orders.id', '=', 'product_order_items.product_order_id')
                ->select('product_order_items.product_id', DB::raw('SUM(product_order_items.quantity) as sold_qty'))
                ->whereNull('product_order_items.deleted_at')
                ->whereNull('product_orders.deleted_at')
                ->where('product_orders.order_status', '!=', 0)
                ->when($startDate, fn ($q) => $q->where('product_order_items.created_at', '>=', $startDate . ' 00:00:00'))
                ->when($endDate, fn ($q) => $q->where('product_order_items.created_at', '<=', $endDate . ' 23:59:59'))
                ->when($warehouseId, fn ($q) => $q->where('product_order_items.warehouse_id', $warehouseId))
                ->groupBy('product_order_items.product_id');

            $comboSoldSub = DB::table('combo_products')
                ->join('product_order_items', 'product_order_items.product_id', '=', 'combo_products.combo_product_id')
                ->join('product_orders', 'product_orders.id', '=', 'product_order_items.product_order_id')
                ->select(
                    'combo_products.product_id',
                    DB::raw('SUM(product_order_items.quantity * COALESCE(combo_products.offer_quantity, 1)) as combo_sold_qty')
                )
                ->whereNull('combo_products.deleted_at')
                ->whereNull('product_order_items.deleted_at')
                ->whereNull('product_orders.deleted_at')
                ->where('product_orders.order_status', '!=', 0)
                ->when($startDate, fn ($q) => $q->where('product_order_items.created_at', '>=', $startDate . ' 00:00:00'))
                ->when($endDate, fn ($q) => $q->where('product_order_items.created_at', '<=', $endDate . ' 23:59:59'))
                ->when($warehouseId, fn ($q) => $q->where('product_order_items.warehouse_id', $warehouseId))
                ->groupBy('combo_products.product_id');

            $adjSub = DB::table('quantity_adjustment_items')
                ->select(
                    'product_id',
                    DB::raw("SUM(CASE WHEN type = 'addition' THEN quantity ELSE 0 END) as adj_add_qty"),
                    DB::raw("SUM(CASE WHEN type = 'subtraction' THEN quantity ELSE 0 END) as adj_sub_qty")
                )
                ->whereNull('deleted_at')
                ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate . ' 00:00:00'))
                ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate . ' 23:59:59'))
                ->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
                ->groupBy('product_id');

            $stockSub = DB::table('product_prices')
                ->select('product_id', DB::raw('SUM(quantity) as remaining_qty'))
                ->whereNull('deleted_at')
                ->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
                ->groupBy('product_id');

            $query = DB::table('products')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->leftJoinSub($purchaseSub, 'pi', 'pi.product_id', '=', 'products.id')
                ->leftJoinSub($soldSub, 'poi', 'poi.product_id', '=', 'products.id')
                ->leftJoinSub($comboSoldSub, 'cpoi', 'cpoi.product_id', '=', 'products.id')
                ->leftJoinSub($adjSub, 'qai', 'qai.product_id', '=', 'products.id')
                ->leftJoinSub($stockSub, 'pp', 'pp.product_id', '=', 'products.id');

            if ($showTransfer) {
                $transferInSub = DB::table('transfer_items')
                    ->join('transfers', 'transfers.id', '=', 'transfer_items.transfer_id')
                    ->select(
                        'transfer_items.product_id',
                        DB::raw("SUM(CASE WHEN transfers.adjustment_status = 'completed' THEN COALESCE(transfers.send_quantity, 0) ELSE transfer_items.unit_quantity END) as transfer_in_qty")
                    )
                    ->whereNull('transfer_items.deleted_at')
                    ->whereNull('transfers.deleted_at')
                    ->where('transfers.action', '!=', 'cancelled')
                    ->where('transfers.to_warehouse_id', $warehouseId)
                    ->whereColumn('transfers.warehouse_id', '!=', 'transfers.to_warehouse_id')
                    ->when($startDate, fn ($q) => $q->where('transfer_items.created_at', '>=', $startDate . ' 00:00:00'))
                    ->when($endDate, fn ($q) => $q->where('transfer_items.created_at', '<=', $endDate . ' 23:59:59'))
                    ->groupBy('transfer_items.product_id');

                $transferOutSub = DB::table('transfer_items')
                    ->join('transfers', 'transfers.id', '=', 'transfer_items.transfer_id')
                    ->select(
                        'transfer_items.product_id',
                        DB::raw("SUM(CASE WHEN transfers.adjustment_status = 'completed' THEN COALESCE(transfers.send_quantity, 0) ELSE transfer_items.unit_quantity END) as transfer_out_qty")
                    )
                    ->whereNull('transfer_items.deleted_at')
                    ->whereNull('transfers.deleted_at')
                    ->where('transfers.action', '!=', 'cancelled')
                    ->where('transfers.warehouse_id', $warehouseId)
                    ->whereColumn('transfers.to_warehouse_id', '!=', 'transfers.warehouse_id')
                    ->when($startDate, fn ($q) => $q->where('transfer_items.created_at', '>=', $startDate . ' 00:00:00'))
                    ->when($endDate, fn ($q) => $q->where('transfer_items.created_at', '<=', $endDate . ' 23:59:59'))
                    ->groupBy('transfer_items.product_id');

                $query->leftJoinSub($transferInSub, 'tri', 'tri.product_id', '=', 'products.id')
                    ->leftJoinSub($transferOutSub, 'tro', 'tro.product_id', '=', 'products.id');
            }

            $query->whereNull('products.deleted_at')
                ->where('products.product_type', 1)
                ->when($brandId, fn ($q) => $q->where('products.brand_id', $brandId))
                ->select([
                    'products.id',
                    'products.name as product_name',
                    'products.sku',
                    'brands.brand_name',
                    DB::raw('NULL as warehouse_name'),
                    DB::raw('COALESCE(pi.purchase_qty, 0) as purchase_qty'),
                    DB::raw($showTransfer ? 'COALESCE(tri.transfer_in_qty, 0) as transfer_in_qty' : '0 as transfer_in_qty'),
                    DB::raw($showTransfer ? 'COALESCE(tro.transfer_out_qty, 0) as transfer_out_qty' : '0 as transfer_out_qty'),
                    DB::raw('COALESCE(poi.sold_qty, 0) as sold_qty'),
                    DB::raw('COALESCE(cpoi.combo_sold_qty, 0) as combo_sold_qty'),
                    DB::raw('(COALESCE(poi.sold_qty, 0) + COALESCE(cpoi.combo_sold_qty, 0)) as total_sold_qty'),
                    DB::raw('COALESCE(qai.adj_add_qty, 0) as adj_add_qty'),
                    DB::raw('COALESCE(qai.adj_sub_qty, 0) as adj_sub_qty'),
                    DB::raw('COALESCE(pp.remaining_qty, 0) as remaining_qty'),
                ])
                ->where(function ($q) use ($showTransfer) {
                    $q->whereRaw('COALESCE(pi.purchase_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(poi.sold_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(cpoi.combo_sold_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(qai.adj_add_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(qai.adj_sub_qty, 0) > 0')
                        ->orWhereRaw('COALESCE(pp.remaining_qty, 0) > 0');
                    if ($showTransfer) {
                        $q->orWhereRaw('COALESCE(tri.transfer_in_qty, 0) > 0')
                            ->orWhereRaw('COALESCE(tro.transfer_out_qty, 0) > 0');
                    }
                });
        }

        if (in_array($soldSort, ['asc', 'desc'], true)) {
            $query->orderBy('sold_qty', $soldSort);
        } elseif (in_array($purchaseSort, ['asc', 'desc'], true)) {
            $query->orderBy('purchase_qty', $purchaseSort);
        } else {
            $query->orderBy('products.name', 'asc');
        }

        return $query;
    }

    public function getBrandProductReport(Request $request)
    {
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $groupBy = (string) $request->input('group_by', '1');
        $soldSort = strtolower((string) $request->input('sold_sort', ''));
        $purchaseSort = strtolower((string) $request->input('purchase_sort', ''));
        $showTransferColumn = $this->shouldShowTransferColumn($request);
        $perPageInput = $request->input('per_page', 25);
        $perPage = ($perPageInput === 'all') ? 100000 : max(1, (int) $perPageInput);

        $products = $this->buildBrandProductQuery($request)->paginate($perPage)->withQueryString();

        return view('admin.pages.reports.brand.brand-product-report', compact('products', 'brand', 'warehouse', 'groupBy', 'soldSort', 'purchaseSort', 'showTransferColumn', 'perPageInput'));
    }

    public function brandProductCsv(Request $request)
    {
        $products = $this->buildBrandProductQuery($request)->get();
        $showTransferColumn = $this->shouldShowTransferColumn($request);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Brand-Products-Wise-Report.csv"',
        ];

        return response()->streamDownload(function () use ($products, $showTransferColumn) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            $headerRow = [
                'SL',
                'Product Name',
                'Brand Name',
                'Purchase Quantity',
            ];
            if ($showTransferColumn) {
                $headerRow[] = 'Transfer In';
                $headerRow[] = 'Transfer Out';
            }
            $headerRow = array_merge($headerRow, [
                'Sold Quantity',
                'Combo Sale',
                'Adj. Add Qty',
                'Adj. Sub Qty',
                'Remaining Quantity',
            ]);
            fputcsv($handle, $headerRow);

            $totalPurchaseQty = 0;
            $totalTransferInQty = 0;
            $totalTransferOutQty = 0;
            $totalSoldQty = 0;
            $totalComboSoldQty = 0;
            $totalAdjAddQty = 0;
            $totalAdjSubQty = 0;
            $totalRemainingQty = 0;
            $countedProductIds = [];

            foreach ($products as $index => $item) {
                $purchaseQty = (float) ($item->purchase_qty ?? 0);
                $transferInQty = (float) ($item->transfer_in_qty ?? 0);
                $transferOutQty = (float) ($item->transfer_out_qty ?? 0);
                $soldQty = (float) ($item->sold_qty ?? 0);
                $comboSoldQty = (float) ($item->combo_sold_qty ?? 0);
                $adjAddQty = (float) ($item->adj_add_qty ?? 0);
                $adjSubQty = (float) ($item->adj_sub_qty ?? 0);
                $remainingQty = (float) ($item->remaining_qty ?? 0);

                if (!in_array($item->id, $countedProductIds, true)) {
                    $totalPurchaseQty += $purchaseQty;
                    $countedProductIds[] = $item->id;
                }
                $totalTransferInQty += $transferInQty;
                $totalTransferOutQty += $transferOutQty;
                $totalSoldQty += $soldQty;
                $totalComboSoldQty += $comboSoldQty;
                $totalAdjAddQty += $adjAddQty;
                $totalAdjSubQty += $adjSubQty;
                $totalRemainingQty += $remainingQty;

                $productLabel = $item->product_name;
                if (!empty($item->warehouse_name)) {
                    $productLabel .= ' (' . ucfirst($item->warehouse_name) . ')';
                }

                $row = [
                    $index + 1,
                    $productLabel,
                    $item->brand_name,
                    (int) $purchaseQty == $purchaseQty ? (int) $purchaseQty : number_format($purchaseQty, 2, '.', ''),
                ];
                if ($showTransferColumn) {
                    $row[] = (int) $transferInQty == $transferInQty ? (int) $transferInQty : number_format($transferInQty, 2, '.', '');
                    $row[] = (int) $transferOutQty == $transferOutQty ? (int) $transferOutQty : number_format($transferOutQty, 2, '.', '');
                }
                $row = array_merge($row, [
                    (int) $soldQty == $soldQty ? (int) $soldQty : number_format($soldQty, 2, '.', ''),
                    (int) $comboSoldQty == $comboSoldQty ? (int) $comboSoldQty : number_format($comboSoldQty, 2, '.', ''),
                    (int) $adjAddQty == $adjAddQty ? (int) $adjAddQty : number_format($adjAddQty, 2, '.', ''),
                    (int) $adjSubQty == $adjSubQty ? (int) $adjSubQty : number_format($adjSubQty, 2, '.', ''),
                    (int) $remainingQty == $remainingQty ? (int) $remainingQty : number_format($remainingQty, 2, '.', ''),
                ]);

                fputcsv($handle, $row);
            }

            $footerRow = [
                '',
                '',
                'Total',
                (int) $totalPurchaseQty == $totalPurchaseQty ? (int) $totalPurchaseQty : number_format($totalPurchaseQty, 2, '.', ''),
            ];
            if ($showTransferColumn) {
                $footerRow[] = (int) $totalTransferInQty == $totalTransferInQty ? (int) $totalTransferInQty : number_format($totalTransferInQty, 2, '.', '');
                $footerRow[] = (int) $totalTransferOutQty == $totalTransferOutQty ? (int) $totalTransferOutQty : number_format($totalTransferOutQty, 2, '.', '');
            }
            $footerRow = array_merge($footerRow, [
                (int) $totalSoldQty == $totalSoldQty ? (int) $totalSoldQty : number_format($totalSoldQty, 2, '.', ''),
                (int) $totalComboSoldQty == $totalComboSoldQty ? (int) $totalComboSoldQty : number_format($totalComboSoldQty, 2, '.', ''),
                (int) $totalAdjAddQty == $totalAdjAddQty ? (int) $totalAdjAddQty : number_format($totalAdjAddQty, 2, '.', ''),
                (int) $totalAdjSubQty == $totalAdjSubQty ? (int) $totalAdjSubQty : number_format($totalAdjSubQty, 2, '.', ''),
                (int) $totalRemainingQty == $totalRemainingQty ? (int) $totalRemainingQty : number_format($totalRemainingQty, 2, '.', ''),
            ]);
            fputcsv($handle, $footerRow);

            fclose($handle);
        }, 'Brand-Products-Wise-Report.csv', $headers);
    }

    public function brandProductPdf(Request $request)
    {
        $products = $this->buildBrandProductQuery($request)->get();
        $showTransferColumn = $this->shouldShowTransferColumn($request);
        $pdf = PDF::loadView('admin.pages.reports.brand.brandProductReportPdf', compact('products', 'showTransferColumn'));
        return $pdf->download('Brand-Products-Wise-Report.pdf');
    }

    public function brandExcel(Request $request)
    {
        $data['brand_report'] = $request->session()->get('brand_report');
        $exl = Excel::download(new BrandReportExport($data), 'Brand-Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function brandPdf(Request $request)
    {
        $data['brand_report'] = $request->session()->get('brand_report');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.brand.brandReportPdf', $data);
        return $pdf->download('Brand-Report.pdf');
    }
}

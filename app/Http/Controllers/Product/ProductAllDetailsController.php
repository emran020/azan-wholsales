<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductOrderItem;
use App\Models\ProductReturnItem;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturnItem;
use App\Models\QuantityAdjustmentItem;
use App\Models\QuotationItem;
use App\Models\TransferItem;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Exports\StockHistoryExport;
use App\Exports\ProductSalesReportExport;
use App\Exports\ProductComboSalesReportExport;
use App\Exports\ProductReturnReportExport;
use App\Exports\ProductPurchaseReportExport;
use App\Exports\ProductPurchaseReturnReportExport;
use App\Exports\ProductTransferReportExport;
use App\Exports\ProductQuatationReportExport;
use App\Exports\ProductQuantityAdjustmentReportExport;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ProductAllDetailsController extends Controller
{
    /**
     * Handle the incoming request for the initial product details view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int|string  $id
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $data['product'] = Product::with([
            'brand',
            'unit',
            'categories' => function ($query) {
                $query->with('parent');
            },
            'productPrices' => function ($query) {
                $query->with('warehouse');
            },
            'files',
            'productImages',
        ])
        ->withSum('purchase_item as total_purchase_quantity', 'quantity')
        ->withSum('purchase_item as total_purchase_cost', 'total_cost')
        ->findOrFail($id);

        $data['last_purchase'] = PurchaseItem::where('product_id', $id)->latest('id')->first();
        $data['last_purchase_cost'] = $data['last_purchase'] ? $data['last_purchase']->purchase_cost : $data['product']->last_purchase_cost;

        if ($data['product']->total_purchase_quantity > 0) {
            $data['product']->avg_cost = ceil($data['product']->total_purchase_cost / $data['product']->total_purchase_quantity);
        } else {
            $data['product']->avg_cost = $data['product']->cost_price;
        }
        $request->session()->put('sales', $data['product']);

        $data['has_combo'] = ComboProduct::where('product_id', $id)->exists();

        return view('admin.pages.product.latest-all-details', compact('data'));
    }

    /**
     * Asynchronously load individual tab contents via AJAX.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int|string  $id
     * @param  string  $tab
     * @return \Illuminate\Http\Response
     */
    public function loadTab(Request $request, $id, $tab)
    {
        $product = Product::select('id', 'name', 'sku', 'cost_price')->findOrFail($id);
        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();
        $data = [
            'product' => $product,
            'warehouses' => $warehouses,
        ];

        switch ($tab) {
            case 'stockHistories':
                $query = StockHistory::with([
                    'product',
                    'warehouse',
                    'user',
                    'biller',
                    'purchase.supplier',
                    'sale.customer',
                ])->where('product_id', $id);

                $this->applyStockHistoryFilters($query, $request);

                $data['histories'] = $query->orderBy('id', 'desc')
                    ->paginate(50, ['*'], 'stock_page')
                    ->withQueryString();

                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id', 'reference_type', 'action']);

                return view('admin.pages.product.tabs.stock-histories', compact('data'));

            case 'sales':
                $query = ProductOrderItem::orderBy('id', 'DESC')
                    ->with(['order' => function ($query) {
                        $query->with(['warehouse', 'customer', 'user']);
                    }])
                    ->whereHas('order', function ($query) {
                        $query->where('order_status', '!=', 0);
                    })
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applySalesFilters($query, $request);

                $data['sales'] = $query->paginate(50, ['*'], 'sales')->withQueryString();

                $summaryQuery = ProductOrderItem::whereHas('order', function ($query) {
                        $query->where('order_status', '!=', 0);
                    })
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');
                $this->applySalesFilters($summaryQuery, $request);

                $data['sales_summary'] = $summaryQuery->selectRaw('SUM(quantity) as total_qty, SUM(total_amount) as total_amount')->first();
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id', 'status']);

                return view('admin.pages.product.tabs.sales', compact('data'));

            case 'combo-sales':
                $comboProducts = ComboProduct::where('product_id', $id)->get()->keyBy('combo_product_id');
                $comboProductIds = $comboProducts->pluck('combo_product_id')->toArray();
                $data['combo_products'] = $comboProducts;

                $query = ProductOrderItem::orderBy('id', 'DESC')
                    ->with(['order' => function ($query) {
                        $query->with(['warehouse', 'customer', 'user']);
                    }])
                    ->whereHas('order', function ($query) {
                        $query->where('order_status', '!=', 0);
                    })
                    ->whereIn('product_id', $comboProductIds);

                $this->applyComboSalesFilters($query, $request);

                $data['ComboSales'] = $query->paginate(50, ['*'], 'combosales')->withQueryString();

                $summaryQuery = ProductOrderItem::whereHas('order', function ($query) {
                        $query->where('order_status', '!=', 0);
                    })
                    ->whereNull('deleted_at')
                    ->whereIn('product_id', $comboProductIds);
                $this->applyComboSalesFilters($summaryQuery, $request);

                $comboSalesGroups = $summaryQuery->select('product_id', DB::raw('SUM(quantity) as sum_qty'))
                    ->groupBy('product_id')
                    ->get();

                $totalComboQty = 0;
                foreach ($comboSalesGroups as $group) {
                    $offerQty = $comboProducts[$group->product_id]->offer_quantity ?? 1;
                    $totalComboQty += ($group->sum_qty * $offerQty);
                }

                $data['ComboSales_summary'] = (object)['total_qty' => $totalComboQty];
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id', 'status']);

                return view('admin.pages.product.tabs.combo-sales', compact('data'));

            case 'return':
                $query = ProductReturnItem::orderBy('id', 'DESC')
                    ->with(['product_return', 'customer', 'biller', 'warehouse'])
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applyReturnFilters($query, $request);

                $data['return'] = $query->paginate(50, ['*'], 'return')->withQueryString();

                $summaryQuery = ProductReturnItem::where('product_id', $id)->whereNull('deleted_at');
                $this->applyReturnFilters($summaryQuery, $request);

                $data['return_summary'] = $summaryQuery->selectRaw('SUM(quantity) as total_qty, SUM(price) as total_amount')->first();
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id']);

                return view('admin.pages.product.tabs.return', compact('data'));

            case 'purchases':
                $query = PurchaseItem::orderBy('purchase_id', 'DESC')
                    ->with(['purchase.supplier', 'supplier', 'warehouse'])
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applyPurchaseFilters($query, $request);

                $data['purchase'] = $query->paginate(50, ['*'], 'purchase')->withQueryString();

                $summaryQuery = PurchaseItem::where('product_id', $id)->whereNull('deleted_at');
                $this->applyPurchaseFilters($summaryQuery, $request);

                $data['purchase_summary'] = $summaryQuery->selectRaw('SUM(quantity) as total_qty, SUM(total_cost) as total_amount, (SUM(total_cost) / NULLIF(SUM(quantity), 0)) AS avg_cost')->first();
                $data['suppliers'] = Supplier::select('id', 'name')->orderBy('name')->get();
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id', 'supplier_id']);

                return view('admin.pages.product.tabs.purchases', compact('data'));

            case 'purchaseReturn':
                $query = PurchaseReturnItem::orderBy('id', 'DESC')
                    ->with('purchase_return', 'warehouse')
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applyPurchaseReturnFilters($query, $request);

                $data['purchase_return'] = $query->paginate(50, ['*'], 'purchase_return')->withQueryString();

                $summaryQuery = PurchaseReturnItem::where('product_id', $id)->whereNull('deleted_at');
                $this->applyPurchaseReturnFilters($summaryQuery, $request);

                $data['purchase_return_summary'] = $summaryQuery->selectRaw('SUM(quantity) as total_qty, SUM(total_cost) as total_amount')->first();
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id']);

                return view('admin.pages.product.tabs.purchase-return', compact('data'));

            case 'transfers':
                $query = TransferItem::orderBy('id', 'DESC')
                    ->with(['transfer' => function ($q) {
                        $q->with(['warehouse', 'toWarehouse']);
                    }])
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applyTransferFilters($query, $request);

                $data['transfer'] = $query->paginate(50, ['*'], 'transfer')->withQueryString();

                $summaryQuery = DB::table('transfer_items as ti')
                    ->join('transfers as t', 'ti.transfer_id', '=', 't.id')
                    ->leftJoin('warehouses as w1', 't.warehouse_id', '=', 'w1.id')
                    ->leftJoin('warehouses as w2', 't.to_warehouse_id', '=', 'w2.id')
                    ->where('ti.product_id', $id)
                    ->whereNull('ti.deleted_at');

                if ($request->filled('start_date')) {
                    $summaryQuery->whereDate('t.date', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $summaryQuery->whereDate('t.date', '<=', $request->end_date);
                }
                if ($request->filled('warehouse_id')) {
                    $summaryQuery->where(function ($q) use ($request) {
                        $q->where('t.warehouse_id', $request->warehouse_id)
                          ->orWhere('t.to_warehouse_id', $request->warehouse_id);
                    });
                }

                $data['transfer_summary'] = $summaryQuery->selectRaw('
                        w1.name as from_warehouse_name,
                        w2.name as to_warehouse_name,
                        SUM(ti.unit_quantity) as total_qty
                    ')
                    ->groupBy('t.warehouse_id', 'w1.name', 't.to_warehouse_id', 'w2.name')
                    ->get();

                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id']);

                return view('admin.pages.product.tabs.transfers', compact('data'));

            case 'quotes':
                $query = QuotationItem::orderBy('id', 'DESC')
                    ->with(['quotation' => function ($query) {
                        $query->with('biller', 'customer');
                    }])
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applyQuotationFilters($query, $request);

                $data['quotations'] = $query->paginate(50, ['*'], 'quotations')->withQueryString();

                $summaryQuery = QuotationItem::where('product_id', $id)->whereNull('deleted_at');
                $this->applyQuotationFilters($summaryQuery, $request);

                $data['quotation_summary'] = $summaryQuery->selectRaw('SUM(quantity) as total_qty, SUM(price) as total_amount')->first();
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id']);

                return view('admin.pages.product.tabs.quotes', compact('data'));

            case 'damages':
                $query = QuantityAdjustmentItem::orderBy('id', 'DESC')
                    ->with(['product', 'quantity_adjustment' => function ($query) {
                        $query->with('user', 'warehouse');
                    }])
                    ->where('product_id', $id)
                    ->whereNull('deleted_at');

                $this->applyAdjustmentFilters($query, $request);

                $data['quantity_adjustment'] = $query->paginate(50, ['*'], 'quantity_adjustment')->withQueryString();

                $summaryQuery = QuantityAdjustmentItem::where('product_id', $id)->whereNull('deleted_at');
                $this->applyAdjustmentFilters($summaryQuery, $request);

                $adjustment_summary = $summaryQuery->select('type', DB::raw('SUM(quantity) as total_quantity'))
                    ->groupBy('type')
                    ->get();

                $data['adjustment_addition'] = $adjustment_summary->where('type', 'addition')->first()->total_quantity ?? 0;
                $data['adjustment_subtraction'] = $adjustment_summary->where('type', 'subtraction')->first()->total_quantity ?? 0;
                $data['adjustment_summary'] = $data['adjustment_addition'] - $data['adjustment_subtraction'];
                $data['filters'] = $request->only(['start_date', 'end_date', 'warehouse_id', 'type']);

                return view('admin.pages.product.tabs.damages', compact('data'));

            case 'chart':
                $start = Carbon::now()->startOfMonth()->subMonths(11);
                $end = Carbon::now()->endOfMonth();

                $categories = [];
                $monthKeys = [];
                for ($i = 0; $i < 12; $i++) {
                    $date = $start->copy()->addMonths($i);
                    $categories[] = $date->format('F Y');
                    $monthKeys[] = $date->format('Y-m');
                }

                $salesData = DB::table('product_order_items as poi')
                    ->join('product_orders as po', 'poi.product_order_id', '=', 'po.id')
                    ->where('poi.product_id', $id)
                    ->where('po.order_status', '!=', 0)
                    ->whereNull('poi.deleted_at')
                    ->whereNull('po.deleted_at')
                    ->whereBetween('po.order_date', [$start->toDateString(), $end->toDateString()])
                    ->selectRaw("DATE_FORMAT(po.order_date, '%Y-%m') as month_key, SUM(poi.quantity) as total_sold")
                    ->groupBy('month_key')
                    ->pluck('total_sold', 'month_key')
                    ->all();

                $purchaseData = DB::table('purchase_items as pi')
                    ->leftJoin('purchases as p', 'pi.purchase_id', '=', 'p.id')
                    ->where('pi.product_id', $id)
                    ->whereNull('pi.deleted_at')
                    ->whereBetween(DB::raw('COALESCE(pi.purchase_date, p.purchase_date)'), [$start->toDateString(), $end->toDateString()])
                    ->selectRaw("DATE_FORMAT(COALESCE(pi.purchase_date, p.purchase_date), '%Y-%m') as month_key, SUM(pi.quantity) as total_purchased")
                    ->groupBy('month_key')
                    ->pluck('total_purchased', 'month_key')
                    ->all();

                $soldMonthly = [];
                $purchasedMonthly = [];
                foreach ($monthKeys as $key) {
                    $soldMonthly[] = isset($salesData[$key]) ? (float) $salesData[$key] : 0;
                    $purchasedMonthly[] = isset($purchaseData[$key]) ? (float) $purchaseData[$key] : 0;
                }

                $data['chart'] = [
                    'categories' => $categories,
                    'sold_qty' => $soldMonthly,
                    'sold_amount' => [],
                    'purchased_qty' => $purchasedMonthly,
                    'purchased_amount' => [],
                ];

                return view('admin.pages.product.tabs.chart', compact('data'));

            default:
                abort(404, 'Tab not found');
        }
    }

    /**
     * Resolve product instance safely from parameter, query or session.
     */
    protected function resolveProduct($id, Request $request)
    {
        $resolvedId = $id ?: ($request->id ?: ($request->product_id ?: optional($request->session()->get('sales'))->id));
        return Product::findOrFail($resolvedId);
    }

    // ==========================================
    // FILTER HELPERS
    // ==========================================

    protected function applyStockHistoryFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('reference_type')) {
            $query->where('reference_type', $request->reference_type);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        return $query;
    }

    protected function applySalesFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereHas('order', fn($q) => $q->whereDate('order_date', '>=', $request->start_date));
        }
        if ($request->filled('end_date')) {
            $query->whereHas('order', fn($q) => $q->whereDate('order_date', '<=', $request->end_date));
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        return $query;
    }

    protected function applyComboSalesFilters($query, Request $request)
    {
        return $this->applySalesFilters($query, $request);
    }

    protected function applyReturnFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereHas('product_return', fn($q) => $q->whereDate('return_date', '>=', $request->start_date));
        }
        if ($request->filled('end_date')) {
            $query->whereHas('product_return', fn($q) => $q->whereDate('return_date', '<=', $request->end_date));
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        return $query;
    }

    protected function applyPurchaseFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('purchase_date', '>=', $request->start_date)
                  ->orWhereHas('purchase', fn($pq) => $pq->whereDate('purchase_date', '>=', $request->start_date));
            });
        }
        if ($request->filled('end_date')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('purchase_date', '<=', $request->end_date)
                  ->orWhereHas('purchase', fn($pq) => $pq->whereDate('purchase_date', '<=', $request->end_date));
            });
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('supplier_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id)
                  ->orWhereHas('purchase', fn($pq) => $pq->where('supplier_id', $request->supplier_id));
            });
        }
        return $query;
    }

    protected function applyPurchaseReturnFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereHas('purchase_return', fn($q) => $q->whereDate('purchase_return_date', '>=', $request->start_date));
        }
        if ($request->filled('end_date')) {
            $query->whereHas('purchase_return', fn($q) => $q->whereDate('purchase_return_date', '<=', $request->end_date));
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        return $query;
    }

    protected function applyTransferFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereHas('transfer', fn($q) => $q->whereDate('date', '>=', $request->start_date));
        }
        if ($request->filled('end_date')) {
            $query->whereHas('transfer', fn($q) => $q->whereDate('date', '<=', $request->end_date));
        }
        if ($request->filled('warehouse_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('warehouse_id', $request->warehouse_id)
                  ->orWhere('to_warehouse_id', $request->warehouse_id);
            });
        }
        return $query;
    }

    protected function applyQuotationFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereHas('quotation', fn($q) => $q->whereDate('quotation_date', '>=', $request->start_date));
        }
        if ($request->filled('end_date')) {
            $query->whereHas('quotation', fn($q) => $q->whereDate('quotation_date', '<=', $request->end_date));
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        return $query;
    }

    protected function applyAdjustmentFilters($query, Request $request)
    {
        if ($request->filled('start_date')) {
            $query->whereHas('quantity_adjustment', fn($q) => $q->whereDate('date', '>=', $request->start_date));
        }
        if ($request->filled('end_date')) {
            $query->whereHas('quantity_adjustment', fn($q) => $q->whereDate('date', '<=', $request->end_date));
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        return $query;
    }

    // ==========================================
    // EXPORT METHODS
    // ==========================================

    /**
     * Download filtered stock history as PDF.
     */
    public function stockHistoryPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = StockHistory::with([
            'product', 'warehouse', 'user', 'biller', 'purchase.supplier', 'sale.customer'
        ])->where('product_id', $product->id);

        $this->applyStockHistoryFilters($query, $request);
        $histories = $query->orderBy('id', 'desc')->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'reference_type', 'action']);

        $pdf = Pdf::loadView('admin.pages.product.stock-history-pdf', compact('histories', 'product', 'filters'));
        return $pdf->download('Stock-History-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered stock history as Excel.
     */
    public function stockHistoryExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = StockHistory::with([
            'product', 'warehouse', 'user', 'biller', 'purchase.supplier', 'sale.customer'
        ])->where('product_id', $product->id);

        $this->applyStockHistoryFilters($query, $request);
        $histories = $query->orderBy('id', 'desc')->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'reference_type', 'action']);

        return Excel::download(
            new StockHistoryExport($histories, $product, $filters),
            'Stock-History-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered sales as PDF.
     */
    public function salesPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order.warehouse', 'order.customer', 'order.user'])
            ->whereHas('order', fn($q) => $q->where('order_status', '!=', 0))
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applySalesFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'status']);

        $pdf = Pdf::loadView('admin.pages.product.product-sales-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Sales-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered sales as Excel.
     */
    public function salesExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order.warehouse', 'order.customer', 'order.user'])
            ->whereHas('order', fn($q) => $q->where('order_status', '!=', 0))
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applySalesFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'status']);

        return Excel::download(
            new ProductSalesReportExport($data, $product, $filters),
            'Product-Sales-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered combo sales as PDF.
     */
    public function comboSalesPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $comboProducts = ComboProduct::where('product_id', $product->id)->get()->keyBy('combo_product_id');
        $comboProductIds = $comboProducts->pluck('combo_product_id')->toArray();

        $query = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order.warehouse', 'order.customer', 'order.user'])
            ->whereHas('order', fn($q) => $q->where('order_status', '!=', 0))
            ->whereIn('product_id', $comboProductIds)
            ->whereNull('deleted_at');

        $this->applyComboSalesFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'status']);

        $pdf = Pdf::loadView('admin.pages.product.product-combo-sales-pdf', compact('data', 'product', 'filters', 'comboProducts'));
        return $pdf->download('Product-Combo-Sales-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered combo sales as Excel.
     */
    public function comboSalesExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $comboProducts = ComboProduct::where('product_id', $product->id)->get()->keyBy('combo_product_id');
        $comboProductIds = $comboProducts->pluck('combo_product_id')->toArray();

        $query = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order.warehouse', 'order.customer', 'order.user'])
            ->whereHas('order', fn($q) => $q->where('order_status', '!=', 0))
            ->whereIn('product_id', $comboProductIds)
            ->whereNull('deleted_at');

        $this->applyComboSalesFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'status']);

        return Excel::download(
            new ProductComboSalesReportExport($data, $product, $filters),
            'Product-Combo-Sales-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered return as PDF.
     */
    public function returnPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = ProductReturnItem::orderBy('id', 'DESC')
            ->with(['product_return', 'customer', 'biller', 'warehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyReturnFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        $pdf = Pdf::loadView('admin.pages.product.product-return-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Returns-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered return as Excel.
     */
    public function returnExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = ProductReturnItem::orderBy('id', 'DESC')
            ->with(['product_return', 'customer', 'biller', 'warehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyReturnFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        return Excel::download(
            new ProductReturnReportExport($data, $product, $filters),
            'Product-Returns-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered purchases as PDF.
     */
    public function purchasePdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = PurchaseItem::orderBy('purchase_id', 'DESC')
            ->with(['purchase.supplier', 'supplier', 'warehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyPurchaseFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'supplier_id']);

        $pdf = Pdf::loadView('admin.pages.product.product-purchase-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Purchases-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered purchases as Excel.
     */
    public function purchaseExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = PurchaseItem::orderBy('purchase_id', 'DESC')
            ->with(['purchase.supplier', 'supplier', 'warehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyPurchaseFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'supplier_id']);

        return Excel::download(
            new ProductPurchaseReportExport($data, $product, $filters),
            'Product-Purchases-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered purchase returns as PDF.
     */
    public function purchaseReturnPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = PurchaseReturnItem::orderBy('id', 'DESC')
            ->with('purchase_return', 'warehouse')
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyPurchaseReturnFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        $pdf = Pdf::loadView('admin.pages.product.product-purchase-return-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Purchase-Returns-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered purchase returns as Excel.
     */
    public function purchaseReturnExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = PurchaseReturnItem::orderBy('id', 'DESC')
            ->with('purchase_return', 'warehouse')
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyPurchaseReturnFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        return Excel::download(
            new ProductPurchaseReturnReportExport($data, $product, $filters),
            'Product-Purchase-Returns-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered transfers as PDF.
     */
    public function transferPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = TransferItem::orderBy('id', 'DESC')
            ->with(['transfer.warehouse', 'transfer.toWarehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyTransferFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        $pdf = Pdf::loadView('admin.pages.product.product-transfer-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Transfers-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered transfers as Excel.
     */
    public function transferExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = TransferItem::orderBy('id', 'DESC')
            ->with(['transfer.warehouse', 'transfer.toWarehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyTransferFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        return Excel::download(
            new ProductTransferReportExport($data, $product, $filters),
            'Product-Transfers-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered quotations as PDF.
     */
    public function quotationPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = QuotationItem::orderBy('id', 'DESC')
            ->with(['quotation.biller', 'quotation.customer'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyQuotationFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        $pdf = Pdf::loadView('admin.pages.product.product-quotation-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Quotations-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered quotations as Excel.
     */
    public function quotationExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = QuotationItem::orderBy('id', 'DESC')
            ->with(['quotation.biller', 'quotation.customer'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyQuotationFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id']);

        return Excel::download(
            new ProductQuatationReportExport($data, $product, $filters),
            'Product-Quotations-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }

    /**
     * Download filtered quantity adjustments as PDF.
     */
    public function quantityAdjustmentPdf(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = QuantityAdjustmentItem::orderBy('id', 'DESC')
            ->with(['product', 'quantity_adjustment.user', 'quantity_adjustment.warehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyAdjustmentFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'type']);

        $pdf = Pdf::loadView('admin.pages.product.product-quantity-adjustment-pdf', compact('data', 'product', 'filters'));
        return $pdf->download('Product-Damages-' . ($product->sku ?: $product->id) . '.pdf');
    }

    /**
     * Download filtered quantity adjustments as Excel.
     */
    public function quantityAdjustmentExcel(Request $request, $id = null)
    {
        $product = $this->resolveProduct($id, $request);
        $query = QuantityAdjustmentItem::orderBy('id', 'DESC')
            ->with(['product', 'quantity_adjustment.user', 'quantity_adjustment.warehouse'])
            ->where('product_id', $product->id)
            ->whereNull('deleted_at');

        $this->applyAdjustmentFilters($query, $request);
        $data = $query->get();
        $filters = $request->only(['start_date', 'end_date', 'warehouse_id', 'type']);

        return Excel::download(
            new ProductQuantityAdjustmentReportExport($data, $product, $filters),
            'Product-Damages-' . ($product->sku ?: $product->id) . '.xlsx'
        );
    }
}

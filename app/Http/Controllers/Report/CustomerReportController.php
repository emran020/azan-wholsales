<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllCustomerReportExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\Warehouse;
use App\Models\WholesaleCustomerPaymentHistory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class CustomerReportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:customer-report', ['only' => ['getCustomerReport']]);
    }
    public function getCustomerReport(Request $request)
    {
        $data['warehouse'] = Warehouse::select('id', 'name')->orderBy('name', 'ASC')->get();

        // Customers matching search / date / warehouse filters
        $customerQuery = $this->customerFilterQuery($request);

        // Per-customer balances (same rules as the customer all-details page),
        // restricted to the selected date range / warehouse when provided.
        $balances = $this->customerBalances($request, (clone $customerQuery)->select('customers.id'));

        // Payment status filter uses the corrected balance
        if ($request->filled('payment_status')) {
            $status = $request->payment_status;
            $matchedIds = $balances->filter(function ($b) use ($status) {
                return $status === 'due' ? $b['due'] > 0 : ($status === 'advance' ? $b['advance'] > 0 : true);
            })->keys()->all();
            $customerQuery->whereIn('customers.id', $matchedIds);
            $balances = $balances->only($matchedIds);
        }

        $data['customer_report'] = $customerQuery->orderBy('name', 'ASC')->latest()->paginate(100)->appends(request()->query());
        $data['balances'] = $balances;

        // Summary totals across all filtered customers (not only the current page)
        $total_sales_qty = $balances->sum('qty');
        $grand_total_sales = $balances->sum('sales');
        $grand_total_return = $balances->sum('returns');
        $grand_total_payment = $balances->sum('payments');
        $grand_total_due = $balances->sum('due');
        $grand_total_advance = $balances->sum('advance');

        return view('admin.pages.reports.customer.customer-report', compact('data', 'grand_total_payment', 'grand_total_sales', 'grand_total_return', 'total_sales_qty', 'grand_total_due', 'grand_total_advance'));
    }

    /**
     * Base customer query: search text, non-empty name, and (when a date/warehouse
     * filter is given) only customers that have sales in that period/warehouse.
     */
    private function customerFilterQuery(Request $request)
    {
        $query = Customer::query()->where('name', '!=', '');

        if ($request->filled('search_text')) {
            $search = $request->search_text;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('start_date') || $request->filled('end_date') || $request->filled('warehouse')) {
            $query->whereHas('product_orders', function ($q) use ($request) {
                $q->where('order_status', '!=', 0)
                    ->when($request->start_date, fn($sq) => $sq->where('order_date', '>=', $request->start_date))
                    ->when($request->end_date, fn($sq) => $sq->where('order_date', '<=', $request->end_date))
                    ->when($request->warehouse, fn($sq) => $sq->where('product_orders.warehouse_id', $request->warehouse));
            });
        }

        return $query;
    }

    /**
     * Balance per customer, mirroring CustomerController::prepareCustomerReportData:
     *   Total Amount = order grand_total + returns linked to those orders (gross sales)
     *   Return       = returns linked to those orders + returns without order
     *   Paid         = customer payments (same rules as details page) + wholesale payments
     *   Due/Advance  = Total Amount - Return - Paid
     * All parts are limited to the selected date range / warehouse when provided.
     */
    private function customerBalances(Request $request, $customerIdsQuery)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $warehouse = $request->warehouse;

        $orderFilter = function ($q) use ($start_date, $end_date, $warehouse) {
            $q->where('product_orders.order_status', '!=', 0)
                ->when($start_date, fn($sq) => $sq->where('product_orders.order_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('product_orders.order_date', '<=', $end_date))
                ->when($warehouse, fn($sq) => $sq->where('product_orders.warehouse_id', $warehouse));
        };

        // Sales (grand_total is already reduced by linked returns)
        $sales = ProductOrder::query()
            ->leftJoin('warehouses', 'product_orders.warehouse_id', '=', 'warehouses.id')
            ->where($orderFilter)
            ->whereIn('product_orders.customer_id', $customerIdsQuery)
            ->groupBy('product_orders.customer_id')
            ->selectRaw('product_orders.customer_id, GROUP_CONCAT(DISTINCT warehouses.name SEPARATOR ", ") as warehouse_names, SUM(product_orders.grand_total) as sales, SUM(product_orders.total_qty) as qty')
            ->get()->keyBy('customer_id');

        // Returns linked to the filtered orders
        $linkedReturns = ProductReturn::query()
            ->join('product_orders', 'product_returns.order_id', '=', 'product_orders.id')
            ->whereNull('product_returns.deleted_at')
            ->where($orderFilter)
            ->whereIn('product_returns.customer_id', $customerIdsQuery)
            ->groupBy('product_returns.customer_id')
            ->selectRaw('product_returns.customer_id, SUM(product_returns.total_amount) as amount')
            ->pluck('amount', 'customer_id');

        // Returns without an order (by return date)
        $unlinkedReturns = ProductReturn::query()
            ->whereNull('order_id')
            ->whereNull('deleted_at')
            ->when($start_date, fn($q) => $q->where('return_date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('return_date', '<=', $end_date))
            ->when($warehouse, fn($q) => $q->where('warehouse_id', $warehouse))
            ->whereIn('customer_id', $customerIdsQuery)
            ->groupBy('customer_id')
            ->selectRaw('customer_id, SUM(total_amount) as amount')
            ->pluck('amount', 'customer_id');

        // Customer payments (same rules as the details page)
        $payments = CustomerPayment::query()
            ->where(function ($q) {
                $q->whereHas('order', fn($oq) => $oq->where('warehouse_id', 1))
                    ->orWhere(function ($sq) {
                        $sq->where('wholesale_payment', 0)->whereNull('wholesale_customer_payment_id');
                    });
            })
            ->whereHas('order', function ($q) use ($warehouse) {
                $q->where('order_status', '!=', 0)
                    ->when($warehouse, fn($sq) => $sq->where('warehouse_id', $warehouse));
            })
            ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('date', '<=', $end_date))
            ->whereIn('customer_id', $customerIdsQuery)
            ->groupBy('customer_id')
            ->selectRaw('customer_id, SUM(amount) as amount')
            ->pluck('amount', 'customer_id');

        // Wholesale payments
        $wholesalePayments = WholesaleCustomerPaymentHistory::query()
            ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('date', '<=', $end_date))
            ->when($warehouse, function ($q) use ($warehouse) {
                $q->whereHas('customer_payments.order', fn($sq) => $sq->where('warehouse_id', $warehouse));
            })
            ->whereIn('customer_id', $customerIdsQuery)
            ->groupBy('customer_id')
            ->selectRaw('customer_id, SUM(amount) as amount')
            ->pluck('amount', 'customer_id');

        $customerIds = collect($sales->keys())
            ->merge($linkedReturns->keys())
            ->merge($unlinkedReturns->keys())
            ->merge($payments->keys())
            ->merge($wholesalePayments->keys())
            ->unique();

        return $customerIds->mapWithKeys(function ($id) use ($sales, $linkedReturns, $unlinkedReturns, $payments, $wholesalePayments) {
            $netSales = (float) ($sales[$id]->sales ?? 0);
            $linked = (float) ($linkedReturns[$id] ?? 0);
            $unlinked = (float) ($unlinkedReturns[$id] ?? 0);
            $paid = (float) ($payments[$id] ?? 0) + (float) ($wholesalePayments[$id] ?? 0);

            $grossSales = $netSales + $linked;
            $returns = $linked + $unlinked;
            $balance = $grossSales - $returns - $paid;

            return [$id => [
                'warehouse_names' => $sales[$id]->warehouse_names ?? null,
                'qty' => (float) ($sales[$id]->qty ?? 0),
                'sales' => $grossSales,
                'returns' => $returns,
                'payments' => $paid,
                'due' => $balance > 0 ? $balance : 0,
                'advance' => $balance < 0 ? abs($balance) : 0,
            ]];
        });
    }

    public function allCustomerReportPdf(Request $request)
    {
        $query = Customer::with(['product_order' => function ($q) use ($request) {
            $q->where('order_status', '!=', 0)
                ->when($request->start_date, function($sq) use ($request) {
                    $sq->where('order_date', '>=', $request->start_date);
                })
                ->when($request->end_date, function($sq) use ($request) {
                    $sq->where('order_date', '<=', $request->end_date);
                })
                ->when($request->warehouse, function($sq) use ($request) {
                    $sq->where('warehouse_id', $request->warehouse);
                })
                ->groupBy('customer_id')
                ->selectRaw('customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
        }]);

        if ($request->has('search_text') && $request->search_text != '') {
            $search = $request->search_text;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('start_date') || $request->filled('end_date') || $request->filled('warehouse') || $request->filled('payment_status')) {
            $query->whereHas('product_orders', function ($q) use ($request) {
                $q->where('order_status', '!=', 0)
                    ->when($request->start_date, function ($sq) use ($request) {
                        $sq->where('order_date', '>=', $request->start_date);
                    })
                    ->when($request->end_date, function ($sq) use ($request) {
                        $sq->where('order_date', '<=', $request->end_date);
                    })
                    ->when($request->warehouse, function ($sq) use ($request) {
                        $sq->where('warehouse_id', $request->warehouse);
                    });

                if ($request->filled('payment_status')) {
                    if ($request->payment_status == 'due') {
                        $q->havingRaw('SUM(grand_total) > SUM(paid)');
                    } elseif ($request->payment_status == 'advance') {
                        $q->havingRaw('SUM(paid) > SUM(grand_total)');
                    }
                }
            });
        }

        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        $data['warehouse'] = $request->warehouse ? Warehouse::find($request->warehouse)->name ?? '' : '';
        $data['payment_status'] = $request->payment_status;
        $data['customer_report'] = $query->where('name','!=', '')->orderBy('name', 'ASC')->latest()->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.customer.allCustomerReportPdf', $data);
        return $pdf->download('Customers-Report.pdf');
    }

    public function allCustomerReportExcel(Request $request)
    {
        $query = Customer::with(['product_order' => function ($q) use ($request) {
            $q->where('order_status', '!=', 0)
                ->when($request->start_date, function($sq) use ($request) {
                    $sq->where('order_date', '>=', $request->start_date);
                })
                ->when($request->end_date, function($sq) use ($request) {
                    $sq->where('order_date', '<=', $request->end_date);
                })
                ->when($request->warehouse, function($sq) use ($request) {
                    $sq->where('warehouse_id', $request->warehouse);
                })
                ->groupBy('customer_id')
                ->selectRaw('customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
        }]);

        if ($request->has('search_text') && $request->search_text != '') {
            $search = $request->search_text;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('start_date') || $request->filled('end_date') || $request->filled('warehouse') || $request->filled('payment_status')) {
            $query->whereHas('product_orders', function ($q) use ($request) {
                $q->where('order_status', '!=', 0)
                    ->when($request->start_date, function ($sq) use ($request) {
                        $sq->where('order_date', '>=', $request->start_date);
                    })
                    ->when($request->end_date, function ($sq) use ($request) {
                        $sq->where('order_date', '<=', $request->end_date);
                    })
                    ->when($request->warehouse, function ($sq) use ($request) {
                        $sq->where('warehouse_id', $request->warehouse);
                    });

                if ($request->filled('payment_status')) {
                    if ($request->payment_status == 'due') {
                        $q->havingRaw('SUM(grand_total) > SUM(paid)');
                    } elseif ($request->payment_status == 'advance') {
                        $q->havingRaw('SUM(paid) > SUM(grand_total)');
                    }
                }
            });
        }

        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        $data['warehouse'] = $request->warehouse ? Warehouse::find($request->warehouse)->name ?? '' : '';
        $data['payment_status'] = $request->payment_status;
        $data['customer_report'] = $query->where('name','!=', '')->orderBy('name', 'ASC')->latest()->get();
        $exl = Excel::download(new AllCustomerReportExport($data), 'Customers-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
}

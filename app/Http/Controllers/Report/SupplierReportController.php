<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllSupplierReportExport;
use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SupplierReportController extends Controller
{function __construct()
    {
        $this->middleware('permission:supplier-report', ['only' => ['getSupplierReport']]);
    }
  public function getSupplierReport(Request $request)
{
    $start_date = $request->start_date;
    $end_date = $request->end_date;
    $search = $request->search_text;
    $payment_status = $request->payment_status;

    $query = Supplier::query();

    // Total Purchases Count
    $query->withCount([
        'purchase as total_purchases' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }
    ]);

    // Total Purchase Qty
    $query->withSum([
        'purchase as total_purchase_qty' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }
    ], 'total_qty');

    // Total Purchase Return Qty
    $query->withSum([
        'purchase_return as total_purchase_return_qty' => function ($q) use ($start_date, $end_date) {
            $q->whereNull('purchase_id')
                ->when($start_date, fn($sq) => $sq->where('purchase_return_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('purchase_return_date', '<=', $end_date));
        }
    ], 'total_qty');

    // Total Purchase Amount
    $query->withSum([
        'purchase as total_amount_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }
    ], 'total_amount');

    // Total Purchase Return Amount
    $query->withSum([
        'purchase_return as total_return_sum' => function ($q) use ($start_date, $end_date) {
            $q->whereNull('purchase_id')
                ->when($start_date, fn($sq) => $sq->where('purchase_return_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('purchase_return_date', '<=', $end_date));
        }
    ], 'total_amount');

    // Total Discount
    $query->withSum([
        'purchase as discount_amount_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }
    ], 'discount_amount');

    // Total Paid
    $query->withSum([
        'supplier_payment as total_paid_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('date', '>=', $start_date))
                ->when($end_date, fn($sq) => $sq->where('date', '<=', $end_date));
        }
    ], 'amount');

    //Search Filter
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('company', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
        });
    }

    //Date Filter
    if ($start_date || $end_date) {

        $query->where(function ($q) use ($start_date, $end_date) {

            $q->whereHas('purchase', function ($sq) use ($start_date, $end_date) {

                $sq->when($start_date, fn($ssq) =>
                    $ssq->where('purchase_date', '>=', $start_date)
                )->when($end_date, fn($ssq) =>
                    $ssq->where('purchase_date', '<=', $end_date)
                );

            })->orWhereHas('supplier_payment', function ($sq) use ($start_date, $end_date) {

                $sq->when($start_date, fn($ssq) =>
                    $ssq->where('date', '>=', $start_date)
                )->when($end_date, fn($ssq) =>
                    $ssq->where('date', '<=', $end_date)
                );

            });

        });
    }

    //Payment Status Filter
    if ($payment_status == 'due') {

        $query->havingRaw("
            (
                COALESCE(total_amount_sum, 0)
                - COALESCE(discount_amount_sum, 0)
                - COALESCE(total_return_sum, 0)
                - COALESCE(total_paid_sum, 0)
            ) > 0
        ");

    } elseif ($payment_status == 'advance') {

        $query->havingRaw("
            (
                COALESCE(total_amount_sum, 0)
                - COALESCE(discount_amount_sum, 0)
                - COALESCE(total_return_sum, 0)
                - COALESCE(total_paid_sum, 0)
            ) < 0
        ");
    }

    //Clone Query for Summary
    $summary_query = clone $query;

    //Main Data
    $data['supplier_report'] = $query
        ->orderBy('name', 'ASC')
        ->paginate(100)
        ->appends(request()->query());

    //Global Totals
    $search_text = $request->search_text;

    // Total Payments
    $grand_total_payment = SupplierPayment::whereHas('supplier', function ($q) use ($search_text) {

        if ($search_text) {
            $q->where('name', 'LIKE', "%{$search_text}%")
                ->orWhere('company', 'LIKE', "%{$search_text}%")
                ->orWhere('phone', 'LIKE', "%{$search_text}%")
                ->orWhere('email', 'LIKE', "%{$search_text}%");
        }

    })
    ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
    ->when($end_date, fn($q) => $q->where('date', '<=', $end_date))
    ->sum('amount');

    //Purchase Query
    $purchase_query = Purchase::whereHas('supplier', function ($q) use ($search_text) {

        if ($search_text) {
            $q->where('name', 'LIKE', "%{$search_text}%")
                ->orWhere('company', 'LIKE', "%{$search_text}%")
                ->orWhere('phone', 'LIKE', "%{$search_text}%")
                ->orWhere('email', 'LIKE', "%{$search_text}%");
        }

    })
    ->when($start_date, fn($q) => $q->where('purchase_date', '>=', $start_date))
    ->when($end_date, fn($q) => $q->where('purchase_date', '<=', $end_date));

    $total_purchase = (clone $purchase_query)->sum('total_amount');

    $total_discount = (clone $purchase_query)->sum('discount_amount');

    $gross_purchase_qty = (clone $purchase_query)->sum('total_qty');

    $grand_total_purchase_count = (clone $purchase_query)->count();

    //Purchase Return Query

    $total_purchase_return_query = PurchaseReturn::whereHas('supplier', function ($q) use ($search_text) {

        if ($search_text) {
            $q->where('name', 'LIKE', "%{$search_text}%")
                ->orWhere('company', 'LIKE', "%{$search_text}%")
                ->orWhere('phone', 'LIKE', "%{$search_text}%")
                ->orWhere('email', 'LIKE', "%{$search_text}%");
        }

    })
    ->whereNull('purchase_id')
    ->when($start_date, fn($q) => $q->where('purchase_return_date', '>=', $start_date))
    ->when($end_date, fn($q) => $q->where('purchase_return_date', '<=', $end_date));

    $total_purchase_return = (clone $total_purchase_return_query)->sum('total_amount');

    $total_purchase_return_qty = (clone $total_purchase_return_query)->sum('total_qty');

    //Final Totals

    $grand_total_purchase = $total_purchase - $total_discount - $total_purchase_return;

    $grand_total_purchase_qty = $gross_purchase_qty - $total_purchase_return_qty;

    //Due & Advance Totals
    $global_stats = $summary_query->get();

    $grand_total_due = 0;

    $grand_total_advance = 0;

    foreach ($global_stats as $stat) {

        $net = (
            ($stat->total_amount_sum ?? 0)
            - ($stat->discount_amount_sum ?? 0)
            - ($stat->total_return_sum ?? 0)
            - ($stat->total_paid_sum ?? 0)
        );

        if ($net > 0) {

            $grand_total_due += $net;

        } else {

            $grand_total_advance += abs($net);
        }
    }

    return view(
        'admin.pages.reports.supplier.supplier-report',
        compact(
            'data',
            'grand_total_payment',
            'grand_total_purchase',
            'grand_total_purchase_qty',
            'grand_total_due',
            'grand_total_advance',
            'grand_total_purchase_count'
        )
    );
}
    public function allSupplierReportPdf(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $search = $request->search_text;
        $payment_status = $request->payment_status;

        $query = Supplier::query();

        $query->withSum(['purchase as total_purchases' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }], 'total_qty')->withSum(['purchase as total_amount_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }], 'total_amount')->withSum(['purchase_return as total_return_sum' => function ($q) use ($start_date, $end_date) {
            $q->whereNull('purchase_id')
              ->when($start_date, fn($sq) => $sq->where('purchase_return_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_return_date', '<=', $end_date));
        }], 'total_amount')->withSum(['purchase as discount_amount_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }], 'discount_amount')->withSum(['supplier_payment as total_paid_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('date', '<=', $end_date));
        }], 'amount');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('company', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($start_date || $end_date) {
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereHas('purchase', function ($sq) use ($start_date, $end_date) {
                    $sq->when($start_date, fn($ssq) => $ssq->where('purchase_date', '>=', $start_date))
                      ->when($end_date, fn($ssq) => $ssq->where('purchase_date', '<=', $end_date));
                })->orWhereHas('supplier_payment', function ($sq) use ($start_date, $end_date) {
                    $sq->when($start_date, fn($ssq) => $ssq->where('date', '>=', $start_date))
                      ->when($end_date, fn($ssq) => $ssq->where('date', '<=', $end_date));
                });
            });
        }


                if ($payment_status == 'due') {
            $query->havingRaw("
                (
                    COALESCE(total_amount_sum, 0)
                    - COALESCE(discount_amount_sum, 0)
                    - COALESCE(total_return_sum, 0)
                    - COALESCE(total_paid_sum, 0)
                ) > 0
            ");
        } elseif ($payment_status == 'advance') {
            $query->havingRaw("
                (
                    COALESCE(total_amount_sum, 0)
                    - COALESCE(discount_amount_sum, 0)
                    - COALESCE(total_return_sum, 0)
                    - COALESCE(total_paid_sum, 0)
                ) < 0
            ");
        }
        
        $data['supplier_report'] = $query->latest()->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.supplier.allSupplierReportPdf', array_merge($data, [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'search_text' => $search,
            'payment_status' => $payment_status,
        ]));
        return $pdf->download('Suppliers-Report.pdf');
    }
    public function allSupplierReportExcel(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $search = $request->search_text;
        $payment_status = $request->payment_status;

        $query = Supplier::query();

        $query->withSum(['purchase as total_purchases' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }], 'total_qty')->withSum(['purchase as total_amount_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }], 'total_amount')->withSum(['purchase_return as total_return_sum' => function ($q) use ($start_date, $end_date) {
            $q->whereNull('purchase_id')
              ->when($start_date, fn($sq) => $sq->where('purchase_return_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_return_date', '<=', $end_date));
        }], 'total_amount')->withSum(['purchase as discount_amount_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('purchase_date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('purchase_date', '<=', $end_date));
        }], 'discount_amount')->withSum(['supplier_payment as total_paid_sum' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($sq) => $sq->where('date', '>=', $start_date))
              ->when($end_date, fn($sq) => $sq->where('date', '<=', $end_date));
        }], 'amount');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('company', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($start_date || $end_date) {
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereHas('purchase', function ($sq) use ($start_date, $end_date) {
                    $sq->when($start_date, fn($ssq) => $ssq->where('purchase_date', '>=', $start_date))
                      ->when($end_date, fn($ssq) => $ssq->where('purchase_date', '<=', $end_date));
                })->orWhereHas('supplier_payment', function ($sq) use ($start_date, $end_date) {
                    $sq->when($start_date, fn($ssq) => $ssq->where('date', '>=', $start_date))
                      ->when($end_date, fn($ssq) => $ssq->where('date', '<=', $end_date));
                });
            });
        }

        if ($payment_status == 'due') {
            $query->havingRaw("
                (
                    COALESCE(total_amount_sum, 0)
                    - COALESCE(discount_amount_sum, 0)
                    - COALESCE(total_return_sum, 0)
                    - COALESCE(total_paid_sum, 0)
                ) > 0
            ");
        } elseif ($payment_status == 'advance') {
            $query->havingRaw("
                (
                    COALESCE(total_amount_sum, 0)
                    - COALESCE(discount_amount_sum, 0)
                    - COALESCE(total_return_sum, 0)
                    - COALESCE(total_paid_sum, 0)
                ) < 0
            ");
        }

        $data['supplier_report'] = $query->latest()->get();
        $exl = Excel::download(new AllSupplierReportExport($data, $start_date, $end_date, $search, $payment_status), 'Suppliers-Report.xlsx');
        if (ob_get_length()) {
            ob_end_clean();
        }
        return $exl;
    }
}

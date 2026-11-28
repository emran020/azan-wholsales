<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reseller;
use App\Models\CustomerPayment;
use App\Models\ProductOrder;
use App\Models\ResellerPayment;
use App\Models\ResellerPaymentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResellerPaymentController extends Controller
{
    public function index(Request $request)
    {
    $perPage = $request->get('per_page', 100);
    $search = $request->search;

    // Total Sales
    $salesSub = ProductOrder::selectRaw('
            reseller_id,
            SUM(grand_total) as total_sales
        ')
        ->where('order_status', '!=', 0)
        ->groupBy('reseller_id');

    // Customer Payments (Without Bulk)
    $paymentSub = CustomerPayment::join('product_orders', 'product_orders.id', '=', 'customer_payments.sales_id')
        ->selectRaw('
            product_orders.reseller_id,
            SUM(customer_payments.amount) as customer_total_paid_without_bulk
        ')
        ->whereNull('customer_payments.reseller_payment_history_id')
        ->groupBy('product_orders.reseller_id');

    // Bulk Payments
    $bulkPaymentSub = ResellerPaymentHistory::selectRaw('
            reseller_id,
            SUM(amount) as reseller_bulk_total_paid
        ')
        ->groupBy('reseller_id');

    $resellers = Reseller::query()
        ->with('resellerStores')
        ->leftJoinSub($salesSub, 'sales', function ($join) {
            $join->on('sales.reseller_id', '=', 'resellers.id');
        })
        ->leftJoinSub($paymentSub, 'payments', function ($join) {
            $join->on('payments.reseller_id', '=', 'resellers.id');
        })
        ->leftJoinSub($bulkPaymentSub, 'bulk_payments', function ($join) {
            $join->on('bulk_payments.reseller_id', '=', 'resellers.id');
        })
        ->select([
            'resellers.*',
            DB::raw('COALESCE(sales.total_sales,0) as total_sales'),
            DB::raw('COALESCE(payments.customer_total_paid_without_bulk,0) as customer_total_paid_without_bulk'),
            DB::raw('COALESCE(bulk_payments.reseller_bulk_total_paid,0) as reseller_bulk_total_paid'),
        ])
        ->where('resellers.status', 1)
        ->when($search, function ($q) use ($search) {
            $q->where(function ($query) use ($search) {
                $query->where('resellers.name', 'like', "%{$search}%")
                    ->orWhere('resellers.phone', 'like', "%{$search}%")
                    ->orWhereHas('resellerStores', function ($store) use ($search) {
                        $store->where('store_name', 'like', "%{$search}%");
                    });
            });
        })
        ->orderBy('resellers.name')
        ->paginate($perPage);

    return view('admin.pages.people.reseller-payment.index', [
        'data' => [
            'resellers' => $resellers
        ]
        ]);
    }

    public function getResellers(Request $request)
    {
        $search = $request->q;
        $query = Reseller::with('resellerStores')->where('status', 1);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhereHas('resellerStores', function ($sq) use ($search) {
                      $sq->where('store_name', 'like', "%$search%")
                         ->orWhere('phone', 'like', "%$search%");
                  });
            });
        }

        $resellers = $query->orderBy('name', 'ASC')
            ->limit(30)
            ->get()
            ->map(function ($r) {
                $text = $r->resellerStores->store_name ?? $r->name;
                if ($r->resellerStores && $r->resellerStores->store_name) {
                    $text .= " ($r->name)";
                }
                return ['id' => $r->id, 'reseller_name' => $r->resellerStores->store_name ?? $r->name, 'text' => $text];
            });

        return response()->json(['results' => $resellers]);
    }

    public function getPaymentHistory($id)
    {
        $bulkPayments = ResellerPaymentHistory::with(['customerPayments.order.warehouse'])
            ->where('reseller_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($ph) {
                return [
                    'payment_date' => $ph->date,
                    'amount' => $ph->amount,
                    'paid_by' => $ph->paid_by,
                    'type' => 'Bulk Payment',
                    'reference_no' => $ph->reference_no,
                ];
            });

        $directPayments = CustomerPayment::with('order.warehouse')
            ->whereNull('reseller_payment_history_id')
            ->whereHas('order', function ($q) use ($id) {
                $q->where('reseller_id', $id)->where('order_status', '!=', 0);
            })
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($cp) {
                return [
                    'payment_date' => $cp->date,
                    'amount' => $cp->amount,
                    'paid_by' => $cp->paid_by,
                    'type' => 'Order Payment',
                    'reference_no' => $cp->sales_id,
                ];
            });

        $allPayments = $bulkPayments->concat($directPayments)->sortByDesc('payment_date')->values();

        $view = view('admin.pages.people.reseller-payment.history', compact('allPayments'))->render();
        return response()->json(['html' => $view]);
    }

    public function getDueOrders(Request $request, $resellerId)
    {
        $orders = ProductOrder::with('packetsize')->where('reseller_id', $resellerId)
            ->where('order_status', '!=', 0)
            ->where('due', '>', 0)
            ->when($request->start_date, function ($q) use ($request) {
                $q->where('order_date', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($q) use ($request) {
                $q->where('order_date', '<=', $request->end_date);
            })
            ->orderBy('id', 'ASC')
            ->get();

        $orders->transform(function ($order) {
            $order->created_at_formatted = date('d-m-Y', strtotime($order->order_date ?? $order->created_at));
            $idStr = (string) $order->id;
            $padding = strlen($idStr) < 6 ? 6 : 7;
            $order->reference_formatted = 'ORD-' . date('Ymd', strtotime($order->order_date ?? $order->created_at)) . '-' . str_pad($idStr, $padding, '0', STR_PAD_LEFT);
            // packet_size_id is missing from db, using reseller_package_price
            $order->packet_charge = $order->reseller_package_price ?? 0;
            return $order;
        });

        return response()->json($orders);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        try {
            DB::transaction(function () use ($request) {
                // 1. Create reseller history record (total payment summary)
                $resellerPayment = ResellerPaymentHistory::create([
                    'reseller_id'    => $request->reseller,
                    'amount'         => $request->amount,
                    'date'           => $request->date,
                    'paid_by'        => $request->paid_by,
                    'pcc_no'         => $request->pcc_no,
                    'pcc_holder'     => $request->pcc_holder,
                    'phone'          => $request->phone,
                    'cheque_no'      => $request->cheque_no,
                    'mobile_banking' => $request->mobile_banking,
                    'note'           => $request->comment,
                    'status'         => 1,
                    'created_by'     => Auth::id(), // if schema supports it
                ]);

                $resellerPayment->update([
                    'reference_no' => 'PAY-' . date('Ymd', strtotime($request->date)) . '-' . strtoupper(substr($resellerPayment->id, -6)),
                ]);

                $selectedOrderIds = $request->selected_orders ?? [];

                if (!empty($selectedOrderIds)) {
                    $orders = ProductOrder::where('reseller_id', $request->reseller)
                        ->whereIn('id', $selectedOrderIds)
                        ->where('due', '>', 0)
                        ->where('order_status', '!=', 0)
                        ->orderBy('id', 'ASC')
                        ->lockForUpdate()
                        ->get();
                } else {
                    $orders = ProductOrder::where('reseller_id', $request->reseller)
                        ->where('due', '>', 0)
                        ->where('order_status', '!=', 0)
                        ->orderBy('id', 'ASC')
                        ->lockForUpdate()
                        ->get();
                }
                
                $remainingAmount = $request->amount;
                
                foreach ($orders as $order) {
                    if ($remainingAmount <= 0) {
                        break;
                    }

                    $payAmount = min($remainingAmount, $order->due);

                    $order->paid += $payAmount;
                    $order->due -= $payAmount;
                    if ((float) $order->due <= 0) {
                        $order->payment_status = 1;
                        $order->order_status = 5;

                        if ($order->reseller_id != 0 && !empty($order->reseller_store_id)) {
                            $order->customer_paid = (float) $order->customer_total_price - (float) $order->reseller_discount ?? 0;
                            $order->customer_due = 0;
                            $order->customer_payment_status = 1;
                        }
                    } elseif ((float) $order->paid > 0 && (float) $order->due > 0) {
                        $order->payment_status = 2;
                    } else {
                        $order->payment_status = 0;
                    }
                    $order->save();

                    CustomerPayment::create([
                        'customer_id'                   => $order->customer_id,
                        'sales_id'                      => $order->id,
                        'warehouse_id'                  => $order->warehouse_id,
                        'amount'                        => $payAmount,
                        'date'                          => $request->date,
                        'paid_by'                       => $request->paid_by,
                        'pcc_no'                        => $request->pcc_no,
                        'pcc_holder'                    => $request->pcc_holder,
                        'phone'                         => $request->phone,
                        'cheque_no'                     => $request->cheque_no,
                        'mobile_banking'                => $request->mobile_banking,
                        'note'                          => $request->comment,
                        'status'                        => 1,
                        'wholesale_payment'             => 1,
                        'reseller_payment_history_id'   => $resellerPayment->id
                    ]);

                    $remainingAmount -= $payAmount;
                }

            });

            return redirect(route('admin.resellers-payment.index'))->with('success', 'Reseller Payment Insert Successfully!!');
        } catch (\Exception $e) {
            return redirect(route('admin.resellers-payment.index'))->with('error', 'Reseller Payment Insert Failed!!');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request, $id)
    {
        // 
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        ResellerPaymentHistory::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}

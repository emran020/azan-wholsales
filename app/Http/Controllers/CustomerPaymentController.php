<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\ProductOrder;
use App\Models\Warehouse;
use App\Models\WholesaleCustomerPaymentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:customers-payment-list|customers-payment-create|customers-payment-edit|customers-payment-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customers-payment-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customers-payment-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customers-payment-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = $request->get('per_page') ?: 100;
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $search_text = $request->get('search_text');
        $warehouse = $request->get('warehouse');

        $data['customer'] = Customer::select('id', 'name')->where('name','!=', '')->orderBy('name', 'ASC')->limit(1000)->get();
        $data['warehouse'] = Warehouse::select('id', 'name')->orderBy('name', 'ASC')->get();
        $data['warehouse_for_customers'] = Warehouse::whereIn('id', [2, 3])->select('id', 'name')->orderBy('name', 'ASC')->get();

        $customerQuery = Customer::whereHas('customer_payment', function ($q) use ($start_date, $end_date, $warehouse, $search_text) {
            $q->when($start_date, fn($query) => $query->where('date', '>=', $start_date))
              ->when($end_date, fn($query) => $query->where('date', '<=', $end_date))
              ->when($warehouse, function ($query) use ($warehouse) {
                  $query->whereIn('sales_id', function ($q2) use ($warehouse) {
                      $q2->select('id')->from('product_orders')->where('warehouse_id', $warehouse);
                  });
              });
        })
        ->where('name','!=', '')
        ->orderBy('name', 'ASC');

        if ($search_text) {
            $customerQuery->where(function ($q) use ($search_text) {
                $q->where('name', 'LIKE', "%{$search_text}%")
                  ->orWhere('phone', 'LIKE', "%{$search_text}%")
                  ->orWhere('email', 'LIKE', "%{$search_text}%");
            });
        }

        $data['customers_with_payments'] = $customerQuery->with(['customer_payment' => function ($q) use ($start_date, $end_date, $warehouse) {
            $q->when($start_date, fn($query) => $query->where('date', '>=', $start_date))
              ->when($end_date, fn($query) => $query->where('date', '<=', $end_date))
              ->when($warehouse, function ($query) use ($warehouse) {
                  $query->whereIn('sales_id', function ($q2) use ($warehouse) {
                      $q2->select('id')->from('product_orders')->where('warehouse_id', $warehouse);
                  });
              })->with(['order' => function ($q){
                $q->select('id', 'warehouse_id');
              }]);
        }])
        ->where('name','!=', '')
        ->orderBy('name', 'ASC')
        ->latest()->paginate($per_page);

          // Calculate Grand Totals for all filtered results
        $summaryPaymentQuery = CustomerPayment::whereHas('customer', function ($q) use ($search_text) {
            if ($search_text) {
                $q->where('name', 'LIKE', "%{$search_text}%")
                  ->orWhere('phone', 'LIKE', "%{$search_text}%")
                  ->orWhere('email', 'LIKE', "%{$search_text}%");
            }
        })
        ->when($warehouse, function($query) use ($warehouse) {
            $query->whereIn('sales_id', function($q2) use ($warehouse) {
                $q2->select('id')->from('product_orders')->where('warehouse_id', $warehouse);
            });
        })
        ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
        ->when($end_date, fn($q) => $q->where('date', '<=', $end_date));

        $grand_total_payment = (clone $summaryPaymentQuery)->sum('amount');
        $grand_total_payment_count = (clone $summaryPaymentQuery)->count();

        return view('admin.pages.people.customer-payment.index', compact('data', 'grand_total_payment', 'grand_total_payment_count'));
    }

    public function paymentHistory(Request $request, $id)
    {
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        $customer = Customer::findOrFail($id);
        $payments = CustomerPayment::with('order')->where('customer_id', $id)
            ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('date', '<=', $end_date))
            ->latest()
            ->get();

        $view = view('admin.pages.people.customer-payment.history', compact('customer', 'payments'))->render();
        return response()->json(['html' => $view]);
    }

    public function getDueOrders($customerId)
    {
        $orders = ProductOrder::where('customer_id', $customerId)
            ->where('order_status', '!=', 0)
            ->where('due', '>', 0)
            ->whereIn('warehouse_id', [2, 3])
            ->orderBy('id', 'ASC')
            ->get(['id', 'reference_no', 'order_date', 'created_at', 'grand_total', 'paid', 'due']);

        $orders->transform(function ($order) {
            $order->created_at_formatted = date('d-m-Y', strtotime($order->order_date ?? $order->created_at));
            $idStr = (string) $order->id;
            $padding = strlen($idStr) < 6 ? 6 : 7;
            $order->reference_formatted = 'ORD-' . date('Ymd', strtotime($order->order_date ?? $order->created_at)) . '-' . str_pad($idStr, $padding, '0', STR_PAD_LEFT);
            return $order;
        });

        return response()->json($orders);
    }

    public function wholesalePaymentSales($id)
    {
        $wholesalePayment = WholesaleCustomerPaymentHistory::with(['customer_payments' => function ($q) {
            $q->with(['order.warehouse']);
        }])->findOrFail($id);

        $view = view('admin.pages.people.customer-payment.wholesale-sales-modal', compact('wholesalePayment'))->render();
        return response()->json(['html' => $view]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {  
        
        try {
            DB::transaction(function () use ($request) {
                // 1. Create wholesale history record (total payment summary)
                $wholesaleHistory = WholesaleCustomerPaymentHistory::create([
                    'customer_id'    => $request->customer,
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
                    'created_by'     => Auth::id(),
                ]);

                $wholesaleHistory->update([
                    'reference_no' => 'PAY-' . date('Ymd', strtotime($request->date)) . '-' . strtoupper(substr($wholesaleHistory->id, -6)),
                ]);

                $selectedOrderIds = $request->selected_orders ?? [];

                if (!empty($selectedOrderIds)) {
                    $orders = ProductOrder::where('customer_id', $request->customer)
                        ->whereIn('id', $selectedOrderIds)
                        ->where('due', '>', 0)
                        ->where('order_status', '!=', 0)
                        ->whereIn('warehouse_id', [2, 3])
                        ->orderBy('id', 'ASC')
                        ->lockForUpdate()
                        ->get();
                } else {
                    $orders = ProductOrder::where('customer_id', $request->customer)
                        ->where('due', '>', 0)
                        ->where('order_status', '!=', 0)
                        ->whereIn('warehouse_id', [2, 3])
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
                    } elseif ((float) $order->paid > 0 && (float) $order->due > 0) {
                        $order->payment_status = 2;
                    } else {
                        $order->payment_status = 0;
                    }
                    $order->save();

                    CustomerPayment::create([
                        'customer_id'                   => $request->customer,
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
                        'wholesale_customer_payment_id' => $wholesaleHistory->id,
                        'wholesale_payment'             => 1
                    ]);

                    $remainingAmount -= $payAmount;
                }

                if ($remainingAmount > 0) {
                    CustomerPayment::create([
                        'customer_id'                   => $request->customer,
                        'warehouse_id'                  => $request->warehouse ?? null,
                        'amount'                        => $remainingAmount,
                        'date'                          => $request->date,
                        'paid_by'                       => $request->paid_by,
                        'pcc_no'                        => $request->pcc_no,
                        'pcc_holder'                    => $request->pcc_holder,
                        'phone'                         => $request->phone,
                        'cheque_no'                     => $request->cheque_no,
                        'mobile_banking'                => $request->mobile_banking,
                        'note'                          => $request->comment,
                        'status'                        => 1,
                        'wholesale_customer_payment_id' => $wholesaleHistory->id,
                        'wholesale_payment'            => 1
                    ]);
                }
            });

            return redirect(route('admin.customers-payment.index'))->with('success', 'Customer Payment Insert Successfully!!');
        } catch (\Exception $e) {
            return redirect(route('admin.customers-payment.index'))->with('error', 'Customer Payment Insert Failed!!');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $data['customer'] = Customer::orderBy('id', 'DESC')->get();
            $data['customer_payment'] = CustomerPayment::findOrFail($id);
            $view = view('admin.pages.people.customer-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $customerPaymentData = [
            'customer_id' => $request->customer,
            'warehouse_id' => $request->warehouse ?? null,
            'amount' => $request->amount,
            'date' => $request->date,
            'paid_by' => $request->paid_by,
            'pcc_no' => $request->pcc_no,
            'pcc_holder' => $request->pcc_holder,
            'phone' => $request->phone,
            'cheque_no' => $request->cheque_no,
            'mobile_banking' => $request->mobile_banking,
            'note' => $request->comment,
            'status' => 1,
        ];
        // return $customerPaymentData;
        CustomerPayment::where('id', $id)->update($customerPaymentData);

        return redirect(route('admin.customers-payment.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        CustomerPayment::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}

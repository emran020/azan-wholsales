<?php

namespace App\Http\Controllers\Payments\Customer;

use App\Exports\Payments\Customer\CustomerPaymentExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CustomerPaymentExportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
         $per_page = $request->get('per_page') ?: 100;
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $search_text = $request->get('search_text');
        $warehouse = $request->get('warehouse');

        $data['customer'] = Customer::select('id', 'name')->where('name','!=', '')->orderBy('name', 'ASC')->limit(1000)->get();
        $data['warehouse'] = Warehouse::select('id', 'name')->orderBy('name', 'ASC')->get();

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
              });
        }])
        ->where('name','!=', '')
        ->orderBy('name', 'ASC')
        ->latest()->get();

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
        
        return Excel::download(new CustomerPaymentExport($data, $grand_total_payment, $grand_total_payment_count),'Customer Payment.xlsx');
    }
}

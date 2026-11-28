<?php

namespace App\Http\Controllers;

use App\Exports\SupplierPaymentExport;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class SupplierPaymentController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:supplier-payment-list|supplier-payment-create|supplier-payment-edit|supplier-payment-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:supplier-payment-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:supplier-payment-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:supplier-payment-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $per_page = $request->get('per_page') ?: 100;
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $search_text = $request->get('search_text');

        $data['supplier'] = Supplier::orderBy('name', 'ASC')->get();
        $data['warehouse'] = Warehouse::orderBy('name', 'ASC')->get();

        // Query suppliers who have payments, applying date filter inside relationship
        $supplierQuery = Supplier::whereHas('supplier_payment', function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($query) => $query->where('date', '>=', $start_date))
              ->when($end_date, fn($query) => $query->where('date', '<=', $end_date));
        });

        if ($search_text) {
            $supplierQuery->where(function ($q) use ($search_text) {
                $q->where('name', 'LIKE', "%{$search_text}%")
                  ->orWhere('company', 'LIKE', "%{$search_text}%")
                  ->orWhere('phone', 'LIKE', "%{$search_text}%")
                  ->orWhere('email', 'LIKE', "%{$search_text}%");
            });
        }

        $data['suppliers_with_payments'] = $supplierQuery->with(['supplier_payment' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date, fn($query) => $query->where('date', '>=', $start_date))
              ->when($end_date, fn($query) => $query->where('date', '<=', $end_date))
              ->latest();
        }])->orderBy('name', 'ASC')->paginate($per_page);

        // Calculate Grand Totals for all filtered results
        $summaryPaymentQuery = SupplierPayment::whereHas('supplier', function ($q) use ($search_text) {
            if ($search_text) {
                $q->where('name', 'LIKE', "%{$search_text}%")
                  ->orWhere('company', 'LIKE', "%{$search_text}%")
                  ->orWhere('phone', 'LIKE', "%{$search_text}%")
                  ->orWhere('email', 'LIKE', "%{$search_text}%");
            }
        })
        ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
        ->when($end_date, fn($q) => $q->where('date', '<=', $end_date));

        $grand_total_payment = (clone $summaryPaymentQuery)->sum('amount');
        $grand_total_payment_count = (clone $summaryPaymentQuery)->count();

        return view('admin.pages.people.supplier-payment.index', compact('data', 'grand_total_payment', 'grand_total_payment_count'));
    }

    public function paymentHistory(Request $request, $id)
    {
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        $supplier = Supplier::findOrFail($id);
        $payments = SupplierPayment::with('purchase')->where('supplier_id', $id)
            ->when($start_date, fn($query) => $query->where('date', '>=', $start_date))
            ->when($end_date, fn($query) => $query->where('date', '<=', $end_date))
            ->latest()
            ->get();

        $view = view('admin.pages.people.supplier-payment.history', compact('supplier', 'payments'))->render();
        return response()->json(['html' => $view]);
    }

public function export(Request $request)
{
    $start_date = $request->get('start_date');
    $end_date = $request->get('end_date');
    $search_text = $request->get('search_text');

    // Main supplier query
    $supplierQuery = Supplier::query();

    // Filter: only suppliers with payments (with date filter)
    $supplierQuery->whereHas('supplier_payment', function ($q) use ($start_date, $end_date) {
        $q->when($start_date, function ($query) use ($start_date) {
            $query->whereDate('date', '>=', $start_date);
        })->when($end_date, function ($query) use ($end_date) {
            $query->whereDate('date', '<=', $end_date);
        });
    });

    // Search filter
    if ($search_text) {
        $supplierQuery->where(function ($q) use ($search_text) {
            $q->where('name', 'LIKE', "%{$search_text}%")
              ->orWhere('company', 'LIKE', "%{$search_text}%")
              ->orWhere('phone', 'LIKE', "%{$search_text}%")
              ->orWhere('email', 'LIKE', "%{$search_text}%");
        });
    }

    // Eager load payments with filter
    $suppliers = $supplierQuery->with(['supplier_payment' => function ($q) use ($start_date, $end_date) {
        $q->when($start_date, function ($query) use ($start_date) {
            $query->whereDate('date', '>=', $start_date);
        })->when($end_date, function ($query) use ($end_date) {
            $query->whereDate('date', '<=', $end_date);
            })->latest();
        }])->latest()->get(); 

        if (ob_get_length()) {
            ob_end_clean();
        }

        return Excel::download(
            new SupplierPaymentExport(['suppliers_with_payments' => $suppliers]),
            'supplier_payment.xlsx'
        );
}
    public function pdf()
    {
        $data['supplier_payment'] = SupplierPayment::with('supplier')->orderBy('id', 'DESC')->get();
        return view('admin.pages.people.supplier-payment.supplier-payment-pdf', compact('data'));
    }
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier' => 'required|integer',
            'warehouse_id' => 'required|integer',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'paid_by' => 'required|string',
            'pcc_no' => 'required_if:paid_by,CC',
            'pcc_holder' => 'required_if:paid_by,CC',
            'phone' => 'required_if:paid_by,CC',
            'cheque_no' => 'required_if:paid_by,Cheque',
            'mobile_banking' => 'required_if:paid_by,Bkash,Nagad,Rocket',
        ]);

        $supplierPaymentData = [
            'supplier_id' => $request->supplier,
            'warehouse_id' => $request->warehouse_id,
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
            'created_by' => Auth::id(),
        ];

        SupplierPayment::create($supplierPaymentData);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Supplier Payment Insert Successfully!!']);
        }

        return redirect(route('admin.supplier-payment.index'))->with('success', 'Supplier Payment Insert Successfully!!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $data['supplier'] = Supplier::orderBy('id', 'DESC')->get();
            $data['supplier_payment'] = SupplierPayment::findOrFail($id);
            $data['warehouse'] = Warehouse::orderBy('name', 'ASC')->get();
            $view = view('admin.pages.people.supplier-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $supplierPaymentData = [
            'supplier_id' => $request->supplier,
            'warehouse_id' => $request->warehouse_id,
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
            'created_by' => Auth::id(),
        ];
        SupplierPayment::where('id', $id)->update($supplierPaymentData);

        return redirect(route('admin.supplier-payment.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        SupplierPayment::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\SupplierBalanceReportExport;
use App\Exports\SupplierPaymentReportExport;
use App\Exports\SupplierPurchaseReportExport;
use App\Exports\SupplierReturnReportExport;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Quotation;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SupplierController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:suppliers-list|suppliers-create|suppliers-edit|suppliers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:suppliers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:suppliers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:suppliers-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        // $suppliers = Supplier::orderBy('id', 'DESC')->get();
        $per_page = $request->get('per_page') ?: 100;


        $suppliers_query = Supplier::query();

        if ($request->supplier_id) {
            $suppliers_query->where('id',  $request->supplier_id);
        }

        if ($request->name && $request->supplier_id == null) {
            $suppliers_query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->email) {
            $suppliers_query->where('email', $request->email);
        }
        if ($request->phone) {
            $suppliers_query->where('phone', $request->phone);
        }

        $suppliers = $suppliers_query->orderBy('name', 'ASC')
            ->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.people.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required',
        ]);
        $supplierData = [
            'company' => $request->company ?? $request->name,
            'name' => $request->name,
            'vat' => $request->vat,
            'gst' => $request->gst,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'postal' => $request->postal,
            'country' => $request->country,
            'status' => 1,
        ];
        //return $supplierData;
        $supplier = Supplier::create($supplierData);

        if ($request->expectsJson()) {
            return response()->json(['supplier' => $supplier->only(['id', 'name', 'company', 'phone'])], 201);
        }

        return redirect()->back()->with('success', 'Supplier Insert Successfully');
    }

    public function show(Request $request, $id)
    {
        $result = Supplier::findOrFail($request->id);
        $view = view('admin.pages.people.supplier.supplier-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $supplier = Supplier::findOrFail($id);
            $view = view('admin.pages.people.supplier.updateform', compact('supplier'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $id,
            'phone' => 'required',
        ]);
        $supplierData = [
            'company' => $request->company ?? $request->name,
            'name' => $request->name,
            'vat' => $request->vat,
            'gst' => $request->gst,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal' => $request->postal,
            'status' => 1,
        ];
        Supplier::where('id', $id)->update($supplierData);

        return redirect()->back()->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        $purchase = Purchase::where('supplier_id', $id)->first();
        if ($purchase) {
            return redirect()->back()->with('error', 'Action failed! supplier have purchases');
        } else {
            Supplier::destroy($id);
            return redirect()->back()->with('error', 'Delete Successfully');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Supplier::findOrFail($request->supplier_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Supplier Status change successfully');
    }
    public function getAllDetails(Request $request, $id)
    {
        $reportData = $this->prepareSupplierReportData($request, $id);
        return view('admin.pages.people.supplier.all-details', $reportData);
    }

    public function purchaseReport(Request $request)
    {
        $reportData = $this->prepareSupplierReportData($request, $request->supplier_id);
        return view('admin.pages.people.supplier.all-details', $reportData);
    }

    public function purchaseReturnReport(Request $request)
    {
        $reportData = $this->prepareSupplierReportData($request, $request->supplier_id);
        return view('admin.pages.people.supplier.all-details', $reportData);
    }

    private function prepareSupplierReportData(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        // Unified filter parameters (with backward compatibility for old param names)
        $warehouse_id = $request->warehouse_id ?? $request->warehouse ?? $request->s_warehouse_id ?? $request->r_warehouse_id ?? $request->p_warehouse_id;
        $start_date = $request->start_date ?? $request->s_start_date ?? $request->r_start_date ?? $request->b_start_date ?? $request->p_start_date;
        $end_date = $request->end_date ?? $request->s_end_date ?? $request->r_end_date ?? $request->b_end_date ?? $request->p_end_date;

        // Fetch Purchases (for Purchase tab)
        $purchaseQuery = Purchase::where('supplier_id', $id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }, 'warehouse', 'user'])
            ->WithPurchaseFilters($start_date, $end_date, $warehouse_id, $request->s_status);

        $data['purchase'] = (clone $purchaseQuery)->orderBy('id', 'DESC')->get();

        // Balance purchases (for Balance tab - warehouse filter not applied)
        $balancePurchaseQuery = Purchase::where('supplier_id', $id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }, 'warehouse', 'user'])
            ->WithPurchaseFilters($start_date, $end_date, null, null);

        $data['supplier_payment'] = (clone $balancePurchaseQuery)->orderBy('id', 'DESC')->get();

        // Fetch Returns (for Return tab)
        $returnQuery = PurchaseReturn::where('supplier_id', $id)
            ->WithPurchaseReturnFilters($start_date, $end_date, $warehouse_id);

        $data['purchase_return'] = (clone $returnQuery)->with('purchase', 'warehouse')->orderBy('id', 'DESC')->get();

        // Balance Returns (for Balance tab - warehouse filter not applied)
        $balanceReturnQuery = PurchaseReturn::where('supplier_id', $id)
            ->WithPurchaseReturnFilters($start_date, $end_date, null);

        $data['purchase_return_without_purchase_id'] = (clone $balanceReturnQuery)->whereNull('purchase_id')->with('purchase_return_item')->orderBy('id', 'DESC')->get();
        $data['purchase_return_without_purchase_id_sum'] = (clone $balanceReturnQuery)->whereNull('purchase_id')->sum('total_amount');

        // Balance Payments (for Balance tab - warehouse filter not applied)
        $balancePaymentQuery = SupplierPayment::where('supplier_id', $id)
            ->WithPaymentFilters($start_date, $end_date, null);

        $data['balance_payment_without_purchase_id'] = (clone $balancePaymentQuery)->whereNull('purchase_id')->orderBy('id', 'DESC')->get();
        $data['balance_payment_without_purchase_id_sum'] = (clone $balancePaymentQuery)->whereNull('purchase_id')->sum('amount');

        // Payment tab data
        $paymentQuery = SupplierPayment::where('supplier_id', $id)
            ->where(function($q) use ($start_date, $end_date) {
                $q->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
                  ->when($end_date, fn($q) => $q->where('date', '<=', $end_date));
            })
            ->where(function($q) use ($warehouse_id) {
                $q->whereNull('purchase_id');
                if ($warehouse_id) {
                    $q->orWhereHas('purchase', function ($q) use ($warehouse_id) {
                        $q->where('warehouse_id', $warehouse_id);
                    });
                }
            })
            ->where('paid_by', '!=', 'Purchase Return');

        $data['payment_without_purchase_id'] = (clone $paymentQuery)->orderBy('id', 'DESC')->get();
        $data['payment_without_purchase_id_sum'] = floor((clone $paymentQuery)->sum('amount'));

        // Summary Card Calculations (unfiltered - always show overall supplier totals)
        $summaryPurchaseQuery = Purchase::where('supplier_id', $id);
        $summaryReturnQuery = PurchaseReturn::where('supplier_id', $id);
        $summaryPaymentQuery = SupplierPayment::where('supplier_id', $id);

        $data['total_amount'] = floor((clone $summaryPurchaseQuery)->sum('total_amount'));
        $data['discount_amount'] = floor((clone $summaryPurchaseQuery)->sum('discount_amount'));
        $data['total_purchase_return_amount'] = floor((clone $summaryReturnQuery)->sum('total_amount'));
        $data['total_payment_amount'] = floor((clone $summaryPaymentQuery)->sum('amount'));

        $data['total_purchase'] = floor((clone $summaryPurchaseQuery)->count('id'));
        $data['total_return'] = floor((clone $summaryReturnQuery)->count('id'));
        $data['total_quotations'] = Quotation::where('supplier_id', $id)->count('id');

        // Final Balances (unfiltered)
        $unlinkedReturnSum = floor((clone $summaryReturnQuery)->whereNull('purchase_id')->sum('total_amount'));
        $data['net_purchase_amount'] = floor(($data['total_amount'] - $data['discount_amount']) - $unlinkedReturnSum);
        $data['due_amount'] = floor($data['net_purchase_amount'] - $data['total_payment_amount']);

        // Previous Outstanding Balance (for Balance tab with date filter)
        $previous_outstanding_balance = 0;
        if ($start_date) {
            $prevEndDate = date('Y-m-d', strtotime($start_date . ' -1 day'));
            $prevPurchaseQuery = Purchase::where('supplier_id', $id)
                ->WithPurchaseFilters(null, $prevEndDate, null, null);
            $prevTotalAmount = floor((clone $prevPurchaseQuery)->sum('total_amount'));
            $prevDiscountAmount = floor((clone $prevPurchaseQuery)->sum('discount_amount'));

            $prevReturnQuery = PurchaseReturn::where('supplier_id', $id)
                ->WithPurchaseReturnFilters(null, $prevEndDate, null);
            $prevUnlinkedReturn = floor((clone $prevReturnQuery)->whereNull('purchase_id')->sum('total_amount'));

            $prevPurchaseIds = $prevPurchaseQuery->pluck('id')->toArray();
            $prevPaymentAmount = floor(
                SupplierPayment::where('supplier_id', $id)
                    ->whereIn('purchase_id', $prevPurchaseIds)
                    ->sum('amount')
                +
                SupplierPayment::where('supplier_id', $id)
                    ->whereNull('purchase_id')
                    ->where('date', '<=', $prevEndDate)
                    ->sum('amount')
            );

            $previous_outstanding_balance = floor(($prevTotalAmount - $prevDiscountAmount) - $prevUnlinkedReturn - $prevPaymentAmount);
        }
        $data['previous_outstanding_balance'] = $previous_outstanding_balance;

        return compact('data', 'supplier');
    }
    public function storeFromPurchase(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers',
            'phone' => 'required|unique:suppliers',
            'address' => 'required',
        ]);
        $supplierData = [
            'company' => $request->company,
            'name' => $request->name,
            'vat' => $request->vat,
            'gst' => $request->gst,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'postal' => $request->postal,
            'country' => $request->country,
            'status' => 1,
        ];
        Supplier::create($supplierData);
        $suppliers = Supplier::orderBy('id', 'DESC')->get();
        $view = view('admin.pages.people.supplier.savefrompurchaselist', compact('suppliers'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromPurchase(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $supplier = Supplier::findOrFail($id);
            $view = view('admin.pages.people.supplier.updateformpurchase', compact('supplier'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function updateStoreFromPurchase(Request $request)
    {

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $request->id,
            'phone' => 'required',
        ]);
        $supplierData = [
            'company' => $request->company,
            'name' => $request->name,
            'vat' => $request->vat,
            'gst' => $request->gst,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal' => $request->postal,
            'status' => 1,
        ];
        Supplier::where('id', $request->id)->update($supplierData);
        $suppliers = Supplier::where('status', 1)->get();
        $supplier_id = $request->id;
        $view = view('admin.pages.people.supplier.updatelist', compact('suppliers', 'supplier_id'))->render();
        return response()->json(['html' => $view]);
    }
    public function purchasePDF(Request $request, $id)
    {
        $start_date = $request->s_start_date ?? $request->start_date;
        $end_date = $request->s_end_date ?? $request->end_date;
        $warehouse = $request->s_warehouse_id ?? $request->warehouse_id ?? $request->warehouse;
        $status = $request->s_status ?? $request->status;

        $data['purchase'] = Purchase::where('supplier_id', $id)
            ->with(['warehouse', 'user', 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])
            ->WithPurchaseFilters($start_date, $end_date, $warehouse, $status)
            ->orderBy('id', 'DESC')
            ->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.supplier.purchasePDF', $data);
        return $pdf->download('Supplier-Purchase-Report.pdf');
    }

    public function purchaseXLXS(Request $request, $id)
    {
        $start_date = $request->s_start_date ?? $request->start_date;
        $end_date = $request->s_end_date ?? $request->end_date;
        $warehouse = $request->s_warehouse_id ?? $request->warehouse_id ?? $request->warehouse;
        $status = $request->s_status ?? $request->status;

        $data['supplier'] = Supplier::findOrFail($id);
        
        $data['purchase'] = Purchase::where('supplier_id', $id)
            ->with(['warehouse', 'user', 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])
            ->WithPurchaseFilters($start_date, $end_date, $warehouse, $status)
            ->orderBy('id', 'DESC')
            ->get();
        $data['s_start_date'] = $start_date;
        $data['s_end_date'] = $end_date;

        $name = preg_replace('/[\/\\\\]+/', '-', $data['supplier']->name);
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name); 
        $name = str_replace(' ', '-', trim($name));
        $filename = 'Supplier-Balance-Report-' . $name . '-' . date('Y-m-d') . '.xlsx';
        $exl = Excel::download(new SupplierPurchaseReportExport($data), $filename);
        ob_end_clean();
        return $exl;
    }
    public function returnPDF(Request $request, $id)
    {
        $start_date = $request->r_start_date ?? $request->start_date;
        $end_date = $request->r_end_date ?? $request->end_date;
        $warehouse = $request->r_warehouse_id ?? $request->warehouse_id ?? $request->warehouse;

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $id)
            ->with('purchase', 'warehouse')
            ->WithPurchaseReturnFilters($start_date, $end_date, $warehouse)
            ->orderBy('id', 'DESC')
            ->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.supplier.returnPDF', $data);
        return $pdf->download('Supplier-Return-Report.pdf');
    }

    public function returnXLXS(Request $request, $id)
    {
        $start_date = $request->r_start_date ?? $request->start_date;
        $end_date = $request->r_end_date ?? $request->end_date;
        $warehouse = $request->r_warehouse_id ?? $request->warehouse_id ?? $request->warehouse;
        $data['supplier'] = Supplier::findOrFail($id);

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $id)
            ->with('purchase', 'warehouse')
            ->WithPurchaseReturnFilters($start_date, $end_date, $warehouse)
            ->orderBy('id', 'DESC')
            ->get();
        $data['r_start_date'] = $start_date;
        $data['r_end_date'] = $end_date;
        
        $name = preg_replace('/[\/\\\\]+/', '-', $data['supplier']->name); 
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name); 
        $filename = 'Supplier-Balance-Report-' . $name . '-' . date('Y-m-d') . '.xlsx';
        $exl = Excel::download(new SupplierReturnReportExport($data), $filename);
        ob_end_clean();
        return $exl;
    }
    public function balancePDF(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $b_start_date = $request->b_start_date ?? $request->start_date;
        $b_end_date = $request->b_end_date ?? $request->end_date;


        $purchaseQuery = Purchase::where('supplier_id', $id)
            ->WithPurchaseFilters($b_start_date, $b_end_date, null, null);

        $data['supplier'] = Supplier::findOrFail($id);
        
        $data['supplier_payment'] = (clone $purchaseQuery)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])
            ->orderBy('id', 'DESC')
            ->get();

        $returnQuery = PurchaseReturn::where('supplier_id', $id)
            ->WithPurchaseReturnFilters($b_start_date, $b_end_date, null);

        $paymentQuery = SupplierPayment::where('supplier_id', $id)
            ->WithPaymentFilters($b_start_date, $b_end_date, null);

        $data['purchase_return_without_purchase_id'] = (clone $returnQuery)->with('purchase_return_item')
            ->where('purchase_id', NULL)
            ->get();

        $data['payment_without_purchase_id'] = (clone $paymentQuery)
            ->where('purchase_id', NULL)
            ->get();

        $data['total_amount'] = floor((clone $purchaseQuery)->sum('total_amount'));
        $data['discount_amount'] = floor((clone $purchaseQuery)->sum('discount_amount'));
        $data['total_purchase_return_amount'] = floor((clone $returnQuery)->sum('total_amount'));
        $data['total_payment_amount'] = floor((clone $paymentQuery)->sum('amount'));
        $data['purchase_return_without_purchase_id_sum'] = floor((clone $returnQuery)->where('purchase_id', NULL)->sum('total_amount'));
        $data['payment_without_purchase_id_sum'] = floor((clone $paymentQuery)->where('purchase_id', NULL)->sum('amount'));

        // Previous Outstanding Balance (for date filter)
        $previous_outstanding_balance = 0;
        if ($b_start_date) {
            $prevEndDate = date('Y-m-d', strtotime($b_start_date . ' -1 day'));
            $prevPurchaseQuery = Purchase::where('supplier_id', $id)
                ->WithPurchaseFilters(null, $prevEndDate, null, null);
            $prevTotalAmount = floor((clone $prevPurchaseQuery)->sum('total_amount'));
            $prevDiscountAmount = floor((clone $prevPurchaseQuery)->sum('discount_amount'));

            $prevReturnQuery = PurchaseReturn::where('supplier_id', $id)
                ->WithPurchaseReturnFilters(null, $prevEndDate, null);
            $prevUnlinkedReturn = floor((clone $prevReturnQuery)->whereNull('purchase_id')->sum('total_amount'));

            $prevPurchaseIds = $prevPurchaseQuery->pluck('id')->toArray();
            $prevPaymentAmount = floor(
                SupplierPayment::where('supplier_id', $id)
                    ->whereIn('purchase_id', $prevPurchaseIds)
                    ->sum('amount')
                +
                SupplierPayment::where('supplier_id', $id)
                    ->whereNull('purchase_id')
                    ->where('date', '<=', $prevEndDate)
                    ->sum('amount')
            );

            $previous_outstanding_balance = floor(($prevTotalAmount - $prevDiscountAmount) - $prevUnlinkedReturn - $prevPaymentAmount);
        }
        $data['previous_outstanding_balance'] = $previous_outstanding_balance;
        $data['b_start_date'] = $b_start_date;
        $data['b_end_date'] = $b_end_date;
        

        view()->share('data', $data);
        view()->share('supplier', $supplier);
        $pdf = PDF::loadView('admin.pages.people.supplier.balancePDF', $data);
        $name = preg_replace('/[\/\\\\]+/', '-', $data['supplier']->name);
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name); 
        $name = str_replace(' ', '-', trim($name));
        $filename = 'Supplier-Balance-Report-' . $name . '-' . date('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function balanceXLXS(Request $request, $id)
    {
        $b_start_date = $request->b_start_date ?? $request->start_date;
        $b_end_date = $request->b_end_date ?? $request->end_date;


        $data['supplier'] = Supplier::findOrFail($id);

        $purchaseQuery = Purchase::where('supplier_id', $id)
            ->WithPurchaseFilters($b_start_date, $b_end_date, null, null);

        $data['supplier_payment'] = (clone $purchaseQuery)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])
            ->orderBy('id', 'DESC')
            ->get();

        $returnQuery = PurchaseReturn::where('supplier_id', $id)
            ->WithPurchaseReturnFilters($b_start_date, $b_end_date, null);

        $paymentQuery = SupplierPayment::where('supplier_id', $id)
            ->WithPaymentFilters($b_start_date, $b_end_date, null);

        $data['purchase_return_without_purchase_id'] = (clone $returnQuery)->with('purchase_return_item')
            ->where('purchase_id', NULL)
            ->get();

        $data['payment_without_purchase_id'] = (clone $paymentQuery)
            ->where('purchase_id', NULL)
            ->get();

        $data['total_amount'] = floor((clone $purchaseQuery)->sum('total_amount'));
        $data['discount_amount'] = floor((clone $purchaseQuery)->sum('discount_amount'));
        $data['total_purchase_return_amount'] = floor((clone $returnQuery)->sum('total_amount'));
        $data['total_payment_amount'] = floor((clone $paymentQuery)->sum('amount'));
        $data['purchase_return_without_purchase_id_sum'] = floor((clone $returnQuery)->where('purchase_id', NULL)->sum('total_amount'));
        $data['payment_without_purchase_id_sum'] = floor((clone $paymentQuery)->where('purchase_id', NULL)->sum('amount'));

        // Previous Outstanding Balance (for date filter)
        $previous_outstanding_balance = 0;
        if ($b_start_date) {
            $prevEndDate = date('Y-m-d', strtotime($b_start_date . ' -1 day'));
            $prevPurchaseQuery = Purchase::where('supplier_id', $id)
                ->WithPurchaseFilters(null, $prevEndDate, null, null);
            $prevTotalAmount = floor((clone $prevPurchaseQuery)->sum('total_amount'));
            $prevDiscountAmount = floor((clone $prevPurchaseQuery)->sum('discount_amount'));

            $prevReturnQuery = PurchaseReturn::where('supplier_id', $id)
                ->WithPurchaseReturnFilters(null, $prevEndDate, null);
            $prevUnlinkedReturn = floor((clone $prevReturnQuery)->whereNull('purchase_id')->sum('total_amount'));

            $prevPurchaseIds = $prevPurchaseQuery->pluck('id')->toArray();
            $prevPaymentAmount = floor(
                SupplierPayment::where('supplier_id', $id)
                    ->whereIn('purchase_id', $prevPurchaseIds)
                    ->sum('amount')
                +
                SupplierPayment::where('supplier_id', $id)
                    ->whereNull('purchase_id')
                    ->where('date', '<=', $prevEndDate)
                    ->sum('amount')
            );

            $previous_outstanding_balance = floor(($prevTotalAmount - $prevDiscountAmount) - $prevUnlinkedReturn - $prevPaymentAmount);
        }
        $data['previous_outstanding_balance'] = $previous_outstanding_balance;
        
        $data['b_start_date'] = $b_start_date;
        $data['b_end_date'] = $b_end_date;

        $name = preg_replace('/[\/\\\\]+/', '-', $data['supplier']->name);
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name); 
        $name = str_replace(' ', '-', trim($name));
        $filename = 'Supplier-Balance-Report-' . $name . '-' . date('Y-m-d') . '.xlsx';
        $exl = Excel::download(new SupplierBalanceReportExport($data), $filename);
        ob_end_clean();
        return $exl;
    }


    public function paymentXLXS(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $p_start_date = $request->p_start_date ?? $request->start_date;
        $p_end_date = $request->p_end_date ?? $request->end_date;
        $warehouse = $request->p_warehouse_id ?? $request->warehouse_id ?? $request->warehouse;

        $paymentQuery = SupplierPayment::where('supplier_id', $id)
            ->WithPaymentFilters($p_start_date, $p_end_date, $warehouse);

        $data = (clone $paymentQuery)
            ->whereNull('purchase_id')
            ->where('paid_by', '!=', 'Purchase Return')
            ->orderBy('id', 'DESC')
            ->get();
            
        $payment_sum = (clone $paymentQuery)
            ->whereNull('purchase_id')
            ->where('paid_by', '!=', 'Purchase Return')
            ->sum('amount');

        $name = preg_replace('/[\/\\\\]+/', '-', $supplier->name);
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name);
        $name = str_replace(' ', '-', trim($name));

        $filename = 'Supplier-Payment-Report-' . $name . '-' . date('Y-m-d') . '.xlsx';
        $exl = Excel::download(new SupplierPaymentReportExport($data, $payment_sum, $supplier, $p_start_date, $p_end_date), $filename);
        ob_end_clean();
        return $exl;
    }

    public function paymentPDF(Request $request, int $id)
    {
        $supplier = Supplier::findOrFail($id);
        $p_start_date = $request->p_start_date ?? $request->start_date;
        $p_end_date = $request->p_end_date ?? $request->end_date;
        $warehouse = $request->p_warehouse_id ?? $request->warehouse_id ?? $request->warehouse;

        $paymentQuery = SupplierPayment::where('supplier_id', $id)
            ->WithPaymentFilters($p_start_date, $p_end_date, $warehouse);

        $data = (clone $paymentQuery)
            ->whereNull('purchase_id')
            ->where('paid_by', '!=', 'Purchase Return')
            ->orderBy('id', 'DESC')
            ->get();
            
        $payment_sum = (clone $paymentQuery)
            ->whereNull('purchase_id')
            ->where('paid_by', '!=', 'Purchase Return')
            ->sum('amount');

        $name = preg_replace('/[\/\\\\]+/', '-', $supplier->name);
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name);
        $name = str_replace(' ', '-', trim($name));
        $fileName = 'Supplier-Payment-Report-' . $name . '-' . date('Y-m-d') . '.pdf';
        $pdf = PDF::loadView('admin.pages.people.supplier.paymentPDF', compact('data', 'payment_sum', 'supplier', 'p_start_date', 'p_end_date'));
        return $pdf->download($fileName);
    }

    public function paymentInvoice(int $id)
    {
        $payment = SupplierPayment::with('supplier', 'user', 'warehouse')->where('id', $id)->first();
        if (!$payment) {
            abort(404, 'Payment not found');
        }
        $name = preg_replace('/[\/\\\\]+/', '-', $payment->supplier->name);
        $name = preg_replace('/[^A-Za-z0-9\s\-_\.]/', '', $name);
        $name = str_replace(' ', '-', trim($name));
        $pdf = PDF::loadView('admin.pages.people.supplier.payment-invoice', compact('payment'));
        return $pdf->download('Supplier-Payment-Invoice.pdf');
    }

    public function search_people_for_supplier(Request $request)
    {
        $peoples = [];
        $search_result = $request->term;


        $peoples = Supplier::select("id", "name", "company", "phone")
            ->where('status', 1)
            // ->where(function ($query) {
            //     $query->where('product_type', 1)
            //         ->orWhere('product_type', 3);
            // })
            ->where(function($q) use ($search_result) {
                $q->where('name', 'LIKE', "%" . $search_result . "%")
                  ->orWhere('company', 'LIKE', "%" . $search_result . "%")
                  ->orWhere('phone', 'LIKE', "%" . $search_result . "%");
            })
            ->take(20)
            ->get();

        // return ($peoples);
        if (!$peoples->isEmpty()) {
            $total_items = count($peoples);
            foreach ($peoples as $product) {
                $display = $product->name;
                if ($product->company) {
                    $display .= " - " . $product->company;
                }
                $results[] = array('value' => $product->name, 'label' => $display, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "People Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }


    public function editPayments(Request $request, $supplier)
    {

        if ($request->ajax()) {
            $supplier = Supplier::findOrFail($supplier);

            $payments = collect();

            $purchase = Purchase::where('supplier_id', $supplier->id)
                ->orderBy('id', 'desc')
                ->first();

            $payments = SupplierPayment::where('purchase_id', $purchase->id)
                ->where('supplier_id', $supplier->id)
                ->orderBy('id', 'desc')
                ->get();

            return response()->json([
                'html' => view('admin.pages.people.supplier.updateSupplierPaymentform', compact('supplier', 'payments'))->render()
            ]);
        }
    }

    public function updatePayments(Request $request,)
    {
        // return $request->all();

        // Validate the request data
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payments' => 'required|array',
            'payments.*.date' => 'required|date',
            'payments.*.amount' => 'required|numeric',
        ]);

        // return $validated;

        $supplierId = $request->supplier_id;
        $paymentsData = $request->payments;

        $supplier = Supplier::findOrFail($supplierId);
        $purchase = Purchase::where('supplier_id', $supplier->id)
            ->orderBy('id', 'desc')
            ->first();

        DB::beginTransaction();
        try {
            $totalAdjustment = 0;
            $deletedPaymentsTotal = 0;

            foreach ($paymentsData as $paymentId => $payment) {
                $originalPayment = SupplierPayment::find($paymentId);

                if (isset($payment['delete']) && $payment['delete'] == 1) {
                    $deletedPaymentsTotal += $originalPayment->amount;
                    $originalPayment->delete();
                } else {
                    $amountDifference = $payment['amount'] - $originalPayment->amount;
                    $totalAdjustment += $amountDifference;

                    $originalPayment->update([
                        'amount' => $payment['amount'],
                        'date' => $payment['date'],
                    ]);
                }
            }

            $netChange = $totalAdjustment - $deletedPaymentsTotal;
            $purchase->paid += $netChange;

            if ($purchase->paid < 0) {
                $purchase->paid = 0;
            }

            $purchase->due = $purchase->total - $purchase->paid;

            if ($purchase->paid > $purchase->total) {
                $purchase->due = $purchase->total - $purchase->paid;
            }

            $purchase->save();
            DB::commit();

            // Check if the request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payments updated successfully!',
                    'redirect' => url()->previous() // Optional: return redirect URL
                ]);
            }

            return redirect()->back()->with('success', 'Payments updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating payments: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error updating payments: ' . $e->getMessage());
        }
    }
}

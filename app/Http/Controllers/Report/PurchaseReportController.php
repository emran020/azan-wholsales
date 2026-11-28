<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllPurchaseReportByProductExport;
use App\Exports\PurchaseItemReportExport;
use App\Exports\PurchaseReportBySingleProductExport;
use App\Exports\PurchaseReportExport;
use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class PurchaseReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:report-by-purchase', ['only' => ['getPurchaseReport']]);
        $this->middleware('permission:report-by-product', ['only' => ['getPurchaseReportByProduct']]);
        $this->middleware('permission:report-by-item', ['only' => ['getPurchaseReportByItem']]);
    }


    public function getPurchaseReport(Request $request)
    {
        $per_page = \Request::get('per_page') ?? 100;
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();

        $data = Purchase::with('warehouse', 'supplier', 'user')->orderBy('id', 'DESC')
            ->withPurchaseFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->status
            )->paginate($per_page)->withQueryString();

        $total_data = $this->getTotalPurchaseData($request);

        $purchase_data = [];
        $purchase_data['warehouse_id'] = $request->warehouse_id ?? '';
        $purchase_data['start_date'] = $request->start_date ?? '';
        $purchase_data['end_date'] = $request->end_date ?? '';
        $purchase_data['status'] = $request->status ?? '';

        $request->session()->put('purchase_data',  $purchase_data);


        return view('admin.pages.reports.purchase.purchase-report', compact('data', 'warehouse','total_data'));
    }

    public function purchasePdf(Request $request)
    {
        $purchase_data = $request->session()->get('purchase_data');
        $data = Purchase::with('warehouse', 'supplier', 'user')
            ->withPurchaseFilters(
                $purchase_data['start_date'],
                $purchase_data['end_date'],
                $purchase_data['warehouse_id'],
                $purchase_data['status']
            )->get();
        view()->share('data', $data);
        $data = $data->toArray();
        $pdf = PDF::loadView('admin.pages.reports.purchase.purchaseReportPdf', $data);
        return $pdf->download('Purchase Report.pdf');
        // return Excel::download(new purchaseExport($data), 'Purchase Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function purchaseExcel(Request $request)
    {
        $purchase_data = $request->session()->get('purchase_data');
        $data = Purchase::with('warehouse', 'supplier', 'user')
            ->withPurchaseFilters(
                $purchase_data['start_date'],
                $purchase_data['end_date'],
                $purchase_data['warehouse_id'],
                $purchase_data['status']
            )->get();
        $exl = Excel::download(new PurchaseReportExport($data), 'Purchase Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getPurchaseReportByItem(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        $data = PurchaseItem::with('purchase', 'warehouse', 'supplier', 'product', 'brand')
            ->withReportFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id
            )->orderBy('purchase_id', 'DESC')->paginate($per_page)
            ->withQueryString();

        $purchase_item_data = [];
        $purchase_item_data['warehouse_id'] = $request->warehouse_id ?? '';
        $purchase_item_data['start_date'] = $request->start_date ?? '';
        $purchase_item_data['end_date'] = $request->end_date ?? '';
        $request->session()->put('purchase_item_data',  $purchase_item_data);

        return view('admin.pages.reports.purchase.purchase-report-by-item',  compact('data', 'warehouse'));
    }

    public function purchaseItemPdf(Request $request)
    {
        $purchase_item_data = $request->session()->get('purchase_item_data');

        $data = PurchaseItem::with('purchase', 'warehouse', 'supplier', 'product', 'brand')
            ->withReportFilters(
                $purchase_item_data['start_date'],
                $purchase_item_data['end_date'],
                $purchase_item_data['warehouse_id'],
            )->orderBy('purchase_id', 'DESC')->get();

        view()->share('data', $data);
        $data = $data->toArray();
        //return $data;
        //return view('admin.pages.reports.purchase.purchaseItemReportPdf', compact('data'));
        $pdf = PDF::loadView('admin.pages.reports.purchase.purchaseItemReportPdf', $data);
        return $pdf->download('Purchase Items Report.pdf');
        // return Excel::download(new purchaseExport($data), 'Purchase Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
    private function getTotalPurchaseData(Request $request)
    {
        // Try to get from session
        $purchase_data = $request->session()->get('purchase_data');

        // If session not found → use request values
        $startDate    = $purchase_data['start_date']    ?? $request->start_date;
        $endDate      = $purchase_data['end_date']      ?? $request->end_date;
        $warehouseId  = $purchase_data['warehouse_id']  ?? $request->warehouse_id;
        $status       = $purchase_data['status']        ?? $request->status;

        // Fetch purchase data
        $data = Purchase::with('warehouse', 'supplier', 'user')
            ->withPurchaseFilters($startDate, $endDate, $warehouseId, $status)
            ->get();

        return collect($data);
    }

    public function purchaseItemExcel(Request $request)
    {
        $purchase_item_data = $request->session()->get('purchase_item_data');

        $data = PurchaseItem::with('purchase', 'warehouse', 'supplier', 'product', 'brand')
            ->withReportFilters(
                $purchase_item_data['start_date'],
                $purchase_item_data['end_date'],
                $purchase_item_data['warehouse_id'],
            )->orderBy('purchase_id', 'DESC')->get();
        $exl = Excel::download(new PurchaseItemReportExport($data), 'Purchase Items Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getPurchaseReportByProduct(Request $request)
    {
        $per_page = \Request::get('per_page') ?? 100;
        $keyword = $request->keyword;
        $data = PurchaseItem::with(['purchase'=>function($q){
            $q->whereNull('deleted_at');
        }, 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->orderBy('purchase_id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();
        // $data=[];
        // $request->session()->put('purchase_data_by_product',  $data);
        return view('admin.pages.reports.purchase.purchase-report-by-product', compact('data', 'per_page'));
    }

    public function allPurchaseReportExcel(Request $request)
    {
        $data = PurchaseItem::with(['purchase', 'user', 'supplier', 'warehouse', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->orderBy('purchase_id', 'DESC')
            ->get();
        $exl = Excel::download(new AllPurchaseReportByProductExport($data), 'Products Purchase Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function allPurchaseReportPdf(Request $request)
    {
        $data = PurchaseItem::with(['purchase', 'user', 'supplier', 'warehouse', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->orderBy('purchase_id', 'DESC')
            ->get();
        view()->share('data', $data);
        $data = $data->toArray();
        $pdf = PDF::loadView('admin.pages.reports.purchase.allPurchaseReportPdf', $data);
        return $pdf->download('Products Purchase Report.pdf');
    }

    public function getReportBySearchProduct(Request $request)
    {
         //return  $product_id = $request->product_id;
       
            $product_id = $request->product_id;
            $data = PurchaseItem::with(['purchase', 'user', 'supplier', 'product' => function ($q) {
                $q->with('brand', 'productPrices', 'productColor');
            }])
                ->withFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                    $request->order_status
                )
                ->where('product_id', $request->product_id)->get();
            $warehouse = Warehouse::get();
            // return $data;
            $request->session()->put('purchase_data_by_single_product',  $data);
            $view = view('admin.pages.reports.purchase.purchase-report-by-search-product', compact('data', 'product_id', 'warehouse'))->render();
            return response()->json(['html' => $view]);
        
    }
    public function purchaseReportExcelByProduct(Request $request)
    {
        $data = $request->session()->get('purchase_data_by_single_product');
        $exl = Excel::download(new PurchaseReportBySingleProductExport($data), 'Single Products Purchase Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function purchaseReportPdfByProduct(Request $request)
    {
        $data = $request->session()->get('purchase_data_by_single_product');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.purchase.purchaseReportBySingleProductPdf', $data);
        return $pdf->download('Single Products Purchase Report.pdf');
    }
}

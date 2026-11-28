<?php

namespace App\Http\Controllers\Report;

use App\Exports\TransfersReportExport;
use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Models\Warehouse;
use PDF;
use Maatwebsite\Excel\Facades\Excel;


use Illuminate\Http\Request;

class TransfersReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:transfer-report', ['only' => ['getTransfersReport']]);
    }


    
    public function getTransfersReport(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $report_total_product_quantity = 0;
        $report_total_quantity = 0;
        $transfers_query = Transfer::with('transfer_items');
        $product_id = $request->product_id;
        if ($request->product_id) {
            $transfers_query = $transfers_query->whereHas('transfer_items', function ($query) use ($request) {
                $query->where('product_id', $request->product_id);
            })->with(['transfer_items' => function ($query) use ($request) {
                $query->where('product_id', $request->product_id)
                    ->join('products', 'products.id', '=', 'transfer_items.product_id')
                    ->select('transfer_items.*', 'products.name as product_name');
            }]);
        }

        if ($request->keyword) {
            $transfers_query->where('id', 'LIKE', "%" . $request->keyword . '%');
        }
        if ($request->warehouse_id) {
            $transfers_query->where('warehouse_id',  $request->warehouse_id);
        }
        if ($request->to_warehouse_id) {
            $transfers_query->where('to_warehouse_id',  $request->to_warehouse_id);
        }
        if ($request->start_date) {
            $transfers_query->where('date', '>=', $request->start_date);
        }
        if ($request->start_date) {
            $transfers_query->where('date', '<=', $request->end_date);
        }

        $transfers = $transfers_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        //report_total_query
        $report_total_query = Transfer::with('transfer_items');

        if ($request->product_id) {
            $report_total_query->whereHas('transfer_items', function ($query) use ($request) {
                $query->where('product_id', $request->product_id);
            })->with(['transfer_items' => function ($query) use ($request) {
                $query->where('product_id', $request->product_id)
                    ->join('products', 'products.id', '=', 'transfer_items.product_id')
                    ->select('transfer_items.*', 'products.name as product_name');
            }]);
        }

        if ($request->keyword) {
            $report_total_query->where('id', 'LIKE', "%" . $request->keyword . '%');
        }
        if ($request->warehouse_id) {
            $report_total_query->where('warehouse_id',  $request->warehouse_id);
        }
        if ($request->to_warehouse_id) {
            $report_total_query->where('to_warehouse_id',  $request->to_warehouse_id);
        }
        if ($request->start_date) {
            $report_total_query->where('date', '>=', $request->start_date);
        }
        if ($request->start_date) {
            $report_total_query->where('date', '<=', $request->end_date);
        }

        if ($request->product_id) {

            $report_total_query->get()->each(function ($transfer) use (&$report_total_product_quantity) {
                $report_total_product_quantity += $transfer->transfer_items->sum('unit_quantity');
            });
        }
        $report_total_quantity = $report_total_query->sum('quantity');


        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();

        $search_data = [
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? '',
            'warehouse_id' => $request->warehouse_id ?? '',
            'brand_id' => $request->brand_id ?? '',
            'category_id' => $request->category_id ?? '',
            'product_id' => $request->product_id ?? '',
            'keyword' => $request->keyword ?? '',
            'to_warehouse_id' => $request->to_warehouse_id ?? '',
        ];

        $request->session()->put('transfers_report_search',  $search_data);


        return view('admin.pages.reports.transfers.transfersAll', compact('transfers', 'per_page', 'report_total_quantity', 'warehouses', 'product_id', 'report_total_product_quantity'));
    }


    public function getTransfersReportPdf(Request $request)
    {
        $search_data = $request->session()->get('transfers_report_search');

        $report_total_query = Transfer::with('transfer_items', 'warehouse', 'toWarehouse');

        if ($search_data['product_id']) {
            $report_total_query->whereHas('transfer_items', function ($query) use ($search_data) {
                $query->where('product_id', $search_data['product_id']);
            });
        }

        if ($search_data['keyword']) {
            $report_total_query->where('id', 'LIKE', "%" . $search_data['keyword'] . '%');
        }
        if ($search_data['warehouse_id']) {
            $report_total_query->where('warehouse_id',  $search_data['warehouse_id']);
        }
        if ($search_data['to_warehouse_id']) {
            $report_total_query->where('to_warehouse_id',  $search_data['to_warehouse_id']);
        }
        if ($search_data['start_date']) {
            $report_total_query->where('date', '>=', $search_data['start_date']);
        }
        if ($search_data['start_date']) {
            $report_total_query->where('date', '<=', $search_data['end_date']);
        }
        $transfers = $report_total_query->get();
        // $report_total_quantity=0;
        // return view('admin.pages.reports.transfers.transfersPdf', compact('transfers',  'report_total_quantity'));

        $data = $transfers->toArray();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.transfers.transfersPdf', $data);
        return $pdf->download('transfers-Report.pdf');
    }

    public function getTransfersReportExcel(Request $request)
    {
        $search_data = $request->session()->get('transfers_report_search');

        $report_total_query = Transfer::with('transfer_items', 'warehouse', 'toWarehouse');

        if ($search_data['product_id']) {
            $report_total_query->whereHas('transfer_items', function ($query) use ($search_data) {
                $query->where('product_id', $search_data['product_id']);
            });
        }

        if ($search_data['keyword']) {
            $report_total_query->where('id', 'LIKE', "%" . $search_data['keyword'] . '%');
        }
        if ($search_data['warehouse_id']) {
            $report_total_query->where('warehouse_id',  $search_data['warehouse_id']);
        }
        if ($search_data['to_warehouse_id']) {
            $report_total_query->where('to_warehouse_id',  $search_data['to_warehouse_id']);
        }
        if ($search_data['start_date']) {
            $report_total_query->where('date', '>=', $search_data['start_date']);
        }
        if ($search_data['start_date']) {
            $report_total_query->where('date', '<=', $search_data['end_date']);
        }
        $transfers = $report_total_query->get();
		
		$data = $transfers->toArray();
        // $report_total_quantity=0;
        // return view('admin.pages.reports.transfers.transfersPdf', compact('data',  'report_total_quantity'));

        $exl = Excel::download(new TransfersReportExport($data), 'transfers-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
}

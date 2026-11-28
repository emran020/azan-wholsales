<?php

namespace App\Http\Controllers;

use App\Exports\AdjustmentReportExport;
use App\Models\QuantityAdjustment;
use App\Models\QuantityAdjustmentItem;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class AdjustmentReportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:adjustments-report', ['only' => ['getAdjustmentReport']]);
    }
    public function getAdjustmentReport(Request $request)
    {
        $data['user'] = User::where('is_deleted', 0)->role('superAdmin')->orderby('name', 'ASC')->get();
        $data['warehouse'] = Warehouse::all();
        $data['adjustment'] = $this->getFilteredAdjustments($request)->paginate(100)->withQueryString();
        $request->session()->put('adjustment', $data['adjustment']);
        return view('admin.pages.reports.adjustment.adjustment-report', compact('data'));
    }

    private function getFilteredAdjustments(Request $request)
    {
        if ($request->product_id) {
            $qunatity_adjustment_ids = QuantityAdjustmentItem::where('product_id',$request->product_id)
            ->pluck('quantity_adjustment_id')
            ->toArray();
            return QuantityAdjustment::with(['warehouse', 'user', 'adjustment_items' => function ($query) use ($request) {
                $query->with('product')
                    ->WithAdjustmentItemFilters(
                        $request->product_id,
                    )
                    ->get();
            }])->withAdjustmentFilters(
                $request->start_date,
                $request->end_date,
                $request->reference_no,
                $request->warehouse_id,
                $request->created_by,
                $request->adjustment_id,
                $request->adjustment_type,
            )->whereIn('id', $qunatity_adjustment_ids)
            ->orderBy('id', 'DESC');
        } else {
            return QuantityAdjustment::with(['warehouse', 'user', 'adjustment_items' => function ($query) use ($request) {
                $query->with('product')
                    ->WithAdjustmentItemFilters(
                        $request->product_id,
                    )
                    ->get();
            }])->withAdjustmentFilters(
                $request->start_date,
                $request->end_date,
                $request->reference_no,
                $request->warehouse_id,
                $request->created_by,
                $request->adjustment_id,
                $request->adjustment_type,
            )
            ->orderBy('id', 'DESC');
        }
    }

    public function getAdjustmentReportExcel(Request $request)
    {
        $data['adjustment'] = $this->getFilteredAdjustments($request)->get();
        $exl = Excel::download(new AdjustmentReportExport($data), 'Adjustment-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getAdjustmentReportPdf(Request $request)
    {
        $data['adjustment'] = $this->getFilteredAdjustments($request)->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.adjustment.adjustment-pdf', $data);
        return $pdf->download('Adjustment-Report.pdf');
    }
}

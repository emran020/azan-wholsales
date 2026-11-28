<?php

namespace App\Http\Controllers\Sales\Refund;

use App\Http\Controllers\Controller;
use App\Models\Reseller;
use App\Models\Warehouse;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use Illuminate\Http\Request;

class CustomerRefundListController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-refunds-list|returns-list');
    }

    /**
     * Handle the incoming request to display paginated refunds with statistics.
     */
    public function __invoke(Request $request, CustomerRefundRepositoryInterface $refundRepository)
    {
        $perPage = (int) ($request->get('per_page') ?: 25);
        $filters = $request->only([
            'start_date',
            'end_date',
            'warehouse_id',
            'reseller_id',
            'delivery_method',
            'status',
            'search',
        ]);

        $refunds = $refundRepository->all($filters, $perPage)->appends($request->all());
        $stats   = $refundRepository->getStatistics($filters);

        $totalRefundAmount    = $stats['total_refund_amount'];
        $totalRefundCount     = $stats['total_refund_count'];
        $totalDropshipRefunds = $stats['total_dropship_count'];
        $totalResellerRefunds = $stats['total_reseller_count'] ?? $stats['total_dropship_count'];
        $totalRetailRefunds   = $stats['total_retail_count'];

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();
        $resellers  = Reseller::select('id', 'name', 'phone')->orderBy('name')->limit(500)->get();

        return view('admin.pages.sales.refund.index', compact(
            'refunds',
            'totalRefundAmount',
            'totalRefundCount',
            'totalDropshipRefunds',
            'totalResellerRefunds',
            'totalRetailRefunds',
            'warehouses',
            'resellers',
            'filters'
        ));
    }
}

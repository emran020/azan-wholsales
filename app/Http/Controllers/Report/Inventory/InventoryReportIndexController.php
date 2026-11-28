<?php

namespace App\Http\Controllers\Report\Inventory;

use App\Http\Controllers\Controller;
use EurasiaCore\Repositories\RepositoryInterfaces\InventoryReportRepositoryInterface;
use Illuminate\Http\Request;

class InventoryReportIndexController extends Controller
{
    public function __construct(
        private readonly InventoryReportRepositoryInterface $inventoryReportRepository
    ) {
        $this->middleware('permission:inventory-summary');
    }

    /**
     * Handle the incoming inventory report request.
     */
    public function __invoke(Request $request)
    {
        $filters = [
            'product_id'       => $request->product_id,
            'warehoue_id'      => $request->warehoue_id,
            'sub_warehouse_id' => $request->sub_warehouse_id,
            'brand_id'         => $request->brand_id,
            'category_id'      => $request->category_id,
            'group_by'         => $request->group_by ?? 0,
            'quantity_sort'    => strtolower($request->quantity_sort ?? ($request->qty_sort ?? '')),
            'page'             => (int) $request->get('page', 1),
            'per_page'         => (int) ($request->par_page ?? $request->per_page ?? 100),
        ];

        $data = $this->inventoryReportRepository->getInventoryReportData(
            $filters,
            $request->url(),
            $request->query()
        );

        return view('admin.pages.reports.inventory.inventory', $data);
    }
}


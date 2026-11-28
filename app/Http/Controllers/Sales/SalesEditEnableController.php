<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use Illuminate\Http\Request;

class SalesEditEnableController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ProductOrder $sale)
    {
        $sale->update([
            'edit_enable' => $sale->edit_enable == 1 ? 0 : 1
        ]);

        $redirectUrl = url('admin/sales/list');
        if ($request->has('warehouse_id_filter') && $request->warehouse_id_filter) {
            $redirectUrl = url('admin/sales/warehouse/' . $request->warehouse_id_filter);
        } elseif ($request->has('reseller_id_filter') && $request->reseller_id_filter) {
            $redirectUrl = url('admin/sales/resellersales/' . $request->reseller_id_filter);
        }

        $params = [];
        if ($request->has('page') && $request->page) {
            $params['page'] = $request->page;
        }
        if ($request->has('keyword') && $request->keyword) {
            $params['keyword'] = $request->keyword;
        }
        if ($request->has('shop_filter') && $request->shop_filter) {
            $params['shop'] = $request->shop_filter;
        }
        if ($request->has('per_page_filter') && $request->per_page_filter) {
            $params['per_page'] = $request->per_page_filter;
        }
        $params['updated_id'] = $sale->id;

        $redirectUrl .= '?' . http_build_query($params);
            
            session()->flash('success', 'Edit ' . ($sale->edit_status == 1 ? 'Enabled' : 'Disabled') . ' Successfully!');
        return redirect($redirectUrl);
    }
}

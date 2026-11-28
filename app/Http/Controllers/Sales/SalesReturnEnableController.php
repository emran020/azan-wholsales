<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductOrder;

class SalesReturnEnableController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ProductOrder $sale)
    {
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

        if ((int) $sale->delivary_method === 1 && (int) $sale->payment_status === 1) {
            session()->flash('error', 'Paid dropship orders cannot be returned.');
            return redirect($redirectUrl);
        }

        $sale->update([
            'edit_status' => $sale->edit_status == 1 ? 0 : 1
        ]);

        session()->flash('success', 'Return ' . ($sale->edit_status == 1 ? 'Enabled' : 'Disabled') . ' Successfully!');
        return redirect($redirectUrl);
    }
}

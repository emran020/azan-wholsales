<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Services\RecordLockService;
use App\Services\Sales\NewOrderUpdateService;
use Illuminate\Http\Request;

class NewSalesUpdateController extends Controller
{
    public function __construct()
    {
        //$this->middleware('permission:sales-update', ['only' => ['__invoke']]);
    }
    public function __invoke(Request $request, $id, NewOrderUpdateService $orderUpdateService, RecordLockService $lockService)
    {
        $result = $orderUpdateService->updateOrder($id, $request);

        $order = ProductOrder::find($id);
        if ($order) {
            $lockService->release($order, auth()->id());
        }


        if ($result['status']) {
            $redirectUrl = 'admin/sales/list';
            if ($request->has('warehouse_id_filter') && $request->warehouse_id_filter) {
                $redirectUrl = 'admin/sales/warehouse/' . $request->warehouse_id_filter;
            } elseif ($request->has('reseller_id_filter') && $request->reseller_id_filter) {
                $redirectUrl = 'admin/sales/resellersales/' . $request->reseller_id_filter;
            }
            
            $params = [];
            if ($request->has('page') && $request->page) {
                $params['page'] = $request->page;
            }
            if ($request->has('keyword') && $request->keyword) {
                $params['keyword'] = $request->keyword;
            }
            if ($request->has('shop_filter') && $request->shop_filter) {
                $params['shop_filter'] = $request->shop_filter;
            }
            if ($request->has('per_page_filter') && $request->per_page_filter) {
                $params['per_page'] = $request->per_page_filter;
            }
            $params['updated_id'] = $id;
            
            $redirectUrl .= '?' . http_build_query($params);
            
            return redirect($redirectUrl)->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}

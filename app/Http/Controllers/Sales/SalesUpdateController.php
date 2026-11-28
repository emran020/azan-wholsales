<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Services\RecordLockService;
use App\Services\Sales\OrderUpdateService;
use Illuminate\Http\Request;

class SalesUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales-edit', ['only' => ['__invoke']]);
    }
    public function __invoke(Request $request, $id, OrderUpdateService $orderUpdateService, RecordLockService $lockService)
    {
        $result = $orderUpdateService->updateOrder($id, $request);

        $order = ProductOrder::find($id);
        if ($order) {
            //$lockService->release($order, auth()->id());
        }

        if ($result['status']) {
            return redirect('admin/sales/list')->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}

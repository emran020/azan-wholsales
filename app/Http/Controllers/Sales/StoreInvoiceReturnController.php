<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sales\StoreProductReturnRequest;
use App\Models\ProductOrder;
use App\Services\RecordLockService;
use App\Services\Sales\ProductReturnService;
use Illuminate\Support\Facades\DB;

class StoreInvoiceReturnController extends Controller
{
    public function __invoke(StoreProductReturnRequest $request, ProductReturnService $service, RecordLockService $lockService)
    {
        try {
            DB::beginTransaction();

            $service->process($request);

            DB::commit();

            $sessionData = $request->session()->get('product_order_data');
            if (!empty($sessionData) && isset($sessionData[0]['product_order_id'])) {
                $order = ProductOrder::find($sessionData[0]['product_order_id']);
                if ($order) {
                    $lockService->release($order, auth()->id());
                }
            }

            $request->session()->forget('product_order_data');

            return redirect()
                ->route('admin.returns.index')
                ->with('success', 'Product Return Processed Successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error processing return: ' . $e->getMessage());
        }
    }
}

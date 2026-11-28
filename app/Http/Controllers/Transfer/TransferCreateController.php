<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Services\Sales\UpdateProductService;
use App\Services\Transfer\TransferCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class TransferCreateController extends Controller
{
    public TransferCacheService $transferCacheService;
    public UpdateProductService $updateProductService;

    public function __construct()
    {
        $this->middleware('permission:transfer-create', ['only' => ['__invoke']]);
    }
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function __invoke(Request $request, TransferCacheService $transferCacheService, UpdateProductService $updateProductService)
    {
        $this->transferCacheService = $transferCacheService;
        $this->updateProductService = $updateProductService;
        $headerInfo = Redis::hget($this->transferCacheService->headerInfoKey(), 'info');
        $headerKey = $this->transferCacheService->headerInfoKey();
        $items = [];
        $invoiceAmounts = [];

        if (Redis::exists($headerKey) && $headerInfo != null) {
            $data = Redis::hget($headerKey, 'info');
            $headerInfo = $data ? json_decode($data, true) : [];

            if (!empty($headerInfo)) {
                $headerInfo['fromWarehouseName'] = Warehouse::find($headerInfo['warehouseId'])->name;
                $headerInfo['toWarehouseName'] = Warehouse::find($headerInfo['toWarehouseId'])->name;
                $productKey = $this->updateProductService->newTransferKey();
                Redis::expire($productKey, 3600);
                $items = $this->loadOrBuildInvoiceItems($productKey);
                $invoiceAmounts = $this->calculateBasicTotals($items);
            }

            $items = $this->transferCacheService->ascendingOrder($items);
        }

        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();

        return view('admin.pages.transfers.new-create', compact('warehouses', 'billers', 'items', 'headerInfo', 'invoiceAmounts'));
    }

    protected function loadOrBuildInvoiceItems(string $key): array
    {
        $redisItems = Redis::hgetall($key);
        Redis::expire($key, 3600);
        if (count($redisItems) > 0) {
            return array_map(function ($i) {
                return json_decode($i, true);
            }, $redisItems);
        }

        return array_map(function ($i) {
            return json_decode($i, true);
        }, Redis::hgetall($key));
    }

    protected function calculateBasicTotals(array $items,): array
    {
        $isReseller = $order->reseller_id ?? 0;

        $totals = [
            'subTotal'   => 0,
            'quantity'   => 0,
            'customerSubTotal' => 0,
            'grandTotal' => 0,
            'customerGrandTotal' => 0,
        ];


        foreach ($items as $item) {
            $totals['quantity']   += $item['quantity'];
            $totals['subTotal']   += $item['sub_total'];
            if ($isReseller) {
                $totals['customerSubTotal'] += $item['customer_price'];
            }
        }

        $totals['grandTotal'] = $totals['subTotal'];

        if ($isReseller) {
            $totals['customerGrandTotal'] += $item['customer_price'];
        }

        return $totals;
    }
}

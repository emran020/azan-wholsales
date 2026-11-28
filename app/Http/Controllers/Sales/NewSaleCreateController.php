<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Services\Sales\UpdateProductService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class NewSaleCreateController extends Controller
{
    public UpdateProductService $updateProductService;

    public function __construct()
    {
        $this->middleware('permission:sales-create', ['only' => ['__invoke']]);
    }
    public function __invoke(UpdateProductService $updateProductService)
    {
        $this->updateProductService = $updateProductService;
        $headerInfo = Redis::hget($this->updateProductService->headerInfoKey(), 'info');
        $headerKey = $this->updateProductService->headerInfoKey();

        $headerData = [];
        $items = [];
        $invoiceAmounts = [];

        if (Redis::exists($headerKey) && $headerInfo != null) {
            $data = Redis::hget($headerKey, 'info');
            $headerInfo = $data ? json_decode($data, true) : [];
            $customerName = Customer::find($headerInfo['customerId'])->name;
            $wareHouseName = Warehouse::find($headerInfo['warehouseId'])->name;
            $headerData['customerName'] = $customerName;
            $headerData['wareHouseName'] = $wareHouseName;
            $headerData['customer_id'] = $headerInfo['customerId'];
            $headerData['warehouse_id'] = $headerInfo['warehouseId'];
            $headerData['webId'] = $headerInfo['webId'];
            $productKey = $this->updateProductService->newOrdersKey($headerInfo['customerId']);
            $items = $this->loadOrBuildInvoiceItems($productKey);
            $invoiceAmounts = $this->calculateBasicTotals($items);
            $invoiceAmounts = $this->calculateInvoiceAmount($headerInfo['customerId'], $invoiceAmounts);
        }

        $items = $this->updateProductService->ascendingOrder($items);

        $biller     = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $districts = District::orderBy('district_name', 'ASC')->get();
        $packetsize = PacketSize::orderBy('id', 'ASC')->get();
        $warehouse = 0;

        return view('admin.pages.sales.new-create', compact('biller', 'warehouses', 'taxes', 'districts', 'packetsize', 'warehouse', 'headerData', 'items', 'invoiceAmounts'));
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

    protected function calculateInvoiceAmount($customerId, array $amounts): array
    {
        $userId = auth()->id();
        $key = "invoice:{$userId}:{$customerId}:totals";
        $invoiceAmounts = Redis::hgetall($key);

        if (!$invoiceAmounts) {
            $amounts['grandTotal'] = 0;
            $amounts['due'] = 0;
            Redis::set($key, json_encode($amounts));
            Redis::expire($key, 3600);
            return $amounts;
        }

        return json_decode($invoiceAmounts, true);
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

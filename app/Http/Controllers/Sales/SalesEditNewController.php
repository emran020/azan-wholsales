<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\ProductCode;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\TaxRate;
use App\Services\RecordLockService;
use Illuminate\Support\Facades\Redis;
use Illuminate\Http\Request;

class SalesEditNewController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales-edit', ['only' => ['__invoke']]);
    }
    public function __invoke(Request $request, $orderId, RecordLockService $lockService)
    {
        $order = ProductOrder::where('id', $orderId)->first();
        if ($order && $order->payment_status == 1 && $order->edit_enable == 0) {
            return redirect()->to('admin/sales/list?updated_id=' . $orderId)->with('error', 'This order is already paid and cannot be edited without admin permission.');
        }

        $lockResult = $lockService->acquire($order, auth()->id(), auth()->user()->name);
        if (!$lockResult['acquired']) {
            $redirectUrl = url()->previous() ?: route('admin.sales.index');
            return redirect($redirectUrl)->with('error', "This Sales Order is currently being edited by {$lockResult['locked_by']}. Please try again later.");
        }

        $page       = $request->page;
        $keyword    = $request->keyword;
        $per_page   = $request->per_page_filter;
        $shop       = $request->shop_filter;
        $warehouse_id = $request->warehouse_id_filter;
        $reseller_id = $request->reseller_id_filter;
        $order      = ProductOrder::findOrFail($orderId);
        $userId     = auth()->id();
        $warehouseId = $order->warehouse_id;
        $key        = $this->ordersKey($userId, $orderId);
        $order->load([
            'order_items' => function ($q) {
                return $q->where('quantity','!=', 0)->orderBy('id', 'DESC');
            },
            'order_items.product' => function ($q) use ($warehouseId) {
                $q->with([
                    'brand',
                    'productPrice' => function ($p) use ($warehouseId) {
                        return $p->where('warehouse_id', $warehouseId);
                    },
                ]);
            },
            'customer',
            'warehouse',
        ]);

        $taxes              = TaxRate::orderBy('name')->get();
        $districts          = District::orderBy('id')->get();
        $packetSizes        = PacketSize::orderBy('id')->get();
        $orderDistrictAreas = Area::where('district_id', $order->district_id)
            ->orderBy('name')->get();

        $items = $this->loadOrBuildInvoiceItems($key, $order);
        $invoiceAmounts = $this->calculateBasicTotals($items, $order);
        $invoiceAmounts = $this->calculateInvoiceAmount($order, $invoiceAmounts);

        return view('admin.pages.sales.edit-new', compact(
            'order',
            'items',
            'taxes',
            'districts',
            'orderDistrictAreas',
            'packetSizes',
            'invoiceAmounts',
            'page',
            'keyword',
            'shop',
            'per_page',
            'warehouse_id',
            'reseller_id'
        ));
    }

    protected function loadOrBuildInvoiceItems(string $key, ProductOrder $order): array
    {
        $hashKey  = $key;
        $orderKey = $key . ':order';

        if (Redis::exists($hashKey) && Redis::exists($orderKey)) {
            Redis::expire($hashKey, 3600);
            Redis::expire($orderKey, 3600);

            return $this->loadItemsFromRedis($hashKey, $orderKey);
        }

        $this->storeItemsInRedis($hashKey, $orderKey, $order);

        return $this->loadItemsFromRedis($hashKey, $orderKey);
    }


    protected function loadItemsFromRedis(string $hashKey, string $orderKey): array
    {
        $productIds = Redis::lrange($orderKey, 0, -1);

        $items = [];
        foreach ($productIds as $key => $productId) {
            $item = Redis::hget($hashKey, $productId);
            if ($item) {
                $items[] = json_decode($item, true);
                $items[$key]['order_key'] = $key + 1;
            }
        }

        return $items;
    }

    protected function storeItemsInRedis(string $hashKey, string $orderKey, ProductOrder $order): void
    {
        foreach ($order->order_items as $key => $item) {
            $item['order_key'] = ($key + 1);
            $data = $this->prepareItemData($item);

            Redis::hset($hashKey, $item->product_id, json_encode($data));
            Redis::rpush($orderKey, $item->product_id);
        }

        Redis::expire($hashKey, 3600);
        Redis::expire($orderKey, 3600);
    }

    protected function prepareItemData($item): array
    {
        $salesPrice = $item->price;
        $subTotal   = round($salesPrice * $item->quantity);

        $customerPrice = round($item->customer_price) != 0
            ? $item->customer_price
            : $item->price;

        $lastSellingPrice = null;
        if ($item->customer_id) {
            $lastSellingPrice = ProductOrderItem::where('product_id', $item->product_id)
                ->where('customer_id', $item->customer_id)
                ->latest('id')
                ->value('price');
        }

        return [
            "exist_order_id"      => $item->product_order_id,
            "product_id"          => $item->product_id,
            "warehouse_id"        => $item->warehouse_id,
            "brand_id"            => $item->brand_id,
            "product_size_id"     => $item->product_size_id,
            "product_color_id"    => $item->product_color_id,
            "name"                => $item->product_name,
            "sku"                 => $item->product_sku,
            "product_type"        => $item->product_type,
            "cost_price"          => $item->cost_price,
            "last_cost_price"     => $item->product->last_cost_price,
            "last_selling_price"  => $lastSellingPrice,
            "unit_price"          => $item->unit_price,
            "sale_price"          => $salesPrice,
            "customer_price"      => $customerPrice,
            "available_quantity"  => $item->product->productPrice->quantity,
            "quantity"            => $item->quantity,
            "sub_total"           => $subTotal,
            "order_key"           => $item->order_key,
            "code"                => $item->code ?: ProductCode::where('customer_id', $item->customer_id)->where('product_id', $item->product_id)->latest('id')->value('code'),
        ];
    }

    protected function calculateBasicTotals(array $items, ProductOrder $order): array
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

    protected function calculateInvoiceAmount($order, array $amounts): array
    {
        $userId = auth()->id();
        $key = "invoice:{$userId}:{$order->id}:totals";
        $invoiceAmounts = Redis::hgetall($key);

        if (!$invoiceAmounts) {
            $amounts['due'] = $order->due;

            $hasShipping = $order->shipping_charge > 0 && $order->shipping_charge !== null;
            $hasDiscount = $order->order_discount > 0 || $order->order_discount !== null;
            $hasCoupon = ($order->coupon_discount ?? 0) > 0;
            $grandTotal = (float) ($amounts['grandTotal'] ?? 0);
            $grandTotal += $hasShipping ? (float) $order->shipping_charge : 0;
            $grandTotal -= $hasDiscount ? (float) $order->order_discount : 0;
            $grandTotal -= $hasCoupon ? (float) $order->coupon_discount : 0;

            $amounts['grandTotal'] = $grandTotal;

            $amounts['due'] = $order->paid ? max(0, $grandTotal - (float) $order->paid) : $grandTotal;

            Redis::set($key, json_encode($amounts));
            Redis::expire($key, 3600);


            return $amounts;
        }

        return json_decode($invoiceAmounts, true);
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }
}

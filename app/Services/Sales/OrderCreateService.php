<?php

namespace App\Services\Sales;

use App\Constants\WareHouseType;
use App\Models\{Common\StockHistory,
    ProductOrder,
    Product,
    ComboProduct,
    ProductPrice,
    Customer,
    CustomerAddress,
    CustomerPayment,
    ProductCode};
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderCreateService
{
    public function create($request)
    {
        $this->validateCart($request);

        $customer = Customer::findOrFail($request->customer_id);
        $customerAddress = CustomerAddress::where('customer_id', $customer->id)->first();

        $productItems = $this->prepareProducts($request);
        $orderData = $this->prepareOrderData($request, $customer, $customerAddress);
        $this->validateStock($productItems);

        $order = ProductOrder::create($orderData);
        $order->order_items()->createMany($productItems);

        $this->handlePayment($request, $order);
        $this->updateStockAndDispatchJobs($order->id, $productItems);

        Session::forget(['cart_product_list', 'order_warehouse_customer']);
    }

    public function newCreate($request)
    {
        $headerKey = $this->headerInfoKey();
        $headerInfo = json_decode(Redis::hget($this->headerInfoKey(), 'info'), true);
        $this->validateCart($request, $headerInfo);
        $customer = Customer::findOrFail($request->customer_id);
        $customerAddress = CustomerAddress::where('customer_id', $customer->id)->first();
        $productItems = $this->prepareProducts($request);

        $orderData = $this->prepareOrderData($request, $customer, $customerAddress, $headerInfo, $productItems);
        $this->validateStock($productItems['productItems'], $headerInfo);
        $order = ProductOrder::create($orderData);
        $order->order_items()->createMany($productItems['productItems']);

        $customerId = $request->customer_id;
        foreach ($productItems['productItems'] as $item) {
            $itemCustId = $customerId ?? ($item['customer_id'] ?? null);
            if (!empty($item['code'])) {
                ProductCode::updateOrCreate(
                    [
                        'customer_id' => $itemCustId,
                        'product_id'  => $item['product_id'],
                    ],
                    [
                        'code' => $item['code'],
                    ]
                );
            } else {
                if ($itemCustId) {
                    ProductCode::where('customer_id', $itemCustId)
                        ->where('product_id', $item['product_id'])
                        ->delete();
                }
            }
        }

        $this->handlePayment($request, $order);
        $this->updateStockAndDispatchJobs($order->id, $productItems['productItems'], $headerInfo);
        $key = $this->newOrdersKey($request->customer_id);

        Redis::expire($key, 0);
        Redis::expire($headerKey, 0);
    }

    private function validateCart($request, $headerInfo)
    {
        if ($headerInfo['warehouseId'] == WareHouseType::EURASIA_SUPPLIES_WHOLESALE) {
            if (empty($headerInfo['reference_no']) && $request->get('reference_no') == "") {
                throw new \Exception('Please add Reference No!');
            }
        }

    }

    private function prepareProducts($request)
    {
        $productItems = [];
        $key = $this->newOrdersKey($request->customer_id);
        $cartData = Redis::hgetall($key);

        $cartProducts = [];
        foreach ($cartData as $productJson) {
            $cartProducts[] = json_decode($productJson, true);
        }

        $totalQuantity = 0;
        $totalUnitPrice = 0;
        $totalSalePrice = 0;

        $cartProducts  = $this->ascendingOrder($cartProducts);

        $codeMap = [];
        if ($request->has('code') && is_array($request->input('code'))) {
            $rawCodes = $request->input('code');
            $productIds = $request->input('product_id', []);
            $isAssoc = array_keys($rawCodes) !== range(0, count($rawCodes) - 1);
            if ($isAssoc) {
                $codeMap = $rawCodes;
            } else {
                foreach ($productIds as $idx => $pid) {
                    if (array_key_exists($idx, $rawCodes)) {
                        $codeMap[$pid] = $rawCodes[$idx];
                    }
                }
            }
        }

        foreach ($cartProducts as $product) {
            $pid = $product['product_id'];
            $itemCode = array_key_exists($pid, $codeMap) ? $codeMap[$pid] : ($product['code'] ?? null);
            if ($itemCode === '') {
                $itemCode = null;
            }

            $productItems[] = [
                'product_id' => $product['product_id'],
                'code' => $itemCode,
                'customer_id' => $request->customer_id,
                'brand_id' => $product['brand_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'cost_price' => $product['cost_price'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'unit_price' => $product['unit_price'],
                'price' => $product['sale_price'],
                'quantity' => $product['quantity'],
                'sale_quantity' => $product['quantity'],
                'total_amount' => $product['sale_price'] * $product['quantity'],
                'product_type' => $product['product_type'],
                'reseller_package_type' => $request->reseller_package_type,
                'reseller_package_price' => $request->reseller_package_price,
            ];

            $totalQuantity += $product['quantity'];
            $totalUnitPrice += $product['unit_price'] * $product['quantity'];
            $totalSalePrice += $product['sale_price'] * $product['quantity'];
        }

        $data['totalQuantity'] = $totalQuantity;
        $data['totalPrice'] = $totalSalePrice;
        $data['productWiseDiscount'] = $totalUnitPrice - $totalSalePrice;
        $data['productItems'] = $productItems;

        return $data;
    }

    private function determineSalesPrice($product)
    {
        if (!empty($product['offer_price'])
            && now()->between($product['offer_start_date'], $product['offer_end_date'])) {
            return $product['offer_price'];
        }

        return $product['adminsaleing_price'] > 0
            ? $product['adminsaleing_price']
            : $product['sale_price'];
    }

    private function prepareOrderData($request, $customer, $customerAddress, $headerInfo, $productItems)
    {
        $taxesValue = $request->taxes_value ?? 0;
        $shipping = $request->shipping_charge ?? 0;
        $total = $request->sub_total_amount + $taxesValue + $shipping;
        $orderDiscount = $request->order_discount ?? 0;
        $grandTotal = $total - $orderDiscount;

        return [
            'reference_no' => $request->reference_no,
            'customer_id' => $request->customer_id,
            'biller_id' => Auth::id(),
            'warehouse_id' => $headerInfo['warehouseId'],
            'web_id' => $headerInfo['webId'],
            'name' => $customer->name,
            'phone' => $customer->phone,
            'email' => $customer->email,
            'total_qty' => $productItems['totalQuantity'],
            'total_amount' => $productItems['totalPrice'],
            'shipping_charge' => $shipping,
            'sub_total' => $productItems['totalPrice'],
            'discount' => $productItems['productWiseDiscount'],
            'order_discount' => $orderDiscount,
            'grand_total' => $grandTotal,
            'paid' => $request->paid ?? 0,
            'due' => $request->due,
            'order_status' => $request->order_status,
            'payment_term' => $request->payment_term,
            'payment_status' => $request->payment_status,
            'order_date' => $request->order_date,
            'sale_note' => $request->sale_note,
            'staff_note' => $request->staff_note,
            'division_id' => $customerAddress->division_id ?? null,
            'district_id' => $customerAddress->district_id ?? null,
            'area_id' => $customerAddress->area_id ?? null,
            'billing_division_id' => $customerAddress->division_id ?? null,
            'billing_district_id' => $customerAddress->district_id ?? null,
            'billing_area_id' => $customerAddress->area_id ?? null,
            'address' => $customerAddress->address ?? null,
            'billing_name' => $customerAddress->name ?? null,
            'billing_phone' => $customerAddress->phone ?? null,
            'billing_email' => $customerAddress->email ?? null,
            'billing_address' => $customerAddress->address ?? null
        ];
    }

    private function validateStock($productItems, $headerInfo)
    {
        $outOfStock = [];

        foreach ($productItems as $item) {
            $product = Product::find($item['product_id']);

            if ($product) {
                if ($product->product_type == 3) {
                    $price = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $headerInfo['warehouseId'])
                        ->whereNull('deleted_at')
                        ->first();

                    if ($price->quantity >= $item['quantity']) {
                        $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                            ->whereNull('deleted_at')
                            ->get();

                        foreach ($comboProducts as $comboProduct) {
                            $comboStock = ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $headerInfo['warehouseId'])
                                ->whereNull('deleted_at')
                                ->first();

                            if ($comboStock && $item['quantity'] > $comboStock->quantity) {
                                $outOfStock[] = $comboProduct->product_id;
                            }
                        }
                    } else {
                        $outOfStock[] = $item['product_sku'];
                    }
                }
            }

            $price = ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $headerInfo['warehouseId'])
                ->first();

            if ($price && $item['quantity'] > $price->quantity) {
                $outOfStock[] = $item['product_sku'];
            }
        }

        if (!empty($outOfStock)) {
            throw new \Exception('Out of stock: ' . implode(',', $outOfStock));
        }
    }

    private function handlePayment($request, $order)
    {
        if ($request->paid > 0) {
            CustomerPayment::create([
                'customer_id' => $request->customer_id,
                'sales_id' => $order->id,
                'amount' => $request->paid,
                'paid_by' => $request->payment_term,
                'note' => "Payment for Order #{$order->id}",
                'date' => now(),
                'status' => 1,
            ]);
        }
    }

    private function updateStockAndDispatchJobs($orderId, $productItems, $headerInfo)
    {
        foreach ($productItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) continue;
            $method = $product->isCombo() ? 'decrementComboStock' : 'decrementStock';
            $this->$method($orderId, $item, $product, $headerInfo);
        }
    }

    private function decrementStock($orderId, $item, $product, $headerInfo)
    {
        $oldPrice =  ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $headerInfo['warehouseId'])
            ->first();

        $price =  ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $headerInfo['warehouseId'])
            ->first();

        $price->quantity -= $item['quantity'];
        $price->save();

        $price = ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $headerInfo['warehouseId'])
            ->first();

        $changeQty = $oldPrice->quantity - $price->quantity;

        if (!$price) return;

        $this->logStockHistory(
            $orderId,
            $product->sku,
            $item['product_id'],
            $headerInfo['warehouseId'],
            $item['cost_price'],
            0,
            $oldPrice->quantity,
            $price->quantity,
            $changeQty,
            $note = null
        );
    }

    private function logStockHistory(
        $referenceId,
        $sku,
        $productId,
        $warehouseId,
        $costPrice,
        $oldCostPrice,
        $oldQty,
        $newQty,
        $changeQty,
        $note = null
    )
    {
        StockHistory::create([
            'reference_id'      => $referenceId,
            'reference_type'    => 'sale',
            'action'            => 'store',
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'cost_price'        => $costPrice,
            'old_cost_price'    => $oldCostPrice,
            'user_id'           => Auth::id(),
            'old_quantity'      => $oldQty,
            'current_quantity'  => $newQty,
            'change_quantity'   => $changeQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
    }

    private function decrementComboStock($orderId, $item, $product, $headerInfo)
    {
        $combo =  ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $headerInfo['warehouseId'])
            ->whereNull('deleted_at');

        $comboInfo = $combo->first();

        if ($comboInfo->quantity >= $item['quantity']) {
            $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                ->whereNull('deleted_at')
                ->get();

            foreach ($comboProducts as $comboProduct) {

                $product = Product::find($comboProduct->product_id);

                $comboStock = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $headerInfo['warehouseId'])
                    ->whereNull('deleted_at')
                    ->first();


                $comboPrice =  ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $headerInfo['warehouseId'])
                    ->whereNull('deleted_at');

                $comboPrice->decrement('quantity', $item['quantity']);

                $comboPrice = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $headerInfo['warehouseId'])
                    ->whereNull('deleted_at')
                    ->first();

                $changeQty = $comboStock->quantity - $comboPrice->quantity;

                $data = [
                    'product_id' => $item['product_id'],
                    'sku' => $comboStock->sku,
                    'supplier' => 'AzanWholeSale',
                    'name' => $product->name,
                    'price' => $comboPrice->price_2,
                    'wholesale_price' => $product->wholesale_price,
                    'stock' => $comboPrice->quantity,
                ];

                $this->logStockHistory(
                    $orderId,
                    $product->sku,
                    $comboProduct->product_id,
                    $headerInfo['warehouseId'],
                    $item['cost_price'],
                    0,
                    $comboStock->quantity,
                    $comboPrice->quantity,
                    $changeQty,
                    $note = null
                );
            }

            $combo->decrement('quantity', $item['quantity']);
        }
    }

    public function newOrdersKey($customerId): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" . $customerId.'_SAVERS';
    }

    public function headerInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header';
    }

    public function ascendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return $a['order_key'] <=> $b['order_key'];
        });

        return $items;
    }
}

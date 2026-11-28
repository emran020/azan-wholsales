<?php

namespace App\Services\Sales;

use App\Constants\WareHouseType;
use App\Models\Product;
use App\Models\ProductCode;
use App\Models\ProductOrder;
use App\Models\Transfer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;

class UpdateProductService
{
    public static function calculateSalePrice($product, $isReseller, $webId)
    {
        $today = Carbon::today();
        $now = Carbon::now();
        $productPrice = $product->productPrice;

        if ($isReseller != 0) {
            return $product->wholesale_price;
        }

        if ((int) $productPrice->warehouse_id === WareHouseType::ONLINE_SALES && $webId != null) {
            if ((int) $webId === WareHouseType::EU_WEB) {
                if (
                    $productPrice->special_price_eu > 0 &&
                    !empty($productPrice->special_price_start_date_eu) &&
                    !empty($productPrice->special_price_end_date_eu)
                ) {
                    $specialStart = Carbon::parse($productPrice->special_price_start_date_eu);
                    $specialEnd = Carbon::parse($productPrice->special_price_end_date_eu);
                    if (strlen(trim((string) $productPrice->special_price_end_date_eu)) <= 10) {
                        $specialEnd = $specialEnd->endOfDay();
                    }

                    if ($now->between($specialStart, $specialEnd)) {
                        return $productPrice->special_price_eu;
                    }
                }

                if (
                    $productPrice->offer_price_2 > 0 &&
                    !empty($productPrice->offer_start_date_2) &&
                    !empty($productPrice->offer_end_date_2) &&
                    $today->between($productPrice->offer_start_date_2, $productPrice->offer_end_date_2)
                ) {
                    return $productPrice->offer_price_2;
                }

                return $productPrice->price_2;
            } else {
                if (
                    $productPrice->special_price_sh > 0 &&
                    !empty($productPrice->special_price_start_date_sh) &&
                    !empty($productPrice->special_price_end_date_sh)
                ) {
                    $specialStartSh = Carbon::parse($productPrice->special_price_start_date_sh);
                    $specialEndSh = Carbon::parse($productPrice->special_price_end_date_sh);
                    if (strlen(trim((string) $productPrice->special_price_end_date_sh)) <= 10) {
                        $specialEndSh = $specialEndSh->endOfDay();
                    }

                    if ($now->between($specialStartSh, $specialEndSh)) {
                        return $productPrice->special_price_sh;
                    }
                }

                if (
                    $productPrice->offer_price > 0 &&
                    !empty($productPrice->offer_start_date) &&
                    !empty($productPrice->offer_end_date) &&
                    $today->between($productPrice->offer_start_date, $productPrice->offer_end_date)
                ) {
                    return $productPrice->offer_price;
                }
            }
        }

        return $productPrice->price;
    }

    public function buildCartItem($customerId, $orderId, $transferId, $product, $unitPrice, $salePrice, $unitDiscount, $code = null): array
    {
        $productCode = $code ?? (
            $customerId
                ? ProductCode::where('customer_id', $customerId)->where('product_id', $product->id)->latest('id')->value('code')
                : null
        );

        return [
            "customer_id"       => $customerId,
            "transferId"        => $transferId,
            "order_id"          => $orderId,
            "product_id"        => $product->id,
            "code"              => $productCode,
            "warehouse_id"      => $product->productPrice->warehouse_id,
            "brand_id"          => $product->brand->id ?? null,
            "product_size_id"   => $product->productSize->id ?? null,
            "product_color_id"  => $product->productColor->id ?? null,
            "name"              => $product->name,
            "sku"               => $product->sku,
            "product_type"      => $product->product_type,
            "wholesale_price"   => $product->wholesale_price,
            "cost_price"        => $product->cost_price,
            "last_cost_price"   => $product->last_cost_price ?? 0,
            "last_selling_price" => $product->last_selling_price ?? 0,
            "unit_price"        => $unitPrice,
            "sale_price"        => $salePrice,
            "customer_price"    => $salePrice,
            "unit_discount"     => $unitDiscount,
            "available_quantity" => $product->productPrice->quantity,
            "quantity"          => 1,
            'sub_total'         => $salePrice,
        ];
    }

    public function saveToCart($item, $saleType, $headerInfo = []): array
    {
        if ($saleType !== 'create' && $saleType !== 'transfer' && $saleType !== 'transfer-update') {
            $key = $this->ordersKey($item['order_id']);
            $orderKey = $key . ':order';
            $length = count(Redis::hgetall($key));
            $item['order_key'] = $length + 1;
            Redis::multi();
            Redis::hset($key, $item['product_id'], json_encode($item));
            Redis::rpush($orderKey, $item['product_id']);
            Redis::expire($key, 3600);
            Redis::expire($orderKey, 3600);
            Redis::exec();

            $items = Redis::hgetall($key);

        } else {
            if ($saleType == 'transfer') {
                $headerKey = $this->headerTransferInfoKey();
                Redis::expire($headerKey, 0);
                if (!Redis::hexists($headerKey, 'info')) {
                    Redis::hset($headerKey, 'info', json_encode($headerInfo));
                    Redis::expire($headerKey, 3600);
                }

                $key = $this->newTransferKey();
                $length = Redis::hlen($key);
                $item['transfer_key'] = $length + 1;

                Redis::multi();
                Redis::hset($key, $item['product_id'], json_encode($item));
                Redis::expire($key, 3600);
                Redis::exec();

                $items = Redis::hgetall($key);
            } else if ($saleType == 'transfer-update') {
                $headerKey = $this->headerTransferUpdateInfoKey();

                if (!Redis::hexists($headerKey, 'info')) {
                    Redis::hset($headerKey, 'info', json_encode($headerInfo));
                    Redis::expire($headerKey, 3600);
                }

                $key = $this->transferUpdateKey($headerInfo['transferId']);
                $length = Redis::hlen($key);
                $item['transfer_key'] = $length + 1;

                Redis::multi();
                Redis::hset($key, $item['product_id'], json_encode($item));
                Redis::expire($key, 3600);
                Redis::exec();

                $items = Redis::hgetall($key);
            } else {
                $headerKey = $this->headerInfoKey();
                if (!Redis::hexists($headerKey, 'info')) {
                    Redis::hset($headerKey, 'info', json_encode($headerInfo));
                    Redis::expire($headerKey, 3600);
                }
                $key = $this->newOrdersKey($item['customer_id']);
                $length = Redis::hlen($key);
                $item['order_key'] = $length + 1;

                Redis::multi();
                Redis::hset($key, $item['product_id'], json_encode($item));
                Redis::expire($key, 3600);
                Redis::exec();

                $items = Redis::hgetall($key);
            }
        }

        return [
            'product' => $item,
            'invoice_amount' => $this->sumInvoiceItems(
                $item['order_id'] ?? null,
                $items,
                $saleType
            )
        ];
    }


    public function ordersKey($orderId = null): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : '_SAVERS');
    }

    public function newOrdersKey($customerId): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" . $customerId.'_SAVERS';
    }

    public function newTransferKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" . 'TRANSFER_SAVERS';
    }

    public function transferUpdateKey($id): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" .$id. 'TRANSFER_UPDATE_SAVERS';
    }

    public function headerInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header';
    }

    public function headerTransferInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header_transfer';
    }

    public function headerTransferUpdateInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header_update_transfer';
    }

    public function sumInvoiceItems($orderId, $items, $saleType)
    {
        $totalQty = 0;
        $totalSubTotal = 0;

        $order = ProductOrder::find($orderId);

        foreach ($items as $itemJson) {
            $item = json_decode($itemJson, true);

            if (!$item) {
                continue;
            }
            // Quantity sum
            $totalQty += isset($item['quantity']) ? (int)$item['quantity'] : 0;
            // Subtotal sum
            $totalSubTotal += isset($item['sub_total']) ? (int)$item['sub_total'] : 0;
        }
        $paid=$order->paid ?? 0;
        $grandTotal = 0;
        $due = 0;

        if ($saleType != 'create' && $saleType != 'transfer' && $saleType != 'transfer-update') {
            $hasShipping = $order->shipping_charge > 0 && $order->shipping_charge !== null;
            $hasDiscount = $order->order_discount > 0 || $order->order_discount !== null;

            if ($hasShipping || $hasDiscount) {
                $grandTotal = $totalSubTotal;
                $grandTotal += $hasShipping ? $order->shipping_charge : 0;
                $grandTotal -= $hasDiscount ? $order->order_discount : 0;
            }

            $due = $this->getDue($order, $grandTotal);
        } else {
            $due = $totalSubTotal;
            $grandTotal = $totalSubTotal;
        }


        return [
            'total_quantity' => $totalQty,
            'total_subtotal' => $totalSubTotal,
            'paid' => $paid,
            'due' => $due,
            'grand_total' => $grandTotal,
        ];
    }

    public function updateSalePrice($customerId, $orderId, $transferId, $productId, $salePrice, $customerPrice, $quantity, $oldQty, $type, $code = null)
    {
        if ($orderId) {
            $order = ProductOrder::findOrFail($orderId);
            $warehouseId = $order->warehouse_id;

            $product = Product::with([
                'productPrice' => function ($q) use ($warehouseId) {
                    $q->where('warehouse_id', $warehouseId);
                }
            ])->findOrFail($productId);

            $invoiceKey = $this->ordersKey($orderId);
            $items = Redis::hgetall($invoiceKey);

            if (!isset($items[$productId])) {
                return response()->json(['error' => ['Product not found']], 404);
            }

            $item = json_decode($items[$productId], true);

            $availableQuantity = $product->productPrice->quantity;
            $requestQty = ($oldQty ?? false) ? $quantity - $oldQty : $quantity;
            //dd($availableQuantity);
            if ($requestQty > $availableQuantity) {
                return response()->json([
                    'errors' => ['quantity' => ['Product stock is not available']]
                ], 422);
            }

            if ($order->reseller_id != 0) {
                $item['customer_price'] = $customerPrice;
                $item['customer_sub_total'] = (float) $customerPrice * (float) $item['quantity'];
            }

            if ($code !== null) {
                $item['code'] = $code;
            }

            $item['sale_price'] = $salePrice;
            $item['quantity']   = $quantity;
            $item['sub_total']  = (float) $salePrice * (float) $quantity;
            Redis::hset($invoiceKey, $productId, json_encode($item));
            $items = Redis::hgetall($invoiceKey);
            $invoice = $this->sumInvoiceItems($orderId, $items, 'edit');

        } else {
            if ($type == 'transfer' || $type == 'transfer-update') {
                if ($type == 'transfer-update') {
                    $transfer = Transfer::find($transferId);
                    $warehouseId = $transfer->warehouse_id;
                    $invoiceKey = $this->transferUpdateKey($transferId);
                } else {
                    $invoiceKey = $this->newTransferKey();
                    $headerInfo = json_decode(Redis::hget($this->headerTransferInfoKey(), 'info'), true);
                    $warehouseId = $headerInfo['warehouseId'] ?? null;
                }

                $product = Product::with([
                    'productPrice' => function ($q) use ($warehouseId) {
                        $q->where('warehouse_id', $warehouseId);
                    }
                ])->findOrFail($productId);

                $items = Redis::hgetall($invoiceKey);

                if (!isset($items[$productId])) {
                    return response()->json(['error' => ['Product not found']], 404);
                }

                $item = json_decode($items[$productId], true);
                $availableQuantity = $product->productPrice->quantity;

                if ($quantity > $availableQuantity) {
                    return response()->json([
                        'errors' => ['quantity' => ['Product stock is not available this warehouse']]
                    ], 422);
                }

                $item['quantity']   = $quantity;
                Redis::hset($invoiceKey, $productId, json_encode($item));
                $items = Redis::hgetall($invoiceKey);
                $invoice = $this->sumInvoiceItems($orderId, $items, $type);

                $invoice['product_id'] = $productId;
                $invoice['sub_total']  = $item['sub_total'] ?? 0;
                $invoice['quantity']   = $quantity;

                return response()->json([
                    'success' => true,
                    'invoice_amount' => $invoice
                ]);

            }

            $headerInfo = json_decode(Redis::hget($this->headerInfoKey(), 'info'), true);
            $warehouseId = $headerInfo['warehouseId'] ?? null;
            $product = Product::with([
                'productPrice' => function ($q) use ($warehouseId) {
                    $q->where('warehouse_id', $warehouseId);
                }
            ])->findOrFail($productId);

            $invoiceKey = $this->newOrdersKey($customerId);
            $items = Redis::hgetall($invoiceKey);

            if (!isset($items[$productId])) {
                return response()->json(['error' => ['Product not found']], 404);
            }

            $item = json_decode($items[$productId], true);
            $availableQuantity = $product->productPrice->quantity;
            $requestQty = ($oldQty ?? false) ? $quantity - $oldQty : $quantity;

            if ($quantity > $availableQuantity) {
                return response()->json([
                    'errors' => ['quantity' => ['Product stock is not available']]
                ], 422);
            }

            if ($code !== null) {
                $item['code'] = $code;
            }

            $item['sale_price'] = $salePrice;
            $item['quantity']   = $quantity;
            $item['sub_total']  = (float) $salePrice * (float) $quantity;
            Redis::hset($invoiceKey, $productId, json_encode($item));
            $items = Redis::hgetall($invoiceKey);
            $invoice = $this->sumInvoiceItems($orderId, $items, 'create');

        }
        $invoice['product_id'] = $productId;
        $invoice['sub_total']  = $item['sub_total'];
        $invoice['quantity']   = $quantity;
        $invoice['code']       = $item['code'] ?? null;

        return response()->json([
            'success' => true,
            'invoice_amount' => $invoice
        ]);
    }

    public function productRemoveFromCart($customerId, $orderId, $transferId, $productId, $type)
    {
        if ($type == 'create') {
            $productKey = $this->newOrdersKey($customerId);
            Redis::hdel($productKey, $productId);
            $items = Redis::hgetall($productKey);
            return [
                'invoice_amount'=> $this->sumInvoiceItems($orderId, $items, $type)
            ];
        }

        if ($type == 'transfer') {
            if($transferId){
                $productKey = $this->transferUpdateKey($transferId);
                Redis::hdel($productKey, $productId);
                $items = Redis::hgetall($productKey);
                return [
                    'invoice_amount'=> $this->sumInvoiceItems($orderId, $items, $type)
                ];
            }

            $productKey = $this->newTransferKey();
            Redis::hdel($productKey, $productId);
            $items = Redis::hgetall($productKey);
            return [
                'invoice_amount'=> $this->sumInvoiceItems($orderId, $items, $type)
            ];
        }

        $invoiceKey = $this->ordersKey($orderId);
        Redis::hdel($invoiceKey, $productId);
        if ($orderId) {
            $order = ProductOrder::find($orderId);
            $targetCustomerId = $customerId ?: ($order ? $order->customer_id : null);
            if ($targetCustomerId) {
                ProductCode::where('customer_id', $targetCustomerId)
                    ->where('product_id', $productId)
                    ->delete();
            }
        }
        $items = Redis::hgetall($invoiceKey);
        return [
            'invoice_amount'=> $this->sumInvoiceItems($orderId, $items, $type)
        ];
    }

    /**
     * @param $order
     * @param int $grandTotal
     * @return int
     */
    public function getDue($order, int $grandTotal): int
    {
        return $order->paid ? $grandTotal - $order->paid : $grandTotal;
    }

    public function ascendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return $a['order_key'] <=> $b['order_key'];
        });

        return $items;
    }

    public function descendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return $b['order_key'] <=> $a['order_key'];
        });

        return $items;
    }
}


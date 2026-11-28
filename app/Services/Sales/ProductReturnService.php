<?php

namespace App\Services\Sales;

use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\CustomerPayment;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\ProductReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class ProductReturnService
{
    /**
     * @throws Exception
     */
    public function process($request)
    {
        $sessionData = $request->session()->get('product_order_data');

        if (empty($sessionData) || !isset($sessionData[0])) {
            throw new Exception('Session data not found. Please select an order first.');
        }

        $orderId = $sessionData[0]['product_order_id'];
        $order = ProductOrder::findOrFail($orderId);
        $shippingCharge = $order->shipping_charge ?? 0;

        if ($order->order_status == 0) {
            throw new Exception('The invoice is already cancelled.');
        }

        [$returnItems, $totalQty, $totalAmount] = $this->prepareReturnItems($request, $sessionData);

        if (empty($returnItems)) {
            throw new Exception('Please select at least one product for return.');
        }

        DB::transaction(function () use ($request, $order, $returnItems, $totalQty, $totalAmount, $shippingCharge) {

            $isWithDelivery = $request->has('is_with_delivery_charge')
                ? ($request->boolean('is_with_delivery_charge') ? 1 : 0)
                : (!empty($request->deleveryChearge) ? 1 : 0);

            $effectiveShippingCharge = ((int) $order->delivary_method === 1 && !empty($order->customer_shipping_charge))
                ? (float) $order->customer_shipping_charge
                : (float) ($shippingCharge ?? 0);

            $deliveryChargeAmount = $request->has('delivery_charge_amount')
                ? (float) $request->delivery_charge_amount
                : ($isWithDelivery ? $effectiveShippingCharge : 0.00);

            $isWithDiscount = $request->has('is_with_discount')
                ? ($request->boolean('is_with_discount') ? 1 : 0)
                : (!empty($request->with_discount) ? 1 : 0);

            $requestedDiscount = (float) ($request->order_discount ?? $request->discount_amount ?? 0.00);
            $existingOrderDiscount = (float) ($order->order_discount > 0 ? $order->order_discount : ($order->discount ?? 0));
            $discountAmount = $isWithDiscount ? min($requestedDiscount, $existingOrderDiscount) : 0.00;

            // Minus discount amount with selected items amount
            $effectiveReturnTotal = max(0.0, round($totalAmount - $discountAmount, 2));

            $productReturnData = [
                'order_id'                => $order->id,
                'biller_id'               => $request->biller_id,
                'warehouse_id'            => $order->warehouse_id,
                'customer_id'             => $order->customer_id,
                'product_return_publish'  => 1,
                'total_qty'               => $totalQty,
                'total_amount'            => $effectiveReturnTotal,
                'return_date'             => $request->return_date,
                'return_note'             => $request->return_note,
                'reson_for_cancellation'  => $request->reson_for_cancellation,
                'created_by'              => Auth::id(),
                'is_with_delivery_charge' => $isWithDelivery,
                'delivery_charge_amount'  => $deliveryChargeAmount,
                'is_with_discount'        => $isWithDiscount,
                'discount_amount'         => $discountAmount,
            ];

            if ((int) $order->delivary_method === 1) {
                $customerSelectedTotal = array_sum(array_column($returnItems, 'customer_total_amount'));
                $productReturnData['customer_total_amount'] = max(0.0, round($customerSelectedTotal - $discountAmount, 2));
                $productReturnData['reseller_id']           = $order->reseller_id;
                $productReturnData['reseller_store']        = $order->reseller_store_id;
            }

            $productReturn = ProductReturn::create($productReturnData);

            $productReturn->product_return_item()->createMany($returnItems);

            $this->syncInventory($returnItems, $order->id);
            $paidReduction = $this->updateOrderTotals($order, $returnItems, $totalQty, $totalAmount, $request, $shippingCharge, $discountAmount);
            $this->updateCustomerPayments($request, $order, $paidReduction);
        });

        return response()->json(['message' => 'Product return saved successfully!'], 200);
    }


    private function prepareReturnItems($request, array $sessionData): array
    {
        $items = [];
        $totalQty = 0;
        $totalAmount = 0;

        $defaultOrderId = $sessionData[0]['product_order_id'];
        $defaultCustomerId = $sessionData[0]['customer_id'];
        $warehouseId = ProductOrder::findOrFail($defaultOrderId)->warehouse_id;

        $sessionByProductId = [];
        foreach ($sessionData as $row) {
            if (isset($row['product_id'])) {
                $sessionByProductId[(int) $row['product_id']] = $row;
            }
        }

        $processedProductIds = [];

        foreach ($request->product_id as $index => $productId) {
            $productIdInt = (int) $productId;
            $sessionItem = $sessionByProductId[$productIdInt] ?? null;

            $isCheckedInRequest = !empty($request->delete_check[$productId]) && $request->delete_check[$productId] == 1;
            $isCheckedInSession = !empty($sessionItem['is_checked']) && (int) $sessionItem['is_checked'] === 1;

            if (!$isCheckedInRequest && !$isCheckedInSession) {
                continue;
            }

            $processedProductIds[$productIdInt] = true;

            $orderId = $sessionItem['product_order_id'] ?? $defaultOrderId;

            $rawQty = $request->quantity[$index] ?? ($sessionItem['quantity'] ?? 0);
            $rawPrice = $request->price[$index] ?? ($sessionItem['price'] ?? 0);
            $unitPrice = $request->unit_price[$index] ?? ($sessionItem['unit_price'] ?? 0);

            $quantity = convertToInt($rawQty);
            $salePrice = convertToInt($rawPrice);
            $lineTotal = $quantity * $salePrice;

            $customerPrice = isset($request->customer_price[$index])
                ? (float) $request->customer_price[$index]
                : (float) ($sessionItem['customer_price'] ?? 0);

            if ($customerPrice <= 0) {
                $orderItem = ProductOrderItem::where('product_id', $productIdInt)
                    ->where('product_order_id', $orderId)
                    ->first();
                if ($orderItem && (float) $orderItem->customer_price > 0) {
                    $customerPrice = (float) $orderItem->customer_price;
                }
            }

            $customerLineTotal = $quantity * $customerPrice;

            $items[] = [
                'warehouse_id'          => $warehouseId,
                'customer_id'           => $defaultCustomerId,
                'product_id'            => $productIdInt,
                'product_name'          => $request->product_name[$index] ?? ($sessionItem['product_name'] ?? ''),
                'product_sku'           => $request->product_sku[$index] ?? ($sessionItem['product_sku'] ?? ''),
                'product_type'          => $request->product_type[$index] ?? ($sessionItem['product_type'] ?? 1),
                'brand_id'              => $request->brand_id[$index] ?? ($sessionItem['brand_id'] ?? null),
                'product_size_id'       => $request->product_size_id[$index] ?? ($sessionItem['product_size_id'] ?? null),
                'product_color_id'      => $request->product_color_id[$index] ?? ($sessionItem['product_color_id'] ?? null),
                'unit_price'            => $unitPrice,
                'price'                 => $salePrice,
                'customer_price'        => $customerPrice,
                'quantity'              => $quantity,
                'total_amount'          => $lineTotal,
                'customer_total_amount' => $customerLineTotal,
            ];

            $totalQty += $quantity;
            $totalAmount += $lineTotal;
        }

        // Fallback for any item checked in session whose form row was not in product_id[]
        foreach ($sessionByProductId as $productIdInt => $sessionItem) {
            if (isset($processedProductIds[$productIdInt])) {
                continue;
            }
            $isCheckedInRequest = !empty($request->delete_check[$productIdInt]) && $request->delete_check[$productIdInt] == 1;
            $isCheckedInSession = !empty($sessionItem['is_checked']) && (int) $sessionItem['is_checked'] === 1;
            if (!$isCheckedInRequest && !$isCheckedInSession) {
                continue;
            }

            $quantity = convertToInt($sessionItem['quantity'] ?? 0);
            if ($quantity <= 0) {
                continue;
            }
            $salePrice = convertToInt($sessionItem['price'] ?? 0);
            $unitPrice = $sessionItem['unit_price'] ?? 0;
            $lineTotal = $quantity * $salePrice;
            $customerPrice = (float) ($sessionItem['customer_price'] ?? 0);
            $customerLineTotal = $quantity * $customerPrice;

            $items[] = [
                'warehouse_id'          => $warehouseId,
                'customer_id'           => $defaultCustomerId,
                'product_id'            => $productIdInt,
                'product_name'          => $sessionItem['product_name'] ?? '',
                'product_sku'           => $sessionItem['product_sku'] ?? '',
                'product_type'          => $sessionItem['product_type'] ?? 1,
                'brand_id'              => $sessionItem['brand_id'] ?? null,
                'product_size_id'       => $sessionItem['product_size_id'] ?? null,
                'product_color_id'      => $sessionItem['product_color_id'] ?? null,
                'unit_price'            => $unitPrice,
                'price'                 => $salePrice,
                'customer_price'        => $customerPrice,
                'quantity'              => $quantity,
                'total_amount'          => $lineTotal,
                'customer_total_amount' => $customerLineTotal,
            ];

            $totalQty += $quantity;
            $totalAmount += $lineTotal;
        }

        return [$items, $totalQty, $totalAmount];
    }

    private function syncInventory(array $returnItems, int $orderId): void
    {
        foreach ($returnItems as $item) {

            $orderItem = ProductOrderItem::where('product_id', $item['product_id'])
                ->where('product_order_id', $orderId)
                ->firstOrFail();

            if ($item['product_type'] == 3) {
                // Return for Combo Product components
                $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                foreach ($comboProducts as $comboItem) {
                    $multiplier = $comboItem->offer_quantity ?? 1;
                    $incrementQty = $item['quantity'] * $multiplier;
                    $this->updateStockAndLog($comboItem->product_id, $item['warehouse_id'], $incrementQty, $orderId);
                }

                // Also update combo product stock itself
                $this->updateStockAndLog($item['product_id'], $item['warehouse_id'], $item['quantity'], $orderId);
            } else {
                // Standard Product
                $this->updateStockAndLog($item['product_id'], $item['warehouse_id'], $item['quantity'], $orderId);
            }

            $this->updateOrderItemStatus($orderItem, $item);
        }
    }

    private function updateOrderItemStatus(ProductOrderItem $orderItem, array $item): void
    {
        //dd('fully retur')
        $orderItem->decrement('quantity', $item['quantity']);
        $orderItem->decrement('total_amount', $item['total_amount']);
        $orderItem->increment('return_quantity', $item['quantity']);

        $customerReduction = (float) ($item['customer_total_amount'] ?? ($item['quantity'] * ($orderItem->customer_price ?? 0)));
        if ($customerReduction > 0) {
            $orderItem->decrement('customer_total_amount', min((float) $orderItem->customer_total_amount, $customerReduction));
        }

        if ($orderItem->quantity === 0) {
            $orderItem->update([
                'status'                => 0,
                'customer_total_amount' => 0,
            ]); // Fully returned
        } else {
            $orderItem->update(['status' => 2]); // Partially returned
        }
    }


    private function updateOrderTotals(ProductOrder $order, array $returnItems, int $totalQty, float $totalAmount, $request, float $shippingCharge, float $discountAmount = 0.0): float
    {
        $updateData = [
            'total_qty' => max(0, $order->total_qty - $totalQty),
        ];

        // Deduct discount value from product_orders table
        if ($discountAmount > 0) {
            if ((float) $order->order_discount > 0) {
                $updateData['order_discount'] = max(0.0, round((float) $order->order_discount - $discountAmount, 2));
            } elseif ((float) $order->discount > 0) {
                $updateData['discount'] = max(0.0, round((float) $order->discount - $discountAmount, 2));
            }
        }

        // If order payment_status == 0 (Unpaid): directly update grand_total & due in product_orders table
        // For paid orders (payment_status != 0), preserve existing deferred logic handled via Customer Refund
        if ((int) $order->payment_status === 0) {
            $isWithDelivery = $request->has('is_with_delivery_charge')
                ? ($request->boolean('is_with_delivery_charge') ? 1 : 0)
                : (!empty($request->deleveryChearge) ? 1 : 0);

            $shippingReduction = 0.0;
            if ($isWithDelivery) {
                $deliveryChargeAmount = $request->filled('delivery_charge_amount')
                    ? (float) $request->delivery_charge_amount
                    : (float) ($order->shipping_charge ?? 0);
                $shippingReduction = min((float) ($order->shipping_charge ?? 0), $deliveryChargeAmount);
                $updateData['shipping_charge'] = max(0.0, round((float) $order->shipping_charge - $shippingReduction, 2));
            }

            $currentSubTotal = (float) $order->sub_total;
            $isFullReturn = ($totalQty >= (int) $order->total_qty) || ($totalAmount >= $currentSubTotal);

            if ($isFullReturn) {
                $updateData['sub_total'] = 0.0;
                $updateData['total_amount'] = 0.0;
                if ((float) $order->order_discount > 0) {
                    $updateData['order_discount'] = 0.0;
                }
                if ((float) $order->discount > 0) {
                    $updateData['discount'] = 0.0;
                }
                if ((float) $order->coupon_discount > 0) {
                    $updateData['coupon_discount'] = 0.0;
                }

                $newGrandTotal = ($shippingReduction >= (float) $order->shipping_charge)
                    ? 0.0
                    : max(0.0, round((float) $order->shipping_charge - $shippingReduction, 2));
            } else {
                $subTotalReduction = min((float) $order->sub_total, (float) $totalAmount);
                $updateData['sub_total'] = max(0.0, round((float) $order->sub_total - $subTotalReduction, 2));
                $updateData['total_amount'] = max(0.0, round((float) $order->total_amount - $subTotalReduction, 2));

                $effectiveReturnTotal = max(0.0, round($totalAmount - $discountAmount, 2));
                $grandTotalReduction = $effectiveReturnTotal + $shippingReduction;
                $newGrandTotal = max(0.0, round((float) $order->grand_total - $grandTotalReduction, 2));
            }

            $updateData['grand_total'] = $newGrandTotal;

            if ((float) $order->paid <= 0) {
                $updateData['due'] = $newGrandTotal;
            } else {
                $grandTotalReduction = max(0.0, (float) $order->grand_total - $newGrandTotal);
                $dueReduction = min((float) $order->due, $grandTotalReduction);
                $updateData['due'] = max(0.0, round((float) $order->due - $dueReduction, 2));
            }

            // For dropship orders, also update customer totals if unpaid
            if ((int) $order->delivary_method === 1) {
                $customerItemsReduction = 0.0;
                foreach ($returnItems as $item) {
                    $customerPrice = (float) ($item['customer_price'] ?? 0);
                    if ($customerPrice <= 0) {
                        $orderItem = ProductOrderItem::where('product_id', $item['product_id'])
                            ->where('product_order_id', $order->id)
                            ->first();
                        $customerPrice = (float) ($orderItem->customer_price ?? 0);
                    }
                    $customerItemsReduction += ($item['quantity'] * $customerPrice);
                }

                $customerShippingReduction = 0.0;
                if ($isWithDelivery) {
                    $customerDeliveryChargeAmount = $request->filled('delivery_charge_amount')
                        ? (float) $request->delivery_charge_amount
                        : (float) ($order->customer_shipping_charge ?? 0);
                    $customerShippingReduction = min((float) ($order->customer_shipping_charge ?? 0), $customerDeliveryChargeAmount);
                    $updateData['customer_shipping_charge'] = max(0.0, round((float) $order->customer_shipping_charge - $customerShippingReduction, 2));
                }

                if ($isFullReturn) {
                    $updateData['customer_sub_total'] = 0.0;
                    $updateData['customer_total_amount'] = 0.0;
                    $newCustomerTotalPrice = ($customerShippingReduction >= (float) $order->customer_shipping_charge)
                        ? 0.0
                        : max(0.0, round((float) $order->customer_shipping_charge - $customerShippingReduction, 2));
                } else {
                    $custSubReduction = min((float) $order->customer_sub_total, $customerItemsReduction);
                    $updateData['customer_sub_total'] = max(0.0, round((float) $order->customer_sub_total - $custSubReduction, 2));
                    $updateData['customer_total_amount'] = max(0.0, round((float) $order->customer_total_amount - $custSubReduction, 2));

                    $customerEffectiveReturn = max(0.0, round($customerItemsReduction - $discountAmount, 2));
                    $customerTotalPriceReduction = $customerEffectiveReturn + $customerShippingReduction;
                    $newCustomerTotalPrice = max(0.0, round((float) $order->customer_total_price - $customerTotalPriceReduction, 2));
                }

                $updateData['customer_total_price'] = $newCustomerTotalPrice;
                if ((float) ($order->customer_paid ?? 0) <= 0) {
                    $updateData['customer_due'] = $newCustomerTotalPrice;
                } else {
                    $custTotalReduction = max(0.0, (float) $order->customer_total_price - $newCustomerTotalPrice);
                    $custDueReduction = min((float) $order->customer_due, $custTotalReduction);
                    $updateData['customer_due'] = max(0.0, round((float) $order->customer_due - $custDueReduction, 2));
                }
            }
        }

        $order->update($updateData);

        return 0.0;
    }


    private function updateCustomerPayments($request, ProductOrder $order, float $paidReduction): void
    {
        if ($paidReduction <= 0) {
            return;
        }

        // Automatic LIFO adjustment (Last In, First Out)
        // Get all payments for this order, newest first
        $payments = $order->customer_payments()
            ->orderBy('id', 'desc')
            ->get();

        foreach ($payments as $payment) {
            if ($paidReduction <= 0) break;

            $reduction = min((float)$payment->amount, $paidReduction);

            $payment->update([
                'amount' => round($payment->amount - $reduction, 2),
                'note'   => ($payment->note ? $payment->note . ' | ' : '') . "Refund for Return",
            ]);

            $paidReduction -= $reduction;
        }

        $order->update(['edit_status' => 0]);
    }

    private function updateStockAndLog(int $productId, int $warehouseId, int $quantity, int $orderId): void
    {
        $product = Product::find($productId);
        if (!$product) {
            return;
        }

        $productPrice = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->increment('quantity', $quantity);

        $currentPrice = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        $this->logStockHistory(
            $orderId,
            $product->sku ?? null,
            $productId,
            $warehouseId,
            $product->cost_price,
            $product->last_cost_price,
            $productPrice->quantity ?? 0,
            $quantity,
            $currentPrice->quantity ?? $quantity,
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
        $changeQty,
        $newQty,
        $note = null
    )
    {
        StockHistory::create([
            'reference_id'      => $referenceId,
            'reference_type'    => 'sale',
            'action'            => 'return',
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'cost_price'        => $costPrice,
            'old_cost_price'    => $oldCostPrice,
            'user_id'           => Auth::id(),
            'old_quantity'      => $oldQty,
            'change_quantity'   => $changeQty,
            'current_quantity'  => $newQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
    }
}

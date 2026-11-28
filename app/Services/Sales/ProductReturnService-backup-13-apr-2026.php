<?php

namespace App\Services\Sales;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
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

        try {
            DB::transaction(function () use ($request, $order, $returnItems, $totalQty, $totalAmount, $shippingCharge) {

                $productReturn = ProductReturn::create([
                    'order_id'       => $order->id,
                    'biller_id'      => $request->biller_id,
                    'warehouse_id'   => $order->warehouse_id,
                    'customer_id'    => $order->customer_id,
                    'product_return_publish' => 1,
                    'total_qty'      => $totalQty,
                    'total_amount'   => $totalAmount,
                    'return_date'    => $request->return_date,
                    'return_note'    => $request->return_note,
                    'reson_for_cancellation' => $request->reson_for_cancellation,
                    'created_by'     => Auth::id(),
                ]);

                $productReturn->product_return_item()->createMany($returnItems);

                $this->syncInventory($returnItems, $order->id);
                $this->updateOrderTotals($order, $returnItems, $totalQty, $totalAmount, $request, $shippingCharge);
                $this->updateCustomerPayments($request, $order, $totalAmount);
            });

            return response()->json(['message' => 'Product return saved successfully!'], 200);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }


    private function prepareReturnItems($request, array $sessionData): array
    {
        $items = [];
        $totalQty = 0;
        $totalAmount = 0;

        foreach ($request->product_id as $index => $productId) {
            if (empty($request->delete_check[$productId]) || $request->delete_check[$productId] != 1) {
                continue;
            }

            $orderId = $sessionData[$index]['product_order_id'];
            $warehouseId = ProductOrder::findOrFail($orderId)->warehouse_id;

            $quantity = convertToInt($request->quantity[$index]);
            $salePrice = convertToInt($request->price[$index]);
            $unitPrice = ($request->unit_price[$index]);
            $lineTotal = $quantity * $salePrice;

            $items[] = [
                'warehouse_id' => $warehouseId,
                'customer_id' => $sessionData[0]['customer_id'],
                'product_id' => $productId,
                'product_name' => $request->product_name[$index],
                'product_sku' => $request->product_sku[$index],
                'product_type' => $request->product_type[$index],
                'brand_id' => $request->brand_id[$index],
                'product_size_id' => $request->product_size_id[$index],
                'product_color_id' => $request->product_color_id[$index],
                'unit_price' => $unitPrice,
                'price' => $salePrice,
                'quantity' => $quantity,
                'total_amount' => $lineTotal,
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

    private function dispatchStockUpdateJobs($product, $productPrice, array $item): void
    {
        if ($item['warehouse_id'] != 1 || !$productPrice || $productPrice->quantity > 0) {
            return;
        }

        $payload = [
            'product_id' => $product->id,
            'sku' => $product->sku,
            'supplier' => 'AzanWholeSale',
            'name' => $product->name,
            'price' => $productPrice->price_2,
            'wholesale_price' => $product->wholesale_price,
            'stock' => $productPrice->quantity,
        ];
    }


    private function updateOrderItemStatus(ProductOrderItem $orderItem, array $item): void
    {
        //dd('fully retur')
        $orderItem->decrement('quantity', $item['quantity']);
        $orderItem->decrement('total_amount', $item['total_amount']);
        $orderItem->increment('return_quantity', $item['quantity']);

        if ($orderItem->quantity === 0) {
            $orderItem->update(['status' => 0]); // Fully returned
        } else {
            $orderItem->update(['status' => 2]); // Partially returned
        }
    }


    private function updateOrderTotals(ProductOrder $order, array $returnItems, int $totalQty, float $totalAmount, $request, float $shippingCharge): void
    {
        $currentSubTotal = (float) $order->sub_total;
        $isFullReturn = ($totalQty >= $order->total_qty) || ($totalAmount >= $currentSubTotal);

        $customerSubTotalReduction = 0;

        if ($isFullReturn) {
            $subTotalReduction = $order->sub_total;
            $orderDiscountReduction = $order->order_discount;
            $couponDiscountReduction = $order->coupon_discount;
            $taxesReduction = $order->taxes_value;
            $customerSubTotalReduction = $order->customer_total_amount;
            $resellerDiscountReduction = $order->reseller_discount;
        } else {
            $subTotalReduction = $totalAmount;
            $orderDiscountReduction = 0; // Flat
            $couponDiscountReduction = 0;
            $taxesReduction = 0; // Flat

            foreach ($returnItems as $item) {
                $orderItem = ProductOrderItem::where('product_id', $item['product_id'])
                    ->where('product_order_id', $order->id)
                    ->first();
                if ($orderItem) {
                    $customerPrice = $orderItem->customer_price ?? 0;
                    $customerSubTotalReduction += ($item['quantity'] * $customerPrice);
                }
            }
        }

        $shippingReduction = 0;
        if ($request->deleveryChearge) {
            $shippingReduction = $order->shipping_charge;
        }

        $grandTotalReduction = ($subTotalReduction + $taxesReduction + $shippingReduction)
                               - ($orderDiscountReduction + $couponDiscountReduction);

        // Standard accounting: Return applies to Due first, then Paid.
        $dueReduction = 0;
        $paidReduction = 0;

        if ($order->due > 0) {
            $dueReduction = min((float)$order->due, (float)$grandTotalReduction);
            $remaining = $grandTotalReduction - $dueReduction;
            if ($remaining > 0) {
                $paidReduction = $remaining;
            }
        } else {
            $paidReduction = $grandTotalReduction;
        }

        $customerDueReduction = 0;
        $customerPaidReduction = 0;

        if ($order->customer_due > 0) {
            $customerDueReduction = min((float)$order->customer_due, (float)$customerSubTotalReduction);
            $customerRemaining = $customerSubTotalReduction - $customerDueReduction;
            if ($customerRemaining > 0) {
                $customerPaidReduction = $customerRemaining;
            }
        } else {
            $customerPaidReduction = $customerSubTotalReduction;
        }

        $order->update([
            'total_qty'       => max(0, $order->total_qty - $totalQty),
            'total_amount'    => round($order->total_amount - $subTotalReduction, 2),
            'sub_total'       => round($order->sub_total - $subTotalReduction, 2),
            'order_discount'  => round($order->order_discount - $orderDiscountReduction, 2),
            'coupon_discount' => round($order->coupon_discount - $couponDiscountReduction, 2),
            'taxes_value'     => round($order->taxes_value - $taxesReduction, 2),
            'shipping_charge' => round($order->shipping_charge - $shippingReduction, 2),
            'grand_total'     => round($order->grand_total - $grandTotalReduction, 2),
            'due'             => round($order->due - $dueReduction, 2),
            'paid'            => round($order->paid - $paidReduction, 2),
            'customer_total_amount' => round($order->customer_total_amount - $customerSubTotalReduction - $resellerDiscountReduction, 2),
            'customer_paid' => round($order->customer_paid - $customerPaidReduction, 2),
            'customer_sub_total' => round($order->customer_sub_total - $customerSubTotalReduction - $resellerDiscountReduction, 2),
            'customer_total_price' => round($order->customer_total_price - $customerSubTotalReduction - $resellerDiscountReduction, 2),
            'customer_due' => round($order->customer_due - $customerDueReduction, 2),
        ]);
    }


    private function updateCustomerPayments($request, ProductOrder $order, float $totalAmount): void
    {
        if (!$request->has('payment_ids') || !$request->has('amount')) {
            return;
        }

        foreach ($request->payment_ids as $paymentId) {
            $newAmount = $request->amount[$paymentId] ?? null;
            if ($newAmount === null) continue;

            $payment = CustomerPayment::find($paymentId);
            if (!$payment) continue;

            $payment->update([
                'amount' => $newAmount,
                'note'   => $request->note,
            ]);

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

<?php

namespace App\Services\Sales;

use App\Models\CustomerPayment;
use App\Models\CustomerRefund;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\ResellerPayment;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CustomerRefundService
{
    public function __construct(
        protected CustomerRefundRepositoryInterface $refundRepository
    ) {}
    /**
     * Compute maximum refundable bounds and financial breakdown for an order.
     */
    public function getRefundableBreakdown(ProductOrder $order, bool $withDeliveryCharge = false): array
    {
        $isDropship = ((int) $order->delivary_method === 1);

        // Core financial metrics
        $grandTotal = (float) $order->grand_total;
        $orderPaid  = (float) $order->paid;
        $orderDue   = (float) $order->due;

        $customerTotalPrice = (float) ($order->customer_total_price ?? 0);
        $customerPaid       = (float) ($order->customer_paid ?? 0);
        $customerDue        = (float) ($order->customer_due ?? 0);

        // Historical already disbursed refunds
        $alreadyRefunded = (float) $order->customer_refunds()
            ->where('status', 1)
            ->sum('customer_refund_amount');

        // Net cash collected from customer
        $totalCollected = $isDropship ? $customerPaid : $orderPaid;

        // Current target price of the order
        $isCancelled = ((int) $order->order_status === 0);

        // Check if order was paid
        $hasPaymentRecords = $order->customer_payments()->exists();
        $isPaid = $isDropship
            ? ((int) $order->customer_payment_status === 1 || (int) $order->payment_status === 1 || $customerPaid > 0 || $orderPaid > 0 || $hasPaymentRecords)
            : ((int) $order->payment_status === 1 || $orderPaid > 0 || $hasPaymentRecords);

        // Check returns associated with order
        $order->loadMissing(['product_returns', 'customer']);
        $returns = $order->product_returns;
        $hasReturns = $returns->isNotEmpty();

        $totalReturnAmount = 0.0;
        $latestReturnId = null;
        if ($hasReturns) {
            $refundedReturnIds = CustomerRefund::where('order_id', $order->id)
                ->where('status', 1)
                ->whereNotNull('return_id')
                ->pluck('return_id')
                ->toArray();

            $unrefundedReturn = $returns->first(function ($ret) use ($refundedReturnIds) {
                return !in_array($ret->id, $refundedReturnIds);
            });
            $latestReturnId = $unrefundedReturn ? $unrefundedReturn->id : $returns->sortByDesc('id')->first()->id;

            if ($isDropship) {
                $totalReturnAmount = (float) $returns->sum(function ($ret) {
                    return (float) ($ret->customer_total_amount > 0 ? $ret->customer_total_amount : $ret->total_amount);
                });
            } else {
                $totalReturnAmount = (float) $returns->sum('total_amount');
            }
        }

        // Delivery charge calculation:
        // When an order has returns, the delivery charge must come strictly from the product_returns table.
        $deliveryCharge = 0.0;
        $returnWithShipping = false;
        if ($hasReturns) {
            $deliveryCharge = (float) $returns->max('delivery_charge_amount');
            $returnWithShipping = $returns->contains('is_with_delivery_charge', 1);
        } else {
            $orderShipping         = (float) ($order->shipping_charge ?? 0);
            $orderCustomerShipping = (float) ($order->customer_shipping_charge ?? 0);
            $orderRedxShipping     = (float) ($order->redx_delivery_charge ?? 0);

            if ($isDropship) {
                $deliveryCharge = $orderCustomerShipping > 0
                    ? $orderCustomerShipping
                    : ($orderShipping > 0 ? $orderShipping : $orderRedxShipping);
            } else {
                $deliveryCharge = $orderShipping > 0
                    ? $orderShipping
                    : ($orderCustomerShipping > 0 ? $orderCustomerShipping : $orderRedxShipping);
            }
        }

        $maxRefundableWithoutShipping = 0.0;
        $maxRefundableWithShipping    = 0.0;

        if ($hasReturns) {
            if ($isPaid) {
                $maxRefundableWithoutShipping = max(0.0, round($totalReturnAmount - $alreadyRefunded, 2));
                $maxRefundableWithShipping    = max(0.0, round(($totalReturnAmount + $deliveryCharge) - $alreadyRefunded, 2));
                $maxRefundable = $withDeliveryCharge ? $maxRefundableWithShipping : $maxRefundableWithoutShipping;
            } else {
                $maxRefundableWithoutShipping = 0.0;
                $maxRefundableWithShipping    = 0.0;
                $maxRefundable                = 0.0;
            }
            $targetPrice = $isDropship ? $customerTotalPrice : $grandTotal;
            $overpaid    = 0.0;
        } elseif ($isCancelled) {
            // If order was cancelled without return, entire collected cash is eligible for refund
            $targetPrice   = 0.0;
            $overpaid      = $totalCollected;
            $maxRefundable = max(0.0, round($totalCollected - $alreadyRefunded, 2));
            $maxRefundableWithoutShipping = $maxRefundable;
            $maxRefundableWithShipping    = $maxRefundable;
        } else {
            $targetPrice = $isDropship ? $customerTotalPrice : $grandTotal;
            $overpaid    = max(0.0, round($totalCollected - $targetPrice, 2));
            $maxRefundable = max(0.0, round(min($totalCollected, $totalCollected - $alreadyRefunded), 2));
            $maxRefundableWithoutShipping = $maxRefundable;
            $maxRefundableWithShipping    = $maxRefundable;
        }

        // Reseller profit calculation
        $resellerProfit = 0.0;
        if ($isDropship) {
            $resellerProfit = max(0.0, $customerTotalPrice - $grandTotal);
        }

        return [
            'order_id'                        => $order->id,
            'reference_no'                    => $order->reference_no,
            'is_dropship'                     => $isDropship,
            'delivery_method'                 => (int) $order->delivary_method,
            'is_cancelled'                    => $isCancelled,
            'is_paid'                         => $isPaid,
            'has_returns'                     => $hasReturns,
            'return_id'                       => $latestReturnId,
            'total_return_amount'             => round($totalReturnAmount, 2),
            'delivery_charge'                 => round($deliveryCharge, 2),
            'with_delivery_charge'            => (bool) $withDeliveryCharge,
            'is_with_delivery_charge'         => (bool) $returnWithShipping,
            'max_refundable_without_shipping' => round($maxRefundableWithoutShipping, 2),
            'max_refundable_with_shipping'    => round($maxRefundableWithShipping, 2),
            'order_status'                    => (int) $order->order_status,
            'grand_total'                     => round($grandTotal, 2),
            'order_paid'                      => round($orderPaid, 2),
            'order_due'                       => round($orderDue, 2),
            'customer_total_price'            => round($customerTotalPrice, 2),
            'customer_paid'                   => round($customerPaid, 2),
            'customer_due'                    => round($customerDue, 2),
            'total_collected'                 => round($totalCollected, 2),
            'already_refunded'                => round($alreadyRefunded, 2),
            'overpaid_amount'                 => round($overpaid, 2),
            'max_refundable'                  => round($maxRefundable, 2),
            'reseller_profit'                 => round($resellerProfit, 2),
            'reseller_id'                     => $order->reseller_id,
            'customer_id'                     => $order->customer_id,
            'customer_name'                   => $order->customer->name ?? 'N/A',
            'customer_phone'                  => $order->customer->phone ?? 'N/A',
        ];
    }

    /**
     * Atomically process customer refund with pessimistic locking and double-entry reconciliation.
     *
     * @param array $data
     * @param int|null $userId
     * @return CustomerRefund
     * @throws InvalidArgumentException
     */
    public function processRefund(array $data, ?int $userId = null): CustomerRefund
    {
        return DB::transaction(function () use ($data, $userId) {
            // Lock order row for concurrency protection
            $order = ProductOrder::lockForUpdate()->findOrFail($data['order_id']);

            $withDeliveryCharge = !empty($data['with_delivery_charge']);
            $breakdown = $this->getRefundableBreakdown($order, $withDeliveryCharge);

            $customerRefundAmount = round((float) $data['customer_refund_amount'], 2);

            if ($customerRefundAmount <= 0) {
                throw new InvalidArgumentException('Refund amount must be greater than zero.');
            }

            // Max allowable cash refund
            $maxAllowed = (float) $breakdown['max_refundable'];

            if ($customerRefundAmount > $maxAllowed) {
                throw new InvalidArgumentException(
                    "Refund amount (৳{$customerRefundAmount}) exceeds maximum allowable refund limit (৳{$maxAllowed})."
                );
            }

            $isDropship = $breakdown['is_dropship'];

            // Calculate wholesale refund reduction & reseller profit adjustment
            $refundAmount = 0.0;
            $resellerProfitAdjustment = 0.0;

            if ($isDropship) {
                // Wholesale ratio or full calculation
                $customerTotal = (float) $order->customer_total_price;
                $wholesaleRatio = ($customerTotal > 0) ? ((float) $order->grand_total / $customerTotal) : 1.0;
                $refundAmount = round($customerRefundAmount * $wholesaleRatio, 2);

                // Difference is retail profit reduction
                $resellerProfitAdjustment = max(0.0, round($customerRefundAmount - $refundAmount, 2));
            } else {
                $refundAmount = $customerRefundAmount;
                $resellerProfitAdjustment = 0.0;
            }

            // Generate unique invoice number via repository
            $refundInvoice = $this->refundRepository->generateNextInvoiceNo();

            $returnId = !empty($data['return_id'])
                ? (int) $data['return_id']
                : ($breakdown['return_id'] ?? null);

            if ($breakdown['has_returns']) {
                $refundedReturnIds = CustomerRefund::where('order_id', $order->id)
                    ->where('status', 1)
                    ->whereNotNull('return_id')
                    ->pluck('return_id')
                    ->toArray();

                // If returnId is not specified or was already refunded, prefer an unrefunded return
                if (!$returnId || in_array($returnId, $refundedReturnIds)) {
                    $unrefunded = $order->product_returns->first(function ($r) use ($refundedReturnIds) {
                        return !in_array($r->id, $refundedReturnIds);
                    });
                    if ($unrefunded) {
                        $returnId = $unrefunded->id;
                    }
                }
            }

            $fundType = $data['fund_type'] ?? 'refund';
            $isResellerDirect = (!empty($order->reseller_id) && (int) $order->delivary_method === 0);
            if (!$isResellerDirect) {
                $fundType = 'refund';
            }
            $isAdjustment = ($fundType === 'adjustment');

            // 1. Create CustomerRefund record via repository
            $refund = $this->refundRepository->create([
                'refund_invoice'             => $refundInvoice,
                'order_id'                   => $order->id,
                'return_id'                  => $returnId,
                'customer_id'                => $order->customer_id,
                'reseller_id'                => $order->reseller_id ?: null,
                'warehouse_id'               => $order->warehouse_id,
                'delivery_method'            => (int) $order->delivary_method,
                'refund_amount'              => $refundAmount,
                'customer_refund_amount'     => $customerRefundAmount,
                'reseller_profit_adjustment' => $resellerProfitAdjustment,
                'fund_type'                  => $fundType,
                'refund_type'                => $isAdjustment ? null : ($data['refund_type'] ?? ($breakdown['has_returns'] ? 'order_return' : 'cancellation')),
                'payment_method'             => $isAdjustment ? null : ($data['payment_method'] ?? 'cash'),
                'bank_name'                  => $isAdjustment ? null : ($data['bank_name'] ?? null),
                'account_number'             => $isAdjustment ? null : ($data['account_number'] ?? null),
                'transaction_reference'      => $isAdjustment ? null : ($data['transaction_reference'] ?? null),
                'date'                       => $data['date'] ?? date('Y-m-d'),
                'reason'                     => $isAdjustment ? null : ($data['reason'] ?? null),
                'status'                     => 1, // Disbursed
                'created_by'                 => $userId,
                'approved_by'                => $userId,
            ]);

            // 2. Adjust Order Balances
            if ($breakdown['has_returns']) {
                $return = $returnId ? ProductReturn::find($returnId) : $order->product_returns()->latest()->first();
                $isFullReturn = ((int) $order->total_qty <= 0);

                $deliveryChargeAmount = ($withDeliveryCharge && !empty($breakdown['delivery_charge']))
                    ? (float) $breakdown['delivery_charge']
                    : 0.0;

                if ($isDropship) {
                    $customerShippingReduction = $deliveryChargeAmount > 0 ? min((float) $order->customer_shipping_charge, $deliveryChargeAmount) : 0.0;
                    $customerGoodsRefund = max(0.0, $customerRefundAmount - $customerShippingReduction);

                    if ($isFullReturn && ($customerRefundAmount >= (float) $order->customer_total_price || $customerGoodsRefund >= (float) $order->customer_sub_total)) {
                        $customerSubTotalReduction         = (float) $order->customer_sub_total;
                        $customerTotalAmountReduction      = (float) $order->customer_total_amount;
                        $customerShippingReduction         = (float) $order->customer_shipping_charge;
                        $customerResellerDiscountReduction = (float) $order->reseller_discount;
                        $customerTotalPriceReduction       = (float) $order->customer_total_price;
                        $customerDueReduction              = (float) $order->customer_due;
                        $customerPaidReduction             = (float) $order->customer_paid;
                    } else {
                        $customerSubTotalReduction         = min((float) $order->customer_sub_total, $customerGoodsRefund);
                        $customerTotalAmountReduction      = min((float) $order->customer_total_amount, $customerGoodsRefund);
                        $customerResellerDiscountReduction = 0.0;
                        $customerTotalPriceReduction       = min((float) $order->customer_total_price, $customerSubTotalReduction + $customerShippingReduction);

                        if ($order->customer_due > 0) {
                            $customerDueReduction = min((float) $order->customer_due, (float) $customerTotalPriceReduction);
                            $customerRemaining = $customerTotalPriceReduction - $customerDueReduction;
                            $customerPaidReduction = ($customerRemaining > 0) ? $customerRemaining : 0.0;
                        } else {
                            $customerDueReduction = 0.0;
                            $customerPaidReduction = min((float) $order->customer_paid, (float) $customerTotalPriceReduction);
                        }
                    }

                    // Order totals (wholesale side) for dropship
                    $shippingReduction = $deliveryChargeAmount > 0 ? min((float) $order->shipping_charge, $deliveryChargeAmount) : 0.0;
                    $goodsRefund = max(0.0, $refundAmount - $shippingReduction);

                    if ($isFullReturn && ($refundAmount >= (float) $order->grand_total || $goodsRefund >= (float) $order->sub_total)) {
                        $subTotalReduction       = (float) $order->sub_total;
                        $orderDiscountReduction  = (float) $order->order_discount;
                        $couponDiscountReduction = (float) $order->coupon_discount;
                        $taxesReduction          = (float) $order->taxes_value;
                        $shippingReduction       = (float) $order->shipping_charge;
                        $grandTotalReduction     = (float) $order->grand_total;
                        $dueReduction            = (float) $order->due;
                        $paidReduction           = (float) $order->paid;
                    } else {
                        $subTotalReduction       = min((float) $order->sub_total, $goodsRefund);
                        $orderDiscountReduction  = 0.0;
                        $couponDiscountReduction = 0.0;
                        $taxesReduction          = 0.0;
                        $grandTotalReduction     = min((float) $order->grand_total, $subTotalReduction + $shippingReduction);

                        if ($order->due > 0) {
                            $dueReduction = min((float) $order->due, (float) $grandTotalReduction);
                            $remaining = $grandTotalReduction - $dueReduction;
                            $paidReduction = ($remaining > 0) ? $remaining : 0.0;
                        } else {
                            $dueReduction = 0.0;
                            $paidReduction = min((float) $order->paid, (float) $grandTotalReduction);
                        }
                    }

                    $newCustomerSubTotal       = max(0.0, round((float) $order->customer_sub_total - $customerSubTotalReduction, 2));
                    $newCustomerTotalAmount    = max(0.0, round((float) $order->customer_total_amount - $customerTotalAmountReduction, 2));
                    $newCustomerShippingCharge = max(0.0, round((float) $order->customer_shipping_charge - $customerShippingReduction, 2));
                    $newResellerDiscount       = max(0.0, round((float) $order->reseller_discount - $customerResellerDiscountReduction, 2));
                    $newCustomerTotalPrice     = max(0.0, round((float) $order->customer_total_price - $customerTotalPriceReduction, 2));
                    $newCustomerDue            = max(0.0, round((float) $order->customer_due - $customerDueReduction, 2));
                    $newCustomerPaid           = max(0.0, round((float) $order->customer_paid - $customerPaidReduction, 2));

                    $newSubTotal       = max(0.0, round((float) $order->sub_total - $subTotalReduction, 2));
                    $newTotalAmount    = max(0.0, round((float) $order->total_amount - $subTotalReduction, 2));
                    $newOrderDiscount  = max(0.0, round((float) $order->order_discount - $orderDiscountReduction, 2));
                    $newCouponDiscount = max(0.0, round((float) $order->coupon_discount - $couponDiscountReduction, 2));
                    $newTaxesValue     = max(0.0, round((float) $order->taxes_value - $taxesReduction, 2));
                    $newShippingCharge = max(0.0, round((float) $order->shipping_charge - $shippingReduction, 2));
                    $newGrandTotal     = max(0.0, round((float) $order->grand_total - $grandTotalReduction, 2));
                    $newDue            = max(0.0, round((float) $order->due - $dueReduction, 2));
                    $newPaid           = max(0.0, round((float) $order->paid - $paidReduction, 2));

                    $order->update([
                        'customer_sub_total'       => $newCustomerSubTotal,
                        'customer_total_amount'    => $newCustomerTotalAmount,
                        'customer_shipping_charge' => $newCustomerShippingCharge,
                        'reseller_discount'        => $newResellerDiscount,
                        'customer_total_price'     => $newCustomerTotalPrice,
                        'customer_paid'            => $newCustomerPaid,
                        'customer_due'             => $newCustomerDue,
                        'sub_total'                => $newSubTotal,
                        'total_amount'             => $newTotalAmount,
                        'order_discount'           => $newOrderDiscount,
                        'coupon_discount'          => $newCouponDiscount,
                        'taxes_value'              => $newTaxesValue,
                        'shipping_charge'          => $newShippingCharge,
                        'grand_total'              => $newGrandTotal,
                        'paid'                     => $newPaid,
                        'due'                      => $newDue,
                    ]);
                } else {
                    $shippingReduction = $deliveryChargeAmount > 0 ? min((float) $order->shipping_charge, $deliveryChargeAmount) : 0.0;
                    $goodsRefund = max(0.0, $refundAmount - $shippingReduction);

                    if ($isFullReturn && ($refundAmount >= (float) $order->grand_total || $goodsRefund >= (float) $order->sub_total)) {
                        $subTotalReduction       = (float) $order->sub_total;
                        $orderDiscountReduction  = (float) $order->order_discount;
                        $couponDiscountReduction = (float) $order->coupon_discount;
                        $taxesReduction          = (float) $order->taxes_value;
                        $shippingReduction       = (float) $order->shipping_charge;
                        $grandTotalReduction     = (float) $order->grand_total;
                        $dueReduction            = (float) $order->due;
                        $paidReduction           = (float) $order->paid;
                    } else {
                        $subTotalReduction       = min((float) $order->sub_total, $goodsRefund);
                        $orderDiscountReduction  = 0.0;
                        $couponDiscountReduction = 0.0;
                        $taxesReduction          = 0.0;
                        $grandTotalReduction     = min((float) $order->grand_total, $subTotalReduction + $shippingReduction);

                        if ($order->due > 0) {
                            $dueReduction = min((float) $order->due, (float) $grandTotalReduction);
                            $remaining = $grandTotalReduction - $dueReduction;
                            $paidReduction = ($remaining > 0) ? $remaining : 0.0;
                        } else {
                            $dueReduction = 0.0;
                            $paidReduction = min((float) $order->paid, (float) $grandTotalReduction);
                        }
                    }

                    $newSubTotal       = max(0.0, round((float) $order->sub_total - $subTotalReduction, 2));
                    $newTotalAmount    = max(0.0, round((float) $order->total_amount - $subTotalReduction, 2));
                    $newOrderDiscount  = max(0.0, round((float) $order->order_discount - $orderDiscountReduction, 2));
                    $newCouponDiscount = max(0.0, round((float) $order->coupon_discount - $couponDiscountReduction, 2));
                    $newTaxesValue     = max(0.0, round((float) $order->taxes_value - $taxesReduction, 2));
                    $newShippingCharge = max(0.0, round((float) $order->shipping_charge - $shippingReduction, 2));
                    $newGrandTotal     = max(0.0, round((float) $order->grand_total - $grandTotalReduction, 2));
                    $newDue            = max(0.0, round((float) $order->due - $dueReduction, 2));
                    $newPaid           = max(0.0, round((float) $order->paid - $paidReduction, 2));

                    $order->update([
                        'sub_total'       => $newSubTotal,
                        'total_amount'    => $newTotalAmount,
                        'order_discount'  => $newOrderDiscount,
                        'coupon_discount' => $newCouponDiscount,
                        'taxes_value'     => $newTaxesValue,
                        'shipping_charge' => $newShippingCharge,
                        'grand_total'     => $newGrandTotal,
                        'paid'            => $newPaid,
                        'due'             => $newDue,
                    ]);
                }

                // 3. Adjust Customer Payment ledger via LIFO reduction
                if ($fundType === 'refund') {
                    $this->adjustCustomerPayments($order, $customerRefundAmount, $refundInvoice);
                }
            } else {
                // Non-return refunds (cancellation, excess payment, adjustment):
                if ($isDropship) {
                    $newCustomerPaid = max(0.0, round((float) $order->customer_paid - $customerRefundAmount, 2));
                    $newCustomerDue  = max(0.0, round((float) $order->customer_total_price - $newCustomerPaid, 2));

                    $newPaid = max(0.0, round((float) $order->paid - $refundAmount, 2));
                    $newDue  = max(0.0, round((float) $order->grand_total - $newPaid, 2));

                    $order->update([
                        'customer_paid' => $newCustomerPaid,
                        'customer_due'  => $newCustomerDue,
                        'paid'          => $newPaid,
                        'due'           => $newDue,
                    ]);
                } else {
                    $newPaid = max(0.0, round((float) $order->paid - $customerRefundAmount, 2));
                    $newDue  = max(0.0, round((float) $order->grand_total - $newPaid, 2));

                    $order->update([
                        'paid' => $newPaid,
                        'due'  => $newDue,
                    ]);
                }

                // 3. Adjust Customer Payment ledger via LIFO reduction to maintain audit consistency
                if ($fundType === 'refund') {
                    $this->adjustCustomerPayments($order, $customerRefundAmount, $refundInvoice);
                }
            }

            // 4. Record Reseller Profit Clawback in reseller_payments if dropship
            if ($isDropship && $resellerProfitAdjustment > 0 && $order->reseller_id) {
                ResellerPayment::create([
                    'reseller_id'       => $order->reseller_id,
                    'reseller_store_id' => $order->reseller_store_id,
                    'sales_id'          => $order->id,
                    'amount'            => 0,
                    'profit_amount'     => -abs($resellerProfitAdjustment),
                    'adjustment_amount' => -abs($resellerProfitAdjustment),
                    'row_type'          => 'adjustment',
                    'reference_no'      => $refundInvoice,
                    'date'              => $data['date'] ?? date('Y-m-d'),
                    'paid_by'           => $isAdjustment ? 'adjustment' : ($data['payment_method'] ?? 'cash'),
                    'note'              => "Reseller profit clawback for " . ($isAdjustment ? 'Adjustment' : 'Refund') . " #{$refundInvoice}",
                    'status'            => 1,
                ]);
            }

            return $refund;
        });
    }

    /**
     * Adjust customer payment records using LIFO reduction to ensure payment ledger matches order paid balance.
     */
    private function adjustCustomerPayments(ProductOrder $order, float $paidReduction, string $refundInvoice): void
    {
        if ($paidReduction <= 0) {
            return;
        }

        $payments = $order->customer_payments()
            ->orderBy('id', 'desc')
            ->get();

        $remainingToReduce = $paidReduction;

        foreach ($payments as $payment) {
            if ($remainingToReduce <= 0) {
                break;
            }

            $currentPaymentAmount = (float) $payment->amount;
            if ($currentPaymentAmount <= 0) {
                continue;
            }

            $reduction = min($currentPaymentAmount, $remainingToReduce);

            $payment->update([
                'amount' => round($currentPaymentAmount - $reduction, 2),
                'note'   => ($payment->note ? $payment->note . ' | ' : '') . "Refunded: {$refundInvoice}",
            ]);

            $remainingToReduce -= $reduction;
        }
    }
}

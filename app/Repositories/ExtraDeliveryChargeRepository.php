<?php

namespace App\Repositories;

use App\Models\ExtraDeliveryCharge;
use App\Models\ProductOrder;
use App\Repositories\Contracts\ExtraDeliveryChargeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ExtraDeliveryChargeRepository implements ExtraDeliveryChargeRepositoryInterface
{
    public function __construct(
        protected ExtraDeliveryCharge $model,
        protected ProductOrder $orderModel
    ) {}

    /**
     * Find an order by ID with related customer, reseller, reseller store, and existing extra charges.
     */
    public function findOrderWithDetails(int $orderId): ProductOrder
    {
        return $this->orderModel
            ->with([
                'customer',
                'reseller',
                'resellerStore',
                'extra_delivery_charges' => function ($query) {
                    $query->with('creator')->latest('id');
                },
            ])
            ->findOrFail($orderId);
    }

    /**
     * Get all extra delivery charges for a given order ID.
     */
    public function findByOrderId(int $orderId): Collection
    {
        return $this->model
            ->where('order_id', $orderId)
            ->with(['creator', 'reseller', 'resellerStore'])
            ->latest('id')
            ->get();
    }

    /**
     * Get the latest extra delivery charge record for a given order ID.
     */
    public function getLatestByOrderId(int $orderId): ?ExtraDeliveryCharge
    {
        return $this->model
            ->where('order_id', $orderId)
            ->latest('id')
            ->first();
    }

    /**
     * Get the current previous/effective shipping charge for an order.
     */
    public function getPreviousShippingCharge(ProductOrder $order): float
    {
        $latestExtra = $this->getLatestByOrderId($order->id);
        if ($latestExtra) {
            return (float) $latestExtra->total_shipping_charge;
        }

        return (float) ($order->shipping_charge ?? 0);
    }

    /**
     * Create a new extra delivery charge record.
     */
    public function create(array $data): ExtraDeliveryCharge
    {
        return $this->model->create($data);
    }

    /**
     * Create a new extra delivery charge record and update order financial fields (shipping_charge, grand_total, due).
     */
    public function createAndUpdateOrder(ProductOrder $order, array $data): ExtraDeliveryCharge
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($order, $data) {
            $extraCharge = (float) $data['extra_shipping_charge'];
            $totalShippingCharge = (float) $data['total_shipping_charge'];

            // 1. Create ExtraDeliveryCharge record
            $charge = $this->model->create($data);

            // 2. Update ProductOrder: shipping_charge, grand_total, due
            $order->shipping_charge = $totalShippingCharge;
            $order->grand_total = round((float) ($order->grand_total ?? 0) + $extraCharge, 2);
            $order->due = round((float) ($order->due ?? 0) + $extraCharge, 2);

            if ((float) $order->due <= 0) {
                $order->payment_status = 1;
            } elseif ((float) ($order->paid ?? 0) > 0 && (float) $order->due > 0) {
                $order->payment_status = 2;
            } else {
                $order->payment_status = 0;
            }

            $order->save();

            return $charge;
        });
    }

    /**
     * Update an existing extra delivery charge and recalculate order financial fields (shipping_charge, grand_total, due).
     */
    public function updateAndUpdateOrder(ExtraDeliveryCharge $charge, array $data): ExtraDeliveryCharge
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($charge, $data) {
            /** @var ProductOrder $order */
            $order = $this->orderModel->lockForUpdate()->findOrFail($charge->order_id);

            // The original base shipping charge is the first extra delivery charge's old_shipping_charge
            $firstCharge = $this->model->where('order_id', $order->id)->orderBy('id', 'asc')->first();
            $baseShippingCharge = $firstCharge ? (float) $firstCharge->old_shipping_charge : (float) ($order->shipping_charge ?? 0);
            $oldOrderShippingCharge = (float) ($order->shipping_charge ?? 0);

            // Update this charge record
            $charge->update([
                'extra_shipping_charge' => round((float) $data['extra_shipping_charge'], 2),
                'reason'                => $data['reason'] ?? null,
            ]);

            // Re-sequence and recalculate the chain of all active charges for this order
            $allCharges = $this->model->where('order_id', $order->id)->orderBy('id', 'asc')->get();
            $currentRunningCharge = $baseShippingCharge;

            foreach ($allCharges as $item) {
                $item->old_shipping_charge = $currentRunningCharge;
                $item->total_shipping_charge = round($currentRunningCharge + (float) $item->extra_shipping_charge, 2);
                $item->save();
                $currentRunningCharge = (float) $item->total_shipping_charge;
            }

            $newOrderShippingCharge = $currentRunningCharge;
            $diff = round($newOrderShippingCharge - $oldOrderShippingCharge, 2);

            // Update ProductOrder: shipping_charge, grand_total, due
            $order->shipping_charge = $newOrderShippingCharge;
            $order->grand_total = round((float) ($order->grand_total ?? 0) + $diff, 2);
            $order->due = round((float) ($order->due ?? 0) + $diff, 2);

            if ((float) $order->due <= 0) {
                $order->payment_status = 1;
            } elseif ((float) ($order->paid ?? 0) > 0 && (float) $order->due > 0) {
                $order->payment_status = 2;
            } else {
                $order->payment_status = 0;
            }

            $order->save();

            return $charge->fresh();
        });
    }

    /**
     * Delete an extra delivery charge and recalculate order financial fields (shipping_charge, grand_total, due).
     */
    public function deleteAndUpdateOrder(ExtraDeliveryCharge $charge): ProductOrder
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($charge) {
            /** @var ProductOrder $order */
            $order = $this->orderModel->lockForUpdate()->findOrFail($charge->order_id);

            // The original base shipping charge is the first extra delivery charge's old_shipping_charge
            $firstCharge = $this->model->where('order_id', $order->id)->orderBy('id', 'asc')->first();
            $baseShippingCharge = $firstCharge ? (float) $firstCharge->old_shipping_charge : (float) ($order->shipping_charge ?? 0);
            $oldOrderShippingCharge = (float) ($order->shipping_charge ?? 0);

            // Soft-delete this charge
            $charge->delete();

            // Re-sequence and recalculate remaining active charges
            $remainingCharges = $this->model->where('order_id', $order->id)->orderBy('id', 'asc')->get();
            $currentRunningCharge = $baseShippingCharge;

            foreach ($remainingCharges as $item) {
                $item->old_shipping_charge = $currentRunningCharge;
                $item->total_shipping_charge = round($currentRunningCharge + (float) $item->extra_shipping_charge, 2);
                $item->save();
                $currentRunningCharge = (float) $item->total_shipping_charge;
            }

            $newOrderShippingCharge = $currentRunningCharge;
            $diff = round($newOrderShippingCharge - $oldOrderShippingCharge, 2);

            // Update ProductOrder: shipping_charge, grand_total, due
            $order->shipping_charge = $newOrderShippingCharge;
            $order->grand_total = round((float) ($order->grand_total ?? 0) + $diff, 2);
            $order->due = round((float) ($order->due ?? 0) + $diff, 2);

            if ((float) $order->due <= 0) {
                $order->payment_status = 1;
            } elseif ((float) ($order->paid ?? 0) > 0 && (float) $order->due > 0) {
                $order->payment_status = 2;
            } else {
                $order->payment_status = 0;
            }

            $order->save();

            return $order->fresh();
        });
    }

    /**
     * Find an extra delivery charge by ID.
     */
    public function findOrFail(int $id): ExtraDeliveryCharge
    {
        return $this->model->findOrFail($id);
    }
}


<?php

namespace App\Repositories\Contracts;

use App\Models\ExtraDeliveryCharge;
use App\Models\ProductOrder;
use Illuminate\Database\Eloquent\Collection;

interface ExtraDeliveryChargeRepositoryInterface
{
    /**
     * Find an order by ID with related customer, reseller, reseller store, and existing extra charges.
     */
    public function findOrderWithDetails(int $orderId): ProductOrder;

    /**
     * Get all extra delivery charges for a given order ID.
     */
    public function findByOrderId(int $orderId): Collection;

    /**
     * Get the latest extra delivery charge record for a given order ID.
     */
    public function getLatestByOrderId(int $orderId): ?ExtraDeliveryCharge;

    /**
     * Get the current previous/effective shipping charge for an order.
     */
    public function getPreviousShippingCharge(ProductOrder $order): float;

    /**
     * Create a new extra delivery charge record.
     */
    public function create(array $data): ExtraDeliveryCharge;

    /**
     * Create a new extra delivery charge record and update order financial fields (shipping_charge, grand_total, due).
     */
    public function createAndUpdateOrder(ProductOrder $order, array $data): ExtraDeliveryCharge;

    /**
     * Update an existing extra delivery charge and recalculate order financial fields (shipping_charge, grand_total, due).
     */
    public function updateAndUpdateOrder(ExtraDeliveryCharge $charge, array $data): ExtraDeliveryCharge;

    /**
     * Delete an extra delivery charge and recalculate order financial fields (shipping_charge, grand_total, due).
     */
    public function deleteAndUpdateOrder(ExtraDeliveryCharge $charge): ProductOrder;

    /**
     * Find an extra delivery charge by ID.
     */
    public function findOrFail(int $id): ExtraDeliveryCharge;
}


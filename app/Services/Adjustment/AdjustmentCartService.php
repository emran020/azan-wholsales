<?php

namespace App\Services\Adjustment;

use Illuminate\Support\Facades\Redis;

class AdjustmentCartService
{
    public function cartKey(): string
    {
        return 'adjustment:' . auth()->id() . '_cart';
    }

    public function warehouseKey(): string
    {
        return 'adjustment:' . auth()->id() . '_warehouse';
    }

    public function setWarehouse(int $warehouseId): void
    {
        $key = $this->warehouseKey();
        Redis::hset($key, 'warehouse_id', $warehouseId);
        Redis::expire($key, 3600);
    }

    public function getWarehouse(): ?int
    {
        $key = $this->warehouseKey();
        $id = Redis::hget($key, 'warehouse_id');
        return $id ? (int) $id : null;
    }

    public function addToCart(array $product, int $warehouseId, string $actionType = 'addition', int $changbleQuantity = 1): array
    {
        $key = $this->cartKey();
        $length = count(Redis::hgetall($key));

        $item = [
            'product_id'        => $product['product_id'],
            'sku'               => $product['sku'],
            'name'              => $product['name'],
            'warehouse_id'      => $warehouseId,
            'quantity'          => $product['quantity'],
            'action_type'       => $actionType,
            'changble_quantity' => $changbleQuantity,
            'order_key'         => $length + 1,
        ];

        Redis::multi();
        Redis::hset($key, $product['product_id'], json_encode($item));
        Redis::expire($key, 3600);
        Redis::exec();

        $this->setWarehouse($warehouseId);

        return $item;
    }

    public function updateCartItem(int $productId, string $actionType, int $changbleQuantity): ?array
    {
        $key = $this->cartKey();
        $raw = Redis::hget($key, $productId);

        if (!$raw) {
            return null;
        }

        $item = json_decode($raw, true);
        $item['action_type'] = $actionType;
        $item['changble_quantity'] = $changbleQuantity;

        Redis::hset($key, $productId, json_encode($item));

        return $item;
    }

    public function removeFromCart(int $productId): array
    {
        $key = $this->cartKey();
        Redis::hdel($key, $productId);
        return $this->getCartItems();
    }

    public function getCartItems(): array
    {
        $key = $this->cartKey();
        $items = Redis::hgetall($key);

        $decoded = array_map(function ($item) {
            return json_decode($item, true);
        }, $items);

        return $this->ascendingOrder(array_values($decoded));
    }

    public function cartIsEmpty(): bool
    {
        return count(Redis::hgetall($this->cartKey())) === 0;
    }

    public function clearCart(): void
    {
        Redis::expire($this->cartKey(), 0);
        Redis::expire($this->warehouseKey(), 0);
    }

    protected function ascendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return ($a['order_key'] ?? 0) <=> ($b['order_key'] ?? 0);
        });
        return $items;
    }
}

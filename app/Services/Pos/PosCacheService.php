<?php

namespace App\Services\Pos;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class PosCacheService
{
    const TTL = 3600;

    public function getUserId(): int
    {
        return Auth::id() ?? auth()->id() ?? 1;
    }

    public function cartKey(): string
    {
        return 'pos:' . $this->getUserId() . ':cart';
    }

    public function headerKey(): string
    {
        return 'pos:' . $this->getUserId() . ':header';
    }

    /**
     * Get all cart items from Redis as an associative array [$itemKey => $itemArray]
     */
    public function getCartProducts(): array
    {
        $key = $this->cartKey();
        $raw = Redis::hgetall($key);

        if (!empty($raw)) {
            $list = [];
            foreach ($raw as $k => $v) {
                $decoded = json_decode($v, true);
                if ($decoded) {
                    $list[$k] = $decoded;
                }
            }
            return $list;
        }

        // Migration fallback: if session still has items, migrate to Redis once
        if (session()->has('pos_product_list')) {
            $sessionList = session()->get('pos_product_list', []);
            if (!empty($sessionList)) {
                $this->setCartProducts($sessionList);
                session()->forget('pos_product_list');
                return $sessionList;
            }
        }

        return [];
    }

    /**
     * Replace/set all cart items in Redis
     */
    public function setCartProducts(array $items): void
    {
        $key = $this->cartKey();
        Redis::del($key);

        if (!empty($items)) {
            $payload = [];
            foreach ($items as $k => $item) {
                $payload[$k] = json_encode($item);
            }
            Redis::hmset($key, $payload);
            Redis::expire($key, self::TTL);
        }
    }

    /**
     * Put or update a single item in the cart
     */
    public function putCartItem(string $itemKey, array $item): void
    {
        $key = $this->cartKey();
        Redis::hset($key, $itemKey, json_encode($item));
        Redis::expire($key, self::TTL);
    }

    /**
     * Remove a single item from the cart
     */
    public function removeCartItem(string $itemKey): void
    {
        $key = $this->cartKey();
        Redis::hdel($key, $itemKey);
    }

    /**
     * Clear all items in the cart
     */
    public function clearCart(): void
    {
        Redis::del($this->cartKey());
        session()->forget('pos_product_list');
    }

    /**
     * Get the warehouse and customer data
     */
    public function getWarehouseCustomer(): array
    {
        $key = $this->headerKey();
        $raw = Redis::get($key);

        if ($raw) {
            return json_decode($raw, true) ?: [];
        }

        if (session()->has('pos_warehouse_customer')) {
            $sessionData = session()->get('pos_warehouse_customer', []);
            if (!empty($sessionData)) {
                $this->setWarehouseCustomer($sessionData);
                session()->forget('pos_warehouse_customer');
                return $sessionData;
            }
        }

        return [];
    }

    /**
     * Set the warehouse and customer data (merges with existing)
     */
    public function setWarehouseCustomer(array $data): void
    {
        $current = $this->getWarehouseCustomer();
        $merged = array_merge($current, $data);
        $key = $this->headerKey();
        Redis::setex($key, self::TTL, json_encode($merged));
    }

    /**
     * Replace warehouse and customer data completely
     */
    public function replaceWarehouseCustomer(array $data): void
    {
        $key = $this->headerKey();
        Redis::setex($key, self::TTL, json_encode($data));
    }

    /**
     * Clear warehouse and customer data
     */
    public function removeWarehouseCustomer(): void
    {
        Redis::del($this->headerKey());
        session()->forget('pos_warehouse_customer');
    }

    /**
     * Clear all POS Redis cache
     */
    public function clearAll(): void
    {
        $this->clearCart();
        $this->removeWarehouseCustomer();
    }
}

<?php

namespace App\Services\Purchase;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class PurchaseCartService
{
    public function purchaseHeaderKey(): string
    {
        return 'purchase:' . auth()->id() . '_header';
    }

    public function newPurchaseKey($supplierId): string
    {
        return 'purchase:' . auth()->id() . '_' . $supplierId . '_SAVERS';
    }

    public function editPurchaseKey($purchaseId): string
    {
        return 'purchase:' . auth()->id() . ':' . $purchaseId;
    }

    public function editPurchaseOrderKey($purchaseId): string
    {
        return $this->editPurchaseKey($purchaseId) . ':order';
    }

    public function saveHeader(array $headerInfo): void
    {
        $key = $this->purchaseHeaderKey();
        Redis::hset($key, 'info', json_encode($headerInfo));
        Redis::expire($key, 3600);
    }

    public function getHeader(): ?array
    {
        $key = $this->purchaseHeaderKey();
        $data = Redis::hget($key, 'info');
        return $data ? json_decode($data, true) : null;
    }

    public function removeHeader(): void
    {
        Redis::del($this->purchaseHeaderKey());
    }

    public function addToCart($supplierId, $product, $purchasePrice, $quantity): array
    {
        $key = $this->newPurchaseKey($supplierId);
        $length = count(Redis::hgetall($key));

        $item = $this->buildItem($product, $purchasePrice, $quantity, $length + 1);

        Redis::multi();
        Redis::hset($key, $product['id'], json_encode($item));
        Redis::expire($key, 3600);
        Redis::exec();

        $items = Redis::hgetall($key);
        return [
            'product' => $item,
            'invoice_amount' => $this->sumInvoiceItems($items),
        ];
    }

    public function updateCart($supplierId, $productId, $purchasePrice, $quantity, $batchNo = null, $expDate = null): array
    {
        $key = $this->newPurchaseKey($supplierId);
        $items = Redis::hgetall($key);

        if (!isset($items[$productId])) {
            throw new \RuntimeException('Product not found in cart');
        }

        $item = json_decode($items[$productId], true);
        $item['price'] = $purchasePrice;
        $item['quantity'] = $quantity;
        $item['batch_no'] = $batchNo;
        $item['exp_date'] = $expDate;
        $item['sub_total'] = (float) $purchasePrice * (float) $quantity;

        Redis::hset($key, $productId, json_encode($item));
        $items = Redis::hgetall($key);

        return $this->sumInvoiceItems($items);
    }

    public function removeFromCart($supplierId, $productId): array
    {
        $key = $this->newPurchaseKey($supplierId);
        Redis::hdel($key, $productId);
        $items = Redis::hgetall($key);
        return $this->sumInvoiceItems($items);
    }

    public function getCartItems($supplierId): array
    {
        $key = $this->newPurchaseKey($supplierId);
        $items = Redis::hgetall($key);
        $items = array_map(function ($item) {
            return json_decode($item, true);
        }, $items);
        return $this->ascendingOrder(array_values($items));
    }

    public function ascendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return ($a['order_key'] ?? 0) <=> ($b['order_key'] ?? 0);
        });
        return $items;
    }

    public function clearCart($supplierId): void
    {
        $key = $this->newPurchaseKey($supplierId);
        Redis::expire($key, 0);
        $this->removeHeader();
    }

    public function sumInvoiceItems(array $items): array
    {
        $totalQty = 0;
        $totalAmount = 0;

        foreach ($items as $item) {
            if (is_string($item)) {
                $item = json_decode($item, true);
            }
            if (!$item) continue;
            $totalQty += (int)($item['quantity'] ?? 0);
            $totalAmount += (int)($item['sub_total'] ?? ($item['price'] * $item['quantity']));
        }

        return [
            'total_quantity' => $totalQty,
            'total_amount' => $totalAmount,
        ];
    }

    // ---- Edit operations ----

    public function loadOrBuildEditItems(Purchase $purchase): array
    {
        $hashKey = $this->editPurchaseKey($purchase->id);
        $orderKey = $this->editPurchaseOrderKey($purchase->id);

        if (Redis::exists($hashKey) && Redis::exists($orderKey)) {
            Redis::expire($hashKey, 3600);
            Redis::expire($orderKey, 3600);
            return $this->loadEditItemsFromRedis($hashKey, $orderKey);
        }

        $this->storePurchaseItemsInRedis($purchase, $hashKey, $orderKey);
        return $this->loadEditItemsFromRedis($hashKey, $orderKey);
    }

    protected function loadEditItemsFromRedis(string $hashKey, string $orderKey): array
    {
        $productIds = Redis::lrange($orderKey, 0, -1);
        $items = [];

        foreach ($productIds as $key => $productId) {
            $item = Redis::hget($hashKey, $productId);
            if ($item) {
                $decoded = json_decode($item, true);
                $decoded['order_key'] = $key + 1;
                $items[] = $decoded;
            }
        }

        return $items;
    }

    protected function storePurchaseItemsInRedis(Purchase $purchase, string $hashKey, string $orderKey): void
    {
        $purchase->load('purchase_items.product');

        foreach ($purchase->purchase_items as $key => $item) {
            $data = [
                'purchase_item_id' => $item->id,
                'product_id' => $item->product_id,
                'brand_id' => $item->product->brand_id ?? null,
                'sku' => $item->product->sku,
                'product_type' => $item->product->product_type,
                'product_size_id' => $item->product->product_size_id,
                'product_color_id' => $item->product->product_color_id,
                'name' => $item->product->name,
                'product_exp_date' => $item->product->product_exp_date,
                'batch_no' => $item->batch_no,
                'exp_date' => $item->expire_date ?? $item->exp_date,
                'ave_cost_price' => $item->previous_average_cost,
                'price' => $item->purchase_cost,
                'quantity' => $item->quantity,
                'sub_total' => $item->purchase_cost * $item->quantity,
                'order_key' => $key + 1,
            ];

            Redis::hset($hashKey, $item->product_id, json_encode($data));
            Redis::rpush($orderKey, $item->product_id);
        }

        Redis::expire($hashKey, 3600);
        Redis::expire($orderKey, 3600);
    }

    public function addToEditCart($purchaseId, $product, $purchasePrice, $quantity): array
    {
        $hashKey = $this->editPurchaseKey($purchaseId);
        $orderKey = $this->editPurchaseOrderKey($purchaseId);
        $length = count(Redis::hgetall($hashKey));

        $item = $this->buildItem($product, $purchasePrice, $quantity, $length + 1);

        Redis::multi();
        Redis::hset($hashKey, $product['id'], json_encode($item));
        Redis::rpush($orderKey, $product['id']);
        Redis::expire($hashKey, 3600);
        Redis::expire($orderKey, 3600);
        Redis::exec();

        $items = $this->loadEditItemsFromRedis($hashKey, $orderKey);
        return [
            'product' => $item,
            'invoice_amount' => $this->sumEditInvoiceItems($items),
        ];
    }

    public function updateEditCart($purchaseId, $productId, $purchasePrice, $quantity, $batchNo = null, $expDate = null): array
    {
        $hashKey = $this->editPurchaseKey($purchaseId);
        $items = Redis::hgetall($hashKey);

        if (!isset($items[$productId])) {
            throw new \RuntimeException('Product not found in edit cart');
        }

        $item = json_decode($items[$productId], true);
        $item['price'] = $purchasePrice;
        $item['quantity'] = $quantity;
        $item['batch_no'] = $batchNo;
        $item['exp_date'] = $expDate;
        $item['sub_total'] = (float) $purchasePrice * (float) $quantity;

        Redis::hset($hashKey, $productId, json_encode($item));
        $items = Redis::hgetall($hashKey);

        $decoded = array_map(function ($i) { return json_decode($i, true); }, $items);
        return $this->sumEditInvoiceItems($decoded);
    }

    public function removeFromEditCart($purchaseId, $productId): array
    {
        $hashKey = $this->editPurchaseKey($purchaseId);
        $orderKey = $this->editPurchaseOrderKey($purchaseId);

        Redis::hdel($hashKey, $productId);
        Redis::lrem($orderKey, 0, $productId);

        $items = Redis::hgetall($hashKey);
        $decoded = array_map(function ($i) { return json_decode($i, true); }, $items);
        return $this->sumEditInvoiceItems($decoded);
    }

    public function sumEditInvoiceItems(array $items): array
    {
        $totalQty = 0;
        $totalAmount = 0;

        foreach ($items as $item) {
            $totalQty += (int)($item['quantity'] ?? 0);
            $totalAmount += (int)($item['sub_total'] ?? ($item['price'] * $item['quantity']));
        }

        return [
            'total_quantity' => $totalQty,
            'total_amount' => $totalAmount,
        ];
    }

    public function getEditCartItems($purchaseId): array
    {
        $hashKey = $this->editPurchaseKey($purchaseId);
        $orderKey = $this->editPurchaseOrderKey($purchaseId);
        return $this->loadEditItemsFromRedis($hashKey, $orderKey);
    }

    public function clearEditCart($purchaseId): void
    {
        $hashKey = $this->editPurchaseKey($purchaseId);
        $orderKey = $this->editPurchaseOrderKey($purchaseId);
        Redis::expire($hashKey, 0);
        Redis::expire($orderKey, 0);
    }

    protected function buildItem($product, $purchasePrice, $quantity, $orderKey): array
    {
        return [
            'product_id' => $product['id'],
            'brand_id' => $product['brand_id'] ?? null,
            'sku' => $product['sku'],
            'product_type' => $product['product_type'],
            'product_size_id' => $product['product_size_id'],
            'product_color_id' => $product['product_color_id'],
            'name' => $product['name'],
            'product_exp_date' => $product['product_exp_date'],
            'batch_no' => $product['batch_no'] ?? null,
            'exp_date' => $product['exp_date'] ?? null,
            'ave_cost_price' => $product['cost_price'],
            'price' => $purchasePrice,
            'quantity' => $quantity,
            'sub_total' => $purchasePrice * $quantity,
            'order_key' => $orderKey,
        ];
    }
}

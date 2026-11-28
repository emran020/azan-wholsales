<?php

namespace App\Services\Transfer;

use App\Models\Product;
use App\Models\Transfer;
use App\Models\ProductPrice;
use App\Models\TransferItem;
use App\Services\StockHistoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

class TransferService
{
    public function createTransfer($request)
    {
        return DB::transaction(function () use ($request) {

            $data = $this->prepareProducts();

            abort_if(
                empty($data['products']) || !is_array($data['products']),
                400,
                'Invalid product list in session'
            );

            $transferItems = $this->prepareTransferItems($data['products']);
            $transferData = $this->prepareTransferData($request, $data['totalQuantity']);
            $transfer = Transfer::create($transferData);

            if ($request->transfer_status == 'complete') {
                $this->processCompletedTransfer($transfer, $transferItems);
            }
            $transfer->transfer_items()->createMany($transferItems);

            return $transfer;
        });
    }

    /**
     * @throws \Exception
     */
    public function updateTransfer($id, $request)
    {
        $transfer = Transfer::with('transfer_items')->findOrFail($id);

        $transferItems = $this->buildTransferItems($transfer);

        // Handle transfer state logi
        if ($request->transfer_status == '2') {
            $this->processCompletedTransfer($transfer, $transferItems);
        } elseif ($request->transfer_status == '1') {
            $this->validatePendingTransfer($transferItems, $transfer);
        }

        // Update transfer and items
        $this->updateTransferRecord($transfer, $request, $transferItems);

        // Clear session data
        $this->clearTransferSession();
    }

    public function completeTransfer($id)
    {
        return DB::transaction(function () use ($id) {
            $transfer = Transfer::with('transfer_items')->findOrFail($id);
            $this->processCompletedTransfer($transfer, $transfer->transfer_items);

            return $transfer;
        });
    }

    public function pendingTransfer($id)
    {
        return DB::transaction(function () use ($id) {
            $transfer = Transfer::with('transfer_items')->findOrFail($id);
            $this->processPendingTransfer($transfer, $transfer->transfer_items);

            return $transfer;
        });
    }

    private function prepareTransferItems($products): array
    {
        if (!count($products) > 0) {
            throw new \Exception("At least one item data is required");
        }

        $items = [];
        foreach ($products as $product) {
            $productSku = Product::find($product['product_id'])->sku;
            if (!($product['unit_quantity'] > 0)) {
                throw new \Exception("Quantity must be greater than 0 product SKU : " . $productSku);
            }
            $items[] = [
                'product_id'       => $product['product_id'],
                'unit_quantity'    => $product['unit_quantity'],
            ];
        }
        return $items;
    }

    private function prepareTransferData($request, $totalQty): array
    {
        $headerInfo = Redis::hget($this->headerInfoKey(), 'info');
        $headerInfo = $headerInfo ? json_decode($headerInfo, true) : [];

        return [
            'created_by'      => Auth::id(),
            'warehouse_id'    => $headerInfo['warehouseId'],
            'to_warehouse_id' => $headerInfo['toWarehouseId'],
            'reference_no'    => $request->reference_no,
            'quantity'        => $totalQty,
            'date'            => $request->order_date,
            'note'            => trim(strip_tags($request->input('note'))),
        ];
    }

    private function processCompletedTransfer($transfer, $items)
    {
        if ($transfer->action == 'complete') {
            throw new \Exception("Already Completed");
        }
        $fromWarehouseId = $transfer['warehouse_id'];
        $toWarehouseId = $transfer['to_warehouse_id'];
        $productIds = collect($items)->pluck('product_id')->unique();

        $productPrices = ProductPrice::whereIn('product_id', $productIds)
            ->whereIn('warehouse_id', [$fromWarehouseId, $toWarehouseId])
            ->get()
            ->groupBy(function ($p) {
                return "{$p->product_id}-{$p->warehouse_id}";
            });

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $quantity = (float) $item['unit_quantity'];

            //Stock check before transfer
            if (!$this->currentStockCheck($productId, $fromWarehouseId, $quantity)) {
                throw new \Exception("Quantity exceeds available stock for product ID: {$productId}");
            }

            $product = $products[$productId];

            // Get product price entries for both warehouses
            $fromPrice = $productPrices["{$productId}-{$fromWarehouseId}"]->first() ?? null;

            $toPrice = $productPrices["{$productId}-{$toWarehouseId}"]->first() ?? null;

            if (!$fromPrice || !$toPrice) {
                throw new \Exception("Product price record missing for product ID: {$productId}");
            }

            $fromOldQty = $fromPrice->quantity;
            $toOldQty = $toPrice->quantity;

            //Update quantities
            $fromPrice->decrement('quantity', $quantity);
            $toPrice->increment('quantity', $quantity);


            $fromPrice->refresh();
            $toPrice->refresh();

            //Prepare common log data
            $baseLogData = [
                'reference_id'    => $transfer['id'],
                'reference_type'  => 'transfer',
                'product_id'      => $productId,
                'user_id'         => Auth::id(),
                'sku'             => $product->sku,
                'old_cost_price'  => $product->cost_price,
                'cost_price'      => convertToInt($product->cost_price),
                'change_quantity' => $quantity,
            ];

            //Log departure (from warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'departure',
                'warehouse_id'     => $fromWarehouseId,
                'old_quantity'     => $fromOldQty,
                'current_quantity' => $fromPrice->quantity,
            ]));

            //Log received (to warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'received',
                'warehouse_id'     => $toWarehouseId,
                'old_quantity'     => $toOldQty,
                'current_quantity' => $toPrice->quantity,
            ]));
        }

        $transfer->update([
            'action' => 'complete',
            'completed_by' => Auth::id(),
        ]);
    }

    private function processPendingTransfer($transfer, $items)
    {
        if ($transfer->action == 'pending') {
            throw new \Exception("Already Pending");
        }

        $fromWarehouseId = $transfer['warehouse_id'];
        $toWarehouseId = $transfer['to_warehouse_id'];
        $productIds = collect($items)->pluck('product_id')->unique();

        $productPrices = ProductPrice::whereIn('product_id', $productIds)
            ->whereIn('warehouse_id', [$fromWarehouseId, $toWarehouseId])
            ->get()
            ->groupBy(function ($p) {
                return "{$p->product_id}-{$p->warehouse_id}";
            });

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $quantity = (float) $item['unit_quantity'];

            //Stock check before transfer
            if (!$this->currentStockCheck($productId, $toWarehouseId, $quantity)) {
                throw new \Exception("Quantity exceeds available stock for product ID: {$productId}");
            }

            $product = $products[$productId];

            // Get product price entries for both warehouses
            $fromPrice = $productPrices["{$productId}-{$fromWarehouseId}"]->first() ?? null;

            $toPrice = $productPrices["{$productId}-{$toWarehouseId}"]->first() ?? null;

            if (!$fromPrice || !$toPrice) {
                throw new \Exception("Product price record missing for product ID: {$productId}");
            }

            $fromOldQty = $fromPrice->quantity;
            $toOldQty = $toPrice->quantity;

            //Update quantities
            $fromPrice->increment('quantity', $quantity);
            $toPrice->decrement('quantity', $quantity);


            $fromPrice->refresh();
            $toPrice->refresh();

            //Prepare common log data
            $baseLogData = [
                'reference_id'    => $transfer['id'],
                'reference_type'  => 'transfer',
                'product_id'      => $productId,
                'user_id'         => Auth::id(),
                'sku'             => $product->sku,
                'old_cost_price'  => $product->cost_price,
                'cost_price'      => convertToInt($product->cost_price),
                'change_quantity' => $quantity,
            ];

            //Log departure (from warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'received',
                'warehouse_id'     => $fromWarehouseId,
                'old_quantity'     => $fromOldQty,
                'current_quantity' => $fromPrice->quantity,
            ]));

            //Log received (to warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'departure',
                'warehouse_id'     => $toWarehouseId,
                'old_quantity'     => $toOldQty,
                'current_quantity' => $toPrice->quantity,
            ]));

            if ($fromPrice->quantity <= 5 && $fromWarehouseId == 1) {
                $this->resellerNotificationSend(
                    $product,
                    $fromPrice,
                    'transfer_receive',
                    $fromPrice->quantity
                );
            }

            if ($toOldQty <= 5 && $toWarehouseId == 1) {
                $this->resellerNotificationSend(
                    $product,
                    $toPrice,
                    'transfer_departure',
                    $toPrice->quantity
                );
            }
        }

        $transfer->update([
            'action' => 'pending',
            'updated_by' => Auth::id(),
        ]);
    }

    private function updateTransferRecord($transfer, $request, array $cartItems): void
    {
        $transfer->update([
            'updated_by'       => Auth::id(),
            'reference_no'     => $request->reference_no,
            'quantity'         => $request->total_transfer_quantity,
            'transfer_status'  => $request->transfer_status,
            'date'             => $request->order_date,
            'note'             => $request->note,
        ]);

        $this->syncTransferItem($transfer, $cartItems);
    }

    private function syncTransferItem($transfer, $cartItems)
    {
        $existingItems = $transfer->transfer_items()->get();
        $newItemIds = collect($cartItems)->pluck('product_id')->toArray();

        // Handle removed items (present before but not now)
        foreach ($existingItems as $oldItem) {
            if (!in_array($oldItem->product_id, $newItemIds)) {
                // Delete this removed item
                $oldItem->delete();
            }
        }

        // Handle new or updated items
        foreach ($cartItems as $item) {
            $item['unit_quantity'] = (int) $item['quantity'];
            TransferItem::updateOrCreate(
                [
                    'transfer_id' => $transfer->id,
                    'product_id'  => $item['product_id'],
                ],
                $item
            );
        }
    }

    // You can move these to dedicated services later
    private function currentStockCheck($productId, $warehouseId, $quantity)
    {
        $productPriceStock = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first()->quantity;

        if($productPriceStock >= $quantity) {
            return true;
        }

        return false;
    }

    public function loadTransferForEdit($id, $transfer)
    {

        /*$hashKey  = $this->transferUpdateKey();
        if (Redis::exists($hashKey)) {
            Redis::expire($hashKey, 3600);
            return array_map(function ($i) {
                return json_decode($i, true);
            }, Redis::hgetall($hashKey));
        }*/

        //$this->storeItemsInRedis($hashKey, $orderKey, $order);

        //return $this->loadItemsFromRedis($hashKey, $orderKey);

        $transferItems = [];
        foreach ($transfer->transfer_items as $item) {

            $productPrice = ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $transfer->warehouse_id)
                ->first();

            $transferItems[] = [
                "product_id"       => $item->product_id,
                "name"             => $item->product->name,
                "sku"              => $item->product->sku,
                "warehouse_id"     => $item->warehouse_id,
                "product_quantity" => $productPrice->quantity ?? 0,
                "unit_quantity"    => $item->unit_quantity,
            ];
        }

        Session::put('update_session_transfer_list', $transferItems);

        return $transfer;
    }

    private function resellerNotificationSend($product, $productPrice, $type, $quantity)
    {

    }

    public function buildTransferItems($transfer): array
    {
        $headerInfo = Redis::hget($this->headerInfoKey(), 'info');
        $headerInfo = $headerInfo ? json_decode($headerInfo, true) : [];
        $key = $this->transferUpdateKey($transfer->id);
        $cartData = Redis::hgetall($key);
        $cartProducts = [];
        foreach ($cartData as $productJson) {
            $cartProducts[] = json_decode($productJson, true);
        }

        if (!count($cartProducts) > 0) {
            throw new \Exception("At least one item data is required");
        }

        return $cartProducts;
    }

    private function validatePendingTransfer(array $transferItems, $transfer): void
    {
        foreach ($transferItems as $item) {
            $this->currentStockCheck($item['product_id'], $transfer->warehouse_id, (int) $item['quantity']);
        }
    }

    private function clearTransferSession()
    {
        Session::forget('session_transfer_list');
        Session::forget('from_warehouse_id');
        Session::forget('to_warehouse_id');
    }

    public function headerInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header_transfer';
    }

    public function newTransferKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" . 'TRANSFER_SAVERS';
    }

    private function prepareProducts()
    {
        $products = [];
        $key = $this->newTransferKey();
        $cartData = Redis::hgetall($key);

        $cartProducts = [];
        foreach ($cartData as $productJson) {
            $cartProducts[] = json_decode($productJson, true);
        }

        $totalQuantity = 0;

        $cartProducts  = $this->descendingOrder($cartProducts);

        foreach ($cartProducts as $product) {
            $products[] = [
                'product_id' => $product['product_id'],
                'product_sku' => $product['sku'],
                'unit_quantity' => $product['quantity'],
            ];

            $totalQuantity += $product['quantity'];
        }

        $data['totalQuantity'] = $totalQuantity;
        $data['products'] = $products;

        return $data;
    }

    public function descendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return $b['transfer_key'] <=> $a['transfer_key'];
        });

        return $items;
    }

    public function transferUpdateKey($id): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" .$id. 'TRANSFER_UPDATE_SAVERS';
    }
}

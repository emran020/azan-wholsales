<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CartUpdateService
{
    /**
     * @var Purchase
     */
    private $purchase;
    /**
     * @var mixed
     */
    private $purchaseRequest;
    /**
     * @var array
     */
    private $cartItems;

    public function __construct($purchase, $request, array $cartItems = [])
    {
        $this->purchase = $purchase;
        $this->purchaseRequest = $request;
        $this->cartItems = $cartItems;
    }

    public function setCartItems(array $cartItems): void
    {
        $this->cartItems = $cartItems;
    }
    /**
     * Replace purchase items with cart items from session.
     */
    public function replaceItems(): array
    {
        $this->purchase->load([
            'purchase_items' => function ($query) {
                $query->orderBy('id', 'asc');
            },
            'purchase_items.product',
        ]);

        $cartItems = $this->cartItems ?: Session::get('update_cart_purchase_list', []);
        $historyData['reference_id'] = $this->purchase->id;
        $historyData['reference_type'] = 'purchase';
        $historyData['action'] = 'update';
        $historyData['warehouse_id'] = $this->purchase->warehouse_id;
        $historyData['user_id'] = Auth::user()->id;


        DB::transaction(function () use ($cartItems, $historyData) {
            $purchaseItems = $this->purchase->purchase_items()->get();

            $previousItem = null;
            foreach ($purchaseItems as $index => $purchaseItem) {
                if ($index > 0) {
                    $previousItem = $purchaseItems[$index - 1];
                }

                $product =  Product::with(['productPrice' => function ($query) use ($purchaseItem) {
                    $query->where('warehouse_id', $purchaseItem->warehouse_id);
                }])->find($purchaseItem->product_id);

                $match = collect($cartItems)->firstWhere('product_id', $purchaseItem->product_id);

                $productOldQty = $product->productPrice->quantity;

                $purchaseOldQty = convertToInt($purchaseItem->quantity) ?? null;

                if ($match) {
                    $newQty = convertToInt($match['quantity']);
                    $historyData['product_id'] = $match['product_id'];
                    $totalCost = convertToInt($match['quantity']) * convertToInt($match['price']);

                    $purchaseItem->update([
                        'purchase_cost' => $match['price'],
                        'total_cost' => $totalCost
                    ]);


                    if ($newQty > $purchaseOldQty) {
                        Log::info('Qty increased');
                        $stockAdd = true;
                        $diff = $newQty - $purchaseOldQty;
                    } elseif ($newQty < $purchaseOldQty) {
                        Log::info('Qty decreased');
                        $stockAdd = false;
                        $diff = $purchaseOldQty - $newQty;
                    } else {
                        [$productAvgCost] = $this->calculateAverageCost($match['product_id']);
                        $product->update([
                            'cost_price' => convertToInt($productAvgCost),
                            'last_cost_price' => $match['price']
                        ]);
                        // Quantities are the same
                        Log::info('Qty unchanged, skipping stock adjustment');
                        continue; // skip rest of iteration (optional)
                    }

                    $query = ProductPrice::where('product_id', $purchaseItem->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id);

                    $historyData['sku'] = $product->sku;
                    $historyData['old_cost_price'] = $match['ave_cost_price'];
                    $historyData['cost_price'] = $match['price'];
                    $historyData['total_cost'] = $totalCost;
                    $historyData['old_quantity'] = $productOldQty;
                    $historyData['change_quantity'] = $diff;


                    if ($diff > 0) {
                        if ($stockAdd) {
                            $query->increment('quantity', $diff);
                            $historyData['current_quantity'] = $query->first()->quantity;
                            StockHistoryService::log($historyData);
                            $purchaseItem->update([
                                'quantity'      => $newQty,
                                'purchase_cost' => $match['price'],
                                'total_cost'    => $totalCost,
                                'expire_date'   => $match['exp_date'] ?? $match['product_exp_date'] ?? null,
                                'batch_no'      => $match['batch_no'] ?? null,
                            ]);
                        } else {
                            if ($diff > $productOldQty) {
                                Log::warning("Skip decrement: diff={$diff} > stock={$productOldQty}");
                                continue;
                            }
                            $query->decrement('quantity', $diff);
                            $historyData['current_quantity'] = $query->first()->quantity;
                            StockHistoryService::log($historyData);
                            $purchaseItem->update([
                                'quantity'      => $newQty,
                                'purchase_cost' => $match['price'],
                                'total_cost'    => $totalCost,
                                'expire_date'   => $match['exp_date'] ?? $match['product_exp_date'] ?? null,
                                'batch_no'      => $match['batch_no'] ?? null,
                            ]);
                        }
                    }

                    [$productAvgCost] = $this->calculateAverageCost($match['product_id']);

                    $product->update([
                        'cost_price' => convertToInt($productAvgCost),
                        'last_cost_price' => $match['price']
                    ]);

                } else {
                    $qtyToRemove = convertToInt($purchaseItem->quantity) ;
                    $historyData['product_id'] = $purchaseItem->product_id;
                    $historyData['sku'] = $product->sku;
                    $historyData['old_quantity'] = convertToInt($purchaseItem->quantity);
                    $historyData['change_quantity'] = $productOldQty - $purchaseOldQty;
                    $historyData['current_quantity'] = $productOldQty - $purchaseOldQty;
                    $historyData['action'] = 'delete';

                    if ($qtyToRemove > $productOldQty) {
                        return false;
                    }

                    StockHistoryService::log($historyData);

                    ProductPrice::where('product_id', $purchaseItem->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id)
                        ->decrement('quantity', $qtyToRemove);

                    [$productAvgCost] = $this->calculateAverageCost($purchaseItem->product_id);

                    $purchaseItem->delete();

                    $lastCostPrice = 0;
                    if ($previousItem) {
                        $lastCostPrice  = $previousItem->purchase_cost;
                    }

                    $product->update([
                        'cost_price' => convertToInt($productAvgCost),
                        'last_cost_price' => $lastCostPrice
                    ]);
                }
            }

            foreach ($cartItems as $cartItem) {
                $product =  Product::with(['productPrice' => function ($query) use ($cartItem) {
                    $query->where('warehouse_id', $this->purchase->warehouse_id);
                }])->find($cartItem['product_id']);

                $exists = $purchaseItems->firstWhere('product_id', $cartItem['product_id']);
                $historyData['product_id'] = $cartItem['product_id'];
                $historyData['sku'] = $product->sku;

                if (!$exists) {
                    $new = $this->purchase->purchase_items()->create([
                        'product_id'            => $cartItem['product_id'],
                        'brand_id'              => $cartItem['brand_id'] ?? null,
                        'warehouse_id'          => $this->purchase->warehouse_id,
                        'supplier_id'           => $this->purchase->supplier_id,
                        'previous_average_cost' => $product->cost_price,
                        'purchase_cost'         => $cartItem['price'],
                        'quantity'              => $cartItem['quantity'],
                        'quantity_received'     => $cartItem['quantity'],
                        'total_cost'            => convertToInt($cartItem['quantity']) * convertToInt($cartItem['price']),
                        'expire_date'           => $cartItem['exp_date'] ?? $cartItem['product_exp_date'] ?? null,
                        'batch_no'              => $cartItem['batch_no'] ?? null,
                        'status'                => 1,
                        'purchase_date'         => date('Y-m-d'),
                        'created_by'            => auth()->id(),
                    ]);

                    $pOldQty = convertToInt($product->productPrice->quantity);
                    $newQty = convertToInt($cartItem['quantity']);
                    $currentQty = $pOldQty + $newQty;
                    $totalCost = convertToInt($cartItem['quantity']) * convertToInt($cartItem['price']);

                    $historyData['old_quantity'] = 0;
                    $historyData['change_quantity'] = $newQty;
                    $historyData['current_quantity'] = $currentQty;
                    $historyData['old_cost_price'] = $cartItem['ave_cost_price'];
                    $historyData['cost_price'] = $cartItem['price'];
                    $historyData['total_cost'] = $totalCost;
                    $historyData['action'] = 'store';

                    [$productAvgCost] = $this->calculateAverageCost($cartItem['product_id'], $cartItem['quantity'], $cartItem['price']);

                    $product->update([
                        'cost_price' => convertToInt($productAvgCost),
                        'last_cost_price' => $cartItem['price']
                    ]);

                    StockHistoryService::log($historyData);

                    ProductPrice::where('product_id', $new->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id)
                        ->increment('quantity', $new->quantity);
                }
            }
        });

        return Session::get('update_cart_purchase_list', []);
    }

    /**
     * Clear cart session data after update
     */
    public function clearSession(Request $request): void
    {
        $request->session()->forget('update_cart_purchase_list');
        $request->session()->forget('update_purchase_warehouse_supplier');
    }

    public function calculateAverageCost($productId): array
    {
        $totals = PurchaseItem::where('product_id', $productId)
            ->whereNull('deleted_at') // optional, if you use soft deletes
            ->selectRaw('
            SUM(quantity) as total_qty,
            SUM(purchase_cost * quantity) as total_cost
        ')->first();

        $totalQty  = convertToInt($totals->total_qty) ?? 0;
        $totalCost = convertToInt($totals->total_cost) ?? 0;

        $averageCost = $totalQty > 0 ? round($totalCost / $totalQty, 2) : 0;
        return [$averageCost];
    }
}



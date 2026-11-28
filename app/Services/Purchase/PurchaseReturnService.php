<?php

namespace App\Services\Purchase;

use App\Services\StockHistoryService;
use App\Models\{PurchaseReturn, PurchaseItem, Purchase, SupplierPayment, ProductPrice, Product};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class PurchaseReturnService
{
    public function processReturn(array $validated, $request)
    {
        try {
            DB::transaction(function () use ($validated, $request) {

                $session = $request->session()->get('return_purchase_data')[0];

                $items = $this->prepareItems($validated, $session);
                if (!$items) {
                    throw new \Exception("No items found for return.");
                }

                $purchaseReturn = PurchaseReturn::create([
                    'purchase_id'          => $session['purchase_id'],
                    'biller_id'            => $validated['biller_id'],
                    'warehouse_id'         => $session['warehouse_id'],
                    'supplier_id'          => $session['supplier_id'],
                    'purchase_return_date' => $validated['purchase_return_date'],
                    'reference_no'         => $validated['reference_no'] ?? $this->generateReferenceNo(),
                    'purchase_return_note' => $validated['purchase_return_note'] ?? null,
                    'total_qty'            => array_sum(array_column($items, 'quantity')),
                    'total_amount'         => array_sum(array_column($items, 'total_cost')),
                    'created_by'           => Auth::id(),
                ]);

                $purchaseReturn->purchase_return_item()->createMany($items);

                $this->updateStockAndPurchaseItems($items, $session['purchase_id']);

                $this->updatePurchaseSummary($items, $session['purchase_id']);

                if ($request->filled('payment_id')) {
                    $this->adjustSupplierPayments($validated, $session['purchase_id']);
                }
            });

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

    }

    private function prepareItems($validated, $session)
    {
        $items = [];
        foreach ($validated['delete_check'] as $id) {
            $key = array_search($id, $validated['product_id']);
            if ($key === false || ($validated['quantity'][$key] ?? 0) <= 0) {
                continue;
            }

            $available = ProductPrice::where('product_id', $id)
                ->where('warehouse_id', $session['warehouse_id'])
                ->value('quantity');

            if ($validated['quantity'][$key] > $available) {
                throw new \Exception("Quantity exceeds available stock for product ID {$id}.");
            }

            $qty = $validated['quantity'][$key];
            $cost = $validated['purchase_cost'][$key];
            $items[] = [
                'warehouse_id' => $session['warehouse_id'],
                'supplier_id'  => $session['supplier_id'],
                'product_id'   => $id,
                'quantity'     => $qty,
                'purchase_cost'=> $cost,
                'total_cost'   => $qty * $cost,
            ];
        }
        return $items;
    }

    private function updateStockAndPurchaseItems($items, $purchaseId)
    {
        foreach ($items as $item) {
            $priceRow = ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->lockForUpdate()
                ->first();

            if (!$priceRow) {
                throw new \Exception("Product not found for warehouse!");
            }

            if ($priceRow->quantity < $item['quantity']) {
                throw new \Exception("Not enough stock available!");
            }

            $productOldQty = $priceRow->quantity;

            $purchaseItem = PurchaseItem::where('purchase_id', $purchaseId)
                ->where('product_id', $item['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$purchaseItem || $purchaseItem->quantity < $item['quantity']) {
                throw new \Exception("Not enough items in purchase to return!");
            }

            // Update Purchase Item FIRST
            $purchaseItem->decrement('quantity', $item['quantity']);
            $purchaseItem->increment('return_quantity', $item['quantity']);
            $purchaseItem->decrement('total_cost', $item['total_cost']);
            $purchaseItem->status = ($purchaseItem->quantity <= 0) ? 0 : 2;
            $purchaseItem->save();

            // Decrement Stock
            $priceRow->decrement('quantity', $item['quantity']);

            // Recalculate Average Cost
            [$productAvgCost] = $this->calculateAverageCost($item['product_id']);

            $product = Product::find($item['product_id']);
            if ($product) {
                $product->update(['cost_price' => convertToInt($productAvgCost)]);
            }

            $historyData = [
                'reference_id'   => $purchaseId,
                'reference_type' => 'purchase',
                'action'         => 'return',
                'warehouse_id'   => $item['warehouse_id'],
                'user_id'        => Auth::id(),
                'product_id'     => $item['product_id'],
                'sku'            => $product->sku ?? '',
                'old_cost_price' => $item['purchase_cost'],
                'cost_price'     => convertToInt($productAvgCost),
                'total_cost'     => $item['total_cost'],
                'old_quantity'   => $productOldQty,
                'current_quantity' => $priceRow->quantity,
                'change_quantity'  => $item['quantity'],
            ];

            $data = [
                "product_id" => $item['product_id'],
                "sku"        => $product->sku ?? '',
                "supplier"   => "AzanWholeSale",
                "name"       => $product->name ?? '',
                "price"      => $priceRow->price_2 ?? '',
                "stock"      => $priceRow->quantity
            ];

            $historyData['sku'] = $product->sku;
            $historyData['old_cost_price'] = $item['purchase_cost'];
            $historyData['cost_price'] = $productAvgCost;
            $historyData['total_cost'] = $item['total_cost'];
            $historyData['old_quantity'] = $productOldQty;
            $historyData['current_quantity'] = $priceRow->quantity;
            $historyData['change_quantity'] = $item['quantity'];

            StockHistoryService::log($historyData);
        }
    }

    private function updatePurchaseSummary($items, $purchaseId)
    {
        $purchase = Purchase::lockForUpdate()->findOrFail($purchaseId);
        $qty = array_sum(array_column($items, 'quantity'));
        $returnAmount = (float) array_sum(array_column($items, 'total_cost'));

        $dueReduction = 0;
        $paidReduction = 0;

        if ($purchase->due > 0) {
            $dueReduction = min((float)$purchase->due, $returnAmount);
            $remaining = $returnAmount - $dueReduction;
            if ($remaining > 0) {
                $paidReduction = $remaining;
            }
        } else {
            $paidReduction = $returnAmount;
        }

        $purchase->total_qty -= $qty;
        $purchase->total_amount -= $returnAmount;
        $purchase->net_total_amount -= $returnAmount;
        $purchase->due = round($purchase->due - $dueReduction, 2);
        $purchase->paid = round($purchase->paid - $paidReduction, 2);

        $purchase->status = ($purchase->total_qty <= 0) ? 0 : 2;
        $this->updatePaymentStatus($purchase);
        $purchase->save();
    }

    private function adjustSupplierPayments($validated, $purchaseId)
    {
        foreach ($validated['payment_id'] as $paymentId) {
            $newAmount = $validated['amount'][$paymentId] ?? null;
            if ($newAmount === null) continue;

            $payment = SupplierPayment::lockForUpdate()->find($paymentId);
            if (!$payment) continue;

            $payment->update([
                'amount' => $newAmount,
                'note' => $validated['note'] ?? 'Adjusted for return'
            ]);
        }
    }

    private function updatePaymentStatus(Purchase $purchase): void
    {
        $status = 0; // due
        $paid = (float) $purchase->paid;
        $due  = (float) $purchase->due;

        if ($due <= 0) {
            $status = 1; // fully paid or credit
        } elseif ($paid > 0) {
            $status = 2; // partial
        }

        $purchase->payment_status = $status;
    }

    private function generateReferenceNo()
    {
        return 'RET-' . strtoupper(uniqid());
    }

    public function calculateAverageCost($productId): array
    {
        $totals = PurchaseItem::where('product_id', $productId)
            ->whereNull('deleted_at')
            ->selectRaw('
            SUM(quantity) as total_qty,
            SUM(purchase_cost * quantity) as total_cost
        ')->first();

        $totalQty = convertToInt($totals->total_qty) ?? 0;
        $totalCost = convertToInt($totals->total_cost) ?? 0;

        $averageCost = $totalQty > 0 ? round($totalCost / $totalQty, 2) : 0;

        return [$averageCost];
    }
}


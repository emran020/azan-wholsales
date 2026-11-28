<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Models\{Product, ProductPrice, Common\StockHistory, Purchase, PurchaseItem, SupplierPayment};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function store(array $purchaseData, array $purchaseItems): Purchase
    {
        return DB::transaction(function () use ($purchaseData, $purchaseItems) {

            $purchase = Purchase::create($purchaseData);
            $purchase->purchase_items()->createMany($purchaseItems);

            foreach ($purchaseItems as $item) {

                $price = ProductPrice::firstOrNew([
                    'product_id'   => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id'],
                ]);

                [$productAvgCost] = $this->calculateAverageCost($item['product_id']);

                $oldQty = $price->quantity ?? 0;
                $newQty = $oldQty + $item['quantity'];

                $product = Product::find($item['product_id']);
                $product->update([
                    'cost_price' => convertToInt($productAvgCost),
                    'last_cost_price' => $item['purchase_cost']
                ]);

                $price->quantity = $newQty;
                $price->save();

                StockHistory::create([
                    'reference_id'     => $purchase->id,
                    'reference_type'     => 'purchase',
                    'sku'             => $product->sku,
                    'product_id'      => $item['product_id'],
                    'warehouse_id'    => $item['warehouse_id'],
                    'user_id'         => Auth::user()->id,
                    'action'          => 'store',
                    'old_quantity'    => $oldQty,
                    'current_quantity'  => $newQty,
                    'change_quantity'   => $item['quantity'],
                    'old_cost_price'    => $item['purchase_cost'],
                    'cost_price'        => convertToInt($productAvgCost),
                    'total_cost'        => $item['total_cost'],
                    'note'              => "Purchase #{$purchase->id}",
                ]);
            }

            if (!empty($purchaseData['paid']) && $purchaseData['paid'] > 0) {
                SupplierPayment::create([
                    'supplier_id' => $purchaseData['supplier_id'],
                    'purchase_id' => $purchase->id,
                    'amount'      => $purchaseData['paid'],
                    'paid_by'     => $purchaseData['payment_gateway'],
                    'mobile_banking' => $purchaseData['transaction_id'] ?? null,
                    'date'        => now(),
                    'note'        => "Payment for Purchase #{$purchase->id}",
                ]);
            }

            return $purchase;
        });
    }

    /**
     * Update purchase with items, stock update & payment
     */
    public function update(Request $request, Purchase $purchase, array $cartItems = []): void
    {
        DB::transaction(function () use ($request, $purchase, $cartItems) {

            $cartService = new CartUpdateService($purchase, $request->all(), $cartItems);
            $cartService->replaceItems();

            $purchase->update([
                'reference_no'    => $request->reference_no,
                'biller_id'       => Auth::id(),
                'note'            => $request->note,
                'attachment'      => 1,
                'payment_term'    => $request->payment_term,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id'  => $request->transaction_id,
                'payment_status'  => $request->payment_status,
                'total_qty'       => $request->purchase_total_qty,
                'total_amount'    => $request->purchase_total_amount,
                'discount_amount' => $request->discount_amount,
                'net_total_amount'=> $request->net_total_amount,
                'paid'            => $request->paid,
                'due'             => $request->due,
                'due_date'        => $request->due_date,
                'process_by'      => Auth::id(),
                'created_by'      => Auth::id(),
                'status'          => $request->status,
            ]);

            $this->updateSupplierPayment($request, $purchase);

            $this->updatePaymentStatus($request, $purchase);

            $cartService->clearSession($request);
        });
    }

    private function updateSupplierPayment(Request $request, Purchase $purchase): void
    {
        $totalPaid = SupplierPayment::where('purchase_id', $purchase->id)->sum('amount');
        $newPayment = $request->paid - $totalPaid;

        if ($newPayment > 0) {
            SupplierPayment::create([
                'supplier_id'    => $request->supplier_id,
                'purchase_id'    => $purchase->id,
                'amount'         => $newPayment,
                'paid_by'        => $request->payment_gateway,
                'mobile_banking' => $request->transaction_id,
                'note'           => "This payment on updated Purchase {$purchase->id}",
                'date'           => now(),
                'status'         => 1,
            ]);
        }
    }

    private function updatePaymentStatus(Request $request, Purchase $purchase): void
    {
        $status = 0; // due
        $net = (float) $request->net_total_amount;
        $paid = (float) $request->paid;
        $due  = (float) $request->due;

        if ($due <= 0) {
            $status = 1; // fully paid
        } elseif ($paid > 0) {
            $status = 2; // partial
        }

        $purchase->update(['payment_status' => $status]);
    }

    private function logStockHistory($referenceId, $referenceType, $sku, $productId, $warehouseId, $oldQty, $newQty, $changeQty, $action, $note = null)
    {
        StockHistory::create([
            'reference_id'      => $referenceId,
            'reference_type'    => $referenceType,
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'user_id'           => Auth::user()->id,
            'action'            => $action,
            'old_quantity'      => $oldQty,
            'current_quantity'  => $newQty,
            'change_quantity'   => $changeQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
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


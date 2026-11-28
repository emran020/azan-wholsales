<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\QuantityAdjustment;
use App\Models\QuantityAdjustmentItem;
use App\Models\StockMismatch;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransferAdjustmentComplete extends Controller
{

    public function __construct()
    {
        //$this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request)
    {
        try {
            DB::transaction(function () use ($request) {

                $transfer = Transfer::with(['transfer_items', 'receivedStockHistory'])
                    ->findOrFail($request->id);

                if ($transfer->adjustment_status === 'completed') {
                    throw new \Exception('Transfer adjustment already completed.');
                }

                foreach ($transfer->transfer_items as $item) {
                    $this->processAdjustment($transfer, $item, $request);
                }

                $transfer->update([
                    'adjustment_status' => 'completed',
                    'adjustment_completed_by' => Auth::id()
                ]);
            });

            return back()->with('success', 'Transfer adjustment completed');

        } catch (\Throwable $e) {
            Log::error('Adjustment failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Something went wrong');
        }
    }

    private function processAdjustment($transfer, $item, $request)
    {
        $productId = $item->product_id;
        $orderItem = ProductOrderItem::withTrashed()
            ->where('product_order_id', $transfer->order_id)
            ->where('product_id', $productId)
            ->first();

        if (!$orderItem) return;

        $priceInfo = ProductPrice::where([
            'product_id' => $productId,
            'warehouse_id' => $transfer->warehouse_id
        ])->first();

        if (!$priceInfo) return;
        $adjustmentQty = $transfer->quantity - $transfer->send_quantity;

        if ($adjustmentQty <= 0) return;
        $oldQuantity = $transfer->receivedStockHistory->old_quantity;
        $changeQuantity = $transfer->receivedStockHistory->old_quantity - $transfer->send_quantity;
        $adjustment = $this->createAdjustment($transfer, $productId, $priceInfo, $changeQuantity);
        $this->updateStockHistory($transfer, $productId, $adjustment, $oldQuantity, $changeQuantity);
        $this->updateOrder($transfer, $orderItem, $adjustmentQty);
        $priceInfo->quantity = 0;
        $priceInfo->save();
    }

    private function createAdjustment($transfer, $productId, $priceInfo, $changeQuantity)
    {
        $adjustment = QuantityAdjustment::create([
            'date' => now(),
            'reference_no' => $transfer->order_id,
            'warehouse_id' => $transfer->warehouse_id,
            'status' => 1,
            'note' => 'online transfer adjustment',
            'created_by' => $transfer->adjustment_request_by,
        ]);

        QuantityAdjustmentItem::create([
            'quantity_adjustment_id' => $adjustment->id,
            'warehouse_id' => $transfer->warehouse_id,
            'product_id' => $productId,
            'quantity' =>  $changeQuantity,
            'product_quantity' => $priceInfo->quantity,
            'type' => 'subtraction',
            'created_by' => $transfer->adjustment_request_by,
        ]);

        return $adjustment;
    }

    private function updateStockHistory($transfer, $productId, $adjustment, $oldQuantity, $changeQuantity)
    {
        $product = Product::find($productId);
        StockMismatch::where('transfer_id', $transfer->id)
            ->update([
                'total_adjustment_quantity' => $changeQuantity
            ]);

        StockHistory::create([
            'reference_type' => 'adjustment',
            'reference_id' => $adjustment->id,
            'warehouse_id' => $transfer->warehouse_id,
            'user_id' => $transfer->adjustment_request_by,
            'action' => 'subtraction',
            'product_id' => $productId,
            'sku' => $product->sku,
            'cost_price' => $product->cost_price,
            'old_cost_price' => $product->last_cost_price,
            'change_quantity' => $changeQuantity,
            'old_quantity' => $oldQuantity,
            'current_quantity' => 0,
        ]);
    }

    private function updateOrder($transfer, $orderItem, $qty)
    {
        $order = ProductOrder::find($transfer->order_id);

        $priceImpact = $qty * $orderItem->price;

        $order->decrement('total_qty', $qty);
        $order->decrement('total_amount', $priceImpact);
        $order->decrement('sub_total', $priceImpact);
        $order->decrement('grand_total', $priceImpact);
        $order->decrement('due', $priceImpact);

        if ($orderItem->quantity == $qty) {
            $orderItem->delete();
        } else {
            $orderItem->decrement('quantity', $qty);
            $orderItem->update([
                'total_amount' => $orderItem->quantity * $orderItem->price
            ]);
        }
    }
}

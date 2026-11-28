<?php

namespace App\Http\Controllers\Adjustment;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\QuantityAdjustment;
use App\Services\Adjustment\AdjustmentCartService;
use App\Services\StockHistoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class AdjustmentStoreController extends Controller
{
    public function __invoke(Request $request, AdjustmentCartService $cartService)
    {
        if ($cartService->cartIsEmpty()) {
            return back()->with('error', 'Please add at least one item!');
        }

        DB::beginTransaction();

        try {
            $adjustments = $cartService->getCartItems();

            $adjustmentItems = collect($adjustments)->map(function ($item) use ($request) {
                return [
                    'product_id'       => $item['product_id'],
                    'warehouse_id'     => $request->warehouse_id,
                    'type'             => $item['action_type'],
                    'quantity'         => (int) $item['changble_quantity'],
                    'product_quantity' => (int) $item['quantity'],
                    'status'           => 1,
                ];
            })->toArray();

            foreach ($adjustmentItems as $item) {
                $productPrice = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->first();

                $oldQuantity = $productPrice->quantity;
                $adjustQty = $item['quantity'];

                if ($item['type'] === 'subtraction') {
                    if ($oldQuantity == 0 && $adjustQty == 0) {
                        throw new Exception("Stock and adjustment quantity are both zero for product ID {$item['product_id']}.");
                    }

                    if ($oldQuantity < $adjustQty) {
                        throw new Exception("Insufficient stock for product ID {$item['product_id']}. Available: {$oldQuantity}, Requested: {$adjustQty}");
                    }
                }
            }

            $adjustment = QuantityAdjustment::create([
                'warehouse_id' => $request->warehouse_id,
                'reference_no' => $request->reference_no,
                'note'         => $request->note,
                'attachment'   => 1,
                'status'       => 1,
                'date'         => $request->date,
                'otp'          => $request->otp,
                'created_by'   => Auth::id(),
            ]);

            $adjustment->adjustment_items()->createMany($adjustmentItems);

            foreach ($adjustmentItems as $item) {
                $productPrice = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->first();

                $product = Product::find($item['product_id']);

                $oldQuantity = $productPrice->quantity;
                $newQuantity = $oldQuantity + ($item['type'] === 'subtraction' ? -1 : 1) * $item['quantity'];

                $productPrice->quantity = $newQuantity;
                $productPrice->save();

                try {
                    StockHistoryService::log([
                        'reference_id'     => $adjustment->id,
                        'reference_type'   => 'adjustment',
                        'action'           => $item['type'],
                        'sku'              => $product->sku,
                        'product_id'       => $item['product_id'],
                        'warehouse_id'     => $item['warehouse_id'],
                        'user_id'          => Auth::id(),
                        'old_quantity'     => $oldQuantity,
                        'change_quantity'  => $item['type'] === 'subtraction' ? -$item['quantity'] : $item['quantity'],
                        'current_quantity' => $newQuantity,
                        'cost_price'       => $product->cost_price,
                        'old_cost_price'   => $product->last_cost_price,
                        'note'             => "Adjustment #{$adjustment->id} - {$item['type']}",
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Stock history log failed for adjustment', [
                        'adjustment_id' => $adjustment->id,
                        'product_id'    => $item['product_id'],
                        'error'         => $e->getMessage(),
                    ]);
                }
            }

            DB::commit();

            $cartService->clearCart();

            return redirect()
                ->route('admin.quantity_adjustments.index')
                ->with('success', 'Adjustment inserted successfully!');

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Adjustment creation failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Something went wrong while saving the adjustment. Please try again.');
        }
    }
}

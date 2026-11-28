<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\CustomerPayment;
use App\Models\ResellerPayment;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelOrderController extends Controller
{
    public function __invoke(Request $request)
    {
        DB::beginTransaction();

        try {
            $productOrder = ProductOrder::findOrFail($request->order_id);
            $orderItems = ProductOrderItem::where('product_order_id', $request->order_id)->get();

            if ($request->order_status == 0) {
                foreach ($orderItems as $item) {
                    $productPrice = ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $productOrder->warehouse_id)
                        ->first();

                    $historyData = [
                        'reference_id'      => $request->order_id,
                        'reference_type'    => 'sale',
                        'action'            => 'cancel',
                        'warehouse_id'      => $productOrder->warehouse_id,
                        'user_id'           => Auth::id(),
                        // 'change_quantity'   => $item->quantity,
                        'note'              => $note ?? "Stock change for product #{$item->product_id}",
                    ];

                    if ($item->product_type == '3') {
                        $comboProducts = ComboProduct::where('combo_product_id', $item->product_id)
                            ->select('product_id', 'offer_quantity')
                            ->get();

                        if ($comboProducts->isEmpty()) {
                            return;
                        }

                        $productPrices = ProductPrice::whereIn('product_id', $comboProducts->pluck('product_id'))
                            ->where('warehouse_id', $productOrder->warehouse_id)
                            ->get()
                            ->keyBy('product_id');

                        $products = Product::whereIn('id', $comboProducts->pluck('product_id'))
                            ->get()
                            ->keyBy('id');

                        $historyRecords = [];

                        foreach ($comboProducts as $productId) {
                            $product = $products[$productId->product_id] ?? null;

                            $productPrice = $productPrices[$productId->product_id] ?? null;

                            if (!$product || !$productPrice) {
                                continue; // Skip if product or price missing
                            }

                            $oldQuantity = $productPrice->quantity;
                            // Calculate ONLY the amount to add
                            $quantityToAdd = $item->quantity * ($productId->offer_quantity ?? 1);

                            // Define the new total for history/payload
                            $newQuantity = $oldQuantity + $quantityToAdd;
                            // Increment by the added amount, NOT the total new quantity
                            $productPrice->increment('quantity', $quantityToAdd);

                            // Prepare stock history for bulk insert
                            $historyRecords[] = array_merge($historyData, [
                                'sku' => $product->sku,
                                'product_id' => $productId->product_id,
                                'cost_price' => $product->cost_price,
                                'old_cost_price' => $product->last_cost_price,
                                'old_quantity' => $oldQuantity,
                                'change_quantity' => $quantityToAdd,
                                'current_quantity' => $newQuantity,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        if (!empty($historyRecords) || $oldQuantity != $newQuantity) {
                            StockHistory::insert($historyRecords);
                        }
                    } else {
                        $quantityUpdate = ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $productOrder->warehouse_id)
                            ->first();

                        $quantityUpdate->quantity += $item->quantity;
                        $quantityUpdate->save();

                        $productQuantity = ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $productOrder->warehouse_id)
                            ->value('quantity');

                        $product = Product::find($item->product_id);

                        $historyRecords = array_merge($historyData, [
                            'sku' => $product->sku,
                            'product_id' => $item->product_id,
                            'cost_price' => $product->cost_price,
                            'change_quantity' => $item->quantity,
                            'old_cost_price' => $product->last_cost_price,
                            'old_quantity' => $productPrice->quantity,
                            'current_quantity' => $productQuantity,
                        ]);

                        if ($productPrice->quantity != $productQuantity) {
                            StockHistory::create($historyRecords);
                        }
                    }
                }
            }

            if ($request->order_status == 0) {
                $productOrder->update([
                    'order_status' => 0,
                    'paid' => 0,
                    'due' => 0,
                    'updated_by' => Auth::id(),
                ]);
                $this->updateCustomerPayment($productOrder);
            } else {
                $productOrder->update([
                    'order_status' => $request->order_status,
                    'updated_by' => Auth::id(),
                ]);
            }

            DB::commit();
            $redirectUrl = url('admin/sales/list');
            if ($request->has('warehouse_id_filter') && $request->warehouse_id_filter) {
                $redirectUrl = url('admin/sales/warehouse/' . $request->warehouse_id_filter);
            } elseif ($request->has('reseller_id_filter') && $request->reseller_id_filter) {
                $redirectUrl = url('admin/sales/resellersales/' . $request->reseller_id_filter);
            }

            $params = [];
            if ($request->has('page') && $request->page) {
                $params['page'] = $request->page;
            }
            if ($request->has('keyword') && $request->keyword) {
                $params['keyword'] = $request->keyword;
            }
            if ($request->has('per_page_filter') && $request->per_page_filter) {
                $params['per_page'] = $request->per_page_filter;
            }
            if ($request->has('shop_filter') && $request->shop_filter) {
                $params['shop'] = $request->shop_filter;
            }
            $params['updated_id'] = $request->order_id;

            $redirectUrl .= '?' . http_build_query($params);

            session()->flash('success', 'Change Order Status Successfully');
            return response()->json(['status' => true, 'redirect_url' => $redirectUrl]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Failed to update order status: ' . $e->getMessage()]);
        }
    }
    public function updateCustomerPayment($order)
    {
        $order->customer_payments()->update([
            'amount' => 0,
            'note' => 'Order Cancelled'
        ]);

        $order->reseller_payments()->update([
            'amount' => 0,
            'note' => 'Order Cancelled'
        ]);
    }
}

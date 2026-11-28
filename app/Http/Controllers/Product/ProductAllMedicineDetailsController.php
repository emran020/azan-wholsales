<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductOrderItem;
use App\Models\ProductReturnItem;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturnItem;
use App\Models\QuantityAdjustmentItem;
use App\Models\QuotationItem;
use App\Models\TransferItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductAllMedicineDetailsController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productPrices' => function ($query) {
            $query->with('warehouse');
        }, 'purchase_item'])->find($id);

        if ($data['product']->purchase_item->sum('quantity') > 0) {
            $data['product']->avg_cost = ceil($data['product']->purchase_item->sum('total_cost') / $data['product']->purchase_item->sum('quantity'));
        } else {
            $data['product']->avg_cost = $data['product']->cost_price;
        }
        $request->session()->put('sales', $data['product']);

        $data['histories'] = StockHistory::with([
            'product',
            'warehouse',
            'user',
            'purchase.supplier',
            'sale.customer',
        ])->where('product_id', $id)
            ->orderBy('id', 'desc')
            ->get();

        $data['sales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->whereHas('order', function ($query) {
                $query->where('order_status', '!=', 0);
            })
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'sales');

        $data['sales_summary'] = ProductOrderItem::whereHas('order', function ($query) {
                $query->where('order_status', '!=', 0);
            })->where('product_id', $id)
            ->whereNull('deleted_at')
            ->selectRaw('SUM(quantity) as total_qty, SUM(total_amount) as total_amount')
            ->first();

        $data['purchase_summary'] = PurchaseItem::where('product_id', $id)
            ->whereNull('deleted_at')
            ->selectRaw('SUM(quantity) as total_qty, SUM(total_cost) as total_amount, (SUM(total_cost) / NULLIF(SUM(quantity), 0)) AS avg_cost')
            ->first();

        $data['purchase'] = PurchaseItem::orderBy('purchase_id', 'DESC')
            ->with('purchase', 'warehouse')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'purchase');


        $data['purchase_return_summary'] = PurchaseReturnItem::where('product_id', $id)
            ->whereNull('deleted_at')
            ->selectRaw('SUM(quantity) as total_qty, SUM(total_cost) as total_amount')
            ->first();


        $data['purchase_return'] = PurchaseReturnItem::orderBy('id', 'DESC')
            ->with('purchase_return', 'warehouse')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'purchase_return');


        $data['return'] = ProductReturnItem::orderBy('id', 'DESC')
            ->with('product_return', 'customer', 'biller')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'return');


        $data['return_summary'] = ProductReturnItem::where('product_id', $id)
            ->whereNull('deleted_at')
            ->selectRaw('SUM(quantity) as total_qty, SUM(price) as total_amount')
            ->first();


        $data['transfer'] = TransferItem::orderBy('id', 'DESC')
            ->with(['transfer' => function ($q) {
                $q->with(['warehouse', 'toWarehouse']);
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'transfer');


        // $data['transfer_summary'] = TransferItem::where('product_id', $id)
        // ->whereNull('deleted_at')
        // ->selectRaw('SUM(unit_quantity) as total_qty')
        // ->first();

        $data['transfer_summary'] = DB::table('transfer_items as ti')
            ->join('transfers as t', 'ti.transfer_id', '=', 't.id')
            ->leftJoin('warehouses as w1', 't.warehouse_id', '=', 'w1.id')
            ->leftJoin('warehouses as w2', 't.to_warehouse_id', '=', 'w2.id')
            ->where('ti.product_id', $id)
            ->whereNull('ti.deleted_at')
            ->selectRaw('
			w1.name as from_warehouse_name,
			w2.name as to_warehouse_name,
			SUM(ti.unit_quantity) as total_qty
		')
            ->groupBy('t.warehouse_id', 'w1.name', 't.to_warehouse_id', 'w2.name')
            ->get();


        $data['quotations'] = QuotationItem::orderBy('id', 'DESC')
            ->with(['quotation' => function ($query) {
                $query->with('biller', 'customer');
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'quotations');


        $data['quotation_summary'] = QuotationItem::where('product_id', $id)
            ->whereNull('deleted_at')
            ->selectRaw('SUM(quantity) as total_qty, SUM(price) as total_amount')
            ->first();


        $data['quantity_adjustment'] = QuantityAdjustmentItem::orderBy('id', 'DESC')
            ->with(['product', 'quantity_adjustment' => function ($query) {
                $query->with('user', 'warehouse');
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'quantity_adjustment');

        $adjustment_summary = QuantityAdjustmentItem::where('product_id', $id)
            ->whereNull('deleted_at')
            ->select('type', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('type')
            ->get();
        $data['adjustment_addition'] = $adjustment_summary->where('type', 'addition')->whereNull('deleted_at')->first()->total_quantity ?? 0;
        $data['adjustment_subtraction'] = $adjustment_summary->where('type', 'subtraction')->whereNull('deleted_at')->first()->total_quantity ?? 0;
        $data['adjustment_summary'] = $data['adjustment_addition'] - $data['adjustment_subtraction'];

        $comboProducts = ComboProduct::where('product_id', $id)->get()->keyBy('combo_product_id');
        $comboProductIds = $comboProducts->pluck('combo_product_id')->toArray();
        $data['combo_products'] = $comboProducts;
        $data['ComboSales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->whereHas('order', function ($query) {
                $query->where('order_status', '!=', 0);
            })
            ->whereIn('product_id', $comboProductIds)
            ->paginate(50, ['*'], 'combosales');

        $comboSalesGroups = ProductOrderItem::whereHas('order', function ($query) {
                $query->where('order_status', '!=', 0);
            })
            ->whereNull('deleted_at')
            ->whereIn('product_id', $comboProductIds)
            ->select('product_id', DB::raw('SUM(quantity) as sum_qty'))
            ->groupBy('product_id')
            ->get();

        $totalComboQty = 0;
        foreach ($comboSalesGroups as $group) {
            $offerQty = $comboProducts[$group->product_id]->offer_quantity ?? 1;
            $totalComboQty += ($group->sum_qty * $offerQty);
        }

        $data['ComboSales_summary'] = (object)['total_qty' => $totalComboQty];

        //dd($data);

            //return $data['sales_summary'];
        return view('admin.pages.product.latest-all-details', compact('data'));
    }
}

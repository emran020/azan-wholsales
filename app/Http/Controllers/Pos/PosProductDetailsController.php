<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;

class PosProductDetailsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pos-create', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request)
    {
        $productId = $request->id ?: $request->route('id');
        if (!$productId) {
            return response()->json(['html' => '<div class="alert alert-danger">Product not found.</div>']);
        }

        $result = Product::with([
            'brand',
            'unit',
            'categories' => function ($query) {
                $query->with('parent');
            },
            'productImages',
            'productPrices' => function ($query) {
                $query->with(['warehouse' => function ($query) {
                    $query->where('status', 1);
                }]);
            },
        ])
            ->withSum('purchase_item as purchase_quantity_sum', 'quantity')
            ->withSum('purchase_item as purchase_total_cost_sum', 'total_cost')
            ->findOrFail($productId);

        $purchaseQuantity = (float) ($result->purchase_quantity_sum ?? 0);
        $result->avg_cost = $purchaseQuantity > 0
            ? ceil($result->purchase_total_cost_sum / $purchaseQuantity)
            : $result->cost_price;

        $lastPurchaseCost = PurchaseItem::where('product_id', $result->id)
            ->latest('id')
            ->value('purchase_cost');

        $result->last_cost_price = $lastPurchaseCost
            ?: ($result->last_cost_price ?: $result->cost_price);

        $view = view('admin.pages.pos.product_details_modal_body', compact('result'))->render();
        $footer = view('admin.pages.pos.partials.product_details_actions', compact('result'))->render();

        return response()->json(['html' => $view, 'footer' => $footer]);
    }
}

<?php

namespace App\Http\Controllers\Adjustment;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Services\Adjustment\AdjustmentCartService;
use Illuminate\Http\Request;

class AdjustmentCreateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:quantity_adjustments-create', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request, AdjustmentCartService $cartService)
    {
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $cartItems = $cartService->getCartItems();
        $warehouseId = $cartService->getWarehouse();

        return view('admin.pages.product.create-adjustments', compact('warehouses', 'cartItems', 'warehouseId'));
    }
}

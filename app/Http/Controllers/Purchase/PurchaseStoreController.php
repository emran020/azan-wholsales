<?php

namespace App\Http\Controllers\Purchase;

use App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface;
use App\Services\PurchaseService;
use App\Services\Purchase\PurchaseCartService;
use Illuminate\Http\Request;

class PurchaseStoreController extends BaseAction
{
    public function __construct(PurchaseRepositoryInterface $repository)
    {
        parent::__construct($repository);
        $this->middleware('permission:purchase-create', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request, PurchaseCartService $cartService, PurchaseService $purchaseService)
    {
        $headerInfo = $cartService->getHeader();
        $supplierId = $headerInfo['supplier_id'] ?? $request->supplier_id;
        $products = $cartService->getCartItems($supplierId);

        if (empty($products)) {
            return back()->with('error', 'Please add at least one item!');
        }

        $productIds = array_column($products, 'product_id');
        if (\App\Models\Product::whereIn('id', $productIds)->where('product_type', 4)->exists()) {
            return back()->with('error', 'Medicine products cannot be purchased through regular purchase. Please use SA Medicine Purchase.');
        }

        $this->repository->store($request, $cartService, $purchaseService);

        return redirect()->route('admin.purchase.index')
            ->with('success', 'Purchase created successfully!');
    }
}

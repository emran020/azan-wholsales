<?php

namespace App\Http\Controllers\Purchase;

use App\Models\Purchase;
use App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface;
use App\Services\PurchaseService;
use App\Services\Purchase\PurchaseCartService;
use Illuminate\Http\Request;

class PurchaseUpdateController extends BaseAction
{
    public function __construct(PurchaseRepositoryInterface $repository)
    {
        parent::__construct($repository);
        $this->middleware('permission:purchase-edit', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request, Purchase $purchase, PurchaseCartService $cartService, PurchaseService $purchaseService)
    {
        if ($purchase->isMedicine()) {
            return redirect()->route('admin.medicine-purchase.edit', $purchase->id)
                ->with('warning', 'Medicine purchases are edited from the medicine purchase panel.');
        }

        $cartItems = $cartService->getEditCartItems($purchase->id);

        if (empty($cartItems)) {
            return back()->with('error', 'Please add at least one item!');
        }

        $productIds = array_column($cartItems, 'product_id');
        if (\App\Models\Product::whereIn('id', $productIds)->where('product_type', 4)->exists()) {
            return back()->with('error', 'Medicine products cannot be purchased through regular purchase. Please use SA Medicine Purchase.');
        }

        $this->repository->update($request, $purchase, $cartService, $purchaseService);

        return redirect()
            ->route('admin.purchase.index')
            ->with('success', 'Purchase updated successfully!');
    }
}

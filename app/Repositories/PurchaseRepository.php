<?php

namespace App\Repositories;

use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface;
use App\Services\Purchase\PurchaseCartService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseRepository extends BaseRepository implements PurchaseRepositoryInterface
{
    public function __construct(Purchase $purchase)
    {
        parent::__construct($purchase);
    }

    public function create(PurchaseCartService $cartService): array
    {
        $headerInfo = $cartService->getHeader();

        $cartItems = [];
        $totals = ['total_quantity' => 0, 'total_amount' => 0];

        if ($headerInfo && isset($headerInfo['supplier_id'])) {
            $supplierId = $headerInfo['supplier_id'];
            $cartItems = $cartService->getCartItems($supplierId);
            if (!empty($cartItems)) {
                $totals = $cartService->sumInvoiceItems($cartItems);
            }
        }

        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        return compact(
            'warehouses', 'suppliers', 'taxes', 'billers',
            'headerInfo', 'cartItems', 'totals'
        );
    }

    public function edit(int $id, PurchaseCartService $cartService): array
    {
        $purchase = Purchase::with(['purchase_items.product'])->findOrFail($id);
        $cartItems = $cartService->loadOrBuildEditItems($purchase);
        $totals = $cartService->sumEditInvoiceItems($cartItems);

        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('id')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return compact('billers', 'warehouses', 'suppliers', 'cartItems', 'totals')
            + ['productDetails' => $purchase];
    }

    public function store(Request $request, PurchaseCartService $cartService, PurchaseService $purchaseService): void
    {
        $headerInfo = $cartService->getHeader();
        $supplierId = $headerInfo['supplier_id'] ?? $request->supplier_id;
        $products = $cartService->getCartItems($supplierId);

        $purchaseData = [
            'supplier_id'   => $request->supplier_id,
            'warehouse_id'  => $request->warehouse_id,
            'biller_id'     => Auth::id(),
            'purchase_date' => $request->purchase_date,
            'purchase_order_publish' => 1,
            'reference_no'  => $request->reference_no,
            'note'          => $request->note,
            'attachment'    => 1,
            'payment_term'  => $request->payment_term,
            'payment_gateway' => $request->payment_gateway,
            'total_qty'     => $request->purchase_total_qty,
            'total_amount'  => $request->purchase_total_amount,
            'discount_amount' => $request->discount_amount,
            'net_total_amount' => $request->net_total_amount,
            'paid'          => $request->paid,
            'due'           => $request->due,
            'due_date'      => $request->due_date,
            'status'        => $request->status,
            'payment_status' => $request->payment_status,
            'process_by'    => Auth::id(),
            'created_by'    => Auth::id(),
        ];

        $purchaseItems = [];

        foreach ($products as $product) {
            $purchaseItems[] = [
                'product_id'            => $product['product_id'],
                'brand_id'              => $product['brand_id'],
                'warehouse_id'          => $request->warehouse_id,
                'supplier_id'           => $request->supplier_id,
                'purchase_date'         => $request->purchase_date,
                'purchase_cost'         => $product['price'],
                'previous_average_cost' => $product['ave_cost_price'],
                'expire_date'           => $product['exp_date'] ?? $product['product_exp_date'],
                'batch_no'              => $product['batch_no'] ?? null,
                'quantity'              => intval($product['quantity']),
                'quantity_received'     => intval($product['quantity']),
                'total_cost'            => $product['price'] * $product['quantity'],
                'created_by'            => Auth::id(),
                'status'                => 3,
            ];
        }

        $purchaseService->store($purchaseData, $purchaseItems);

        $cartService->clearCart($supplierId);
    }

    public function update(Request $request, Purchase $purchase, PurchaseCartService $cartService, PurchaseService $purchaseService): void
    {
        $cartItems = $cartService->getEditCartItems($purchase->id);

        $purchaseService->update($request, $purchase, $cartItems);

        $cartService->clearEditCart($purchase->id);
    }
}

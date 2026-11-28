<?php

namespace App\Services\Pos;

use App\Models\Common\StockHistory;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\ComboProduct;
use App\Models\Product;
use App\Models\ProductCode;
use App\Models\ProductOrder;
use App\Models\ProductPrice;
use App\Http\Controllers\Pos\Concerns\ResolvesSalePrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PosOrderCreateService
{
    use ResolvesSalePrice;

    protected PosCacheService $posCache;

    public function __construct(PosCacheService $posCache)
    {
        $this->posCache = $posCache;
    }

    /**
     * Create POS Order, Order Items, Customer Payments, decrement stock and log stock histories.
     *
     * @param Request $request
     * @return ProductOrder
     * @throws \Exception
     */
    public function create(Request $request): ProductOrder
    {
        if (!$request->filled('customer_id')) {
            throw new \Exception('Please select customer');
        }

        $customer = Customer::findOrFail($request->customer_id);
        $customerAddress = CustomerAddress::where('customer_id', $customer->id)->first();

        $cachedHeader = $this->posCache->getWarehouseCustomer();
        $warehouseId = $request->input('warehouse_id')
            ?: ($cachedHeader['warehouse_id'] ?? (Auth::user()->warehouse_id ?? 1));
        $webId = $request->input('web_id')
            ?: ($cachedHeader['web_id'] ?? 0);

        // Fetch products from request json fallback to Redis cache or submitted form array
        $cartProducts = [];
        if ($request->filled('cart_items_json')) {
            $cartProducts = json_decode($request->cart_items_json, true) ?: [];
        }
        if (empty($cartProducts)) {
            $cartProducts = $this->posCache->getCartProducts();
        }
        if (empty($cartProducts) && $request->has('product_id') && is_array($request->product_id)) {
            foreach ($request->product_id as $idx => $pId) {
                if (empty($pId)) {
                    continue;
                }
                $netPrice = isset($request->net_price[$idx]) ? floatval($request->net_price[$idx]) : 0;
                $qty = 1;
                if (is_array($request->quantity) && isset($request->quantity[$idx])) {
                    $qty = floatval($request->quantity[$idx]);
                } elseif ($request->filled('quantity') && is_numeric($request->quantity)) {
                    $qty = floatval($request->quantity);
                }
                $cartProducts[] = [
                    'product_id'    => intval($pId),
                    'warehouse_id'  => intval($warehouseId),
                    'sale_price'    => $netPrice,
                    'price'         => $netPrice,
                    'sale_quantity' => $qty,
                    'quantity'      => $qty,
                ];
            }
        }

        if (empty($cartProducts)) {
            throw new \Exception('Please add minimum one items !!!');
        }

        $prepared = $this->prepareProducts($cartProducts, $customer->id, $warehouseId, $webId);
        $productItems = $prepared['productItems'];
        $totalQty = $prepared['totalQuantity'];
        $calculatedSubTotal = $prepared['subTotal'];

        // Validate stock same as OrderCreateService / admin/sales/new-store
        $this->validateStock($productItems, $warehouseId);

        $orderData = $this->prepareOrderData(
            $request,
            $customer,
            $customerAddress,
            $warehouseId,
            $webId,
            $totalQty,
            $calculatedSubTotal
        );

        $order = ProductOrder::create($orderData);
        $order->order_items()->createMany($productItems);

        // Save custom product code if provided
        foreach ($productItems as $item) {
            if (!empty($item['code'])) {
                ProductCode::updateOrCreate(
                    [
                        'customer_id' => $customer->id,
                        'product_id'  => $item['product_id'],
                    ],
                    [
                        'code' => $item['code'],
                    ]
                );
            }
        }

        // Handle customer payments
        $this->handlePayments($request, $order, $customer->id, $orderData['paid']);

        // Stock quantity adjustment & history create same as OrderCreateService / admin/sales/new-store
        $this->updateStockAndDispatchJobs($order->id, $productItems, $warehouseId);

        // Clear Redis POS cache & session
        $this->posCache->clearAll();
        session()->forget(['pos_product_list', 'coupon', 'pos_warehouse_customer']);

        return $order;
    }

    /**
     * Prepare product line items.
     */
    private function prepareProducts(array $cartProducts, int $customerId, $defaultWarehouseId, $webId = null): array
    {
        $productItems = [];
        $totalQuantity = 0;
        $subTotal = 0;

        foreach ($cartProducts as $product) {
            $productId = $product['product_id'];
            $dbProduct = Product::find($productId);
            if (!$dbProduct) {
                continue;
            }

            $whId = !empty($product['warehouse_id']) ? intval($product['warehouse_id']) : intval($defaultWarehouseId);
            $qty = floatval($product['sale_quantity'] ?? ($product['quantity'] ?? 0));
            if ($qty <= 0) {
                continue;
            }

            // Cart items posted as JSON from the POS front-end only carry
            // sale_price, so fall back to product_prices for the base prices.
            $priceRow = null;
            $hasItemPrices = array_key_exists('price', $product) || array_key_exists('price_2', $product);
            if (!$hasItemPrices) {
                $priceRow = ProductPrice::where('product_id', $productId)
                    ->where('warehouse_id', $whId)
                    ->first();
                if (!$priceRow && $whId == 1) {
                    $priceRow = ProductPrice::where('product_id', $productId)->first();
                }
            }

            $price  = $product['price']  ?? ($priceRow->price  ?? null);
            $price2 = $product['price_2'] ?? ($priceRow->price_2 ?? null);

            $salePrice = isset($product['sale_price'])
                ? floatval($product['sale_price'])
                : ($price !== null ? floatval($price) : 0);

            // unit_price is the base/list price for the warehouse + website:
            // warehouse 1 + web 2 => price_2, warehouse 1 + web 1 => price,
            // warehouse 2, 3, 4 => price_2.
            $unitPrice = $this->resolveUnitPrice($price, $price2, $whId, $webId);
            if ($unitPrice <= 0 && isset($product['unit_price'])) {
                $unitPrice = floatval($product['unit_price']);
            }

            if ($salePrice <= 0 && $unitPrice <= 0) {
                if (!$priceRow) {
                    $priceRow = ProductPrice::where('product_id', $productId)->where('warehouse_id', $whId)->first();
                    if (!$priceRow && $whId == 1) {
                        $priceRow = ProductPrice::where('product_id', $productId)->first();
                    }
                }
                $salePrice = $priceRow ? floatval($priceRow->price) : 0;
                if ($unitPrice <= 0) {
                    $unitPrice = $salePrice;
                }
            }
            $costPrice = floatval($product['cost_price'] ?? ($dbProduct->cost_price ?? 0));
            $lineTotal = $salePrice * $qty;

            $productItems[] = [
                'product_id'       => $productId,
                'warehouse_id'     => $whId,
                'customer_id'      => $customerId,
                'brand_id'         => $product['brand_id'] ?? $dbProduct->brand_id,
                'product_name'     => $product['name'] ?? ($product['product_name'] ?? $dbProduct->name),
                'product_sku'      => $product['sku'] ?? ($product['product_sku'] ?? $dbProduct->sku),
                'product_type'     => $product['product_type'] ?? ($dbProduct->product_type ?? 1),
                'cost_price'       => $costPrice,
                'product_size_id'  => $product['product_size_id'] ?? $dbProduct->product_size_id,
                'product_color_id' => $product['product_color_id'] ?? $dbProduct->product_color_id,
                'unit_price'       => $unitPrice,
                'price'            => $salePrice,
                'quantity'         => $qty,
                'sale_quantity'    => $qty,
                'total_amount'     => $lineTotal,
                'code'             => $product['code'] ?? null,
            ];

            $totalQuantity += $qty;
            $subTotal += $lineTotal;
        }

        return [
            'productItems'  => $productItems,
            'totalQuantity' => $totalQuantity,
            'subTotal'      => $subTotal,
        ];
    }

    /**
     * Validate stock availability for normal and combo products.
     * For warehouse 1 (online/central), validates against total stock across all warehouses.
     */
    private function validateStock(array $productItems, $defaultWarehouseId): void
    {
        $outOfStock = [];

        foreach ($productItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) {
                continue;
            }

            $warehouseId = $item['warehouse_id'] ?? $defaultWarehouseId;
            $reqQuantity = $item['quantity'];

            if ($warehouseId == 1) {
                if ($product->product_type == 3 || $product->isCombo()) {
                    $comboTotal = (float) \Illuminate\Support\Facades\DB::table('product_prices')
                        ->where('product_id', $item['product_id'])
                        ->whereNull('deleted_at')
                        ->sum('quantity');

                    if ($comboTotal >= $reqQuantity) {
                        $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                            ->whereNull('deleted_at')
                            ->get();

                        foreach ($comboProducts as $comboProduct) {
                            $componentTotal = (float) \Illuminate\Support\Facades\DB::table('product_prices')
                                ->where('product_id', $comboProduct->product_id)
                                ->whereNull('deleted_at')
                                ->sum('quantity');

                            $neededQty = $reqQuantity * ($comboProduct->offer_quantity ?? 1);
                            if ($neededQty > $componentTotal) {
                                $outOfStock[] = $comboProduct->product_id;
                            }
                        }
                    } else {
                        $outOfStock[] = $item['product_sku'] ?? $product->sku;
                    }
                } else {
                    $totalStock = (float) \Illuminate\Support\Facades\DB::table('product_prices')
                        ->where('product_id', $item['product_id'])
                        ->whereNull('deleted_at')
                        ->sum('quantity');

                    if ($reqQuantity > $totalStock) {
                        $outOfStock[] = $item['product_sku'] ?? $product->sku;
                    }
                }
            } else {
                if ($product->product_type == 3 || $product->isCombo()) {
                    $price = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $warehouseId)
                        ->whereNull('deleted_at')
                        ->first();

                    if ($price && $price->quantity >= $reqQuantity) {
                        $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                            ->whereNull('deleted_at')
                            ->get();

                        foreach ($comboProducts as $comboProduct) {
                            $comboStock = ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $warehouseId)
                                ->whereNull('deleted_at')
                                ->first();

                            $neededQty = $reqQuantity * ($comboProduct->offer_quantity ?? 1);
                            if ($comboStock && $neededQty > $comboStock->quantity) {
                                $outOfStock[] = $comboProduct->product_id;
                            }
                        }
                    } else {
                        $outOfStock[] = $item['product_sku'] ?? $product->sku;
                    }
                } else {
                    $price = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $warehouseId)
                        ->whereNull('deleted_at')
                        ->first();

                    if (!$price || $reqQuantity > $price->quantity) {
                        $outOfStock[] = $item['product_sku'] ?? $product->sku;
                    }
                }
            }
        }

        if (!empty($outOfStock)) {
            throw new \Exception('Out of stock: ' . implode(', ', array_unique($outOfStock)));
        }
    }

    /**
     * Prepare ProductOrder attributes array.
     */
    private function prepareOrderData(
        Request $request,
        Customer $customer,
        ?CustomerAddress $customerAddress,
        $warehouseId,
        $webId,
        $totalQty,
        $calculatedSubTotal
    ): array {
        $subTotal = $request->filled('sub_total_amount')
            ? floatval($request->sub_total_amount)
            : $calculatedSubTotal;

        $taxesValue = floatval($request->taxes_value ?: 0);
        $shipping = floatval($request->shipping ?: ($request->shipping_charge ?: 0));
        if (in_array($warehouseId, [2, 3]) || $warehouseId != 1) {
            $shipping = 0;
        }
        $orderDiscount = floatval($request->ord_discount ?: ($request->order_discount ?: 0));
        $couponDiscount = floatval($request->coupon_discount ?: 0);

        $total = $subTotal + $taxesValue + $shipping;
        $grandTotal = $total - $orderDiscount - $couponDiscount;

        $totalPaid = 0;
        if ($request->has('amount') && is_array($request->amount)) {
            $totalPaid = array_sum(array_map('floatval', $request->amount));
        } elseif ($request->filled('total_payment')) {
            $totalPaid = floatval($request->total_payment);
        }

        // The paying amount must never exceed the total payable amount.
        // 0.009 tolerance absorbs floating point rounding on cents.
        if ($grandTotal >= 0 && $totalPaid - $grandTotal > 0.009) {
            throw new \Exception('Paying amount cannot be greater than the total amount.');
        }

        $due = max(0, $grandTotal - $totalPaid);

        if ($totalPaid >= $grandTotal && $grandTotal >= 0) {
            $paymentStatus = 1; // Paid
        } elseif ($totalPaid > 0) {
            $paymentStatus = 2; // Partial
        } else {
            $paymentStatus = 0; // Due
        }

        $billerId = Auth::id() ?: ($request->biller ?: ($request->posbiller ?: 1));

        return [
            'customer_id' => $customer->id,
            'biller_id' => $billerId,
            'warehouse_id' => $warehouseId,
            'web_id' => $webId,
            'division_id' => $customerAddress->division_id ?? null,
            'district_id' => $customerAddress->district_id ?? null,
            'area_id' => $customerAddress->area_id ?? null,

            'billing_division_id' => $customerAddress->division_id ?? null,
            'billing_district_id' => $customerAddress->district_id ?? null,
            'billing_area_id' => $customerAddress->area_id ?? null,

            'customer_type' => 'register',
            'pos' => 1,

            'name' => $customer->name,
            'phone' => $customer->phone,
            'email' => $customer->email,
            'address' => $customerAddress->address ?? null,
            'company' => null,
            'coupon_discount' => $couponDiscount,
            'coupon_code' => $request->coupon_code,
            'coupon_type' => $request->coupon_type,

            'billing_name' => $customerAddress->name ?? $customer->name,
            'billing_phone' => $customerAddress->phone ?? $customer->phone,
            'billing_email' => $customerAddress->email ?? $customer->email,
            'billing_address' => $customerAddress->address ?? null,
            'billing_company' => null,

            'tax_rate_id' => $request->taxes,
            'taxes_value' => $taxesValue,

            'reference_no' => $request->reference_no,
            'total_qty' => $request->quantity1 ?: $totalQty,

            'total_amount' => $subTotal,
            'shipping_charge' => $shipping,
            'sub_total' => $subTotal,
            'order_discount' => $orderDiscount,
            'grand_total' => $grandTotal,

            'paid' => $totalPaid,
            'due' => $due,

            'order_status' => 1,
            'payment_term' => !empty($request->paid_by[0]) ? $request->paid_by[0] : 'Cash',
            'payment_status' => $paymentStatus,

            'order_date' => $request->order_date ?: date('Y-m-d'),
            'sale_note' => $request->sale_note,
            'staff_note' => $request->staff_note,
            'created_by' => Auth::id(),
            'trafic_source' => 'POS Sales',
        ];
    }

    /**
     * Handle Customer Payment records.
     */
    private function handlePayments(Request $request, ProductOrder $order, int $customerId, float $totalPaid): void
    {
        if ($request->has('amount') && is_array($request->amount)) {
            foreach ($request->amount as $key => $value) {
                $amount = floatval($value);
                if ($amount <= 0) {
                    continue;
                }

                CustomerPayment::create([
                    'customer_id'    => $customerId,
                    'sales_id'       => $order->id,
                    'amount'         => $amount,
                    'date'           => now(),
                    'paid_by'        => $request->paid_by[$key] ?? 'Cash',
                    'pcc_no'         => $request->pcc_no[$key] ?? null,
                    'pcc_holder'     => $request->pcc_holder[$key] ?? null,
                    'phone'          => $request->phone[$key] ?? null,
                    'cheque_no'      => $request->cheque_no[$key] ?? null,
                    'gift_card_no'   => $request->gift_card_no[$key] ?? null,
                    'mobile_banking' => $request->mobile_banking[$key] ?? null,
                    'note'           => $request->note[$key] ?? null,
                    'status'         => 1,
                ]);
            }
        } elseif ($totalPaid > 0) {
            CustomerPayment::create([
                'customer_id' => $customerId,
                'sales_id'    => $order->id,
                'amount'      => $totalPaid,
                'paid_by'     => $request->payment_term ?? 'Cash',
                'note'        => "Payment for POS Order #{$order->id}",
                'date'        => now(),
                'status'      => 1,
            ]);
        }
    }

    /**
     * Quantity adjustment and stock history creation.
     */
    private function updateStockAndDispatchJobs($orderId, array $productItems, $defaultWarehouseId): void
    {
        foreach ($productItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) {
                continue;
            }

            $warehouseId = $item['warehouse_id'] ?? $defaultWarehouseId;

            if ($warehouseId == 1) {
                $this->decrementStockWarehouseOne($orderId, $item, $product);
            } else {
                if ($product->isCombo()) {
                    $this->decrementComboStock($orderId, $item, $product, $warehouseId);
                } else {
                    $this->decrementStock($orderId, $item, $product, $warehouseId);
                }
            }
        }
    }

    /**
     * Decrement stock for warehouse 1 (total stock with priority across physical warehouses).
     */
    private function decrementStockWarehouseOne($orderId, array $item, Product $product): void
    {
        $qty = $item['quantity'] ?? ($item['sale_quantity'] ?? 0);

        try {
            $stockService = app(\InventoryCore\Services\InventoryService::class);
            if ($product->isCombo()) {
                $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                    ->whereNull('deleted_at')
                    ->get();

                foreach ($comboProducts as $comboItem) {
                    $offerQty = $comboItem->offer_quantity ?? 1;
                    $deductQty = $qty * $offerQty;
                    $stockService->decreaseWithPriority($orderId, $comboItem->product_id, $deductQty);
                }

                $comboPrice = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', 1)
                    ->whereNull('deleted_at')
                    ->first();
                if ($comboPrice) {
                    $comboPrice->decrement('quantity', $qty);
                }
            } else {
                $stockService->decreaseWithPriority($orderId, $item['product_id'], $qty);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('decreaseWithPriority fallback: ' . $e->getMessage());
            if ($product->isCombo()) {
                $this->decrementComboStock($orderId, $item, $product, 1);
            } else {
                $this->decrementStock($orderId, $item, $product, 1);
            }
        }
    }

    /**
     * Decrement standard product stock and log StockHistory.
     * Same implementation as OrderCreateService::decrementStock.
     */
    private function decrementStock($orderId, array $item, Product $product, $defaultWarehouseId): void
    {
        $warehouseId = $item['warehouse_id'] ?? $defaultWarehouseId;

        $oldPrice = ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $warehouseId)
            ->first();

        $price = ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $warehouseId)
            ->first();

        if (!$price || !$oldPrice) {
            return;
        }

        $price->quantity -= $item['quantity'];
        $price->save();

        $price = ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $warehouseId)
            ->first();

        $changeQty = $oldPrice->quantity - $price->quantity;

        $this->logStockHistory(
            $orderId,
            $product->sku ?? ($item['product_sku'] ?? ''),
            $item['product_id'],
            $warehouseId,
            $item['cost_price'] ?? ($product->cost_price ?? 0),
            0,
            $oldPrice->quantity,
            $price->quantity,
            $changeQty,
            null
        );
    }

    /**
     * Decrement combo product stock components and combo itself, and log StockHistory.
     * Same implementation as OrderCreateService::decrementComboStock.
     */
    private function decrementComboStock($orderId, array $item, Product $product, $defaultWarehouseId): void
    {
        $warehouseId = $item['warehouse_id'] ?? $defaultWarehouseId;

        $combo = ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $warehouseId)
            ->whereNull('deleted_at');

        $comboInfo = $combo->first();

        if ($comboInfo && $comboInfo->quantity >= $item['quantity']) {
            $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                ->whereNull('deleted_at')
                ->get();

            foreach ($comboProducts as $comboProduct) {
                $componentProduct = Product::find($comboProduct->product_id);
                if (!$componentProduct) {
                    continue;
                }

                $comboStock = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $warehouseId)
                    ->whereNull('deleted_at')
                    ->first();

                if (!$comboStock) {
                    continue;
                }

                $comboPrice = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $warehouseId)
                    ->whereNull('deleted_at');

                $comboPrice->decrement('quantity', $item['quantity']);

                $comboPrice = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $warehouseId)
                    ->whereNull('deleted_at')
                    ->first();

                $changeQty = $comboStock->quantity - $comboPrice->quantity;

                $this->logStockHistory(
                    $orderId,
                    $componentProduct->sku ?? '',
                    $comboProduct->product_id,
                    $warehouseId,
                    $item['cost_price'] ?? ($componentProduct->cost_price ?? 0),
                    0,
                    $comboStock->quantity,
                    $comboPrice->quantity,
                    $changeQty,
                    null
                );
            }

            $combo->decrement('quantity', $item['quantity']);
        }
    }

    /**
     * Log StockHistory record for sale action.
     * Same implementation as OrderCreateService::logStockHistory.
     */
    private function logStockHistory(
        $referenceId,
        $sku,
        $productId,
        $warehouseId,
        $costPrice,
        $oldCostPrice,
        $oldQty,
        $newQty,
        $changeQty,
        $note = null
    ): void {
        StockHistory::create([
            'reference_id'     => $referenceId,
            'reference_type'   => 'sale',
            'action'           => 'store',
            'sku'              => $sku,
            'product_id'       => $productId,
            'warehouse_id'     => $warehouseId,
            'cost_price'       => $costPrice,
            'old_cost_price'   => $oldCostPrice,
            'user_id'          => Auth::id(),
            'old_quantity'     => $oldQty,
            'current_quantity' => $newQty,
            'change_quantity'  => $changeQty,
            'note'             => $note ?? "Stock change for product #{$productId}",
        ]);
    }
}

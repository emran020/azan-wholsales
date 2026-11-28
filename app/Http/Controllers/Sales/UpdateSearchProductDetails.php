<?php

namespace App\Http\Controllers\Sales;

use App\Constants\WareHouseType;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCode;
use App\Models\ProductOrderItem;
use App\Models\PurchaseItem;
use App\Services\Sales\UpdateProductService;
use Illuminate\Http\Request;


class UpdateSearchProductDetails extends Controller
{
    /**
     * @var UpdateProductService
     */
    private $updateProductService;

    public function __invoke(Request $request, UpdateProductService $updateProductService)
    {
        $this->updateProductService = $updateProductService;
        $orderId = $request->input('orderId');
        $transferId = $request->input('transferId');
        $productId = $request->input('id');
        $customerId = $request->input('customerId');
        $warehouseId = $request->input('warehouse_id');
        $toWarehouseId = $request->input('to_warehouse_id');
        $webId = $request->input('web_id');
        $isReseller = $request->input('isReseller');
        $saleType = $request->input('saleType');
        $referenceNo = $request->input('reference_no');
        $productCode = null;
        if ($customerId) {
            $productCode = ProductCode::where('customer_id', $customerId)
                ->where('product_id', $productId)
                ->latest('id')
                ->value('code');
        }
        $code = $productCode ?? $request->input('code');

        if ($warehouseId == $toWarehouseId) {
            return back()->with('error', 'Warehouse id cannot be the same as to warehouse id!');
        }

        $headerInfo = [
            'warehouseId' => $warehouseId,
            'toWarehouseId' => $toWarehouseId,
            'webId' => $webId,
            'isReseller' => $isReseller,
            'referenceNo' => $referenceNo,
            'code' => $code,
            'customerId' => $customerId,
            'transferId' => $transferId,
        ];

        if ($saleType == 'create') {
            if(!($warehouseId)){
                return back()->with('error', 'Failed to update order status: ');
            }
        }

        $warehouses = [WareHouseType::AZAN_WHOLESALE, WareHouseType::EURASIA_SUPPLIES_WHOLESALE, WareHouseType::EURASIA_SUPPLIES];

        $product = Product::with(['brand', 'productSize', 'productColor', 'productPrice' => function ($query) use ($warehouseId) {
                                $query->where('warehouse_id', $warehouseId);
                            }, ])->findOrFail($productId);

        if ($saleType == 'transfer') {
            if (!in_array($product->product_type, [1, 4])) {
                return back()->with('error', 'Please select regular product type!');
            }
        }

        if ($product->productPrice->quantity <= 0) {
            return response()->json([
                'msg' => "Quantity not found!",
                'quantity' => 0,
            ]);
        }

        if($product->product_type != 3) {
            if ($product->wholesale_price <= 0) {
                return response()->json([
                    'msg' => "Please add wholesale price!",
                    'wholesale_price' => $product->wholesale_price,
                ]);
            }
        }

       $unitPrice = $product->productPrice->price_2;

       if (in_array($warehouseId, $warehouses) || $webId == WareHouseType::SA_WEB) {
           $unitPrice = $product->productPrice->price;
       }

        // Calculate price
        $salePrice = UpdateProductService::calculateSalePrice(
            $product,
            $isReseller,
            $webId
        );

        $unitDiscount = $unitPrice - $salePrice;

        $lastPurchase = PurchaseItem::where('product_id', $product->id)->latest('id')->first();
        $product->last_cost_price = $lastPurchase ? $lastPurchase->purchase_cost : $product->last_cost_price;

        $lastSellingPrice = null;
        if ($customerId) {
            $lastSellingPrice = ProductOrderItem::where('product_id', $product->id)
                ->where('customer_id', $customerId)
                ->latest('id')
                ->value('price');
        }

        $product->last_selling_price = $lastSellingPrice;

        $item = $this->updateProductService->buildCartItem(
            $customerId,
            $orderId,
            $transferId,
            $product,
            $unitPrice,
            $salePrice,
            $unitDiscount,
            $code
        );

        $cartResult = $this->updateProductService->saveToCart($item, $saleType, $headerInfo);
        if (is_array($cartResult)) {
            $cartResult['product_code'] = $productCode;
        }

        return response()->json($cartResult);
    }
}

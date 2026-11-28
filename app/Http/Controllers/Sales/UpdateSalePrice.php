<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Sales\UpdateProductService;

class UpdateSalePrice extends Controller
{

    public function __invoke(Request $request, UpdateProductService $updateCart)
    {
       $this->updateCart = $updateCart;
       $customerId = $request->get('customerId');
       $orderId = $request->get('orderId');
       $productId = $request->get('productId');
       $salePrice = $request->get('salePrice');
       $customerPrice = $request->get('customerPrice');
       $quantity = $request->get('quantity');
       $oldQty = $request->get('oldQty');
       $type = $request->get('type');
       $transferId = $request->get('transferId');
       $code = $request->has('code') ? $request->get('code') : null;

       return $this->updateCart->updateSalePrice($customerId, $orderId, $transferId, $productId, $salePrice, $customerPrice, $quantity, $oldQty, $type, $code);
    }

}

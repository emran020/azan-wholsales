<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Sales\UpdateProductService;

class RemoveProductFromCart extends Controller
{
    public UpdateProductService $updateCart;

    public function __invoke(Request $request, UpdateProductService $updateCart)
    {
       $this->updateCart = $updateCart;
       $orderId = $request->get('orderId');
       $productId = $request->get('productId');
       $customerId = $request->get('customerId');
       $transferId = $request->get('transferId');
       $type = $request->get('type');

       return $this->updateCart->productRemoveFromCart($customerId, $orderId, $transferId, $productId, $type);
    }

}

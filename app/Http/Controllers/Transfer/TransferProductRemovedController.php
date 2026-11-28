<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Sales\UpdateProductService;
use App\Services\Transfer\TransferCacheService;
use Illuminate\Http\Request;


class TransferProductRemovedController extends Controller
{
    public UpdateProductService $updateProductService;
    public function __invoke(Request $request, TransferCacheService $transferCacheService, UpdateProductService $updateProductService)
    {
        $this->updateProductService = $updateProductService;
        $orderId = $request->get('orderId');
        $productId = $request->get('productId');
        $customerId = $request->get('customerId');
        $type = $request->get('type');
        $transferId = $request->get('transferId');

        return $this->updateProductService->productRemoveFromCart($customerId, $orderId, $transferId, $productId, $type);
    }
}

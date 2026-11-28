<?php

namespace App\Http\Controllers\Sales\Refund;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Services\Sales\CustomerRefundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class CustomerRefundOrderDetailsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-refunds-create|returns-create|customer-refunds-list|returns-list');
    }

    /**
     * Handle the incoming request to fetch order financial calculations for refund modal.
     */
    public function __invoke(Request $request, $orderId, CustomerRefundService $refundService): JsonResponse
    {
        try {
            $order = ProductOrder::with(['customer', 'reseller', 'customer_refunds', 'product_returns'])->findOrFail($orderId);
            $hasExplicitParam = $request->has('with_delivery_charge');
            $withDeliveryCharge = $hasExplicitParam ? $request->boolean('with_delivery_charge') : false;
            $breakdown = $refundService->getRefundableBreakdown($order, $withDeliveryCharge);

            if (!$hasExplicitParam && !empty($breakdown['is_with_delivery_charge']) && ($breakdown['delivery_charge'] ?? 0) > 0) {
                $breakdown = $refundService->getRefundableBreakdown($order, true);
            }

            return response()->json([
                'status' => true,
                'data'   => $breakdown,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to load order refund calculations: ' . $e->getMessage(),
            ], 404);
        }
    }
}

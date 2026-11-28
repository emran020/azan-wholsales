<?php

namespace App\Http\Controllers\Sales\ExtraDeliveryCharge;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ExtraDeliveryChargeRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ExtraDeliveryChargeModalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:extra-delivery-charge');
    }

    /**
     * Handle the incoming request to render the extra delivery charge modal content.
     */
    public function __invoke(Request $request, $id = null, ExtraDeliveryChargeRepositoryInterface $repository): JsonResponse
    {
        try {
            $orderId = $request->id ?? $id;
            if ($orderId === 'salesId' || empty($orderId)) {
                $orderId = $request->id;
            }

            $order = $repository->findOrderWithDetails((int) $orderId);
            $previousShippingCharge = $repository->getPreviousShippingCharge($order);
            $history = $repository->findByOrderId((int) $orderId);

            $view = view('admin.pages.sales.extra_delivery_charge._modal_content', compact(
                'order',
                'previousShippingCharge',
                'history'
            ))->render();

            return response()->json([
                'status' => true,
                'html'   => $view,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to load extra delivery charge modal: ' . $e->getMessage(),
            ], 404);
        }
    }
}


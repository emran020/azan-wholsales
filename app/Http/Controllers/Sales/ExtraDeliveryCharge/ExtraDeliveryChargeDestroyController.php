<?php

namespace App\Http\Controllers\Sales\ExtraDeliveryCharge;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ExtraDeliveryChargeRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ExtraDeliveryChargeDestroyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:extra-delivery-charge');
    }

    /**
     * Handle deleting an extra delivery charge.
     */
    public function __invoke(int $id, Request $request, ExtraDeliveryChargeRepositoryInterface $repository): JsonResponse
    {
        try {
            $charge = $repository->findOrFail($id);
            $orderId = $charge->order_id;
            $order = $repository->deleteAndUpdateOrder($charge);

            session()->flash('success', 'Extra delivery charge deleted and order updated successfully.');

            return response()->json([
                'status'  => true,
                'message' => 'Extra delivery charge deleted and order updated successfully.',
                'data'    => [
                    'charge'          => null,
                    'order_id'        => $orderId,
                    'shipping_charge' => $order->shipping_charge,
                    'grand_total'     => $order->grand_total,
                    'due'             => $order->due,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete extra delivery charge: ' . $e->getMessage(),
            ], 500);
        }
    }
}


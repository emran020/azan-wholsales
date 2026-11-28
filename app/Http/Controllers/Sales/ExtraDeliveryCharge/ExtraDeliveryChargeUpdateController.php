<?php

namespace App\Http\Controllers\Sales\ExtraDeliveryCharge;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ExtraDeliveryChargeRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ExtraDeliveryChargeUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:extra-delivery-charge');
    }

    /**
     * Handle updating an existing extra delivery charge.
     */
    public function __invoke(int $id, Request $request, ExtraDeliveryChargeRepositoryInterface $repository): JsonResponse
    {
        $validated = $request->validate([
            'extra_shipping_charge' => 'required|numeric|min:0.01',
            'reason'                => 'nullable|string|max:1000',
        ]);

        try {
            $charge = $repository->findOrFail($id);
            $updatedCharge = $repository->updateAndUpdateOrder($charge, $validated);
            $order = $repository->findOrderWithDetails($updatedCharge->order_id);

            session()->flash('success', 'Extra delivery charge updated and order updated successfully.');

            return response()->json([
                'status'  => true,
                'message' => 'Extra delivery charge updated and order updated successfully.',
                'data'    => [
                    'charge'          => $updatedCharge,
                    'shipping_charge' => $order->shipping_charge,
                    'grand_total'     => $order->grand_total,
                    'due'             => $order->due,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update extra delivery charge: ' . $e->getMessage(),
            ], 500);
        }
    }
}


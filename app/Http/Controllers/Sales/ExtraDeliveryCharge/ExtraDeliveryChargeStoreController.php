<?php

namespace App\Http\Controllers\Sales\ExtraDeliveryCharge;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ExtraDeliveryChargeRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExtraDeliveryChargeStoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:extra-delivery-charge');
    }

    /**
     * Handle storing a new extra delivery charge.
     */
    public function __invoke(Request $request, ExtraDeliveryChargeRepositoryInterface $repository): JsonResponse
    {
        $validated = $request->validate([
            'order_id'              => 'required|exists:product_orders,id',
            'reseller_id'           => 'nullable|exists:resellers,id',
            'reseller_store_id'     => 'nullable|exists:reseller_stores,id',
            'old_shipping_charge'   => 'required|numeric|min:0',
            'extra_shipping_charge' => 'required|numeric|min:0.01',
            'total_shipping_charge' => 'required|numeric|min:0',
            'reason'                => 'nullable|string|max:1000',
        ]);

        try {
            $order = $repository->findOrderWithDetails((int) $validated['order_id']);

            $validated['reseller_id'] = $order->reseller_id;
            $validated['reseller_store_id'] = $order->reseller_store_id;
            $validated['created_by'] = auth()->id();
            $validated['total_shipping_charge'] = round((float) $validated['old_shipping_charge'] + (float) $validated['extra_shipping_charge'], 2);

            $charge = $repository->createAndUpdateOrder($order, $validated);

            session()->flash('success', 'Extra delivery charge added and order updated successfully.');

            return response()->json([
                'status'  => true,
                'message' => 'Extra delivery charge added and order updated successfully.',
                'data'    => [
                    'charge'          => $charge,
                    'shipping_charge' => $order->shipping_charge,
                    'grand_total'     => $order->grand_total,
                    'due'             => $order->due,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to save extra delivery charge: ' . $e->getMessage(),
            ], 500);
        }
    }
}


<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Services\Purchase\PurchaseReturnService;
use Illuminate\Http\Request;

class StorePurchaseReturnController extends Controller
{
    public function __invoke(Request $request, PurchaseReturnService $service)
    {
        $validated = $request->validate([
            'delete_check'          => 'required|array',
            'product_id'            => 'required|array',
            'purchase_return_date'  => 'required|date',
            'biller_id'             => 'required|integer',
            'quantity'              => 'required|array',
            'quantity.*'            => 'numeric|min:1',

            'purchase_cost'         => 'required|array',
            'purchase_cost.*'       => 'numeric|min:0',

            'previous_average_cost' => 'nullable|array',
            'previous_average_cost.*' => 'numeric|min:0',

            'expire_date'           => 'nullable|array',
            'expire_date.*'         => 'nullable|date',

            'purchase_date'         => 'nullable|array',
            'purchase_date.*'       => 'nullable|date',

            'amount'        => 'nullable|array',
            'amount.*'      => 'numeric|min:0',
            'payment_id'    => 'nullable|array',
            'payment_id.*'  => 'integer',
            'note'          => 'nullable|string|max:255',
            'reference_no'  => 'nullable|string|max:191',
            'purchase_return_note' => 'nullable|string',
        ]);

        try {
            $service->processReturn($validated, $request);
            return redirect()->route('admin.purchase.index')
                ->with('success', 'Purchase return successfully processed!');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}

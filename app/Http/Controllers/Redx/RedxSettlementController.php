<?php

namespace App\Http\Controllers\Redx;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Models\RedxSettlement;
use Illuminate\Http\Request;

class RedxSettlementController extends Controller
{
    /**
     * Handle the incoming request.
     */

    public function __construct()
    {
        $this->middleware('permission:redx-settlement', ['only' => ['index', 'create', 'store', 'show']]);
    }

    public function index(Request $request)
    {
        $per_page = $request->get('per_page') ?: 20;
        $keyword = $request->get('keyword');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        $query = RedxSettlement::with('created_by_user')->orderBy('id', 'desc');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'like', "%{$keyword}%")
                  ->orWhereHas('items.product_order', function ($subQ) use ($keyword) {
                      $subQ->where('id', 'like', "%{$keyword}%")
                           ->orWhere('reference_no', 'like', "%{$keyword}%")
                           ->orWhere('name', 'like', "%{$keyword}%")
                           ->orWhere('sale_status', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($start_date) {
            $query->whereDate('created_at', '>=', $start_date);
        }
        if ($end_date) {
            $query->whereDate('created_at', '<=', $end_date);
        }

        $settlements = $query->paginate($per_page)->appends($request->all());

        return view('admin.pages.redx.settlements.index', compact('settlements', 'per_page', 'keyword', 'start_date', 'end_date'));
    }

    public function create(Request $request)
    {
        $per_page = $request->get('per_page') ?: 20;
        $keyword = $request->get('keyword');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        $query = ProductOrder::with(['customer', 'order_items'])
            ->where('redx_status', 1)
            ->where('is_redx_settled', false)
            ->orderBy('id', 'desc');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'like', "%{$keyword}%")
                  ->orWhere('reference_no', 'like', "%{$keyword}%")
                  ->orWhere('name', 'like', "%{$keyword}%")
                  ->orWhere('sale_status', 'like', "%{$keyword}%");
            });
        }

        if ($start_date) {
            $query->whereDate('order_date', '>=', $start_date);
        }
        if ($end_date) {
            $query->whereDate('order_date', '<=', $end_date);
        }

        $orders = $query->paginate($per_page)->appends($request->all());

        return view('admin.pages.redx.index', compact('orders', 'per_page', 'keyword', 'start_date', 'end_date'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:product_orders,id',
            'delivery_charge' => 'array',
            'redx_delivery_charge' => 'array',
            'redx_collection_amount' => 'array',
        ]);

        $orders = ProductOrder::whereIn('id', $request->order_ids)->get();

        $total_amount = 0;
        $total_delivery = 0;
        $total_redx_delivery = 0;

        foreach ($orders as $order) {
            $collection_amount = $request->redx_collection_amount[$order->id] ?? $order->redx_collection_amount;
            $total_amount += $collection_amount;
            $total_delivery += $request->delivery_charge[$order->id] ?? $order->shipping_charge;
            $total_redx_delivery += $request->redx_delivery_charge[$order->id] ?? $order->redx_delivery_charge;
        }

        $settlement = \App\Models\RedxSettlement::create([
            'total_orders' => count($orders),
            'total_amount' => $total_amount,
            'total_delivery_charge' => $total_delivery,
            'total_redx_delivery_charge' => $total_redx_delivery,
            'created_by' => auth()->id(),
        ]);

        foreach ($orders as $order) {
            $collection_amount = $request->redx_collection_amount[$order->id] ?? $order->redx_collection_amount;
            $d_charge = $request->delivery_charge[$order->id] ?? $order->shipping_charge;
            $r_charge = $request->redx_delivery_charge[$order->id] ?? $order->redx_delivery_charge;

            \App\Models\RedxSettlementItem::create([
                'redx_settlement_id' => $settlement->id,
                'product_order_id' => $order->id,
                'amount' => $collection_amount,
                'delivery_charge' => $d_charge,
                'redx_delivery_charge' => $r_charge,
            ]);

            // Make payment
            if ($collection_amount > 0) {
                \App\Models\CustomerPayment::create([
                    'customer_id' => $order->customer_id,
                    'sales_id' => $order->id,
                    'amount' => $collection_amount,
                    'date' => now()->format('Y-m-d'),
                    'paid_by' => 'Other',
                    'note' => 'RedX Settlement',
                    'status' => 1,
                ]);
            }

            $order->update([
                'is_redx_settled' => true,
                'redx_collection_amount' => $collection_amount,
                'redx_delivery_charge' => $r_charge,
                'shipping_charge' => $d_charge,
                'order_status' => 5, // or 5 if integer
                'payment_status' => 1, // or 1 if integer
            ]);
        }

        return redirect()->route('admin.sales.redx-settlement.index')->withSuccess('Settlement created successfully.');
    }

    public function show($id)
    {
        $settlement = \App\Models\RedxSettlement::with(['items.product_order.area', 'items.product_order.district'])->findOrFail($id);
        $html = view('admin.pages.redx.settlements.modal_details', compact('settlement'))->render();
        return response()->json(['html' => $html]);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Jobs\WholesalerRouting\ProcessOrderRoutingJob;
use App\Models\WholesalerRouting\RoutedOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoutedOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $orders = RoutedOrder::query()
            ->with(['reseller:id,name', 'routings.wholesaler:id,name'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('reseller_order_id', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.pages.wholesaler-routing.orders.index', compact('orders', 'status', 'search'));
    }

    public function show(RoutedOrder $order): View
    {
        $order->load([
            'reseller:id,name,phone,email,split_allowed,max_slippage_percent',
            'items.masterProduct:id,master_sku,title',
            'routings.wholesaler:id,name,slug',
            'routings.wholesalerProduct:id,wholesaler_sku',
        ]);

        return view('admin.pages.wholesaler-routing.orders.show', compact('order'));
    }

    public function retry(Request $request, RoutedOrder $order): RedirectResponse
    {
        $ignoreSlippage = $request->boolean('ignore_slippage', false);
        ProcessOrderRoutingJob::dispatch($order->id, $ignoreSlippage);

        return redirect()->route('admin.routing.orders.show', $order)
            ->with('success', $ignoreSlippage ? 'Slippage approved — order re-queued for routing.' : 'Order re-queued for routing.');
    }
}

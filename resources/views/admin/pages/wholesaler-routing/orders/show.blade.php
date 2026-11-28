@extends('admin.layouts.master')
@section('title', 'Routed Order Trace')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-sitemap"></i> Order Routing Lifecycle — {{ $order->reseller_order_id }}</h2>
            <div>
                @can('routed-order-manage')
                    @if ($order->status === 'REVIEW_REQUIRED')
                        <form method="POST" action="{{ route('admin.routing.orders.retry', $order) }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="ignore_slippage" value="1">
                            <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-check"></i> Approve Slippage &amp; Route</button>
                        </form>
                    @elseif (in_array($order->status, ['FAILED', 'PENDING', 'PARTIALLY_PLACED']))
                        <form method="POST" action="{{ route('admin.routing.orders.retry', $order) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-refresh"></i> Retry Routing</button>
                        </form>
                    @endif
                @endcan
                <a href="{{ route('admin.routing.orders.index') }}" class="btn btn-default btn-sm">Back</a>
            </div>
        </div>
        <div class="box-content">
            @include('admin.alert_message')
            <div class="row" style="margin-bottom:16px;">
                <div class="col-md-4"><strong>System UUID:</strong><br><code>{{ $order->id }}</code></div>
                <div class="col-md-3"><strong>Reseller:</strong><br>{{ $order->reseller?->name }}</div>
                <div class="col-md-2"><strong>Status:</strong><br><span class="label label-info">{{ $order->status }}</span></div>
                <div class="col-md-3"><strong>Tracking:</strong><br>{{ $order->tracking_number ?: '—' }} {{ $order->carrier ? "({$order->carrier})" : '' }}</div>
            </div>
            @if ($order->failure_reason)
                <div class="alert alert-warning"><strong>Routing Note:</strong> {{ $order->failure_reason }}</div>
            @endif

            <h4>Order Line Items</h4>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Master SKU</th>
                        <th>Title</th>
                        <th>Requested</th>
                        <th>Fulfilled</th>
                        <th>Quoted Cost</th>
                        <th>Reseller Price</th>
                        <th>Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td><span class="dash-code-pill">{{ $item->master_sku }}</span></td>
                            <td>{{ $item->masterProduct?->title }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center"><strong>{{ $item->fulfilled_quantity }}</strong></td>
                            <td class="text-right">{{ number_format((float) $item->quoted_wholesale_price, 2) }}</td>
                            <td class="text-right">{{ number_format((float) $item->unit_reseller_price, 2) }}</td>
                            <td class="text-right"><strong>{{ number_format((float) $item->line_total, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4>Wholesaler Routing Attempts &amp; Failover Trail</h4>
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>Attempt #</th>
                        <th>Wholesaler</th>
                        <th>SKU</th>
                        <th>Qty</th>
                        <th>Unit Cost</th>
                        <th>Wholesaler Order ID</th>
                        <th>Latency</th>
                        <th>Status / Error</th>
                        <th>Payload</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->routings as $r)
                        <tr>
                            <td class="text-center"><strong>#{{ $r->attempt_number }}</strong></td>
                            <td>{{ $r->wholesaler?->name }}</td>
                            <td><code>{{ $r->wholesalerProduct?->wholesaler_sku }}</code></td>
                            <td class="text-center">{{ $r->allocated_quantity }}</td>
                            <td class="text-right">{{ number_format((float) $r->actual_unit_cost, 2) }}</td>
                            <td><code>{{ $r->wholesaler_order_id ?: '—' }}</code></td>
                            <td class="text-center">{{ $r->latency_ms }} ms</td>
                            <td class="text-center">
                                <span class="label {{ $r->status === 'SUCCESS' ? 'label-success' : 'label-danger' }}">{{ $r->status }}</span>
                                @if ($r->error_code)
                                    <br><small class="text-danger">{{ $r->error_code }}</small>
                                @endif
                            </td>
                            <td><pre style="max-width:300px;max-height:110px;overflow:auto;font-size:11px;margin:0;">{{ json_encode($r->response_payload, JSON_PRETTY_PRINT) }}</pre></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center">No routing attempts recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

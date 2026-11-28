@extends('admin.layouts.master')
@section('title', 'Smart Order Routing Dashboard')
@section('content')
    <div class="dash-hero">
        <div>
            <h1 class="dash-hero-title">Multi-Wholesaler Aggregation &amp; Smart Order Routing</h1>
            <p class="dash-hero-sub">Live supplier health, aggregated Master SKU inventory, and automated reseller routing engine for satronga.com.</p>
        </div>
        <div class="dash-hero-meta">
            <span class="dash-meta-pill"><i class="fa fa-check-circle"></i> 24h Success: {{ $metrics['success_rate_24h'] }}%</span>
            <span class="dash-meta-pill"><i class="fa fa-bolt"></i> Avg Latency: {{ $metrics['avg_latency_ms'] }} ms</span>
            <a href="{{ route('admin.routing.wholesalers.index') }}" class="dash-hero-cta"><i class="fa fa-plug"></i> Manage Wholesalers</a>
        </div>
    </div>

    @include('admin.alert_message')

    <div class="dash-kpi-grid">
        <div class="kpi-card kpi-indigo">
            <div class="kpi-top">
                <div>
                    <p class="kpi-label">Active Wholesalers</p>
                    <h2 class="kpi-value">{{ number_format($metrics['active_wholesalers']) }}</h2>
                </div>
                <span class="kpi-icon"><i class="fa fa-truck"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Connected supply nodes</span>
                <a href="{{ route('admin.routing.wholesalers.index') }}">View <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="kpi-card kpi-emerald">
            <div class="kpi-top">
                <div>
                    <p class="kpi-label">Master SKUs / Stock</p>
                    <h2 class="kpi-value">{{ number_format($metrics['master_skus']) }} <small style="font-size:13px;color:#64748b;">({{ number_format($metrics['total_aggregated_stock']) }} qty)</small></h2>
                </div>
                <span class="kpi-icon"><i class="fa fa-cubes"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Pending Dedup: {{ $metrics['pending_dedup'] }}</span>
                <a href="{{ route('admin.routing.catalog.index') }}">Catalog <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="kpi-card kpi-violet">
            <div class="kpi-top">
                <div>
                    <p class="kpi-label">Routed Orders</p>
                    <h2 class="kpi-value">{{ number_format($metrics['routed_orders_total']) }}</h2>
                </div>
                <span class="kpi-icon"><i class="fa fa-random"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Failed: {{ $metrics['failed_orders'] }}</span>
                <a href="{{ route('admin.routing.orders.index') }}">Orders <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="kpi-card kpi-amber">
            <div class="kpi-top">
                <div>
                    <p class="kpi-label">Slippage / Review Hold</p>
                    <h2 class="kpi-value">{{ number_format($metrics['review_required_orders']) }}</h2>
                </div>
                <span class="kpi-icon"><i class="fa fa-exclamation-triangle"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Awaiting manual approval</span>
                <a href="{{ route('admin.routing.orders.index', ['status' => 'REVIEW_REQUIRED']) }}">Review <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa fa-heartbeat"></i> Wholesaler Health &amp; Priority</h2>
                </div>
                <div class="box-content">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th>Wholesaler</th>
                                    <th>Driver</th>
                                    <th>SKUs</th>
                                    <th>Priority</th>
                                    <th>Health</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($wholesalers as $w)
                                    <tr>
                                        <td><strong>{{ $w->name }}</strong></td>
                                        <td><span class="dash-code-pill">{{ $w->adapter_driver }}</span></td>
                                        <td class="text-center">{{ $w->wholesaler_products_count }}</td>
                                        <td class="text-center">{{ $w->priority_score }}</td>
                                        <td class="text-center">
                                            <span class="label {{ $w->health_score >= 90 ? 'label-success' : ($w->health_score >= 70 ? 'label-warning' : 'label-danger') }}">
                                                {{ number_format((float) $w->health_score, 1) }}%
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="label {{ $w->status === 'ACTIVE' ? 'label-success' : 'label-danger' }}">{{ $w->status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">No wholesalers configured yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa fa-list-alt"></i> Recent Routed Orders</h2>
                </div>
                <div class="box-content">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th>Reseller Order</th>
                                    <th>Reseller</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td><span class="dash-code-pill">{{ $order->reseller_order_id }}</span></td>
                                        <td>{{ $order->reseller?->name ?? '—' }}</td>
                                        <td class="text-right"><strong>{{ number_format((float) $order->total_amount, 2) }}</strong></td>
                                        <td class="text-center">
                                            <span class="label {{ in_array($order->status, ['PLACED','DELIVERED','DISPATCHED']) ? 'label-success' : ($order->status === 'FAILED' ? 'label-danger' : 'label-warning') }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.routing.orders.show', $order) }}" class="btn btn-xs btn-primary">Trace</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">No routed orders yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

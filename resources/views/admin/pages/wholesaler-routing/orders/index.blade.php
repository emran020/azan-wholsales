@extends('admin.layouts.master')
@section('title', 'Routed Reseller Orders')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-random"></i> Routed Reseller Orders</h2>
            <form method="GET" class="form-inline">
                <select name="status" class="form-control input-sm">
                    <option value="">All Statuses</option>
                    @foreach (['PENDING','ROUTING','REVIEW_REQUIRED','PLACED','PARTIALLY_PLACED','DISPATCHED','DELIVERED','FAILED','CANCELLED'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ $search }}" class="form-control input-sm" placeholder="Order ID / Tracking...">
                <button class="btn btn-primary btn-sm" type="submit">Filter</button>
            </form>
        </div>
        <div class="box-content">
            @include('admin.alert_message')
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Created</th>
                            <th>Reseller Order ID</th>
                            <th>Reseller</th>
                            <th>Charge / Cost</th>
                            <th>Attempts</th>
                            <th>Split</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $order->created_at }}</td>
                                <td>
                                    <span class="dash-code-pill">{{ $order->reseller_order_id }}</span><br>
                                    <small class="text-muted">{{ $order->id }}</small>
                                </td>
                                <td><strong>{{ $order->reseller?->name ?? '—' }}</strong></td>
                                <td class="text-right">
                                    <strong>{{ number_format((float) $order->total_amount, 2) }}</strong><br>
                                    <small class="text-muted">Cost: {{ number_format((float) $order->total_wholesale_cost, 2) }}</small>
                                </td>
                                <td class="text-center">{{ $order->routings->count() }}</td>
                                <td class="text-center">{!! $order->is_split ? '<span class="label label-info">SPLIT</span>' : '—' !!}</td>
                                <td class="text-center">
                                    <span class="label {{ in_array($order->status, ['PLACED','DISPATCHED','DELIVERED']) ? 'label-success' : ($order->status === 'FAILED' ? 'label-danger' : 'label-warning') }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.routing.orders.show', $order) }}" class="btn btn-xs btn-primary">Inspect</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">No routed orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        </div>
    </div>
@endsection

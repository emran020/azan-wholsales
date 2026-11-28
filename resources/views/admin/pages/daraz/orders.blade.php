@extends('admin.layouts.master')
@section('title') Daraz Orders Sync @endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.daraz.settings') }}">Daraz Integration</a></li>
            <li class="active">Daraz Orders</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="height:auto; min-height:56px; display:flex; align-items:center; justify-content:space-between; padding:12px 20px; flex-wrap:wrap; gap:10px;">
        <div>
            <h2 style="float:none; margin:0; padding:0; font-size:18px; font-weight:700;"><i class="fa fa-shopping-cart" style="border:none; width:auto; height:auto; margin:0 6px 0 0; padding:0;"></i> Daraz Orders &rarr; Azan Panel</h2>
            <small class="text-muted">Orders polled from Daraz Seller Center and submitted idempotently to <code>POST /api/orders/store</code>.</small>
        </div>

        @can('daraz-manage')
        <form method="POST" action="{{ route('admin.daraz.orders.pull') }}"
              style="margin:0; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            @csrf
            <select name="minutes" class="form-control skip" style="width:160px; height:34px; padding:4px 10px;">
                <option value="30">Last 30 minutes</option>
                <option value="60" selected>Last 1 hour</option>
                <option value="360">Last 6 hours</option>
                <option value="1440">Last 24 hours</option>
            </select>
            <button type="submit" class="btn btn-primary" style="height:34px;"><i class="fa fa-download"></i> Pull Daraz Orders Now</button>
        </form>
        @endcan
    </div>

    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')
        @include('admin.pages.daraz._nav')

        <form method="GET" action="{{ route('admin.daraz.orders') }}"
              style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; margin-bottom:16px; display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap;">
            <div style="min-width:190px;">
                <label style="display:block; font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px;">Order Sync Status</label>
                <select name="status" class="form-control skip" style="width:100%; height:34px; padding:4px 10px;" onchange="this.form.submit()">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>
                    <option value="synced" {{ $status === 'synced' ? 'selected' : '' }}>Synced</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="height:34px; padding:0 16px;"><i class="fa fa-filter"></i> Filter</button>
                <a href="{{ route('admin.daraz.orders') }}" class="btn btn-default" style="height:34px; line-height:32px; padding:0 14px;">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" style="font-size:13px;">
                <thead>
                    <tr>
                        <th>Daraz Order ID</th>
                        <th>Customer</th>
                        <th>Daraz Status</th>
                        <th>Local Order ID / Invoice</th>
                        <th>Sync Status</th>
                        <th>Attempts / Time</th>
                        @can('daraz-manage')
                        <th style="width:90px;">Action</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                    <tr>
                        <td>
                            <code>{{ $o->daraz_order_id }}</code>
                            @if($o->daraz_order_number)
                                <br><small class="text-muted">#{{ $o->daraz_order_number }}</small>
                            @endif
                        </td>
                        <td>
                            {{ $o->customer_name ?? '-' }}
                            @if($o->customer_phone)
                                <br><small class="text-muted">{{ $o->customer_phone }}</small>
                            @endif
                        </td>
                        <td><span class="label label-info">{{ $o->daraz_status ?? '-' }}</span></td>
                        <td>
                            @if($o->local_order_id)
                                <strong>#{{ $o->local_order_id }}</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($o->sync_status === 'synced')
                                <span class="label label-success">Synced</span>
                            @elseif($o->sync_status === 'failed')
                                <span class="label label-danger">Failed</span>
                                @if($o->error_message)
                                    <br><small class="text-danger">{{ \Illuminate\Support\Str::limit($o->error_message, 80) }}</small>
                                @endif
                            @else
                                <span class="label label-warning">{{ ucfirst($o->sync_status) }}</span>
                            @endif
                        </td>
                        <td>
                            {{ number_format((float)$o->daraz_total_amount, 2) }}<br>
                            <small class="text-muted">{{ $o->synced_at ? $o->synced_at->format('Y-m-d H:i') : $o->created_at->format('Y-m-d H:i') }}</small>
                        </td>
                        @can('daraz-manage')
                        <td>
                            @if($o->sync_status !== 'synced')
                                <form method="POST" action="{{ route('admin.daraz.orders.retry', $o->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-xs"><i class="fa fa-repeat"></i> Retry</button>
                                </form>
                            @else
                                <span class="text-success"><i class="fa fa-check"></i></span>
                            @endif
                        </td>
                        @endcan
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No Daraz orders synced yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
</div>
@endsection

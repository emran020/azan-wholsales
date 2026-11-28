@extends('admin.layouts.master')
@section('title', 'Wholesalers')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-truck"></i> Connected Wholesalers</h2>
            @can('wholesaler-create')
                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addWholesalerModal">
                    <i class="fa fa-plus"></i> Add Wholesaler
                </button>
            @endcan
        </div>
        <div class="box-content">
            @include('admin.alert_message')
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Name &amp; Slug</th>
                            <th>Adapter</th>
                            <th>API Endpoint / Warehouse</th>
                            <th>Priority</th>
                            <th>Health</th>
                            <th>Mapped SKUs</th>
                            <th>Last Synced</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wholesalers as $w)
                            <tr>
                                <td>
                                    <strong>{{ $w->name }}</strong><br>
                                    <span class="dash-code-pill">{{ $w->slug }}</span>
                                </td>
                                <td><span class="label label-info">{{ $w->adapter_driver }}</span></td>
                                <td>
                                    @if ($w->adapter_driver === 'internal_warehouse')
                                        Warehouse: <strong>{{ $w->warehouse?->name ?? 'Default' }}</strong>
                                    @else
                                        <code>{{ $w->api_base_url ?: '—' }}</code><br>
                                        <small style="color:#64748b;">Webhook: <code>/api/internal/v1/webhooks/wholesaler/{{ $w->slug }}</code></small>
                                    @endif
                                </td>
                                <td class="text-center"><strong>{{ $w->priority_score }}</strong></td>
                                <td class="text-center">
                                    <span class="label {{ $w->health_score >= 90 ? 'label-success' : ($w->health_score >= 70 ? 'label-warning' : 'label-danger') }}">
                                        {{ number_format((float) $w->health_score, 1) }}%
                                    </span>
                                </td>
                                <td class="text-center">{{ number_format($w->wholesaler_products_count) }}</td>
                                <td class="text-center">{{ $w->last_synced_at ? $w->last_synced_at->diffForHumans() : 'Never' }}</td>
                                <td class="text-center">
                                    <span class="label {{ $w->status === 'ACTIVE' ? 'label-success' : 'label-danger' }}">{{ $w->status }}</span>
                                </td>
                                <td class="text-center">
                                    @can('wholesaler-sync')
                                        <form method="POST" action="{{ route('admin.routing.wholesalers.sync', $w) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-success"><i class="fa fa-refresh"></i> Sync</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center">No wholesalers configured yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addWholesalerModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.routing.wholesalers.store') }}">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Add Wholesaler Source</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Wholesaler Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Adapter Driver *</label>
                                <select name="adapter_driver" class="form-control" required>
                                    @foreach ($drivers as $driver)
                                        <option value="{{ $driver }}">{{ $driver }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Local Warehouse (for internal_warehouse driver)</label>
                                <select name="warehouse_id" class="form-control">
                                    <option value="">-- External API --</option>
                                    @foreach ($warehouses as $wh)
                                        <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>External API Base URL</label>
                                <input type="url" name="api_base_url" class="form-control" placeholder="https://api.supplier.com/v1">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>API Key (Encrypted)</label>
                                <input type="text" name="api_key" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>API Secret (Encrypted)</label>
                                <input type="password" name="api_secret" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Bearer Token (Encrypted)</label>
                                <input type="password" name="bearer_token" class="form-control">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Priority (1-100)</label>
                                <input type="number" name="priority_score" class="form-control" value="50" min="1" max="100" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Rate Limit / Min</label>
                                <input type="number" name="rate_limit_per_min" class="form-control" value="60" min="1" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Sync Interval (Min)</label>
                                <input type="number" name="sync_interval_minutes" class="form-control" value="15" min="0" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="ACTIVE">ACTIVE</option>
                                    <option value="INACTIVE">INACTIVE</option>
                                    <option value="SUSPENDED">SUSPENDED</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label style="margin-right:16px;"><input type="checkbox" name="supports_webhooks" value="1"> Supports Real-time Webhooks</label>
                                <label><input type="checkbox" name="supports_cancel" value="1"> Supports Auto-Cancel API</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Wholesaler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

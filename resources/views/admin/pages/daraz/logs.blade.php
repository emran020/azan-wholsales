@extends('admin.layouts.master')
@section('title') Daraz Sync Logs @endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.daraz.settings') }}">Daraz Integration</a></li>
            <li class="active">Sync Logs</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="padding:16px 20px;">
        <h2 style="margin:0; font-size:18px; font-weight:700;"><i class="fa fa-list-alt"></i> Daraz API Sync Audit Logs</h2>
    </div>
    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')
        @include('admin.pages.daraz._nav')

        <form method="GET" action="{{ route('admin.daraz.logs') }}"
              style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; margin-bottom:16px; display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap;">
            <div style="min-width:170px;">
                <label style="display:block; font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px;">Status</label>
                <select name="status" class="form-control skip" style="width:100%; height:34px; padding:4px 10px;" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="success" {{ $status === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div style="flex:1; min-width:200px; max-width:300px;">
                <label style="display:block; font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px;">Action</label>
                <input type="text" name="action" value="{{ $action }}" class="form-control" placeholder="e.g. stock_update, price_update" style="width:100%; height:34px;">
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-primary" style="height:34px; padding:0 16px;"><i class="fa fa-search"></i> Filter</button>
                <a href="{{ route('admin.daraz.logs') }}" class="btn btn-default" style="height:34px; line-height:32px; padding:0 14px;">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" style="font-size:12px;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Time</th>
                        <th>Action / Endpoint</th>
                        <th>Product ID</th>
                        <th>Status</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>{{ $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-' }}</td>
                        <td>
                            <strong>{{ $log->action }}</strong><br>
                            <code>{{ $log->endpoint }}</code>
                        </td>
                        <td>{{ $log->product_id ? ('#' . $log->product_id) : '-' }}</td>
                        <td>
                            <span class="label {{ $log->status === 'success' ? 'label-success' : 'label-danger' }}">
                                {{ $log->status }}
                            </span>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($log->message ?? 'OK', 120) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No sync logs recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->links() }}
    </div>
</div>
@endsection

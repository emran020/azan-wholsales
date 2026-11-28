@extends('admin.layouts.master')
@section('title', 'Reseller API Credentials & Margins')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-key"></i> Reseller API Access, Custom Margins &amp; Routing Rules</h2>
            <form method="GET" class="form-inline">
                <input type="text" name="search" value="{{ $search }}" class="form-control input-sm" placeholder="Name, Phone, API Key...">
                <button class="btn btn-primary btn-sm" type="submit">Search</button>
            </form>
        </div>
        <div class="box-content">
            @include('admin.alert_message')

            @if (session('generated_credentials'))
                @php($cred = session('generated_credentials'))
                <div class="alert alert-success">
                    <strong>New API Credentials Generated for {{ $cred['reseller_name'] }} (copy now — secret is hashed and won't be shown again):</strong><br>
                    <code>X-API-KEY: {{ $cred['api_key'] }}</code><br>
                    <code>X-API-SECRET: {{ $cred['api_secret'] }}</code><br>
                    <code>WEBHOOK_SECRET: {{ $cred['webhook_secret'] }}</code>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Reseller</th>
                            <th>API Key</th>
                            <th>Margin &amp; Routing Config</th>
                            <th>Credentials</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resellers as $r)
                            <tr>
                                <td>
                                    <strong>{{ $r->name }}</strong><br>
                                    <small>{{ $r->phone }}</small>
                                </td>
                                <td>
                                    @if ($r->api_key)
                                        <span class="dash-code-pill">{{ $r->api_key }}</span><br>
                                        <span class="label {{ $r->api_status === 'ACTIVE' ? 'label-success' : 'label-danger' }}">{{ $r->api_status }}</span>
                                    @else
                                        <span class="text-muted">Not issued</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.routing.reseller-api.update', $r) }}" class="form-inline" style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;">
                                        @csrf
                                        @method('PUT')
                                        <select name="margin_type" class="form-control input-sm">
                                            <option value="PERCENTAGE" {{ ($r->margin_type ?? 'PERCENTAGE') === 'PERCENTAGE' ? 'selected' : '' }}>%</option>
                                            <option value="FIXED" {{ $r->margin_type === 'FIXED' ? 'selected' : '' }}>Fixed</option>
                                        </select>
                                        <input type="number" step="0.01" name="margin_value" value="{{ $r->margin_value ?? 0 }}" class="form-control input-sm" style="width:82px;" title="Margin">
                                        <input type="number" step="0.1" name="max_slippage_percent" value="{{ $r->max_slippage_percent ?? 2.00 }}" class="form-control input-sm" style="width:70px;" title="Max Slippage %">
                                        <input type="number" name="price_lock_minutes" value="{{ $r->price_lock_minutes ?? 10 }}" class="form-control input-sm" style="width:65px;" title="Lock Mins">
                                        <input type="number" name="rate_limit_per_min" value="{{ $r->rate_limit_per_min ?? 120 }}" class="form-control input-sm" style="width:72px;" title="Req/Min">
                                        <input type="url" name="webhook_url" value="{{ $r->webhook_url }}" class="form-control input-sm" style="width:190px;" placeholder="Webhook URL">
                                        <label style="margin:0;"><input type="checkbox" name="split_allowed" value="1" {{ $r->split_allowed ? 'checked' : '' }}> Split</label>
                                        <select name="api_status" class="form-control input-sm">
                                            <option value="ACTIVE" {{ ($r->api_status ?? 'ACTIVE') === 'ACTIVE' ? 'selected' : '' }}>ACTIVE</option>
                                            <option value="BLOCKED" {{ $r->api_status === 'BLOCKED' ? 'selected' : '' }}>BLOCKED</option>
                                        </select>
                                        <button type="submit" class="btn btn-xs btn-primary">Save</button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('admin.routing.reseller-api.generate', $r) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-success">
                                            <i class="fa fa-key"></i> {{ $r->api_key ? 'Rotate Key' : 'Generate Key' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">No resellers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $resellers->links() }}
        </div>
    </div>
@endsection

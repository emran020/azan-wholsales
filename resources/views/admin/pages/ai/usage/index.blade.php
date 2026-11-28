@extends('admin.layouts.master')
@section('title') AI Usage & Cost @endsection

@section('content')
<div class="row"><div class="col-sm-12">
    <ul class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
        <li><a href="#">AI</a></li>
        <li class="active">Usage &amp; Cost</li>
    </ul>
</div></div>

<div class="box">
    <div class="box-header" style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">AI Usage &amp; Cost</h2>
            <small style="color:#718096;">Measured from every call, not estimated.</small>
        </div>
        <form method="GET" style="display:flex; gap:8px; align-items:center;">
            {{-- Changing the window must not drop the table's filters. --}}
            @foreach($filters as $key => $value)
                @if(filled($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
            @endforeach
            <select name="days" class="form-control" style="height:34px;" onchange="this.form.submit()">
                @foreach([7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days'] as $d => $label)
                    <option value="{{ $d }}" @selected($days === $d)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')

        {{-- Headline numbers --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:14px; margin-bottom:22px;">
            <div style="border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px;">
                <div style="font-size:12px; color:#718096;">Spend</div>
                <div style="font-size:24px; font-weight:700; color:#1f5c4a;">${{ number_format($total, 2) }}</div>
            </div>
            <div style="border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px;">
                <div style="font-size:12px; color:#718096;">Calls</div>
                <div style="font-size:24px; font-weight:700;">{{ number_format($byFeature->sum('calls')) }}</div>
            </div>
            <div style="border:1px solid {{ $cacheHitRate > 0.3 ? '#3f7d3a' : '#d9a63f' }}; border-radius:10px; padding:14px 16px;">
                <div style="font-size:12px; color:#718096;">Cache hit rate</div>
                <div style="font-size:24px; font-weight:700; color:{{ $cacheHitRate > 0.3 ? '#3f7d3a' : '#8a5d06' }};">
                    {{ number_format($cacheHitRate * 100, 1) }}%
                </div>
                @if($cacheHitRate <= 0.01)
                    <small style="color:#8a5d06;">Near zero — prompt caching is not working.</small>
                @endif
            </div>
        </div>

        {{-- Per feature --}}
        <h4 style="font-size:15px; font-weight:700;">By feature</h4>
        <table class="table table-bordered" style="margin-bottom:24px;">
            <thead style="background:#f8fafc;">
                <tr><th>Feature</th><th style="text-align:right;">Calls</th><th style="text-align:right;">Input tokens</th><th style="text-align:right;">Output tokens</th><th style="text-align:right;">Cost</th></tr>
            </thead>
            <tbody>
            @forelse($byFeature as $row)
                <tr>
                    <td><code>{{ $row->feature }}</code></td>
                    <td style="text-align:right;">{{ number_format($row->calls) }}</td>
                    <td style="text-align:right;">{{ number_format($row->input_tokens) }}</td>
                    <td style="text-align:right;">{{ number_format($row->output_tokens) }}</td>
                    <td style="text-align:right;">${{ number_format((float) $row->cost_usd, 4) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#718096;">No calls in this window.</td></tr>
            @endforelse
            </tbody>
        </table>

        {{-- Recent calls --}}
        <div style="display:flex; justify-content:space-between; align-items:baseline; flex-wrap:wrap; gap:8px;">
            <h4 style="font-size:15px; font-weight:700; margin-bottom:10px;">Recent calls</h4>
            <small style="color:#718096;">
                {{ number_format($recent->total()) }} {{ Str::plural('call', $recent->total()) }}
                @if($hasFilters) matching these filters @else in the last {{ $days }} days @endif
            </small>
        </div>

        {{-- Filters. Blank fields are simply left out of the query. --}}
        <form method="GET" id="ai-usage-filters" style="border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; margin-bottom:14px; background:#f8fafc;">
            <input type="hidden" name="days" value="{{ $days }}">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:10px;">
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">Search</label>
                    <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" style="height:34px;"
                           placeholder="feature, model, error, user, uuid…">
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">Feature</label>
                    <select name="feature" class="form-control" style="height:34px;">
                        <option value="">All features</option>
                        @foreach($options['features'] as $feature)
                            <option value="{{ $feature }}" @selected($filters['feature'] === $feature)>{{ $feature }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">Provider</label>
                    <select name="provider" class="form-control" style="height:34px;">
                        <option value="">All providers</option>
                        @foreach($options['providers'] as $provider)
                            <option value="{{ $provider }}" @selected($filters['provider'] === $provider)>{{ $provider }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">Model</label>
                    <select name="model" class="form-control" style="height:34px;">
                        <option value="">All models</option>
                        @foreach($options['models'] as $model)
                            <option value="{{ $model }}" @selected($filters['model'] === $model)>{{ $model }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">Status</label>
                    <select name="status" class="form-control" style="height:34px;">
                        <option value="">Any status</option>
                        @foreach($options['statuses'] as $status)
                            <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">User</label>
                    <select name="user_id" class="form-control" style="height:34px;">
                        <option value="">All users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected((string) $filters['user_id'] === (string) $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">From</label>
                    <input type="datetime-local" name="from" value="{{ $filters['from'] }}" class="form-control" style="height:34px;">
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">To</label>
                    <input type="datetime-local" name="to" value="{{ $filters['to'] }}" class="form-control" style="height:34px;">
                </div>
                <div>
                    <label style="font-size:11.5px; color:#718096; font-weight:600; margin-bottom:3px;">Per page</label>
                    <select name="per_page" class="form-control" style="height:34px;">
                        @foreach($perPageOptions as $size)
                            <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-top:12px; display:flex; gap:8px; align-items:center;">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                <a href="{{ route('admin.ai.usage.index', ['days' => $days]) }}" class="btn btn-default btn-sm">Reset</a>
                @if(! $filters['from'] && ! $filters['to'])
                    <small style="color:#718096;">Without a date range, this table shows the last {{ $days }} days.</small>
                @endif
            </div>
        </form>

        <div style="overflow-x:auto;">
        <table class="table table-bordered" style="min-width:1040px;">
            <thead style="background:#f8fafc;">
                <tr><th>When</th><th>Feature</th><th>Provider / model</th><th>User</th><th>Status</th><th style="text-align:right;">Tokens</th><th style="text-align:right;">Cost</th><th style="text-align:right;">Latency</th></tr>
            </thead>
            <tbody>
            @forelse($recent as $r)
                <tr>
                    <td title="{{ $r->created_at?->format('Y-m-d H:i:s') }}">
                        <small>{{ $r->created_at?->format('d M Y, h:i A') }}</small><br>
                        <small style="color:#718096;">{{ $r->created_at?->diffForHumans() }}</small>
                    </td>
                    <td><code style="font-size:11.5px;">{{ $r->feature }}</code></td>
                    <td><small>{{ $r->provider ?? '—' }} / {{ $r->model }}</small></td>
                    <td>
                        @if($r->user)
                            <small>{{ $r->user->name }}</small>
                        @else
                            <small style="color:#718096;">system</small>
                        @endif
                    </td>
                    <td>
                        <span class="label label-{{ $r->status === 'success' ? 'success' : ($r->status === 'refused' ? 'warning' : 'danger') }}">{{ $r->status }}</span>
                        @if($r->error_code)<br><small style="color:#b4341f;">{{ $r->error_code }}</small>@endif
                    </td>
                    <td style="text-align:right;"><small>{{ number_format($r->input_tokens + $r->output_tokens) }}</small></td>
                    <td style="text-align:right;"><small>${{ number_format((float) $r->cost_usd, 4) }}</small></td>
                    <td style="text-align:right;"><small>{{ $r->latency_ms }}ms</small></td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center; color:#718096;">
                    @if($hasFilters) No calls match these filters. @else No calls yet. @endif
                </td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        {{ $recent->links() }}
    </div>
</div>
@endsection

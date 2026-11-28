@extends('admin.layouts.master')
@section('title', 'API Traffic Logs')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-terminal"></i> Raw API Payload Logs (Logs DB)</h2>
            <form method="GET" class="form-inline">
                <select name="direction" class="form-control input-sm">
                    <option value="">All Directions</option>
                    <option value="INBOUND" {{ $direction === 'INBOUND' ? 'selected' : '' }}>INBOUND</option>
                    <option value="OUTBOUND" {{ $direction === 'OUTBOUND' ? 'selected' : '' }}>OUTBOUND</option>
                </select>
                <select name="channel" class="form-control input-sm">
                    <option value="">All Channels</option>
                    @foreach (['reseller_api','wholesaler_sync','wholesaler_order','wholesaler_webhook','reseller_webhook'] as $ch)
                        <option value="{{ $ch }}" {{ $channel === $ch ? 'selected' : '' }}>{{ $ch }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-control input-sm">
                    <option value="">All Status</option>
                    <option value="errors" {{ $status === 'errors' ? 'selected' : '' }}>Errors Only (4xx/5xx/Timeout)</option>
                </select>
                <button class="btn btn-primary btn-sm" type="submit">Filter</button>
            </form>
        </div>
        <div class="box-content">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Direction</th>
                            <th>Channel</th>
                            <th>Endpoint</th>
                            <th>HTTP</th>
                            <th>Latency</th>
                            <th>Request / Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at }}</td>
                                <td class="text-center"><span class="label {{ $log->direction === 'INBOUND' ? 'label-info' : 'label-warning' }}">{{ $log->direction }}</span></td>
                                <td><code>{{ $log->channel }}</code></td>
                                <td><strong>{{ $log->method }}</strong> <code>{{ $log->endpoint }}</code></td>
                                <td class="text-center">
                                    <span class="label {{ $log->status_code >= 200 && $log->status_code < 300 ? 'label-success' : 'label-danger' }}">
                                        {{ $log->status_code }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $log->execution_time_ms }} ms</td>
                                <td>
                                    <details>
                                        <summary style="cursor:pointer;">View Payloads</summary>
                                        <small><strong>Request:</strong></small>
                                        <pre style="max-height:140px;overflow:auto;font-size:11px;">{{ json_encode($log->request_payload, JSON_PRETTY_PRINT) }}</pre>
                                        <small><strong>Response:</strong></small>
                                        <pre style="max-height:140px;overflow:auto;font-size:11px;">{{ json_encode($log->response_payload, JSON_PRETTY_PRINT) }}</pre>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">No API logs recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $logs->links() }}
        </div>
    </div>
@endsection

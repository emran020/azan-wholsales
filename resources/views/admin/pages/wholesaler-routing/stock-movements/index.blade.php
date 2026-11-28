@extends('admin.layouts.master')
@section('title', 'Stock Movements Ledger')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-book"></i> Double-Entry Stock Movements Ledger</h2>
            <form method="GET" class="form-inline">
                <select name="type" class="form-control input-sm">
                    <option value="">All Types</option>
                    @foreach (['SYNC_IN', 'RESERVED', 'COMMITTED', 'RELEASED', 'AUDIT'] as $t)
                        <option value="{{ $t }}" {{ $type === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                <input type="text" name="reference" value="{{ $ref }}" class="form-control input-sm" placeholder="Reference ID...">
                <button class="btn btn-primary btn-sm" type="submit">Filter</button>
            </form>
        </div>
        <div class="box-content">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Master SKU &amp; Wholesaler</th>
                            <th>Type</th>
                            <th>Delta</th>
                            <th>Before &rarr; After</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $m)
                            <tr>
                                <td>{{ $m->created_at }}</td>
                                <td>
                                    <span class="dash-code-pill">{{ $m->wholesalerProduct?->masterProduct?->master_sku }}</span><br>
                                    <small>{{ $m->wholesalerProduct?->wholesaler?->name }} ({{ $m->wholesalerProduct?->wholesaler_sku }})</small>
                                </td>
                                <td class="text-center"><span class="label label-info">{{ $m->movement_type }}</span></td>
                                <td class="text-right"><strong>{{ $m->quantity > 0 ? '+'.$m->quantity : $m->quantity }}</strong></td>
                                <td class="text-center">{{ $m->before_stock }} &rarr; <strong>{{ $m->after_stock }}</strong></td>
                                <td><code>{{ $m->reference_id ?: '—' }}</code></td>
                                <td>{{ $m->notes }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">No stock movements recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $movements->links() }}
        </div>
    </div>
@endsection

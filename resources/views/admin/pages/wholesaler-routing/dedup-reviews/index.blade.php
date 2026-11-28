@extends('admin.layouts.master')
@section('title', 'Deduplication Review Queue')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-clone"></i> Product Deduplication Review Queue</h2>
            <form method="GET" class="form-inline">
                <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                    @foreach (['PENDING', 'LINKED', 'CREATED_NEW', 'REJECTED', 'ALL'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="box-content">
            @include('admin.alert_message')
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Wholesaler &amp; SKU</th>
                            <th>Incoming Product</th>
                            <th>Suggested Master SKU</th>
                            <th>Confidence</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reviews as $rev)
                            <tr>
                                <td>
                                    <strong>{{ $rev->wholesaler?->name }}</strong><br>
                                    <span class="dash-code-pill">{{ $rev->wholesaler_sku }}</span>
                                </td>
                                <td>
                                    <strong>{{ $rev->incoming_title }}</strong><br>
                                    <small>Price: {{ number_format((float) $rev->incoming_price, 2) }} | Stock: {{ $rev->incoming_stock }} | UPC: {{ $rev->incoming_upc_ean ?: '—' }}</small>
                                </td>
                                <td>
                                    @if ($rev->suggestedMasterProduct)
                                        <span class="dash-code-pill">{{ $rev->suggestedMasterProduct->master_sku }}</span><br>
                                        {{ $rev->suggestedMasterProduct->title }}
                                    @else
                                        <span class="text-muted">No suggestion</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="label label-info">{{ number_format((float) $rev->confidence_score, 1) }}%</span>
                                </td>
                                <td class="text-center"><span class="label label-warning">{{ $rev->status }}</span></td>
                                <td class="text-center">
                                    @if ($rev->status === 'PENDING')
                                        @if ($rev->suggested_master_product_id)
                                            <form method="POST" action="{{ route('admin.routing.dedup.resolve', $rev) }}" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="decision" value="link">
                                                <button class="btn btn-xs btn-success" type="submit">Link Match</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.routing.dedup.resolve', $rev) }}" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="decision" value="create_new">
                                            <button class="btn btn-xs btn-primary" type="submit">New Master SKU</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.routing.dedup.resolve', $rev) }}" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="decision" value="reject">
                                            <button class="btn btn-xs btn-danger" type="submit">Reject</button>
                                        </form>
                                    @else
                                        <span class="text-muted">Resolved</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No deduplication items found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $reviews->links() }}
        </div>
    </div>
@endsection

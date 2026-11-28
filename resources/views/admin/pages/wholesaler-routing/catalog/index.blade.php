@extends('admin.layouts.master')
@section('title', 'Master SKU Catalog')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa fa-cubes"></i> Master Product Catalog &amp; Aggregated Stock</h2>
            <form method="GET" class="form-inline">
                <input type="text" name="search" value="{{ $search }}" class="form-control input-sm" placeholder="Search Master SKU, Title, UPC...">
                <button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-search"></i> Search</button>
            </form>
        </div>
        <div class="box-content">
            @include('admin.alert_message')
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Master SKU</th>
                            <th>Product Title</th>
                            <th>UPC / EAN</th>
                            <th>Base Price</th>
                            <th>Combined Stock</th>
                            <th>Wholesaler Breakdown (Stock &amp; Cost)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $p)
                            <tr>
                                <td><span class="dash-code-pill">{{ $p->master_sku }}</span></td>
                                <td><strong>{{ $p->title }}</strong></td>
                                <td>{{ $p->upc_ean ?: '—' }}</td>
                                <td class="text-right"><strong>{{ number_format((float) $p->base_price, 2) }} {{ $p->currency }}</strong></td>
                                <td class="text-center">
                                    <span class="label {{ $p->total_available_stock > 0 ? 'label-success' : 'label-danger' }}">
                                        {{ number_format($p->total_available_stock) }}
                                    </span>
                                </td>
                                <td>
                                    @foreach ($p->wholesalerProducts as $wp)
                                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:4px 0;border-bottom:1px dashed #e2e8f0;">
                                            <span>
                                                <strong>{{ $wp->wholesaler?->name ?? 'Wholesaler' }}</strong>
                                                (<code>{{ $wp->wholesaler_sku }}</code>) —
                                                Qty: <strong>{{ $wp->current_stock }}</strong>
                                                @if ($wp->reserved_stock > 0)
                                                    <small class="text-warning">(Res: {{ $wp->reserved_stock }})</small>
                                                @endif
                                                &middot; Cost: <strong>{{ number_format((float) $wp->wholesale_price, 2) }}</strong>
                                            </span>
                                            @can('master-catalog-manage')
                                                <form method="POST" action="{{ route('admin.routing.catalog.audit-stock') }}" class="form-inline" style="display:inline-flex;gap:4px;">
                                                    @csrf
                                                    <input type="hidden" name="wholesaler_product_id" value="{{ $wp->id }}">
                                                    <input type="number" name="new_stock" value="{{ $wp->current_stock }}" min="0" class="form-control input-sm" style="width:72px;">
                                                    <input type="hidden" name="notes" value="Manual admin stock audit">
                                                    <button class="btn btn-xs btn-default" type="submit">Audit</button>
                                                </form>
                                            @endcan
                                        </div>
                                    @endforeach
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No Master SKUs yet. Add &amp; sync a wholesaler first.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $products->links() }}
        </div>
    </div>
@endsection

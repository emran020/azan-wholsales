@extends('admin.layouts.master')
@section('title') Daraz Products Sync @endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.daraz.settings') }}">Daraz Integration</a></li>
            <li class="active">Products Sync</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header"
        style="height:auto; min-height:56px; display:flex; align-items:center; justify-content:space-between; padding:12px 20px; flex-wrap:wrap; gap:10px;">
        <div>
            <h2 style="float:none; margin:0; padding:0; font-size:18px; font-weight:700;"><i class="fa fa-cubes"
                    style="border:none; width:auto; height:auto; margin:0 6px 0 0; padding:0;"></i> Eligible Products
                (<code>product_type = 1</code> &amp; <code>status_2 = 1</code>)</h2>
            <small class="text-muted">Active Price Adjustment:
                <strong>{{ number_format((float) $account->price_percentage, 2) }}%</strong> on <code>price_2</code>
                (MRP) &amp; <code>wholesale_price</code> (Offer / Sell)</small>
        </div>

        @can('daraz-manage')
            <form method="POST" action="{{ route('admin.daraz.products.import') }}"
                style="margin:0; display:flex; align-items:center; gap:8px; flex-wrap:wrap;"
                onsubmit="return confirm('Queue Daraz import for unmapped eligible products?');">
                @csrf
                <input type="number" name="limit" value="100" min="1" max="500" class="form-control"
                    style="width:85px; height:34px;" title="Max products per batch">
                <button type="submit" class="btn btn-success" style="height:34px;"><i class="fa fa-cloud-upload"></i> Import
                    Eligible Products to Daraz</button>
            </form>
        @endcan
    </div>

    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')
        @include('admin.pages.daraz._nav')

        <form method="GET" action="{{ route('admin.daraz.products') }}"
            style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; margin-bottom:16px; display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap;">
            <div style="flex:1; min-width:220px; max-width:340px;">
                <label style="display:block; font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px;">Search
                    Product</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control"
                    placeholder="Search by SKU or product name..." style="width:100%; height:34px;">
            </div>
            <div style="min-width:190px;">
                <label style="display:block; font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px;">Sync
                    Status</label>
                <select name="status" class="form-control skip" style="width:100%; height:34px; padding:4px 10px;"
                    onchange="this.form.submit()">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Eligible</option>
                    <option value="synced" {{ $status === 'synced' ? 'selected' : '' }}>Synced</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="unmapped" {{ $status === 'unmapped' ? 'selected' : '' }}>Not Imported Yet</option>
                </select>
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-primary" style="height:34px; padding:0 16px;">
                    <i class="fa fa-search"></i> Filter
                </button>
                <a href="{{ route('admin.daraz.products') }}" class="btn btn-default"
                    style="height:34px; line-height:32px; padding:0 14px;">
                    <i class="fa fa-times"></i> Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" style="font-size:13px;">
                <thead>
                    <tr>
                        <th>ID / SKU</th>
                        <th>Product Name</th>
                        <th>Categories</th>
                        <th class="text-right">Local <code>price_2</code> / <code>wholesale</code></th>
                        <th class="text-right">Daraz MRP / Sell ({{ $account->price_percentage }}%)</th>
                        <th class="text-center">Total Qty (All WH)</th>
                        <th>Daraz Status</th>
                        @can('daraz-manage')
                            <th style="width:170px;">Actions</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    @php
                        $calc = $productSyncService->calculatePrices((float) ($p->price_2 ?? 0), (float) ($p->wholesale_price ?? 0), (float) $account->price_percentage);
                    @endphp
                    <tr>
                        <td>
                            <strong>#{{ $p->id }}</strong><br>
                            <code>{{ $p->sku }}</code>
                        </td>
                        <td>
                            <a href="javascript:void(0)" class="daraz-open-product-modal" data-product-id="{{ $p->id }}"
                                style="color:#2b6cb0; font-weight:600; text-decoration:none;"
                                title="View Product Details">
                                {{ \Illuminate\Support\Str::limit($p->name, 60) }}
                            </a>
                            @if($p->daraz_item_id)
                                <br><small class="text-muted">Daraz Item: <code>{{ $p->daraz_item_id }}</code></small>
                            @endif
                        </td>
                        <td>
                            @php($cats = $productCategories->get($p->id, collect()))
                            @forelse($cats as $cat)
                                @if(!empty($cat->daraz_category_id))
                                    <span class="label label-success" style="display:inline-block; margin:1px 2px;"
                                        title="Mapped to Daraz #{{ $cat->daraz_category_id }}{{ $cat->daraz_category_name ? ' (' . $cat->daraz_category_name . ')' : '' }}">
                                        {{ $cat->category_name }}
                                    </span>
                                @else
                                    <span class="label label-default" style="display:inline-block; margin:1px 2px;"
                                        title="Not mapped to Daraz yet">
                                        {{ $cat->category_name }}
                                    </span>
                                @endif
                            @empty
                                <span class="text-muted">-</span>
                            @endforelse
                        </td>
                        <td class="text-right">
                            MRP: {{ number_format((float) ($p->price_2 ?? 0), 2) }}<br>
                            <small class="text-muted">Wholesale:
                                {{ (float) ($p->wholesale_price ?? 0) > 0 ? number_format((float) $p->wholesale_price, 2) : '-' }}</small>
                        </td>
                        <td class="text-right">
                            <strong>{{ number_format($calc['mrp_price'], 2) }}</strong><br>
                            <small style="color:#2f855a;">Sell:
                                {{ $calc['sell_price'] !== null ? number_format($calc['sell_price'], 2) : '-' }}</small>
                        </td>
                        <td class="text-center">{{ (int) ($p->total_qty ?? 0) }}</td>
                        <td>
                            @if($p->sync_status === 'synced')
                                <span class="label label-success">Synced</span>
                                @if($p->last_synced_at)
                                    <br><small
                                        class="text-muted">{{ \Carbon\Carbon::parse($p->last_synced_at)->diffForHumans() }}</small>
                                @endif
                            @elseif($p->sync_status === 'failed')
                                <span class="label label-danger">Failed</span>
                                @if($p->last_error)
                                    <br><small class="text-danger"
                                        title="{{ $p->last_error }}">{{ \Illuminate\Support\Str::limit($p->last_error, 50) }}</small>
                                @endif
                            @elseif($p->sync_status)
                                <span class="label label-warning">{{ ucfirst($p->sync_status) }}</span>
                            @else
                                <span class="label label-default">Not Imported</span>
                            @endif
                        </td>
                        @can('daraz-manage')
                            <td style="white-space:nowrap;">
                                <button type="button" class="btn btn-default btn-xs btn-daraz-details"
                                    data-product-id="{{ $p->id }}" title="Daraz Sync Details">
                                    <i class="fa fa-info-circle"></i>
                                </button>
                                @if(!$p->daraz_item_id)
                                    <form method="POST" action="{{ route('admin.daraz.products.sync', $p->id) }}"
                                        style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="action" value="import">
                                        <button type="submit" class="btn btn-success btn-xs"><i class="fa fa-upload"></i>
                                            Import</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.daraz.products.sync', $p->id) }}"
                                        style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="action" value="price">
                                        <button type="submit" class="btn btn-warning btn-xs" title="Push Price"><i
                                                class="fa fa-tag"></i> Price</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.daraz.products.sync', $p->id) }}"
                                        style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="action" value="stock">
                                        <button type="submit" class="btn btn-info btn-xs" title="Push Stock"><i
                                                class="fa fa-cubes"></i> Stock</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.daraz.products.sync', $p->id) }}"
                                        style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="action" value="update">
                                        <button type="submit" class="btn btn-default btn-xs" title="Full Update"><i
                                                class="fa fa-refresh"></i></button>
                                    </form>
                                @endif
                            </td>
                        @endcan
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No eligible products found matching your filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </div>
</div>

{{-- Standard Product List Details Modal (same as admin/products) --}}
<div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="modalDetailsLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalDetailsLabel">Product Details</h4>
            </div>
            <div class="modal-body" id="modalDetailsBody">
                <div class="text-center" style="padding:30px;">
                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top:10px;">Loading product details...</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Daraz Sync Details Modal (opened via Action button) --}}
<div class="modal fade" id="darazProductDetailModal" tabindex="-1" role="dialog"
    aria-labelledby="darazProductDetailLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close"><span>&times;</span></button>
                <h4 class="modal-title" id="darazProductDetailLabel" style="font-weight:700;">
                    <i class="fa fa-cube"></i> Product Details
                </h4>
            </div>
            <div class="modal-body" id="darazProductDetailBody" style="max-height:72vh; overflow-y:auto;">
                <div class="text-center" style="padding:30px;">
                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top:10px;">Loading product details...</p>
                </div>
            </div>
            <div class="modal-footer"
                style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
                <div id="darazModalLeftActions"></div>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        (function () {
            var detailUrlTemplate = @json(route('admin.daraz.products.details', ['productId' => '__ID__']));
            var productModalUrlTemplate = @json(route('admin.products.show', '__ID__'));

            function esc(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function fmtNum(v) {
                return Number(v || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            // 1. Clicking Product Name opens the standard Product List Details Modal
            $(document).on('click', '.daraz-open-product-modal', function (e) {
                e.preventDefault();
                var productId = $(this).data('product-id');
                if (!productId) return;

                $('#modalDetailsBody').html(
                    '<div class="text-center" style="padding:30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top:10px;">Loading product details...</p></div>'
                );
                $('#modalDetails').modal('show');

                $.ajax({
                    url: productModalUrlTemplate.replace('__ID__', encodeURIComponent(productId)),
                    type: 'GET',
                    data: { id: productId },
                    success: function (response) {
                        $('#modalDetailsBody').html(response.html || '<div class="alert alert-warning">No details returned.</div>');
                    },
                    error: function () {
                        $('#modalDetailsBody').html('<div class="alert alert-danger">Failed to load product details.</div>');
                    }
                });
            });

            // 2. Clicking Action Info Button opens the Daraz Sync Details Modal
            $(document).on('click', '.btn-daraz-details', function (e) {
                e.preventDefault();
                var productId = $(this).data('product-id');
                if (!productId) return;

                $('#darazProductDetailLabel').html('<i class="fa fa-cube"></i> Product #' + esc(productId));
                $('#darazProductDetailBody').html(
                    '<div class="text-center" style="padding:30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top:10px;">Loading product details...</p></div>'
                );
                $('#darazModalLeftActions').html('');
                $('#darazProductDetailModal').modal('show');

                var url = detailUrlTemplate.replace('__ID__', encodeURIComponent(productId));
                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (!res.ok) {
                            $('#darazProductDetailBody').html('<div class="alert alert-danger">' + esc(res.message || 'Failed to load product details.') + '</div>');
                            return;
                        }

                        var p = res.product;
                        var pr = res.pricing;
                        var st = res.stock;
                        var cat = res.categories;
                        var m = res.mapping;

                        $('#darazProductDetailLabel').html('<i class="fa fa-cube"></i> #' + esc(p.id) + ' &mdash; ' + esc(p.name));

                        var imgHtml = '';
                        if (res.images && res.images.length) {
                            imgHtml = '<div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">';
                            res.images.forEach(function (src) {
                                imgHtml += '<a href="' + esc(src) + '" target="_blank"><img src="' + esc(src) + '" style="width:72px; height:72px; object-fit:cover; border:1px solid #e2e8f0; border-radius:4px;"></a>';
                            });
                            imgHtml += '</div>';
                        } else {
                            imgHtml = '<div class="alert alert-warning" style="padding:8px 12px; margin-bottom:14px; font-size:12px;"><i class="fa fa-warning"></i> No product images found.</div>';
                        }

                        // Categories list
                        var catRows = '';
                        if (cat.local && cat.local.length) {
                            cat.local.forEach(function (c) {
                                var badge = c.daraz_category_id
                                    ? '<span class="label label-success">Daraz #' + esc(c.daraz_category_id) + '</span> ' + esc(c.daraz_category_name || '')
                                    : '<span class="label label-default">Unmapped</span>';
                                catRows += '<div style="margin-bottom:4px;"><strong>' + esc(c.name) + '</strong> <small class="text-muted">(#' + esc(c.id) + ')</small> &rarr; ' + badge + '</div>';
                            });
                        } else {
                            catRows = '<span class="text-muted">No local categories assigned</span>';
                        }
                        if (!cat.resolved_daraz_category_id) {
                            catRows += '<div class="text-danger" style="margin-top:6px; font-size:12px;"><i class="fa fa-exclamation-circle"></i> No Daraz category mapping or Default Category ID configured yet.</div>';
                        }

                        // Warehouse breakdown
                        var whRows = '';
                        if (st.warehouses && st.warehouses.length) {
                            st.warehouses.forEach(function (w) {
                                whRows += '<tr><td>' + esc(w.warehouse_name) + ' <small class="text-muted">(#' + esc(w.warehouse_id) + ')</small></td><td class="text-right"><strong>' + esc(w.quantity) + '</strong></td></tr>';
                            });
                        } else {
                            whRows = '<tr><td colspan="2" class="text-muted">No warehouse stock rows</td></tr>';
                        }

                        // Mapping summary
                        var mapHtml = '<span class="label label-default">Not Imported Yet</span>';
                        if (m) {
                            var stCls = m.sync_status === 'synced' ? 'label-success' : (m.sync_status === 'failed' ? 'label-danger' : 'label-warning');
                            mapHtml = '<span class="label ' + stCls + '">' + esc(m.sync_status) + '</span>'
                                + (m.daraz_item_id ? ' &nbsp; Item ID: <code>' + esc(m.daraz_item_id) + '</code>' : '')
                                + (m.daraz_sku_id ? ' &nbsp; SKU ID: <code>' + esc(m.daraz_sku_id) + '</code>' : '')
                                + (m.last_synced_at ? '<br><small class="text-muted">Last Synced: ' + esc(m.last_synced_at) + '</small>' : '')
                                + (m.last_error ? '<div class="alert alert-danger" style="margin-top:8px; margin-bottom:0; padding:8px 10px; font-size:12px;">' + esc(m.last_error) + '</div>' : '');
                        }

                        // Recent logs
                        var logRows = '';
                        if (res.logs && res.logs.length) {
                            res.logs.forEach(function (l) {
                                var lCls = l.status === 'success' ? 'label-success' : 'label-danger';
                                logRows += '<tr>'
                                    + '<td style="white-space:nowrap;">' + esc(l.created_at) + '</td>'
                                    + '<td><code>' + esc(l.action) + '</code></td>'
                                    + '<td><span class="label ' + lCls + '">' + esc(l.status) + '</span></td>'
                                    + '<td>' + esc(l.message || '') + '</td>'
                                    + '</tr>';
                            });
                        } else {
                            logRows = '<tr><td colspan="4" class="text-center text-muted">No sync logs yet for this product.</td></tr>';
                        }

                        var html = imgHtml
                            + '<div class="row">'
                            + '  <div class="col-md-6">'
                            + '    <table class="table table-bordered table-condensed" style="font-size:13px;">'
                            + '      <tr><th style="width:130px;">SKU</th><td><code>' + esc(p.sku) + '</code></td></tr>'
                            + '      <tr><th>Brand</th><td>' + esc(p.brand_name) + '</td></tr>'
                            + '      <tr><th>Weight</th><td>' + esc(p.weight || 'Default') + '</td></tr>'
                            + '      <tr><th>Eligibility</th><td><code>product_type=' + esc(p.product_type) + '</code>, <code>status_2=' + esc(p.status_2) + '</code></td></tr>'
                            + '      <tr><th>Daraz Status</th><td>' + mapHtml + '</td></tr>'
                            + '    </table>'
                            + '  </div>'
                            + '  <div class="col-md-6">'
                            + '    <table class="table table-bordered table-condensed" style="font-size:13px;">'
                            + '      <tr><th style="width:160px;">Local <code>price_2</code> (MRP)</th><td class="text-right">' + fmtNum(pr.price_2) + '</td></tr>'
                            + '      <tr><th>Local <code>wholesale_price</code> (Offer)</th><td class="text-right">' + (pr.wholesale_price > 0 ? fmtNum(pr.wholesale_price) : '-') + '</td></tr>'
                            + '      <tr><th>Daraz Price %</th><td class="text-right"><strong>' + fmtNum(pr.price_percentage) + '%</strong></td></tr>'
                            + '      <tr class="info"><th>Daraz MRP (<code>price</code>)</th><td class="text-right"><strong>' + fmtNum(pr.daraz_mrp) + '</strong></td></tr>'
                            + '      <tr class="success"><th>Daraz Sell (<code>special_price</code>)</th><td class="text-right"><strong>' + (pr.daraz_sell !== null ? fmtNum(pr.daraz_sell) : 'N/A') + '</strong></td></tr>'
                            + '    </table>'
                            + '  </div>'
                            + '</div>'
                            + '<div class="row">'
                            + '  <div class="col-md-6">'
                            + '    <div class="panel panel-default" style="margin-bottom:12px;">'
                            + '      <div class="panel-heading" style="padding:7px 12px;"><strong><i class="fa fa-sitemap"></i> Category Mapping</strong></div>'
                            + '      <div class="panel-body" style="padding:10px 12px; font-size:12px;">' + catRows + '</div>'
                            + '    </div>'
                            + '  </div>'
                            + '  <div class="col-md-6">'
                            + '    <div class="panel panel-default" style="margin-bottom:12px;">'
                            + '      <div class="panel-heading" style="padding:7px 12px;"><strong><i class="fa fa-cubes"></i> Stock by Warehouse (Total: ' + esc(st.total_qty) + ')</strong></div>'
                            + '      <table class="table table-condensed table-striped" style="margin:0; font-size:12px;"><tbody>' + whRows + '</tbody></table>'
                            + '    </div>'
                            + '  </div>'
                            + '</div>'
                            + '<div class="panel panel-default" style="margin-bottom:0;">'
                            + '  <div class="panel-heading" style="padding:7px 12px;"><strong><i class="fa fa-list-alt"></i> Recent Daraz Sync Logs</strong></div>'
                            + '  <div class="table-responsive"><table class="table table-condensed table-striped" style="margin:0; font-size:12px;">'
                            + '    <thead><tr><th>Time</th><th>Action</th><th>Status</th><th>Message</th></tr></thead>'
                            + '    <tbody>' + logRows + '</tbody>'
                            + '  </table></div>'
                            + '</div>';

                        $('#darazProductDetailBody').html(html);
                        $('#darazModalLeftActions').html(
                            '<a href="' + esc(p.edit_url) + '" target="_blank" class="btn btn-default btn-sm"><i class="fa fa-pencil"></i> Edit Product in Admin</a>'
                        );
                    })
                    .catch(function (err) {
                        $('#darazProductDetailBody').html('<div class="alert alert-danger">Error loading product details: ' + esc(err.message) + '</div>');
                    });
            });
        })();
    </script>
@endpush
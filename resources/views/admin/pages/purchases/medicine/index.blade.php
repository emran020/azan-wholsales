@extends('admin.layouts.master')
@section('title', 'Medicine Purchases')

@php
    $paymentLabels = [0 => ['Due', 'label-danger'], 1 => ['Paid', 'label-success'], 2 => ['Partial', 'label-warning']];
    $statusLabels = [0 => ['Returned', 'label-default'], 1 => ['Pending', 'label-warning'], 2 => ['Partial', 'label-info'], 3 => ['Completed', 'label-success']];
    $hasFilters = collect($filters)->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty();
@endphp

@push('styles')
    <style>
        .mpl .mpl-stat { background: #fff; border: 1px solid #e3e7eb; border-left: 4px solid var(--c); border-radius: 4px; padding: 12px 15px; margin-bottom: 15px; }
        .mpl .mpl-stat-label { font-size: 11px; color: #7b8a97; text-transform: uppercase; font-weight: 600; letter-spacing: .3px; }
        .mpl .mpl-stat-value { font-size: 22px; font-weight: 700; color: #2c3e50; font-variant-numeric: tabular-nums; }
        .mpl .mpl-stat-sub { font-size: 11px; color: #7b8a97; }
        .mpl .mpl-filter { background: #f7f9fb; border: 1px solid #e3e7eb; border-radius: 4px; padding: 12px 15px 0; margin-bottom: 15px; }
        .mpl .mpl-filter label { font-size: 12px; font-weight: 600; color: #4a5866; }
        .mpl .mpl-table > thead > tr > th { background: #34495e; color: #fff; font-size: 11px; text-transform: uppercase; letter-spacing: .3px; font-weight: 600; white-space: nowrap; border-color: #2c3e50; vertical-align: middle; }
        .mpl .mpl-table > tbody > tr > td { vertical-align: middle; }
        .mpl .mpl-table > tbody > tr { cursor: pointer; }
        .mpl .mpl-num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
        .mpl .mpl-invoice { font-weight: 600; color: #2f80c0; white-space: nowrap; }
        .mpl .mpl-muted { font-size: 11px; color: #7b8a97; }
        .mpl .mpl-empty { text-align: center; padding: 40px 10px !important; color: #7b8a97; cursor: default; }
        .mpl .mpl-empty .fa { font-size: 34px; color: #cdd6de; display: block; margin-bottom: 8px; }
        .mpl .mpl-toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="active">Medicine Purchases</li>
            </ul>
        </div>
    </div>

    <div class="mpl">
        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="mpl-stat" style="--c:#2f80c0;">
                    <div class="mpl-stat-label">Invoices</div>
                    <div class="mpl-stat-value">{{ number_format($summary['invoices']) }}</div>
                    <div class="mpl-stat-sub">{{ $hasFilters ? 'Matching filters' : 'All time' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="mpl-stat" style="--c:#34495e;">
                    <div class="mpl-stat-label">Purchase Value</div>
                    <div class="mpl-stat-value">৳ {{ number_format($summary['grand_total'], 2) }}</div>
                    <div class="mpl-stat-sub">TP ৳ {{ number_format($summary['total_tp'], 2) }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="mpl-stat" style="--c:#27ae60;">
                    <div class="mpl-stat-label">VAT &amp; Discount</div>
                    <div class="mpl-stat-value">৳ {{ number_format($summary['total_vat'], 2) }}</div>
                    <div class="mpl-stat-sub">Discount received ৳ {{ number_format($summary['total_discount'], 2) }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="mpl-stat" style="--c:#d9534f;">
                    <div class="mpl-stat-label">Supplier Due</div>
                    <div class="mpl-stat-value" style="color:#d9534f;">৳ {{ number_format($summary['due'], 2) }}</div>
                    <div class="mpl-stat-sub">Paid ৳ {{ number_format($summary['paid'], 2) }}</div>
                </div>
            </div>
        </div>

        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-medkit"></i>Medicine Purchases</h2>
            </div>
            <div class="box-content">
                @include('admin.alert_message')

                <form method="GET" action="{{ route('admin.medicine-purchase.index') }}" class="mpl-filter">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label for="keyword">Search</label>
                                <input type="text" name="keyword" id="keyword" class="form-control" value="{{ $filters['keyword'] ?? '' }}"
                                    placeholder="Invoice, reference, supplier, medicine…">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label for="supplier_id">Supplier</label>
                                <select name="supplier_id" id="supplier_id" class="form-control">
                                    <option value="">All suppliers</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected((string) ($filters['supplier_id'] ?? '') === (string) $supplier->id)>
                                            {{ $supplier->name }}{{ $supplier->company ? ' — ' . $supplier->company : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4">
                            <div class="form-group">
                                <label for="payment_status">Payment</label>
                                <select name="payment_status" id="payment_status" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($paymentLabels as $value => [$label])
                                        <option value="{{ $value }}" @selected((string) ($filters['payment_status'] ?? '') === (string) $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4">
                            <div class="form-group">
                                <label for="start_date">From</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $filters['start_date'] ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4">
                            <div class="form-group">
                                <label for="end_date">To</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $filters['end_date'] ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4">
                            <div class="form-group">
                                <label for="warehouse_id">Warehouse</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control">
                                    <option value="">All warehouses</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected((string) ($filters['warehouse_id'] ?? '') === (string) $warehouse->id)>{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4">
                            <div class="form-group">
                                <label for="per_page">Show</label>
                                <select name="per_page" id="per_page" class="form-control">
                                    @foreach ([10, 20, 50, 100] as $size)
                                        <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} per page</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                                    @if ($hasFilters)
                                        <a href="{{ route('admin.medicine-purchase.index') }}" class="btn btn-default"><i class="fa fa-times"></i> Clear</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="mpl-toolbar">
                    <span class="mpl-muted">
                        Showing {{ $purchases->firstItem() ?? 0 }}–{{ $purchases->lastItem() ?? 0 }} of {{ $purchases->total() }} invoices
                    </span>
                    @can('medicine-purchase-create')
                        <a href="{{ route('admin.medicine-purchase.create') }}" class="btn btn-success">
                            <i class="fa fa-plus-circle"></i> New Medicine Purchase
                        </a>
                    @endcan
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mpl-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;" class="text-center">#</th>
                                <th>Invoice</th>
                                <th>Supplier</th>
                                <th class="text-center">Items</th>
                                <th class="text-right">Qty <span class="mpl-muted" style="color:#cfd8e0;">(+free)</span></th>
                                <th class="text-right">Total TP</th>
                                <th class="text-right">Discount</th>
                                <th class="text-right">VAT</th>
                                <th class="text-right">Grand Total</th>
                                <th class="text-right">Paid</th>
                                <th class="text-right">Due</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($purchases as $purchase)
                                @php
                                    $payment = $paymentLabels[$purchase->payment_status] ?? $paymentLabels[0];
                                    $status = $statusLabels[$purchase->status] ?? null;
                                    $freeQty = (int) $purchase->free_qty_sum;
                                    $url = route('admin.medicine-purchase.show', $purchase->id);
                                @endphp
                                <tr onclick="if (event.target.closest('.purchase-actions')) return; window.location='{{ $url }}'">
                                    <td class="text-center">{{ $purchases->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="mpl-invoice">{{ $purchase->invoice_no }}</div>
                                        <div class="mpl-muted">
                                            {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}
                                            @if ($purchase->reference_no) &middot; Ref: {{ $purchase->reference_no }} @endif
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $purchase->supplier->name ?? '—' }}</strong>
                                        <div class="mpl-muted">{{ $purchase->supplier->company ?? '' }}{{ ($purchase->supplier->phone ?? null) ? ' · ' . $purchase->supplier->phone : '' }}</div>
                                    </td>
                                    <td class="text-center">{{ $purchase->purchase_items_count }}</td>
                                    <td class="mpl-num">
                                        {{ number_format($purchase->total_qty - $freeQty) }}
                                        @if ($freeQty > 0)<span class="mpl-muted"> +{{ number_format($freeQty) }}</span>@endif
                                    </td>
                                    <td class="mpl-num">{{ number_format($purchase->total_tp_amount, 2) }}</td>
                                    <td class="mpl-num">
                                        {{ number_format($purchase->total_item_discount + $purchase->discount_amount, 2) }}
                                        @if ($purchase->discount_amount > 0)
                                            <div class="mpl-muted">MPO {{ number_format($purchase->discount_amount, 2) }}</div>
                                        @endif
                                    </td>
                                    <td class="mpl-num">{{ number_format($purchase->total_vat_amount, 2) }}</td>
                                    <td class="mpl-num"><strong>{{ number_format($purchase->net_total_amount, 2) }}</strong></td>
                                    <td class="mpl-num">{{ number_format($purchase->paid, 2) }}</td>
                                    <td class="mpl-num" style="{{ $purchase->due > 0 ? 'color:#d9534f;font-weight:600;' : '' }}">{{ number_format($purchase->due, 2) }}</td>
                                    <td class="text-center">
                                        <span class="label {{ $payment[1] }}">{{ $payment[0] }}</span>
                                        @if ($status && $purchase->status != 3)
                                            <div style="margin-top:3px;"><span class="label {{ $status[1] }}">{{ $status[0] }}</span></div>
                                        @endif
                                    </td>
                                    <td class="text-center purchase-actions" style="white-space:nowrap;">
                                        @include('admin.pages.purchases.partials.actions', [
                                            'purchaseDetailsUrl' => $url,
                                            'purchasePdfUrl' => route('admin.medicine-purchase.pdf', $purchase->id),
                                            'purchasePrintUrl' => route('admin.medicine-purchase.print', $purchase->id),
                                            'purchaseEditUrl' => route('admin.medicine-purchase.edit', $purchase->id),
                                            'purchaseEditPermission' => 'medicine-purchase-create',
                                            'purchaseEditAlways' => true,
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="mpl-empty">
                                        <i class="fa fa-medkit"></i>
                                        {{ $hasFilters ? 'No medicine purchase matches these filters.' : 'No medicine purchase yet.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-right">{{ $purchases->links() }}</div>
            </div>
        </div>
    </div>
    @include('admin.pages.purchases.partials.action-modals')
@endsection

@push('scripts')
    @include('admin.pages.purchases.partials.action-scripts')
    <script>
        // Keep dropdowns visible outside the responsive table, including the last row.
        $('.purchase-actions .btn-group').on('shown.bs.dropdown', function () {
            var rect = this.querySelector('button').getBoundingClientRect();
            var $menu = $(this).find('.dropdown-menu');
            $menu.css({ position: 'fixed', top: 'auto', bottom: 'auto',
                left: Math.max(8, rect.right - $menu.outerWidth()), right: 'auto',
                maxHeight: (window.innerHeight - 16) + 'px', overflowY: 'auto', zIndex: 1050 });
            var height = $menu.outerHeight();
            $menu.css('top', Math.max(8, Math.min(rect.bottom, window.innerHeight - height - 8)));
        }).on('hidden.bs.dropdown', function () {
            $(this).find('.dropdown-menu').removeAttr('style');
        });
        $(window).add('.mpl .table-responsive').on('scroll resize', function () {
            $('.purchase-actions .open > .dropdown-toggle').dropdown('toggle');
        });
        $('#supplier_id').select2({ width: '100%' });
        $('#per_page').on('change', function () { this.form.submit(); });
    </script>
@endpush

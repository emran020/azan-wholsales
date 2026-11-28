@extends('admin.layouts.master')
@section('title')
    Customer Refunds
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.sales.index') }}">Sales</a></li>
                <li class="active">Customer Refunds</li>
            </ul>
        </div>
    </div>

    <style>
        .highlight-row td {
            background-color: #d9f7e9 !important;
        }
    </style>

    <!-- Summary Metrics Cards -->
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-3 col-sm-6">
            <div class="panel panel-primary" style="margin-bottom: 10px; border-radius: 4px; border-color: #337ab7;">
                <div class="panel-heading" style="padding: 10px 15px;">
                    <div class="row">
                        <div class="col-xs-3"><i class="fa fa-money fa-3x"></i></div>
                        <div class="col-xs-9 text-right">
                            <div style="font-size: 20px; font-weight: bold;">৳{{ number_format($totalRefundAmount, 2) }}</div>
                            <div style="font-size: 12px;">Total Refund Disbursed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="panel panel-info" style="margin-bottom: 10px; border-radius: 4px; border-color: #5bc0de;">
                <div class="panel-heading" style="padding: 10px 15px;">
                    <div class="row">
                        <div class="col-xs-3"><i class="fa fa-list-alt fa-3x"></i></div>
                        <div class="col-xs-9 text-right">
                            <div style="font-size: 20px; font-weight: bold;">{{ $totalRefundCount }}</div>
                            <div style="font-size: 12px;">Total Refund Vouchers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="panel panel-warning" style="margin-bottom: 10px; border-radius: 4px; border-color: #f0ad4e;">
                <div class="panel-heading" style="padding: 10px 15px;">
                    <div class="row">
                        <div class="col-xs-3"><i class="fa fa-users fa-3x"></i></div>
                        <div class="col-xs-9 text-right">
                            <div style="font-size: 20px; font-weight: bold;">{{ $totalDropshipRefunds }}</div>
                            <div style="font-size: 12px;">Reseller Refunds</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="panel panel-success" style="margin-bottom: 10px; border-radius: 4px; border-color: #5cb85c;">
                <div class="panel-heading" style="padding: 10px 15px;">
                    <div class="row">
                        <div class="col-xs-3"><i class="fa fa-shopping-cart fa-3x"></i></div>
                        <div class="col-xs-9 text-right">
                            <div style="font-size: 20px; font-weight: bold;">{{ $totalRetailRefunds }}</div>
                            <div style="font-size: 12px;">Direct Retail Refunds</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-undo"></i>Customer Refund Management</h2>
        </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    @include('admin.alert_message')

                    <!-- Filter Form -->
                    <div class="well well-sm" style="background-color: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 15px;">
                        <form action="{{ route('admin.sales.customer_refunds.index') }}" method="GET" class="form-horizontal">
                            <div class="row">
                                <div class="col-md-2 col-sm-4">
                                    <label for="start_date" style="font-size: 11px;">From Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control input-sm" value="{{ request('start_date') }}">
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <label for="end_date" style="font-size: 11px;">To Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control input-sm" value="{{ request('end_date') }}">
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <label for="warehouse_id" style="font-size: 11px;">Warehouse</label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control input-sm">
                                        <option value="">All Warehouses</option>
                                        @foreach($warehouses as $wh)
                                            <option value="{{ $wh->id }}" {{ request('warehouse_id') == $wh->id ? 'selected' : '' }}>
                                                {{ $wh->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <label for="reseller_id" style="font-size: 11px;">Reseller</label>
                                    <select name="reseller_id" id="reseller_id" class="form-control input-sm">
                                        <option value="">All Resellers</option>
                                        @foreach($resellers as $res)
                                            <option value="{{ $res->id }}" {{ request('reseller_id') == $res->id ? 'selected' : '' }}>
                                                {{ $res->name }} ({{ $res->phone }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <label for="delivery_method" style="font-size: 11px;">Channel</label>
                                    <select name="delivery_method" id="delivery_method" class="form-control input-sm">
                                        <option value="">All Channels</option>
                                        <option value="0" {{ request('delivery_method') === '0' ? 'selected' : '' }}>Direct Retail</option>
                                        <option value="1" {{ request('delivery_method') === '1' ? 'selected' : '' }}>Reseller Dropship</option>
                                    </select>
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <label for="per_page" style="font-size: 11px;">Per Page</label>
                                    <select name="per_page" id="per_page" class="form-control input-sm">
                                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 10px;">
                                <div class="col-md-6 col-sm-8">
                                    <input type="text" name="search" class="form-control input-sm" placeholder="Search Voucher No, Order Reference, Customer Name, Phone, TrxID..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-6 col-sm-4 text-right">
                                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: #337ab7;">
                                        <i class="fa fa-filter"></i> Apply Filters
                                    </button>
                                    <a href="{{ route('admin.sales.customer_refunds.index') }}" class="btn btn-sm btn-default">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Refunds Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr style="background-color: #1e293b; color: #ffffff;">
                                    <th style="width: 45px; text-align: center;">SL</th>
                                    <th>Voucher No</th>
                                    <th>Date</th>
                                    <th>Order Reference</th>
                                    <th>Customer</th>
                                    <th>Channel / Reseller</th>
                                    <th>Warehouse</th>
                                    <th>Payment Method</th>
                                    <th style="text-align: right;">Refund Amount</th>
                                    <th style="text-align: right;">Profit Clawback</th>
                                    <th>Disbursed By</th>
                                    <th style="width: 110px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($refunds as $key => $refund)
                                    <tr class="{{ (request()->updated_id == $refund->order_id || request()->refund_id == $refund->id) ? 'highlight-row' : '' }}">
                                        <td style="text-align: center;">{{ $refunds->firstItem() + $key }}</td>
                                        <td>
                                            <a href="{{ route('admin.sales.customer_refunds.voucher_pdf', $refund->id) }}" target="_blank" class="text-primary font-weight-bold" title="Click to Print Voucher">
                                                <i class="fa fa-file-text-o"></i> {{ $refund->refund_invoice }}
                                            </a>
                                            @if(($refund->fund_type ?? 'refund') === 'adjustment')
                                                <br><span class="label label-warning" style="font-size: 10px; text-transform: uppercase;">Adjustment</span>
                                            @else
                                                <br><span class="label label-success" style="font-size: 10px; text-transform: uppercase;">Refund</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($refund->date)->format('d-M-Y') }}</td>
                                        <td>
                                            @if($refund->order)
                                                <a href="{{ route('admin.sales.view', $refund->order_id) }}" target="_blank">
                                                    {{ $refund->order->reference_no ?: ('#' . $refund->order_id) }}
                                                </a>
                                            @else
                                                #{{ $refund->order_id }}
                                            @endif
                                            @php
                                                $associatedReturnId = $refund->return_id ?: ($refund->order?->product_returns?->first()?->id);
                                            @endphp
                                            @if($associatedReturnId)
                                                <br>
                                                <a href="javascript:void(0)" onclick="returnProductDetails({{ $associatedReturnId }})" class="text-info" style="font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; margin-top: 3px;" title="View Return Item List">
                                                    <i class="fa fa-reply text-warning"></i> Return #{{ $associatedReturnId }}
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $refund->customer->name ?? 'Retail Customer' }}</strong><br>
                                            <small class="text-muted"><i class="fa fa-phone"></i> {{ $refund->customer->phone ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            @if($refund->delivery_method == 1)
                                                <span class="label label-primary">Dropship</span>
                                                @if($refund->reseller)
                                                    <br><small><strong>{{ $refund->reseller->name }}</strong></small>
                                                @endif
                                            @else
                                                <span class="label label-default">Direct Retail</span>
                                            @endif
                                        </td>
                                        <td>{{ $refund->warehouse->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($refund->payment_method)
                                                <span class="label label-info">{{ strtoupper($refund->payment_method) }}</span>
                                            @else
                                                <span class="label label-default" style="background-color: #94a3b8;">N/A</span>
                                            @endif
                                            @if($refund->transaction_reference)
                                                <br><small class="text-muted">Ref: {{ $refund->transaction_reference }}</small>
                                            @endif
                                        </td>
                                        <td style="text-align: right; font-weight: bold; color: #047857;">
                                            ৳{{ number_format($refund->customer_refund_amount, 2) }}
                                        </td>
                                        <td style="text-align: right;">
                                            @if($refund->reseller_profit_adjustment > 0)
                                                <span class="text-danger">-৳{{ number_format($refund->reseller_profit_adjustment, 2) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $refund->creator->name ?? 'System' }}</td>
                                        <td style="text-align: center; vertical-align: middle; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                                @if($associatedReturnId)
                                                    <button type="button" class="btn btn-xs btn-info" onclick="returnProductDetails({{ $associatedReturnId }})" title="View Return Items" style="display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 26px; border-radius: 3px; padding: 0;">
                                                        <i class="fa fa-list"></i>
                                                    </button>
                                                @endif
                                                @canany(['customer-refunds-list', 'returns-list'])
                                                    <a href="{{ route('admin.sales.customer_refunds.voucher_pdf', $refund->id) }}" target="_blank" class="btn btn-xs btn-primary" title="Print Refund Voucher" style="display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 26px; border-radius: 3px; padding: 0;">
                                                        <i class="fa fa-print"></i>
                                                    </a>
                                                @endcanany
                                                @canany(['customer-refunds-delete', 'returns-delete'])
                                                    <form action="{{ route('admin.sales.customer_refunds.destroy', $refund->id) }}" method="POST" style="display: inline-flex; margin: 0; padding: 0; vertical-align: middle;" onsubmit="return confirm('Are you sure you want to delete refund record #{{ $refund->refund_invoice }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-danger" title="Delete Refund" style="display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 26px; border-radius: 3px; padding: 0; margin-left: 2px;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcanany
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center" style="padding: 30px; color: #94a3b8;">
                                            <i class="fa fa-inbox fa-3x"></i>
                                            <p style="margin-top: 10px; font-size: 14px;">No customer refund records found matching your filter criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-sm-6">
                            <p style="margin-top: 15px; color: #64748b;">
                                Showing {{ $refunds->firstItem() ?? 0 }} to {{ $refunds->lastItem() ?? 0 }} of {{ $refunds->total() }} entries
                            </p>
                        </div>
                        <div class="col-sm-6 text-right">
                            {{ $refunds->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Reusable Refund Modal -->
    @include('admin.pages.sales.refund.partials._refund_modal')

    <!-- Return Product Details Modal -->
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right"
                        style="margin-right:15px;" onclick="printModalContent()">
                        <i class="fa fa-print"></i> Print
                    </button>

                    <h4 class="modal-title" id="myModalLabel">Return Product Details</h4>
                </div>
                <div class="modal-body">
                    <div id="return_modal_loading" class="text-center" style="display: none; padding: 30px;">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                        <p style="margin-top: 10px;">Loading return details...</p>
                    </div>
                    <span id="details_content"></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var highlightedRow = $('.highlight-row');
        if (highlightedRow.length > 0) {
            $('html, body').animate({
                scrollTop: highlightedRow.offset().top - 200
            }, 500);
        }
    });

    function returnProductDetails(Id) {
        $("#details_content").empty();
        $("#return_modal_loading").show();
        $("#modalDetails").modal("show");

        $.ajax({
            url: '{{ route('admin.return.modal', ':id') }}'.replace(':id', Id),
            type: 'GET',
            data: {
                id: Id
            },
            success: function(data) {
                $("#return_modal_loading").hide();
                $("#details_content").html(data.html);
            },
            error: function() {
                $("#return_modal_loading").hide();
                $("#details_content").html('<div class="alert alert-danger" style="margin: 15px;">Failed to load return details. Please try again.</div>');
            }
        });
    }

    function printModalContent() {
        var modalContent = document.getElementById("details_content");
        if (!modalContent) return;

        var existingFrame = document.getElementById("print_frame");
        if (existingFrame) {
            existingFrame.parentNode.removeChild(existingFrame);
        }

        var frame = document.createElement("iframe");
        frame.id = "print_frame";
        frame.name = "print_frame";
        frame.style.position = "fixed";
        frame.style.top = "-10000px";
        frame.style.left = "-10000px";
        frame.style.width = "1px";
        frame.style.height = "1px";
        frame.style.border = "none";
        document.body.appendChild(frame);

        var frameDoc = frame.contentWindow ? frame.contentWindow.document : frame.contentDocument;
        frameDoc.open();
        frameDoc.write('<!DOCTYPE html><html><head><title>Return Products Details</title>');
        frameDoc.write('<meta charset="utf-8">');

        var stylesheets = document.querySelectorAll('link[rel="stylesheet"]');
        for (var i = 0; i < stylesheets.length; i++) {
            var href = stylesheets[i].getAttribute('href');
            if (href && (href.indexOf('font-awesome') !== -1 || href.indexOf('fonts.googleapis') !== -1)) {
                frameDoc.write(stylesheets[i].outerHTML);
            }
        }

        frameDoc.write('<style>');
        frameDoc.write('@page { size: A4 portrait; margin: 10mm 15mm; }');
        frameDoc.write('* { box-sizing: border-box !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; color-adjust: exact !important; }');
        frameDoc.write('html, body { background: #fff !important; color: #222 !important; font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important; font-size: 12px !important; line-height: 1.45 !important; margin: 0 !important; padding: 10px 15px !important; width: 100% !important; }');
        frameDoc.write('.no-print, .buttons, .close, .modal-header button, .btn { display: none !important; }');
        frameDoc.write('.modal-header { padding: 0 0 10px 0 !important; border-bottom: 2px solid #222 !important; margin-bottom: 15px !important; }');
        frameDoc.write('.modal-header h2, .modal-header h3, .modal-title { margin: 0 !important; font-size: 20px !important; color: #111 !important; font-weight: bold !important; display: block !important; }');
        frameDoc.write('.modal-body { padding: 0 !important; }');

        frameDoc.write('.row { margin-left: -10px !important; margin-right: -10px !important; }');
        frameDoc.write('.row:before, .row:after { content: " " !important; display: table !important; }');
        frameDoc.write('.row:after { clear: both !important; }');
        frameDoc.write('.col-xs-1, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9, .col-xs-10, .col-xs-11, .col-xs-12 { float: left !important; padding-left: 10px !important; padding-right: 10px !important; position: relative !important; min-height: 1px !important; }');
        frameDoc.write('.col-xs-12 { width: 100% !important; }');
        frameDoc.write('.col-xs-8  { width: 66.66666667% !important; }');
        frameDoc.write('.col-xs-6  { width: 50% !important; }');
        frameDoc.write('.col-xs-4  { width: 33.33333333% !important; }');
        frameDoc.write('.col-xs-offset-1 { margin-left: 8.33333333% !important; }');
        frameDoc.write('.text-left { text-align: left !important; }');
        frameDoc.write('.text-right { text-align: right !important; }');
        frameDoc.write('.text-center { text-align: center !important; }');
        frameDoc.write('.pull-left { float: left !important; }');
        frameDoc.write('.pull-right { float: right !important; }');
        frameDoc.write('.clearfix:before, .clearfix:after { content: " " !important; display: table !important; }');
        frameDoc.write('.clearfix:after { clear: both !important; }');

        frameDoc.write('h2, h3, h4 { color: #111 !important; margin-top: 5px !important; margin-bottom: 5px !important; }');
        frameDoc.write('p { margin: 0 0 5px 0 !important; }');
        frameDoc.write('.text-muted { color: #666 !important; }');
        frameDoc.write('.bold, strong, b { font-weight: bold !important; }');
        frameDoc.write('.well { min-height: 20px !important; padding: 10px 12px !important; margin-bottom: 15px !important; background-color: #f7f7f7 !important; border: 1px solid #ddd !important; border-radius: 4px !important; page-break-inside: avoid !important; }');
        frameDoc.write('.well-sm { padding: 8px 10px !important; border-radius: 3px !important; }');

        frameDoc.write('.order_barcodes { display: flex !important; justify-content: flex-end !important; align-items: center !important; gap: 15px !important; }');
        frameDoc.write('.order_barcodes svg { flex-shrink: 0 !important; }');

        frameDoc.write('table { width: 100% !important; border-collapse: collapse !important; border-spacing: 0 !important; margin-top: 10px !important; margin-bottom: 15px !important; background-color: transparent !important; }');
        frameDoc.write('.table-bordered, .table-bordered th, .table-bordered td { border: 1px solid #333 !important; }');
        frameDoc.write('th, td { padding: 6px 8px !important; font-size: 11px !important; vertical-align: middle !important; }');
        frameDoc.write('th { background-color: #f2f2f2 !important; color: #111 !important; font-weight: bold !important; }');
        frameDoc.write('tfoot { display: table-row-group !important; font-weight: bold !important; }');
        frameDoc.write('tfoot td { border-top: 2px solid #333 !important; }');
        frameDoc.write('hr { border: 0 !important; border-top: 1px solid #333 !important; margin-top: 8px !important; margin-bottom: 8px !important; }');
        frameDoc.write('</style>');

        frameDoc.write('</head><body>');
        frameDoc.write(modalContent.innerHTML);
        frameDoc.write('</body></html>');
        frameDoc.close();

        var printed = false;
        var printTimer = null;

        var doPrint = function() {
            if (printed) return;
            printed = true;
            if (printTimer) {
                clearTimeout(printTimer);
                printTimer = null;
            }
            try {
                frame.contentWindow.focus();
                frame.contentWindow.print();
            } catch(e) {
                console.error('Print preview failed:', e);
            }
        };

        var images = frameDoc.images;
        var totalImages = images ? images.length : 0;
        var loadedImages = 0;

        if (totalImages === 0) {
            printTimer = setTimeout(doPrint, 250);
        } else {
            for (var j = 0; j < totalImages; j++) {
                if (images[j].complete) {
                    loadedImages++;
                } else {
                    images[j].onload = function() {
                        loadedImages++;
                        if (loadedImages >= totalImages) {
                            doPrint();
                        }
                    };
                    images[j].onerror = function() {
                        loadedImages++;
                        if (loadedImages >= totalImages) {
                            doPrint();
                        }
                    };
                }
            }
            if (loadedImages >= totalImages) {
                printTimer = setTimeout(doPrint, 250);
            } else {
                printTimer = setTimeout(doPrint, 1500);
            }
        }
    }
</script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Expense Quotation List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Quotation</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Quotations (All Warehouses)
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('quotations-create')
                            <li>
                                <a href="{{ route('admin.quotations.create') }}">
                                    <i class="fa fa-plus"></i> Add Quotation </a>
                            </li>
                            @endcan
                            <li>
                                <a href="{{ route('admin.quotation.exportExcel', request()->query()) }}">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.quotation.exportPDF', request()->query()) }}">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.</p>
                    @include('admin.alert_message')

                    <form id="filter-form" action="{{ route('admin.quotations.index') }}" method="GET" class="no-print" style="margin-bottom: 15px;">
                        <div class="row">
                            <div class="col-sm-2 col-xs-6" style="margin-bottom: 10px;">
                                <select class="form-control" name="per_page" id="per_page" onchange="this.form.submit()">
                                    <option value="10" {{ ($per_page ?? 20) == '10' ? 'selected' : '' }}>10 per page</option>
                                    <option value="20" {{ ($per_page ?? 20) == '20' ? 'selected' : '' }}>20 per page</option>
                                    <option value="50" {{ ($per_page ?? 20) == '50' ? 'selected' : '' }}>50 per page</option>
                                    <option value="100" {{ ($per_page ?? 20) == '100' ? 'selected' : '' }}>100 per page</option>
                                </select>
                            </div>
                            <div class="col-sm-3 col-xs-6" style="margin-bottom: 10px;">
                                <select class="form-control" name="warehouse_id" id="warehouse_id" onchange="this.form.submit()">
                                    <option value="">All Warehouses</option>
                                    @foreach ($warehouses as $wh)
                                        <option value="{{ $wh->id }}" {{ request('warehouse_id') == $wh->id ? 'selected' : '' }}>
                                            {{ ucfirst($wh->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-2 col-xs-6" style="margin-bottom: 10px;">
                                <select class="form-control" name="order_status" id="order_status" onchange="this.form.submit()">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('order_status') === '1' ? 'selected' : '' }}>Pending</option>
                                    <option value="2" {{ request('order_status') === '2' ? 'selected' : '' }}>Sent</option>
                                </select>
                            </div>
                            <div class="col-sm-5 col-xs-12 pull-right" style="margin-bottom: 10px;">
                                <div class="input-group">
                                    <input type="text" name="keyword" value="{{ request('keyword') }}" id="keyword"
                                        class="form-control" placeholder="Search by reference, customer, biller, phone...">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                                        @if (request()->hasAny(['keyword', 'warehouse_id', 'order_status', 'per_page']))
                                            <a href="{{ route('admin.quotations.index') }}" class="btn btn-default" title="Reset Filters"><i class="fa fa-refresh"></i> Reset</a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="quotation_table" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Date</th>
                                    <th>Reference No</th>
                                    <th>Biller</th>
                                    <th>Customer</th>
                                    <th>Supllier</th>
                                    <th>Warehouse</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quotes as $quote)
                                    <tr>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ ($quotes->currentPage() - 1) * $quotes->perPage() + $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->quotation_date }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->reference_no }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->biller ? ucfirst($quote->biller->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->customer ? ucfirst($quote->customer->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->supplier ? ucfirst($quote->supplier->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->warehouse ? ucfirst($quote->warehouse->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($quote->order_status == 1)
                                                <span class="row_status label label-info">{{ 'Pending' }}</span>
                                            @elseif($quote->order_status == 2)
                                                <span class="row_status label label-success">{{ 'Sent' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="text-center">
                                                <div class="btn-group text-left"><button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.quotations.show', $quote->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Quotation
                                                                Details</a>
                                                        </li>
                                                        @can('quotations-edit')
                                                        <li>
                                                            <a href="{{ route('admin.quotations.edit', $quote->id) }}"><i
                                                                    class="fa fa-edit"></i> Edit Quotation</a>
                                                        </li>
                                                        @endcan
                                                        @if ($quote->customer_id)
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.add_sale_by_quotation', $quote->id) }}"><i
                                                                        class="fa fa-heart"></i> Create Sale</a>
                                                            </li>
                                                        @endif
                                                        @if ($quote->supplier_id)
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.add_purchase_by_quotation', $quote->id) }}"><i
                                                                        class="fa fa-star"></i> Create Purchase</a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.quotation.generatePDF', $quote->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as
                                                                PDF</a>
                                                        </li>
                                                            <li>
                                                            <a
                                                                href="{{ route('admin.quotation.generateExcel', $quote->id) }}"><i
                                                                    class="fa fa-file-excel-o"></i> Download as
                                                                Excel</a>
                                                        </li>
                                                        <li>
                                                            <a href="" data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-envelope"></i>
                                                                Email Quotation</a>
                                                        </li>
                                                        @can('quotations-delete')
                                                                <li>
                                                            <a class="" href="#" class="po"
                                                                title="<b>Delete Quotation</b>" rel="popover"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $quote->id }}').submit(); }">
                                                                <i class="fa fa-trash-o"></i> Delete Quotation
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $quote->id }}"
                                                                action="{{ route('admin.quotations.destroy', [$quote->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center" style="padding: 20px; color: #777;">
                                            <i class="fa fa-info-circle"></i> No quotations found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="row no-print" style="margin-top: 15px;">
                        <div class="col-sm-6 text-left" style="padding-top: 8px;">
                            @if ($quotes->total() > 0)
                                Showing {{ $quotes->firstItem() }} to {{ $quotes->lastItem() }} of {{ $quotes->total() }} entries
                            @else
                                Showing 0 entries
                            @endif
                        </div>
                        <div class="col-sm-6 text-right">
                            {{ $quotes->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="quotation_details_content"></span>

            </div>
        </div>
    </div>
@endsection
@push('styles')
    <style>
        @media print {
            .no-print, .btn-tasks, .breadcrumb, .box-header, .sidebar-con, #header, #footer {
                display: none !important;
            }
            .table > tfoot, .order-table tfoot, tfoot {
                display: table-row-group !important;
                page-break-inside: avoid !important;
            }
            .table > tfoot > tr, .order-table tfoot tr {
                page-break-inside: avoid !important;
            }
        }
    </style>
@endpush
@push('scripts')
    <script>
        function quotationDetails(id) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.quotation.modal.view') }}',
                    type: 'GET',
                    data: {
                        quotation_id: id
                    },

                })

                .done(function(data) {

                    $("#quotation_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function printQuotationModal(divName) {
            divName = divName || 'printableArea';
            var printContents = document.getElementById(divName);
            if (!printContents) {
                printContents = document.getElementById('quotation_details_content');
            }
            if (!printContents) {
                window.print();
                return;
            }

            var existingFrame = document.getElementById('print_quotation_iframe');
            if (existingFrame && existingFrame.parentNode) {
                existingFrame.parentNode.removeChild(existingFrame);
            }

            var iframe = document.createElement('iframe');
            iframe.id = 'print_quotation_iframe';
            iframe.name = 'print_quotation_iframe';
            iframe.style.position = 'absolute';
            iframe.style.top = '-10000px';
            iframe.style.left = '-10000px';
            iframe.style.width = '1024px';
            iframe.style.height = '768px';
            iframe.style.border = 'none';
            document.body.appendChild(iframe);

            var frameDoc = iframe.contentWindow || (iframe.contentDocument.document ? iframe.contentDocument.document : iframe.contentDocument);
            if (frameDoc.document) {
                frameDoc = frameDoc.document;
            }

            frameDoc.open();
            frameDoc.write('<!DOCTYPE html>');
            frameDoc.write('<html><head><title>Print Quotation</title>');
            frameDoc.write('<base href="' + window.location.origin + '">');
            frameDoc.write('<meta charset="utf-8">');

            // Copy font stylesheets if any (for FontAwesome)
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

            // Full 12-column grid system for print
            frameDoc.write('.row { margin-left: -10px !important; margin-right: -10px !important; }');
            frameDoc.write('.row:before, .row:after { content: " " !important; display: table !important; }');
            frameDoc.write('.row:after { clear: both !important; }');
            frameDoc.write('.col-xs-1, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9, .col-xs-10, .col-xs-11, .col-xs-12 { float: left !important; padding-left: 10px !important; padding-right: 10px !important; position: relative !important; min-height: 1px !important; }');
            frameDoc.write('.col-xs-12 { width: 100% !important; }');
            frameDoc.write('.col-xs-11 { width: 91.66666667% !important; }');
            frameDoc.write('.col-xs-10 { width: 83.33333333% !important; }');
            frameDoc.write('.col-xs-9  { width: 75% !important; }');
            frameDoc.write('.col-xs-8  { width: 66.66666667% !important; }');
            frameDoc.write('.col-xs-7  { width: 58.33333333% !important; }');
            frameDoc.write('.col-xs-6  { width: 50% !important; }');
            frameDoc.write('.col-xs-5  { width: 41.66666667% !important; }');
            frameDoc.write('.col-xs-4  { width: 33.33333333% !important; }');
            frameDoc.write('.col-xs-3  { width: 25% !important; }');
            frameDoc.write('.col-xs-2  { width: 16.66666667% !important; }');
            frameDoc.write('.col-xs-1  { width: 8.33333333% !important; }');
            frameDoc.write('.col-xs-offset-1 { margin-left: 8.33333333% !important; }');
            frameDoc.write('.col-xs-offset-2 { margin-left: 16.66666667% !important; }');
            frameDoc.write('.text-left { text-align: left !important; }');
            frameDoc.write('.text-right { text-align: right !important; }');
            frameDoc.write('.text-center { text-align: center !important; }');
            frameDoc.write('.pull-left { float: left !important; }');
            frameDoc.write('.pull-right { float: right !important; }');
            frameDoc.write('.clearfix:before, .clearfix:after { content: " " !important; display: table !important; }');
            frameDoc.write('.clearfix:after { clear: both !important; }');

            // Typography & Panels
            frameDoc.write('h2, h3, h4 { color: #111 !important; margin-top: 5px !important; margin-bottom: 5px !important; }');
            frameDoc.write('p { margin: 0 0 5px 0 !important; }');
            frameDoc.write('.text-muted { color: #666 !important; }');
            frameDoc.write('.well { min-height: 20px !important; padding: 10px 12px !important; margin-bottom: 15px !important; background-color: #f7f7f7 !important; border: 1px solid #ddd !important; border-radius: 4px !important; page-break-inside: avoid !important; }');
            frameDoc.write('.well-sm { padding: 8px 10px !important; border-radius: 3px !important; }');

            // Badges / Labels
            frameDoc.write('.label { display: inline-block !important; padding: 2px 6px !important; font-size: 11px !important; font-weight: bold !important; color: #fff !important; border-radius: 3px !important; }');
            frameDoc.write('.label-info { background-color: #31b0d5 !important; }');
            frameDoc.write('.label-success { background-color: #449d44 !important; }');
            frameDoc.write('.label-danger { background-color: #c9302c !important; }');

            // Tables
            frameDoc.write('.table-responsive { overflow: visible !important; width: 100% !important; }');
            frameDoc.write('.table { width: 100% !important; max-width: 100% !important; margin-bottom: 15px !important; border-collapse: collapse !important; border-spacing: 0 !important; page-break-inside: auto !important; }');
            frameDoc.write('.table > thead { display: table-header-group !important; }');
            frameDoc.write('.table > tfoot, .order-table tfoot, tfoot { display: table-row-group !important; page-break-inside: avoid !important; }');
            frameDoc.write('.table > tfoot > tr, .order-table tfoot tr { page-break-inside: avoid !important; }');
            frameDoc.write('.table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td { padding: 6px 8px !important; line-height: 1.4 !important; vertical-align: top !important; border: 1px solid #ddd !important; display: table-cell !important; }');
            frameDoc.write('.table > thead > tr > th { background-color: #eee !important; font-weight: bold !important; border-bottom: 2px solid #ccc !important; }');
            frameDoc.write('.table > tfoot > tr > td { background-color: #f9f9f9 !important; }');
            frameDoc.write('.table-striped > tbody > tr:nth-of-type(odd) { background-color: #fdfdfd !important; }');
            frameDoc.write('tr { page-break-inside: avoid !important; page-break-after: auto !important; }');
            frameDoc.write('img { max-width: 100% !important; page-break-inside: avoid !important; }');
            frameDoc.write('</style>');

            frameDoc.write('</head><body>');
            frameDoc.write(printContents.innerHTML);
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
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch (e) {
                    console.error('Print preview failed:', e);
                }
            };

            // Ensure images and fonts are loaded before launching print preview
            var images = frameDoc.images;
            var totalImages = images ? images.length : 0;
            var loadedImages = 0;

            if (totalImages === 0) {
                printTimer = setTimeout(doPrint, 150);
            } else {
                var checkAllLoaded = function() {
                    loadedImages++;
                    if (loadedImages >= totalImages) {
                        if (printTimer) clearTimeout(printTimer);
                        printTimer = setTimeout(doPrint, 150);
                    }
                };

                // Fallback timeout only if images take too long to load
                printTimer = setTimeout(doPrint, 1000);

                for (var j = 0; j < totalImages; j++) {
                    if (images[j].complete) {
                        checkAllLoaded();
                    } else {
                        images[j].onload = checkAllLoaded;
                        images[j].onerror = checkAllLoaded;
                    }
                }
            }

            if (iframe.contentWindow) {
                iframe.contentWindow.onafterprint = function() {
                    setTimeout(function() {
                        if (iframe && iframe.parentNode) {
                            iframe.parentNode.removeChild(iframe);
                        }
                    }, 500);
                };
            }
        }
    </script>
@endpush

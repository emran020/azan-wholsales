@extends('admin.layouts.master')
@section('title')
    Return List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">List Returns</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-random"></i>Returns (All Warehouses)</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('returns-create')
                            <li>
                                <a href="{{ route('admin.sales.return.invoice') }}"><i class="fa fa-plus-circle"></i>
                                    Add Return
                                </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.returns.index') }}"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            @foreach ($warehouses as $item)
                                <li><a href="{{ route('admin.return.by_warehouse', $item->id) }}"><i class="fa fa-building">
                                        </i>{{ ucfirst($item->name) }}</a>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.</p>
                    @include('admin.alert_message')

                    <form id="filter-form" action="{{ route('admin.returns.index') }}" method="GET">

                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ request()->per_page == '10' ? 'selected' : '' }}>10
                                            </option>
                                            <option value="25" {{ request()->per_page == '25' ? 'selected' : '' }}>25
                                            </option>
                                            <option value="50" {{ request()->per_page == '50' ? 'selected' : '' }}>50
                                            </option>
                                            <option value="100" {{ request()->per_page == '100' ? 'selected' : '' }}>100
                                            </option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse
                                        </label>
                                        <select name="warehouse_id" onchange="getProductsByFilter()" id="warehouse_id"
                                            class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </th>


                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="form-control validate"
                                            value="{{ request()->start_date ? request()->start_date : '' }}"
                                            onchange="getProductsByFilter()">
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" onchange="getProductsByFilter()"
                                            id="end_date" class="form-control"
                                            value="{{ request()->end_date ? request()->end_date : date('Y-m-d') }}">
                                    </div>
                                </th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                            onkeyup="getProductsByFilter()" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>


                    <div class="">
                        <div id="" class="" role="">
                            <div class="row">

                                <table id="examplee" class="table table-bordered table-hover table-striped dataTable">
                                    <thead>
                                        <tr role="row">
                                            <th>Sl</th>
                                            <th>Date</th>
                                            <th>Order No</th>
                                            <th>Biller</th>
                                            <th>Customer</th>
                                            <th>Warehouse</th>
                                            <th>Return note</th>
                                            <th>Resion for return</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th style="width: 62px; text-align: center;" class="sorting_disabled">Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tbody>
                                            @php
                                                $total_amount = 0;
                                                $total_qty = 0;
                                            @endphp

                                            @foreach ($returns as $return)
                                                <tr>
                                                    <td>
                                                        {{-- {{ $i }} --}}
                                                        {{ $loop->iteration }}
                                                    </td>
                                                    <td onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ $return->return_date }}</td>
                                                    <td onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        @if ($return->order)
                                                            @php
                                                                $extrastr = $return->order_id;
                                                                if (strlen($return->order_id) < 6) {
																	$extrastr = substr('000000', 0, floor(6 - strlen($return->order_id)));
																}else{
																	$extrastr = substr('0000000', 0, floor(7 - strlen($return->order_id)));
																}
															@endphp
                                                            ORD-{{ date('Ymd', strtotime($return->order->order_date)) . '-' . $extrastr . $return->order_id }}
                                                        @endif
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        @if ($return->user)
                                                            {{ ucfirst($return->user->name) }}
                                                        @endif
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ ucfirst($return->customer ? $return->customer->name : '') }}
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ ucfirst($return->warehouse ? $return->warehouse->name : '') }}
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        <div class="text-right">{!! $return->return_note !!}</div>
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {!! $return->reson_for_cancellation !!}</td>
                                                    <td class="text-right"
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        <strong>{{ $return->total_qty }}</strong>
                                                    </td>
                                                    @php
                                                        $total_amount += $return->total_amount;
                                                        $total_qty += $return->total_qty;
                                                    @endphp
                                                    <td class="text-right"
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        <strong>{{ $return->total_amount  + $return->delivery_charge_amount ?? 0}}</strong>
                                                    </td>
                                                    <td class="">
                                                        <div class="text-center">

                                                            <a href="{{ route('admin.returns.show', $return->id) }}"
                                                                class="tip" title=""
                                                                data-original-title="Return Details">
                                                                <i class="fa fa-file-text-o"></i>
                                                            </a>
                                                            @can('returns-delete')
                                                            <a href="#" class="tip" title=""
                                                                data-original-title="Delete Return"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $return->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $return->id }}"
                                                                action="{{ route('admin.returns.destroy', [$return->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                            @endcan
                                                        </div>
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="8" class="text-right">Total =</td>
                                                <td class="text-right">{{ $total_qty }}</td>
                                                <td class="text-right">{{ number_format($total_amount, 2) }}</td>
                                            </tr>
                                        </tfoot>
                                </table>
                                {{-- {{ $returns->links() }} --}}
                            </div>

                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $returns->links() }}</div>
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

                        <span id="details_content"></span>


                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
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
                .table-responsive .table th:first-child,
                .table-responsive .table td:first-child,
                .order-table th:first-child,
                .order-table td:first-child {
                    display: table-cell !important;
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
            function getProductsByFilter() {
                setTimeout(() => {
                    $('#filter-form').submit();
                }, 2000);
            }

            function getOrderByFilter() {
                setTimeout(() => {
                    $('#filter-form').submit();
                }, 2000);
            }

            // function returnProductDetails(Id) {
            //     // console.log(Id);
            //     $.ajax({
            //             url: '{{ URL::route('admin.return.modal', 'Id') }}',
            //             type: 'GET',
            //             data: {
            //                 id: Id
            //             },

            //         })

            //         .done(function(data) {

            //             $("#details_content").html(data.html);
            //             // console.log(data);

            //         })
            //         .fail(function(jqXHR, ajaxOptions, thrownError) {
            //             alert("server not responding....");
            //         })
            // };

            function returnProductDetails(Id) {
                $.ajax({
                    url: '{{ route('admin.return.modal', ':id') }}'.replace(':id', Id),
                    type: 'GET',
                    data: {
                        id: Id
                    },
                    success: function(data) {
                        $("#details_content").html(data.html);
                        $("#modalDetails").modal("show");
                        // console.log(data);

                    },
                    error: function() {
                        alert("Server not responding...");
                    }
                });
            }

            // Print only modal content without reloading or breaking DOM
            function printModalContent() {
                var content = document.getElementById("details_content").innerHTML;
                if (!content) return;

                var existingFrame = document.getElementById("print_frame");
                if (existingFrame && existingFrame.parentNode) {
                    existingFrame.parentNode.removeChild(existingFrame);
                }

                var frame = document.createElement("iframe");
                frame.id = "print_frame";
                frame.name = "print_frame";
                frame.style.position = "absolute";
                frame.style.top = "-10000px";
                frame.style.left = "-10000px";
                frame.style.width = "1024px";
                frame.style.height = "768px";
                frame.style.border = "none";
                document.body.appendChild(frame);

                var frameDoc = frame.contentWindow || (frame.contentDocument.document ? frame.contentDocument.document : frame.contentDocument);
                if (frameDoc.document) {
                    frameDoc = frameDoc.document;
                }

                frameDoc.open();
                frameDoc.write('<!DOCTYPE html>');
                frameDoc.write('<html><head><title>Return Product Details</title>');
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

                // Grid system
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

                // Typography & Panels
                frameDoc.write('h2, h3, h4 { color: #111 !important; margin-top: 5px !important; margin-bottom: 5px !important; }');
                frameDoc.write('p { margin: 0 0 5px 0 !important; }');
                frameDoc.write('.text-muted { color: #666 !important; }');
                frameDoc.write('.bold, strong, b { font-weight: bold !important; }');
                frameDoc.write('.well { min-height: 20px !important; padding: 10px 12px !important; margin-bottom: 15px !important; background-color: #f7f7f7 !important; border: 1px solid #ddd !important; border-radius: 4px !important; page-break-inside: avoid !important; }');
                frameDoc.write('.well-sm { padding: 8px 10px !important; border-radius: 3px !important; }');

                // Barcodes
                frameDoc.write('.order_barcodes { display: flex !important; justify-content: flex-end !important; align-items: center !important; gap: 15px !important; }');
                frameDoc.write('.order_barcodes svg { flex-shrink: 0 !important; }');

                // Tables
                frameDoc.write('.table-responsive { overflow: visible !important; width: 100% !important; }');
                frameDoc.write('.table { width: 100% !important; max-width: 100% !important; margin-bottom: 15px !important; border-collapse: collapse !important; border-spacing: 0 !important; page-break-inside: auto !important; }');
                frameDoc.write('.table > thead { display: table-header-group !important; }');
                frameDoc.write('.table > tfoot, .order-table tfoot, tfoot { display: table-row-group !important; page-break-inside: avoid !important; }');
                frameDoc.write('.table > tfoot > tr, .order-table tfoot tr { page-break-inside: avoid !important; }');
                frameDoc.write('.table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td, .order-table th, .order-table td { padding: 6px 8px !important; line-height: 1.4 !important; vertical-align: middle !important; border: 1px solid #333 !important; display: table-cell !important; color: #000 !important; font-size: 12px !important; }');
                frameDoc.write('.table > thead > tr > th, .order-table thead th { background-color: #eee !important; font-weight: bold !important; border-bottom: 2px solid #333 !important; }');
                frameDoc.write('.table > tfoot > tr > td, .order-table tfoot td { background-color: #f9f9f9 !important; font-weight: bold !important; }');
                frameDoc.write('.table-striped > tbody > tr:nth-of-type(odd) { background-color: #fdfdfd !important; }');
                frameDoc.write('.table-responsive .table th:first-child, .table-responsive .table td:first-child, .table th:first-child, .table td:first-child, .order-table th:first-child, .order-table td:first-child { display: table-cell !important; }');
                frameDoc.write('tr { page-break-inside: avoid !important; page-break-after: auto !important; }');
                frameDoc.write('img { max-width: 100% !important; page-break-inside: avoid !important; }');
                frameDoc.write('hr { border: 0 !important; border-top: 1px solid #333 !important; margin-top: 20px !important; margin-bottom: 10px !important; }');
                frameDoc.write('</style>');

                frameDoc.write('</head><body>');
                frameDoc.write(content);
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
                    } catch (e) {
                        console.error('Print preview failed:', e);
                    }
                };

                // Ensure images are loaded before launching print preview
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
                            images[j].onload = images[j].onerror = function() {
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

            $(document).ready(function() {
                var table = $('#example').DataTable({
                    responsive: true
                });


            });
        </script>
        <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
    @endpush

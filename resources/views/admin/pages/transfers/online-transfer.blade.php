@extends('admin.layouts.master')
@section('title')
    Online Transfer List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Online Transfers</a></li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-star-o"></i>Online Transfers </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.transfers.export', request()->query()) }}">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.transfers.pdf', request()->query()) }}">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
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
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.</p>
                    @include('admin.alert_message')
                    <form id="filter-form" action="{{ route('admin.transfer.online-transfer') }}" method="GET">
                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                                id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="all" {{ $per_page == 'all' ? 'selected' : '' }}>All</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse
                                            (From)</label>
                                        <select name="warehouse_id" onchange="getProductsByFilter()" id="warehouse_id"
                                                class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                @if($item->id != 1)
                                                    <option value="{{ $item->id }}"
                                                        {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                        {{ ucfirst($item->name) }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="to_warehouse_id">Warehouse
                                            (To)</label>
                                        <select name="to_warehouse_id" onchange="getProductsByFilter()" id="to_warehouse_id"
                                                class="form-control">
                                            @foreach ($warehouses as $item)
                                                @if($item->id == 1)
                                                    <option value="{{ $item->id }}"
                                                        {{ $item->id == request()->to_warehouse_id || !request()->to_warehouse_id ? 'selected' : '' }}>
                                                        {{ ucfirst($item->name) }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="status">Status</label>
                                        <select name="status" onchange="getProductsByFilter()" id="status"
                                                class="form-control">
                                            <option value="" {{ (request()->status === null || request()->status === '') ? 'selected' : '' }}>All</option>
                                            <option value="1" {{ request()->status == '1' ? 'selected' : '' }}>Pending</option>
                                            <option value="2" {{ request()->status == '2' ? 'selected' : '' }}>Forward To Online</option>
                                            <option value="3" {{ request()->status == '3' ? 'selected' : '' }}>Received</option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="datetime-local" name="start_date" id="start_date"
                                               class="form-control validate"
                                               value="{{ request()->start_date ? request()->start_date : (request()->end_date || request()->keyword ? '' : now()->subDays(1)->format('Y-m-d\TH:i')) }}"
                                               onchange="getProductsByFilter()">
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="datetime-local" name="end_date" onchange="getProductsByFilter()"
                                               id="end_date" class="form-control"
                                               value="{{ request()->end_date ? request()->end_date : now()->format('Y-m-d\TH:i') }}">
                                    </div>
                                </th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                               id="keyword"
                                               class="form-control ui-autocomplete-input" placeholder="Search by ID or Reference No"
                                               autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>
                    </form>
                    <div class="">
                        <div id="" class="" role="">
                            <table id="examplee" cellpadding="0" cellspacing="0" border="0"
                                   class="table table-bordered table-condensed table-hover table-striped dataTable"
                                   aria-describedby="TOData_info">
                                <thead>
                                <tr class="active" role="row">
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Transfer ID</th>
                                    <th>Reference No</th>
                                    <th>SKU</th>
                                    <th>Product Name</th>
                                    <th>Warehouse (From)</th>
                                    <th>Quantity</th>
                                    <th>Send Quantity</th>
                                    <th>Total Adjustment Quantity</th>
                                    <th>Adjustment Status</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                @php
                                    $total_quantity = 0;
                                    $sendQuantity = 0;
                                    $totalAdjustmentQuantity = 0;
                                @endphp
                                <tbody id="tbody" role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($transfers as $key => $transfer)
                                    <tr class="sales-row {{ request()->updated_id == $transfer->id ? 'highlight-row' : '' }}" data-id="{{ $transfer->id }}" style="background: {{ $transfer->send_quantity == 0 ? '#F9A19A' : ''}}">
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $transfer->created_at->format('Y-m-d h:i:s A') }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                // $total_quantity += $transfer->quantity;
                                                $total_quantity += $transfer->transfer_items? $transfer->transfer_items->sum('unit_quantity') : 0;
                                                $sendQuantity += $transfer->send_quantity ? : 0;
                                                $totalAdjustmentQuantity += $transfer->transfer_items[0]->total_adjustment_quantity ? : 0;
                                                $extrastr = $transfer->id;
                                                if (strlen($transfer->id) < 6) {
                                                    $extrastr = substr(
                                                        '000000',
                                                        0,
                                                        floor(6 - strlen($transfer->id)),
                                                    );
                                                }
                                            @endphp
                                            TRF-{{ $transfer->created_at->format('Ymd') . '-' . $extrastr . $transfer->id }}
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $transfer->order_id }})" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#saleModalDetails">
                                            {{ $transfer->reference_no }}</td>
                                        @php
                                            $firstItem = $transfer->transfer_items->first();
                                            $product = $firstItem ? $firstItem->product : null;
                                        @endphp
                                        <td>{{ $product->sku ?? '' }}</td>
                                        <td class="text-center" onClick="{{ $product ? "productDetails($product->id)" : "" }}" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#productModalDetails">
                                            {{ $product->name ?? '' }}</td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $transfer->fromWarehouse->name }}
                                        </td>
                                        <td class="text-center">
                                            {{ $transfer->quantity ?? 0 }}
                                        </td>
                                        <td class="text-center">
                                            {{ $transfer->send_quantity ?? 0 }}
                                        </td>
                                        <td class="text-center">
                                            {{ $transfer->transfer_items[0]->total_adjustment_quantity }}
                                        </td>
                                        <td class="text-center"  style="{{ $transfer->adjustment_status == 'processing' ? 'background-color: #fff3cd !important;' : '' }}">
                                            {{ ucfirst($transfer->adjustment_status) }}
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                @if ($transfer->online_transfer == 1 && $transfer->adjustment_status != 'completed')
                                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                                @elseif($transfer->online_transfer == 2)
                                                    <span
                                                        class="row_status label label-warning">{{ 'Forward To Online' }}</span>
                                                @elseif($transfer->online_transfer == 3 || $transfer->adjustment_status == 'completed')
                                                    <span
                                                        class="row_status label label-success">{{ 'Received' }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                            data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li><a
                                                                href="{{ route('admin.transfer.show', $transfer->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Transfer Details</a>
                                                        </li>

                                                        @if ($transfer->adjustment_status == 'pending' && $transfer->online_transfer != 2)
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.online-transfer.edit', [$transfer->id, 'per_page' => request()->per_page, 'warehouse_id' => request()->warehouse_id, 'status' => request()->status, 'start_date' => request()->start_date, 'end_date' => request()->end_date, 'keyword' => request()->keyword]) }}"><i
                                                                        class="fa fa-edit"></i> Edit Transfer</a>
                                                            </li>
                                                        @endif
                                                        @if ($transfer->adjustment_status == 'pending' && $transfer->online_transfer != 2)
                                                            <li>
                                                                <a href="{{ route('admin.transfer.transfer-adjustment-request', $transfer->id) }}">
                                                                    <i class="fa fa-check"></i>Transfer Adjustment Request
                                                                </a>
                                                            </li>
                                                        @elseif ($transfer->adjustment_status == 'processing'  && $transfer->adjustment_request_by == Auth::id())
                                                            <li>
                                                                <a href="{{ route('admin.transfer.transfer-adjustment-request', $transfer->id) }}">
                                                                    <i class="fa fa-check"></i>Back To Transfer Adjustment
                                                                </a>
                                                            </li>
                                                        @elseif ($transfer->adjustment_status == 'processing'  && $transfer->adjustment_request_by != Auth::id())
                                                            <li>
                                                                <a href="#" onclick="event.preventDefault(); document.getElementById('adjust-form-{{ $transfer->id }}').submit();">
                                                                    <i class="fa fa-check"></i> Adjustment Completed
                                                                </a>

                                                                <form id="adjust-form-{{ $transfer->id }}"
                                                                      action="{{ route('admin.transfer.transfer-adjustment-complete') }}"
                                                                      method="POST"
                                                                      style="display:none;">
                                                                    @csrf
                                                                    <input type="hidden" name="id" value="{{ $transfer->id }}">
                                                                </form>
                                                            </li>
                                                        @endif
                                                        @if($transfer->online_transfer == 1 &&
                                                                        $transfer->adjustment_status != 'completed' &&
                                                                        $transfer->adjustment_status != 'processing' && $transfer->quantity == $transfer->send_quantity )
                                                            <li>
                                                                <a href="{{ route('admin.transfer.forward-to-online', $transfer->id) }}">
                                                                    <i class="fa fa-check"></i>Forward To Office
                                                                </a>
                                                            </li>
                                                        @elseif ($transfer->online_transfer != 3 && $transfer->online_transfer == 2 && $transfer->forward_by == Auth::id())
                                                            <li>
                                                                <a href="{{ route('admin.transfer.forward-to-online', $transfer->id) }}">
                                                                    <i class="fa fa-check"></i>Back To Pending
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if($transfer->online_transfer == 2 && $transfer->forward_by != Auth::id())
                                                            <li>
                                                                <a href="{{ route('admin.transfer.received-online', $transfer->id) }}">
                                                                    <i class="fa fa-check"></i>Transfer Received
                                                                </a>
                                                            </li>
                                                        @elseif ($transfer->online_transfer == 3)
                                                            @can('back-to-forward')
                                                                <li>
                                                                    <a href="{{ route('admin.transfer.received-online', $transfer->id) }}">
                                                                        <i class="fa fa-check"></i>Back To Forward
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                        @endif

                                                        <li><a
                                                                href="{{ route('admin.transfer.generatePDF', $transfer->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as
                                                                PDF</a></li>
                                                        <li><a href="#" data-toggle="modal"
                                                               data-target="#myModal"><i class="fa fa-envelope"></i>
                                                                Email Transfer</a></li>
                                                        <li><a href="#"><i class="fa fa-print"></i> Print
                                                                Barcodes</a></li>
                                                        @if ($transfer->action == 'pending')
                                                            <li>
                                                                <a href="#" class="tip" title=""
                                                                   data-original-title="Delete Transfer"
                                                                   onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $transfer->id }}').submit(); }">
                                                                    <i class="fa fa-trash-o"></i>Delete Transfer
                                                                </a>
                                                                <form method="POST"
                                                                      id="delete-form-{{ $transfer->id }}"
                                                                      action="{{ route('admin.transfer.destroy', [$transfer->id]) }}">
                                                                    @csrf
                                                                    <input type="hidden" name="_method"
                                                                           value="DELETE">
                                                                </form>

                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="7" class="text-right">Total=</td>
                                    <td class="text-right">{{ $total_quantity }}</td>
                                    <td class="text-right">{{ $sendQuantity }}</td>
                                    <td class="text-right">{{$totalAdjustmentQuantity}}</td>
                                    <td class="text-right"><br></td>
                                    <td class="text-right"><br></td>
                                </tr>
                                </tfoot>
                            </table>
                            <br>
                            @hasanyrole('SuperAdmin')
                            <div class="mt-3">
                                <table class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="text-center">Total Quantity</th>
                                        <th class="text-center">Total Send Quantity</th>
                                        <th class="text-center">Total Adjustment Quantity</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th>TOTAL</th>
                                        <th class="text-right">{{$report_total_quantity}}</th>
                                        <th class="text-right"></th>
                                        <th class="text-right"></th>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            @endhasanyrole

                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $transfers->links() }}</div>
                            </div>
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
                    <button type="button" onclick="closeprint();" class="close" data-dismiss="modal"
                            aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                            onclick="printDiv('printableArea')">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Transfer Details</h4>
                </div>
                <div class="modal-body">

                    <span id="transfer_details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details Modal -->
    <div class="modal fade" id="productModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                            onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
                <div class="modal-body">

                    <span id="product_details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    <!-- Sale Details -->
    <div class="modal fade" id="saleModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="sale_content"></span>

            </div>
        </div>
    </div>
@endsection
@push('styles')
    <style>
        .modal {
            overflow-y: auto !important;
        }
        .highlight-row td,
        tr.clicked-row td,
        tr.clicked-row th {
            background-color: #d9f7e9 !important;
        }
    </style>
@endpush
@push('scripts')
    <script>
        let filterTimeout;
        function getProductsByFilter() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => {
                $('#filter-form').submit();
            }, 500);
        }

        function closeprint() {
            $("#modalDetails").css("display", "none");
            $("#modal-loading").css("display", "none");
            $(".modal-backdrop").css("display", "none");
            $("body").removeClass("modal-open");
        }

        function transferDetails(transferId) {
            $.ajax({
                url: '{{ route('admin.transfer.modal', ':ID') }}'.replace(':ID', transferId),
                type: 'GET',
                data: {
                    id: transferId
                },

            })
                .done(function(data) {

                    $("#transfer_details_content").html(data.html);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }


    </script>

    <script>
        function productDetails(productId) {
            $.ajax({
                url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
                data: {
                    id: productId
                },

            })

                .done(function(data) {

                    $("#product_details_content").html(data.html);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        // Preserve scroll position
        let scrollTimeout;
        $(window).on("scroll", function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function() {
                localStorage.setItem("sales_list_scroll_pos", $(window).scrollTop());
            }, 100);
        });

        $(document).ready(function() {
            var scrollPos = localStorage.getItem("sales_list_scroll_pos");
            var highlightedRow = $('.highlight-row');

            if (highlightedRow.length > 0) {
                $('html, body').animate({
                    scrollTop: highlightedRow.offset().top - 200
                }, 500);
            } else if (scrollPos) {
                $(window).scrollTop(scrollPos);
            }

            // Highlight clicked row and save it to localStorage
            $('#tbody').on('click', '.sales-row', function() {
                $('.sales-row').removeClass('clicked-row');
                $(this).addClass('clicked-row');
                localStorage.setItem("highlighted_transfer_id", $(this).data('id'));
            });

            // Restore clicked-row from localStorage if no highlight-row is present
            if (highlightedRow.length === 0) {
                var lastClickedId = localStorage.getItem("highlighted_transfer_id");
                if (lastClickedId) {
                    $('.sales-row[data-id="' + lastClickedId + '"]').addClass('clicked-row');
                }
            }
        });
        function saleDetails(saletId) {
            $.ajax({
                url: '{{ route('admin.sales.modal', ':ID') }}'.replace(':ID', saletId),
                type: 'GET',
                data: {
                    id: saletId
                },

            })

                .done(function(data) {

                    $("#sale_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush

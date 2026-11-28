@extends('admin.layouts.master')
@section('title')
    Online Adjustment Transfer List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Online Adjustment Transfers</a></li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-star-o"></i>Online Adjustment Transfers </h2>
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
                    <form id="filter-form" action="{{ route('admin.transfer.online-transfer-adjustment') }}" method="GET">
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
                                            </label>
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
                                        <label data-error="wrong" data-success="right" for="status">Issue Types</label>
                                        <select name="quantity_reason" onchange="getProductsByFilter()" id="status"
                                                class="form-control">
                                                    <option value="both" {{ (request()->quantity_reason === 'both' || request()->status === '') ? 'selected' : '' }}>All</option>
                                                    <option value="lost" {{ request()->quantity_reason == 'lost' ? 'selected' : '' }}>Lost</option>
                                                    <option value="expired" {{ request()->quantity_reason == 'expired' ? 'selected' : '' }}>Expired</option>
                                                    <option value="damage" {{ request()->quantity_reason == 'damage' ? 'selected' : '' }}>Damage</option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="review_status">Status</label>
                                        <select name="review_status" onchange="getProductsByFilter()" id="review_status"
                                                class="form-control">
                                            <option value="" {{ (request()->review_status === '') ? 'selected' : '' }}>All</option>
                                            <option value="pending" {{ request()->review_status == 'pending' ? 'selected' : '' }}>Not Review</option>
                                            <option value="hold" {{ request()->review_status == 'hold' ? 'selected' : '' }}>Hold</option>
                                            <option value="verified" {{ request()->review_status == 'verified' ? 'selected' : '' }}>Verified</option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date" id="start_date"
                                               class="form-control"
                                               value="{{ request()->start_date
                                                ? \Carbon\Carbon::parse(request()->start_date)->format('Y-m-d')
                                                : (request()->end_date || request()->keyword ? '' : now()->subDays(1)->format('Y-m-d')) }}"
                                                                           onchange="getProductsByFilter()">
                                    </div>
                                </th>

                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" id="end_date"
                                               class="form-control"
                                               value="{{ request()->end_date
                                                    ? \Carbon\Carbon::parse(request()->end_date)->format('Y-m-d')
                                                    : now()->format('Y-m-d') }}"
                                                                               onchange="getProductsByFilter()">
                                    </div>
                                </th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                               onkeyup="getProductsByFilter()" id="keyword"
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
                                        <th>Order Id</th>
                                        <th>Adjustment Id</th>
                                        <th>SKU</th>
                                        <th>Product Name</th>
                                        <th>Warehouse</th>
                                        <th>Adjustment Type</th>
                                        <th>Quantity</th>
                                        <th>Send Quantity</th>
                                        <th>Total Adjustment</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                @php
                                    $total_quantity = 0;
                                    $sendQuantity = 0;
                                    $totalAdjustmentQuantity = 0;
                                @endphp
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($transfers as $key => $transfer)
                                    <tr class="">
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $transfer->created_at }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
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
                                        <td></td>
                                        <td>{{ $product->sku ?? '' }}</td>
                                        <td class="text-center" onClick="{{ $product ? "productDetails($product->id)" : "" }}" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#productModalDetails">
                                            {{ $product->name ?? '' }}</td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $transfer->fromWarehouse->name }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})" style="cursor: pointer;"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $transfer->quantity_reason == 'both' ? 'Lost & Expired' : ucfirst($transfer->quantity_reason) }}

                                        </td>
                                        <td class="text-center">
                                            <div class="text-right">  {{ $transfer->transfer_items? $transfer->transfer_items->sum('unit_quantity') : 0 }}</div>
                                        </td>
                                        <td class="text-right">
                                            {{ $transfer->send_quantity }}
                                        </td>

                                        <td class="text-right">
                                            {{ $transfer->transfer_items[0]->total_adjustment_quantity }}
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                @if ($transfer->review_status == 'pending')
                                                    <span class="row_status label label-info">{{ 'Not Review' }}</span>
                                                @elseif($transfer->review_status == 'hold')
                                                    <span class="row_status label label-success">{{ 'Hold' }}</span>
                                                @elseif($transfer->review_status == 'verified')
                                                    <span class="row_status label label-success">{{ 'Verified' }}</span>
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
                                                        <li>
                                                            <a href="#" onclick="submitAdjustForm({{ $transfer->id }}, 'verified')">
                                                                <i class="fa fa-check"></i> Verified
                                                            </a>

                                                            <a href="#" onclick="submitAdjustForm({{ $transfer->id }}, 'hold')">
                                                                <i class="fa fa-pause"></i> Hold
                                                            </a>
                                                            <form id="adjust-form-{{ $transfer->id }}"
                                                                  action="{{ route('admin.transfer.transfer-adjustment-verify') }}"
                                                                  method="POST"
                                                                  style="display:none;">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $transfer->id }}">
                                                                <input type="hidden" name="action_type" id="action-type-{{ $transfer->id }}">
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="9" class="text-right">Total Quantity</td>
                                        <td class="text-right">{{ $total_quantity }}</td>
                                        <td class="text-right">{{ $sendQuantity }}</td>
                                        <td class="text-right" colspan="1">{{$totalAdjustmentQuantity}}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" class="text-right">Lost Quantity</td>
                                        <td colspan="2" class="text-right">{{ $total_quantity - $sendQuantity }}</td>
                                        <td colspan="1" class="text-right">{{ $totalAdjustmentQuantity }}</td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>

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

    <!-- Sale/Order Details Modal -->
    <div class="modal fade" id="saleModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="sale_content">
            </div>
        </div>
    </div>
@endsection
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

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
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
                function submitAdjustForm(id, action) {
                    document.getElementById('action-type-' + id).value = action;
                    document.getElementById('adjust-form-' + id).submit();
                }

            function saleDetails(saletId) {
                // console.log(saletId);
                $.ajax({
                    url: '{{ route('admin.sales.modal', ':ID') }}'.replace(':ID', saletId),
                    type: 'GET',
                    data: {
                        id: saletId
                    },

                })

                    .done(function(data) {

                        $("#sale_content").html(data.html);
                        console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }
        </script>

    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Pos Sales List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Pos List Sales</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-barcode"></i>POS Sales (All Warehouses) </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                                data-placement="left" title="" data-original-title="Actions"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('pos-create')
                                <li><a href="{{ route('admin.pos.create') }}"><i class="fa fa-plus-circle"></i> Add
                                        Sale</a></li>
                            @endcan
                            <li><a href="#" id="excel" data-action="export_excel"><i
                                        class="fa fa-file-excel-o"></i> Export to Excel file</a></li>
                            <li class="divider"></li>
                            {{-- <li><a href="#" class="bpo" title="<b>Delete Sales</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> Delete Sales</a>
                            </li> --}}
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.pos.index') }}"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            @foreach ($warehouses as $item)
                                <li><a href="{{ route('admin.pos.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building"></i>{{ ucfirst($item->name) }}</a>
                                </li>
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
                    <div class="">
                        <form id="filter-form" action="{{ url()->current() }}" method="GET">
                            <table class="table" style="margin-bottom: 0;">
                                <tr>
                                    <th style="width: 255px; border-top: none;">
                                        <select class="form-control" name="per_page" onChange="this.form.submit()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th style="width: 200px; border-top: none;">
                                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" onchange="this.form.submit()" title="Start Date">
                                    </th>
                                    <th style="width: 200px; border-top: none;">
                                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" onchange="this.form.submit()" title="End Date">
                                    </th>
                                    <th style="border-top: none;"></th>
                                    <th style="width: 300px; border-top: none;">
                                        <div class="input-group">
                                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                                id="keyword" class="form-control"
                                                placeholder="Search...">
                                            <span class="input-group-btn">
                                                <button type="submit" class="btn btn-default" title="Search"><i class="fa fa-search"></i></button>
                                                <a href="{{ url()->current() }}" class="btn btn-default tip" title="Clear Filters"><i class="fa fa-times text-danger"></i></a>
                                            </span>
                                        </div>
                                    </th>
                                </tr>
                            </table>
                        </form>
                        <table id="example" class="table table-bordered table-hover table-striped dataTable">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th> Reference No</th>
                                    <th> Biller</th>
                                    <th> Customer</th>
                                    <th> Grand Total</th>
                                    <th> Paid </th>
                                    <th> Balance</th>
                                    <th> Sale Status</th>
                                    <th>Payment Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            @php
                                $grand_total = 0;
                                $paid = 0;
                                $balance = 0;
                            @endphp
                            <tbody>
                                @foreach ($pos_orders as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails"> @php
                                                $date = \Carbon\Carbon::parse($item->order_date);
                                            @endphp
                                            {{ $date->format('Y-m-d') }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                } else {
                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                }
                                            @endphp
                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->reference_no }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">

                                            @if ($item->web_id == 1 && $item->warehouse_id == 1)
                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}:Saverspharma
                                            @elseif($item->web_id == 1 && $item->warehouse_id == 1)
                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}:EursiaSupplies
                                            @else
                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                                            @endif
                                        </td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ ucfirst($item->name) }}</td>
                                        <td class="text-right" onClick="posSaleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $grand_total += $item->grand_total;
                                            @endphp
                                            {{ $item->grand_total }}
                                        </td>
                                        <td class="text-right" onClick="posSaleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $paid += $item->paid;
                                            @endphp
                                            {{ $item->paid }}
                                        </td>
                                        <td class="text-right" onClick="posSaleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $balance += $item->due;
                                            @endphp
                                            {{ $item->due }}</td>

                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <div class="text-center">
                                                @if ($item->order_status == 0)
                                                    <span class="label label-danger">{{ 'Canceled' }}</span>
                                                @elseif ($item->order_status == 1)
                                                    <span class="label label-info">{{ 'Pending' }}</span>
                                                @elseif ($item->order_status == 2)
                                                    <span class="label label-info">{{ 'Confirm' }}</span>
                                                @elseif ($item->order_status == 3)
                                                    <span class="label label-info">{{ 'Hold' }}</span>
                                                @elseif ($item->order_status == 4)
                                                    <span class="label label-info">{{ 'Shipped' }}</span>
                                                @elseif ($item->order_status == 5)
                                                    <span class="label label-success">{{ 'Delivered' }}</span>
                                                @elseif ($item->order_status == 6)
                                                    <span class="label label-warning">{{ 'Partial-Delivered' }}</span>
                                                @endif

                                            </div>
                                        </td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <div class="text-center">

                                                @if ($item->payment_status == 2)
                                                    <span
                                                        class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                @elseif($item->payment_status == 0)
                                                    <span
                                                        class="payment_status label label-danger">{{ 'Due' }}</span>
                                                @elseif($item->payment_status == 1)
                                                    <span
                                                        class="payment_status label label-success">{{ 'Paid' }}</span>
                                                @endif

                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left"><button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li><a href="" class="duplicate_pos"><i
                                                                    class="fa fa-plus-square"></i>
                                                                Duplicate Sale</a></li>
                                                        <li><a href="{{ route('admin.pos.printReciept', $item->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> View Receipt</a></li>
                                                        <li><a href="" onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#saleDetails"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details Modal</a>
                                                        </li>
                                                        <li><a href="{{ route('admin.sales.view', $item->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Sale
                                                                Details</a></li>
                                                        <li><a href=""
                                                                onClick="paymentDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#payment"><i
                                                                    class="fa fa-money"></i> View
                                                                Payments</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#addPaymentForm"
                                                                onClick="addPayment({{ $item->id }})">
                                                                <i class="fa fa-money"></i>
                                                                Add Payment</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-archive"></i>
                                                                Packing List</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-truck"></i> Add
                                                                Delivery</a></li>
                                                        @can('pos-edit')
                                                            <li><a href="" class="sledit"><i class="fa fa-edit"></i>
                                                                    Edit Sale</a>
                                                            </li>
                                                        @endcan
                                                        <li><a href="" class="email_receipt" data-id="2277"
                                                                data-email-address=""><i class="fa fa-envelope"></i> Email
                                                                Sale</a></li>
                                                        <li><a href=""><i class="fa fa-angle-double-left"></i>
                                                                Return Sale</a>
                                                        </li>
                                                        @can('pos-delete')
                                                            <li><a href="#" class="po" title="<b>Delete Sale</b>"
                                                                    data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href=''>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                    rel="popover"><i class="fa fa-trash-o"></i> Delete
                                                                    Sale</a></li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Total</th>
                                    <th rowspan="1" colspan="6">
                                        <div class="text-right">
                                            {{ number_format($grand_total, 2) }}
                                        </div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div class="text-right">{{ number_format($paid, 2) }}</div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div class="text-right">{{ number_format($balance, 2) }}</div>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $pos_orders->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    <div class="modal fade" id="saleDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="sale_details_content"></span>

            </div>
        </div>
    </div>
    <div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Payment Details</h4>
                </div>
                <div class="modal-body">

                    <span id="payment_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addPaymentForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.sales.payment') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Please fill in the information below. The field labels marked with * are required input fields.
                        </p>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group has-feedback">
                                    <label for="date">Date *</label>
                                    <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                        class="form-control" id="date">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="reference_no">Reference No</label>
                                    <input type="text" name="reference_no" value="" class="form-control"
                                        id="reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div id="payments">

                            <div class="well well-sm well_1">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="payment">
                                                <div class="form-group has-feedback">
                                                    <label for="amount">Amount *</label>
                                                    <input name="amount" type="number" id="amount" value=""
                                                        class="form-control" onClick="amount_null()"
                                                        onkeyup="maxValue()">
                                                    <input type="hidden" id="old_due_amount" name="old_due_amount"
                                                        value="">
                                                    <input type="hidden" id="paid_amount" name="paid_amount"
                                                        value="">
                                                    <input type="hidden" id="total_amount" name="total_amount"
                                                        value="">
                                                    <input type="hidden" id="customerId" name="customer_id"
                                                        value="">
                                                    <input type="hidden" id="sId" name="sales_id" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group has-feedback">
                                                <label for="paid_by">Paying by *</label>
                                                <select name="paid_by" id="paid_by" class="form-control"
                                                    onchange="payingBy()">
                                                    <option value="cash">Cash</option>
                                                    <option value="Bkash">Bkash</option>
                                                    <option value="Nagad">Nagad</option>
                                                    <option value="Rocket">Rocket</option>
                                                    <option value="gift_card">Gift Card</option>
                                                    <option value="CC">Credit Card</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <span id="credit_card"></span>

                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="attachment">Attachment</label>
                            <span class="file-input file-input-new">
                                <div class="input-group ">
                                    <div class="input-group-btn">
                                        <input id="attachment" type="file" data-browse-label="Browse ..."
                                            name="userfile" data-show-upload="false" data-show-preview="false"
                                            class="form-control file">
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="note">Note</label>
                            <div class="">
                                <textarea name="note" cols="40" rows="10" class="form-control" id="note" dir="ltr"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Add Payment" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Add Payment --}}
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        function posSaleDetails(saletId) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.pos.show', 'saletId') }}',
                    type: 'GET',
                    data: {
                        id: saletId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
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

                    $("#sale_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function paymentDetails(salesId) {
            // console.log(salesId);
            $.ajax({
                    url: '{{ URL::route('admin.sales.histroy', 'salesId') }}',
                    type: 'GET',
                    data: {
                        id: salesId
                    },

                })

                .done(function(data) {

                    $("#payment_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function addPayment(paymentId) {
            // console.log(paymentId);
            var paid_by = document.getElementById('paid_by').value;
            $.ajax({
                    url: '{{ URL::route('admin.sales.get', 'paymentId') }}',
                    type: 'GET',
                    data: {
                        id: paymentId
                    },

                })

                .done(function(data) {
                    $("#amount").val(data.due);
                    $("#old_due_amount").val(data.due);
                    $("#paid_amount").val(data.paid);
                    $("#total_amount").val(data.total_amount);
                    $("#customerId").val(data.customer_id);
                    $("#sId").val(data.id);
                    // console.log(data.id);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>
                        </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>   
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>   
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else {
                ht = '';
                $("#credit_card").html(ht);
            }
        }
    </script>
@endpush

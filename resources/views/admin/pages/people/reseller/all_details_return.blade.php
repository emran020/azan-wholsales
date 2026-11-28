@extends('admin.layouts.master')
@section('title')
    Customer Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Reports</a></li>
                <li><a href="">Customers Report</a></li>
                <li class="active">{{ $customer->name }}</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 20/03/2022 16:03 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="small-box padding1010 col-sm-4 bblue">
                                <h3>{{ number_format($data['total_amount'], 2) }}</h3>

                                <p>Sales Amount</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 bdarkGreen">
                                <h3>{{ number_format($data['total_payment_amount'], 2) }}</h3>

                                <p>Total Paid</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 borange">
                                <h3>{{ number_format($data['total_amount'] - $data['total_return_amount'] - $data['total_payment_amount'], 2) }}
                                </h3>

                                <p>Due Amount</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 bblue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_sales'] }}</h3>

                                                <p>Total Sales</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 blightBlue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>0</h3>

                                                <p>Total Quotations</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 borange">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_return'] }}</h3>

                                                <p>Total Returns</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul id="myTab" class="nav nav-tabs no-print">
                <li class=""><a href="#sales-con" class="tab-grey">Sales</a></li>
                <li class="active"><a href="#return-con" class="tab-grey">Return</a></li>
                <li class=""><a href="#payments-con" class="tab-grey">Balance</a></li>
            </ul>

            <div class="tab-content">
                <div id="sales-con" class="tab-pane">

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#form').hide();
                            $('.toggle_down').click(function() {
                                $("#form").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#form").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Sales Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="pdf" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="xls" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="form" style="display: none;">

                                        <form action="{{ route('admin.customer.sales_report') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <select name="warehouse_id" class="form-control select input-xs"
                                                            id="warehouse_id" data-placeholder="Select Warehouse"
                                                            tabindex="-1" title="Warehouse">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            @forelse ($data['warehouse'] as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label>
                                                        <input type="date" name="start_date" id="start_date"
                                                            class="form-control validate" value="" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="end_date" id="end_date"
                                                            class="form-control validate" value="{{ date('Y-m-d') }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label for=""> &nbsp;</label>
                                                    <div class="controls">
                                                        <input type="submit" name="submit_sale_report" value="Submit"
                                                            class="btn btn-primary btn-block input-xs">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">

                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
                                            <thead>
                                                <tr role="row">
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Biller</th>
                                                    <th>Customer</th>
                                                    <th>Warehouse</th>
                                                    <th>Quantity</th>
                                                    <th>Grand Total</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>
                                                    <th>Payment Status</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $grand_qty = 0;
                                                $total = 0;
                                                $total_paid = 0;
                                                $total_due = 0;
                                            @endphp

                                            <tbody>
                                                @forelse ($data['sales'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            {{ $item->order_date }}</td>
                                                        <td class="text-center" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            @php
                                                                $extrastr = $item->id;
                                                                if (strlen($item->id) < 6) {
                                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                            } @endphp
                                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                        </td>
                                                        <td class="text-center" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            {{ Auth::user()->name }}</td>
                                                        <td class="text-center" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            {{ $item->customer ? ucfirst($item->customer->name) : $item->name }}
                                                        </td>
                                                        <td class="text-center" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            {{ $item->warehouse->name }}</td>
                                                        <td class="text-right" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            @php
                                                                $grand_qty += $item->total_qty;
                                                            @endphp
                                                            <strong>{{ $item->total_qty }}</strong>
                                                        </td>
                                                        <td class="text-right" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            @php
                                                                $total += $item->grand_total;
                                                            @endphp
                                                            <strong>{{ $item->grand_total }}</strong>
                                                        </td>
                                                        <td class="text-right" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            @php
                                                                $total_paid += $item->paid;
                                                            @endphp
                                                            <strong>{{ $item->paid }}</strong>
                                                        </td>
                                                        <td class="text-right" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            @php
                                                                $total_due += $item->due;
                                                            @endphp
                                                            <strong>{{ $item->due }}</strong>
                                                        </td>
                                                        <td class="text-center" class="text-center"
                                                            onClick="saleDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            <div class="text-center">

                                                                @if ($item->payment_status == 2)
                                                                    <span class="label label-warning">
                                                                        {{ 'Partial' }}</span>
                                                                @elseif($item->payment_status == 0)
                                                                    <span class="label label-danger">
                                                                        {{ 'Due' }}</span>
                                                                @elseif($item->payment_status == 1)
                                                                    <span class="label label-success">
                                                                        {{ 'Paid' }}</span>
                                                                @endif

                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td>No Data Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot class="">
                                                <tr class="active">
                                                    <th colspan="6" class="text-right">Total :</th>
                                                    <th>
                                                        <div class="text-right">{{ number_format($grand_qty, 2) }}
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="text-right">{{ number_format($total, 2) }}</div>
                                                    </th>
                                                    <th>
                                                        <div class="text-right">{{ number_format($total_paid, 2) }}
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="text-right">{{ number_format($total_due, 2) }}
                                                        </div>
                                                    </th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="return-con" class="tab-pane active">
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#return').hide();
                            $('.toggle_down').click(function() {
                                $("#return").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#return").slideUp();
                                return false;
                            });
                        });
                    </script>
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Return Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="pdf" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="xls" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="return" style="display: none;">

                                        <form action="{{ route('admin.customer.return_report') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <select name="warehouse" class="form-control select input-xs"
                                                            id="warehouse" data-placeholder="Select Warehouse"
                                                            tabindex="-1" title="Warehouse">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            @forelse ($data['warehouse'] as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label>
                                                        <input type="date" name="start_date" id="start_date"
                                                            class="form-control validate" value="" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="end_date" id="end_date"
                                                            class="form-control validate" value="{{ date('Y-m-d') }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label for=""> &nbsp;</label>
                                                    <div class="controls">
                                                        <input type="submit" name="submit_sale_report" value="Submit"
                                                            class="btn btn-primary btn-block input-xs">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-condensed table-hover table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Warehouse</th>
                                                    <th>Note</th>
                                                    <th>Resone for cancelation</th>
                                                    <th>Quantity</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @php
                                                    $total_return_qty = 0;
                                                    $total_return_amnt = 0;
                                                @endphp
                                                @forelse ($data['return'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->return_date }}</td>
                                                        <td class="text-center">
                                                            @php
                                                                $ordId = '';
                                                                if ($item->order) {
                                                                    $extrastr = $item->order->id;
                                                                    if (strlen($item->order->id) < 6) {
                                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                                                                    }
                                                                    $ordId = 'ORD-' . date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id;
                                                                }
                                                            @endphp
                                                            {{ $ordId }}
                                                        </td>
                                                        <td class="text-center">{{ $item->warehouse->name }}</td>
                                                        <td>{!! $item->return_note !!}</td>
                                                        <td>{!! $item->reson_for_cancellation !!}</td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_return_qty += $item->total_qty;
                                                            @endphp
                                                            <strong>{{ $item->total_qty }}</strong>
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_return_amnt += $item->total_amount;
                                                            @endphp
                                                            <strong>{{ number_format($item->total_amoun, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td>No data available in table</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th colspan="6" class="text-right">Total :</th>
                                                    <th class="text-right">{{ $total_return_qty }}</th>
                                                    <th class="text-right">{{ number_format($total_return_amnt, 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="payments-con" class="tab-pane">

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#payform').hide();
                            $('.paytoggle_down').click(function() {
                                $("#payform").slideDown();
                                return false;
                            });
                            $('.paytoggle_up').click(function() {
                                $("#payform").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box payments-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Customer Payments Report
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="pdf1" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="xls1" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="payform" style="display: none;">

                                        <form action="">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label> <input type="date"
                                                            name="pay_start_date" value="" class="form-control"
                                                            id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="pay_end_date"
                                                            value="{{ date('Y-m-d') }}" class="form-control"
                                                            id="end_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""> &nbsp;</label>
                                                        <div class="controls">
                                                            <input type="submit" name="submit_payment_report"
                                                                value="Submit" class="btn btn-primary btn-block input-xs">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table dataTable">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Sales Amount</th>
                                                    <th>Return Amount</th>
                                                    <th>Payment Amount</th>
                                                    <th>Amount Blance</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $payment_total_amount = 0;
                                                $return_total_amount = 0;
                                                $order_total_amount = 0;
                                                $total_return_without_order_id = 0;
                                                $blance_amount = 0;
                                            @endphp
                                            <tbody>
                                                @forelse ($data['customer_payment'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->date }}</td>
                                                        <td class="text-center">
                                                            @php
                                                                $ordId = '';
                                                                if ($item->order) {
                                                                    $extrastr = $item->order->id;
                                                                    if (strlen($item->order->id) < 6) {
                                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                                                                    }
                                                                    $ordId = 'ORD-' . date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id;
                                                                }
                                                            @endphp
                                                            {{ $ordId }}
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                if ($item->order) {
                                                                    $order_amount = $item->order ? $item->order->grand_total : 0;
                                                                } else {
                                                                    $order_amount = 0;
                                                                }
                                                                $order_total_amount += $order_amount;
                                                            @endphp
                                                            {{ number_format($order_amount, 2) }}
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                if ($item->order) {
                                                                    if ($item->order->product_returns) {
                                                                        $return_total = 0;
                                                                        foreach ($item->order->product_returns as $return) {
                                                                            $return_total += $return->total_amount;
                                                                        }
                                                                        $return_total_amount += $return_total;
                                                                    }
                                                                } else {
                                                                    $return_total = 0;
                                                                    $return_total_amount = 0;
                                                                }
                                                                $net_order_amount = $order_amount - $return_total;
                                                            @endphp
                                                            {{ number_format($return_total, 2) }}
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                $payment_total_amount += $item->amount;
                                                            @endphp
                                                            {{ number_format($item->amount, 2) }}
                                                        </td>
                                                        <td class="">
                                                            <div class="text-right">
                                                                @php
                                                                    $blance_amount += $item->amount - $net_order_amount;
                                                                @endphp
                                                                {{ number_format($item->amount - $net_order_amount, 2) }}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td>No Data Found</td>
                                                    </tr>
                                                @endforelse
                                                <tr>
                                                    <th colspan="3"></th>
                                                    <th class="text-right">{{ number_format($order_total_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($return_total_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($blance_amount, 2) }}</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="7">Following the return value without order id</th>
                                                </tr>
                                                @forelse ($data['return_without_order_id'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->return_date }}</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_return_without_order_id += $item->total_amount;
                                                            @endphp
                                                            {{ number_format($item->total_amount, 2) }}
                                                        </td>
                                                        <td></td>
                                                        <td class="text-right">{{ number_format($item->total_amount, 2) }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="text-right" colspan="3">Total :</th>
                                                    <th class="text-right">
                                                        {{ number_format($order_total_amount, 2) }}</th>
                                                    <th class="text-right">
                                                        {{ number_format($return_total_amount + $total_return_without_order_id, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($blance_amount + $total_return_without_order_id, 2) }}
                                                    </th>
                                                </tr>
                                                {{-- <tr>
                                                    <th class="text-right" colspan="6">Balance</th>
                                                    <th class="text-right">
                                                        {{ number_format($blance_amount + $total_return_without_order_id,2) }}
                                                    </th>
                                                </tr> --}}
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
            <script type="text/javascript">
                $(document).ready(function() {
                    $('#pdf').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "";
                        return false;
                    });
                    $('#xls').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "";
                        return false;
                    });
                    $('#image').click(function(event) {
                        event.preventDefault();
                        html2canvas($('.sales-table'), {
                            onrendered: function(canvas) {
                                openImg(canvas.toDataURL());
                            }
                        });
                        return false;
                    });
                    $('#pdf1').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "";
                        return false;
                    });
                    $('#xls1').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "";
                        return false;
                    });
                    $('#image1').click(function(event) {
                        event.preventDefault();
                        html2canvas($('.payments-table'), {
                            onrendered: function(canvas) {
                                openImg(canvas.toDataURL());
                            }
                        });
                        return false;
                    });
                });
            </script>
            <div class="clearfix"></div>
        </div>
    </div>
    </div>
    {{-- End Insert Modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    <script>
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

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
    </script>
@endsection

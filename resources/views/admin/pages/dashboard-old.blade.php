@extends('admin.layouts.master')
@section('title')
    Admin Panel
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li class="active">Dashboard</li>
                <li class="right_log hidden-xs">
                    Your IP Address 127.0.0.1 <span class='hidden-sm'>( Last login at:
                        27/09/2021 10:07 IP: 103.98.206.78 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            @include('admin.alert_message')

            <div class="alerts-con"></div>
            <div class="box" style="margin-bottom: 15px;">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Overview Chart
                    </h2>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-md-12">
                            <p class="introtext">Stock Overview Chart including monthly
                                sales with product tax and order tax (columns), purchases
                                (line) and current stock value by cost and price (pie). You
                                can save the graph as jpg, png and pdf.</p>

                            <div id="ov-chart" style="width:100%; height:450px;"></div>
                            <p class="text-center">You can change chart by clicking the
                                chart legend. Click any legend above to show/hide it in
                                chart.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-lg-12">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa fa-th"></i><span class="break"></span>Quick Links</h2>
                        </div>
                        <div class="box-content">
                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bblue white quick-button small" href="{{ route('admin.products.index') }}">
                                    <i class="fa fa-barcode"></i>

                                    <p>Products</p>
                                </a>
                            </div>
                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bdarkGreen white quick-button small" href="{{ route('admin.sales.index') }}">
                                    <i class="fa fa-heart"></i>

                                    <p>Sales</p>
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="blightOrange white quick-button small"
                                    href="{{ route('admin.quotations.index') }}">
                                    <i class="fa fa-heart-o"></i>

                                    <p>Quotations</p>
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bred white quick-button small" href="{{ route('admin.purchase.index') }}">
                                    <i class="fa fa-star"></i>

                                    <p>Purchases</p>
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bpink white quick-button small" href="{{ route('admin.transfer.index') }}">
                                    <i class="fa fa-star-o"></i>

                                    <p>Transfers</p>
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bgrey white quick-button small" href="{{ route('admin.customers.index') }}">
                                    <i class="fa fa-users"></i>

                                    <p>Customers</p>
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bgrey white quick-button small" href="{{ route('admin.suppliers.index') }}">
                                    <i class="fa fa-users"></i>

                                    <p>Suppliers</p>
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="blightBlue white quick-button small"
                                    href="{{ route('admin.notifications.index') }}">
                                    <i class="fa fa-comments"></i>

                                    <p>Notifications</p>
                                    <!--<span class="notification green">4</span>-->
                                </a>
                            </div>

                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bblue white quick-button small" href="{{ route('admin.users.index') }}">
                                    <i class="fa fa-group"></i>
                                    <p>Users</p>
                                </a>
                            </div>
                            <div class="col-lg-1 col-md-2 col-xs-6">
                                <a class="bblue white quick-button small" href="{{ route('admin.system_settings') }}">
                                    <i class="fa fa-cogs"></i>

                                    <p>Settings</p>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-12">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-tasks"></i> Latest Five
                            </h2>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-12">

                                    <ul id="dbTab" class="nav nav-tabs">
                                        <li class=""><a href="#sales">Sales</a></li>
                                        <li class=""><a href="#quotes">Quotations</a></li>
                                        <li class=""><a href="#purchases">Purchases</a></li>
                                        <li class=""><a href="#transfers">Transfers</a></li>
                                        <li class=""><a href="#customers">Customers</a></li>
                                        <li class=""><a href="#suppliers">Suppliers</a></li>
                                    </ul>

                                    <div class="tab-content">

                                        <div id="sales" class="tab-pane fade in">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="sales-tbl" cellpadding="0" cellspacing="0"
                                                            border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:30px !important;">#</th>
                                                                    <th>Date</th>
                                                                    <th>Order No</th>
                                                                    <th>Customer</th>
                                                                    <th>Status</th>
                                                                    <th>Total</th>
                                                                    <th>Payment</th>
                                                                    <th>Paid</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($sales as $item)
                                                                    <tr>
                                                                        <td class="text-center">{{ $loop->iteration }}
                                                                        </td>
                                                                        <td class="text-center">{{ $item->order_date }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            @php
                                                                                $extrastr = $item->id;
                                                                                if (strlen($item->id) < 6) {
                                                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                            } @endphp
                                                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                                        </td>
                                                                        <td>{{ $item->name }}</td>
                                                                        <td>
                                                                            <div class="text-center">
                                                                                @if ($item->order_status == 0)
                                                                                    <span
                                                                                        class="row_status label label-danger">{{ 'Canceled' }}</span>
                                                                                @elseif ($item->order_status == 1)
                                                                                    <span
                                                                                        class="row_status label label-info">{{ 'Pending' }}</span>
                                                                                @elseif ($item->order_status == 2)
                                                                                    <span
                                                                                        class="row_status label label-info">{{ 'Confirm' }}</span>
                                                                                @elseif ($item->order_status == 3)
                                                                                    <span
                                                                                        class="row_status label label-info">{{ 'Hold' }}</span>
                                                                                @elseif ($item->order_status == 4)
                                                                                    <span
                                                                                        class="row_status label label-info">{{ 'Shipped' }}</span>
                                                                                @elseif ($item->order_status == 5)
                                                                                    <span
                                                                                        class="row_status label label-success">{{ 'Delivered' }}</span>
                                                                                @elseif ($item->order_status == 6)
                                                                                    <span
                                                                                        class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                                                                                @endif
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <strong>{{ number_format($item->grand_total, 2) }}</strong>
                                                                        </td>
                                                                        <td>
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
                                                                        <td class="text-right">
                                                                            <strong>{{ number_format($item->paid, 2) }}</strong>
                                                                        </td>
                                                                    </tr>

                                                                @empty
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div id="quotes" class="tab-pane fade">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="quotes-tbl" cellpadding="0" cellspacing="0"
                                                            border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:30px !important;">#</th>
                                                                    <th>Date</th>
                                                                    <th>Quotation No</th>
                                                                    <th>Customer</th>
                                                                    <th>Status</th>
                                                                    <th>Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($quotations as $item)
                                                                    <tr>
                                                                        <td class="text-center">{{ $loop->iteration }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ $item->quotation_date }}</td>
                                                                        <td class="text-center">
                                                                            @php
                                                                                $extrastr = $item->id;
                                                                                if (strlen($item->id) < 6) {
                                                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                            } @endphp
                                                                            QTN-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                                        </td>
                                                                        <td>{{ $item->customer ? $item->customer->name : '' }}
                                                                        </td>
                                                                        <td>
                                                                            <div class="text-center">
                                                                                @if ($item->order_status == '0')
                                                                                    <span
                                                                                        class="label label-danger">Canceled</span>
                                                                                @elseif ($item->order_status == '1')
                                                                                    <span
                                                                                        class="label label-info">Pending</span>
                                                                                @elseif ($item->order_status == '2')
                                                                                    <span
                                                                                        class="label label-success">Completed</span>
                                                                                @endif
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <strong>{{ number_format($item->grand_total, 2) }}</strong>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    Data Not Found!
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div id="purchases" class="tab-pane fade in">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="purchases-tbl" cellpadding="0" cellspacing="0"
                                                            border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:30px !important;">#</th>
                                                                    <th>Date</th>
                                                                    <th>Purchase No</th>
                                                                    <th>Supplier</th>
                                                                    <th>Status</th>
                                                                    <th>Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($purchases as $item)
                                                                    <tr id="2586" class="purchase_link">
                                                                        <td class="text-center">{{ $loop->iteration }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ $item->purchase_date }}</td>
                                                                        <td class="text-center">
                                                                            @php
                                                                                $extrastr = $item->id;
                                                                                if (strlen($item->id) < 6) {
                                                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                            } @endphp
                                                                            PRS-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                                        </td>
                                                                        <td>{{ $item->supplier->name }}</td>
                                                                        <td>
                                                                            <div class="text-center">
                                                                                @if ($item->status == '0')
                                                                                    <span
                                                                                        class="label label-danger">Canceled</span>
                                                                                @elseif ($item->status == '1')
                                                                                    <span
                                                                                        class="label label-info">Pending</span>
                                                                                @elseif ($item->status == '2')
                                                                                    <span
                                                                                        class="label label-warning">Partial</span>
                                                                                @elseif ($item->status == '3')
                                                                                    <span
                                                                                        class="label label-success">Recived</span>
                                                                                @endif
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <strong>{{ number_format($item->total_amount, 2) }}</strong>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    Data Not Found!
                                                                @endforelse


                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div id="transfers" class="tab-pane fade">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="transfers-tbl" cellpadding="0" cellspacing="0"
                                                            border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:30px !important;">#</th>
                                                                    <th>Date</th>
                                                                    <th>Transfer No</th>
                                                                    <th>From</th>
                                                                    <th>To</th>
                                                                    <th>Status</th>
                                                                    <th>Total Quantity</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($transfers as $item)
                                                                    <tr>
                                                                        <td class="text-center">{{ $loop->iteration }}
                                                                        </td>
                                                                        <td class="text-center">{{ $item->date }}</td>
                                                                        <td class="text-center">
                                                                            @php
                                                                                $extrastr = $item->id;
                                                                                if (strlen($item->id) < 6) {
                                                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                                }
                                                                            @endphp
                                                                            TRF-{{ date('Ymd', strtotime($item->date)) . '-' . $extrastr . $item->id }}
                                                                        </td>
                                                                        <td>{{ ucfirst($item->warehouse ? ucfirst($item->warehouse->name) : '') }}
                                                                        </td>
                                                                        <td>{{ ucfirst($item->toWarehouse ? ucfirst($item->toWarehouse->name) : '') }}
                                                                        </td>
                                                                        <td>
                                                                            <div class="text-center">
                                                                                @if ($item->transfer_status == '0')
                                                                                    <span
                                                                                        class="label label-danger">Canceled</span>
                                                                                @elseif ($item->transfer_status == '1')
                                                                                    <span
                                                                                        class="label label-info">Pending</span>
                                                                                @elseif ($item->transfer_status == '2')
                                                                                    <span
                                                                                        class="label label-success">Completed</span>
                                                                                @endif

                                                                            </div>
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <strong>{{ $item->quantity }}</strong>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    Data Not Found!
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div id="customers" class="tab-pane fade in">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="customers-tbl" cellpadding="0" cellspacing="0"
                                                            border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:30px !important;">#</th>
                                                                    <th>Name</th>
                                                                    <th>Email</th>
                                                                    <th>Phone</th>
                                                                    <th>Address</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($customers as $item)
                                                                    <tr>
                                                                        <td>{{ $loop->iteration }}</td>
                                                                        <td>{{ $item->name }}</td>
                                                                        <td>{{ $item->email }}</td>
                                                                        <td>{{ $item->phone }}</td>
                                                                        <td>{{ $item->customer_address ? $item->customer_address->address : '' }}
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    Data Not Found!
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div id="suppliers" class="tab-pane fade">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="suppliers-tbl" cellpadding="0" cellspacing="0"
                                                            border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:30px !important;">#</th>
                                                                    <th>Company</th>
                                                                    <th>Name</th>
                                                                    <th>Email</th>
                                                                    <th>Phone</th>
                                                                    <th>Address</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($suppliers as $item)
                                                                    <tr>
                                                                        <td>{{ $loop->iteration }}</td>
                                                                        <td>{{ $item->company }}</td>
                                                                        <td>{{ $item->name }}</td>
                                                                        <td>{{ $item->email }}</td>
                                                                        <td>{{ $item->phone }}</td>
                                                                        <td>{{ $item->address }}</td>
                                                                    </tr>
                                                                @empty
                                                                    Data Not Found!
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>


                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <div class="row" style="margin-bottom: 15px;">
                <div class="col-sm-6">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-line-chart"></i>Best
                                Sellers (Oct-2021) </h2>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="lmbschart" style="width:100%; height:450px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-line-chart"></i>Best
                                Sellers (Sep-2021) </h2>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="bschart" style="width:100%; height:450px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('.order').click(function() {
                window.location.href = 'admin/orders/view/' + $(
                    this).attr('id') + '#comments';
            });
            $('.invoice').click(function() {
                window.location.href = 'admin/orders/view/' + $(
                    this).attr('id');
            });
            $('.quote').click(function() {
                window.location.href = 'admin/quotes/view/' + $(
                    this).attr('id');
            });
        });
    </script>

    <style type="text/css" media="screen">
        .tooltip-inner {
            max-width: 500px;
        }
    </style>
    <script src="{{ asset('admin') }}/js/hc/highcharts.js"></script>
    <script type="text/javascript">
        $(function() {
            Highcharts.getOptions().colors = Highcharts.map(Highcharts
                .getOptions().colors,
                function(color) {
                    return {
                        radialGradient: {
                            cx: 0.5,
                            cy: 0.3,
                            r: 0.7
                        },
                        stops: [
                            [0, color],
                            [1, Highcharts.Color(color).brighten(-
                                0.3).get('rgb')]
                        ]
                    };
                });
            $('#ov-chart').highcharts({
                chart: {},
                credits: {
                    enabled: false
                },
                title: {
                    text: ''
                },
                xAxis: {
                    categories: ["Dec-2020", "Jan-2021", "Feb-2021",
                        "Mar-2021", "Apr-2021", "May-2021",
                        "Jun-2021", "Jul-2021", "Aug-2021",
                        "Sep-2021"
                    ]
                },
                yAxis: {
                    min: 0,
                    title: ""
                },
                tooltip: {
                    shared: true,
                    followPointer: true,
                    formatter: function() {
                        if (this.key) {
                            return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' +
                                this.key + '<br><strong>' +
                                currencyFormat(this.y) +
                                '</strong> (' + formatNumber(
                                    this.percentage) + '%)';
                        } else {
                            var s =
                                '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h2 style="margin-top:0;">' +
                                this.x +
                                '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                            $.each(this.points, function() {
                                s += '<tr><td style="color:{series.color};padding:0">' +
                                    this.series.name +
                                    ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                    currencyFormat(this
                                        .y) +
                                    '</b></td></tr>';
                            });
                            s += '</table></div>';
                            return s;
                        }
                    },
                    useHTML: true,
                    borderWidth: 0,
                    shadow: false,
                    valueDecimals: site.settings.decimals,
                    style: {
                        fontSize: '14px',
                        padding: '0',
                        color: '#000000'
                    }
                },
                series: [{
                        type: 'column',
                        name: 'Sold Product Tax',
                        data: [0.0000, 0.0000, 0.0000, 0.0000,
                            0.0000, 0.0000, 0.0000, 0.0000,
                            0.0000, 0.0000
                        ]
                    },
                    {
                        type: 'column',
                        name: 'Order Tax',
                        data: [0.0000, 0.0000, 0.0000, 0.0000,
                            0.0000, 0.0000, 0.0000, 0.0000,
                            0.0000, 0.0000
                        ]
                    },
                    {
                        type: 'column',
                        name: 'Sales',
                        data: [49985.0000, 4353350.0000,
                            10506901.0000, 12496475.0000,
                            10486091.0000, 6758717.0000,
                            12110552.0000, 10238845.0000,
                            13883329.0000, 20915888.0000
                        ]
                    }, {
                        type: 'spline',
                        name: 'Purchases',
                        data: [3716484.0000, 53281936.0000,
                            33478450.0000, 17329905.0000,
                            22857807.6000, 18041743.0000,
                            33487072.0000, 14003601.0000,
                            21375450.0000, 30931766.2500
                        ],
                        marker: {
                            lineWidth: 2,
                            states: {
                                hover: {
                                    lineWidth: 4
                                }
                            },
                            lineColor: Highcharts.getOptions()
                                .colors[3],
                            fillColor: 'white'
                        }
                    }, {
                        type: 'spline',
                        name: 'Purchased Product Tax',
                        data: [0.0000, 0.0000, 0.0000, 0.0000,
                            0.0000, 0.0000, 0.0000, 0.0000,
                            0.0000, 0.0000
                        ],
                        marker: {
                            lineWidth: 2,
                            states: {
                                hover: {
                                    lineWidth: 4
                                }
                            },
                            lineColor: Highcharts.getOptions()
                                .colors[3],
                            fillColor: 'white'
                        }
                    }, {
                        type: 'pie',
                        name: 'Stock Value',
                        data: [
                            ['', 0],
                            ['', 0],
                            ['Stock Value by Price',
                                1168126923.00000000
                            ],
                            ['Stock Value by Cost',
                                90305162.50000000
                            ],
                        ],
                        center: [80, 42],
                        size: 80,
                        showInLegend: false,
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            });
        });
    </script>

    <script type="text/javascript">
        $(function() {
            $('#lmbschart').highcharts({
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                credits: {
                    enabled: false
                },
                xAxis: {
                    type: 'category',
                    labels: {
                        rotation: -60,
                        style: {
                            fontSize: '13px'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
                    }
                },
                legend: {
                    enabled: false
                },
                series: [{
                    name: 'Sold',
                    data: [
                        ['Nior No Transfer Matte Lipstick 18<br>(8985442145)',
                            774.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 02<br>(8715654284)',
                            725.0000
                        ],
                        ['The Body Shop Vitamin C Glow Boosting Moisturising Cream 50ml<br>(5028197880477)',
                            628.0000
                        ],
                        ['The Body Shop Strawberry Lip Balm 10ml<br>(5028197551827)',
                            542.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 10<br>(6584825145)',
                            461.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 19<br>(1245854158)',
                            458.0000
                        ],
                        ['The Body Shop Raspberry Lip Balm 10ml<br>(5028197558338)',
                            418.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 40<br>(1500122207)',
                            414.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 25<br>(1248145300)',
                            409.0000
                        ],
                        ['Nature Republic Soothing & Moisture Aloe Vera 92% Soothing Gel 300ml<br>(8806173420377)',
                            409.0000
                        ],
                    ],
                    dataLabels: {
                        enabled: true,
                        rotation: -90,
                        color: '#000',
                        align: 'right',
                        y: -25,
                        style: {
                            fontSize: '12px'
                        }
                    }
                }]
            });

            $('#bschart').highcharts({
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                credits: {
                    enabled: false
                },
                xAxis: {
                    type: 'category',
                    labels: {
                        rotation: -60,
                        style: {
                            fontSize: '13px'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
                    }
                },
                legend: {
                    enabled: false
                },
                series: [{
                    name: 'Sold',
                    data: [
                        ['Nior No Transfer Matte Lipstick 18<br>(8985442145)',
                            774.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 02<br>(8715654284)',
                            725.0000
                        ],
                        ['The Body Shop Vitamin C Glow Boosting Moisturising Cream 50ml<br>(5028197880477)',
                            628.0000
                        ],
                        ['The Body Shop Strawberry Lip Balm 10ml<br>(5028197551827)',
                            542.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 10<br>(6584825145)',
                            461.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 19<br>(1245854158)',
                            458.0000
                        ],
                        ['The Body Shop Raspberry Lip Balm 10ml<br>(5028197558338)',
                            418.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 40<br>(1500122207)',
                            414.0000
                        ],
                        ['Nior No Transfer Matte Lipstick 25<br>(1248145300)',
                            409.0000
                        ],
                        ['Nature Republic Soothing & Moisture Aloe Vera 92% Soothing Gel 300ml<br>(8806173420377)',
                            409.0000
                        ],
                    ],
                    dataLabels: {
                        enabled: true,
                        rotation: -90,
                        color: '#000',
                        align: 'right',
                        y: -25,
                        style: {
                            fontSize: '12px'
                        }
                    }
                }]
            });
        });
    </script>

    <!-- dashboard chart -->
    <script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/chart.js"></script>

    <!-- unkown js -->
    {{-- <script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/unknown.js" charset="UTF-8"></script> --}}
@endpush
@push('select2_scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush

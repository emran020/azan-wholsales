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
                <li class="active">{{ $customer?->name }}</li>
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
                                <h3>{{ number_format(floor($data['net_sales_amount'])) }}</h3>

                                <p>Net Sales Amount</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 bdarkGreen">
                                <h3>{{ number_format(floor($data['total_payment_amount'])) }}</h3>

                                <p>Total Payment</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 {{ $data['due_amount'] < 0 ? 'bblue' : 'borange' }}">
                                <h3>
                                    {{ number_format(abs(floor($data['due_amount']))) }}
                                </h3>

                                @if ($data['due_amount'] < 0)
                                    <p>Advance Paid</p>
                                @else
                                    <p>Due Amount</p>
                                @endif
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
                                                <h3>{{ $data['total_quotations'] }}</h3>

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
            @include('admin.alert_message')

            <div class="box" style="border-top: 3px solid #3c8dbc; margin-bottom: 10px;">
                <div class="box-body">
                    <form id="global-filter-form" action="{{ route('admin.customer.details', $customer->id) }}" method="get">
                        <input type="hidden" name="active_tab" id="global-filter-active-tab" value="{{ request('active_tab', 'balance') }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="filter_start_date">Start Date</label>
                                    <input type="date" name="start_date" id="filter_start_date"
                                        class="form-control" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="filter_end_date">End Date</label>
                                    <input type="date" name="end_date" id="filter_end_date"
                                        class="form-control" value="{{ request('end_date')  ?? date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-sm-3" id="global-warehouse-filter">
                                <div class="form-group">
                                    <label for="filter_warehouse_id">Warehouse</label>
                                    <select name="warehouse_id" class="form-control select input-xs"
                                        id="filter_warehouse_id" data-placeholder="All Warehouses">
                                        <option value="">All Warehouses</option>
                                        @forelse ($data['warehouse'] as $item)
                                            <option value="{{ $item->id }}" {{ request('warehouse_id') == $item->id ? 'selected' : '' }}>
                                                {{ ucfirst($item->name) }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3" id="balance-warehouse-filter">
                                <div class="form-group">
                                    <label for="filter_balance_warehouse_id">Warehouse</label>
                                    <select name="balance_warehouse_id" class="form-control select input-xs"
                                        id="filter_balance_warehouse_id" data-placeholder="All Warehouses">
                                        <option value="">All Warehouses</option>
                                        <option value="wholesale" {{ request('balance_warehouse_id') == 'wholesale' ? 'selected' : '' }}>Wholesale Only</option>
                                        @forelse ($data['warehouse'] as $item)
                                            <option value="{{ $item->id }}" {{ request('balance_warehouse_id') == $item->id ? 'selected' : '' }}>
                                                {{ ucfirst($item->name) }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label for="">&nbsp;</label>
                                <div class="controls row" style="margin: 0; padding: 0;">
                                    <div class="col-xs-6" style="padding-left: 0; padding-right: 5px;">
                                        <button type="submit" class="btn btn-primary btn-block input-xs"><i class="fa fa-filter"></i> Filter</button>
                                    </div>
                                    <div class="col-xs-6" style="padding-right: 0; padding-left: 5px;">
                                        <a href="{{ route('admin.customer.details', $customer->id) }}" class="btn btn-danger btn-block input-xs"><i class="fa fa-refresh"></i> Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <ul id="myTab" class="nav nav-tabs no-print">
                <li class="{{ request('active_tab') == 'balance' || !request('active_tab') ? 'active' : '' }}"><a href="#payments-con" data-toggle="tab" class="tab-grey">Balance</a></li>
                <li class="{{ request('active_tab') == 'sales' ? 'active' : '' }}"><a href="#sales-con" data-toggle="tab" class="tab-grey">Sales</a></li>
                <li class="{{ request('active_tab') == 'return' ? 'active' : '' }}"><a href="#return-con" data-toggle="tab" class="tab-grey">Return</a></li>
                <li class="{{ request('active_tab') == 'payment' ? 'active' : '' }}"><a href="#wholesale-payment-con" data-toggle="tab" class="tab-grey">Payment</a></li>
            </ul>

            <div class="tab-content">
                <div id="sales-con" class="tab-pane {{ request('active_tab') == 'sales' ? 'active' : '' }}">

                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Sales Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_sales_report_xlxs.salesXLXS', [$customer->id] + request()->all()) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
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

                                    <div class="clearfix"></div>

                                    <div class="table-responsive">

                                        <table id="sales-table"
                                            class="table table-bordered table-hover table-striped table-condensed reports-table">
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
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $sl = 1;
                                                $grand_qty = 0;
                                                $total = 0;
                                                $total_paid = 0;
                                                $total_due = 0;
                                            @endphp

                                            <tbody>
                                                @foreach ($data['sales'] as $item)
                                                        <tr>
                                                            <td class="text-center">{{ $sl++ }}</td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order_date }}</td>
                                                            <td class="text-center">
                                                                ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . sprintf('%07d', $item->id) }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->user ? ucfirst($item->user->name) : 'N/A' }}</td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->customer ? ucfirst($item->customer->name) : 'N/A' }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails"
                                                                data-warehouse-id="{{ $item->warehouse_id }}">
                                                                {{ ucfirst($item->warehouse->name) }}</td>
                                                            <td class="text-right"
                                                                 onClick="saleDetails({{ $item->id }})"
                                                                 data-toggle="modal" data-target="#modalDetails">
                                                                @php $grand_qty += $item->total_qty; @endphp
                                                                <strong>{{ $item->total_qty }}</strong>
                                                            </td>
                                                            <td class="text-right"
                                                                 onClick="saleDetails({{ $item->id }})"
                                                                 data-toggle="modal" data-target="#modalDetails">
                                                                @php $total += $item->grand_total; @endphp
                                                                <strong>{{ $item->grand_total }}</strong>
                                                            </td>
                                                            <td class="text-right"
                                                                 onClick="saleDetails({{ $item->id }})"
                                                                 data-toggle="modal" data-target="#modalDetails">
                                                                @php $total_paid += $item->paid; @endphp
                                                                <strong>{{ $item->paid }}</strong>
                                                            </td>
                                                            <td class="text-right"
                                                                 onClick="saleDetails({{ $item->id }})"
                                                                 data-toggle="modal" data-target="#modalDetails">
                                                                @php $total_due += $item->due; @endphp
                                                                <strong>{{ $item->due }}</strong>
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">

                                                                    @if ($item->payment_status == 2 && $item->due != 0)
                                                                 <span
                                                                     class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                             @elseif($item->payment_status == 0)
                                                                 <span
                                                                     class="payment_status label label-danger">{{ 'Due' }}</span>
                                                             @elseif($item->payment_status == 1 || $item->due == 0)
                                                                 <span
                                                                     class="payment_status label label-success">{{ 'Paid' }}</span>
                                                             @endif

                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-center">
                                                                    <div class="btn-group text-left">
                                                                        <button type="button"
                                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                                            data-toggle="dropdown">Actions <span
                                                                                class="caret"></span></button>
                                                                        <ul class="dropdown-menu pull-right"
                                                                            role="menu">
                                                                            <li>
                                                                                <a
                                                                                    href="{{ route('admin.sales.view', $item->id) }}"><i
                                                                                        class="fa fa-file-text-o"></i> Sale
                                                                                    Details</a>
                                                                            </li>
                                                                            <li><a href=""
                                                                                    onClick="paymentDetails({{ $item->id }})"
                                                                                    data-toggle="modal"
                                                                                    data-target="#payment"><i
                                                                                        class="fa fa-money"></i> View
                                                                                    Payments</a></li>
                                                                            @if ($item->payment_status == 1 || $item->order_status == 0 || in_array($item->warehouse_id, [2,3]))
                                                                            @else
                                                                                <li><a href="" data-toggle="modal"
                                                                                        data-target="#addPaymentForm"
                                                                                        onClick="addPayment({{ $item->id }})"><i
                                                                                            class="fa fa-money"></i> Add
                                                                                        Payment</a>
                                                                                </li>
                                                                            @endif
                                                                            <li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
                                                                                    target="_blank"><i
                                                                                        class="fa fa-print"></i> Print
                                                                                    invoice</a>
                                                                            </li>
                                                                            <li><a href="" data-toggle="modal"
                                                                                    data-target="#myModal"><i
                                                                                        class="fa fa-envelope"></i>
                                                                                    Email Sale </a>
                                                                            </li>
                                                                            </ul>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="">
                                                <tr class="active">
                                                    <th colspan="6" class="text-right">Total :</th>
                                                    <th class="text-right">{{ $grand_qty }}</th>
                                                    <th class="text-right">{{ number_format($total, 2) }}</th>
                                                    <th class="text-right">{{ number_format($total_paid, 2) }}</th>
                                                    <th class="text-right">{{ number_format($total_due, 2) }}</th>
                                                    <th></th>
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
                <div id="return-con" class="tab-pane {{ request('active_tab') == 'return' ? 'active' : '' }}">
                    <div class="box return-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Return Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_return_report_xlxs.returnXLXS', [$customer->id] + request()->all()) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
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

                                    <div class="clearfix"></div>
                                    <div class="table-responsive">
                                        <table id="return-table" class="table table-bordered table-condensed table-hover table-striped">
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
                                                @foreach ($data['return'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->return_date }}</td>
                                                        <td onClick="returnProductDetails({{ $item->id }})" class="text-center" style="cursor: pointer;">
                                                            @php
                                                                $ordId = $item->order 
                                                                    ? 'ORD-' . date('Ymd', strtotime($item->order->order_date)). '-'.sprintf('%07d',$item->order->id)
                                                                    : 'ORDWOID-' . date('Ymd', strtotime($item->return_date)) . '-' . sprintf('%07d', $item->id);
                                                            @endphp
                                                            {{ $ordId }}
                                                        </td>
                                                        <td class="text-center" data-warehouse-id="{{ $item->warehouse_id ?? '' }}">{{ $item->warehouse?->name ? ucfirst($item->warehouse->name) : '' }}</td>
                                                        <td>{!! $item->return_note !!}</td>
                                                        <td>{!! $item->reson_for_cancellation !!}</td>
                                                        <td class="text-right">
                                                            <strong>{{ $item->total_qty }}</strong>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong>{{ number_format($item->total_amount, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                @endforeach

                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th colspan="6" class="text-right">Total :</th>
                                                    <th class="text-right">{{ $data['overall_return_qty'] }}</th>
                                                    <th class="text-right">{{ number_format($data['overall_return_amount'], 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="payments-con" class="tab-pane {{ request('active_tab') == 'balance' || !request('active_tab') ? 'active' : '' }}">

                    <div class="box balance-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Balance Report
                            </h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_balance_report_xlxs.balanceXLXS', [$customer->id] + request()->all()) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_balance_report_pdf.balancePDF', [$customer->id] + request()->all()) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image2" class="tip" title=""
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

                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <table id="balance-table"
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Track ID</th>
                                                    <th>Sales Amount</th>
                                                    <th>Paid Amount</th>
                                                    <th>Return</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $transactions = [];
                                                $sales_full_total_amount = 0;
                                                $sales_return_total_amount = 0;
                                                $payment_total_amount = 0;
                                                $b_w_id = request('balance_warehouse_id');

                                                // 1. Sales (which may have linked payments and returns)
                                                foreach ($data['sales'] as $item) {
                                                    if ($b_w_id === 'wholesale' && !in_array($item->warehouse_id, [2, 3])) continue;
                                                    if ($b_w_id && $b_w_id !== 'wholesale' && $item->warehouse_id != $b_w_id) continue;

                                                    if ($item->order_status != 0) {
                                                        $payment = $item->customer_payment ? $item->customer_payment->order_payment_amount : 0;
                                                        $return = $item->product_return ? $item->product_return->order_return_amount : 0;
                                                        $full_amount = $item->grand_total + $return;
                                                        
                                                        $sales_full_total_amount += $full_amount;
                                                        $sales_return_total_amount += $return;
                                                        $payment_total_amount += $payment;

                                                        $extrastr = $item->id;
                                                        if (strlen($item->id) < 7) {
                                                            $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                        }
                                                        $ordId = 'ORD-' . date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id;

                                                        $transactions[] = [
                                                            'date' => date('Y-m-d', strtotime($item->order_date)),
                                                            'id' => $item->id,
                                                            'warehouse_id'=>$item->warehouse_id,
                                                            'track_id' => $ordId,
                                                            'type' => 'Sale',
                                                            'total_amount' => $full_amount,
                                                            'payment' => $payment,
                                                            'return' => 0,
                                                            'obj' => $item,
                                                            'sort_date' => date('Y-m-d', strtotime($item->order_date)),
                                                            'sale_id' => $item->id,
                                                            'row_priority' => 1
                                                        ];

                                                        if ($return > 0) {
                                                            $return_id = $item->id;
                                                            $return_date = $item->order_date;
                                                            
                                                            $transactions[] = [
                                                                'date' => date('Y-m-d', strtotime($return_date)),
                                                                'id' => $return_id,
                                                                'sale_id' => $item->id,
                                                                'warehouse_id'=>$item->warehouse_id,
                                                                'sale_track_id' => $ordId,
                                                                'track_id' => 'RTN-' . date('Ymd', strtotime($return_date)) . '-' . sprintf('%06d', $return_id) . ' (Linked)',
                                                                'type' => 'Return',
                                                                'total_amount' => 0,
                                                                'payment' => 0,
                                                                'return' => $return,
                                                                'obj' => null,
                                                                'sort_date' => date('Y-m-d', strtotime($return_date)),
                                                                'row_priority' => 2
                                                            ];
                                                        }
                                                    }
                                                }

                                                // 2. Returns without order id
                                                foreach ($data['return_without_order_id'] as $item) {
                                                    if ($b_w_id === 'wholesale' && !in_array($item->warehouse_id, [2, 3])) continue;
                                                    if ($b_w_id && $b_w_id !== 'wholesale' && $item->warehouse_id != $b_w_id) continue;

                                                    $sales_return_total_amount += $item->total_amount;

                                                    $transactions[] = [
                                                        'date' => date('Y-m-d', strtotime($item->return_date)),
                                                        'id' => $item->id,
                                                        'warehouse_id'=>$item->warehouse_id,
                                                        'track_id' => 'ORDWOID-' . date('Ymd', strtotime($item->return_date)) . '-' . sprintf('%06d', $item->id),
                                                        'type' => 'Return <br><small>(Return without order)</small>',
                                                        'total_amount' => 0,
                                                        'payment' => 0,
                                                        'return' => $item->total_amount,
                                                        'obj' => $item,
                                                        'sort_date' => date('Y-m-d', strtotime($item->return_date)),
                                                        'sale_id' => null,
                                                        'row_priority' => 1
                                                    ];
                                                }

                                                // 3. Payments without order id
                                                foreach ($data['payment_without_order_id'] as $item) {
                                                    if ($b_w_id === 'wholesale' && !in_array($item->warehouse_id, [2, 3])) continue;
                                                    if ($b_w_id && $b_w_id !== 'wholesale' && $item->warehouse_id != $b_w_id) continue;

                                                    $date = $item->date ?? $item->created_at;
                                                    $payment_total_amount += $item->amount;

                                                    $transactions[] = [
                                                        'date' => date('Y-m-d', strtotime($date)),
                                                        'id' => $item->id,
                                                        'warehouse_id'=>$item->warehouse_id,
                                                        'track_id' => 'PYM-' . date('Ymd', strtotime($date)) . '-' . sprintf('%06d', $item->id),
                                                        'type' => 'Payment <br><small>(Payment without order)</small>',
                                                        'total_amount' => 0,
                                                        'payment' => $item->amount,
                                                        'return' => 0,
                                                        'obj' => $item,
                                                        'sort_date' => date('Y-m-d', strtotime($date)),
                                                        'sale_id' => null,
                                                        'row_priority' => 1
                                                    ];
                                                }

                                                // 4. Wholesale bulk payments
                                                foreach ($data['wholesale_payments'] as $item) {
                                                    if ($b_w_id && $b_w_id !== 'wholesale') continue;

                                                    $date = $item->date ?? $item->created_at;
                                                    $payment_total_amount += $item->amount;

                                                    $transactions[] = [
                                                        'date' => date('Y-m-d', strtotime($date)),
                                                        'id' => $item->id,
                                                        'warehouse_id' => null,
                                                        'track_id' => $item->reference_no ?? ('WH-PYM-' . date('Ymd', strtotime($date)) . '-' . sprintf('%06d', $item->id)),
                                                        'type' => 'Wholesale Payment',
                                                        'total_amount' => 0,
                                                        'payment' => $item->amount,
                                                        'return' => 0,
                                                        'obj' => $item,
                                                        'sort_date' => date('Y-m-d', strtotime($date)),
                                                        'sale_id' => null,
                                                        'row_priority' => 1
                                                    ];
                                                }

                                                // Sort transactions by date ascending, then by track_id ascending
                                                usort($transactions, function($a, $b) {
                                                    $dateCmp = strtotime($a['sort_date']) <=> strtotime($b['sort_date']);
                                                    if ($dateCmp !== 0) {
                                                        return $dateCmp;
                                                    }

                                                    $a_pid = $a['sale_id'] ?? -1;
                                                    $b_pid = $b['sale_id'] ?? -1;

                                                    if ($a_pid !== $b_pid) {
                                                        return $a_pid <=> $b_pid;
                                                    }

                                                    $priorityCmp = $a['row_priority'] <=> $b['row_priority'];
                                                    if ($priorityCmp !== 0) {
                                                        return $priorityCmp;
                                                    }

                                                    return strcmp($a['track_id'], $b['track_id']);
                                                });

                                                // Prepend opening balance row if a start_date filter is active
                                                $openingBalance = $data['opening_balance'] ?? 0;
                                                if (request('start_date')) {
                                                    array_unshift($transactions, [
                                                        'date' => '',
                                                        'id' => null,
                                                        'warehouse_id'=>null,
                                                        'track_id' => 'Opening Balance',
                                                        'type' => 'Opening Balance',
                                                        'total_amount' => 0,
                                                        'payment' => 0,
                                                        'return' => 0,
                                                        'obj' => null,
                                                        'sort_date' => '0000-00-00',
                                                        'sale_id' => null,
                                                        'row_priority' => 0
                                                    ]);
                                                }
                                                $balance_amount = $openingBalance;
                                            @endphp
                                            <tbody>
                                                @foreach ($transactions as $index => $row)
                                                    @php
                                                    if($row['warehouse_id'] == 2 || $row['warehouse_id'] == 3){
                                                        $balance_amount += floor($row['total_amount']) - floor($row['return']);
                                                    }else{
                                                        $balance_amount += floor($row['total_amount']) - floor($row['payment']) - floor($row['return']);
                                                    }
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td class="text-center">{{ $row['date'] }}</td>
                                                        <td class="text-center" {!! $row['type'] == 'Sale' ? 'onClick="saleDetails(' . $row['id'] . ')" data-toggle="modal" data-target="#modalDetails" style="color:blue; cursor:pointer;"' : '' !!}>
                                                            @if ($row['type'] == 'Return' && isset($row['sale_id']))
                                                                {{ $row['track_id'] }}
                                                                <br>
                                                                <span onClick="saleDetails({{ $row['sale_id'] }})" data-toggle="modal" data-target="#modalDetails" style="color:blue; cursor:pointer; font-size: 11px;">
                                                                    ({{ $row['sale_track_id'] }})
                                                                </span>
                                                            @else
                                                                {{ $row['track_id'] }}
                                                                {!! strpos($row['type'], '<br>') !== false ? '<br>' . explode('<br>', $row['type'])[1] : '' !!}
                                                            @endif
                                                        </td>
                                                        <td class="text-right">
                                                            {{ $row['total_amount'] > 0 ? number_format(floor($row['total_amount'])) : '' }}
                                                        </td>
                                                        <td class="text-right">
                                                            @if($row['warehouse_id'] ==2 || $row['warehouse_id'] ==3)
                                                                
                                                            @else
                                                                {{ $row['payment'] > 0 ? number_format(floor($row['payment'])) : '' }}
                                                            @endif
                                                        </td>
                                                        <td class="text-right">
                                                            {{ $row['return'] > 0 ? number_format(floor($row['return'])) : '' }}
                                                        </td>
                                                        <td class="text-right">
                                                            @if($balance_amount < 0)
                                                                {{ number_format(abs(floor($balance_amount))) }}
                                                            @else
                                                                {{ number_format(floor($balance_amount)) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                @php
                                                    $footer_sales = collect($transactions)->sum('total_amount');
                                                    $footer_payment = collect($transactions)->filter(fn($r) => !in_array($r['warehouse_id'] ?? null, [2, 3], true))->sum('payment');
                                                    $footer_return = collect($transactions)->sum('return');
                                                    $footer_balance = $balance_amount;
                                                @endphp
                                                <tr class="active">
                                                    <th class="text-right" colspan="3">Grand Total :</th>
                                                    <th class="text-right">
                                                        {{ number_format(floor($footer_sales)) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format(floor($footer_payment)) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format(floor($footer_return)) }}
                                                    </th>
                                                    <th class="text-right text-primary">
                                                        @if($footer_balance < 0)
                                                            {{ number_format(abs(floor($footer_balance))) }} <span class="label label-info">Advance</span>
                                                        @else
                                                            {{ number_format(floor($footer_balance)) }} @if($footer_balance > 0)<span class="label label-warning">Due</span>@endif
                                                        @endif
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="wholesale-payment-con" class="tab-pane {{ request('active_tab') == 'payment' ? 'active' : '' }}">

                    <div class="box payment-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Wholesale Payment History</h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="image3" class="tip" title=""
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

                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <table id="wholesale-payment-table"
                                            class="table table-bordered table-hover table-striped table-condensed reports-table">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Reference No</th>
                                                    <th>Amount</th>
                                                    <th>Paid By</th>
                                                    <th>Phone</th>
                                                    <th>Note</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data['wholesale_payments'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->date }}</td>
                                                        <td class="text-center">{{ $item->reference_no ??  'PAY-' . date('Ymd', strtotime($item->date)) . '-' . strtoupper(substr($item->id, -6)) }}</td>
                                                        <td class="text-right">
                                                            <a href="javascript:void(0)" onClick="wholesalePaymentSales({{ $item->id }})" data-toggle="modal" data-target="#wholesalePaymentSalesModal" style="color:blue; cursor:pointer;">
                                                                {{ number_format($item->amount, 2) }}
                                                            </a>
                                                        </td>
                                                        <td class="text-center">{{ ucfirst($item->paid_by ?? 'N/A') }}</td>
                                                        <td class="text-center">{{ $item->phone ?? 'N/A' }}</td>
                                                        <td class="text-center">{{ $item->note ?? 'N/A' }}</td>
                                                        <td class="text-center">
                                                            <a href="{{ route('admin.customer.payment.invoice', $item->id) }}">
                                                                <i class="fa fa-print"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                            <tfoot>
                                                <tr class="active">
                                                    <th colspan="3" class="text-right">Total :</th>
                                                    <th class="text-right">{{ number_format($data['overall_wholesale_payment_total'], 2) }}</th>
                                                    <th colspan="4"></th>
                                                </tr>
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
                    // $('#image').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.sales-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image').click(function() {
                        html2canvas($('.sales-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'sales-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // $('#image1').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.return-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image1').click(function() {
                        html2canvas($('.return-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'return-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // $('#image2').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.payments-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image2').click(function() {
                        html2canvas($('.payments-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'payments-report.jpg';
                                a.click();
                            }
                        });
                    });
                    $('#image3').click(function() {
                        html2canvas($('.payment-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'wholesale-payment-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // Set active tab on global filter form submit
                    $('#global-filter-form').on('submit', function() {
                        var activeTab = $('.nav-tabs .active a').attr('href');
                        if (activeTab) {
                            var tabName = activeTab.replace('#', '').replace('-con', '');
                            if (tabName === 'wholesale-payment') tabName = 'payment';
                            if (tabName === 'payments') tabName = 'balance';
                            $('#global-filter-active-tab').val(tabName);
                        }
                    });

                    // Toggle warehouse filter visibility based on active tab
                    function toggleWarehouseFilter() {
                        var activeTab = $('.nav-tabs .active a').attr('href');
                        if (activeTab === '#sales-con' || activeTab === '#return-con') {
                            $('#global-warehouse-filter').show();
                            $('#balance-warehouse-filter').hide();
                        } else if(activeTab === '#payments-con') {
                            $('#balance-warehouse-filter').show();
                            $('#global-warehouse-filter').hide();
                        } else {
                            $('#global-warehouse-filter').hide();
                            $('#balance-warehouse-filter').hide();
                        }
                    }
                    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                        toggleWarehouseFilter();
                    });
                    toggleWarehouseFilter();

                    $('#sales-table').DataTable({
                        "order": [[ 1, "desc" ]],
                        "iDisplayLength": 10
                    });
                    $('#return-table').DataTable({
                        "order": [[ 1, "desc" ]],
                        "iDisplayLength": 10
                    });
                    $('#balance-table').DataTable({
                        "order": [[ 1, "desc" ]],
                        "iDisplayLength": 100
                    });
                    $('#wholesale-payment-table').DataTable({
                        "order": [[ 1, "desc" ]],
                        "iDisplayLength": 10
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
    {{-- Start Insert Modal --}}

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
                {{-- Start Add Payment --}}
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
                                                        onkeyup="maxValue()" required>
                                                    <input type="hidden" id="old_due_amount" name="old_due_amount"
                                                        value="">
                                                    <input type="hidden" id="paid_amount" name="paid_amount"
                                                        value="">
                                                    <input type="hidden" id="total_amount" name="total_amount"
                                                        value="">
                                                    <input type="hidden" id="customerId" name="customer_id"
                                                        value="">
                                                    <input type="hidden" id="warehouseId" name="warehouse_id" value="">
                                                    <input type="hidden" id="sId" name="sales_id" value="">
                                                    <input type="hidden" id="from-customer-panel" name="from_customer_panel" value="{{'yes'}}">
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
                                                    <option value="Bank Transfer">Bank Transfer</option>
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
                                <input type="hidden" id="customerlist" name="customerlist" value="yes">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Add Payment" class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                    </div>
                </form>
                {{-- End Add Payment --}}
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Payment Details --}}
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
    {{-- End Payment Details --}}

    {{-- Start Wholesale Payment Sales Modal --}}
    <div class="modal fade" id="wholesalePaymentSalesModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <span id="wholesale_payment_sales_content"></span>
            </div>
        </div>
    </div>
    {{-- End Wholesale Payment Sales Modal --}}

    {{-- Start Return Product Details Modal --}}
    <div class="modal fade" id="ReturnModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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

                        <span id="return_details_content"></span>


                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
{{-- End Return Product Details Modal --}}
    @push('scripts')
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

            function amount_null() {
                document.getElementById('amount').value = '';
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
                        $("#amount").val(data.result.due);
						$("#amount").attr("max", data.result.due); // Set the max value here
                        $("#old_due_amount").val(data.result.due);
                        $("#paid_amount").val(data.result.paid);
                        $("#total_amount").val(data.result.grand_total);
                        $("#customerId").val(data.result.customer_id);
                        $("#warehouseId").val(data.result.warehouse_id);
                        $("#sId").val(data.result.id);
                        // console.log(data.id);
						maxValue(data.result.due);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function wholesalePaymentSales(id) {
                $.ajax({
                        url: '{{ URL::route('admin.customers-payment.wholesale_sales', 'replacement_id') }}'.replace('replacement_id', id),
                        type: 'GET',
                    })
                    .done(function(data) {
                        $("#wholesale_payment_sales_content").html(data.html);
                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function paymentDetails(salesId) {
                // console.log(salesId);
                $.ajax({
                        url: "{{ URL::route('admin.sales.histroy', 'salesId') }}",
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

            $(window).on('load', function() {
                // Insert HTML content into a specific element
                $('#yourElementId').html('<p>This is the new HTML content!</p>');
            });
			function maxValue() {
				const amountInput = document.getElementById('amount');
				const max = parseFloat(amountInput.max);
				const value = parseFloat(amountInput.value);

				if (value > max) {
					amountInput.value = max;
					alert("Amount cannot exceed the due amount: " + max);
				}
			}
            $(document).ready(function() {
                var activeTab = '{{ request('active_tab') }}';
                if (activeTab) {
                    var tabMap = {
                        'balance': 'payments-con',
                        'sales': 'sales-con',
                        'return': 'return-con',
                        'payment': 'wholesale-payment-con'
                    };
                    var target = tabMap[activeTab] || activeTab + '-con';
                    $('.nav-tabs a[href="#' + target + '"]').tab('show');
                }
            });
        function returnProductDetails(Id) {
                $.ajax({
                    url: '{{ route('admin.return.modal', ':id') }}'.replace(':id', Id),
                    type: 'GET',
                    data: {
                        id: Id
                    },
                    success: function(data) {
                        $("#return_details_content").html(data.html);
                        $("#ReturnModalDetails").modal("show");
                        // console.log(data);

                    },
                    error: function() {
                        alert("Server not responding...");
                    }
                });
            }

            function printModalContent() {
                var printContents = document.getElementById("return_details_content").innerHTML;
                var originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            }
        </script>
    @endpush
@endsection

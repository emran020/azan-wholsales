@extends('admin.layouts.master')
@section('title')
    Supplier Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Reports</a></li>
                <li><a href="">Supplier Report</a></li>
                <li class="active">{{ $supplier->name }}</li>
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
                    @php
                        $net_purchase_amount = $data['net_purchase_amount'] ?? ($data['total_amount'] - $data['discount_amount'] - ($data['purchase_return_without_purchase_id_sum'] ?? 0));
                        $total_payment_amount = $data['total_payment_amount'] ?? 0;
                        $due_amount = $data['due_amount'] ?? ($net_purchase_amount - $total_payment_amount);
                    @endphp
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="small-box padding1010 col-sm-4 bblue">
                                <h3>{{ number_format(floor($data['net_purchase_amount'])) }}</h3>
                                <p>Net Purchase Amount</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 bdarkGreen">
                                <h3>{{ number_format(floor($data['total_payment_amount'])) }}</h3>
                                <p>Total Payment</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 {{ $data['due_amount'] < 0 ? 'bblue' : 'borange' }}">
                                <h3>{{ number_format(abs(floor($data['due_amount']))) }}</h3>
                                @if ($data['due_amount'] < 0)
                                    <p>Advance Amount</p>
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
                                                <h3>{{ $data['total_purchase'] }}</h3>

                                                <p>Total Purchase</p>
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

            <div class="row" style="margin-bottom: 15px;">
                <div class="col-lg-12">
                    <div id="unified-form">
                        <form action="{{ route('admin.supplier.details', $supplier->id) }}" method="get">
                            <input type="hidden" name="active_tab" id="active_tab_input" value="{{ request('active_tab', 'balance') }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="control-label" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" class="form-control select input-xs"
                                            id="warehouse_id" data-placeholder="Select Warehouse"
                                            tabindex="-1" title="Warehouse">
                                            <option value="">All Warehouses</option>
                                            @forelse ($data['warehouse'] as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ request('warehouse_id') == $item->id ? 'selected' : '' }}>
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
                                            class="form-control validate"
                                            value="{{ request('start_date') }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" id="end_date"
                                            class="form-control validate"
                                            value="{{ request('end_date') ?? (request('start_date') ? date('Y-m-d', strtotime(request('start_date') . ' -1 day')) : date('Y-m-d')) }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <label for=""> &nbsp;</label>
                                    <div class="controls row" style="margin: 0; padding: 0;">
                                        <div class="col-xs-6" style="padding-left: 0; padding-right: 5px;">
                                            <button type="submit" class="btn btn-primary btn-block input-xs"><i class="fa fa-filter"></i> Filter</button>
                                        </div>
                                        <div class="col-xs-6" style="padding-right: 0; padding-left: 5px;">
                                            <a href="{{ route('admin.supplier.details', $supplier->id) }}" class="btn btn-danger btn-block input-xs"><i class="fa fa-refresh"></i> Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @include('admin.alert_message')
            <ul id="myTab" class="nav nav-tabs no-print">
             <li class="{{ request('active_tab') == 'balance' || !request('active_tab') ? 'active' : '' }}"><a href="#balance-con" data-toggle="tab" class="tab-grey">Balance</a></li>
                <li class="{{ request('active_tab') == 'purchase' ? 'active' : '' }}"><a href="#purchase-con" data-toggle="tab" class="tab-grey">Purchase</a></li>
                <li class="{{ request('active_tab') == 'return' ? 'active' : '' }}"><a href="#return-con" data-toggle="tab" class="tab-grey">Purchase Return</a></li>
                <li class="{{ request('active_tab') == 'payment' ? 'active' : '' }}"><a href="#payment-con" data-toggle="tab" class="tab-grey">Payment</a></li>
            </ul>

            <div class="tab-content">
                <div id="purchase-con" class="tab-pane {{ request('active_tab') == 'purchase' ? 'active' : '' }}">

                    <div class="box purchase-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Purchase Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_purchase_report_xlxs.purchasesXLXS', array_merge(['id' => $supplier->id], request()->all())) }}"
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
                                    <div class="table-responsive">
                                        <div>
                                            <table id="purchase-table"
                                                class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Date</th>
                                                        <th>Purchase ID</th>
                                                        <th>Biller</th>
                                                        <th>Warehouse</th>
                                                        <th>Quantity</th>
                                                        <th>Grand Total</th>
                                                        <th>Paid</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $total_purchase_qty = 0;
                                                        $total_purchase_amount = 0;
                                                        $total_purchase_paid = 0;
                                                        $total_purchase_due = 0;
                                                         $total_purchase_advance = 0;

                                                    @endphp
                                                    @foreach ($data['purchase'] as $item)
                                                        <tr>
                                                            <td class="text-center"
                                                                onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->purchase_date }}</td>
                                                            <td class="text-center"
                                                                onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $prsId = '';
                                                                    if ($item->id) {
                                                                        $extrastr = $item->id;
                                                                        if (strlen($item->id) < 6) {
                                                                            $extrastr = substr(
                                                                                '000000',
                                                                                0,
                                                                                floor(6 - strlen($item->id)),
                                                                            );
                                                                        } else {
                                                                            $extrastr = substr(
                                                                                '0000000',
                                                                                0,
                                                                                floor(7 - strlen($item->id)),
                                                                            );
                                                                        }
                                                                        $prsId =
                                                                            'PRS-' .
                                                                            date(
                                                                                'Ymd',
                                                                                strtotime($item->purchase_date),
                                                                            ) .
                                                                            '-' .
                                                                            $extrastr .
                                                                            $item->id;
                                                                    }
                                                                @endphp
                                                                {{ $prsId }}
                                                            </td>
                                                            <td onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                                                            <td onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                                                            </td>
                                                            <td class="text-right"
                                                                onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_purchase_qty += $item->total_qty;
                                                                @endphp
                                                                {{ $item->total_qty }}</td>
                                                            <td class="text-right"
                                                                onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_purchase_amount += $item->net_total_amount;
                                                                @endphp
                                                                {{ $item->net_total_amount }}</td>
                                                            <td class="text-right"
                                                                onClick="purchaseDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $paid_amount = $item->supplier_payment->supplier_payment_amount ?? 0;
                                                                    $total_purchase_paid += $paid_amount;
                                                                @endphp
                                                                {{ number_format($paid_amount, 2) }}</td>
                                                            <td>
                                                                <div class="text-center">
                                                                    <div class="btn-group text-left">
                                                                        <button type="button"
                                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                                            data-toggle="dropdown">Actions
                                                                            <span class="caret">
                                                                            </span>
                                                                        </button>
                                                                        <ul class="dropdown-menu pull-right"
                                                                            role="menu">
                                                                            <li>
                                                                                <a
                                                                                    href="{{ route('admin.purchase.show', $item->id) }}">
                                                                                    <i class="fa fa-file-text-o">
                                                                                    </i> Purchase Details
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href=""
                                                                                    onClick="paymentDetails({{ $item->id }})"
                                                                                    data-toggle="modal"
                                                                                    data-target="#payment">
                                                                                    <i class="fa fa-money">
                                                                                    </i> View Payments
                                                                                </a>
                                                                            </li>
                                                                            @if ($item->payment_status == 1 || $item->status == 0)
                                                                            @else
                                                                                <li>
                                                                                    <a href="" data-toggle="modal"
                                                                                        data-target="#addPaymentForm"
                                                                                        onClick="addPayment({{ $item->id }})">
                                                                                        <i class="fa fa-money">
                                                                                        </i> Add Payment
                                                                                    </a>

                                                                                </li>
                                                                            @endif

                                                                            <li>
                                                                                <a
                                                                                    href="{{ route('admin.purchase.printInvoice', $item->id) }}">
                                                                                    <i class="fa fa-print">
                                                                                    </i> Print Purchase Invoice
                                                                                </a>
                                                                            </li>

                                                                            @if ($item->payment_status == 1 || $item->payment_status == 2 || $item->status == 0 || $item->status == 2)
                                                                            @else
                                                                                <li>
                                                                                    <a class="" href="#"
                                                                                        class="po"
                                                                                        title="<b>Delete Purchase</b>"
                                                                                        rel="popover"
                                                                                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit(); }">
                                                                                        <i class="fa fa-trash-o"></i>
                                                                                        Delete Purchase
                                                                                    </a>
                                                                                    <form method="POST"
                                                                                        id="delete-form-{{ $item->id }}"
                                                                                        action="{{ route('admin.purchase.destroy', [$item->id]) }}">
                                                                                        {{ csrf_field() }}
                                                                                        <input type="hidden"
                                                                                            name="_method" value="DELETE">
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
                                                        <th colspan="5" class="text-right">Total :</th>
                                                        <th class="text-right">{{ number_format($total_purchase_qty, 2) }}</th>
                                                        <th class="text-right">{{ number_format($total_purchase_amount, 2) }}</th>
                                                        <th class="text-right">{{ number_format($total_purchase_paid, 2) }}</th>

                                                        <th colspan="2"></th>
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

                <div id="return-con" class="tab-pane {{ request('active_tab') == 'return' ? 'active' : '' }}">
                    <div class="box return-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Purchase Return Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_return_report_xlxs.returnXLXS', array_merge(['id' => $supplier->id], request()->all())) }}"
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
                                    <div class="table-responsive">
                                        <table id="purchase-return-table" class="table table-bordered table-condensed table-hover table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Purchase ID</th>
                                                    <th>Biller</th>
                                                    <th>Warehouse</th>
                                                    <th>Resone for cancelation</th>
                                                    <th>Note</th>
                                                    <th>Quantity</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @php
                                                    $total_prs_qty = 0;
                                                    $total_prs_amnt = 0;
                                                @endphp
                                                @foreach ($data['purchase_return'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">
                                                            {{ $item->purchase_return_date }}</td>
                                                        <td class="text-center"
                                                            onClick="purchaseDetails({{ $item->purchase_id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            @php
                                                                $prsReturnId = '';
                                                                if ($item->purchase_id) {
                                                                    $extrastr = $item->purchase_id;
                                                                    if (strlen($item->purchase_id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->purchase_id)),
                                                                        );
                                                                    } else {
                                                                        $extrastr = substr(
                                                                            '0000000',
                                                                            0,
                                                                            floor(7 - strlen($item->purchase_id)),
                                                                        );
                                                                    }
                                                                    $prsReturnId =
                                                                        'PRS-' .
                                                                        date(
                                                                            'Ymd',
                                                                            strtotime($item->purchase->purchase_date),
                                                                        ) .
                                                                        '-' .
                                                                        $extrastr .
                                                                        $item->purchase_id;
                                                                } else {
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->id)),
                                                                        );
                                                                    } else {
                                                                        $extrastr = substr(
                                                                            '0000000',
                                                                            0,
                                                                            floor(7 - strlen($item->id)),
                                                                        );
                                                                    }
                                                                    $prsReturnId =
                                                                        'PRSWO-' .
                                                                        date(
                                                                            'Ymd',
                                                                            strtotime($item->purchase_return_date),
                                                                        ) .
                                                                        '-' .
                                                                        $extrastr .
                                                                        $item->id;
                                                                }
                                                            @endphp
                                                            {{ $prsReturnId }}
                                                        </td>
                                                        <td onClick="purchaseDetails({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                            {{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                                                        <td>
                                                            {{ ucfirst($item->warehouse->name) }}</td>
                                                        <td>
                                                            {{ $item->reson_for_cancellation }}</td>
                                                        <td>
                                                            {{ $item->return_note }}</td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_prs_qty += $item->total_qty;
                                                            @endphp
                                                            {{ $item->total_qty }}</td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_prs_amnt += $item->total_amount;
                                                            @endphp
                                                            {{ number_format($item->total_amount, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="7" class="text-right">Total :</th>
                                                    <th class="text-right">{{ number_format($total_prs_qty, 2) }}</th>
                                                    <th class="text-right">{{ number_format($total_prs_amnt, 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="balance-con" class="tab-pane {{ request('active_tab') == 'balance' || !request('active_tab') ? 'active' : '' }}">

                    <div class="box balance-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Balance Report
                            </h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="image2" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_balance_report_pdf.returnPDF', array_merge(['id' => $supplier->id], request()->all())) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_balance_report_xlxs.balanceXLXS', array_merge(['id' => $supplier->id], request()->all())) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table 
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table">

                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Track ID</th>
                                                    <th>Purchase Amount</th>
                                                    <th>Paid Amount</th>
                                                    <th>Return</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $transactions = [];
                                                $purchase_full_total_amount = 0;
                                                $purchase_return_total_amount = 0;
                                                $payment_total_amount = 0;

                                                // 1. Purchases (which may have linked payments and returns)
                                                foreach ($data['supplier_payment'] as $item) {
                                                    $payment = $item->supplier_payment ? $item->supplier_payment->supplier_payment_amount : 0;
                                                    $return = $item->purchase_return ? $item->purchase_return->purchase_return_amount : 0;
                                                    $full_amount = $item->total_amount + $return - $item->discount_amount;
                                                    
                                                    $purchase_full_total_amount += $full_amount;
                                                    $purchase_return_total_amount += $return;
                                                    $payment_total_amount += $payment;

                                                    $transactions[] = [
                                                        'date' => $item->purchase_date,
                                                        'id' => $item->id,
                                                        'track_id' => 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . sprintf('%06d', $item->id),
                                                        'type' => 'Purchase',
                                                        'total_amount' => $full_amount,
                                                        'payment' => $payment,
                                                        'return' => 0,
                                                        'obj' => $item,
                                                        'sort_date' => $item->purchase_date,
                                                        'purchase_id' => $item->id,
                                                        'row_priority' => 1
                                                    ];

                                                    if ($return > 0) {
                                                        $return_id = $item->purchase_return->id ?? $item->id;
                                                        $return_date = $item->purchase_return->purchase_return_date ?? $item->purchase_date;
                                                        
                                                        $transactions[] = [
                                                            'date' => $return_date,
                                                            'id' => $return_id,
                                                            'purchase_id' => $item->id,
                                                            'purchase_track_id' => 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . sprintf('%06d', $item->id),
                                                            'track_id' => 'RTN-' . date('Ymd', strtotime($return_date)) . '-' . sprintf('%06d', $return_id),
                                                            'type' => 'Return',
                                                            'total_amount' => 0,
                                                            'payment' => 0,
                                                            'return' => $return,
                                                            'obj' => $item->purchase_return,
                                                            'sort_date' => $item->purchase_date,
                                                            'purchase_id' => $item->id,
                                                            'row_priority' => 2
                                                        ];
                                                    }
                                                }

                                                // 2. Payments without purchase
                                                foreach ($data['balance_payment_without_purchase_id'] as $item) {
                                                    $date = $item->date ?? $item->created_at;
                                                    $payment_total_amount += $item->amount;

                                                    $transactions[] = [
                                                        'date' => date('Y-m-d', strtotime($date)),
                                                        'id' => $item->id,
                                                        'track_id' => 'PYM-' . date('Ymd', strtotime($date)) . '-' . sprintf('%06d', $item->id),
                                                        'type' => 'Payment <br><small>(Payment without purchase)</small>',
                                                        'total_amount' => 0,
                                                        'payment' => $item->amount,
                                                        'return' => 0,
                                                        'obj' => $item,
                                                        'sort_date' => date('Y-m-d', strtotime($date)),
                                                        'purchase_id' => null,
                                                        'row_priority' => 1
                                                    ];
                                                }

                                                // 3. Returns without purchase
                                                foreach ($data['purchase_return_without_purchase_id'] as $item) {
                                                    $purchase_return_total_amount += $item->total_amount;

                                                    $transactions[] = [
                                                        'date' => $item->purchase_return_date,
                                                        'id' => $item->id,
                                                        'track_id' => 'RTN-' . date('Ymd', strtotime($item->purchase_return_date)) . '-' . sprintf('%06d', $item->id),
                                                        'type' => 'Return <br><small>(Return without purchase)</small>',
                                                        'total_amount' => 0,
                                                        'payment' => 0,
                                                        'return' => $item->total_amount,
                                                        'obj' => $item,
                                                        'sort_date' => $item->purchase_return_date,
                                                        'purchase_id' => null,
                                                        'row_priority' => 1
                                                    ];
                                                }

                                                // Sort transactions by date ascending, then by track_id ascending
                                                usort($transactions, function($a, $b) {

                                                    $dateCmp = strtotime($a['sort_date']) <=> strtotime($b['sort_date']);

                                                    if ($dateCmp !== 0) {

                                                        return $dateCmp;

                                                    }


                                                    $a_pid = $a['purchase_id'] ?? -1;

                                                    $b_pid = $b['purchase_id'] ?? -1;


                                                    if ($a_pid !== $b_pid) {

                                                        return $a_pid <=> $b_pid;

                                                    }


                                                    $priorityCmp = $a['row_priority'] <=> $b['row_priority'];

                                                    if ($priorityCmp !== 0) {

                                                        return $priorityCmp;

                                                    }


                                                    return strcmp($a['track_id'], $b['track_id']);

                                                });
                                                $balance_amount = $data['previous_outstanding_balance'];
                                            @endphp
                                            <tbody>
                                                @if(request('start_date'))
                                                    <tr class="info">
                                                        <td class="text-center">-</td>
                                                        <td class="text-center">{{ request('start_date') }}</td>
                                                        <td class="text-center"><strong>Opening Balance</strong></td>
                                                        <td class="text-right">-</td>
                                                        <td class="text-right">-</td>
                                                        <td class="text-right">-</td>
                                                        <td class="text-right">
                                                            @if($balance_amount < 0)
                                                                <strong>{{ number_format(abs(floor($balance_amount))) }}</strong>
                                                            @else
                                                                <strong>{{ number_format(floor($balance_amount)) }}</strong>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                @foreach ($transactions as $index => $row)
                                                    @php
                                                        $balance_amount += floor($row['total_amount']) - floor($row['payment']) - floor($row['return']);
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td class="text-center">{{ $row['date'] }}</td>
                                                        <td class="text-center" {!! $row['type'] == 'Purchase' ? 'onClick="purchaseDetails(' . $row['id'] . ')" data-toggle="modal" data-target="#modalDetails" style="color:blue; cursor:pointer;"' : '' !!}>
                                                            @if ($row['type'] == 'Return' && isset($row['purchase_id']))
                                                                {{ $row['track_id'] }}
                                                                <br>
                                                                <span onClick="purchaseDetails({{ $row['purchase_id'] }})" data-toggle="modal" data-target="#modalDetails" style="color:blue; cursor:pointer; font-size: 11px;">
                                                                    ({{ $row['purchase_track_id'] }})
                                                                </span>
                                                            @else
                                                                {{ $row['track_id'] }}
                                                            @endif
                                                        </td>
                                                        <td class="text-right">
                                                            {{ $row['total_amount'] > 0 ? number_format(floor($row['total_amount'])) : '' }}
                                                        </td>
                                                        <td class="text-right">
                                                            {{ $row['payment'] > 0 ? number_format(floor($row['payment'])) : '' }}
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
                                                <tr class="active">
                                                    <th class="text-right" colspan="3">Grand Total :</th>
                                                    <th class="text-right">
                                                        {{ number_format(floor($purchase_full_total_amount)) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format(floor($payment_total_amount)) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format(floor($purchase_return_total_amount)) }}
                                                    </th>
                                                    <th class="text-right text-primary">
                                                        @if($balance_amount < 0)
                                                            {{ number_format(abs(floor($balance_amount))) }} <span class="label label-info">Advance</span>
                                                        @else
                                                            {{ number_format(floor($balance_amount)) }} @if($balance_amount > 0)<span class="label label-warning">Due</span>@endif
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

                <div id="payment-con" class="tab-pane {{ request('active_tab') == 'payment' ? 'active' : '' }}">

                    <div class="box balance-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Payment Report
                            </h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="image2" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_payment_report_pdf.paymentPDF', array_merge(['id' => $supplier->id], request()->all())) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_payment_report_xlxs.paymentXLXS', array_merge(['id' => $supplier->id], request()->all())) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table id="payment-table"
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table">

                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Payment Date</th>
                                                    <th>Payment Method</th>
                                                    <th>Amount</th>
                                                    <th>Note</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              @foreach( $data['payment_without_purchase_id'] as $payment)
                                              <tr>
                                              <td>{{ $loop->iteration}}</td>
                                              <td>{{ $payment->date }}</td>
                                              <td>{{ $payment->paid_by }}</td>
                                              <td>{{ $payment->amount }}</td>
                                              <td>{{  ($payment->note) ? $payment->note : 'N/A' }}</td>
                                              <td>
                                                <a href="{{ route('admin.supplier.payment.invoice', $payment->id) }}">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                              </td>
                                              </tr>
                                              @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr class="active">
                                                    <th class="text-right" colspan="4">Grand Total :</th>
                                                    <th class="text-right">{{ $data['payment_without_purchase_id_sum'] }}</th>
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
                        <form action="{{ route('admin.purchase.payment') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <p>Please fill in the information below. The field labels marked with * are required input
                                    fields.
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
                                            <input type="text" name="reference_no" value=""
                                                class="form-control" id="reference_no">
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
                                                            <input name="amount" type="number" id="amount"
                                                                value="" class="form-control"
                                                                onClick="amount_null()" onkeyup="maxValue()" minlength="1">
                                                            <input type="hidden" id="old_due_amount"
                                                                name="old_due_amount" value="">
                                                            <input type="hidden" id="paid_amount" name="paid_amount"
                                                                value="">
                                                            <input type="hidden" id="total_amount" name="total_amount"
                                                                value="">
                                                            <input type="hidden" id="supplierId" name="supplier_id"
                                                                value="">
                                                            <input type="hidden" id="pId" name="purchase_id"
                                                                value="">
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
                                <!--disbale this button while click this button and show spinnner in button-->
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
            {{-- Start Modal --}}
            <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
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
            {{-- End Modal --}}



            <script>
                function productDetails(purchaseId) {
                    // console.log(productId);
                    $.ajax({
                            url: '{{ URL::route('admin.purchase.details', 'purchaseId') }}',
                            type: 'GET',
                            data: {
                                id: purchaseId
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

                function purchaseDetails(purchasetId) {
                    // console.log(saletId);
                    $.ajax({
                            url: '{{ URL::route('admin.purchase.modal', 'purchasetId') }}',
                            type: 'GET',
                            data: {
                                id: purchasetId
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

                function paymentDetails(paymentId) {
                    console.log(paymentId);
                    $.ajax({
                            url: '{{ URL::route('admin.payment.histroy', 'paymentId') }}',
                            type: 'GET',
                            data: {
                                id: paymentId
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
                            url: '{{ URL::route('admin.purchase.get', 'paymentId') }}',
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
                            $("#supplierId").val(data.supplier_id);
                            $("#pId").val(data.id);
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

                function maxValue() {
                    var amount = parseInt($('#amount').val());
                    var old_due_amount = parseInt($('#old_due_amount').val());
                    if (old_due_amount < amount) {
                        alert('Paid amount less than or equal' + ' ' + old_due_amount);
                        $('#amount').val(old_due_amount);
                    }


                }
</script>
    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                if ($.fn.DataTable) {
                    $('#purchase-table').DataTable({
                        "order": [
                            [1, "desc"]
                        ],
                        "pageLength": 10
                    });
                    $('#purchase-return-table').DataTable({
                        "order": [
                            [1, "desc"]
                        ],
                        "pageLength": 10
                    });
                    $('#payment-table').DataTable({
                        "order": [
                            [1, "desc"]
                        ],
                        "pageLength": 10
                    });
                }

                // Update hidden active_tab input when tab changes
                $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                    var tabId = $(e.target).attr('href').replace('-con', '').replace('#', '');
                    $('#active_tab_input').val(tabId);
                });

                var activeTab = "{{ request('active_tab') }}";
                if (activeTab) {
                    $('.nav-tabs a[href="#' + activeTab + '-con"]').tab('show');
                }
            });
        </script>

        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#image').click(function() {
                    html2canvas($('.purchase-table'), {
                        onrendered: function(canvas) {
                            var a = document.createElement('a');
                            a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                "image/octet-stream");
                            a.download = 'purchase-report.jpg';
                            a.click();
                        }
                    });
                });
                $('#image1').click(function() {
                    html2canvas($('.return-table'), {
                        onrendered: function(canvas) {
                            var a = document.createElement('a');
                            a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                "image/octet-stream");
                            a.download = 'return-report.jpg';
                            a.click();
                        }
                    });
                });
                $('#image2').click(function() {
                    html2canvas($('.balance-table'), {
                        onrendered: function(canvas) {
                            var a = document.createElement('a');
                            a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                "image/octet-stream");
                            a.download = 'balance-report.jpg';
                            a.click();
                        }
                    });
                });
            });
</script>

    @endpush
@endsection

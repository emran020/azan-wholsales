@extends('admin.layouts.master')
@section('title')
    Reseller Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Resellers</a></li>
                <li class="active">Payment Out List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-folder-open"></i>Create Payment out
                <span style="color: blue;">{{ $reseller->resellerStores->store_name ?? 'Unknown Store' }}</span>
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <form id="paymentOutForm" action="{{ route('admin.reseller.paymentout_store', $reseller_id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <h2>Payment Out Details</h2>
                                <div class="md-form mb-6">
                                    <label for="name">Transaction Id/Track Id <span class="text-danger">*</span></label>
                                    <input type="hidden" name="reseller_id" id="reseller_id" value="{{ $reseller_id }}">
                                    <input type="text" name="payment_number" id="payment_number"
                                        class="form-control validate" placeholder="Transaction Id/Track Id" required>
                                    @error('payment_number')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-6">
                                    <label for="email">date</label>
                                    <input type="date" name="date" id="date" class="form-control validate"
                                        placeholder="Date" value="{{ date('Y-m-d') }}">
                                    <span id="date_error"></span>
                                    @error('date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-6">
                                    <label for="phone">Amount<span class="text-danger">*</span></label>
                                    <input type="text" name="amount" id="amount" class="form-control validate"
                                        value="0.00" placeholder="Amount" required readonly>
                                    <span id="amount_error"></span>
                                    <small id="paymentAmountHelp" class="help-block text-muted">
                                        Select orders to calculate the net payout.
                                    </small>
                                    <div id="paymentBreakdown" style="display:none; margin-top:8px; padding:8px; background:#f8f9fa; border:1px solid #dee2e6; border-radius:4px; font-size:12px;">
                                    </div>
                                    @error('amount')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <h2>Payment Details</h2>
                                <div class="md-form mb-4">
                                    <label for="address">Payment By</label>
                                    <input type="text" name="payment_by" id="payment_by" Class="form-control validate"
                                        placeholder="" value="{{ $reseller_payment_info?->payment_method }}" required
                                        readonly>
                                    @error('payment_by')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label for="district_id">Payment info</label>
                                    @php
                                        $paymentInfoText = null;

                                        if ($reseller_payment_info?->payment_method === 'bank_transfer') {
                                            $paymentInfoText = implode("\n", [
                                                'Bank Name: ' . $reseller_payment_info->bank_name,
                                                'Account Name: ' . $reseller_payment_info->account_holder_name,
                                                'Account Number: ' . $reseller_payment_info->account_number,
                                                'Branch: ' . $reseller_payment_info->branch_name,
                                            ]);
                                        } elseif (in_array($reseller_payment_info?->payment_method, ['bkash', 'rocket', 'nagad'])) {
                                            $paymentInfoText = 'Mobile Number: ' . $reseller_payment_info->mobile_number;
                                        }
                                    @endphp

                                    <input type="hidden" name="payment_info" id="payment_info"
                                        value="{{ $paymentInfoText }}">

                                    @if ($paymentInfoText)
                                        {!! nl2br(e($paymentInfoText)) !!}
                                    @else
                                        <span class="text-muted">No Payment Information Found</span>
                                    @endif
                                </div>

                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>



                                    <div id="form">

                                        <input type="hidden" name="customer_id" id="customer_id"
                                            value="{{ $reseller_id }}">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <div class="form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <input type="date" id="start_date" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group">
                                                    <label for="end_date">End Date</label>
                                                    <input type="date" id="end_date" class="form-control"
                                                        value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <label for="">&nbsp;</label>
                                                <div class="controls">
                                                    <div class="btn-group" role="group">
                                                        <button type="button" id="submitFilter"
                                                            class="btn btn-primary btn-sm">Filter</button>
                                                        <button type="button" id="clearFilter"
                                                            class="btn btn-danger btn-sm" style="margin-left: 4px;">Clear</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group">
                                                    <label for="paymentRowsPerPage">Per Page</label>
                                                    <select id="paymentRowsPerPage" class="form-control input-xs">
                                                        <option value="10">10</option>
                                                        <option value="20" selected>20</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label for="paymentOrderSearch">Search Orders</label>
                                                    <input type="search" id="paymentOrderSearch" class="form-control input-xs"
                                                        placeholder="Order ID, date, warehouse, status...">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="clearfix"></div>

                                    <div class="table-responsive">

                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table "
                                            id="salesReportTable">
                                            
                                            <thead>
                                                <tr>
                                                    <th colspan="5"></th>

                                                    <th colspan="9"
                                                        style="text-align:center; background-color:#dbeafe; color:#1e40af;">
                                                        <b>Reseller Data</b>
                                                    </th>

                                                    <th colspan="7"
                                                        style="text-align:center; background-color:#dcfce7; color:#166534;">
                                                        <b>Customer Data</b>
                                                    </th>

                                                    <th></th>
                                                </tr>

                                                <tr>
                                                    <th><input type="checkbox" id="select-all" class="skip"></th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Destination</th>
                                                    <th>Quantity</th>

                                                    <th>Sub.Total</th>
                                                    <th>Delivery Charge</th>
                                                    <th>Order Discount</th>
                                                    <th>Grand Total</th>
                                                    <th>Packet Price</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>
                                                    <th>Azan Profit</th>
                                                    <th>Payment Status</th>

                                                    <th>Total</th>
                                                    <th>Delivery Charge</th>
                                                    <th>Order Discount</th>
                                                    <th>Cus. Total</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>

                                                    <th>Payment Status</th>
                                                    <th>Reseller Profit</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $grand_qty = 0;
                                                $total_reseller_sub_total = 0;
                                                $total_packet_price = 0;
                                                $total_shipping_charge = 0;
                                                $total = 0;
                                                $total_order_discount = 0;
                                                $total_reseller_paid = 0;
                                                $total_due = 0;
                                                $total_azan_profit = 0;
                                                $total_customer_sub_total = 0;
                                                $total_customer_shipping_charge = 0;
                                                $total_customer_total = 0;
                                                $total_customer_order_discount = 0;
                                                $total_customer_paid = 0;
                                                $total_customer_due = 0;
                                                $total_profit = 0;
                                            @endphp

                                            <tbody>

                                                @forelse ($reseller_sales as $item)
                                                    @if ($item->order_status != 0)
                                                        @php
                                                            // Profit pre-computed in controller via computeOrderProfit()
                                                            $profit = $item->computed_profit;
                                                            $total_profit += $profit;
                                                            $azan_profit = $item->computed_azan_profit ?? round(($item->total_amount ?? 0) - ($item->relationLoaded('order_items') ? $item->order_items->sum(fn($oi) => ($oi->cost_price ?? 0) * ($oi->quantity ?? 0)) : 0), 2);
                                                            $total_azan_profit += $azan_profit;
                                                        @endphp
                                                        <tr class="payment-order-row {{ $profit < 0 ? 'danger' : '' }} {{ $item->payment_status == 1 ? 'success' : '' }}"
                                                            data-payment-status="{{ $item->payment_status }}"
                                                            data-customer-payment-status="{{ $item->customer_payment_status }}"
                                                            data-reseller-receive-status="{{ (int) $item->reseller_receive_status }}"
                                                            @if ($profit < 0) title="This order has negative profit and will reduce the net payout." @endif>

                                                            <td class="text-center">
                                                                <input type="checkbox" class="row-checkbox skip"
                                                                    name="order_check_box[{{ $item->id }}]" />
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order_date }}</td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 7) {
                                                                        $extrastr = substr('000000', 0, floor(7 - strlen($item->id)));
                                                                    }
                                                                @endphp
                                                                ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                                <input type="hidden"
                                                                    name="order_id[{{ $item->id }}]"
                                                                    value="{{ $item->id }}">
                                                            </td>

                                                            <td class="text-center">
                                                                {{ ucfirst($item->delivary_method == 1 ? 'Customer' : 'Reseller') }}
                                                            </td>
                                                            <td class="text-right"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $grand_qty += $item->total_qty;
                                                                @endphp
                                                                <strong>{{ $item->total_qty }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_reseller_sub_total += ($item->total_amount ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->total_amount ?? 0, 2) }}</strong>
                                                            </td>

                                                            <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_shipping_charge += ($item->shipping_charge ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->shipping_charge ?? 0, 2) }}</strong>
                                                            </td>
                                                              <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_order_discount += ($item->order_discount ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->order_discount ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $reseller_grand_total = ($item->total_amount ?? 0) + ($item->shipping_charge ?? 0);
                                                                    $total += $reseller_grand_total;
                                                                @endphp
                                                                <strong>{{ number_format($reseller_grand_total, 2) }}</strong>
                                                            </td>
                                                           <td class="text-right" style="background-color:#f0f7ff;">
                                                                @php
                                                                    $total_packet_price += ($item->reseller_package_price ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->reseller_package_price ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_reseller_paid += ($item->paid ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->paid ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_due += ($item->due ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->due ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0f7ff;"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <strong class="{{ $azan_profit < 0 ? 'text-danger' : '' }}">
                                                                    {{ number_format($azan_profit ?? 0, 2) }}
                                                                </strong>
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">
                                                                    @if ($item->payment_status == 2)
                                                                        <span class="label label-warning">{{ 'Partial' }}</span>
                                                                    @elseif($item->payment_status == 0)
                                                                        <span class="label label-danger">{{ 'Due' }}</span>
                                                                    @elseif($item->payment_status == 1)
                                                                        <span class="label label-success">{{ 'Paid' }}</span>
                                                                    @endif
                                                                    @if ($item->adjusted_at)
                                                                        <br><span class="label label-info" title="Adjusted on {{ $item->adjusted_at }}">Adjusted</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0fdf4;">
                                                                @php
                                                                    $total_customer_sub_total += ($item->customer_sub_total ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->customer_sub_total ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0fdf4;">
                                                                @php
                                                                    $total_customer_shipping_charge += ($item->customer_shipping_charge ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->customer_shipping_charge ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0fdf4;">
                                                                @php
                                                                    $total_customer_order_discount += ($item->reseller_discount ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->reseller_discount ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0fdf4;">
                                                                @php
                                                                    $total_customer_total += ($item->customer_total_price ?? 0);
                                                                @endphp
                                                                <strong>{{ number_format($item->customer_total_price ?? 0, 2) }}</strong>
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0fdf4;">
                                                                @php
                                                                    $total_customer_paid += ($item->customer_paid ?? 0);
                                                                @endphp
                                                                {{ number_format($item->customer_paid ?? 0, 2, '.', '') }}
                                                            </td>
                                                            <td class="text-right" style="background-color:#f0fdf4;">
                                                                @php
                                                                    $total_customer_due += ($item->customer_due ?? 0);
                                                                @endphp
                                                                {{ number_format($item->customer_due ?? 0, 2, '.', '') }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">
                                                                    @if ($item->customer_payment_status == 2)
                                                                        <span class="label label-warning">{{ 'Partial' }}</span>
                                                                    @elseif($item->customer_payment_status == 0)
                                                                        <span class="label label-danger">{{ 'Due' }}</span>
                                                                    @elseif($item->customer_payment_status == 1)
                                                                        <span class="label label-success">{{ 'Paid' }}</span>
                                                                    @endif
                                                                    @if ($item->adjusted_at)
                                                                        <br><span class="label label-info" title="Adjusted on {{ $item->adjusted_at }}">Adjusted</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                           
                                                             <td class="text-right">
                                                                <strong class="{{ ($profit ?? 0) < 0 ? 'text-danger' : '' }}">
                                                                    {{ number_format($profit ?? 0, 2) }}
                                                                </strong>
                                                                <input type="hidden" name="profit[{{ $item->id }}]"
                                                                    value="{{ number_format($profit ?? 0, 2, '.', '') }}">
                                                                <input type="hidden" name="subtotal[{{ $item->id }}]"
                                                                    value="{{ number_format(($item->total_amount ?? 0) + ($item->shipping_charge ?? 0) + ($item->reseller_package_price ?? 0) - ($item->paid ?? 0), 2, '.', '') }}">
                                                                <input type="hidden" name="customer_paid[{{ $item->id }}]"
                                                                    value="{{ number_format($item->customer_paid ?? 0, 2, '.', '') }}">
                                                                <input type="hidden" name="customer_total_price[{{ $item->id }}]"
                                                                    value="{{ number_format($item->customer_total_price ?? 0, 2, '.', '') }}">
                                                                <input type="hidden" name="reseller_receive_status[{{ $item->id }}]"
                                                                    value="{{ (int) $item->reseller_receive_status }}">
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="22" class="text-center">No Orders Found</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>
                                            <tfoot class="">
                                                <tr class="active">
                                                    <th colspan="4" class="text-right">Total :</th>
                                                    <th class="text-right">{{ number_format($grand_qty, 0) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_reseller_sub_total, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_shipping_charge, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_order_discount, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_packet_price, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_reseller_paid, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_due, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_azan_profit, 2) }}</th>
                                                    <th>   </th>
                                                    <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_sub_total, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_shipping_charge, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_order_discount, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_total, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_paid, 2) }}</th>
                                                    <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_due, 2) }}</th>
                                                    <th>    </th>
                                                    <th class="text-right">{{ number_format($total_profit, 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        @error('order_check_box')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="row" id="paymentPaginationContainer">
                                            <div class="col-sm-5">
                                                <p id="paymentPaginationInfo" style="margin-top: 20px;"></p>
                                            </div>
                                            <div class="col-sm-7 text-right" id="salesPagination"></div>
                                        </div>

                                        @if(isset($all_sales_totals))
                                            <div class="box box-primary" id="grandTotalAllDataBox" style="margin-top: 25px; border-top: 3px solid #3c8dbc; box-shadow: 0 1px 3px rgba(0,0,0,0.12);">
                                                <div class="box-header with-border" style="background-color: #f8fafc; padding: 10px 15px;">
                                                    <h3 class="box-title" style="font-size: 15px; font-weight: bold; color: #1e40af; margin: 0;">
                                                        <i class="fa fa-calculator"></i> Grand Total (All Data) &mdash; <span class="label label-primary" id="gt_total_count">{{ number_format($all_sales_totals['total_count']) }} Orders</span>
                                                    </h3>
                                                </div>
                                                <div class="box-body" style="padding: 0;">
                                                    <div class="table-responsive" style="margin-bottom: 0;">
                                                        <table class="table table-bordered table-condensed" style="margin-bottom: 0; font-size: 13px;">
                                                            <thead>
                                                                <tr>
                                                                    <th rowspan="2" class="text-center" style="vertical-align: middle; background-color: #e2e8f0; color: #1e293b; width: 80px;"><b>Total<br>Qty</b></th>
                                                                    <th colspan="8" class="text-center" style="background-color: #dbeafe; color: #1e40af;"><b>Reseller Data Totals</b></th>
                                                                    <th colspan="6" class="text-center" style="background-color: #dcfce7; color: #166534;"><b>Customer Data Totals</b></th>
                                                                    <th rowspan="2" class="text-center" style="vertical-align: middle; background-color: #fef3c7; color: #92400e;"><b>Reseller<br>Profit</b></th>
                                                                </tr>
                                                                <tr style="font-size: 12px;">
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Sub.Total</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Delivery<br>Charge</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Order<br>Discount</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Grand<br>Total</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Packet<br>Price</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Paid</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Due</th>
                                                                    <th class="text-right" style="background-color: #f0f7ff;">Azan<br>Profit</th>

                                                                    <th class="text-right" style="background-color: #f0fdf4;">Total</th>
                                                                    <th class="text-right" style="background-color: #f0fdf4;">Delivery<br>Charge</th>
                                                                    <th class="text-right" style="background-color: #f0fdf4;">Order<br>Discount</th>
                                                                    <th class="text-right" style="background-color: #f0fdf4;">Cus.<br>Total</th>
                                                                    <th class="text-right" style="background-color: #f0fdf4;">Paid</th>
                                                                    <th class="text-right" style="background-color: #f0fdf4;">Due</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="font-weight: bold; background-color: #fff;">
                                                                    <td class="text-center" id="gt_total_qty" style="vertical-align: middle; font-size: 14px;">{{ number_format($all_sales_totals['total_qty'], 0) }}</td>

                                                                    <td class="text-right" id="gt_reseller_sub_total" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_sub_total'], 2) }}</td>
                                                                    <td class="text-right" id="gt_reseller_shipping_charge" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_shipping_charge'], 2) }}</td>
                                                                    <td class="text-right" id="gt_reseller_order_discount" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_order_discount'], 2) }}</td>
                                                                    <td class="text-right" id="gt_reseller_grand_total" style="background-color: #f0f7ff; color: #1e40af; font-size: 14px;">{{ number_format($all_sales_totals['reseller_grand_total'], 2) }}</td>
                                                                    <td class="text-right" id="gt_reseller_packet_price" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_packet_price'], 2) }}</td>
                                                                    <td class="text-right" id="gt_reseller_paid" style="background-color: #f0f7ff; color: #15803d;">{{ number_format($all_sales_totals['reseller_paid'], 2) }}</td>
                                                                    <td class="text-right" id="gt_reseller_due" style="background-color: #f0f7ff; color: #b91c1c;">{{ number_format($all_sales_totals['reseller_due'], 2) }}</td>
                                                                    <td class="text-right" id="gt_azan_profit" style="background-color: #f0f7ff; font-size: 14px; color: {{ ($all_sales_totals['azan_profit'] ?? 0) < 0 ? '#b91c1c' : '#1e40af' }}; font-weight: bold;">
                                                                        {{ number_format($all_sales_totals['azan_profit'] ?? 0, 2) }}
                                                                    </td>

                                                                    <td class="text-right" id="gt_customer_sub_total" style="background-color: #f0fdf4;">{{ number_format($all_sales_totals['customer_sub_total'], 2) }}</td>
                                                                    <td class="text-right" id="gt_customer_shipping_charge" style="background-color: #f0fdf4;">{{ number_format($all_sales_totals['customer_shipping_charge'], 2) }}</td>
                                                                    <td class="text-right" id="gt_customer_order_discount" style="background-color: #f0fdf4;">{{ number_format($all_sales_totals['customer_order_discount'], 2) }}</td>
                                                                    <td class="text-right" id="gt_customer_total" style="background-color: #f0fdf4; color: #166534; font-size: 14px;">{{ number_format($all_sales_totals['customer_total'], 2) }}</td>
                                                                    <td class="text-right" id="gt_customer_paid" style="background-color: #f0fdf4; color: #15803d;">{{ number_format($all_sales_totals['customer_paid'], 2) }}</td>
                                                                    <td class="text-right" id="gt_customer_due" style="background-color: #f0fdf4; color: #b91c1c;">{{ number_format($all_sales_totals['customer_due'], 2) }}</td>

                                                                    <td class="text-right" id="gt_profit" style="background-color: #fef3c7; font-size: 14px; color: {{ $all_sales_totals['profit'] < 0 ? '#b91c1c' : '#15803d' }};">
                                                                        {{ number_format($all_sales_totals['profit'], 2) }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif


                                    </div>

                                </div>
                            </div>
                        </div>



                        <div class="modal-footer">
                            <button type="submit" id="submitPaymentOut" class="btn btn-primary" disabled>
                                Add Payment Out
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')


    <!-- WITHOUT FILTER DATA CHECKBOX -->
    <script>

        var salesData = @json($reseller_sales);
        var filteredSales = [];
        var initialPaymentRows = $('#salesReportTable tbody').html();
        var initialPaymentFooter = $('#salesReportTable tfoot').html();
        var initialStartDate = $('#start_date').val();
        var initialEndDate = $('#end_date').val();
        var paymentCurrentPage = 1;
        var initialGrandTotals = @json($all_sales_totals ?? null);

        function updateGrandTotalBox(data) {
            if (!$('#grandTotalAllDataBox').length || !data) return;
            $('#gt_total_count').text((data.total_count || 0) + ' Orders');
            $('#gt_total_qty').text(Math.round(data.total_qty || 0));
            $('#gt_reseller_sub_total').text((data.reseller_sub_total || 0).toFixed(2));
            $('#gt_reseller_shipping_charge').text((data.reseller_shipping_charge || 0).toFixed(2));
            $('#gt_reseller_order_discount').text((data.reseller_order_discount || 0).toFixed(2));
            $('#gt_reseller_grand_total').text((data.reseller_grand_total || 0).toFixed(2));
            $('#gt_reseller_packet_price').text((data.reseller_packet_price || 0).toFixed(2));
            $('#gt_reseller_paid').text((data.reseller_paid || 0).toFixed(2));
            $('#gt_reseller_due').text((data.reseller_due || 0).toFixed(2));
            var azanProfit = (data.azan_profit || 0);
            $('#gt_azan_profit').text(azanProfit.toFixed(2))
                .css('color', azanProfit < 0 ? '#b91c1c' : '#1e40af');
            $('#gt_customer_sub_total').text((data.customer_sub_total || 0).toFixed(2));
            $('#gt_customer_shipping_charge').text((data.customer_shipping_charge || 0).toFixed(2));
            $('#gt_customer_order_discount').text((data.customer_order_discount || 0).toFixed(2));
            $('#gt_customer_total').text((data.customer_total || 0).toFixed(2));
            $('#gt_customer_paid').text((data.customer_paid || 0).toFixed(2));
            $('#gt_customer_due').text((data.customer_due || 0).toFixed(2));
            var profit = (data.profit || 0);
            $('#gt_profit').text(profit.toFixed(2))
                .css('color', profit < 0 ? '#b91c1c' : '#15803d');
        }

        function updateTotalAmount() {
            var paidFullyProfit   = 0;
            var paidPartialProfit = 0;
            var dueProfit         = 0;
            var dueOrderCosts     = [];
            var selectedCount     = 0;
            var paidCount         = 0;
            var breakdownRows = [];

            document.querySelectorAll('.row-checkbox:checked').forEach(function(checkedBox) {
                var row                   = checkedBox.closest('tr');
                var paymentStatus         = parseInt(row.getAttribute('data-payment-status') || '0', 10);
                var customerPaymentStatus = parseInt(row.getAttribute('data-customer-payment-status') || '0', 10);
                var resellerReceiveStatus = parseInt(row.getAttribute('data-reseller-receive-status') || '0', 10);
                var profitInput           = row.querySelector('input[name^="profit"]');
                var profitVal             = profitInput ? parseFloat(profitInput.value) || 0 : 0;
                var orderIdInput          = row.querySelector('input[name^="order_id"]');
                var orderId               = orderIdInput ? orderIdInput.value : '—';

                // receive_status=1 or delivary_method!=1: profit is already 0 from hidden input
                // (blade PHP already computed this correctly)

                selectedCount++;
                paidCount++; // always allow submit when at least one row is checked

                if (paymentStatus === 1) {
                    // Reseller paid us — check customer side
                    if (resellerReceiveStatus === 1) {
                        paidFullyProfit += profitVal;
                        breakdownRows.push({ type: 'received', orderId: orderId, profit: profitVal });
                    } else if (customerPaymentStatus !== 1) {
                        var ctpInput = row.querySelector('input[name^="customer_total_price"]');
                        var cpInput  = row.querySelector('input[name^="customer_paid"]');
                        var customerTotalPrice = ctpInput ? parseFloat(ctpInput.value) || 0 : 0;
                        var customerPaid       = cpInput  ? parseFloat(cpInput.value)  || 0 : 0;
                        var customerDue = customerTotalPrice - customerPaid;
                        paidPartialProfit += profitVal;
                        breakdownRows.push({ type: 'partial_customer', orderId: orderId, profit: profitVal, customerDue: customerDue, customerPaid: customerPaid, customerTotal: customerTotalPrice });
                    } else {
                        paidFullyProfit += profitVal;
                        breakdownRows.push({ type: 'fully_paid', orderId: orderId, profit: profitVal });
                    }
                } else {
                    // Due / partial reseller order
                    var subtotalInput = row.querySelector('input[name^="subtotal"]');
                    var dueCost = subtotalInput ? parseFloat(subtotalInput.value) || 0 : 0;
                    dueOrderCosts.push(dueCost);

                    // Only sum POSITIVE profits into the profit pool.
                    // Negative profits represent debts/shortfalls to us, which are ALREADY
                    // captured by dueCost. Adding negative profits here would double-charge the reseller.
                    var positiveProfit = Math.max(0, profitVal);
                    dueProfit += positiveProfit;

                    if (resellerReceiveStatus === 1) {
                        breakdownRows.push({ type: 'received_due', orderId: orderId, profit: positiveProfit, dueCost: dueCost });
                    } else {
                        breakdownRows.push({ type: 'due', orderId: orderId, profit: positiveProfit, dueCost: dueCost });
                    }
                }
            });



            var totalPaidProfit = Math.round((paidFullyProfit + paidPartialProfit + Number.EPSILON) * 100) / 100;
            var totalProfit = Math.round((totalPaidProfit + dueProfit + Number.EPSILON) * 100) / 100;

            var remaining = totalProfit;
            var totalAdjustment = 0;
            var adjustmentDetails = [];
            for (var i = 0; i < dueOrderCosts.length; i++) {
                var deduction = Math.min(Math.max(remaining, 0), dueOrderCosts[i]);
                var isPartial = (remaining > 0 && remaining < dueOrderCosts[i]);
                adjustmentDetails.push({ dueCost: dueOrderCosts[i], applied: deduction, isPartial: isPartial });
                totalAdjustment += deduction;
                remaining -= deduction;
            }
            remaining = Math.round((remaining + Number.EPSILON) * 100) / 100;

            var netAmount = Math.max(0, remaining);

            document.getElementById('amount').value = netAmount.toFixed(2);
            // Disable submit when:
            //  - nothing selected
            //  - ONLY due orders selected and none of them are covered or partially covered
            var hasDueOrders = dueOrderCosts.length > 0;
            var anyCovered   = totalAdjustment > 0; // at least one due order got some offset from profits
            var onlyUncoveredDues = hasDueOrders && !anyCovered && (paidFullyProfit + paidPartialProfit + dueProfit) <= 0;
            document.getElementById('submitPaymentOut').disabled = (selectedCount === 0 || onlyUncoveredDues);

            var help = document.getElementById('paymentAmountHelp');
            help.classList.remove('text-muted', 'text-danger', 'text-warning', 'text-success');

            if (selectedCount === 0) {
                help.classList.add('text-muted');
                help.textContent = 'Select orders to calculate the net payout.';
            } else if (dueOrderCosts.length > 0) {
                help.classList.add(netAmount > 0 ? 'text-success' : 'text-warning');
                help.textContent = 'Total profit: ' + totalProfit.toFixed(2) + ' − Applied: ' + totalAdjustment.toFixed(2) + ' = Net: ' + netAmount.toFixed(2);
            } else {
                help.classList.add('text-success');
                help.textContent = 'Total profit: ' + netAmount.toFixed(2);
            }

            var bd = document.getElementById('paymentBreakdown');
            if (selectedCount === 0) {
                bd.style.display = 'none';
                bd.innerHTML = '';
            } else {
                var html = '<table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#e9ecef;"><th>Order ID</th><th>Type</th><th>Profit</th><th>Due Cost</th><th>Applied</th><th>Note</th></tr></thead><tbody>';
                var adjIdx = 0;
                breakdownRows.forEach(function(br) {
                    var typeLabel, color;
                    if (br.type === 'fully_paid') {
                        typeLabel = '✔ Full'; color = '#f0fdf4';
                    } else if (br.type === 'partial_customer') {
                        typeLabel = '⚡ Part.Cust'; color = '#eff6ff';
                    } else if (br.type === 'received') {
                        typeLabel = '💰 Received'; color = '#f1f5f9';
                    } else if (br.type === 'received_due') {
                        typeLabel = '💰 Rcv.Due'; color = '#fff3cd';
                    } else {
                        typeLabel = '⏳ Due'; color = '#fff7ed';
                    }
                    var applied = '—', dueCost = '—', note = '';
                    if (br.type === 'due' || br.type === 'received_due') {
                        var adj = adjustmentDetails[adjIdx++];
                        dueCost = adj.dueCost.toFixed(2);
                        applied = adj.applied.toFixed(2);
                        if (br.type === 'received_due') {
                            note = adj.applied > 0
                                ? 'Offset ' + adj.applied.toFixed(2) + ' from profits'
                                : 'Reseller collected — debt outstanding';
                        } else {
                            note = adj.isPartial ? 'Partial' : (adj.applied >= adj.dueCost ? 'Covered' : 'Uncovered');
                        }
                    } else if (br.type === 'received') {
                        note = 'Reseller collected — settled';
                    }
                    html += '<tr style="background:'+color+';"><td>#'+br.orderId+'</td><td>'+typeLabel+'</td><td>'+br.profit.toFixed(2)+'</td><td>'+dueCost+'</td><td>'+applied+'</td><td>'+note+'</td></tr>';
                });

                html += '</tbody></table>';
                bd.innerHTML = html;
                bd.style.display = 'block';
            }
        }

        document.getElementById('select-all').addEventListener('change', function() {
            document.querySelectorAll('.payment-order-row.payment-search-match .row-checkbox').forEach(c => c.checked = this.checked);
            updateTotalAmount();
        });

        document.addEventListener('change', e => { if (e.target.matches('#salesReportTable tbody .row-checkbox')) updateTotalAmount(); });

        function renderPaymentPagination(page) {
            var $allRows = $('#salesReportTable tbody .payment-order-row');
            var searchTerm = $.trim($('#paymentOrderSearch').val()).toLowerCase();
            var $rows = $allRows.filter(function() {
                return !searchTerm || $(this).text().toLowerCase().indexOf(searchTerm) !== -1;
            });
            var perPage = parseInt($('#paymentRowsPerPage').val(), 10) || 20;
            var totalRows = $rows.length;
            var totalPages = Math.max(1, Math.ceil(totalRows / perPage));

            paymentCurrentPage = Math.min(Math.max(parseInt(page, 10) || 1, 1), totalPages);
            var startIndex = (paymentCurrentPage - 1) * perPage;
            var endIndex = Math.min(startIndex + perPage, totalRows);

            $allRows.hide().removeClass('payment-search-match');
            $rows.addClass('payment-search-match').slice(startIndex, endIndex).show();

            if (totalRows === 0) {
                $('#salesPagination').empty();
                if ($allRows.length > 0 && searchTerm) {
                    $('#paymentPaginationContainer').show();
                    $('#paymentPaginationInfo').text('No matching orders found.');
                } else {
                    $('#paymentPaginationContainer').hide();
                    $('#paymentPaginationInfo').empty();
                }
                return;
            }

            $('#paymentPaginationContainer').show();
            $('#paymentPaginationInfo').text('Showing ' + (startIndex + 1) + ' to ' + endIndex + ' of ' + totalRows + ' orders');

            if (totalPages === 1) {
                $('#salesPagination').empty();
                return;
            }

            var pagination = '<ul class="pagination pagination-sm">';
            pagination += '<li class="' + (paymentCurrentPage === 1 ? 'disabled' : '') + '">' +
                '<a href="#" class="payment-page-link" data-page="' + (paymentCurrentPage - 1) + '">&laquo;</a></li>';

            var firstPage = Math.max(1, paymentCurrentPage - 2);
            var lastPage  = Math.min(totalPages, paymentCurrentPage + 2);

            if (firstPage > 1) {
                pagination += '<li><a href="#" class="payment-page-link" data-page="1">1</a></li>';
                if (firstPage > 2) { pagination += '<li class="disabled"><span>&hellip;</span></li>'; }
            }

            for (var pageNumber = firstPage; pageNumber <= lastPage; pageNumber++) {
                pagination += '<li class="' + (pageNumber === paymentCurrentPage ? 'active' : '') + '">' +
                    '<a href="#" class="payment-page-link" data-page="' + pageNumber + '">' + pageNumber + '</a></li>';
            }

            if (lastPage < totalPages) {
                if (lastPage < totalPages - 1) { pagination += '<li class="disabled"><span>&hellip;</span></li>'; }
                pagination += '<li><a href="#" class="payment-page-link" data-page="' + totalPages + '">' + totalPages + '</a></li>';
            }

            pagination += '<li class="' + (paymentCurrentPage === totalPages ? 'disabled' : '') + '">' +
                '<a href="#" class="payment-page-link" data-page="' + (paymentCurrentPage + 1) + '">&raquo;</a></li>';
            pagination += '</ul>';

            $('#salesPagination').html(pagination);
        }

        function formatOrderId(sale) {
            var idStr    = String(sale.id);
            var extrastr = idStr.length < 7 ? '000000'.substring(0, Math.floor(7 - idStr.length)) : '';
            var orderDate = new Date(sale.order_date);
            var ymd = orderDate.getFullYear() +
                String(orderDate.getMonth() + 1).padStart(2, '0') +
                String(orderDate.getDate()).padStart(2, '0');
            return 'ORD-' + ymd + '-' + extrastr + sale.id;
        }


        $('#submitFilter').on('click', function() {
            var startDate = new Date($('#start_date').val());
            var endDate = new Date($('#end_date').val());
            if (!startDate || !endDate) return;
            
            // Set start date to beginning of day and end date to end of day
            startDate.setHours(0, 0, 0, 0);
            endDate.setHours(23, 59, 59, 999);

            filteredSales = salesData.filter(sale => {
                var saleDate = new Date(sale.created_at);
                return saleDate >= startDate && saleDate <= endDate;
            });

            var html = '';
            var grand_qty = 0, total_reseller_sub_total = 0, total_shipping_charge = 0, total = 0, total_order_discount = 0, total_reseller_paid = 0, total_due = 0, total_azan_profit = 0, total_customer_sub_total = 0, total_customer_shipping_charge = 0, total_customer_total = 0, total_customer_order_discount = 0, total_customer_paid = 0, total_customer_due = 0, total_packet_price = 0, total_profit = 0;

            filteredSales.forEach(function(sale) {
                if (sale.order_status != 0) {
                    var totalAmount          = parseFloat(sale.total_amount) || 0;
                    var shippingCharge       = parseFloat(sale.shipping_charge) || 0;
                    var resellerGrandTotal   = totalAmount + shippingCharge;
                    var orderDiscount        = parseFloat(sale.order_discount) || 0;
                    var customerOrderDiscount= parseFloat(sale.reseller_discount) || 0;
                    var resellerPackagePrice = parseFloat(sale.reseller_package_price) || 0;
                    var customerTotalPrice   = parseFloat(sale.customer_total_price) || 0;
                    var customerPaidAmt      = parseFloat(sale.customer_paid) || 0;
                    var resellerPaidAmt      = parseFloat(sale.paid) || 0;
                    var resellerDueAmt       = parseFloat(sale.due) || 0;
                    var azanProfit           = parseFloat(sale.computed_azan_profit) || 0;

                    var customerSubTotal        = parseFloat(sale.customer_sub_total) || 0;
                    var customerShippingCharge  = parseFloat(sale.customer_shipping_charge) || 0;
                    var customerTotal           = customerSubTotal + customerShippingCharge;
                    var customerPaidDisplay     = parseFloat(sale.customer_paid) || 0;
                    var customerDueDisplay      = parseFloat(sale.customer_due) || 0;

                    var payStatus     = parseInt(sale.payment_status || 0, 10);
                    var custPayStatus = parseInt(sale.customer_payment_status || 0, 10);

                    var receiveStatus = parseInt(sale.reseller_receive_status || 0, 10);
                    // Rule 1: Send to Reseller OR order already adjusted → profit not counted
                    var profit;
                    if (parseInt(sale.delivary_method || 0, 10) !== 1 || sale.adjusted_at != null) {
                        profit = 0;
                    } else {
                        // Rule 3: Amount reseller already collected from customer
                        var alreadyCollected = 0;
                        if (sale.reseller_payment_receives && sale.reseller_payment_receives.length) {
                            sale.reseller_payment_receives.forEach(function(r) {
                                alreadyCollected += parseFloat(r.paid_amount) || 0;
                            });
                        }
                        alreadyCollected = Math.round(alreadyCollected * 100) / 100;

                        var itemDue = (sale.paid == null || parseFloat(sale.due) === 0) ? resellerPaidAmt : resellerDueAmt;

                        // Rule 2 & 3: Normal profit minus collected
                        if (payStatus === 1 && custPayStatus !== 1) {
                            profit = customerTotalPrice - resellerPaidAmt - resellerPackagePrice - alreadyCollected;
                        } else if (payStatus === 1 && custPayStatus === 1) {
                            var resellerPaymentPermission = parseInt(sale.reselller_payment_permission || 0, 10);
                            if (receiveStatus === 1 && resellerPaymentPermission === 0) {
                                profit = customerTotalPrice - resellerPaidAmt - resellerPackagePrice - alreadyCollected;
                            } else if (receiveStatus === 1 && resellerPaymentPermission === 1) {
                                profit = 0;
                            } else {
                                var customerDiscount = parseFloat(sale.customer_discount) || 0;
                                profit = customerTotalPrice - customerDiscount - resellerPaidAmt - resellerPackagePrice - alreadyCollected;
                            }
                        } else if (payStatus !== 1 && custPayStatus !== 1) {
                            if(receiveStatus === 1){
                                profit = (parseFloat(sale.customer_due) || 0) - (parseFloat(sale.grand_total) || 0) - resellerPackagePrice;
                            } else {
                                profit = customerTotalPrice - resellerPaidAmt - resellerDueAmt - resellerPackagePrice - alreadyCollected;
                            }
                        } else if (payStatus !== 1 && custPayStatus === 1) {
                            profit = customerTotalPrice - resellerPaidAmt - itemDue - resellerPackagePrice - alreadyCollected;
                        } else if (payStatus === 2) {
                            profit = customerTotalPrice - resellerPaidAmt - resellerDueAmt - resellerPackagePrice - alreadyCollected;
                        } else {
                            profit = customerTotalPrice - itemDue - resellerPackagePrice - alreadyCollected;
                        }
                    }

                    var destinationName = (parseInt(sale.delivary_method || 0, 10) === 1) ? 'Customer' : 'Reseller';

                    var resellerPayLabel = payStatus === 2 ? 'Partial' : (payStatus === 1 ? 'Paid' : 'Due');
                    var resellerPayClass = payStatus === 2 ? 'label-warning' : (payStatus === 1 ? 'label-success' : 'label-danger');
                    var custPayLabel     = custPayStatus === 2 ? 'Partial' : (custPayStatus === 1 ? 'Paid' : 'Due');
                    var custPayClass     = custPayStatus === 2 ? 'label-warning' : (custPayStatus === 1 ? 'label-success' : 'label-danger');
                    var adjustedBadge    = sale.adjusted_at ? `<br><span class="label label-info" title="Adjusted on ${sale.adjusted_at}">Adjusted</span>` : '';

                    html += `<tr class="payment-order-row ${profit < 0 ? 'danger' : ''} ${payStatus === 1 ? 'success' : ''}"
                        data-payment-status="${payStatus}"
                        data-customer-payment-status="${custPayStatus}"
                        data-reseller-receive-status="${receiveStatus}"
                        ${profit < 0 ? 'title="This order has negative profit and will reduce the net payout."' : ''}>
                        <td class="text-center"><input type="checkbox" name="order_check_box[${sale.id}]" class="row-checkbox skip" ${payStatus === 1 && profit === 0 ? 'disabled title="No payout — payment is complete with zero profit."' : ''} /></td>
                        <td class="text-center" onClick="saleDetails(${sale.id})" data-toggle="modal" data-target="#modalDetails">${sale.order_date}</td>
                        <td class="text-center" onClick="saleDetails(${sale.id})" data-toggle="modal" data-target="#modalDetails">
                            ${formatOrderId(sale)}
                            <input type="hidden" name="order_id[${sale.id}]" value="${sale.id}">
                        </td>
                        <td class="text-center">${destinationName}</td>
                        <td class="text-right"><strong>${sale.total_qty}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${totalAmount.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${shippingCharge.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${orderDiscount.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${resellerGrandTotal.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${resellerPackagePrice.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${resellerPaidAmt.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong>${resellerDueAmt.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0f7ff;"><strong class="${azanProfit < 0 ? 'text-danger' : ''}">${azanProfit.toFixed(2)}</strong></td>
                        <td class="text-center">
                            <span class="label ${resellerPayClass}">${resellerPayLabel}</span>${adjustedBadge}
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;"><strong>${customerSubTotal.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0fdf4;"><strong>${customerShippingCharge.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0fdf4;"><strong>${customerOrderDiscount.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0fdf4;"><strong>${customerTotalPrice.toFixed(2)}</strong></td>
                        <td class="text-right" style="background-color:#f0fdf4;">${customerPaidDisplay.toFixed(2)}</td>
                        <td class="text-right" style="background-color:#f0fdf4;">${customerDueDisplay.toFixed(2)}</td>
                        <td class="text-center">
                            <span class="label ${custPayClass}">${custPayLabel}</span>${adjustedBadge}
                        </td>
                        <td class="text-right">
                            <strong class="${profit < 0 ? 'text-danger' : ''}">${profit.toFixed(2)}</strong>
                            <input type="hidden" name="profit[${sale.id}]" value="${profit.toFixed(2)}">
                            <input type="hidden" name="subtotal[${sale.id}]" value="${(resellerGrandTotal + resellerPackagePrice - resellerPaidAmt).toFixed(2)}">
                            <input type="hidden" name="customer_paid[${sale.id}]" value="${customerPaidAmt.toFixed(2)}">
                            <input type="hidden" name="customer_total_price[${sale.id}]" value="${customerTotalPrice.toFixed(2)}">
                            <input type="hidden" name="reseller_receive_status[${sale.id}]" value="${receiveStatus}">
                        </td>
                    </tr>`;

                    grand_qty                    += parseFloat(sale.total_qty) || 0;
                    total_reseller_sub_total     += totalAmount;
                    total_shipping_charge        += shippingCharge;
                    total                        += resellerGrandTotal;
                    total_order_discount         += orderDiscount;
                    total_reseller_paid          += resellerPaidAmt;
                    total_due                    += resellerDueAmt;
                    total_azan_profit            += azanProfit;
                    total_customer_sub_total     += customerSubTotal;
                    total_customer_shipping_charge += customerShippingCharge;
                    total_customer_total         += customerTotalPrice;
                    total_customer_order_discount += customerOrderDiscount;
                    total_customer_paid          += customerPaidDisplay;
                    total_customer_due           += customerDueDisplay;
                    total_packet_price           += resellerPackagePrice;
                    total_profit                 += profit;
                }
            });

            if (filteredSales.length === 0 || html === '') {
                $('#salesReportTable tbody').html('<tr><td colspan="22" class="text-center">No orders found for the selected date range.</td></tr>');
                $('#salesReportTable tfoot').html('');
                updateGrandTotalBox({
                    total_count: 0, total_qty: 0, reseller_sub_total: 0, reseller_shipping_charge: 0,
                    reseller_order_discount: 0, reseller_grand_total: 0, reseller_packet_price: 0,
                    reseller_paid: 0, reseller_due: 0, azan_profit: 0, customer_sub_total: 0,
                    customer_shipping_charge: 0, customer_order_discount: 0, customer_total: 0,
                    customer_paid: 0, customer_due: 0, profit: 0
                });
                $('#select-all').prop({ checked: false, indeterminate: false });
                updateTotalAmount();
                renderPaymentPagination(1);
                return;
            }

            // Append the generated rows to the table
            $('#salesReportTable tbody').html(html);

            // Update totals in the footer
            $('#salesReportTable tfoot').html(`
                <tr class="active">
                    <th colspan="4" class="text-right">Total :</th>
                    <th class="text-right">${Math.round(grand_qty)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_reseller_sub_total.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_shipping_charge.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_order_discount.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_packet_price.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_reseller_paid.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_due.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0f7ff;">${total_azan_profit.toFixed(2)}</th>
                    <th></th>
                    <th class="text-right" style="background-color:#f0fdf4;">${total_customer_sub_total.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0fdf4;">${total_customer_shipping_charge.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0fdf4;">${total_customer_order_discount.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0fdf4;">${total_customer_total.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0fdf4;">${total_customer_paid.toFixed(2)}</th>
                    <th class="text-right" style="background-color:#f0fdf4;">${total_customer_due.toFixed(2)}</th>
                    <th></th>
                    <th class="text-right">${total_profit.toFixed(2)}</th>
                </tr>
            `);

            updateGrandTotalBox({
                total_count: filteredSales.filter(s => s.order_status != 0).length,
                total_qty: grand_qty,
                reseller_sub_total: total_reseller_sub_total,
                reseller_shipping_charge: total_shipping_charge,
                reseller_order_discount: total_order_discount,
                reseller_grand_total: total,
                reseller_packet_price: total_packet_price,
                reseller_paid: total_reseller_paid,
                reseller_due: total_due,
                azan_profit: total_azan_profit,
                customer_sub_total: total_customer_sub_total,
                customer_shipping_charge: total_customer_shipping_charge,
                customer_order_discount: total_customer_order_discount,
                customer_total: total_customer_total,
                customer_paid: total_customer_paid,
                customer_due: total_customer_due,
                profit: total_profit
            });

            // Reset the "select all" checkbox state
            document.getElementById('select-all').checked = false;
            updateTotalAmount();
            renderPaymentPagination(1);
        });

        $('#clearFilter').on('click', function() {
            filteredSales = [];
            $('#start_date').val(initialStartDate);
            $('#end_date').val(initialEndDate);
            $('#paymentOrderSearch').val('');
            $('#salesReportTable tbody').html(initialPaymentRows);
            $('#salesReportTable tfoot').html(initialPaymentFooter);
            if (initialGrandTotals) updateGrandTotalBox(initialGrandTotals);
            $('#reportResult').empty();
            $('#select-all').prop({ checked: false, indeterminate: false });
            updateTotalAmount();
            renderPaymentPagination(1);
        });

        $(document).on('click', '.payment-page-link', function(event) {
            event.preventDefault();

            if ($(this).parent().hasClass('disabled') || $(this).parent().hasClass('active')) {
                return;
            }

            renderPaymentPagination($(this).data('page'));
        });

        $('#paymentRowsPerPage').on('change', function() {
            renderPaymentPagination(1);
        });

        $('#paymentOrderSearch').on('input', function() {
            $('#select-all').prop({ checked: false, indeterminate: false });
            renderPaymentPagination(1);
        });

        $('#paymentOutForm').on('submit', function(event) {
            if (document.getElementById('submitPaymentOut').disabled) {
                event.preventDefault();
            }
        });

        updateTotalAmount();
        renderPaymentPagination(1);
    </script>
@endpush

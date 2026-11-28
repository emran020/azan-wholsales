@php
    $total_payment_without_order_id = 0;
@endphp
@forelse ($payment_without_order_id as $item)
    @php
        $total_payment_without_order_id += $item->amount;
    @endphp
@empty
@endforelse
@php
    $total_return_without_order_id = 0;
@endphp
@forelse ($return_without_order_id as $item)
    @php
        $total_return_without_order_id += $item->total_amount;
    @endphp
@empty
@endforelse
<script type="text/javascript">
    $(document).ready(function() {
        if (!$('#payform').is(':visible')) {
            $('#payform').hide();
        }
        $('.paytoggle_down').click(function() {
            $("#payform").slideDown();
            return false;
        });
        $('.paytoggle_up').click(function() {
            $("#payform").slideUp();
            return false;
        });

        $('#addSupllierModalForm').on('show.bs.modal', function() {
            var resellerId = $('#reseller').val();
            fetchDueOrders(resellerId, '');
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
                    <a href="#" class="paytoggle_up tip" title="" data-original-title="Hide Form">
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
                    <a href="{{ route('admin.reseller_balance_report_pdf.balancePDF', [$reseller->id] + request()->all()) }}"
                        class="tip" title="" data-original-title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.reseller_balance_report_xlxs.balanceXLXS', [$reseller->id] + request()->all()) }}"
                        class="tip" title="" data-original-title="Download as XLS">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" id="image2" class="tip" title=""
                        data-original-title="Save as Image">
                        <i class="icon fa fa-file-picture-o"></i>
                    </a>
                </li>
                      <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                              <li>
                                <a href="#" data-toggle="modal" data-target="#addSupllierModalForm"
                                    onclick="$('#reseller').val('{{ $reseller->id }}');">
                                    <i class="fa fa-plus"></i> Add Payment
                                </a>
                            </li>
                            <li>
                                <a
                                    href="{{ route('admin.reseller.create_invoice', $reseller->id) }}">
                                    <i class="fa fa-download"></i>Create Invoice
                                </a>
                            </li>
                            <li>
                                <a
                                    href="{{ route('admin.reseller.invoice_list', $reseller->id) }}">
                                    <i class="fa fa-download"></i>Invoice List
                                </a>
                            </li>
                            <li>
                                <a
                                    href="{{ route('admin.reseller.paymentout_list', $reseller->id) }}">
                                    <i class="fa fa-save"></i>Payment Out List
                                </a>
                            </li>
                            <li>
                                <a
                                    href="{{ route('admin.reseller.paymentout_create', $reseller->id) }}">
                                    <i class="fa fa-save"></i>Reseller Payment Out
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
                <p class="introtext">Please customize the report below</p>

                <div id="payform" style="display: {{ request('b_start_date') || request('b_end_date') || request('report_type') || request('showing_type') ? 'block' : 'none' }};">

                    <form action="{{ route('admin.reseller.details', $reseller->id) }}" method="get">
                        <input type="hidden" name="active_tab" value="balance">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="b_start_date">Start Date</label>
                                    <input type="date" name="b_start_date" value="{{ request('b_start_date') }}"
                                        class="form-control" id="b_start_date">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="b_end_date">End Date</label>
                                    <input type="date" name="b_end_date"
                                        value="{{ request('b_end_date', date('Y-m-d')) }}" class="form-control" id="b_end_date">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="report_type">Payment Status</label>
                                    <select name="report_type" id="report_type" class="form-control">
                                        <option value="" {{ request('report_type') === null || request('report_type') === '' ? 'selected' : '' }}>Select Type</option>
                                        <option value="0" {{ request('report_type') == '0' ? 'selected' : '' }}>Due</option>
                                        <option value="1" {{ request('report_type') == '1' ? 'selected' : '' }}>Paid</option>
                                        <option value="2" {{ request('report_type') == '2' ? 'selected' : '' }}>Partial</option>
                                        <option value="all" {{ request('report_type') == 'all' ? 'selected' : '' }}>All</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="showing_type">Showing Type</label>
                                    <select name="showing_type" id="showing_type" class="form-control">
                                        <option value="" {{ request('showing_type') === null || request('showing_type') === '' ? 'selected' : '' }}>Select Type</option>
                                        <option value="page_wise" {{ request('showing_type') == 'page_wise' ? 'selected' : '' }}>Page Wise(20 per page)</option>
                                        <option value="all_order" {{ request('showing_type') == 'all_order' ? 'selected' : '' }}>All Order</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="">&nbsp;</label>
                                    <div class="controls row" style="margin: 0; padding: 0;">
                                        <div class="col-xs-6" style="padding-left: 0; padding-right: 5px;">
                                            <button type="submit" class="btn btn-primary btn-block input-xs"><i class="fa fa-filter"></i> Filter</button>
                                        </div>
                                        <div class="col-xs-6" style="padding-right: 0; padding-left: 5px;">
                                            <a href="{{ route('admin.reseller.details', $reseller->id) }}" class="btn btn-danger btn-block input-xs"><i class="fa fa-refresh"></i> Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="clearfix"></div>

                <div class="table-responsive">
                    <table
                        class="table table-bordered table-hover table-striped table-condensed reports-table reports-table">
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
                                <th colspan="3"></th>
                            </tr>
                            <tr>
                                <th>SL</th>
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
                                <th>Paid Amount</th>
                                <th>Balance</th>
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
                            $total_customer_sub_total = 0;
                            $total_customer_shipping_charge = 0;
                            $total_customer_order_discount = 0;
                            $total_customer_total = 0;
                            $total_customer_paid = 0;
                            $total_customer_due = 0;
                            $total_azan_profit = 0;
                            $total_profit = 0;
                            $total_balance = 0;
                            $total_reseller_payout = 0;
                        @endphp

                        <tbody>
                            @if($opening_balance)
                                <tr style="background-color:#fff3cd; font-weight:bold;">
                                    <td class="text-center"></td>
                                    <td class="text-center"></td>
                                    <td class="text-center" colspan="2">Outstanding Balance (Before {{ request('b_start_date', date('Y-m-d')) }})</td>
                                    <td class="text-right" colspan="19"></td>
                                    <td class="text-right">{{ number_format($opening_balance, 2) }}</td>
                                </tr>
                                @php
                                    $total_balance = $opening_balance;
                                @endphp
                            @endif
                            @forelse ($sales_all as $item)
                                @if ($item->order_status != 0)
                                    @php
                                        $azan_profit = $item->computed_azan_profit ?? round(($item->total_amount ?? 0) - ($item->relationLoaded('order_items') ? $item->order_items->sum(fn($oi) => ($oi->cost_price ?? 0) * ($oi->quantity ?? 0)) : 0), 2);
                                        $total_azan_profit += $azan_profit;
                                        $profit = $item->computed_profit ?? (($item->customer_total_price ?? (($item->customer_sub_total ?? 0) + ($item->customer_shipping_charge ?? 0))) - (($item->total_amount ?? 0) + ($item->shipping_charge ?? 0)) - ($item->reseller_package_price ?? 0));
                                        $total_profit += $profit;
                                        $reseller_grand_total = ($item->total_amount ?? 0) + ($item->shipping_charge ?? 0);
                                        $total += $reseller_grand_total;
                                        $grand_qty += ($item->total_qty ?? 0);
                                        $total_reseller_sub_total += ($item->total_amount ?? 0);
                                        $total_shipping_charge += ($item->shipping_charge ?? 0);
                                        $total_order_discount += ($item->order_discount ?? 0);
                                        $total_packet_price += ($item->reseller_package_price ?? 0);
                                        $total_reseller_paid += ($item->paid ?? 0);
                                        $total_due += ($item->due ?? 0);
                                        $total_customer_sub_total += ($item->customer_sub_total ?? 0);
                                        $total_customer_shipping_charge += ($item->customer_shipping_charge ?? 0);
                                        $total_customer_order_discount += ($item->reseller_discount ?? 0);
                                        $total_customer_total += ($item->customer_total_price ?? 0);
                                        $total_customer_paid += ($item->customer_paid ?? 0);
                                        $total_customer_due += ($item->customer_due ?? 0);

                                        $reseller_paid_amount = $item->reseller_payments->sum('amount');
                                        $total_reseller_payout += $reseller_paid_amount;
                                        $balance = $profit - $reseller_paid_amount;
                                        $total_balance += $balance;
                                    @endphp
                                    <tr class="{{ $profit < 0 ? 'danger' : '' }} {{ $item->payment_status == 1 ? 'success' : '' }}">
                                        <td class="text-center">{{ ($sales_all->firstItem() ?? 1) + $loop->index }}</td>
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
                                        </td>
                                        <td class="text-center">
                                            {{ ucfirst($item->delivary_method == 1 ? 'Customer' : 'Reseller') }}
                                        </td>
                                        <td class="text-right"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ $item->total_qty }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($item->total_amount ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($item->shipping_charge ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($item->order_discount ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($reseller_grand_total, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($item->reseller_package_price ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($item->paid ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>{{ number_format($item->due ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0f7ff;"
                                            onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong class="{{ $azan_profit < 0 ? 'text-danger' : '' }}">{{ number_format($azan_profit, 2) }}</strong>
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
                                            <strong>{{ number_format($item->customer_sub_total ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0fdf4;">
                                            <strong>{{ number_format($item->customer_shipping_charge ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0fdf4;">
                                            <strong>{{ number_format($item->reseller_discount ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0fdf4;">
                                            <strong>{{ number_format($item->customer_total_price ?? 0, 2) }}</strong>
                                        </td>
                                        <td class="text-right" style="background-color:#f0fdf4;">
                                            {{ number_format($item->customer_paid ?? 0, 2, '.', '') }}
                                        </td>
                                        <td class="text-right" style="background-color:#f0fdf4;">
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
                                            <strong class="{{ $profit < 0 ? 'text-danger' : '' }}">{{ number_format($profit, 2) }}</strong>
                                        </td>
                                        <td class="text-right">{{ number_format($reseller_paid_amount ?? 0, 2) }}</td>
                                        <td class="text-right">{{ number_format($total_balance, 2) }}</td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="24" class="text-center">No Data Found</td>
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
                                <th></th>
                                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_sub_total, 2) }}</th>
                                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_shipping_charge, 2) }}</th>
                                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_order_discount, 2) }}</th>
                                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_total, 2) }}</th>
                                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_paid, 2) }}</th>
                                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_due, 2) }}</th>
                                <th></th>
                                <th class="text-right">{{ number_format($total_profit, 2) }}</th>
                                <th class="text-right">{{ number_format($total_reseller_payout, 2) }}</th>
                                <th class="text-right">{{ number_format($total_balance, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="text-right">
                        {{ $sales_all->links() }}
                    </div>

                    @if(isset($all_balance_totals))
                        <div class="box box-primary" style="margin-top: 25px; border-top: 3px solid #3c8dbc; box-shadow: 0 1px 3px rgba(0,0,0,0.12);">
                            <div class="box-header with-border" style="background-color: #f8fafc; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                                <h3 class="box-title" style="font-size: 15px; font-weight: bold; color: #1e40af; margin: 0;">
                                    <i class="fa fa-calculator"></i> Grand Total (All Data) &mdash; <span class="label label-primary">{{ number_format($all_balance_totals['total_count']) }} Orders</span>
                                </h3>
                                @if(!empty($all_balance_totals['opening_balance']))
                                    <span style="font-size: 13px; font-weight: bold; color: #856404; background-color: #fff3cd; padding: 4px 8px; border-radius: 4px; border: 1px solid #ffeeba;">
                                        Outstanding Balance (Before {{ request('b_start_date', date('Y-m-d')) }}): {{ number_format($all_balance_totals['opening_balance'], 2) }}
                                    </span>
                                @endif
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
                                                <th rowspan="2" class="text-center" style="vertical-align: middle; background-color: #e2e8f0; color: #1e293b;"><b>Paid<br>Amount</b></th>
                                                <th rowspan="2" class="text-center" style="vertical-align: middle; background-color: #fee2e2; color: #991b1b;"><b>Balance</b></th>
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
                                                <td class="text-center" style="vertical-align: middle; font-size: 14px;">{{ number_format($all_balance_totals['total_qty'], 0) }}</td>

                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_balance_totals['reseller_sub_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_balance_totals['reseller_shipping_charge'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_balance_totals['reseller_order_discount'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: #1e40af; font-size: 14px;">{{ number_format($all_balance_totals['reseller_grand_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_balance_totals['reseller_packet_price'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: #15803d;">{{ number_format($all_balance_totals['reseller_paid'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: #b91c1c;">{{ number_format($all_balance_totals['reseller_due'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: {{ ($all_balance_totals['azan_profit'] ?? 0) < 0 ? '#b91c1c' : '#1e40af' }}; font-size: 14px; font-weight: bold;">
                                                    {{ number_format($all_balance_totals['azan_profit'] ?? 0, 2) }}
                                                </td>

                                                <td class="text-right" style="background-color: #f0fdf4;">{{ number_format($all_balance_totals['customer_sub_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4;">{{ number_format($all_balance_totals['customer_shipping_charge'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4;">{{ number_format($all_balance_totals['customer_order_discount'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4; color: #166534; font-size: 14px;">{{ number_format($all_balance_totals['customer_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4; color: #15803d;">{{ number_format($all_balance_totals['customer_paid'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4; color: #b91c1c;">{{ number_format($all_balance_totals['customer_due'], 2) }}</td>

                                                <td class="text-right" style="background-color: #fef3c7; font-size: 14px; color: {{ $all_balance_totals['profit'] < 0 ? '#b91c1c' : '#15803d' }};">
                                                    {{ number_format($all_balance_totals['profit'], 2) }}
                                                </td>
                                                <td class="text-right" style="background-color: #f1f5f9; font-size: 14px;">{{ number_format($all_balance_totals['reseller_payout'], 2) }}</td>
                                                <td class="text-right" style="background-color: #fee2e2; font-size: 14px; color: {{ $all_balance_totals['balance'] < 0 ? '#b91c1c' : '#15803d' }};">
                                                    {{ number_format($all_balance_totals['balance'], 2) }}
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
</div>

{{-- Start Insert Modal --}}
    <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Reseller Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.resellers-payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="reseller">Reseller Store Name</label>
                                    <input type="hidden" name="reseller" id="reseller" class="form-control select2" style="width: 100%;">
                                </div>
                                <div class="md-form mb-4" id="due_orders_container" style="display:none;">
                                    <label>Select Orders to Pay (Leave unchecked to pay oldest first)</label>
                                    <div id="due_orders_list" style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 0;">
                                        <div style="padding: 8px; background: #f5f5f5; border-bottom: 1px solid #ddd; display: flex; gap: 8px; flex-wrap: wrap;">
                                            <input type="date" id="due_start_date" class="form-control input-sm" style="width: 150px;">
                                            <input type="date" id="due_end_date" class="form-control input-sm" style="width: 150px;">
                                            <input type="text" id="due_orders_search" class="form-control input-sm" placeholder="Search orders..." style="width: 200px;">
                                        </div>
                                        <table class="table table-bordered table-striped" style="margin-bottom:0;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;"><input type="checkbox" id="select_all_orders"> All</th>
                                                    <th>Order Ref</th>
                                                    <th>Date</th>
                                                    <th>Due Amount (Reseller)</th>
                                                    <th>Due Amount (Customer)</th>
                                                    <th>Shipping Charge</th>
                                                    <th>Packet Charge</th>
                                                </tr>
                                            </thead>
                                            <tbody id="due_orders_tbody">
                                                <!-- Rows populated via AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div style="margin-top: 10px; font-weight: bold;">
                                        Total Due: <span id="total_due_amount">0.00</span>
                                    </div>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                                    <input type="number" name="amount" id="amount" class="form-control validate"
                                        required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                                    <input type="date" name="date" id="date" class="form-control validate" value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="payment_type">Payment
                                        Type</label>
                                    <select name="paid_by" id="paid_by" class="form-control" onchange="payingBy()">
                                        <option value="cash">Cash</option>
                                        <option value="Online">Online Payment</option>
                                        <option value="Bkash">Bkash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket</option>
                                        <option value="gift_card">Gift Card</option>
                                        <option value="CC">Credit Card</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <span id="credit_card"></span>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                                    <input type="text" name="comment" id="comment" class="form-control validate">
                                </div>


                                <div class="modal-footer">
                                     <input type="submit" name="add_payment" value="Add Payment"
                                        class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

<script type="text/javascript">
    $(document).ready(function() {
        $('#image2').off('click').on('click', function() {
            html2canvas($('.payments-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                        "image/octet-stream");
                    a.download = 'payments-report.jpg';
                    a.click();
                }
            });
        });
    });

      function fetchDueOrders(resellerId, pfx) {
            pfx = pfx || '';
            if (!resellerId) {
                $('#' + pfx + 'due_orders_container').hide();
                $('#' + pfx + 'due_orders_tbody').html('');
                $('#' + pfx + 'total_due_amount').text('0.00');
                return;
            }

            var startDate = $('#' + pfx + 'due_start_date').val();
            var endDate = $('#' + pfx + 'due_end_date').val();

            $.ajax({
                url: '/admin/people/resellers-payment/due-orders/' + resellerId,
                type: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function(data) {
                    var html = '';
                    var totalDue = 0;
                    if (data.length > 0) {
                        data.forEach(function(order) {
                            var packetCharge = order.packet_charge ? parseFloat(order.packet_charge).toFixed(2) : '0.00';
                            var customerDue = order.customer_due ? parseFloat(order.customer_due).toFixed(2) : '0.00';
                            var shippingCharge = order.shipping_charge ? parseFloat(order.shipping_charge).toFixed(2) : '0.00';
                            var resellerOrderHtml = order.reseller_order_id ? '<br><small>Reseller Order Id: ' + order.reseller_order_id + '</small>' : '';
                            html += '<tr>';
                            html += '<td class="text-center"><input type="checkbox" name="selected_orders[]" value="'+order.id+'" class="order-checkbox" data-due="'+order.due+'" data-packet="'+packetCharge+'"></td>';
                            html += '<td>' + order.reference_formatted + resellerOrderHtml + '</td>';
                            html += '<td>' + order.created_at_formatted + '</td>';
                            html += '<td>' + parseFloat(order.due).toFixed(2) + '</td>';
                            html += '<td>' + customerDue + '</td>';
                            html += '<td>' + shippingCharge + '</td>';
                            html += '<td>' + packetCharge + '</td>';
                            html += '</tr>';
                            totalDue += parseFloat(order.due) + parseFloat(packetCharge);
                        });
                        $('#' + pfx + 'due_orders_tbody').html(html);
                        $('#' + pfx + 'total_due_amount').text(totalDue.toFixed(2));
                        $('#' + pfx + 'due_orders_container').show();
                        $('#' + pfx + 'select_all_orders').iCheck('uncheck');

                        // Initialize iCheck on order checkboxes
                        $('#' + pfx + 'due_orders_tbody .order-checkbox').iCheck({
                            checkboxClass: 'icheckbox_square-blue',
                            increaseArea: '20%'
                        });

                        // Select All
                        var updatingSelectAll = false;
                        $('#' + pfx + 'select_all_orders').off('ifChanged').on('ifChanged', function() {
                            if (updatingSelectAll) return;
                            var isChecked = $(this).prop('checked');
                            $('#' + pfx + 'due_orders_tbody .order-checkbox').each(function() {
                                $(this).iCheck(isChecked ? 'check' : 'uncheck');
                            });
                            calcAmount(pfx);
                        });

                        // Individual checkbox (delegated)
                        $('#' + pfx + 'due_orders_tbody').off('ifChanged', '.order-checkbox').on('ifChanged', '.order-checkbox', function() {
                            var $checkboxes = $('#' + pfx + 'due_orders_tbody .order-checkbox');
                            var total = $checkboxes.length;
                            var checked = $checkboxes.filter(':checked').length;
                            updatingSelectAll = true;
                            if (total > 0 && total === checked) {
                                $('#' + pfx + 'select_all_orders').iCheck('check');
                            } else if (checked === 0) {
                                $('#' + pfx + 'select_all_orders').iCheck('uncheck');
                            }
                            updatingSelectAll = false;
                            calcAmount(pfx);
                        });

                        function calcAmount(p) {
                            var total = 0;
                            var $checked = $('#' + p + 'due_orders_tbody .order-checkbox:checked');
                            $checked.each(function() {
                                total += parseFloat($(this).data('due')) + parseFloat($(this).data('packet'));
                            });
                            if ($checked.length > 0) {
                                $('#' + p + 'amount').val(total.toFixed(2)).prop('readonly', true);
                            } else {
                                $('#' + p + 'amount').val('').removeAttr('readonly');
                            }
                        }
                        // Search filter for due orders table
                        $('#' + pfx + 'due_orders_search').off('keyup').on('keyup', function() {
                            var query = $(this).val().toLowerCase();
                            $('#' + pfx + 'due_orders_tbody tr').each(function() {
                                var rowText = $(this).text().toLowerCase();
                                $(this).toggle(rowText.indexOf(query) > -1);
                            });
                        });

                        // Re-fetch on date change
                        $('#' + pfx + 'due_start_date, #' + pfx + 'due_end_date').off('change').on('change', function() {
                            fetchDueOrders(resellerId, pfx);
                        });
                    } else {
                        $('#' + pfx + 'due_orders_tbody').html('<tr><td colspan="7" class="text-center">No due orders found.</td></tr>');
                        $('#' + pfx + 'total_due_amount').text('0.00');
                        $('#' + pfx + 'due_orders_container').show();
                    }
                },
                error: function() {
                    alert("Error fetching due orders.");
                }
            });
        }
</script>

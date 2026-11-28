<script type="text/javascript">
    $(document).ready(function() {
        if (!$('#form').is(':visible')) {
            $('#form').hide();
        }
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
        <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Reseller Sales Report </h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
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
                    <a href="{{ route('admin.resellers_sales_report_pdf.salesPDF', [$reseller->id] + request()->all()) }}"
                        class="tip" title="" data-original-title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.reseller_sales_report_xlxs.salesXLXS', [$reseller->id] + request()->all()) }}"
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
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="#" data-toggle="modal" data-target="#addSupllierModalFormSales"
                                onclick="$('#sales_reseller').val('{{ $reseller->id }}');">
                                <i class="fa fa-plus"></i> Add Payment
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.create_invoice', $reseller->id) }}">
                                <i class="fa fa-download"></i>Create Invoice
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.invoice_list', $reseller->id) }}">
                                <i class="fa fa-download"></i>Invoice List
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.paymentout_list', $reseller->id) }}">
                                <i class="fa fa-save"></i>Payment Out List
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.paymentout_create', $reseller->id) }}">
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

                @php
                    $salesFilterExpanded = request()->filled('s_start_date')
                        || request()->filled('s_end_date')
                        || request()->filled('s_warehouse_id')
                        || request()->filled('sales_search')
                        || request()->filled('sales_per_page');
                @endphp

                <div id="form" style="display: {{ $salesFilterExpanded ? 'block' : 'none' }};">

                    <form action="{{ route('admin.reseller.sales_report') }}" method="get">
                        <input type="hidden" name="reseller_id" value="{{ $reseller->id }}">
                        <input type="hidden" name="active_tab" value="sales">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="s_start_date">Start Date</label>
                                    <input type="date" name="s_start_date" id="s_start_date"
                                        class="form-control validate" value="{{ request('s_start_date') }}">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="s_end_date">End Date</label>
                                    <input type="date" name="s_end_date" id="s_end_date"
                                        class="form-control validate" value="{{ request('s_end_date', date('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="sales_per_page">Per Page</label>
                                    <select name="sales_per_page" id="sales_per_page" class="form-control input-xs">
                                        @foreach ([10, 20, 50, 100] as $pageSize)
                                            <option value="{{ $pageSize }}"
                                                {{ (int) request('sales_per_page', 20) === $pageSize ? 'selected' : '' }}>
                                                {{ $pageSize }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="sales_search">Search Orders</label>
                                    <input type="search" name="sales_search" id="sales_search"
                                        class="form-control input-xs" value="{{ request('sales_search') }}"
                                        placeholder="Order ID, date, warehouse, status...">
                                </div>
                            </div>
                            <div class="col-sm-3">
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
                    </form>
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
                        @endphp

                        <tbody>
                            @forelse ($sales as $item)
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
                                    @endphp
                                    <tr class="{{ $profit < 0 ? 'danger' : '' }} {{ $item->payment_status == 1 ? 'success' : '' }}">
                                        <td class="text-center">{{ ($sales->firstItem() ?? 1) + $loop->index }}</td>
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
                                            <strong class="{{ $azan_profit < 0 ? 'text-danger' : '' }}">
                                                {{ number_format($azan_profit, 2) }}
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
                                            <strong class="{{ $profit < 0 ? 'text-danger' : '' }}">
                                                {{ number_format($profit, 2) }}
                                            </strong>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="22" class="text-center">No Data Found</td>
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
                            </tr>
                        </tfoot>
                    </table>
                    @if ($sales->hasPages())
                        <div class="row">
                            <div class="col-sm-6">
                                <p class="pagination-info" style="margin-top: 20px;">
                                    Showing {{ $sales->firstItem() }} to {{ $sales->lastItem() }}
                                    of {{ $sales->total() }} sales
                                </p>
                            </div>
                            <div class="col-sm-6 text-right">
                                {{ $sales->onEachSide(1)->links() }}
                            </div>
                        </div>
                    @endif

                    @if(isset($all_sales_totals))
                        <div class="box box-primary" style="margin-top: 25px; border-top: 3px solid #3c8dbc; box-shadow: 0 1px 3px rgba(0,0,0,0.12);">
                            <div class="box-header with-border" style="background-color: #f8fafc; padding: 10px 15px;">
                                <h3 class="box-title" style="font-size: 15px; font-weight: bold; color: #1e40af; margin: 0;">
                                    <i class="fa fa-calculator"></i> Grand Total (All Data) &mdash; <span class="label label-primary">{{ number_format($all_sales_totals['total_count']) }} Orders</span>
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
                                                <td class="text-center" style="vertical-align: middle; font-size: 14px;">{{ number_format($all_sales_totals['total_qty'], 0) }}</td>

                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_sub_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_shipping_charge'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_order_discount'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: #1e40af; font-size: 14px;">{{ number_format($all_sales_totals['reseller_grand_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff;">{{ number_format($all_sales_totals['reseller_packet_price'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: #15803d;">{{ number_format($all_sales_totals['reseller_paid'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; color: #b91c1c;">{{ number_format($all_sales_totals['reseller_due'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0f7ff; font-size: 14px; color: {{ ($all_sales_totals['azan_profit'] ?? 0) < 0 ? '#b91c1c' : '#1e40af' }}; font-weight: bold;">
                                                    {{ number_format($all_sales_totals['azan_profit'] ?? 0, 2) }}
                                                </td>

                                                <td class="text-right" style="background-color: #f0fdf4;">{{ number_format($all_sales_totals['customer_sub_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4;">{{ number_format($all_sales_totals['customer_shipping_charge'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4;">{{ number_format($all_sales_totals['customer_order_discount'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4; color: #166534; font-size: 14px;">{{ number_format($all_sales_totals['customer_total'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4; color: #15803d;">{{ number_format($all_sales_totals['customer_paid'], 2) }}</td>
                                                <td class="text-right" style="background-color: #f0fdf4; color: #b91c1c;">{{ number_format($all_sales_totals['customer_due'], 2) }}</td>

                                                <td class="text-right" style="background-color: #fef3c7; font-size: 14px; color: {{ $all_sales_totals['profit'] < 0 ? '#b91c1c' : '#15803d' }};">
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
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#image').off('click').on('click', function() {
            html2canvas($('.sales-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                        "image/octet-stream");
                    a.download = 'sales-report.jpg';
                    a.click();
                }
            });
        });
    });

    $(document).on('show.bs.modal', '#addSupllierModalFormSales', function() {
        var resellerId = $('#sales_reseller').val();
        fetchDueOrders(resellerId, 'sales_');
    });
</script>

{{-- Start Add Reseller Payment Modal --}}
<div class="modal fade" id="addSupllierModalFormSales" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                                <label for="sales_reseller">Reseller Store Name</label>
                                <input type="hidden" name="reseller" id="sales_reseller" class="form-control" style="width: 100%;">
                            </div>
                            <div class="md-form mb-4" id="sales_due_orders_container" style="display:none;">
                                <label>Select Orders to Pay (Leave unchecked to pay oldest first)</label>
                                <div id="sales_due_orders_list" style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 0;">
                                    <div style="padding: 8px; background: #f5f5f5; border-bottom: 1px solid #ddd; display: flex; gap: 8px; flex-wrap: wrap;">
                                        <input type="date" id="sales_due_start_date" class="form-control input-sm" style="width: 150px;">
                                        <input type="date" id="sales_due_end_date" class="form-control input-sm" style="width: 150px;">
                                        <input type="text" id="sales_due_orders_search" class="form-control input-sm" placeholder="Search orders..." style="width: 200px;">
                                    </div>
                                    <table class="table table-bordered table-striped" style="margin-bottom:0;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;"><input type="checkbox" id="sales_select_all_orders"> All</th>
                                                <th>Order Ref</th>
                                                <th>Date</th>
                                                <th>Due Amount (Reseller)</th>
                                                <th>Due Amount (Customer)</th>
                                                <th>Shipping Charge</th>
                                                <th>Packet Charge</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sales_due_orders_tbody"></tbody>
                                    </table>
                                </div>
                                <div style="margin-top: 10px; font-weight: bold;">
                                    Total Due: <span id="sales_total_due_amount">0.00</span>
                                </div>
                            </div>
                            <div class="md-form mb-4">
                                <label for="sales_amount">Amount</label>
                                <input type="number" name="amount" id="sales_amount" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="sales_date">Payment Date</label>
                                <input type="date" name="date" id="sales_date" class="form-control validate" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="md-form mb-4">
                                <label for="sales_paid_by">Payment Type</label>
                                <select name="paid_by" id="sales_paid_by" class="form-control">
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
                            <span id="sales_credit_card"></span>
                            <div class="md-form mb-4">
                                <label for="sales_comment">Comment</label>
                                <input type="text" name="comment" id="sales_comment" class="form-control validate">
                            </div>
                            <div class="modal-footer">
                                <input type="submit" name="add_payment" value="Add Payment" class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Add Reseller Payment Modal --}}

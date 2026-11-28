<div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products Purchase Report
    </h2>
    <div class="box-icon">
        <ul class="btn-tasks">
            <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                    <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                </a>
                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                    <li>
                        <a href="#" data-toggle="modal" data-target="#">
                            <i class="fa fa-plus"></i> Add/Update Product Report by CSV </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.report.purchase_report_by_single_product.Excel', $product_id) }}"
                            data-action="export_excel">
                            <i class="fa fa-file-excel-o"></i> Export to
                            Excel file </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.report.purchase_report_by_single_product.Pdf', $product_id) }}"
                            data-action="export_pdf">
                            <i class="fa fa-file-pdf-o
                        "></i>
                            Download to Pdf file </a>
                    </li>
                    <li class="divider"></li>
                    <li>
                        <a href="#" id="delete" data-action="delete">
                            <i class="fa fa-trash-o"></i> Delete
                            Product Report </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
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

<div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

    <form action="#" method="GET">
        <input type="hidden" name="search" value="1">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse </label>
                    <select name="warehouse_id" id="warehouse_id" class="form-control">
                        <option value="">All</option>
                        @foreach ($warehouse as $item)
                            <option value="{{ $item->id }}"
                                {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                {{ ucfirst($item->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                    <input type="date" name="start_date" id="start_date" class="form-control validate"
                        value="{{ request()->start_date }}">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                    <input type="date" name="end_date" id="end_date" class="form-control"
                        value="{{ request()->end_date ?? date('Y-m-d') }}">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label data-error="wrong" data-success="right" for="order_status">Sale Type </label>
                    <select name="order_status" id="order_status" class="form-control">
                        <option value="">All</option>
                        <option value="0" {{ request()->order_status == '0' ? 'selected' : '' }}>
                            Cancel</option>
                        <option value="1" {{ request()->order_status == '1' ? 'selected' : '' }}>
                            Pending</option>
                        <option value="2" {{ request()->order_status == '2' ? 'selected' : '' }}>
                            Confirm</option>
                        <option value="3" {{ request()->order_status == '3' ? 'selected' : '' }}>
                            Hold</option>
                        <option value="4" {{ request()->order_status == '4' ? 'selected' : '' }}>
                            Shipped</option>
                        <option value="5" {{ request()->order_status == '5' ? 'selected' : '' }}>
                            Delivered</option>
                        <option value="6" {{ request()->order_status == '6' ? 'selected' : '' }}>
                            Partial Delivered</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="sub">&nbsp;</label>
                    <input type="button" id="Filter" value="Filter"
                        class="form-control btn btn-primary input-xs">
                </div>
            </div>
        </div>
    </form>
</div>

<table class="table table-bordered table-hover table-striped reports-table">
    <input type="hidden" name="product_id" id="product_id" value="{{ $product_id }}">

    <thead>
        <tr>
            <th>SL</th>
            <th>Purchase ID</th>
            <th>Product</th>
            <th>Date</th>
            <th>Warehouse</th>
            <th>Purchased By</th>
            <th>Purchased To</th>
            <th>Payment Type</th>
            <th>Quantity</th>
            <th>Return Quantity</th>
            <th>Cost Price</th>
            <th>Purchase Cost</th>
            <th>Received Quantity</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php
            $quantity = 0;
            $total_cost = 0;
            $purchase_cost = 0;
            $cost_price = 0;
            $quantity_received = 0;
            $return_quantity = 0;
        @endphp
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($item->purchase_date)
                        @php
                            $extrastr = $item->purchase->id;
                            if (strlen($item->purchase->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->purchase->id)));
                        } @endphp
                        PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->purchase->id }}
                    @endif
                </td>
                <td>{!! $item->product ? '<strong>' . $item->product->sku . '</strong>' . '--' . ucfirst($item->product->name) : '' !!}</td>
                <td>{{ $item->purchase_date ? $item->purchase_date : '' }}</td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>
                    {{ $item->user ? ucfirst($item->user->name) : '' }}
                </td>
                <td>
                    {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                </td>
                <td class="text-center">
                    @if ($item->purchase->payment_status == 2)
                        <span class="label label-warning">{{ 'Partial' }}</span>
                    @elseif($item->purchase->payment_status == 0)
                        <span class="label label-danger">{{ 'Due' }}</span>
                    @elseif($item->purchase->payment_status == 1)
                        <span class="label label-success">{{ 'Paid' }}</span>
                    @endif
                </td>
                <td class="text-right">
                    {{ $item->quantity_received }}
                    @php
                        $quantity_received += $item->quantity_received;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->return_quantity }}
                    @php
                        $return_quantity += $item->return_quantity;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->product->cost_price }}
                    @php
                        $cost_price += $item->product->cost_price;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->purchase_cost }}
                    @php
                        $purchase_cost += $item->purchase_cost;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->quantity }}
                    @php
                        $quantity += $item->quantity;
                    @endphp
                </td>

                <td class="text-right">
                    {{ number_format($item->total_cost, 2) }}
                    @php
                        $total_cost += $item->total_cost;
                    @endphp
                </td>
            </tr>
        @empty
            <tr>
                <th class="text-center" colspan="13">Data Not Found</th>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="8">TOTAL</th>
            <th class="text-right">{{ $quantity_received }}</th>
            <th class="text-right">{{ $return_quantity }}</th>
            <th class="text-right">{{ $cost_price }}</th>
            <th class="text-right">{{ $purchase_cost }}</th>
            <th class="text-right">{{ $quantity }}</th>
            <th class="text-right">{{ number_format($total_cost, 2) }}</th>
        </tr>
    </tfoot>
</table>

<script>
    $(document).ready(function() {
        // $('#form').hide();
        $('.toggle_down').click(function() {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function() {
            $("#form").slideUp();
            return false;
        });
        $('#Filter').click(function() {
            var product_id = $('#product_id').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var warehouse_id = $('#warehouse_id').find(":selected").val();
            var order_status = $('#order_status').find(":selected").val();

            // console.log(warehouse_id);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.report.report_by_search_product') }}',
                data: {
                    product_id: product_id,
                    start_date: start_date,
                    end_date: end_date,
                    warehouse_id: warehouse_id,
                    order_status: order_status,
                },
                success: function(response) {
                    console.log(response);
                    $("#add_item").val('');
                    $("#reportResult").html(response.html);


                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });

        });
    });
</script>

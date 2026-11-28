@php
    use App\Models\Coupon;
@endphp
<div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Single Product Sales Report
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
                        <a href="{{ route('admin.report.report_by_product_excel') }}" data-action="export_excel">
                            <i class="fa fa-file-excel-o"></i> Export to
                            Excel file </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.report.report_by_product_pdf') }}" data-action="export_pdf">
                            <i class="fa fa-file-pdf-o
                            "></i> Download to Pdf file </a>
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
    <input type="hidden" name="product_id" value="{{ $product_id }}">
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Order Id</th>
            <th>Name & SKU</th>
            <th>Customer Name</th>
            <th>Warehouse</th>
            <th>Cost Price</th>
            <th>Sale Price</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Total</th>
        </tr>
    </thead>
    @php
        $total_quantity = 0;
        $total_price = 0;
        $total_cost = 0;
    @endphp
    <tbody>
        @foreach ($data as $item)
            {{-- {{ $item->order . 'dgdfgdg' }} --}}
			@if($item->order)
				<tr>
					<td>{{ $loop->iteration }}</td>
					<td>{{ $item->order->order_date ?? date('Y-m-d') }}</td>
					<td>
						@php
							$extrastr = $item->order->id;
							if (strlen($item->order->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                            }else{
                                $extrastr = substr('0000000', 0, floor(7 - strlen($item->order->id)));
                            }
                        @endphp
						ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
					</td>
					<td>{{ $item->product_sku }}--{{ $item->product_name }}</td>
					<td>{{ $item->order->name }}</td>
					<td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
					@if ($item?->product?->product_type == 3)
						@php
							$cost_price = 0;

							foreach ($item?->product?->comboProducts as $item2) {
								$price = $item2->product->cost_price;
								$cost_price += $price;
							}

						@endphp
						<td class="text-right">{{ $cost_price }}</td>
					@else
						<td class="text-right">{{ $item->product ? $item->product->cost_price : 0 }}</td>
					@endif
					<td class="text-right">{{ $item->price }}</td>
					<td class="text-right">{{ $item->quantity }}</td>
                    <td>
                        @if ($item->order->order_status == 0)
                            Cancel
                        @elseif ($item->order->order_status == 1)
                            Pending
                        @elseif ($item->order->order_status == 2)
                            Confirm
                        @elseif ($item->order->order_status == 3)
                            Hold
                        @elseif ($item->order->order_status == 4)
                            Shipped
                        @elseif ($item->order->order_status == 5)
                            Delivered
                        @elseif ($item->order->order_status == 6)
                            Partial Delivered
                        @endif
                    </td>
					<td class="text-right">
						@php
							$lineTotal = 0;
							if ($item->order->coupon_code && $item->order->coupon_type == 'percentage') {
								$coupon = Coupon::where('coupon_code', $item->order->coupon_code)->first();

								if ($coupon) {
									$value = $coupon->value;
									$preLineTotal = $item->price * $item->quantity;
									$discount = ($preLineTotal * $value) / 100;
									$lineTotal = $preLineTotal - $discount;
								}
							} else {
								// Calculate line total without coupon
								$lineTotal = $item->price * $item->quantity;
							}
						@endphp
						{{ number_format($lineTotal, 2) }}
						{{-- {{ $coupon }} --}}
					</td>
                    

					<input type="hidden" name="" value="{{ $item->product?->id }}" id="product_id">
				</tr>
			@endif
            @php
                $total_quantity += $item->quantity;
                $total_price += $lineTotal;

                if ($item?->product?->product_type == 3) {
                    $total_cost += $cost_price * $item->quantity;
                } else {
                    $total_cost += $item->quantity * ($item->product ? $item->product->cost_price : 0);
                }
            @endphp
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="8" class="text-right">S.Total:</th>
            <th class="text-right">{{ $total_quantity }}</th>
            <th class="text-right">{{ number_format($total_price, 2) }}</th>
        </tr>
    </tfoot>
</table>

<div>
    <table class="table table-bordered table-hover table-striped reports-table">
        <thead>
            <tr>
                <th>#</th>
                <th class="text-center">Cost Price</th>
                <th class="text-center">Sale Price</th>
                <th class="text-center">Profite</th>
            </tr>
        </thead>
        {{-- @php
            $total_quantity = 0;
            $total_stock_price = 0;
        @endphp
        @foreach ($total_data as $report_data)
            @php
                $total_quantity += $report_data->total_qty;
                $total_stock_price +=
                    $report_data->total_amount - ($report_data->discount + $report_data->coupon_discount);
            @endphp
        @endforeach --}}
        <tbody>
            <tr>
                <th>TOTAL</th>
                <th class="text-center">{{ number_format($total_cost, 2) }}</th>
                <th class="text-center">{{ number_format($total_price, 2) }}</th>
                <th class="text-center">{{ number_format($total_price - $total_cost, 2) }}</th>
            </tr>
        </tbody>
    </table>
</div>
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
                url: '{{ URL::route('admin.report.report_by_product') }}',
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

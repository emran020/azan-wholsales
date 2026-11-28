@extends('admin.layouts.master')
@section('title')
    Sales Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Profit </a></li>
                <li class="active">Sales Profit </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: @php echo date('Y-m-d H:i:s') @endphp )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box sale-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Profit Data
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
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.salesProfitExcel', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as XLSX">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <!-- <li class="dropdown">
                        <a href="{{ route('admin.report.salesPdf', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li> -->
                    <li class="dropdown">
                        <a href="" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')
                    <div id="form" style="display: {{ request()->search ? 'block' : 'none' }};">

                        <form action="{{ route('admin.report.sale_profit') }}" method="GET">
                            <input type="hidden" name="search" value="1">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse </label>
                                        <select name="warehouse_id" id="warehouse_id" class="form-control" onchange="show_online_option();">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

								<div class="col-sm-3" id="show_web_option">
                                    @php
                                        $warehouse_id = request()->warehouse_id;
                                        $web_id = request()->web_id;
                                    @endphp
                                    @if ($warehouse_id == 1)
                                        <label for="warehouse_id">Sub Warehouse </label>

                                        <select name="web_id" id="web_id" 
                                                class="form-control pos-input-tip">
                                            <option value="" {{ $web_id == '' ? 'selected' : '' }}>All Warehouse</option>
                                            <option value="1" {{ $web_id == 1 ? 'selected' : '' }}>Savers Hall</option>
                                            <option value="2" {{ $web_id == 2 ? 'selected' : '' }}>Eurasia Supplies</option>
                                            <option value="3" {{ $web_id == 3 ? 'selected' : '' }}>Azan Wholesale (API)</option>
											<option value="4" {{ $web_id == 4 ? 'selected' : '' }}>Savers + Eurasia</option>
                                        </select>
                                    @else
                                        <label for="warehouse_id">Sub Warehouse</label> <select name="web_id" id="web_id"
                                            class="form-control pos-input-tip">
                                                <option value="">Sub Warehouse</option>
                                        </select>
                                    @endif
                                </div>
								<div class="col-sm-3">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="traffic_source">Traffic Source </label>
                                        <select name="traffic_source" id="traffic_source" class="form-control">
											<option value="">All</option>
											<option value="facebook" {{ request()->traffic_source === 'facebook' ? 'selected' : '' }}>Facebook</option>
											<option value="google" {{ request()->traffic_source === 'google' ? 'selected' : '' }}>Google</option>
											<option value="instagram" {{ request()->traffic_source === 'instagram' ? 'selected' : '' }}>Instagram</option>
											<option value="youtube" {{ request()->traffic_source === 'youtube' ? 'selected' : '' }}>Youtube</option>
											<option value="Others" {{ request()->traffic_source === 'Others' ? 'selected' : '' }}>Others</option>
										</select>
                                    </div>
                                </div>
								<div class="col-sm-3">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="note_text">Note</label>
										<input type="text" name="note_text" id="note_text" class="form-control" value="{{ request()->note_text ?? '' }}"/>

                                    </div>
                                </div>

                                <div class="col-sm-3">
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
								 <div class="col-sm-3">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="form-control validate" value="{{ request()->start_date }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" id="end_date" class="form-control"
                                            value="{{ request()->end_date ?? date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Warehouse</th>
                                    <th>Sold By</th>
                                    <th>Sold To</th>
                                    <th>Order</th>
                                    <th>Quantity</th>
                                    <th>Shipping</th>
                                    <th>Total Cost</th>
                                    <th>Total Sale</th>
                                    <th>Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sub_total = null;
                                    $quantity = null;
                                    $discounts = null;
                                    $total_shipping_charge = 0;
                                    $tax = null;
                                    $grand_total = null;
                                    $profit = 0;
                                    $total_profit = 0;
                                    $total_sale_cost = 0;
                                @endphp
                                @foreach ($data as $item)
                                    <tr>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $loop->iteration }}</td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                }else{
                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                }
                                            @endphp
                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->order_date }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->user ? ucfirst($item->user->name) : '' }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
											@if ($item->reseller_id != null)
												@php
													$resellerstore = App\Models\ResellerStore::where('reseller_id', $item->reseller_id)->first();

												@endphp
												{{ $resellerstore->store_name }}
											@else
												{{ $item->customer ? ucfirst($item->customer->name) : '' }}
											@endif
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->order_status == 0)
                                                <span class="label label-danger">{{ 'Canceled' }}</span>
                                            @elseif ($item->order_status == 1)
                                                <span class="label label-warning" style="background-color: #f39c12 !important;">{{ 'Pending' }}</span>
                                            @elseif ($item->order_status == 2)
                                                <span class="label label-primary">{{ 'Confirm' }}</span>
                                            @elseif ($item->order_status == 3)
                                                <span class="label label-default" style="background-color: #777 !important;">{{ 'Hold' }}</span>
                                            @elseif ($item->order_status == 4)
                                                <span class="label label-info" style="background-color: #3c8dbc !important;">{{ 'Shipped' }}</span>
                                            @elseif ($item->order_status == 5)
                                                <span class="label label-success">{{ 'Delivered' }}</span>
                                            @elseif ($item->order_status == 6)
                                                <span class="label label-warning" style="background-color: #e08e0b !important;">{{ 'Partial-Delivered' }}</span>
                                            @endif
                                        </td>

                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->total_qty }}
                                            @php
                                                $quantity += $item->total_qty;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->shipping_charge }}
                                            @php
                                                $total_shipping_charge += $item->shipping_charge;
                                            @endphp

                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $total_cost = 0;
                                            @endphp

                                            @foreach ($item->order_items as $sales_item)
                                                @php
                                                    if ($sales_item->product_type != 3) {
                                                        if ($item->total_qty == 0) {
                                                            $total_cost = 0;
                                                        } else {
                                                            $total_cost +=
                                                                $sales_item->quantity * $sales_item->product->cost_price;
                                                        }
                                                    } else {
                                                        foreach ($sales_item?->product?->comboProducts as $item2) {
                                                            $price = $item2->product->cost_price;
                                                            $total_cost += $price;
                                                        }
                                                    }

                                                @endphp
                                            @endforeach
                                            @php
                                                $total_sale_cost += $total_cost;
                                            @endphp

                                            {{ $total_cost }}
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ number_format(($item->grand_total-$item->shipping_charge), 2) }}
                                            @php
                                                $grand_total += $item->grand_total - $item->shipping_charge;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $profit = ($item->grand_total - $item->shipping_charge) - $total_cost;
                                                $total_profit += $profit;
                                            @endphp
                                            {{ $profit }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7">TOTAL Per Page</th>
                                    <th class="text-right">Qty: {{ $quantity }}</th>
                                    <th class="text-right">Shipping: {{ $total_shipping_charge }}</th>
                                    <th class="text-right">Cost: {{ number_format($total_sale_cost, 2) }}</th>
                                    <th class="text-right">Sale: {{ number_format($grand_total, 2) }}</th>
                                    <th class="text-right">Profit: {{ number_format($total_profit, 2) }}</th>
                                </tr>
                                
                            </tfoot>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>


            @hasanyrole('SuperAdmin')
                <div>
                    <table class="table table-bordered table-hover table-striped reports-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Total Shipping Charge (TK)</th>
                                <th class="text-center">Total sale cost (TK)</th>
                                <th class="text-center">Grand Total (TK)</th>
                                <th class="text-center">Total Profit (TK)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $summary = $total_data->first() ?? null;
                            @endphp
                            <tr>
                                <th>TOTAL</th>
                                <th class="text-center">{{ $summary ? $summary->total_qty : 0 }}</th>
                                <th class="text-center">{{ $summary ? $summary->total_shipping_charge : 0 }}</th>
                                <th class="text-center">{{ $summary ? $summary->total_sale_cost : 0 }}</th>
                                <th class="text-center">{{ $summary ? number_format($summary->net_grand_total, 2) : 0 }}</th>
                                <th class="text-center">{{ $summary ? number_format($summary->total_profit, 2) : 0 }}</th>
                            </tr>
                            <tr>
                                    <th ></th>
                                    <th class="text-right" style="font-weight: normal; font-size: 11px;"></th>
                                    <th class="text-right" style="font-weight: normal; font-size: 11px;">{{ numberToWords($summary->total_shipping_charge) }}</th>
                                    <th class="text-right" style="font-weight: normal; font-size: 11px;">{{ numberToWords($summary->total_sale_cost) }}</th>
                                    <th class="text-right" style="font-weight: normal; font-size: 11px;">{{ numberToWords($summary->net_grand_total) }}</th>
                                    <th class="text-right" style="font-weight: normal; font-size: 11px;">{{ numberToWords($summary->total_profit) }}</th>
                                </tr>
                        </tbody>
                    </table>
                </div>
            @endhasanyrole
        </div>
        <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <span id="details_content"></span>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script type="text/javascript">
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
            });
            // $(document).ready(function() {
            //     $('#image').click(function(event) {
            //         event.preventDefault();
            //         html2canvas($('.sale-table'), {
            //             onrendered: function(canvas) {
            //                 openImg(canvas.toDataURL());
            //             }
            //         });
            //         return false;
            //     });
            // });
            $('#image').click(function() {
                html2canvas($('.sale-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'sale-report.jpg';
                        a.click();
                    }
                });
            });

            // $(document).ready(function() {
            // var table = $('#example').DataTable({
            // responsive: true
            // });


            // });
        </script>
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
            function show_online_option() {
				var warehouse_id = $('#warehouse_id').val();
				var we_option_html = `<label for="warehouse_id">Sub-Warehouse *</label> <select name="web_id" id="web_id"
													class="form-control pos-input-tip">
														<option value="">Select Warehouse</option>
														<option value="1">Savers Pharma</option>
														<option value="2">Eurasia Supplies</option>
														<option value="3">Azan Wholesale (API)</option>
														<option value="4">Savers + Eurasia</option>
												</select>`;
				var we_option_html_2 = `<label for="warehouse_id">Sub-Warehouse</label> <select name="web_id" id="web_id"
													class="form-control pos-input-tip">
														<option value="">No Sub Warehouse</option>
														
												</select>`;
				if (warehouse_id == 1) {
					$('#show_web_option').html(we_option_html);
				} else {
					$('#show_web_option').html(we_option_html_2);
				}
			}
        </script>
    @endpush
@endsection
@push('scripts')
@endpush

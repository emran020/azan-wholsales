@extends('admin.layouts.master')
@section('title')
    Sales Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Report</a></li>
                <li class="active">Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:12 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box sale-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Report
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
                        <a href="{{ route('admin.report.salesExcel', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.salesPdf', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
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
                    <div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

                        <form action="{{ route('admin.report.sale_report') }}" method="GET">
                            <input type="hidden" name="search" value="1">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse </label>
                                        <select name="warehouse_id" id="warehouse_id" class="form-control" onchange="show_online_option();">
                                            <option value="">All</option>
                                            @foreach ($warehouse as $item)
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
                                        $pos_option = request()->pos_option;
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
                                    @elseif ($warehouse_id == 3)
                                        <label for="pos_option">POS Options</label> 
                                        <select name="pos_option" id="pos_option" class="form-control pos-input-tip">
                                            <option value="2" {{ $pos_option == 2 ? 'selected' : '' }}>All Sales</option> 
                                            <option value="1" {{ $pos_option == 1 ? 'selected' : '' }}>POS Sales</option>
                                            <option value="0" {{ $pos_option == 0 ? 'selected' : '' }}>Without POS Sales</option>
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
                                    <th>Payment</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Discount</th>
                                    <th>Shipping Charge</th>
                                    <th>Tax</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Due</th>
									<th>Traffic Source</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sub_total = null;
                                    $quantity = null;
                                    $discounts = null;
                                    $shipping_charge = null;
                                    $tax = null;
                                    $grand_total = null;
                                    $paid_total = null;
                                    $due_total = null;
                                    $advance_total = null;
                                @endphp
                                @forelse ($data as $item)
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
                                        <td>
										@if($item->web_id)
											@if($item->web_id == 1)
                                                Savers Hall
                                            @elseif($item->web_id == 2)
                                                Eurasia Supplies
                                            @elseif($item->web_id == 3)
                                                Azan Wholesale (API)
                                            @else
                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                                            @endif
										@else
											{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
										@endif
										</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->user ? ucfirst($item->user->name) : '' }}
                                        </td>
										
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->customer ? ucfirst($item->customer->name) : '' }}
                                        </td>
										
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->order_status == 0)
                                                <span class="label label-danger">{{ 'Canceled' }}</span>
                                            @elseif ($item->order_status == 1)
                                                <span class="label label-info">{{ 'Pending' }}</span>
                                            @elseif ($item->order_status == 2)
                                                <span class="label label-info">{{ 'Confirm' }}</span>
                                            @elseif ($item->order_status == 3)
                                                <span class="label label-info">{{ 'Hold' }}</span>
                                            @elseif ($item->order_status == 4)
                                                <span class="label label-info">{{ 'Shipped' }}</span>
                                            @elseif ($item->order_status == 5)
                                                <span class="label label-success">{{ 'Delivered' }}</span>
                                            @elseif ($item->order_status == 6)
                                                <span class="label label-warning">{{ 'Partial-Delivered' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->payment_status == 2 && $item->due!=0)
                                                <span class="label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1 || $item->due==0)
                                                <span class="label label-success">{{ 'Paid' }}</span>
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
                                            @if($item->order_status==0)
                                                0.00
                                                @php
                                                    $sub_total += 0;
                                                @endphp
                                            @else
                                                {{ number_format($item->sub_total, 2) }}
                                                @php
                                                    $sub_total += $item->sub_total;
                                                @endphp
                                            @endif
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->order_discount }}
                                            @php
                                                $discounts += $item->order_discount;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->shipping_charge }}
                                            @php
                                                $shipping_charge += $item->shipping_charge;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->taxes_value }}
                                            @php
                                                $tax += $item->taxes_value;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                             @if($item->order_status==0)
                                                0.00
                                                @php
                                                    $grand_total += 0;
                                                @endphp
                                            @else
                                                {{ number_format($item->grand_total, 2) }}
                                                @php
                                                    $grand_total += $item->grand_total;
                                                @endphp
                                            @endif
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">

                                            {{ number_format($item->paid, 2) }}
                                            @php
                                                $paid_total += $item->paid;
                                            @endphp
                                        </td>
                                        <td class="text-right {{ $item->grand_total - $item->paid < 0 ? 'text-danger' : '' }}" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if($item->order_status==0)
                                                    {{ number_format($item->due, 2) }}
                                                @if ($item->grand_total >= $item->paid)
                                                    @php
                                                        $due_total += $item->due;
                                                    @endphp
                                                @else
                                                    @php
                                                        $advance_total += $item->due;
                                                    @endphp
                                                @endif
                                            @else
                                                    {{ number_format($item->grand_total - $item->paid, 2) }}
                                                    @if ($item->grand_total >= $item->paid)
                                                        @php
                                                            $due_total += $item->grand_total - $item->paid;
                                                        @endphp
                                                    @else
                                                        @php
                                                            $advance_total += $item->grand_total - $item->paid;
                                                        @endphp
                                                    @endif
                                            @endif

                                            
                                        </td>
										<td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->trafic_source ? ucfirst($item->trafic_source) : '' }}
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
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($sub_total, 2) }}</th>
                                    <th class="text-right">{{ $discounts }}</th>
                                    <th class="text-right">{{ $shipping_charge }}</th>
                                    <th class="text-right">{{ $tax }}</th>
                                    <th class="text-right">{{ number_format($grand_total, 2) }}</th>
                                    <th class="text-right">{{ number_format($paid_total, 2) }}</th>
                                    <th class="text-right">

                                        Due: {{ number_format($due_total, 2) }} <br>
                                        Advance: {{ number_format($advance_total, 2) }}

                                    </th>
									<th></th>
                                </tr>
                            </tfoot>
                        </table>

                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Discount</th>
                                    <th class="text-center">Shipping Charge</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Paid</th>
                                    <th class="text-center">Due</th>
                                    <th class="text-center">Advance</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <th>TOTAL</th>
                                    <th class="text-center">{{ $reportData?->total_quantity ?? 0 }}</th>
                                    <th class="text-center">{{ number_format($reportData?->total_sub_total, 2) }}</th>
                                    <th class="text-center">{{ number_format($reportData?->total_order_discount, 2) }}
                                    </th>
                                    <th class="text-center">{{ number_format($reportData?->total_shipping_charge, 2) }}
                                    </th>
                                    <th class="text-center">{{ number_format($reportData?->total_grand_total, 2) }}</th>
                                    <th class="text-center">{{ number_format($reportData?->total_paid_total, 2) }}</th>
                                    <th class="text-center">{{ number_format($reportData?->total_due_total, 2) }}</th>
                                    <th class="text-center">{{ number_format($reportData?->total_advance_total, 2) }}</th>
                                </tr>
                            </tbody>
                        </table>


                        <div class="row">
                            <div class="col-sm-6 col-md-6">
								<table class="table table-bordered table-hover table-striped reports-table">
									<thead>
										<tr>
											<th>#</th>
											<th class="text-center">Traffic Source</th>
											<th class="text-center">Note</th>
											<th class="text-center">Count</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<th>TOTAL</th>
											<th class="text-center">{{ request()->traffic_source ?? '-' }}</th>
											<th class="text-center">{{ request()->note_text ?? '-' }}</th>
											<th class="text-center">{{ $total_orders }}
											</th>
										</tr>
									</tbody>
								</table>
							</div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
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
														<option value="1">Savers Hall</option>
														<option value="2">Eurasia Supplies</option>
														<option value="3">Azan Wholesale (API)</option>
														<option value="4">Savers + Eurasia</option>
												</select>`;
                var we_option_html_2 = `<label for="pos_option">POS Options</label> <select name="pos_option" id="pos_option"
													class="form-control pos-input-tip">
                                                        <option value="2">All Sales</option>
														<option value="1">POS Sales</option>
                                                        <option value="0">Without POS</option>
												</select>`;
				var we_option_html_3 = `<label for="warehouse_id">Sub-Warehouse</label> <select name="web_id" id="web_id"
													class="form-control pos-input-tip">
														<option value="">No Sub Warehouse</option>
														
												</select>`;
				if (warehouse_id == 1) {
					$('#show_web_option').html(we_option_html);
				}else if (warehouse_id == 3) {
                    $('#show_web_option').html(we_option_html_2);
                } else {
					$('#show_web_option').html(we_option_html_3);
				}
			}
        </script>
    @endpush
@endsection
@push('scripts')
@endpush

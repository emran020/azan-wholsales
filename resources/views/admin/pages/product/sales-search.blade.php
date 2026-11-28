@extends('admin.layouts.master')
@section('title')
    Sales Details Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Details Report</a></li>
                <li class="active">Sales Details Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::{{ \Request::ip() }} <span class="hidden-sm">( Last login at: 04/11/2021 15:11
                        )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box product-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>{{ $data['product']->name }}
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
                        <a href="{{ route('admin.sales.sales_search_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.sales.sales-search_pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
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

                    <div id="form" style="display: block;">
                        <form action="{{ route('admin.sales.sales_details') }}" method="POST" enctype="multipart/form-data"
                            onsubmit="return onFormSubmit(this);">

                            @csrf
                            {{-- {{$id}} --}}
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="start_date">Form </label>
                                    <input type="date" name="start_date" id="start_date" class="form-control validate"
                                        value="">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="end_date">To </label>
                                    <input type="date" name="end_date" id="end_date" class="form-control validate"
                                        value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control">
                                        <option value="">All</option>
                                        @foreach ($warehouse as $item)
                                            <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="status">Order Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="1">In Order</option>
                                        <option value="2">Partial</option>
                                        <option value="0">Return</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <input type="hidden" value="{{ $id }}" name="product_id">
                            </div>
                            <div class="col-md-4">
                                <div class="md-form mb-4">

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for=""> </label>
                                    <input type="submit" class="btn btn-info btn-block form-control" value="Search">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="md-form mb-4">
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
                                    <th>Sale Date</th>
                                    <th>Order Id</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th>
                                    <th>Cost Price</th>
                                    <th>Unit Price</th>
                                    <th>Discount</th>
                                    <th>Total Cost Price</th>
                                    <th>Total Sale Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = null;
                                    $cost_price = null;
                                    $unit_price = null;
                                    $discount = null;
                                    $grand_total_cost = null;
                                    $grand_total_sale = null;
                                @endphp
                                @foreach ($data['order_item'] as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $item->created_at }}</td>
                                        <td class="text-center">
                                            @if ($item->product_order_id)
                                                @php
                                                    $extrastr = $item->product_order_id;
                                                    if (strlen($item->product_order_id) < 6) {
                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->product_order_id)));
                                                    }else{
                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->product_order_id)));
                                                    }
                                                @endphp
												@if(!empty($item->order) && $item->order->order_date)
													ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->product_order_id }}
												@else
													No order date available.
													{{ $item->id }}
												@endif
                                                
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->order)
                                                {{ $item->warehouse ? ucfirst($item->order->warehouse->name) : '' }}
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            {{ $item->quantity }}
                                            @php
                                                $quantity += $item->quantity;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->cost_price }}
                                            @php
                                                $cost_price += $item->cost_price;
                                            @endphp
                                        </td>

                                        <td class="text-right">
                                            {{ $item->unit_price }}
                                            @php
                                                $unit_price += $item->unit_price;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->total_discount }}
                                            @php
                                                $discount += $item->total_discount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            @php
                                                $total_cost_price = $item->quantity * $item->cost_price;
                                                $grand_total_cost += $total_cost_price;
                                            @endphp
                                            {{ number_format($total_cost_price, 2) }}
                                        </td>
                                        <td class="text-right">
                                            @php
                                                $total_sale_price = $item->total_amount;
                                                $grand_total_sale += $total_sale_price;
                                            @endphp
                                            {{ number_format($total_sale_price, 2) }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-center" colspan="4">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($cost_price, 2) }}</th>
                                    <th class="text-right">{{ number_format($unit_price, 2) }}</th>
                                    <th class="text-right">{{ number_format($discount, 2) }}</th>
                                    <th class="text-right">{{ number_format($grand_total_cost, 2) }}</th>
                                    <th class="text-right">{{ number_format($grand_total_sale, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });
        $('#image').click(function() {
            html2canvas($('.product-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'Product-sales-report.jpg';
                    a.click();
                }
            });
        });
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush

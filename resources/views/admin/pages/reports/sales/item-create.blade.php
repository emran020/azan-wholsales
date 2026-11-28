@extends('admin.layouts.master')
@section('title')
    Sales Item Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Item Report</a></li>
                <li class="active">Add Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>

    <div class="box sale-item-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i> Item Sales Report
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
                        <a href="{{ route('admin.report.item_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.item_pdf') }}" class="tip" title=""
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

                        <form action="{{ route('admin.report.item_report') }}" method="GET">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse </label>
                                        <select name="warehouse_id" id="warehouse_id" class="form-control select">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}" {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>{{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
								<div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="order_status">Brand </label>
                                        <select name="brand_id" id="brand_id" class="form-control select">
                                            <option value="">Select Brand</option>
											 @foreach ($brands as $brands_data)
                                                <option value="{{ $brands_data->id }}" {{ $brands_data->id == request()->brand_id ? 'selected' : '' }}>{{ ucfirst($brands_data->brand_name) }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
								<div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="order_status">Sale Type </label>
                                        <select name="status" id="order_status" class="form-control select">
                                            <option value="">All</option>
                                            <option class="text-info" value="1" {{request()->status == '1' ? 'selected' : '' }}>Order
                                            <option class="text-warning" value="2" {{request()->status == '2' ? 'selected' : '' }}>Partial-Returned
                                            </option>
                                            <option class="text-danger" value="0" {{request()->status == '0' ? 'selected' : '' }}>Returned
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="form-control validate" value="{{ request()->start_date }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" id="end_date" class="form-control"
                                            value="{{request()->end_date ?? date('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" value="Search"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Customer</th>
                                    <th>Warehouse</th>
                                    <th>Status</th>
                                    <th>Unit Price</th>
                                    <th>Sale Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = null;
                                    $unit_price = null;
                                    $sale_price = null;
                                    $total_amount = null;
                                @endphp
                                @forelse ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->order->order_date }}</td>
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
                                        <td>{{ $item->product_name }}</td>
                                        <td>
                                            @if ($item->product)
                                                {{ $item->product->brand ? $item->product->brand->brand_name : '' }}
                                            @endif
                                        </td>
                                        <td>{{ $item->order->name }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td class="text-center">
                                            @if ($item->status == 0)
                                                <span class="label label-danger">{{ 'Returned' }}</span>
                                            @elseif ($item->status == 2)
                                                <span class="label label-warning">{{ 'Partial-Returned' }}</span>
                                            @else
                                                @if ($item->order->order_status == 0)
                                                    <span class="label label-danger">{{ 'Canceled' }}</span>
                                                @elseif ($item->order->order_status == 1)
                                                    <span class="label label-info">{{ 'Pending' }}</span>
                                                @elseif ($item->order->order_status == 2)
                                                    <span class="label label-info">{{ 'Confirm' }}</span>
                                                @elseif ($item->order->order_status == 3)
                                                    <span class="label label-info">{{ 'Hold' }}</span>
                                                @elseif ($item->order->order_status == 4)
                                                    <span class="label label-info">{{ 'Shipped' }}</span>
                                                @elseif ($item->order->order_status == 5)
                                                    <span class="label label-success">{{ 'Delivered' }}</span>
                                                @elseif ($item->order->order_status == 6)
                                                    <span class="label label-warning">{{ 'Partial-Delivered' }}</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            {{ $item->unit_price }}
                                            @php
                                                $unit_price += $item->unit_price;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->price }}
                                            @php
                                                $sale_price += $item->price;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->quantity }}
                                            @php
                                                $quantity += $item->quantity;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ number_format($item->total_amount, 2) }}
                                            @php
                                                $total_amount += $item->total_amount;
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
                                    <th colspan="10">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($total_amount, 2) }}</th>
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
        </div>
    </div>
@endsection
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
        //         html2canvas($('.sale-item-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.sale-item-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'sale-item-report.jpg';
                    a.click();
                }
            });
        });

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true,
				dom: 'Bfrtip',
				buttons: [
					'copy', 'csv', 'excel', 'pdf', 'print'
				]
            });


        });
    </script>
@endpush

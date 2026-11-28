@extends('admin.layouts.master')
@section('title')
    Product Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Product Report</a></li>
                <li class="active">{{ $customer->name}} </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box product-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Products Report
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
                        <a href="{{ route('admin.customer.sale_products_report_excel', [$customer->id] + request()->query()) }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <!-- <li class="dropdown">
                        <a href="{{ route('admin.report.product_report_pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li> -->
                    <!-- <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li> -->
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please customize the report below</p>

                    <div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

						<form action="{{ route('admin.customer.sale_products_report', $customer->id) }}" method="GET" accept-charset="utf-8">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="keyword">Product</label>
                                        <input type="text" class="form-control" name="keyword" value="{{ $keyword }}" id="add_item" placeholder="Name or SKU" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="category_id">Category</label>
                                        <select name="category_id" class="form-control select input-xs" id="category_id">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}" {{ $item->id == request()->category_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="brand_id">Brand</label>
                                        <select name="brand_id" class="form-control select input-xs" id="brand_id">
                                            <option value="">Select Brand</option>
                                            @foreach ($brand as $item)
                                                <option value="{{ $item->id }}" {{ $item->id == request()->brand_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->brand_name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" class="form-control select input-xs" id="warehouse_id">
                                            <option value="">Select Warehouse</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}" {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="order_status">Sale Status</label>
                                        <select name="order_status" class="form-control select input-xs" id="order_status">
                                            <option value="">All (Exclude Canceled)</option>
                                            <option value="1" {{ $order_status == '1' ? 'selected' : '' }}>Pending</option>
                                            <option value="2" {{ $order_status == '2' ? 'selected' : '' }}>Confirm</option>
                                            <option value="3" {{ $order_status == '3' ? 'selected' : '' }}>Hold</option>
                                            <option value="4" {{ $order_status == '4' ? 'selected' : '' }}>Shipped</option>
                                            <option value="5" {{ $order_status == '5' ? 'selected' : '' }}>Delivered</option>
                                            <option value="6" {{ $order_status == '6' ? 'selected' : '' }}>Partial-Delivered</option>
                                            <option value="0" {{ $order_status == '0' ? 'selected' : '' }}>Canceled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" class="form-control select input-xs" id="payment_status">
                                            <option value="">All Status</option>
                                            <option value="0" {{ $payment_status == '0' ? 'selected' : '' }}>Due</option>
                                            <option value="1" {{ $payment_status == '1' ? 'selected' : '' }}>Paid</option>
                                            <option value="2" {{ $payment_status == '2' ? 'selected' : '' }}>Partial</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="sort_by">Sort By</label>
                                        <select name="sort_by" class="form-control select input-xs" id="sort_by">
                                            <option value="">Default (Qty Desc)</option>
                                            <option value="name_asc" {{ $sort_by == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                                            <option value="name_desc" {{ $sort_by == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                                            <option value="brand_asc" {{ $sort_by == 'brand_asc' ? 'selected' : '' }}>Brand (A-Z)</option>
                                            <option value="brand_desc" {{ $sort_by == 'brand_desc' ? 'selected' : '' }}>Brand (Z-A)</option>
                                            <option value="qty_asc" {{ $sort_by == 'qty_asc' ? 'selected' : '' }}>Quantity (Lower to Higher)</option>
                                            <option value="qty_desc" {{ $sort_by == 'qty_desc' ? 'selected' : '' }}>Quantity (Higher to Lower)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="per_page">Per Page</label>
                                        <select name="per_page" class="form-control select input-xs" id="per_page">
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                            <option value="200" {{ $per_page == '200' ? 'selected' : '' }}>200</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date" value="{{ request()->start_date }}" class="form-control" id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" value="{{ request()->end_date ?? date('Y-m-d') }}" class="form-control" id="end_date">
                                    </div>
                                </div>
                                <div class="col-sm-6 text-right">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div style="margin-top: 5px;">
                                            <input type="submit" id="sub" name="submit_report" value="Search Report" class="btn btn-primary" style="width: 150px;">
                                            <a href="{{ route('admin.customer.sale_products_report', $customer->id) }}" class="btn btn-danger" style="width: 150px; margin-left: 10px;">Reset Report</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">

                        <table id="example" class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Product Name</th>
                                    <th>Product Sku</th>
                                    <th>Category</th>
                                    <th>Brand</th>
                                    <th>Warehouse</th>
                                    <th>Sales Status</th>
                                    <th>Payment Status</th>
                                    <!-- <th>Order Date</th> -->
                                    <th>Total Quantity</th>
                                </tr>
                            </thead>
                            @php
                                $total_purchases = 0;
                                $total_purchase_amount = 0;
                                $total_sales = 0;
                                $total_sold_amount = 0;
                                $p_or_l = 0;
                                $totoal_stk_amount = 0;
                                $total_stk_quantity = 0;
                                $total_adjustment = 0;
                                $isPage = 0;

                            @endphp
                            <tbody>
                                @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td onClick="productDetails({{ $item->product_id }})" data-toggle="modal"
                                                data-target="#modalDetails" class="tip" data-original-title="">
                                                {{ $item->product_name }}</td>
                                            <td onClick="productDetails({{ $item->product_id }})" data-toggle="modal"
                                                data-target="#modalDetails" class="tip" data-original-title="">
                                                {{ $item->product_sku }}
                                            </td>
                                            <td>{{ $item->category_name }}</td>
                                            <td>{{ $item->brand_name }}</td>
                                            <td>{{ $item->warehouse_name }}</td>
                                            <td>
                                                @if ($item->order_status == 1)
                                                    <span class="label label-warning">Pending</span>
                                                @elseif ($item->order_status == 2)
                                                    <span class="label label-info">Confirm</span>
                                                @elseif ($item->order_status == 3)
                                                    <span class="label label-info">Hold</span>
                                                @elseif ($item->order_status == 4)
                                                    <span class="label label-primary">Shipped</span>
                                                @elseif ($item->order_status == 5)
                                                    <span class="label label-success">Delivered</span>
                                                @elseif ($item->order_status == 6)
                                                    <span class="label label-success">Partial-Delivered</span>
                                                @else
                                                    <span class="label label-danger">Canceled</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->payment_status == 0)
                                                    <span class="label label-danger">Due</span>
                                                @elseif ($item->payment_status == 1)
                                                    <span class="label label-success">Paid</span>
                                                @elseif ($item->payment_status == 2)
                                                    <span class="label label-info">Partial</span>
                                                @endif
                                            </td>
                                            <!-- <td>{{ $item->order_date }}</td> -->
                                            <td class="text-right">
                                                {{ $item->total_quantity }}
                                            </td>
                                        </tr>
                                @endforeach
                            </tbody>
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
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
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
    </script>
    <script>
        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_product_for_purchase') }}',
                    data: {
                        term: request.term
                    },
                    success: response,
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            },

            // response: function(event, ui){
            // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
            // },
            //minLength: 2,
            autoFocus: true,
            open: function(event) {},
            close: function() {},
            focus: function(event, ui) {

            },
            open: function() {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function(event, ui) {
                var product_id = ui.item.data;
                // console.log(product_id);
                $("#product_id").val(product_id);
                // $.ajax({
                //     type: "get",
                //     url: '{{ URL::route('admin.report.report_by_product') }}',
                //     data: {
                //         product_id: product_id,
                //     },
                //     success: function(response) {
                //         console.log(response.term);
                //         // $("#add_item").val('');
                //         $("#reportResult").html(response.html);

                //     },
                //     dataType: 'json',
                //     maxResults: 10,
                //     delay: 100
                // });

            }
        });
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.product-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.product-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'product-report.jpg';
                    a.click();
                }
            });
        });
        // $(document).ready(function() {
        // var table = $('#example').DataTable({
        // responsive: true
        // });


        // });

        function productDetails(productId) {
            // console.log(productId);
            $.ajax({
                    url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                    type: 'GET',
                    data: {
                        id: productId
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
    </script>
@endpush

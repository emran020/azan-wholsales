@extends('admin.layouts.master')
@section('title')
    Sale Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sale Report</a></li>
                <li class="active">Single Product Sale Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext"> <strong> Please use the input fields for query your report as you want</strong>
                    </p>
                    @include('admin.alert_message')
                    <div class="row">
                        <form action="{{ route('admin.report.report_by_product') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                <div class="well well-sm">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group wide-tip">
                                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                                <i class="fa fa-barcode addIcon fa-2x"></i>
                                            </div>
                                            <input type="text" name="add_item" value="" onchange="set_null();"
                                                onclick="set_null();" class="form-control ui-autocomplete-input input-lg"
                                                id="add_item" placeholder="Enter Product Name or SKU for Search"
                                                autocomplete="on">
                                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                                <a href="#" id="addManually" class="tip" title=""
                                                    data-original-title="Search Product" tabindex="-1"> <i
                                                        class="fa fa-search addIcon fa-2x" id="addIcon"></i>
                                                </a>
                                                {{-- <input type="submit" class="btn btn-info btn-block" value="Search"> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                            {{-- <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="product">Product Name </label>
                                    <input type="text" name="product" id="product" class="form-control validate"
                                        placeholder="Enter Product Name" value="" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">&nbsp;&nbsp;&nbsp;</label>
                                    <input type="submit" class="btn btn-info btn-block" value="Search">
                                </div>
                            </div> --}}

                        </form>
                    </div>
                    <div class="" id="reportResult">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products Sale Report
                            </h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                                        </a>
                                        <ul class="dropdown-menu pull-right tasks-menus" role="menu"
                                            aria-labelledby="dLabel">

                                            <li>
                                                <a href="#" data-toggle="modal" data-target="#">
                                                    <i class="fa fa-plus"></i> Add/Update Product Report by CSV </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.report.report_all_product_excel') }}"
                                                    data-action="export_excel">
                                                    <i class="fa fa-file-excel-o"></i> Export to
                                                    Excel file </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.report.report_all_product_pdf') }}"
                                                    data-action="export_pdf">
                                                    <i
                                                        class="fa fa-file-pdf-o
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
                        </div>
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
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
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            @php
                                $total_quantity = 0;
                                $total_price = 0;
                            @endphp
                            <tbody>
                                @foreach ($data as $item)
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
                                        <td>{{ $item->product_sku }}--{{ $item->product_name }}</td>
                                        <td>{{ $item->order->name }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td class="text-right">{{ $item->product ? $item->product->cost_price : 0 }}</td>
                                        <td class="text-right">{{ $item->price }}</td>
                                        <td class="text-right">{{ $item->quantity }}</td>
                                        <td class="text-right">
                                            {{ number_format($item->price * $item->quantity, 2) }}</td>
                                        <th class="text-right">{{ $item->order->order_status }}</th>
                                    </tr>

                                    @php
                                        $total_quantity += $item->quantity;
                                        $total_price += $item->quantity * $item->price;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="8" class="text-right">Total:</th>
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
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Total Sale</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <th>TOTAL</th>
                                        <th class="text-center">{{ $sum_quantity }}</th>
                                        <th class="text-center">{{ number_format($total_stock_price, 2) }}</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>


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
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.report.report_by_product') }}',
                    data: {
                        product_id: product_id,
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

            }
        });

        function set_null() {
            document.getElementById("add_item").value = "";
        }
        // $(document).ready(function() {
        // var table = $('#example').DataTable({
        // responsive: true
        // });
        // });
    </script>
@endpush

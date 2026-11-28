@extends('admin.layouts.master')
@section('title')
    Purchase Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchase Report</a></li>
                <li class="active">Purchase Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">

        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')
                    <div class="row">
                        <form action="{{ route('admin.report.report_by_search_product') }}" method="post"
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
                    <div class="clearfix"></div>
                    <div class="" id="reportResult">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products Purchase Report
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
                                                <a href="{{ route('admin.report.all_purchase_report.Excel') }}"
                                                    data-action="export_excel">
                                                    <i class="fa fa-file-excel-o"></i> Export to
                                                    Excel file </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.report.all_purchase_report.Pdf') }}"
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
						<!--form id="filter-form" action="{{ route('admin.group-products.index') }}" method="GET">

                            <table class="table">
                                <tr>
                                    <th style="width: 255px">
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                            <option value="25" {{ $per_page == '200' ? 'selected' : '' }}>200</option>
                                            <option value="50" {{ $per_page == '300' ? 'selected' : '' }}>300</option>
                                            <option value="100" {{ $per_page == '400' ? 'selected' : '' }}>400</option>
                                        </select>
                                    </th>
                                    <th></th>
                                    <th style="width: 300px">
                                        <input type="text" name="keyword" value="" onclick="set_null();" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on">
                                    </th>
                                </tr>
                            </table>

                        </form-->
						
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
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
                                                    $extrastr = $item->purchase_id;
                                                    if (strlen($item->purchase_id) < 6) {
                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->purchase_id)));
                                                } @endphp
                                                PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->purchase_id }}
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
                                            @if ($item->purchase?->payment_status == 2)
                                                <span class="label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->purchase?->payment_status == 0)
                                                <span class="label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->purchase?->payment_status == 1)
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
                                            {{ $item->product ? $item->product->cost_price : 0 }}
                                            @php
                                                $cost_price += $item->product ? $item->product->cost_price : 0;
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
						<div class="row">
							<div class="col-sm-6 col-md-6"></div>
							<div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- end modal --}}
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
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.brand-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.brand-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'brand-report.jpg';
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
        function purchaseDetails(prsId) {
            // console.log(prsId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.modal', 'prsId') }}',
                    type: 'GET',
                    data: {
                        id: prsId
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
                    url: '{{ URL::route('admin.report.report_by_search_product') }}',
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
    </script>
@endpush

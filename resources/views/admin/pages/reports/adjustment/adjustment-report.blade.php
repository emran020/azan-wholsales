@extends('admin.layouts.master')
@section('title')
    Adjustment Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Adjustment Report</a></li>
                <li class="active">Adjustment Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box quantity-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Adjustments Report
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
                        <a href="{{ route('admin.report.adjustment_report_excel', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.adjustment_report_pdf', request()->query()) }}" class="tip" title=""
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

                        <form action="{{ route('admin.report.adjustment_report') }}" method="GET" accept-charset="utf-8">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="adjustment_id">Adjustment ID</label>
                                        <input type="text" name="adjustment_id" placeholder="Enter Adjustment ID" value="{{ request('adjustment_id') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="category_id">Product</label>
                                        <input type="text" class="form-control" name="add_item" value="{{ request('add_item') }}"
                                            id="add_item" placeholder="Enter Product Name or SKU for Search"
                                            autocomplete="on">
                                        <input type="hidden" id="product_id" name="product_id" value="{{ request('product_id') }}">

                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" placeholder="Enter Reference No" value="{{ request('reference_no') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="category_id">Adjustment Type</label>
                                        <select name="adjustment_type" class="form-control select input-xs" id="adjustment_type">
                                            <option value="" {{ request('adjustment_type') == '' ? 'selected' : '' }}>Select Adjustment Type</option>
                                            <option value="addition" {{ request('adjustment_type') == 'addition' ? 'selected' : '' }}>Addition</option>
                                            <option value="subtraction" {{ request('adjustment_type') == 'subtraction' ? 'selected' : '' }}>Subtraction</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="brand_id">Created by</label>
                                        <select name="created_by" class="form-control select input-xs" id="created_by">
                                            <option value="">Select User</option>
                                            @foreach ($data['user'] as $item)
                                                <option value="{{ $item->id }}" {{ request('created_by') == $item->id ? 'selected' : '' }}>{{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label class="control-label" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" class="form-control select input-xs" id="warehouse_id"
                                            title="Warehouse">
                                            <option value="">Select Warehouse</option>
                                            @foreach ($data['warehouse'] as $item)
                                                <option value="{{ $item->id }}" {{ request('warehouse_id') == $item->id ? 'selected' : '' }}>{{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" value="{{ request('end_date') ?? date('Y-m-d') }}"
                                            class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" name="submit_report" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">

                        <table id=""
                            class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Adjustment ID</th>
                                    <th>Reference No</th>
                                    <th>Warehouse</th>
                                    <th>Created By</th>
                                    <th>Note</th>
                                    <th>Products</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['adjustment'] as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ date('d-m-Y, h:i A', strtotime($item->date)) }}</td>
                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;

                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                }

                                            @endphp

                                            AD-{{ date('Ymd', strtotime($item->date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->reference_no ?? 'N/A' }}</td>
                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->user ? $item->user->name : '' }}</td>

                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{!! $item->note !!}</td>
                                        <td onClick="quantityAdjustmentDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @foreach ($item->adjustment_items as $p)
                                                <span><strong>{{ $loop->iteration }}.</strong> {{ $p->product ? $p->product->name : '' }} (<strong>
                                                        {{ $p->quantity }}</strong>) </span>
                                                <b>({{ $p->type }})</b> <br>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $data['adjustment']->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <span id="details_content"></span>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            @if(request()->has('submit_report'))
                $('#form').show();
            @else
                $('#form').hide();
            @endif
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
            html2canvas($('.quantity-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'quantity-adjustment-report.jpg';
                    a.click();
                }
            });
        });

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
                console.log(product_id);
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
    </script>
    <script>
        function quantityAdjustmentDetails(qaId) {
            // console.log(qaId);
            $.ajax({
                    url: '{{ URL::route('admin.quantity_adjustments.show', 'qaId') }}',
                    type: 'GET',
                    data: {
                        id: qaId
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

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>
@endpush

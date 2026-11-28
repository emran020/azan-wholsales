@extends('admin.layouts.master')
@section('title')
    Add Parcel in Redx
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Parcel in Redx</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Parcel in Redx</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-block">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif

                    <form action="{{ route('admin.parcel_store') }}" enctype="multipart/form-data" method="post">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $productOrder->id }}">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4>Order Details</h4>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Order Id: </p>
                                    </div>
                                    <div class="col-lg-9">
                                        @php
                                            $extrastr = $productOrder->id;
                                            if (strlen($productOrder->id) < 6) {
                                                $extrastr = substr('000000', 0, floor(6 - strlen($productOrder->id)));
                                        } @endphp
                                        <p class="text-muted">:
                                            ORD-{{ date('Ymd', strtotime($productOrder->order_date)) . '-' . $extrastr . $productOrder->id }}
                                        </p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Orders Account</b>
                                    </div>
                                    <div class="col-lg-9">
                                        @if ($productOrder->warehouse_id == 1 && $productOrder->web_id == 1)
                                            <p><span class="label label-success"
                                                    style="font-size: 12px; padding: 4px 8px;">Savers Pharma </span></p>
                                        @elseif ($productOrder->warehouse_id == 1 && $productOrder->web_id == 2)
                                            <p><span class="label label-primary"
                                                    style="font-size: 12px; padding: 4px 8px;">Eurasia Supplies </span></p>
                                        @elseif ($productOrder->warehouse_id == 1 && $productOrder->web_id == '')
                                            <p><span class="label label-primary" style="font-size: 12px; padding: 4px 8px;">Azan
                                                    Wholesale </span></p>
                                        @else
                                            <p><span class="label label-info" style="font-size: 12px; padding: 4px 8px;"></span>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Customer Name </p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder->name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Phone </p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder->phone }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Email</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->email }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Total products</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->total_qty }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Total Amount (BDT)</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->grand_total }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Paid Amount(BDT)</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->paid }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Due Amount(BDT)</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->due }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Division</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->division?->division_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>District</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->district?->district_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Area</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->area?->name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Address</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->address }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_district">Delivery District </label>
                                            <select name="delivery_district" onchange="getAreasByDistrict(this.value)"
                                                id="delivery_district" required="true" class="form-control select">
                                                <option value="">Select Delivery District</option>
                                                @forelse ($districts as $item)
                                                    <option value="{{ $item?->district_name }}">{{ $item->district_name }}
                                                    </option>
                                                @empty
                                                @endforelse

                                            </select>
                                            @error('delivery_district')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_area">Delivery Area </label>
                                            <select name="delivery_area_id" id="delivery_area" class="form-control select"
                                                onchange="deliveryAreaName()">
                                                <option value="">Select Delivery Area</option>


                                            </select>
                                            @error('delivery_area_id')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <input type="hidden" name="delivery_area" value="" id="delivery_area_name">

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="parcel_weight">Total amount</label>
                                            <input type="text" class="form-control" id="parcel_weight"
                                                value="{{ $productOrder?->grand_total }}" name="cash_value">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="cash_collection_amount">Cash collection amount</label>
                                            <input type="number" class="form-control" id="cash_collection_amount"
                                                value="{{ $productOrder?->due }}" name="cash_collection_amount">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="parcel_weight">Parcel weight (gm)</label>
                                            <input type="number" class="form-control" id="parcel_weight" value="500"
                                                name="parcel_weight">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="">Instruction (Optional)</label>
                                        <textarea name="instruction" id="" cols="30" rows="10"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="fprom-group"><input type="submit" name="add_sale" value="Submit" id=""
                                                class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"
                                                onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                            <a href="" class="btn btn-danger" id="reset" tabindex="-1">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function getAreasByDistrict(district) {
            // Send AJAX request to the server


            if (district == 'Dhaka Inside' || district == 'Dhaka Outside') {
                district = 'Dhaka';
            }

            $.ajax({
                url: '/admin/redx/api/' + district + '?warehouse_id={{ $productOrder->warehouse_id }}&web_id={{ $productOrder->web_id }}', // URL to the server-side handler
                method: 'GET',
                success: function (response) {
                    // On success, update the Delivery Area dropdown
                    var options = '<option value="">Select Delivery Area</option>';
                    response.forEach(function (area) {
                        options += '<option value="' + area.id + '">' + area.name + '</option>';
                    });
                    $('#delivery_area').html(options);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function deliveryAreaName(name) {
            // console.log($("#delivery_area option:selected").text());
            $('#delivery_area_name').val($("#delivery_area option:selected").text());
        }

        // $("#add_item").autocomplete({

        //     minLength: 19,
        //     source: function(request, response) {
        //         $.ajax({
        //             type: "get",
        //             url: '{{ URL::route('admin.delivery.order') }}',
        //             data: {
        //                 term: request.term
        //             },
        //             success: response,
        //             dataType: 'json',
        //             maxResults: 10,
        //             delay: 100
        //         });


        //     },

        //     // response: function(event, ui){
        //     // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
        //     // },
        //     //minLength: 2,
        //     autoFocus: true,
        //     open: function(event) {},
        //     close: function() {},
        //     focus: function(event, ui) {

        //     },
        //     open: function() {
        //         //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
        //     },
        //     select: function(event, ui) {
        //         var product_id = ui.item.data;
        //         $.ajax({
        //             type: "get",
        //             url: '{{ URL::route('admin.delivery.details') }}',
        //             data: {
        //                 id: product_id,
        //             },
        //             success: function(response) {
        //                 // alert(response.id);
        //                 $("#add_item").val('');
        //                 var date = new Date(response.order_date).toLocaleDateString();
        //                 var str = "" + response.id
        //                 var pad = "000000"
        //                 var ans = pad.substring(0, pad.length - str.length) + str
        //                 var check_order_id = $('#checkOrderId').val()
        //                 if (check_order_id != response.id && response.id != 0) {
        //                     $('.ui-sortable').prepend(` <tr>
        //                     <th class="text-center">
        //                         ORD-${response.order_date.split('-').join('')}-${ans}
        //                     <input type="hidden" name="product_order_id[]" id="checkOrderId"  value="${response.id}" class="form-control">
        //                     </th>
        //                     <th class="text-center">${date}</th>
        //                     <th class="text-right">${parseInt(response.totalQuantity)}</th>
        //                     <th class="text-right">${response.grand_total}</th>
        //                     <th style="width: 30px !important; text-align: center;">
        //                     <i class="fa fa-trash-o"
        //                     style="opacity:0.5; filter:alpha(opacity=50);"></i>
        //                     </th>
        //                     </tr>
        //                     `);
        //                 } else {

        //                 }

        //             },
        //             dataType: 'json',
        //             maxResults: 10,
        //             delay: 100
        //         });

        //     }
        // });

        // function checkValue() {
        //     var cart_quantity = $('#cart_quantity').val();
        //     if (cart_quantity == 0) {
        //         alert('Select Mimimum One Product in the cart');
        //         return false;
        //     }
        // }

        // function set_null() {
        //     document.getElementById("add_item").value = "";
        // }
    </script>
@endpush
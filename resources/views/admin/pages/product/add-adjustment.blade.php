@extends('admin.layouts.master')

@section('title')
    Add Adjustment
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Adjustment</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Adjustment</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.quantity_adjustments.store') }}" enctype="multipart/form-data"
                        method="post" onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="date">Date</label>
                                        <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="date" data-bv-field="date">
                                        @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" value=""
                                            class="form-control input-tip" id="reference_no"> @error('reference_no')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attachment">Attach Document</label> <span
                                            class="file-input file-input-new">
                                            <input type="file" data-browse-label="Browse ..." name="attachment"
                                                data-show-upload="false" data-show-preview="false"
                                                class="form-control file">
                                    </div>
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="warehouse_id">Warehouse </label>
                                        <select name="warehouse_id" id="warehouse_id" onchange="clearCart()"
                                            required="required" class="form-control select">
                                            @if (Session::has('adjustment_warehouse'))
                                                @php
                                                    $warehouse_supplier = Session::get('adjustment_warehouse');
                                                    $warehouse_id = $warehouse_supplier['warehouse_id'];
                                                @endphp

                                                @foreach ($warehouses as $witem)
                                                    @if ($witem->id == $warehouse_id)
                                                        <option value="{{ $witem->id }}">
                                                            {{ ucfirst($witem->name) }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            @else
                                                <option value="">Select Warehouse</option>
                                                @foreach ($warehouses as $wlitem)
                                                    <option value="{{ $wlitem->id }}">
                                                        {{ ucfirst($wlitem->name) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i> </div>
                                                <input type="text" name="add_item" onclick="set_null();" value=""
                                                    class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                    placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1"> <i
                                                            class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i> </a>
                                                </div>
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="sellGiftCard" class="tip" title=""
                                                        data-original-title="Sell Gift Card" tabindex="-1"> <i
                                                            class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Products</label>

                                        <div class="controls table-controls">
                                            <table id="qaTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="50%">Product Name (Product Code)</th>
                                                        <th>Available Quantity</th>
                                                        <th style="width: 30%">Type</th>
                                                        <th>Quantity</th>
                                                        <th style="max-width: 30px !important; text-align: center;">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        $qty = 0;
                                                    @endphp
                                                    @if (Session::has('cart_adjustment_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                            // print_r(Session::get('cart_adjustment_list'));
                                                        @endphp

                                                        @foreach (Session::get('cart_adjustment_list') as $key => $value)
                                                            @php

                                                                $cart_adjustment_list = Session::get(
                                                                    'cart_adjustment_list',
                                                                );
                                                                $product_name = $cart_adjustment_list[$key]['name'];
                                                                $product_sku = $cart_adjustment_list[$key]['sku'];
                                                                $product_id = $cart_adjustment_list[$key]['product_id'];
                                                                $action_type =
                                                                    $cart_adjustment_list[$key]['action_type'];
                                                                $quantity = $cart_adjustment_list[$key]['quantity'];
                                                                $changble_quantity =
                                                                    $cart_adjustment_list[$key]['changble_quantity'];
                                                                // $qty += $cart_adjustment_list[$key]['changble_quantity'];
                                                            @endphp
                                                            <tr>
                                                                <th onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </th>
                                                                <th>{{ $quantity }} <input type="hidden"
                                                                        name="quantity" id="quantity_{{ $product_id }}"
                                                                        value="{{ $quantity }}"></th>
                                                                <th>
                                                                    <select name="action_type"
                                                                        id="action_type_{{ $product_id }}"
                                                                        class="form-control"
                                                                        onchange="count_adjustment_quantity({{ $product_id }},{{ $warehouse_id }})">
																		<option value="">Select Type</option>
                                                                        <option value="addition"
                                                                            {{ $action_type == 'addition' ? 'selected' : '' }}>
                                                                            Addition(+)</option>
                                                                        <option value="subtraction"
                                                                            {{ $action_type == 'subtraction' ? 'selected' : '' }}>
                                                                            Subtraction(-)</option>

                                                                    </select>
                                                                </th>
                                                                <th>
                                                                    <input type="number" name="changble_quantity"
                                                                        value="{{ $changble_quantity }}" min="1"
                                                                        onkeyup="count_adjustment_quantity({{ $product_id }},{{ $warehouse_id }})"
                                                                        onchange="count_adjustment_quantity({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="changble_quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        onclick="delete_adjustment_items({{ $product_id }})"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            $qty = 0;
                                                        @endphp
                                                    @endif

                                                </tbody>
                                                {{-- <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="3">Total</th>
                                                        <th>
                                                            <strong id="total_adjustment_qty"> {{ $qty }}
                                                            </strong> --}}
                                                {{-- <input type="hidden" id="adjustment_total_qty"
                                                                name="adjustment_total_qty" value="{{ $qty }}"> --}}
                                                {{-- </tr>

                                                </tfoot> --}}
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="clearfix"></div>

                                {{-- <input type="hidden" name="total_items" value="" id="total_items"
                                    required="required" data-bv-field="total_items"> --}}
                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="sale_note">Note</label>
                                                <div>
                                                    <textarea name="note" cols="40" rows="10" class="form-control" id="ponote" dir="ltr">
                                        </textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="otp" id="otp-input" value="">

                                {{-- @if (!$otp) --}}
                                <div class="col-md-12" id="otpBtn">
                                    <div class="fprom-group">
                                        <a onclick="openOtpModal()" class="btn btn-primary">Request for OTP</a>
                                    </div>
                                </div>
                                {{-- @else --}}
                                <div class="col-md-12" id="submitBtn" style="display: none">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id=""
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.adjustment_details_session_forget') }}"
                                            class="btn btn-danger">Reset</a>
                                    </div>
                                </div>
                                {{-- @endif --}}
                                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="total_items"
                                    data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                    value
                                </small>
                            </div>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    @include('admin.pages.product.product_details_modal')


    {{-- //otp modal --}}
    <div class="modal fade" id="OtpModal" tabindex="-1" role="dialog" aria-labelledby="OtpModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;">

                        <h4 class="modal-title" id="myModalLabel">Submit otp here</h4>
                </div>
                <div class="modal-body">
                    <div>
					<div class="text-center text-success" id="otp-success"> </div>
                        <div class="from-group">
                            <label for="">OTP</label>
                            <input class="form-control" id="otp" name="otp" type="text">
                            <small id="otp-error" class="text-danger"></small>
                        </div>
                        <div style="margin-top: 20px">
                            <button class="btn btn-primary mt-3" type="submit" onclick="submitOtp()">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @endsection

    {{-- @php
    session()->forget('adjustment_warehouse');
    session()->forget('cart_adjustment_list');
@endphp --}}

    @push('scripts')
        <script>
            // $("#customer_id").select2();

            $("#add_item").autocomplete({

                minLength: 2,
                source: function(request, response) {
                    var warehouse_id = $('#warehouse_id').val();
                    if (warehouse_id == '') {

                        alert('Please Select Warehouse');

                    } else {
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

                    }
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
                    var warehouse_id = $('#warehouse_id').val();
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.adjustment_details') }}',
                        data: {
                            product_id: product_id,
                            warehouse_id: warehouse_id,
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response == 0) {
                                alert('ok');
                            } else {
                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                if (ckdup) {
                                    alert('Product Already Addedd!!!')
                                    // sales_get_total_amount_quantity();
                                } else {
                                    var quantity = response.quantity;
                                    $('.ui-sortable').prepend(` <tr>
                                    <th onClick="productDetails(${response.product_id })"
                                                                data-toggle="modal" data-target="#modalDetails">${response.sku}-${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}"
                                                value="${response.product_id}">
                                        </th>
                                    <th>${response.quantity} <input type="hidden" name="quantity" 
                                        id="quantity_${response.product_id}" value="${response.quantity}"></th>
                                    <th>
                                        <select name="action_type" id="action_type_${response.product_id}" class="form-control" 
                                        onchange="count_adjustment_quantity(${response.product_id},${response.warehouse_id})">
                                        <option value="">Select Type</option>
                                        <option value="addition">Addition(+)</option>
                                        <option value="subtraction">Subtraction(-)</option>
                                        </select>
                                    </th>
                                    <th><input type="number" name="changble_quantity" value="1" min="0"  
                                        onkeyup="count_adjustment_quantity(${response.product_id},${response.warehouse_id})" 
                                        onchange="count_adjustment_quantity(${response.product_id},${response.warehouse_id})"
                                        id="changble_quantity_${response.product_id}" class="form-control" ></th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o"
                                    style="opacity:0.5; filter:alpha(opacity=50);" onclick="delete_adjustment_items(${response.product_id})"></i>
                                    </th>
                                </tr>`);
                                }
                            }
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });

                }
            });

            function count_adjustment_quantity(id, warehouse_id) {
                var avialable_quantity = parseInt($("#quantity_" + id + "").val());
                var quantity = parseInt($("#changble_quantity_" + id + "").val());
                var action_type = $("#action_type_" + id + " option:selected").val();
                // alert("opss " + action_type);

                if (action_type == 'subtraction' && quantity > avialable_quantity) {
                    alert("Qunatity less than " + avialable_quantity + " ");
                    $('#changble_quantity_' + id + '').val(avialable_quantity);
                }
                quantity = parseInt($("#changble_quantity_" + id + "").val());
                setTimeout(() => {
                    // alert(avialable_quantity);
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.adjustment_details') }}',
                        data: {
                            product_id: id,
                            warehouse_id: warehouse_id,
                            changble_quantity: quantity,
                            action_type: action_type,
                        },
                        success: function(result) {
                            // $("#total_adjustment_qty").html(quantity);
                            // $("#adjustment_total_qty").val(result.changble_quantity);
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });

                }, 1000);
            }

            function delete_adjustment_items(id) {
                // alert(id);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.quantity_adjustment_product_delete') }}',
                    data: {
                        product_id: id,
                    },
                    success: function(response) {
                        console.log(response);
                        if (response != '0') {
                            $('.ui-sortable').html('');
                            $.each(response, function(key, value) {
                                console.log(value);
                                var quantity = value.quantity;
                                var action_type =value.action_type;
                                $('.ui-sortable').prepend(` <tr>
                        <th  onClick="productDetails(${response.product_id })"
                                                                data-toggle="modal" data-target="#modalDetails">${value.sku}-${value.name}
                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}"
                                    value="${value.product_id}">
                            </th>
                        <th>${value.quantity} <input type="hidden" name="quantity" 
                            id="quantity_${value.product_id}" value="${value.quantity}"></th>
                        <th>
                            <select name="action_type" id="action_type_${value.product_id}" class="form-control" 
                            onchange="count_adjustment_quantity(${value.product_id},${value.warehouse_id})">
                            <option value="">Select Type</option>
                            <option value="addition" ${action_type == 'addition' ? 'selected' : ''}>Addition(+)</option>
                            <option value="subtraction" ${action_type == 'subtraction' ? 'selected' : ''}>Subtraction(-)</option>
                            </select>
                        </th>
                        <th><input type="number" name="changble_quantity" value="${value.changble_quantity}" min="0"  
                            onkeyup="count_adjustment_quantity(${value.product_id},${value.warehouse_id})" 
                            onchange="count_adjustment_quantity(${value.product_id},${value.warehouse_id})"
                            id="changble_quantity_${value.product_id}" class="form-control" ></th>
                        <th style="width: 30px !important; text-align: center;">
                        <i class="fa fa-trash-o"
                        style="opacity:0.5; filter:alpha(opacity=50);" onclick="delete_adjustment_items(${value.product_id})"></i>
                        </th>
                    </tr>`);

                            });
                        }
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }

            function checkValue() {
                var cart_quantity = $('#cart_quantity').val();
                if (cart_quantity == 0) {
                    alert('Select Mimimum One Product in the cart');
                    return false;
                }
            }

            function set_null() {
                document.getElementById("add_item").value = "";
            }

            // barcode scanner double enter preventDefault
            $(":input").keypress(function(event) {
                if (event.which == '13') {
                    event.preventDefault();
                }
            });

            function clearCart() {
                // sessionStorage.removeItem('cart_adjustment_list');
                // sessionStorage.removeItem('adjustment_warehouse');
                // sessionStorage.clear();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.quantity_adjustment_product_delete') }}',
                    data: {
                        product_id: null,
                        clear_cart: true,
                    },
                    success: function(response) {
                        // console.log(response);
                        $('.ui-sortable').html('');
                    }

                });
            }

            function openOtpModal() {
                if ($('.ui-sortable tr').length === 0) {
                    alert('Please select product first!')
                } else {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.create_adjustment_otp') }}',
                        data: {
                            product_id: null,
                            clear_cart: true,
                        },
                        success: function(response) {
                            // console.log(response.message);
                            if (response.data) {
                                $('#OtpModal').modal('show');
                            } else {
                                alert(response.message)
                            }
                        }

                    });
                }
            }

            function submitOtp() {
                var otp = $("#otp").val();
                console.log(otp);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.check_adjustment_otp') }}',
                    data: {
                        otp: otp,
                    },
                    success: function(response) {
                        // console.log(response.message);

                        if (response.otp) {
							$("#otp-success").html("<h4>"+response.message+"</h4>");
							
                            

                            $('#otpBtn').hide();
                            $('#submitBtn').show();

                            setTimeout(function() {
								$('#OtpModal').modal('hide');
                        }, 2000);

                        }else{
                            $('#otp-error').html(response.message);
                        }
                       
                    }

                });

            }
        </script>
    @endpush

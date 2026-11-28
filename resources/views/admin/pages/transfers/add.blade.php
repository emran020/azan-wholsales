@extends('admin.layouts.master') @section('title')
    Add Transfer
    @endsection @section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a>
                </li>
                <li class="active">Add Transfer</li>
                <li class="right_log hidden-xs">Your IP Address ::1 <span class="hidden-sm">( Last login at:
                        04/11/2021
                        15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Transfer</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.transfer.store') }}" enctype="multipart/form-data" method="post"
                        onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="order_date" data-bv-field="order_date">
                                        @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" value=""
                                            class="form-control input-tip" id="reference_no">
                                        @error('reference_no')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="transfer_status">Status</label>
                                        <select name="transfer_status" id="transfer_status" class="form-control select">
                                            <option value="1">Pending</option>
                                            <option value="2">Completed</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">From Warehouse</label>
                                                    <select name="warehouse_id" id="warehouse_id"
                                                        class="form-control select" onChange="getWarehouse()" required>
                                                        @if (Session::has('from_warehouse_id'))
                                                            @foreach (Session::get('from_warehouse_id') as $key => $value)
                                                                @php
                                                                    $warehouse = Session::get('from_warehouse_id');
                                                                    $warehouse_id = $warehouse['warehouse_id'];
                                                                @endphp
                                                                @foreach ($warehouses as $item)
                                                                    @if ($warehouse_id == $item->id)
                                                                        <option value="{{ $warehouse_id }}">
                                                                            {{ ucfirst($item->name) }}</option>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        @else
                                                            <option value="">Select Warehouse</option>
                                                            @foreach ($warehouses as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="to_warehouse_id">To Warehouse <span>*</span></label>
                                                    <span id="to_warehouse_1">
                                                        <select class="form-control select" name="to_warehouse_id">
                                                            @if (Session::has('to_warehouse_id'))
                                                                @foreach (Session::get('to_warehouse_id') as $key => $value)
                                                                    @php
                                                                        $warehouse = Session::get('to_warehouse_id');
                                                                        $warehouse_id = $warehouse['warehouse_id'];
                                                                    @endphp
                                                                    @foreach ($warehouses as $item)
                                                                        @if ($warehouse_id == $item->id)
                                                                            <option value="{{ $warehouse_id }}">
                                                                                {{ ucfirst($item->name) }}</option>
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                            @else
                                                                <option value="">Select Warehouse</option>
                                                            @endif
                                                        </select>
                                                    </span>
                                                    <span id="to_warehouse_2">

                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i>
                                                </div>
                                                <input type="text" name="add_item" value="" onclick="set_null();"
                                                    class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                    placeholder="Please add products to Transfer list" autocomplete="on">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1"> <i
                                                            class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i>
                                                    </a>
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
                                        <label class="table-label">Transfer Items</label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="width:50%">Product Name & SKU</th>
                                                        <th>Available Qty</th>
                                                        <th>Quantity</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        $session_transfer_list = Session::get('session_transfer_list');
                                                        print_r($session_transfer_list);
                                                        $total_qty = 0;
                                                    @endphp

                                                    @if (Session::has('session_transfer_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                        @endphp
                                                        @foreach (Session::get('session_transfer_list') as $key => $value)
                                                            @php
                                                                $session_transfer_list = Session::get('session_transfer_list');
                                                                
                                                                $product_name = $session_transfer_list[$key]['name'];
                                                                $sku = $session_transfer_list[$key]['sku'];
                                                                $product_id = $session_transfer_list[$key]['product_id'];
                                                                $warehouse_id = $session_transfer_list[$key]['warehouse_id'];
                                                                $product_quantity = $session_transfer_list[$key]['product_quantity'];
                                                                $unit_quantity = $session_transfer_list[$key]['unit_quantity'];
                                                                
                                                                if ($session_transfer_list[$key]['unit_quantity'] > 0) {
                                                                    $total_qty += $session_transfer_list[$key]['unit_quantity'];
                                                                } else {
                                                                    $total_qty += $session_transfer_list[$key]['unit_quantity'];
                                                                }
                                                            @endphp
                                                            <tr>
                                                                <th onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </th>
                                                                <th class="text-center">{{ $product_quantity }}
                                                                    <input type="hidden" value="{{ $product_quantity }}"
                                                                        name="product_quantity">
                                                                </th>
                                                                <th>
                                                                    <input type="number" name="unit_quantity"
                                                                        value="{{ $unit_quantity }}" min="0"
                                                                        max="{{ $product_quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;"> <i
                                                                        class="fa fa-trash-o"
                                                                        onclick="delete_transfer_items({{ $product_id }})"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            $total_qty = 0;
                                                            $cart_quantity = 0;
                                                        @endphp
                                                    @endif
                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="2" class="text-right"> <strong>Total
                                                                Quantity : </strong></th>

                                                        <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_transfer_qty">{{ $total_qty }}</strong>
                                                            <input type="hidden" name="total_transfer_quantity"
                                                                id="transfer_total_qty" value="{{ $total_qty }}">
                                                        </th>
                                                        <th class="text-center"> <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                            <input type="hidden" id="cart_quantity"
                                                                value="{{ $cart_quantity }}" name="cart_quantity">
                                                        </th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <input type="hidden" name="total_items" value="" id="total_items"
                                    required="required" data-bv-field="total_items">
                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="note">Note</label>
                                                <div>
                                                    <textarea name="note" class="form-control" id="note" dir="ltr"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id=""
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.transfer_session_forget') }}" class="btn btn-danger"
                                            id="reset" tabindex="-1">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal');

@endsection
@push('scripts')
    <script>
        $("#add_item").autocomplete({

            minLength: 4,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var to_warehouse_id = $('#to_warehouse_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Form Warehouse');

                } else if (to_warehouse_id == '') {

                    alert('Please Select To Warehouse');
                } else {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_product') }}',
                        data: {
                            term: request.term,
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
                if (ui.item.total_item == 1) {
                    var product_id = ui.item.data;
                    var warehouse_id = $('#warehouse_id').val();
                    var to_warehouse_id = $('#to_warehouse_id').val();

                    if (product_id) {
                        $.ajax({
                            type: "get",
                            url: '{{ URL::route('admin.transfer.details') }}',
                            data: {
                                product_id: product_id,
                                warehouse_id: warehouse_id,
                                to_warehouse_id: to_warehouse_id,
                                unit_quantity: 1,
                                type: 1
                            },
                            success: function(response) {
                                // console.log(response);
                                $("#add_item").val('');
                                if (response.data == 0) {
                                    alert(response.msg);
                                } else {
                                    $('#cart_quantity').val(1);
                                    // var quantity = response.quantity;

                                    var ckdup = $('#checkDuplicate_' + response.product_id + '')
                                        .val();
                                    // alert(ckdup);
                                    if (ckdup) {
                                        var oldQty = $('#quantity_' + response.product_id + '')
                                        .val();
                                        oldQty++;
                                        $('#quantity_' + response.product_id + '').val(oldQty);
                                        // count_purchase_total(response.id);
                                        // alert(response.id);
                                    } else {
                                        $('.ui-sortable').prepend(`<tr>
                                            <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                                ${response.sku} - ${response.name} 
                                                <input type="hidden" id="checkDuplicate_${response.product_id}" 
                                                value="${response.product_id}">
                                            </th>
                                            <th class="text-center">${response.quantity}</th>
                                            <th>
                                                <input type="number" name="unit_quantity" id="quantity_${response.product_id}" 
                                                onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                                onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                                value="1" min="0" max="${response.quantity}"  class="form-control" >
                                            </th>
                                            <th style="width: 30px !important; text-align: center;">
                                            <i class="fa fa-trash-o" onclick="delete_transfer_items(${response.product_id})"
                                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                            </th>
                                        </tr>`);
                                    }
                                    get_cart_total_quantity();
                                }
                                $(event.target).autocomplete("close");
                            },
                            dataType: 'json',
                            maxResults: 10,
                            delay: 100
                        });
                    }
                }
            },
            open: function() {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function(event, ui) {
                var product_id = ui.item.data;
                var warehouse_id = $('#warehouse_id').val();
                var to_warehouse_id = $('#to_warehouse_id').val();

                if (product_id) {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.transfer.details') }}',
                        data: {
                            product_id: product_id,
                            warehouse_id: warehouse_id,
                            to_warehouse_id: to_warehouse_id,
                            unit_quantity: 1,
                            type: 1
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                $('#cart_quantity').val(1);
                                // var quantity = response.quantity;

                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                // alert(ckdup);
                                if (ckdup) {
                                    var oldQty = $('#quantity_' + response.product_id + '').val();
                                    oldQty++;
                                    $('#quantity_' + response.product_id + '').val(oldQty);
                                    // count_purchase_total(response.id);
                                    // alert(response.id);
                                } else {
                                    $('.ui-sortable').prepend(`<tr>
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name} 
                                        <input type="hidden" id="checkDuplicate_${response.product_id}" 
                                        value="${response.product_id}">
                                    </th>
                                    <th class="text-center">${response.quantity}</th>
                                    <th>
                                        <input type="number" name="unit_quantity" id="quantity_${response.product_id}" 
                                        onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                        onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                        value="1" min="0" max="${response.quantity}"  class="form-control" >
                                    </th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" onclick="delete_transfer_items(${response.product_id})"
                                    style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                    </th>
                                </tr>`);
                                }
                                get_cart_total_quantity();
                            }

                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            }
        });

        function get_cart_total_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.get_total_quantity') }}',
                data: {},
                success: function(result) {
                    // alert(result.total_quantity);
                    $("#total_transfer_qty").html(result.total_quantity);
                    $("#transfer_total_qty").val(result.total_quantity);

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function maxMumQuentityCheck(id, warehouse_id) {
            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));
            // alert('pk');
            if ($("#quantity_" + id + "").val() > max) {
                $("#quantity_" + id + "").val(max);
                alert('Maximun Value is ' + max + '');
            } else if ($("#quantity_" + id + "").val() < min) {
                $("#quantity_" + id + "").val(min);

            }
            var unit_quantity = $("#quantity_" + id + "").val();
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer.details') }}',
                data: {
                    product_id: id,
                    warehouse_id: warehouse_id,
                    unit_quantity: unit_quantity,
                    type: 2
                },
                success: function(result) {
                    get_cart_total_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function checkValue() {
            var cart_quantity = $('#transfer_total_qty').val();
            if (cart_quantity == 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }

        function getWarehouse() {
            var warehouse_id = $('#warehouse_id').val();
            // alert(warehouse_id); 
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer.towarehouse') }}',
                data: {
                    warehouse_id: warehouse_id,
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    var ht = `<select class="form-control" id="to_warehouse_id" name="to_warehouse_id">
                        <option value="">Selecet Warehouse</option>`;
                    $.each(response.warehouse, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#to_warehouse_1').hide();
                    $('#to_warehouse_2').html(ht);
                    $('#to_warehouse_2  option').css('text-transform', 'capitalize');

                }
            });
        }



        function delete_transfer_items(id) {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer_cart_product_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    // console.log(response)
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    $.each(response, function(key, value) {

                        $('.ui-sortable').prepend(`<tr>
                            <th onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                ${value.sku} - ${value.name} 
                                <input type="hidden" id="checkDuplicate_${value.product_id}" 
                                value="${value.product_id}">
                            </th>
                            <th class="text-center">${value.product_quantity}</th>
                            <th>
                                <input type="number" name="unit_quantity" id="quantity_${value.product_id}" 
                                onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" 
                                onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" 
                                value="${value.unit_quantity}" min="0" max="${value.product_quantity}" class="form-control">
                            </th>
                            <th style="width: 30px !important; text-align: center;">
                            <i class="fa fa-trash-o"
                            onclick="delete_transfer_items(${value.product_id})"
                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                            </th>
                        </tr>`);

                        total_qty = total_qty + parseInt(value.unit_quantity);

                    });
                    $("#total_transfer_qty").html(total_qty);
                    $("#transfer_total_qty").html(total_qty);

                    // get_cart_total_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }


        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });

        function set_null() {
            document.getElementById("add_item").value = "";
        }
    </script>
@endpush

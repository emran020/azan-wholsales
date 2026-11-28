@extends('admin.layouts.master')
@section('title')
    Add Delivery
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Delivery</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Delivery</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.delivery.store') }}" enctype="multipart/form-data" method="post"
                        onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="order_date" data-bv-field="order_date"
                                            required>
                                        @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="delivery_man">Delivery Man </label>
                                        <select name="delivery_man" id="delivery_man" required="true" class="form-control">
                                            <option value="">Select Delivery Man</option>
                                            @forelse ($delivery_man as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @empty
                                            @endforelse

                                        </select>
                                        @error('delivery_man')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i> </div>
                                                <input type="text" name="`" value=""
                                                    class="form-control ui-autocomplete-input input-lg"
                                                    onClick="set_null();" id="add_item"
                                                    placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1"> <i
                                                            class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i> </a>
                                                </div>
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="" id="sellGiftCard" class="tip" title=""
                                                        data-original-title="Sell Gift Card" tabindex="-1"> <i
                                                            class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i> </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th class="col-md-4">Order Id</th>
                                                        <th class="col-md-4">Date</th>
                                                        <th class="col-md-2">Quantity</th>
                                                        <th class="col-md-1">Total Amount</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="2" class="text-right">Total</th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>

                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="fprom-group"><input type="submit" name="add_sale" value="Submit"
                                            id="" class="btn btn-primary"
                                            style="padding: 6px 15px; margin:15px 0;">
                                        <a href="" class="btn btn-danger" id="reset"
                                            tabindex="-1">Reset</a>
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
        $("#add_item").autocomplete({

            minLength: 19,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.delivery.order') }}',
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
                    url: '{{ URL::route('admin.delivery.details') }}',
                    data: {
                        id: product_id,
                    },
                    success: function(response) {
                        // alert(response.id);
                        $("#add_item").val('');
                        var date = new Date(response.order_date).toLocaleDateString();
                        var str = "" + response.id
                        var pad = "000000"
                        var ans = pad.substring(0, pad.length - str.length) + str
                        var check_order_id = $('#checkOrderId').val()
                        if (check_order_id != response.id && response.id != 0) {
                            $('.ui-sortable').prepend(` <tr>
                            <th class="text-center">
                                ORD-${response.order_date.split('-').join('')}-${ans}
                            <input type="hidden" name="product_order_id[]" id="checkOrderId"  value="${response.id}" class="form-control">
                            </th>
                            <th class="text-center">${date}</th>
                            <th class="text-right">${parseInt(response.totalQuantity)}</th>
                            <th class="text-right">${response.grand_total}</th>
                            <th style="width: 30px !important; text-align: center;">
                            <i class="fa fa-trash-o"
                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                            </th>
                            </tr>
                            `);
                        } else {

                        }

                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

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
    </script>
@endpush

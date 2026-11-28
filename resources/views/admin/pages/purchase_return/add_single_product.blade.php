@extends('admin.layouts.master')
@section('title')
    Add Purchase Product Return
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Purchase Product Return</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Purchase Product Return</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.return_purchase_product_store') }}" enctype="multipart/form-data"
                        method="post" onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="purchase_date">Date</label>
                                        <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="purchase_date" data-bv-field="purchase_date"
                                            required>
                                        @error('purchase_date')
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
                                        <label for="biller_id">Biller </label>
                                        <input name="biller_id" type="hidden" class="form-control"
                                            value="{{ $billers->id }}">
                                        <input type="text" class="form-control" value="{{ $billers->name }}" readonly>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <select name="warehouse_id" id="warehouse_id" required="required"
                                                        class="form-control input-tip select">
                                                        @if (Session::has('purchase_warehouse_supplier'))
                                                            @php
                                                                $warehouse_supplier = Session::get('purchase_warehouse_supplier');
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
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Suppliers </label>
                                                    <div class="input-group">
                                                        <select name="supplier_id" id="supplier_id"
                                                            onchange="getSupplier();" class="form-control select" required>
                                                            @if (Session::has('purchase_warehouse_supplier'))
                                                                @php
                                                                    $warehouse_supplier = Session::get('purchase_warehouse_supplier');
                                                                    $supplier_id = $warehouse_supplier['supplier_id'];
                                                                @endphp

                                                                @foreach ($suppliers as $item)
                                                                    @if ($supplier_id == $item->id)
                                                                        <option value="{{ $supplier_id }}">
                                                                            {{ $item->name }} - {{ $item->phone }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            @else
                                                                <option value="">Select Supplier
                                                                </option>
                                                                @foreach ($suppliers as $item)
                                                                    <option value="{{ $item->id }}">
                                                                        {{ $item->name }} - {{ $item->phone }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        <input type="hidden" id="getSupplierId" value="">
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#" onClick="" class="external"
                                                                data-toggle="modal" data-target="#supplierModalView"
                                                                tabindex="-1">
                                                                <i class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                    </div> @error('supplier_id')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror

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
                                                        class="fa fa-barcode addIcon fa-2x"></i> </div>
                                                <input type="text" name="add_item" value=""
                                                    onclick="set_null();"
                                                    class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                    placeholder="Please add products to Purchase Return list"
                                                    autocomplete="on">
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
                                        <label class="table-label">Order Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50%">Product (Code - Name)</th>
                                                        <th style="width: 100px">Unit&nbsp;Price</th>
                                                        <th>Purchase Price</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        
                                                        $pr = 0;
                                                        $qty = 0;
                                                    @endphp
                                                    @if (Session::has('purchase_product_return_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                        @endphp

                                                        @foreach (Session::get('purchase_product_return_list') as $key => $value)
                                                            @php
                                                                
                                                                $cart_purchase_list = Session::get('purchase_product_return_list');
                                                                $product_name = $cart_purchase_list[$key]['name'];
                                                                $product_exp_date = $cart_purchase_list[$key]['product_exp_date'];
                                                                $product_sku = $cart_purchase_list[$key]['sku'];
                                                                $product_price = $cart_purchase_list[$key]['ave_cost_price'];
                                                                $product_id = $cart_purchase_list[$key]['product_id'];
                                                                $quantity = $cart_purchase_list[$key]['quantity'];
                                                                $stock_quantity = $cart_purchase_list[$key]['stock_quantity'];
                                                                $purchase_price = $cart_purchase_list[$key]['price'];
                                                                $prchase_total_price = $cart_purchase_list[$key]['price'] * $cart_purchase_list[$key]['quantity'];
                                                                $pr += $prchase_total_price;
                                                                $qty += $cart_purchase_list[$key]['quantity'];
                                                                
                                                            @endphp
                                                            <tr>
                                                                <th onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $product_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                        value="{{ $product_price }}">
                                                                </th>
                                                                <th>
                                                                    <input type="number"
                                                                        id="net_price_{{ $product_id }}"
                                                                        name="net_price[]" value="{{ $purchase_price }}"
                                                                        onKeyup="count_purchase_total({{ $product_id }})"
                                                                        onchange="count_purchase_total({{ $product_id }})"
                                                                        class="form-control">
                                                                </th>
                                                                <th>
                                                                    <input type="number" name="quantity"
                                                                        value="{{ $quantity }}" min="0"
                                                                        max="{{ $stock_quantity }}"
                                                                        onKeyup="count_purchase_total({{ $product_id }})"
                                                                        onchange="count_purchase_total({{ $product_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </th>
                                                                <th class="text-right" id="subTotal_{{ $product_id }}">
                                                                    {{ $prchase_total_price }}
                                                                    <input type="hidden" name="sub_total"
                                                                        value="{{ $prchase_total_price }}">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        onclick="delete_purech_items({{ $product_id }})"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            
                                                            $pr = 0;
                                                            $qty = 0;
                                                        @endphp
                                                    @endif

                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right">Total</th>
                                                        <th class="text-center"><input type="hidden" name="total_price"
                                                                value="{{ $pr }}"></th>
                                                        <th class="text-right"></th>
                                                        <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_purchase_qty"> {{ $qty }} </strong>
                                                            <input type="hidden" id="purchase_total_qty"
                                                                name="purchase_total_qty" value="{{ $qty }}">
                                                        </th>
                                                        <th class="text-right">
                                                            <strong id="total_purchase_price"> {{ $pr }}
                                                            </strong>
                                                            <input type="hidden" id="purchase_total_amount"
                                                                name="purchase_total_amount" value="{{ $pr }}">
                                                        </th>
                                                        <th class="text-center">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>

                                                        </th>
                                                    </tr>

                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="note">Purchase Note</label>
                                        <div>
                                            <textarea name="note" cols="5" rows="5" class="form-control ckeditor" id="note"
                                                dir="ltr"></textarea>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="fprom-group">
                                    <input type="submit" value="Submit" class="btn btn-primary"
                                        style="padding: 6px 15px; margin:15px 0;">
                                    <a href="{{ route('admin.purchase.product_return_session_delete') }}"
                                        class="btn btn-danger">Reset</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Start Show Modal --}}
        <div class="modal fade" id="supplierModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <span id="supplier_details_content"></span>
                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        {{-- End Show Modal --}}
    </div>
    @include('admin.pages.product.product_details_modal');
@endsection
@push('scripts')
    <script>
        $(".select").select2();

        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var supplier_id = $('#supplier_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Warehouse');

                } else if (supplier_id == '') {

                    alert('Please Select Supplier');
                } else {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_product') }}',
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
                if (ui.item.total_item == 1) {
                    var product_id = ui.item.data;
                    var warehouse_id = $('#warehouse_id').val();
                    var supplier_id = $('#supplier_id').val();
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.purchase_product_return_details') }}',
                        data: {
                            product_id: product_id,
                            warehouse_id: warehouse_id,
                            sale_quantity: 1,
                            supplier_id: supplier_id,
                            type: 1
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                $('#cart_quantity').val(1);
                                var price = response.cost_price;
                                var quantity = 1;
                                var sub_total = price * quantity;

                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                // alert(ckdup);
                                if (ckdup) {
                                    var oldQty = $('#quantity_' + response.product_id + '').val();
                                    oldQty++;
                                    $('#quantity_' + response.product_id + '').val(oldQty);
                                    count_purchase_total(response.id);
                                } else {
                                    $('.ui-sortable').prepend(`<tr>
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="product_id" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                    </th>
                                    <th class="text-center">${price}</th>
                                    <th>
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" value="${price}" class="form-control" 
                                        onKeyup="count_purchase_total(${response.product_id})" onchange="count_purchase_total(${response.product_id})">
                                    </th>
                                    <th>
                                        <input type="number" name="quantity" value="1" min="0" max="${response.quantity}" id="quantity_${response.product_id}" class="form-control" 
                                        onKeyup="count_purchase_total(${response.product_id})" onchange="count_purchase_total(${response.product_id})">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.product_id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"  onclick="delete_purech_items(${response.product_id})"></i>
                                    </th>
                                </tr>`);
                                }
                            }
                            get_cart_total_amount_quantity();
                            $(event.target).autocomplete("close");
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            },
            open: function() {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function(event, ui) {
                var product_id = ui.item.data;
                var warehouse_id = $('#warehouse_id').val();
                var supplier_id = $('#supplier_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase_product_return_details') }}',
                    data: {
                        product_id: product_id,
                        warehouse_id: warehouse_id,
                        sale_quantity: 1,
                        supplier_id: supplier_id,
                        type: 1
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {
                            $('#cart_quantity').val(1);
                            var price = response.cost_price;
                            var quantity = 1;
                            var sub_total = price * quantity;

                            var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                            // alert(ckdup);
                            if (ckdup) {
                                var oldQty = $('#quantity_' + response.product_id + '').val();
                                oldQty++;
                                $('#quantity_' + response.product_id + '').val(oldQty);
                                count_purchase_total(response.id);
                            } else {
                                $('.ui-sortable').prepend(`<tr>
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="product_id" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                    </th>
                                    <th class="text-center">${price}</th>
                                    <th>
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" value="${price}" class="form-control" 
                                        onKeyup="count_purchase_total(${response.product_id})" onchange="count_purchase_total(${response.product_id})">
                                    </th>
                                    <th>
                                        <input type="number" name="quantity" value="1" min="0" max="${response.quantity}" id="quantity_${response.product_id}" class="form-control" 
                                        onKeyup="count_purchase_total(${response.product_id})" onchange="count_purchase_total(${response.product_id})">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.product_id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"  onclick="delete_purech_items(${response.product_id})"></i>
                                    </th>
                                </tr>`);
                            }
                        }
                        get_cart_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function get_cart_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase_return_total_amount_quantity') }}',
                data: {

                },
                success: function(result) {

                    // console.log(result);
                    $("#total_purchase_qty").html(result.quantity);
                    $("#total_purchase_price").html(result.amount);

                    $("#purchase_total_qty").val(result.quantity);
                    $("#purchase_total_amount").val(result.amount);



                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }


        function count_purchase_total(id) {
            setTimeout(() => {
                var purchase_price = $("#net_price_" + id + "").val();
                var quantity = $("#quantity_" + id + "").val();
                var warehouse_id = $('#warehouse_id').val();
                var supplier_id = $('#supplier_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase_product_return_details') }}',
                    data: {
                        product_id: id,
                        sale_quantity: quantity,
                        purchase_price: purchase_price,
                        warehouse_id: warehouse_id,
                        supplier_id: supplier_id,
                        type: 2
                    },
                    success: function(result) {
                        // console.log(result);

                        var total_product_price = purchase_price * quantity;
                        $("#net_price_" + id + "").val(purchase_price);
                        $("#subTotal_" + id + "").html(total_product_price);

                        get_cart_total_amount_quantity();

                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 1000);
        }

        function checkValue() {
            var cart_quantity = $('#purchase_total_qty').val();
            if (cart_quantity == 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }

        function delete_purech_items(id) {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase_product_return_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    console.log(response);
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_product_price = 0;
                    $.each(response, function(key, value) {

                        var sub_total = value.price * value.quantity;
                        $('.ui-sortable').prepend(`<tr>
							<th onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                ${value.sku} - ${value.name}
                                <input type="hidden" name="product_id" id="checkDuplicate_${value.product_id}" value="${value.product_id}">
                            </th>
							<th class="text-center">${value.ave_cost_price}</th>
							<th>
                                <input type="number" id="net_price_${value.product_id}" name="net_price" value="${value.price}" class="form-control"
                                onKeyup="count_purchase_total(${value.product_id})" onchange="count_purchase_total(${value.product_id})">
                            </th>
							<th>
                                <input type="number" name="quantity" value="${value.quantity}" min="0" max="${value.stock_quantity}" id="quantity_${value.product_id}" class="form-control"
                                onKeyup="count_purchase_total(${value.product_id})" onchange="count_purchase_total(${value.product_id})">
                            </th>
							<th class="text-right" id="subTotal_${value.product_id}">${sub_total}</th>
							<th style="width: 30px !important; text-align: center;">
								<i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
							</th>
                        </tr>`);

                        total_qty = total_qty + value.quantity;
                        total_product_price = total_product_price + value.price;

                    });
                    $("#total_purchase_qty").html(total_qty);
                    $("#total_purchase_price").html(total_product_price);

                    get_cart_total_amount_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        function paid_null() {
            document.getElementById("paid").value = "";
        }

        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });

        function getSupplier() {
            var supplierId = $("#supplier_id").children("option:selected").val();
            // alert(supplierId);
            $.ajax({
                    url: '{{ URL::route('admin.suppliers.show', 'supplierId') }}',
                    type: 'GET',
                    data: {
                        id: supplierId,
                    },
                })
                .done(function(data) {
                    $("#supplier_details_content").html(data.html);
                    // console.log(data);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
    </script>
@endpush

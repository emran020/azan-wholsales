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
                    <form action="{{ route('admin.quantity-adjustments.store') }}" enctype="multipart/form-data"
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
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="warehouse_id">Warehouse </label>
                                        <select name="warehouse_id" id="warehouse_id" onchange="clearCart()"
                                                required="required" class="form-control select">
                                            @if ($warehouseId)
                                                @foreach ($warehouses as $witem)
                                                    @if ($witem->id == $warehouseId)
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
                                                    <th>SL</th>
                                                    <th>Product Name (Product Code)</th>
                                                    <th style="text-align: right;">Available Quantity</th>
                                                    <th style="width: 30%">Type</th>
                                                    <th style="text-align: right;">Quantity</th>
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
                                                @if (!empty($cartItems))
                                                    @foreach ($cartItems as $key => $value)
                                                        @php
                                                            $product_id = $value['product_id'];
                                                            $product_name = $value['name'];
                                                            $product_sku = $value['sku'];
                                                            $action_type = $value['action_type'];
                                                            $quantity = $value['quantity'];
                                                            $changble_quantity = $value['changble_quantity'];
                                                        @endphp
                                                        <tr>
                                                            <th>{{ $key + 1 }}</th>
                                                            <th onClick="productDetails({{ $product_id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $product_sku }} - {{ $product_name }}
                                                                <input type="hidden" value="{{ $product_id }}"
                                                                       id="checkDuplicate_{{ $product_id }}"
                                                                       name="product_id[]">
                                                            </th>
                                                            <th style="text-align: right;">{{ $quantity }} <input type="hidden"
                                                                                       name="quantity" id="quantity_{{ $product_id }}"
                                                                                       value="{{ $quantity }}"></th>
                                                            <th>
                                                                <select name="action_type"
                                                                        id="action_type_{{ $product_id }}"
                                                                        class="form-control"
                                                                        onchange="count_adjustment_quantity({{ $product_id }},{{ $warehouseId }})">
                                                                    <option value="">Select Type</option>
                                                                    <option value="addition"
                                                                        {{ $action_type == 'addition' ? 'selected' : '' }}>
                                                                        Addition(+)</option>
                                                                    <option value="subtraction"
                                                                        {{ $action_type == 'subtraction' ? 'selected' : '' }}>
                                                                        Subtraction(-)</option>

                                                                </select>
                                                            </th>
                                                            <th style="text-align: right;">
                                                                <input type="number" name="changble_quantity"
                                                                       value="{{ $changble_quantity }}" min="1"
                                                                       onkeyup="count_adjustment_quantity({{ $product_id }},{{ $warehouseId }})"
                                                                       onchange="count_adjustment_quantity({{ $product_id }},{{ $warehouseId }})"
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
                                        <a href="{{ route('admin.quantity-adjustments.cache-remove') }}"
                                           class="btn btn-danger">Reset</a>
                                    </div>
                                </div>
                                {{-- @else --}}
                                <div class="col-md-12" id="submitBtn" style="display: none">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id=""
                                               class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.quantity-adjustments.cache-remove') }}"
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
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"></button>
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
                            term: request.term,
                            include_medicine: 1
                        },
                        success: response,
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });

                }
            },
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
                                var sl = $('.ui-sortable tr').length + 1;
                                $('.ui-sortable').prepend(` <tr>
                                    <th>${sl}</th>
                                    <th onClick="productDetails(${response.product_id })"
                                                                data-toggle="modal" data-target="#modalDetails">${response.sku}-${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}"
                                                value="${response.product_id}">
                                        </th>
                                    <th style="text-align: right;">${response.quantity} <input type="hidden" name="quantity"
                                        id="quantity_${response.product_id}" value="${response.quantity}"></th>
                                    <th>
                                        <select name="action_type" id="action_type_${response.product_id}" class="form-control"
                                        onchange="count_adjustment_quantity(${response.product_id},${response.warehouse_id})">
                                        <option value="">Select Type</option>
                                        <option value="addition">Addition(+)</option>
                                        <option value="subtraction">Subtraction(-)</option>
                                        </select>
                                    </th>
                                    <th style="text-align: right;"><input type="number" name="changble_quantity" value="1" min="1"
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

            if (action_type == 'subtraction') {
                if (avialable_quantity == 0 && quantity == 0) {
                    alert('Stock and adjustment quantity are both zero!');
                    $('#changble_quantity_' + id + '').val(0);
                    return;
                }
                if (quantity > avialable_quantity) {
                    alert("Quantity must be less than or equal to " + avialable_quantity);
                    $('#changble_quantity_' + id + '').val(avialable_quantity);
                }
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
                            var sl = key + 1;
                            $('.ui-sortable').prepend(` <tr>
                        <th>${sl}</th>
                        <th  onClick="productDetails(${response.product_id })"
                                                                data-toggle="modal" data-target="#modalDetails">${value.sku}-${value.name}
                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}"
                                    value="${value.product_id}">
                            </th>
                        <th style="text-align: right;">${value.quantity} <input type="hidden" name="quantity"
                            id="quantity_${value.product_id}" value="${value.quantity}"></th>
                        <th>
                            <select name="action_type" id="action_type_${value.product_id}" class="form-control"
                            onchange="count_adjustment_quantity(${value.product_id},${value.warehouse_id})">
                            <option value="">Select Type</option>
                            <option value="addition" ${action_type == 'addition' ? 'selected' : ''}>Addition(+)</option>
                            <option value="subtraction" ${action_type == 'subtraction' ? 'selected' : ''}>Subtraction(-)</option>
                            </select>
                        </th>
                        <th style="text-align: right;"><input type="number" name="changble_quantity" value="${value.changble_quantity}" min="1"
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

            var valid = true;
            $('.ui-sortable tr').each(function() {
                var typeSelect = $(this).find('select[name="action_type"]');
                var qtyInput = $(this).find('input[name="changble_quantity"]');
                if (typeSelect.length && typeSelect.val() === 'addition') {
                    var qty = parseInt(qtyInput.val());
                    if (isNaN(qty) || qty < 1) {
                        var productName = $(this).find('th:nth-child(2)').text().trim();
                        alert('For Addition type, minimum quantity must be 1. Product: ' + productName);
                        qtyInput.val(1);
                        valid = false;
                        return false;
                    }
                }
            });
            return valid;
        }

        function resetForm() {
            $('form')[0].reset();
            $('.ui-sortable').html('');
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        $(document).on('keypress', ':input:not(textarea):not(button):not([type="submit"])', function(event) {
            if (event.which == 13) {
                event.preventDefault();
            }
        });

        var isSubmitButtonClicked = false;
        $('#submitBtn input[type="submit"]').on('click', function() {
            isSubmitButtonClicked = true;
        });

        $('form').on('submit', function(event) {
            if (!isSubmitButtonClicked) {
                event.preventDefault();
                return false;
            }
            isSubmitButtonClicked = false;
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
                return;
            }

            var untypedProducts = [];
            $('.ui-sortable tr').each(function() {
                var typeSelect = $(this).find('select[name="action_type"]');
                if (typeSelect.length && typeSelect.val() === '') {
                    var productName = $(this).find('th:nth-child(2)').text().trim();
                    untypedProducts.push(productName);
                }
            });

            if (untypedProducts.length > 0) {
                alert('Please select adjustment type for: ' + untypedProducts.join(', '));
                return;
            }

            var invalidAdditionProducts = [];
            $('.ui-sortable tr').each(function() {
                var typeSelect = $(this).find('select[name="action_type"]');
                var qtyInput = $(this).find('input[name="changble_quantity"]');
                if (typeSelect.length && typeSelect.val() === 'addition') {
                    var qty = parseInt(qtyInput.val());
                    if (isNaN(qty) || qty < 1) {
                        var productName = $(this).find('th:nth-child(2)').text().trim();
                        invalidAdditionProducts.push(productName);
                        qtyInput.val(1);
                    }
                }
            });

            if (invalidAdditionProducts.length > 0) {
                alert('For Addition type, minimum quantity must be 1 for: ' + invalidAdditionProducts.join(', '));
                return;
            }

            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.create_adjustment_otp') }}',
                data: {
                    product_id: null,
                    clear_cart: true,
                },
                success: function(response) {
                    if (response.data) {
                        $('#OtpModal').modal('show');
                    } else {
                        alert(response.message)
                    }
                }
            });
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

@extends('admin.layouts.master')
@section('title')
    Add Return
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Return</li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Return</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.sales.return.invoice.store') }}" enctype="multipart/form-data" method="post"
                          onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="return_date">Date</label>
                                        <input type="date" name="return_date" value="{{ date('Y-m-d') }}"
                                               class="form-control input-tip " id="return_date" data-bv-field="return_date">
                                        @error('return_date')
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
                                        <div class="panel-heading"></div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <input type="text" class="form-control" id="warehouseID"
                                                           value="" readonly>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <input type="text" class="form-control" id="customerID"
                                                           value="" readonly>

                                                    @error('customer_id')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <small class="help-block" data-bv-validator="notEmpty"
                                                           data-bv-for="customer" data-bv-result="NOT_VALIDATED"
                                                           style="display: none;">Please enter/select a value</small>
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
                                                <input type="text" name="add_item" onClick="set_null();" value=""
                                                       class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                       placeholder="Please add Order ID to Return list" autocomplete="on">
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
                                                    <th>#Sl</th>
                                                    <th>Product (Name,SKU)</th>
                                                    <th>Unit Price</th>
                                                    <th>Sale Price</th>
                                                    <th>Return Quantity</th>
                                                    <th>Return Amount</th>
                                                    <th>Sell Quantity</th>
                                                    <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody class="ui-sortable" id="tbody">
                                                {{-- @php
                                                     $sessionTotal = Session::get('product_order_data');
                                                print_r($sessionTotal);
                                                @endphp --}}

                                                </tbody>
                                                <tfoot>
                                                <tr id="tfoot" class="tfoot active">
                                                    <th colspan="4">Total</th>

                                                    <th>
                                                        <strong id="ChangeTotalReturnQuantity"></strong>
                                                        <input type="hidden" name="change_total_return_quantity"
                                                               id="change_total_return_quantity" value="">
                                                    </th>

                                                    <th>
                                                        <strong id="ChangeTotalReturnAmount"></strong>
                                                        <input type="hidden" name="change_total_return_amount"
                                                               id="change_total_return_amount" value="">
                                                    </th>

                                                    <th class="text-right">
                                                        <strong id="totalReturnQuantity"></strong>
                                                        <input type="hidden" name="totalQuantity"
                                                               id="total_return_quantity" value="">
                                                    </th>

                                                    <th class="text-right">
                                                        <strong id="grandTotalAmount"></strong>
                                                        <input type="hidden" name="grand_total_amount"
                                                               id="grand_total_amount" value="">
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

                                <div class="clearfix"></div>


                                <div class="col-md-12">
                                    <div id="payment-history-container" style="margin-top: 20px; display: none;">
                                        <!-- Payment history will be loaded here -->
                                    </div>
                                </div>

                                <input type="hidden" name="total_items" value="" id="total_items"
                                       required="required" data-bv-field="total_items">
                                <div class="row" style="margin-bottom: 15px;">
                                    <div class="col-md-6">
                                        <div style="margin-left: 15px">
                                            <input type="checkbox" class="form-control" value="1"
                                                   name="deleveryChearge" id="deleveryChearge">
                                            <label for="deleveryChearge" class="form-label">With Delevery
                                                Chearge</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="margin-left: 15px">
                                            <input type="checkbox" class="form-control" value="1"
                                                   name="with_discount" id="with_discount">
                                            <label for="with_discount" class="form-label">With Discount</label>
                                            <div id="discount_wrapper" style="display: none; margin-top: 10px; max-width: 280px;">
                                                <label for="order_discount" class="form-label">Discount Amount</label>
                                                <input type="number" step="any" min="0" class="form-control"
                                                       name="order_discount" id="order_discount" value="0.00" placeholder="0.00">
                                                <small id="discount_help_text" class="text-muted" style="display: block; margin-top: 4px;">
                                                    Max: ৳<span id="max_discount_display">0.00</span>
                                                </small>
                                                <div id="discount_error_msg" style="display: none; font-size: 11px; font-weight: 600; margin-top: 6px; padding: 4px 8px; border-radius: 3px; background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="return_note">Staff Note</label>
                                                <div>
                                                    <textarea name="return_note" cols="40" rows="10" class="form-control" id="return_note" dir="ltr"></textarea>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="return_note">Reson for cancellation</label>
                                                <div>
                                                    <textarea name="reson_for_cancellation" cols="40" rows="10" class="form-control"
                                                              id="reson_for_cancellation" dir="ltr"></textarea>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id=""
                                               class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.sales.return.invoice') }}" class="btn btn-danger"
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
    @include('admin.pages.product.product_details_modal')
@endsection

@push('scripts')
    <script>
        let recordLockHeartbeatInterval = null;
        let currentLockedOrderId = null;
        let loadedOrderDiscount = 0;
        let discountNoticeTimer = null;
        const LOCKABLE_TYPE = 'App\\Models\\ProductOrder';

        function showDiscountNotice(msg, duration = 3000) {
            if (discountNoticeTimer) {
                clearTimeout(discountNoticeTimer);
                discountNoticeTimer = null;
            }
            var $msg = $('#discount_error_msg');
            $msg.stop(true, true).text(msg).css('display', 'block');
            discountNoticeTimer = setTimeout(function() {
                $msg.fadeOut(400);
                discountNoticeTimer = null;
            }, duration);
        }

        $(document).on('change ifChanged', '#with_discount', function() {
            var isChecked = $(this).is(':checked');
            if (isChecked) {
                $('#order_discount').val(loadedOrderDiscount.toFixed(2));
                $('#order_discount').attr('max', loadedOrderDiscount.toFixed(2));
                $('#max_discount_display').text(loadedOrderDiscount.toFixed(2));
                if (discountNoticeTimer) {
                    clearTimeout(discountNoticeTimer);
                    discountNoticeTimer = null;
                }
                $('#discount_error_msg').hide();
                $('#discount_wrapper').slideDown(200);
            } else {
                if (discountNoticeTimer) {
                    clearTimeout(discountNoticeTimer);
                    discountNoticeTimer = null;
                }
                $('#discount_error_msg').hide();
                $('#discount_wrapper').slideUp(200);
            }
        });

        $(document).on('input', '#order_discount', function() {
            if (!$('#with_discount').is(':checked')) {
                return;
            }

            var rawVal = $(this).val();
            if (rawVal === '') {
                return;
            }

            var val = parseFloat(rawVal);
            if (isNaN(val)) {
                return;
            }

            if (val > loadedOrderDiscount) {
                $(this).val(loadedOrderDiscount.toFixed(2));
                showDiscountNotice('Exceeded max discount. Automatically set to ৳' + loadedOrderDiscount.toFixed(2), 3000);
            } else if (val < 0) {
                $(this).val('0.00');
                showDiscountNotice('Discount cannot be negative.', 2500);
            }
        });

        $(document).on('blur', '#order_discount', function() {
            if (!$('#with_discount').is(':checked')) {
                return;
            }
            var rawVal = $(this).val();
            if (rawVal === '' || isNaN(parseFloat(rawVal))) {
                $(this).val('0.00');
                return;
            }
            var val = parseFloat(rawVal);
            if (val > loadedOrderDiscount) {
                $(this).val(loadedOrderDiscount.toFixed(2));
                showDiscountNotice('Exceeded max discount. Automatically set to ৳' + loadedOrderDiscount.toFixed(2), 3000);
            } else if (val < 0) {
                $(this).val('0.00');
            } else {
                $(this).val(val.toFixed(2));
            }
        });

        $("#customer_id").select2();

        $("#add_item").autocomplete({
            minLength: 19,
            source: function(request, response) {
                $.ajax({
                    url: '{{ route('admin.product.return_order') }}',
                    data: {
                        term: request.term
                    },
                    success: function(data) {
                        response(data);
                    },
                    dataType: 'json'
                });
            },
            select: function(event, ui) {
                if (ui.item.needs_confirmation) {
                    if (confirm(ui.item.value)) {
                        loadOrderDetails(ui.item.data);
                    }
                    return false;
                } else {
                    loadOrderDetails(ui.item.data);
                }
            }
        });

        function startRecordLockHeartbeat(lockableType, lockableId) {
            stopRecordLockHeartbeat();
            currentLockedOrderId = lockableId;

            recordLockHeartbeatInterval = setInterval(function() {
                $.ajax({
                    url: '{{ route('admin.record-lock.heartbeat') }}',
                    type: 'POST',
                    data: {
                        lockable_type: lockableType,
                        lockable_id: lockableId,
                        _token: '{{ csrf_token() }}'
                    }
                });
            }, 60000);
        }

        function stopRecordLockHeartbeat() {
            if (recordLockHeartbeatInterval) {
                clearInterval(recordLockHeartbeatInterval);
                recordLockHeartbeatInterval = null;
            }
            if (currentLockedOrderId) {
                $.ajax({
                    url: '{{ route('admin.record-lock.release') }}',
                    type: 'POST',
                    data: {
                        lockable_type: LOCKABLE_TYPE,
                        lockable_id: currentLockedOrderId,
                        _token: '{{ csrf_token() }}'
                    },
                    async: false
                });
                currentLockedOrderId = null;
            }
        }

        $(window).on('beforeunload', function() {
            if (currentLockedOrderId) {
                $.ajax({
                    url: '{{ route('admin.record-lock.release') }}',
                    type: 'POST',
                    data: {
                        lockable_type: LOCKABLE_TYPE,
                        lockable_id: currentLockedOrderId,
                        _token: '{{ csrf_token() }}'
                    },
                    async: false
                });
            }
        });

        function loadOrderDetails(purchaseId) {
            $.ajax({
                url: '{{ route('admin.product.return_order_details') }}',
                data: {
                    id: purchaseId
                },
                success: function(response) {
                    console.log('Response Data:', response.data);
                    console.log('Payment History:', response.payment_html);

                    // Update order items
                    $('#tbody').html(response.html);
                    $('#warehouseID').val(response.data.warehouseName || '');
                    $('#customerID').val(response.data.customerName || '');

                    // Handle payment history
                    if (response.data.edit_status == 1) {
                        // Show payment history
                        $('#payment-history-container').html(response.payment_html).show();
                    } else {
                        // Hide the container if not edit_status == 1
                        $('#payment-history-container').empty().hide();
                    }

                    // Track existing discount for the loaded order
                    loadedOrderDiscount = parseFloat(
                        (response.data && response.data.existing_discount !== undefined)
                            ? response.data.existing_discount
                            : ((response.data && response.data.order_discount) || (response.data && response.data.discount) || 0)
                    ) || 0;

                    $('#order_discount').attr('max', loadedOrderDiscount.toFixed(2));
                    $('#max_discount_display').text(loadedOrderDiscount.toFixed(2));
                    if (discountNoticeTimer) {
                        clearTimeout(discountNoticeTimer);
                        discountNoticeTimer = null;
                    }
                    $('#discount_error_msg').hide();

                    if ($('#with_discount').is(':checked')) {
                        $('#order_discount').val(loadedOrderDiscount.toFixed(2));
                    }

                    get_return_total_amount_quantity();

                    startRecordLockHeartbeat(LOCKABLE_TYPE, response.data.order_id);
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);
                    var errorMsg = 'Error loading order details';
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.error) errorMsg = resp.error;
                    } catch(e) {}
                    alert(errorMsg);
                }
            });
        }


        function get_return_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.product.total_return') }}',
                data: {

                },
                success: function(result) {
                    // alert(result.amount);
                    var remainingAmount = parseFloat(result.old_amount || 0) - parseFloat(result.amount || 0);

                    $("#ChangeTotalReturnQuantity").html(result.quantity);
                    $("#ChangeTotalReturnAmount").html(remainingAmount.toFixed(2));
                    $("#change_total_return_quantity").val(result.quantity);
                    $("#change_total_return_amount").val(remainingAmount.toFixed(2));

                    $("#totalReturnQuantity").html(result.old_quantity);
                    $("#grandTotalAmount").html(result.old_amount);

                    $("#total_return_quantity").val(result.old_quantity);
                    $("#grand_total_amount").val(result.old_amount);

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        var countReturnTimers = {};
        function count_return_total(id) {
            if (countReturnTimers[id]) {
                clearTimeout(countReturnTimers[id]);
            }
            countReturnTimers[id] = setTimeout(() => {
                var quantity = $("#quantity_" + id).val();
                var isChecked = $("#delete_check_" + id).is(':checked') ? 1 : 0;
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.total_return_update') }}',
                    data: {
                        product_id: id,
                        return_quantity: quantity,
                        is_checked: isChecked,
                    },
                    success: function(response) {
                        $('#tbody').html(response.html);
                        get_return_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 400);
        }

        function add_is_checked(id) {
            if (countReturnTimers[id]) {
                clearTimeout(countReturnTimers[id]);
            }
            var quantity = $("#quantity_" + id).val();
            var isChecked = $("#delete_check_" + id).is(':checked') ? 1 : 0;
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.product.total_return_update_add_is_checked') }}',
                data: {
                    product_id: id,
                    return_quantity: quantity,
                    is_checked: isChecked,
                },
                success: function(response) {
                    $('#tbody').html(response.html);
                    get_return_total_amount_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }


        function deleteRow(id) {

            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.product.total_return_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    $('#tbody').html(response.html);
                    // console.log(response.html);
                    get_return_total_amount_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });

        }

        function checkValue() {
            var cart_quantity = parseFloat($('#change_total_return_quantity').val()) || 0;
            var checkedCount = $('input[name^="delete_check["]:checked').length;
            if (cart_quantity == 0 && checkedCount === 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }

            if ($('#with_discount').is(':checked')) {
                var enteredDiscount = parseFloat($('#order_discount').val()) || 0;
                if (enteredDiscount < 0) {
                    alert('Discount amount cannot be negative.');
                    $('#order_discount').focus();
                    return false;
                }
                if (enteredDiscount > loadedOrderDiscount) {
                    alert('Discount amount cannot exceed the existing discount of ৳' + loadedOrderDiscount.toFixed(2));
                    $('#order_discount').focus();
                    return false;
                }
            }
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }
    </script>
@endpush

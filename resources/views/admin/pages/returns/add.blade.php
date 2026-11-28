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
                    <form action="{{ route('admin.returns.store') }}" enctype="multipart/form-data" method="post"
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
                                                    <th>Quantity</th>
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
                                                    <th class="text-right">&nbsp;&nbsp;&nbsp;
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
                                <div class="row ">
                                    <div class="col-md-12 ">
                                        <div style="margin-left: 15px">
                                            <input type="checkbox" class="form-control" value="1"
                                                   name="deleveryChearge" id="deleveryChearge">
                                            <label for="deleveryChearge" class="form-label">With Delevery
                                                Chearge</label>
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
                                        <a href="{{ route('admin.returns.create') }}" class="btn btn-danger"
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
        let recordLockHeartbeatInterval = null;
        let currentLockedOrderId = null;
        const LOCKABLE_TYPE = 'App\\Models\\ProductOrder';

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

        $("#customer_id").select2();

        // $("#add_item").autocomplete({

        //     minLength: 19,
        //     source: function(request, response) {
        //         $.ajax({
        //             type: "get",
        //             url: '{{ URL::route('admin.product.return_order') }}',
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
        //         var order_id = ui.item.data;
        //         // var warehouse_id = $('#warehouse_id').val();
        //         // var customer_id = $('#customer_id').val();
        //         $.ajax({
        //             type: "get",
        //             url: '{{ URL::route('admin.product.return_order_details') }}',
        //             data: {
        //                 id: order_id,
        //             },
        //             success: function(response) {
        //                 console.log(response);
        //                 if (response == 0) {
        //                     alert('Server Not Responding!');
        //                 } else {
        //                     $('#tbody').html(response.html);
        //                     $('#warehouseID').val(response.data.warehouseName);
        //                     $('#customerID').val(response.data.customerName);

        //                     get_return_total_amount_quantity();

        //                 }
        //             },
        //             dataType: 'json',
        //             maxResults: 10,
        //             delay: 100
        //         });

        //     }
        // });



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
                        loadOrderDetails(ui.item.data); // Use ui.item.data which contains the order_id
                    }
                    return false;
                } else {
                    loadOrderDetails(ui.item.data);
                }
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

                    get_return_total_amount_quantity();

                    startRecordLockHeartbeat(LOCKABLE_TYPE, response.data.order_id);
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);
                    if (xhr.status === 423) {
                        var errorMsg = 'This order is currently being processed for return by another user. Please try again later.';
                        try {
                            var resp = JSON.parse(xhr.responseText);
                            if (resp.error) errorMsg = resp.error;
                        } catch(e) {}
                        alert(errorMsg);
                    } else {
                        alert('Error loading order details');
                    }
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
                    $("#totalReturnQuantity").html(result.quantity);
                    $("#grandTotalAmount").html(result.amount);

                    $("#total_return_quantity").val(result.quantity);
                    $("#grand_total_amount").val(result.amount);

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function count_return_total(id) {
            setTimeout(() => {
                var quantity = $("#quantity_" + id + "").val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.total_return_update') }}',
                    data: {
                        product_id: id,
                        return_quantity: quantity,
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
            }, 2000);
        }

        function add_is_checked(id) {

            // console.log(55);

            setTimeout(() => {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.total_return_update_add_is_checked') }}',
                    data: {
                        product_id: id,
                    },
                    success: function(response) {
                        $('#tbody').html(response.html);
                        // console.log(response.html);
                        // get_return_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 1000);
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
            var cart_quantity = $('#total_return_quantity').val();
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

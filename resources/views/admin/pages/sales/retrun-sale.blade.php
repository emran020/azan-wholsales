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
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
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
                                                           value="{{ ucfirst($data['warehouseName']) }}" readonly>

                                                </div>
                                            </div>
                                            <div class="col-md-4">

                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <input type="text" class="form-control" id="customerID"
                                                           value="{{ $data['customerName'] }}" readonly>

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
                                {{-- <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i> </div>
                                                <input type="text" name="add_item" onClick="set_null();" value=""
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
                                                            class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i> </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div> --}}
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                   class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                <tr>
                                                    <th style="width: 50%">Product (Code - Name)</th>
                                                    <th style="width: 100px">Unit&nbsp;Price</th>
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
                                                @if (Session::has('product_order_data'))
                                                    @php
                                                        $quantity = 0;
                                                        $discount = 0;
                                                        $subtotal = 0;
                                                    @endphp
                                                    @forelse (Session::get('product_order_data') as $item)

                                                        @if ($item['quantity'] == 0)
                                                        @else
                                                            <tr id="rowId_{{ $item['product_id'] }}">
                                                                <th onClick="productDetails({{ $item['product_id'] }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $item['product_sku'] }} -
                                                                    {{ $item['product_name'] }}
                                                                    <input type="hidden" name="product_id[]"
                                                                           id="productId_"
                                                                           value="{{ $item['product_id'] }}">
                                                                    <input type="hidden" name="product_name[]"
                                                                           value="{{ $item['product_name'] }}">
                                                                    <input type="hidden" name="product_sku[]"
                                                                           value="{{ $item['product_sku'] }}">
                                                                    <input type="hidden" name="product_type[]"
                                                                           value="{{ $item['product_type'] }}">
                                                                    <input type="hidden" name="brand_id[]"
                                                                           value="{{ $item['brand_id'] }}">
                                                                    <input type="hidden" name="product_size_id[]"
                                                                           value="{{ $item['product_size_id'] }}">
                                                                    <input type="hidden" name="product_color_id[]"
                                                                           value="{{ $item['product_color_id'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['unit_price'] }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                           value="{{ $item['unit_price'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['price'] }}
                                                                    <input type="hidden" name="price[]"
                                                                           id="price_{{ $item['product_id'] }}"
                                                                           value="{{ $item['price'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    <input type="number" name="quantity[]"
                                                                           id="quantity_{{ $item['product_id'] }}"
                                                                           onKeyup="count_return_total({{ $item['product_id'] }})"
                                                                           onChange="count_return_total({{ $item['product_id'] }})"
                                                                           value="{{ $item['quantity'] }}"
                                                                           min="1" max="{{ $item['quantity'] }}"
                                                                           class="form-control">
                                                                </th>
                                                                <th class="text-right"
                                                                    id="subTotal_{{ $item['product_id'] }}">
                                                                    {{ number_format($item['total_amount'], 2) }}
                                                                    <input type="hidden" class="subTotal"
                                                                           name="total_amount[]"
                                                                           id="total_amount_{{ $item['product_id'] }}"
                                                                           value="{{ $item['total_amount'] }}">
                                                                </th>
                                                                <th
                                                                    style="width: 30px !important; text-align: center;">
                                                                    <i onClick="deleteRow({{ $item['product_id'] }})"
                                                                       class="fa fa-trash-o"
                                                                       style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endif
                                                        @php
                                                            $quantity += $item['quantity'];
                                                            $subtotal += $item['total_amount'];
                                                        @endphp
                                                    @empty
                                                    @endforelse
                                                @endif

                                                </tbody>
                                                <tfoot>
                                                <tr id="tfoot" class="tfoot active">
                                                    <th class="text-right">Total</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>&nbsp;&nbsp;&nbsp;
                                                        <strong id="totalReturnQuantity">
                                                            {{ $quantity }}</strong>
                                                        <input type="hidden" name="totalQuantity"
                                                               id="total_return_quantity" value="{{ $quantity }}">
                                                    </th>
                                                    <th class="text-right">
                                                        <strong
                                                            id="grandTotalAmount">{{ number_format($subtotal, 2) }}</strong>
                                                        <input type="hidden" name="grand_total_amount"
                                                               id="grand_total_amount" value="{{ $subtotal }}">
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

                                <input type="hidden" name="total_items" value="" id="total_items"
                                       required="required" data-bv-field="total_items">

                                <div class="row ">
                                    <div class="col-md-12 ">
                                        <div style="margin-left: 15px">
                                            <input type="checkbox" class="form-control" value="1" name="deleveryChearge"
                                                   id="deleveryChearge">
                                            <label for="deleveryChearge" class="form-label">With Delevery Chearge</label>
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
                                        <a href="{{ route('admin.product_return_session_destroy') }}"
                                           class="btn btn-danger">Reset</a>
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
        let currentLockedOrderId = {{ $data['order_id'] ?? 'null' }};
        const LOCKABLE_TYPE = 'App\\Models\\ProductOrder';

        $("#customer_id").select2();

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

        @if (isset($data['order_id']) && $data['order_id'])
        $(document).ready(function() {
            startRecordLockHeartbeat(LOCKABLE_TYPE, {{ $data['order_id'] }});
        });
        @endif

        $("#add_item").autocomplete({

            minLength: 1,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.return_order') }}',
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
                var order_id = ui.item.data;
                // var warehouse_id = $('#warehouse_id').val();
                // var customer_id = $('#customer_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.return_order_details') }}',
                    data: {
                        id: order_id,
                    },
                    success: function(response) {
                        // console.log(response);
                        if (response == 0) {
                            alert('Server Not Responding!');
                        } else {
                            $('#tbody').html(response.html);

                            $('#warehouseID').val(response.data.warehouseName);
                            $('#customerID').val(response.data.customerName);

                            get_return_total_amount_quantity();

                            startRecordLockHeartbeat(LOCKABLE_TYPE, response.data.order_id);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 423) {
                            var errorMsg = 'This order is currently being processed for return by another user. Please try again later.';
                            try {
                                var resp = JSON.parse(xhr.responseText);
                                if (resp.error) errorMsg = resp.error;
                            } catch(e) {}
                            alert(errorMsg);
                        } else {
                            alert('Server Not Responding!');
                        }
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });


        function get_return_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.product.total_return') }}',
                data: {

                },
                success: function(result) {

                    // alert(result.amount);
                    $("#totalReturnQuantity").html(result.quantity);
                    $("#grandTotalAmount").html(parseFloat(result.amount).toFixed(2));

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
            }, 1000);
        }


        function deleteRow(id) {
            // alert(id);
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

        function set_null() {
            document.getElementById("add_item").value = "";
        }
    </script>
@endpush

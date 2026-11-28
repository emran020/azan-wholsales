@extends('admin.layouts.master')
@section('title')
    Add Purchase Return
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
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Purchase Return</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.purchase-return.store') }}" enctype="multipart/form-data" method="post"
                        onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="purchase_return_date">Date</label>
                                        <input type="date" name="purchase_return_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="purchase_return_date">
                                        @error('purchase_return_date')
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
                                        <div class="panel-heading">
                                            <p>Warehouse & Supplier input field automatic filled when you input Purchase ID
                                            </p>
                                        </div>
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
                                                    <label for="">Supplier </label>
                                                    <input type="text" class="form-control" id="supplierID"
                                                        value="" readonly>

                                                    @error('supplier_id')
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
                                                    placeholder="Please add Purchase ID to Purchase Return list"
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
                                        <label class="table-label">Purchase Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                <thead>
                                                    <tr>
                                                        <th>Product (Name,SKU)</th>
                                                        <th>Purchase Date</th>
                                                        <th>Expire Date</th>
                                                        <th>Average Cost</th>
                                                        <th>Purchase Cost</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal(<span class="currency">BDT</span>)</th>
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
                                                        <th colspan="5">Total:</th>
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

                                    <div id="payment-history-container">
                                        <!-- Payment history will be loaded here -->
                                    </div>




                                    <input type="hidden" name="total_items" value="" id="total_items"
                                        required="required" data-bv-field="total_items">

                                    <div class="row" id="bt">
                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="purchase_return_note">Purchase Return Note</label>
                                                    <div>
                                                        <textarea name="purchase_return_note" cols="40" rows="10" class="form-control" id="purchase_return_note"
                                                            dir="ltr"></textarea>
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
                                            <a href="{{ route('admin.purchase-return.create') }}" class="btn btn-danger"
                                                id="reset" tabindex="-1">Reset</a>
                                        </div>
                                    </div>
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
    @include('admin.pages.product.product_details_modal');
@endsection
@push('scripts')
    <script>
        $("#customer_id").select2();

        // $("#add_item").autocomplete({

        //     minLength: 19,
        //     source: function(request, response) {
        //         $.ajax({
        //             type: "get",
        //             url: '{{ URL::route('admin.purchase_return') }}',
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
        //         var purchase_id = ui.item.data;
        //         // var warehouse_id = $('#warehouse_id').val();
        //         // var customer_id = $('#customer_id').val();
        //         $.ajax({
        //             type: "get",
        //             url: '{{ URL::route('admin.return_purchase_details') }}',
        //             data: {
        //                 id: purchase_id,
        //             },
        //             success: function(response) {
        //                 // console.log(response);
        //                 if (response == 0) {
        //                     alert('Server Not Responding!');
        //                 } else {
        //                     $('#tbody').html(response.html);


        //                     $('#warehouseID').val(response.data.warehouseName);
        //                     $('#supplierID').val(response.data.supplierName);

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
                    url: '{{ route('admin.purchase_return') }}',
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
                        loadPurchaseDetails(ui.item.purchase_id);
                    }
                    return false;
                } else {
                    loadPurchaseDetails(ui.item.data);
                }
            }
        });

        function loadPurchaseDetails(purchaseId) {
            $.ajax({
                url: '{{ route('admin.return_purchase_details') }}',
                data: {
                    id: purchaseId
                },
                success: function(response) {
                    console.log('Response Data:', response.data);
                    console.log('Response Data:', response.payment_html);

                    // Update purchase items
                    $('#tbody').html(response.html);
                    $('#warehouseID').val(response.data.warehouseName || '');
                    $('#supplierID').val(response.data.supplierName || '');

                    // Handle payment history
                    if (response.edit_status == 1) {
                        // Show payment history
                        if (response.supplier_payments_html) {
                            $('#payment-history-container').html(`
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Purchase ID</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${response.supplier_payments_html}
                                </tbody>
                            </table>
                        </div>
                    `).show();
                        } else {
                            $('#payment-history-container').html(`
                        <div class="alert alert-info">
                            No payment history records found
                        </div>
                    `).show();
                        }
                    } else {
                        // Hide the container if not edit_status == 1
                        $('#payment-history-container').empty().hide();
                    }

                    get_return_total_amount_quantity();
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);
                    alert('Error loading purchase details');
                }
            });
        }



        function get_return_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase.total_return') }}',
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
                // console.log(quantity);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase.total_return_update') }}',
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
                    delay: 1000
                });
            }, 1000);
        }


        function deleteRow(id) {

            console.log('Deleted Product ID:', id);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase.total_return_delete') }}',
                data: {
                    product_id: id,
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

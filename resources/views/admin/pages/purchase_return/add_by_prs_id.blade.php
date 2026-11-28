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
                    <form action="{{ route('admin.purchase-return.store') }}" enctype="multipart/form-data" method="post" onSubmit="return checkValue()">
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
                                        <input type="text" name="reference_no" value="{{ $data['referenceNo'] }}"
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
                                                    <label for="">Supplier </label>
                                                    <input type="text" class="form-control" id="supplierID"
                                                        value="{{ ucfirst($data['supplierName']) }}" readonly>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Purchase Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Product (Name,SKU)</th>
                                                        <th>Purchase Date</th>
                                                        <th>Expire Date</th>
                                                        <th>Average Cost</th>
                                                        <th>Purchase Cost</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>)</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable" id="tbody">
                                                    @forelse ($purchase_details as $item)
                                                        @if ($item['quantity'] == 0)
                                                        @else
                                                            <tr id="rowId_{{ $item['product_id'] }}">
                                                                <th onClick="productDetails({{ $item['product_id'] }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $item['product_sku'] }} -
                                                                    {{ $item['product_name'] }}
                                                                    <input type="hidden" name="product_id[]" id="productId_"
                                                                        value="{{ $item['product_id'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['purchase_date'] }}
                                                                    <input type="hidden" name="purchase_date[]"
                                                                        id="purchase_date_{{ $item['product_id'] }}"
                                                                        value="{{ $item['purchase_date'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['expire_date'] }}
                                                                    <input type="hidden" name="expire_date[]"
                                                                        value="{{ $item['expire_date'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['previous_average_cost'] }}
                                                                    <input type="hidden" name="previous_average_cost[]"
                                                                        id="previous_average_cost_{{ $item['product_id'] }}"
                                                                        value="{{ $item['previous_average_cost'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['purchase_cost'] }}
                                                                    <input type="hidden" name="purchase_cost[]"
                                                                        value="{{ $item['purchase_cost'] }}">
                                                                </th>
                                                                <th class="text-center">
                                                                    <input type="number" name="quantity[]"
                                                                        id="quantity_{{ $item['product_id'] }}"
                                                                        onKeyup="count_return_total({{ $item['product_id'] }})"
                                                                        onChange="count_return_total({{ $item['product_id'] }})"
                                                                        value="{{ $item['quantity'] }}" min="1"
                                                                        max="{{ $item['old_qty'] }}"
                                                                        class="form-control">
                                                                </th>
                                                                <th class="text-right"
                                                                    id="subTotal_{{ $item['product_id'] }}">
                                                                    {{ $item['total_cost'] }}
                                                                    <input type="hidden" class="subTotal"
                                                                        name="total_cost[]"
                                                                        id="total_cost_{{ $item['product_id'] }}"
                                                                        value="{{ $item['total_cost'] }}">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i onClick="deleteRow({{ $item['product_id'] }})"
                                                                        class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endif
                                                    @empty
                                                    @endforelse

                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="5">Total:</th>
                                                        <th>&nbsp;&nbsp;&nbsp;
                                                            <strong
                                                                id="totalReturnQuantity">{{ $data['total_qty'] }}</strong>
                                                            <input type="hidden" name="totalQuantity"
                                                                id="total_return_quantity"
                                                                value="{{ $data['total_qty'] }}">
                                                        </th>
                                                        <th class="text-right">
                                                            <strong
                                                                id="grandTotalAmount">{{ $data['total_amount'] }}</strong>
                                                            <input type="hidden" name="grand_total_amount"
                                                                id="grand_total_amount"
                                                                value="{{ $data['total_amount'] }}">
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



                                <input type="hidden" name="total_items" value="" id="total_items" required="required"
                                    data-bv-field="total_items">

                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="purchase_return_note">Purchase Return Note</label>
                                                <div>
                                                    <textarea name="purchase_return_note" cols="40" rows="10" class="form-control" id="purchase_return_note" dir="ltr"></textarea>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="return_note">Reson for cancellation</label>
                                                <div>
                                                    <textarea name="reson_for_cancellation" cols="40" rows="10" class="form-control" id="reson_for_cancellation"
                                                        dir="ltr"></textarea>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id="" class="btn btn-primary"
                                            style="padding: 6px 15px; margin:15px 0;">
                                        <a href="" class="btn btn-danger"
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
        // $("#customer_id").select2();

        $("#add_item").autocomplete({

            minLength: 1,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase_return') }}',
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
                var purchase_id = ui.item.data;
                // var warehouse_id = $('#warehouse_id').val();
                // var customer_id = $('#customer_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.return_purchase_details') }}',
                    data: {
                        id: purchase_id,
                    },
                    success: function(response) {
                        // console.log(response);
                        if (response == 0) {
                            alert('Server Not Responding!');
                        } else {
                            $('#tbody').html(response.html);


                            $('#warehouseID').val(response.data.warehouseName);
                            $('#supplierID').val(response.data.supplierName);

                            get_return_total_amount_quantity();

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
                url: '{{ URL::route('admin.purchase.total_return') }}',
                data: {

                },
                success: function(result) {

                    // alert(result.amount);
                    $("#totalReturnQuantity").html(result.quantity);
                    $("#grandTotalAmount").html(result.amount);

                    $("#total_return_quantity").val(result.quantity);
                    $("#totalReturnQuantity").html(result.quantity);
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
                // alert(quantity);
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
                    delay: 100
                });
            }, 1000);
        }


        function deleteRow(id) {

            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase.total_return_delete') }}',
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


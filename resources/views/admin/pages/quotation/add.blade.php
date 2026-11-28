@extends('admin.layouts.master')
@section('title')
    Add Quotation
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Quotation</a></li>
                <li class="active">Add Quotation</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Quotation</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are required
                        input fields.
                    </p>
                    @include('admin.alert_message')

                    <form action="{{ route('admin.quotations.store') }}" method="POST" enctype="multipart/form-data"
                        onSubmit="return checkValue()">
                        @csrf
                        @method('POST')

                        <div class="row">
                            <div class="col-lg-12">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="quotation_date">Date</label>
                                        <input type="quotation_date" name="quotation_date" value="{{ date('Y-m-d') }}"
                                            class="form-control" id="quotation_date" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" class="form-control" id="reference_no">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="biller">Biller *</label>
                                        <input name="biller_id" type="hidden" class="form-control"
                                            value="{{ $biller->id }}">
                                        <input type="text" class="form-control" value="{{ $biller->name }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="taxes_id">Order Tax</label>
                                        <select name="taxes_id" id="taxes_id" onChange="calculateTaxShippingDiscount()"
                                            class="form-control select">
                                            <option value="">No Tax</option>
                                            @foreach ($taxes as $tax)
                                                <option value="{{ $tax->id }}">
                                                    {{ $tax->rate }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="taxes_value" id="tax_value" value="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_discount">Discount</label>
                                        <input type="text" name="order_discount" onKeyUp="calculateTaxShippingDiscount()"
                                            class="form-control set_null" id="order_discount" value="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        <input type="text" name="shipping_charge"
                                            onKeyUp="calculateTaxShippingDiscount()" class="form-control set_null"
                                            id="shipping_charge" value="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_status">Status</label>
                                        <select name="order_status" class="form-control select" id="order_status">
                                            <option value="1">Pending</option>
                                            <option value="2">Sent</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier</label>
                                        <select name="supplier_id" id="supplier_id" class="form-control select">
                                            @if (Session::has('quotation_warehouse_customer_supplier'))
                                                @foreach (Session::get('quotation_warehouse_customer_supplier') as $key => $value)
                                                    @php
                                                        $supplier = Session::get('quotation_warehouse_customer_supplier');
                                                        $supplier_id = $supplier['supplier_id'];
                                                    @endphp
                                                    @foreach ($suppliers as $item)
                                                        @if ($supplier_id == $item->id)
                                                            <option value="{{ $supplier_id }}">
                                                                {{ $item->name }} - {{ $item->phone }}</option>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            @else
                                                <option value="">Select Supplier</option>
                                                @foreach ($suppliers as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ $item->name }} - {{ $item->phone }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>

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
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">
                                            Please select these before adding any product, Select any one of them (Customer
                                            or Supplier)
                                        </div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <select name="warehouse_id" id="warehouse_id" required="required"
                                                        class="form-control select">
                                                        @if (Session::has('quotation_warehouse_customer_supplier'))
                                                            @foreach (Session::get('quotation_warehouse_customer_supplier') as $key => $value)
                                                                @php
                                                                    $warehouse = Session::get('quotation_warehouse_customer_supplier');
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
                                                            <option value="">Select Warehouse </option>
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
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <span id="replace_customer_section"></span>
                                                        @if (Session::has('quotation_warehouse_customer_supplier'))
                                                            <span id="customer_section">
                                                                <select name="customer_id" id="customer_id"
                                                                    onchange="getCustomer();" class="form-control select">
                                                                    @php
                                                                        $sessionData = Session::get('quotation_warehouse_customer_supplier');
                                                                        $customer_id = $sessionData['customer_id'] ?? null;
                                                                        $customer_find = \App\Models\Customer::find($customer_id);
                                                                    @endphp
                                                                    @if ($customer_find)
                                                                        <option value="{{ $customer_find->id }}">
                                                                            {{ $customer_find->name }} - {{ $customer_find->phone }}
                                                                        </option>
                                                                    @endif
                                                                </select>
                                                            </span>
                                                        @else
                                                            <span>
                                                                <input type="text" class="form-control" name="name"
                                                                    value="{{ request()->name }}" id="add_customer"
                                                                    placeholder="Enter Customers Name/Phone " autocomplete="on">
                                                                <input type="hidden" id="customer_id" name="customer_id"
                                                                    value="{{ request()->customer_id }}">
                                                            </span>
                                                        @endif
                                                        <input type="hidden" id="getCustomerId" value="">
                                                        <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                            <a href="" id="add-customer" class="external"
                                                                data-toggle="modal" data-target="#modalCustomerEdit"
                                                                tabindex="-1">
                                                                <i class="fa fa-pencil" id="addIcon"
                                                                    style="font-size: 1.2em;">
                                                                </i>
                                                            </a>
                                                        </div>
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#" onClick="" class="external"
                                                                data-toggle="modal" data-target="#customerModalView"
                                                                tabindex="-1"> <i class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                        <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                            <a href="" id="add-customer" class="external"
                                                                data-toggle="modal" data-target="#modalCustomerADD"
                                                                tabindex="-1"> <i class="fa fa-plus-circle"
                                                                    id="addIcon" style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
											
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" id="sticker" style="width: 1261px; z-index: 2;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <i class="fa fa-2x fa-barcode addIcon"></i>
                                                </div>
                                                <input type="text" name="add_item" value=""
                                                    onclick="set_null();"
                                                    class="form-control input-lg ui-autocomplete-input" id="add_item"
                                                    placeholder="Please add products to Quotaition list"
                                                    autocomplete="off">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1"><i
                                                            class="fa fa-2x fa-plus-circle addIcon"
                                                            id="addIcon"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items *</label>
                                        <div class="controls table-controls">
                                            <table id="quTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50%">Product (Code - Name)</th>
                                                        <th>Unit&nbsp;Price</th>
                                                        <th>Sale Price</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>)
                                                        </th>
                                                        <th style="width: 30px !important; text-align: center;">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        
                                                        $pr = 0;
                                                        $offer_pr = 0;
                                                        $qty = 0;
                                                        // $disc = 0;
                                                        // $total_tax = 0;
                                                        $s_total = 0;
                                                    @endphp
                                                    @if (Session::has('quotation_product_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                            $s_total = 0;
                                                            $totalItem = 0;
                                                            
                                                        @endphp

                                                        @foreach (Session::get('quotation_product_list') as $key => $value)
                                                            @php
                                                                $totalItem += 1;
                                                                
                                                                $product_name = $value['name'];
                                                                $product_sku = $value['sku'];
                                                                $product_price = $value['price'];
                                                                // $product_tax_rate = $value['tax_rate'];
                                                                $product_id = $value['product_id'];
                                                                $warehouse_id = $value['warehouse_id'];
                                                                $quantity = $value['quantity'];
                                                                $sale_quantity = $value['sale_quantity'];
                                                                
                                                                $total_sale = $value['price'] * $value['sale_quantity'];
                                                                $sub_total = $total_sale;
                                                                $sale_price = $value['price'];
                                                                
                                                                $pr += $value['price'];
                                                                $offer_pr += $value['offer_price'];
                                                                $qty += $value['sale_quantity'];
                                                                // $disc += $discount;
                                                                $s_total += $sub_total;
                                                                
                                                            @endphp
                                                            <tr>
                                                                <td onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $product_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                        value="{{ $product_price }}">
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        id="net_price_{{ $product_id }}"
                                                                        onKeyup="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        name="net_price[]" value="{{ $sale_price }}"
                                                                        class="form-control">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="quantity"
                                                                        value="{{ $sale_quantity }}" min="0"
                                                                        max=""
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </td>
                                                                {{-- <td class=" text-right"
                                                                    id="discount_{{ $product_id }}">{{ $discount }}
                                                                    <input type="hidden" name="discount"
                                                                        value="{{ $discount }}">
                                                                </td>
                                                                <td class=" text-right" id="tax_{{ $product_id }}">
                                                                    {{ $tax_value }}({{ $product_tax_rate }})
                                                                    <input type="hidden" name="tax_value"
                                                                        value=" {{ $tax_value }}">
                                                                    <input type="hidden" name="product_tax_rate"
                                                                        value=" {{ $product_tax_rate }}">
                                                                </td> --}}
                                                                <td class="text-right" id="subTotal_{{ $product_id }}">
                                                                    {{ $sub_total }}
                                                                    <input type="hidden" name="sub_total"
                                                                        value="{{ $sub_total }}">
                                                                </td>
                                                                <td style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"
                                                                        onClick="removeRow({{ $product_id }})"></i>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            
                                                            $qty = 0;
                                                            // $disc = 0;
                                                            $s_total = 0;
                                                            $cart_quantity = 0;
                                                        @endphp
                                                    @endif

                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right">Total</th>
                                                        <th class="text-center">

                                                        <th class="text-right">
                                                            {{-- <input type="hidden" value="{{ $offer_pr }}" name="offer_pr" id="offer_pr"> --}}
                                                        </th>
                                                        <th class="text-left">&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_sales_qty"> {{ $qty }} </strong>
                                                            <input type="hidden" name="quantity1" id="sales_total_qty"
                                                                value="{{ $qty }}">
                                                        </th>
                                                        {{-- <th class="text-right">
                                                            <strong id="discounts">{{ $disc }}</strong>
                                                            <input type="hidden" name="discounts" id="discounts_amount"
                                                                value="{{ $disc }}">
                                                        </th> --}}
                                                        {{-- <th class="text-right">
                                                            <input type="hidden" name="tax_s" value="{{ $total_tax }}">
                                                        </th> --}}
                                                        <th class="text-right">
                                                            <strong id="total_sales_price">{{ $s_total }}</strong>
                                                            <input type="hidden" name="sub_total_amount"
                                                                id="sub_total_amount" value="{{ $s_total }}">
                                                        </th>
                                                        <th class="text-center">
                                                            <i class="fa fa-trash-o"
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

                                <div class="row" id="bt">
                                    <div class="col-sm-12">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="note">Note</label>
                                                <div>
                                                    <textarea name="note" cols="5" rows="5" class="form-control" id="note"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_quote" value="Submit" id="add_quote"
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.quotation_session_destroy') }}" class="btn btn-danger"
                                            id="reset" tabindex="-1">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="bottom-total" class="well well-sm"
                            style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1261px; z-index: 2;">
                            <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                                <tbody>
                                    <tr class="warning">
                                        <td>Items
                                            @if (Session::has('quotation_product_list'))
                                                <span class="totals_val pull-right"
                                                    id="titems">{{ $totalItem }}</span>
                                                <input type="hidden" name="" id="titem"
                                                    value="{{ $totalItem }}">
                                            @else
                                                <span class="totals_val pull-right" id="titems">0.00</span>
                                                <input type="hidden" name="" id="titem" value="0">
                                            @endif

                                        </td>
                                        <td>Total <span class="totals_val pull-right"
                                                id="total">{{ $s_total }}</span></td>
                                        <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span>
                                        </td>
                                        <td>
                                            Order Tax <span class="totals_val pull-right" id="ttax2">0.00</span>
                                        </td>
                                        <td>Shipping <span class="totals_val pull-right" id="tship">0.00</span></td>
                                        <td>Grand Total <span class="totals_val pull-right"
                                                id="gtotal">{{ $s_total }}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalCustomerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input
                        fields.</p>
                </div>
                <form action="{{ route('admin.customers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body mx-3 ">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="">Company</label>
                            <input type="text" id="" name="" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="email">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control validate"
                                value="">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="address">Address</label>
                            <input type="text" name="address" id="address" Class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="">Postal Code</label>
                            <input type="text" name="" class="form-control validate">
                        </div>



                    </div>
                    <div class="modal-footer">

                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary">Add Customer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalCustomerEdit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Customer Information</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input
                        fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateCustomerFormModal"> </div>

                {{-- End Update Modal --}}

            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Show Modal --}}
    <div class="modal fade" id="customerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Customer Details</h4>
                </div>
                <div class="modal-body">

                    <span id="customer_details_content"></span>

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
    @include('admin.pages.product.product_details_modal')
@endsection
@push('scripts')
    <script>
        $("#supplier_id").select2();

        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var customer_id = $('#customer_id').val();
                var supplier_id = $('#supplier_id').val();
                // alert(supplier_id);
                if (warehouse_id == '') {

                    alert('Please Select Warehouse');

                } else if (customer_id == '' && supplier_id == '') {

                    alert('Please Select Customer');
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
                    var customer_id = $('#customer_id').val();
                    var supplier_id = $('#supplier_id').val();
                    var titems = parseInt($('#titem').val());
                    // console.log(titems);
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.quotation.search_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            customer_id: customer_id,
                            supplier_id: supplier_id,
                            sale_quantity: 1,
                            type: 1
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                $('#cart_quantity').val(1);
                                var unit_price = response.price;
                                var offer_price = response.offer_price;
                                var quantity = response.quantity;
                                // var tax_rate = response.tax_rate;

                                var offer_start_date = Date.parse(response.offer_start_date);
                                var offer_end_date = Date.parse(response.offer_end_date);

                                if (offer_price > 0 && offer_start_date <= Date.now() &&
                                    offer_end_date >= Date.now()) {
                                    var discount = unit_price - offer_price;
                                    var sale_price = offer_price;
                                    // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price;
                                } else {
                                    var sale_price = unit_price;
                                    var discount = 0;
                                    // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price;
                                }
                                // console.log(response.id);
                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                if (ckdup) {
                                    var oldQty = $('#quantity_' + response.product_id + '').val();
                                    oldQty++;
                                    var total_amount = sale_price * oldQty;
                                    // alert(total_amount);
                                    $('#subTotal_' + response.product_id + '').html(total_amount);
                                    $('#quantity_' + response.product_id + '').val(oldQty);
                                    quotation_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                        <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                            ${response.sku} - ${response.name}
                                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                        </td>
                                        <td class="text-center">${unit_price}</td>
                                        <td>
                                            <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control" 
                                            onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})">
                                        </td>
                                        <td>
                                            <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max=""  class="form-control"
                                            onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                        </td>
                                        <td class="text-right" id="subTotal_${response.product_id}">${sub_total}</td>
                                        <td style="width: 30px !important; text-align: center;">
                                            <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                        </td>
                                    </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);

                                    quotation_get_total_amount_quantity();
                                }

                            }
                            quotation_get_total_amount_quantity();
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
                var customer_id = $('#customer_id').val();
                var supplier_id = $('#supplier_id').val();
                var titems = parseInt($('#titem').val());
                // console.log(titems);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.quotation.search_product_details') }}',
                    data: {
                        id: product_id,
                        warehouse_id: warehouse_id,
                        customer_id: customer_id,
                        supplier_id: supplier_id,
                        sale_quantity: 1,
                        type: 1
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {
                            $('#cart_quantity').val(1);
                            var unit_price = response.price;
                            var offer_price = response.offer_price;
                            var quantity = response.quantity;
                            // var tax_rate = response.tax_rate;

                            var offer_start_date = Date.parse(response.offer_start_date);
                            var offer_end_date = Date.parse(response.offer_end_date);

                            if (offer_price > 0 && offer_start_date <= Date.now() &&
                                offer_end_date >= Date.now()) {
                                var discount = unit_price - offer_price;
                                var sale_price = offer_price;
                                // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            } else {
                                var sale_price = unit_price;
                                var discount = 0;
                                // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            }
                            // console.log(response.id);
                            var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                            if (ckdup) {
                                var oldQty = $('#quantity_' + response.product_id + '').val();
                                oldQty++;
                                var total_amount = sale_price * oldQty;
                                // alert(total_amount);
                                $('#subTotal_' + response.product_id + '').html(total_amount);
                                $('#quantity_' + response.product_id + '').val(oldQty);
                                quotation_get_total_amount_quantity();
                            } else {
                                $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                        <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                            ${response.sku} - ${response.name}
                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                        </td>
                        <td class="text-center">${unit_price}</td>
                        <td>
                            <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control" 
                            onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})">
                        </td>
                        <td>
                            <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max=""  class="form-control"
                            onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                        </td>
                        <td class="text-right" id="subTotal_${response.product_id}">${sub_total}</td>
                        <td style="width: 30px !important; text-align: center;">
                            <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                        </td>
                    </tr>`);
                                var ntitems = titems + 1;
                                $('#titems').html(ntitems);
                                $('#titem').val(ntitems);

                                quotation_get_total_amount_quantity();
                            }

                        }
                        quotation_get_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function removeRow(id) {
            // console.log(id);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.quotation_product_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_sales_price = 0;
                    if (response == 0) {
                        // alert('ok');
                    } else {

                        // console.log(response);
                        $.each(response, function(key, value) {
                            $('#cart_quantity').val(1);
                            var unit_price = value.price;
                            var offer_price = value.offer_price;
                            var quantity = value.quantity;
                            var tax_rate = value.tax_rate;

                            var offer_start_date = Date.parse(value.offer_start_date);
                            var offer_end_date = Date.parse(value.offer_end_date);

                            if (offer_price > 0 && offer_start_date <= Date.now() &&
                                offer_end_date >=
                                Date.now()) {
                                var discount = unit_price - offer_price;
                                var sale_price = offer_price;
                                // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            } else {
                                var sale_price = unit_price;
                                var discount = 0;
                                // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            }
                            // console.log(value.id);
                            $('.ui-sortable').prepend(`<tr id="rowId_${value.product_id}">
                    <td onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                        ${value.sku} - ${value.name}<input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}" value="${value.product_id}"></td>
                    <td class="text-center">${unit_price}</td>
                    <td>
                        <input type="number" id="net_price_${value.product_id}" name="net_price" value="${sale_price}" class="form-control">
                    </td>
                    <td>
                        <input type="number" name="quantity" id="quantity_${value.product_id}" value="${value.sale_quantity}" min="1" max="" class="form-control" 
                        onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})">
                    </td>
                    <td class="text-right" id="subTotal_${value.product_id}">${sub_total}</td>
                    <td style="width: 30px !important; text-align: center;">
                        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${value.product_id})"><i>
                    </td>
                </tr>`);
                            // alert(value.sale_price);
                            total_qty = parseInt(total_qty) + parseInt(value.sale_quantity);
                            total_sales_price = parseInt(total_sales_price) + parseInt(value.price);
                        });
                        $("#total_sales_qty").html(total_qty);
                        $("#total_sales_price").html(total_sales_price);
                        quotation_get_total_amount_quantity();
                    }
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function maxMumQuentityCheck(id, warehouse_id) {

            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));

            if ($("#quantity_" + id + "").val() > max) {
                $("#quantity_" + id + "").val(max);
                alert('Maximun Value is ' + max + '');
            } else if ($("#quantity_" + id + "").val() < min) {
                $("#quantity_" + id + "").val(min);

            }
            var quantity = $("#quantity_" + id + "").val();
            var sale_price = $("#net_price_" + id + "").val();
            // alert(sale_price);
            setTimeout(() => {

                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.quotation.search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        type: 2
                    },
                    success: function(result) {
                        //alert('here');
                        var tier_quantity_three = result.tier_quantity_three;
                        var tier_quantity_two = result.tier_quantity_two;
                        var tier_quantity_one = result.tier_quantity_one;
                        var tax_rate = result.tax_rate;

                        var offer_start_date = Date.parse(result.offer_start_date);
                        var offer_end_date = Date.parse(result.offer_end_date);

                        if (quantity >= tier_quantity_three && tier_quantity_three > 0) {
                            var sale_price = result.tier_price_three;

                        } else if (quantity >= tier_quantity_two && tier_quantity_two > 0) {
                            var sale_price = result.tier_price_two;

                        } else if (quantity >= tier_quantity_one && tier_quantity_one > 0) {
                            var sale_price = result.tier_price_one;

                        } else {
                            // if (result.offer_price > 0 && offer_start_date <= Date.now() &&
                            //     offer_end_date >= Date.now()) {
                            //     var sale_price = result.offer_price;
                            // } else {
                            //     var sale_price = result.price;
                            // }
                            var sale_price = $("#net_price_" + id + "").val();

                        }
                        // alert(sale_price);

                        var unit_price = result.price;
                        var discount_price = (quantity * unit_price) - (sale_price * quantity);
                        var total_product_price = sale_price * quantity;
                        // var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price;
                        // alert(discount_price);
                        $("#net_price_" + id + "").val(sale_price);
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        // $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        quotation_get_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 1000);
        }

        function salePriceCheck(id, warehouse_id) {
            setTimeout(() => {
                var quantity = $("#quantity_" + id + "").val();
                var sale_price = $("#net_price_" + id + "").val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.quotation.search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        type: 3
                    },
                    success: function(result) {
                        var tax_rate = result.tax_rate;

                        var unit_price = result.price;
                        var discount_price = (quantity * unit_price) - (sale_price * quantity);
                        var total_product_price = sale_price * quantity;
                        // var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price;
                        // alert(discount_price);
                        $("#net_price_" + id + "").val(sale_price);
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        // $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        quotation_get_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 1000
                });
            }, 1000);
        }

        function quotation_get_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.quotation_get_total_amount_quantity') }}',
                data: {

                },
                success: function(result) {

                    // alert(result.sale_quantity);
                    $("#total_sales_qty").html(result.sale_quantity);
                    $("#sales_total_qty").val(result.sale_quantity);
                    // alert(result.sale_amount);
                    $("#total_sales_price").html(result.sale_amount);
                    $("#sub_total_amount").val(result.sale_amount);

                    // $("#total_price").val(result.unit_price);
                    // $("#total_price").html(result.unit_price);

                    // $("#offer_pr").val(result.offer_price);
                    // $("#offer_pr").html(result.offer_price);

                    // $("#discounts_amount").val(result.discount);
                    // $("#discounts").html(result.discount);

                    // $("#paid").val(result.sale_amount);
                    $("#total").html(result.sale_amount);
                    $("#gtotal").html(result.sale_amount);

                    grandTotal();

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function checkValue() {
            var cart_quantity = $('#sales_total_qty').val();
            if (cart_quantity == 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }

        function grandTotal() {
            var shipping_charge = $("#shipping_charge").val() ? $("#shipping_charge").val() : 0;
            var order_discount = $("#order_discount").val() ? $("#order_discount").val() : 0;
            var tax_value = $("#tax_value").val() ? $("#tax_value").val() : 0;
            var sub_total_amount = $('#sub_total_amount').val();
            var grand_total = (parseInt(sub_total_amount) + parseInt(shipping_charge) + parseInt(tax_value)) - parseInt(
                order_discount);
            $("#gtotal").html(grand_total);
            // $("#gtotal").html(sub_total_amount);
            // console.log('shipping_charge ' + shipping_charge);
            // console.log('order_discount ' + order_discount);

        }

        function calculateTaxShippingDiscount() {
            var tax = $("#taxes_id option:selected").text();
            if (tax == "No Tax") {
                tax_rate = parseInt(0);
            } else {
                tax_rate = parseInt(tax);
            }
            // console.log(tax_rate);
            var sub_total_amount = $("#sub_total_amount").val();
            // console.log(sub_total_amount);
            var total_tax = Math.ceil((sub_total_amount * tax_rate) / 100);
            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);
            $("#tax_value").val(total_tax);

            var shipping_charge = $("#shipping_charge").val();
            // console.log(shipping_charge);
            $("#tship").html(shipping_charge);

            var order_discount = $("#order_discount").val();
            // console.log(order_discount);
            $("#tds").html(order_discount);

            grandTotal();

        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        function paid_null() {
            document.getElementById("paid").value = "";
        }

        function getCustomer() {
            var customerId = $("#customer_id").val();
            // alert(customerId);
            $.ajax({
                    url: '{{ URL::route('admin.customers.edit', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId
                    },

                })

                .done(function(data) {

                    $("#UpdateCustomerFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

            $.ajax({
                    url: '{{ URL::route('admin.customers.show', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId,

                    },

                })

                .done(function(data) {

                    $("#customer_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getDistrict() {
            var division_id = $('#divison_id').val();
            // console.log(division_id); 
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getDistrict') }}",
                data: {
                    division_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.districts);
                    var ht = `<select class="form-control" id="district_id" name="district_id" onChange="getArea()">
                        <option value="">Selecet District</option>`;
                    $.each(response.districts, function(key, value) {
                        ht += `<option value="${value.id}">${value.district_name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#dist').hide();
                    $('#district').html(ht);

                }
            });
        }

        function getArea() {
            var district_id = $('#district_id').val();
            console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" >`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar').hide();
                    $('#area').html(ht);

                }
            });
        }

        function getDistrictModal() {
            var division_id = $('#divison_id_modal').val();
            // console.log(division_id_modal); 
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getDistrict') }}",
                data: {
                    division_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.districts);
                    var ht = `<select class="form-control" id="district_id_modal" name="district_id" onChange="getAreaModal()">
                        <option value="">Selecet District</option>`;
                    $.each(response.districts, function(key, value) {
                        ht += `<option value="${value.id}">${value.district_name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#dist_modal').hide();
                    $('#district_modal').html(ht);

                }
            });
        }

        function getAreaModal() {
            var district_id = $('#district_id_modal').val();
            console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" >
                    <option value="">Selecet District</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }
        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });
    </script>
    <script>
        $("#add_customer").autocomplete({
            minLength: 2,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.customer.search_product_for_people') }}',
                    data: {
                        term: request.term
                    },
                    success: response,
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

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
                // console.log(product_id);
                $("#customer_id").val(product_id);
                getCustomer();
            }
        });
    </script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Add Sales
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Sales</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Sale</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-md-12" id="sticker" style=" z-index: 2; top: 270px;position:absolute;">
                        <div class="well well-sm">
                            <div class="form-group" style="margin-bottom:0;">
                                <div class="input-group wide-tip">
                                    <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;"> <i
                                            class="fa fa-barcode addIcon fa-2x"></i> </div>
                                    <input type="text" name="add_item" value="" onclick="set_null();"
                                        id="add_item" class="form-control ui-autocomplete-input input-lg"
                                        placeholder="Please add products to order list" style="display: table-cell!important;" autocomplete="on">
                                    <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                        <a href="#" id="addManually" class="tip" title=""
                                            data-original-title="Add Product Manually" tabindex="-1"> <i
                                                class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i>
                                        </a>
                                    </div>
                                    <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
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
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="{{ route('admin.sales.store') }}" enctype="multipart/form-data" method="post"
                        onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " max="{{ date('Y-m-d') }}" id="order_date" data-bv-field="order_date">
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
                                        <label for="biller_id">Biller </label>
                                        <input name="biller_id" type="hidden" class="form-control"
                                            value="{{ $billers->id }}">
                                        <input type="text" class="form-control" value="{{ $billers->name }}" readonly>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12" style="margin-bottom:90px;">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <span id="replace_customer_section"></span>
                                                        @if (Session::has('order_warehouse_customer'))
                                                        <span id="customer_section">
                                                            <select name="customer_id" id="customer_id"
                                                                onchange="getCustomer();" class="form-control select"
                                                                required>
                                                                @if (Session::has('order_warehouse_customer'))
                                                                    {{-- @foreach (Session::get('order_warehouse_customer') as $key => $value) --}}
                                                                    @php
                                                                        $customer = Session::get('order_warehouse_customer');
                                                                        $customer_id = $customer['customer_id'];

                                                                        $customer_find = App\Models\Customer::where('id',  $customer_id)->first();

                                                                    @endphp

                                                                    {{-- @foreach ($customers as $item) --}}
                                                                        @if ($customer_find)
                                                                            <option value="{{ $customer_find->id }}">
                                                                                {{ ucfirst($customer_find->name) }} --
                                                                                {{ $customer_find->phone }}
                                                                            </option>
                                                                        @endif
                                                                    {{-- @endforeach --}}
                                                                    {{-- @endforeach --}}
                                                                @else
                                                                    <option value="">Select Customer
                                                                    </option>
                                                                    {{-- @foreach ($customers as $item)
                                                                        <option value="{{ $item->id }}">
                                                                            {{ ucfirst($item->name) }} -
                                                                            {{ $item->phone }}
                                                                        </option>
                                                                    @endforeach --}}
                                                                @endif
                                                            </select>

                                                        </span>
                                                        @else
                                                        <span>

                                                                <input type="text" class="form-control" name="name"
                                                                    value="{{ request()->name }}"
                                                                    id="add_customer" placeholder="Enter Customers Name/Phone " autocomplete="on">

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

                                                    @error('customer_id')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <select name="warehouse_id" id="warehouse_id" required="required"
                                                        class="form-control select" onchange="show_online_option();">
                                                        @if (Session::has('order_warehouse_customer'))
                                                            {{-- @foreach (Session::get('order_warehouse_customer') as $key => $value) --}}
                                                            @php
                                                                $warehouse = Session::get('order_warehouse_customer');
                                                                $warehouse_id = $warehouse['warehouse_id'];
                                                            @endphp
                                                            @foreach ($warehouses as $item)
                                                                @if ($warehouse_id == $item->id)
                                                                    <option value="{{ $warehouse_id }}">
                                                                        {{ ucfirst($item->name) }}</option>
                                                                @endif
                                                            @endforeach
                                                            {{-- @endforeach --}}
                                                        @else
                                                            <option value="">Select Warehouse
                                                            </option>
                                                            @foreach ($warehouses as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>

                                                </div>
                                            </div>

                                            {{-- <div class="col-md-4 form-group" id="show_web_option">

                                                @if (Session::has('order_warehouse_customer'))
                                                    @php
                                                        $warehouse = Session::get('order_warehouse_customer');
                                                        $warehouse_id = $warehouse['warehouse_id'];
                                                        $web_id = $warehouse['web_id'];
                                                    @endphp
                                                    @if ($warehouse_id == 1)
                                                        <label for="warehouse_id">Shop </label>

                                                        <select name="web_id" id="web_id" required="required"
                                                            class="form-control pos-input-tip">
                                                            @if ($web_id == 1)
                                                                <option value="1">
                                                                    Savers Hall</option>
                                                            @endif
                                                            @if ($web_id == 2)
                                                                <option value="2">
                                                                    Eurasia Supplies</option>
                                                            @endif


                                                        </select>
                                                    @endif
                                                @else
                                                @endif
                                            </div> --}}

                                            <div class="col-md-4 form-group" id="show_web_option">

                                                @if (Session::has('order_warehouse_customer'))
                                                    @php
                                                        $warehouse = Session::get('order_warehouse_customer');
														$warehouse_id = $warehouse['warehouse_id'];
														if($warehouse_id==1){
                                                        $web_id = $warehouse['web_id'];
                                                        @endphp
                                                    <label for="warehouse_id">Warehouse </label>

                                                    <select name="web_id" id="web_id" required="required"
                                                        class="form-control pos-input-tip">
                                                        @if ($web_id == 1)
                                                            <option value="1">
                                                                Savers Hall</option>
                                                        @endif
                                                        @if ($web_id == 2)
                                                            <option value="2">
                                                                Eurasia Supplies</option>
                                                        @endif


                                                    </select>
													@php
														}
													@endphp
                                                @else
                                                @endif
                                            </div>

                                        </div>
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
                                                        <th>SL</th>
                                                        <th style="width: 40%">Product (Code - Name)</th>

                                                        <th style="width: 100px">L.&nbsp;P.Price</th>
                                                        <th >Unit&nbsp;Price</th>
                                                        <th style="width: 120px">Sale Price</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="ui-sortable">
                                                    @php

                                                        $pr = 0;
                                                        $offer_pr = 0;
                                                        $qty = 0;
                                                        // $disc = 0;
                                                        // $total_tax = 0;
                                                        $totalItem = 0;
                                                        $s_total = 0;
                                                    @endphp
                                                    @if (Session::has('cart_product_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                            $s_total = 0;
                                                            $totalItem = 0;
                                                                $cart_product_list = Session::get('cart_product_list');
                                                        @endphp

                                                        @foreach ($cart_product_list as $key => $value)
                                                            @php
                                                                $totalItem += 1;
                                                                // $cart_product_list = Session::get('cart_product_list');
                                                                $product_name = $value['name'];
                                                                $product_sku = $value['sku'];
                                                                $product_price = $value['price'];
                                                                $unit_price = $value['unit_price'] ??  0;
                                                                $last_cost_price = $value['last_cost_price'] ??  0;
                                                                // $product_tax_rate = $value['tax_rate'];
                                                                $product_id = $value['product_id'];
                                                                $warehouse_id = $value['warehouse_id'];
                                                                $quantity = $value['quantity'];
                                                                $sale_quantity = $value['sale_quantity'];
                                                            if($value['warehouse_id'] != 2 || $value['warehouse_id'] != 3){
                                                                if($value['adminsaleing_price'] > 0) {
                                                                    $total_sale = $value['adminsaleing_price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['adminsaleing_price'];
                                                                    $cost_price = $value['cost_price'];
                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['adminsaleing_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    // $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                }elseif ($value['offer_price'] > 0) {
                                                                    // $discount = ($value['price'] - $value['offer_price']) * $value['sale_quantity'];
                                                                    // $tax_value = ceil(($value['offer_price'] / 100) * $value['tax_rate'] * $value['sale_quantity']);
                                                                    $total_sale = $value['sale_price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['offer_price'];
                                                                    $cost_price = $value['cost_price'];
                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['offer_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    // $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                    // $total_tax += $tax_value;
                                                                } else {
                                                                    // $discount = 0;
                                                                    // $tax_value = ceil(($value['price'] / 100) * $cart_product_list[0]['tax_rate'] * $value['sale_quantity']);
                                                                    $total_sale = $value['sale_price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['price'];
                                                                    $cost_price = $value['cost_price'];

                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['offer_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    // $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                    // $total_tax += $tax_value;
                                                                }
                                                            }else{
                                                                $total_sale = $value['sale_price'] * $value['sale_quantity'];
                                                                $sub_total = $total_sale;
                                                                $sale_price = $value['sale_price'];
                                                                $cost_price = $value['cost_price'];

                                                                $pr += $value['sale_price'];
                                                                $offer_pr += $value['offer_price'];
                                                                $qty += $value['sale_quantity'];
                                                                // $disc += $discount;
                                                                $s_total += $sub_total;
                                                            }
                                                            @endphp

                                                            <tr id="rowId_{{ $product_id }}">
                                                                <td class="text-center">{{ count($cart_product_list) - $loop->index }}</td>
                                                                <td onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </td>
                                                                <td class="text-center">
                                                                    {{$last_cost_price}}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $unit_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                        value="{{ $unit_price }}">
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        id="net_price_{{ $product_id }}"
                                                                        onKeyup="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        name="net_price[]" value="{{ $sale_price }}"
                                                                        onblur="checkPrice({{ $product_id }},{{ $cost_price }}, {{ $sale_price }},{{ $warehouse_id }})"
                                                                        class="form-control">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="quantity"
                                                                        value="{{ $sale_quantity }}" min="0"
                                                                        max="{{ $quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </td>
                                                                {{-- <td class="text-right "
                                                                    id="discount_{{ $product_id }}">{{ $discount }}
                                                                    <input type="hidden" name="discount"
                                                                        value="{{ $discount }}">
                                                                </td>
                                                                <td class="text-right " id="tax_{{ $product_id }}">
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

                                                        <th class="text-right" colspan="4">Total</th>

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

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="taxes_id">Order Tax </label>
                                        <select name="taxes_id" id="taxes_id" class="form-control input-tip"
                                            onChange="calculateTaxShippingDiscount()">
                                            <option value="">No Tax</option>
                                            @foreach ($taxes as $tax)
                                                <option value="{{ $tax->id }}">
                                                    {{ $tax->rate }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="taxes_value" id="tax_value" value="">

                                        @error('taxes_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        <input type="number" name="shipping_charge" value="0"
                                            class="form-control input-tip " id="shipping_charge"
                                            onKeyUp="calculateTaxShippingDiscount()" onclick="shippingNull()">

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_discount">Order Discount</label>
                                        <input type="number" name="order_discount" id="order_discount" value="0"
                                            min="0" class="form-control" onKeyUp="calculateTaxShippingDiscount()"
                                            onclick="orderDiscountNull()">

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid" id="paid" value="0"
                                            style="display:block!important;" onclick="paid_null();" class="form-control" onKeyup="paidAmount()">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="number" name="due" id="due" value="{{ $s_total }}"
                                            class="form-control" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control input-tip"
                                            required>
                                            <option value="0">Due</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term *</label>
                                        <select name="payment_term" required="required" class="form-control input-tip">
                                            <option value=""> ==== Select One ==== </option>
                                            <option value="Cash on Delivery">Cash on Delivery</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Online Payment">Online Payment</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_status">Sale Status</label>

                                        <select name="order_status" required="required" class="form-control input-tip">
                                            <option value="1">Pending</option>
                                            <option value="5">Delivered</option>
                                        </select>

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attachment">Attach Document</label>
                                        <span class="file-input file-input-new">
                                            <input type="file" data-browse-label="Browse ..." name="attachment"
                                                data-show-upload="false" data-show-preview="false"
                                                class="form-control file">
                                        </span>
                                    </div>
                                </div>
                                <div class="clearfix"></div>

                                <div class="col-sm-4">
                               <div class="form-group">
                                    <label for="reseller_package_type">Select Packet</label>
                                    <select name="reseller_package_type" class="form-control input-tip" id="reseller_package_type_select">
                                        <option value="">==== Select One ====</option>
                                        @foreach ($packetsize as $item)
                                             <option value="{{ $item->id }}" data-price="{{ $item->price }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-4" id="packet_price_wrapper" style="display: none;">
                                <div class="form-group">
                                    <label for="reseller_package_price">Packet Price</label>
                                   <input type="text" id="reseller_package_price" name="reseller_package_price" class="form-control" placeholder="Selected Packet Price" value="" />
                                </div>
                            </div>

                           <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const select = document.getElementById('reseller_package_type_select');
                                    const input = document.getElementById('reseller_package_price');
                                    const wrapper = document.getElementById('packet_price_wrapper');

                                    select.addEventListener('change', function () {
                                        const selectedOption = select.options[select.selectedIndex];
                                        const price = selectedOption.getAttribute('data-price');

                                        if (select.value) {
                                            input.value = price || '';
                                            wrapper.style.display = 'block';
                                        } else {
                                            input.value = '';
                                            wrapper.style.display = 'none';
                                        }
                                    });
                                });
                            </script>


                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sale_note">Sale Note</label>
                                                <div>
                                                    <textarea name="sale_note" cols="40" rows="10" class="form-control" id="sale_note" dir="ltr"></textarea>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="staff_note">Staff Note</label>
                                                <div>
                                                    <textarea name="staff_note" cols="40" rows="10" class="form-control" id="staff_note" dir="ltr"></textarea>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" value="Submit" class="btn btn-primary"
                                            style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.sale_session_destroy') }}"
                                            class="btn btn-danger">Reset</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                </div>
                <div id="bottom-total" class="well well-sm"
                    style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1197px; z-index: 2;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tbody>
                            <tr class="warning">
                                <td>Items
                                    @if (Session::has('cart_product_list'))
                                        <span class="totals_val pull-right" id="titems">{{ $totalItem }}</span>
                                        <input type="hidden" name="" id="titem"
                                            value="{{ $totalItem }}">
                                    @else
                                        <span class="totals_val pull-right" id="titems">0.00</span>
                                        <input type="hidden" name="" id="titem" value="0">
                                    @endif

                                </td>
                                <td>Total <span class="totals_val pull-right" id="total">{{ $s_total }}</span>
                                </td>
                                <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span></td>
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
                        <div class="mx-6 modal-body">
                            <p>Please update the information below. The field labels marked with * are required input
                                fields.</p>
                        </div>
                        {{-- <form action="" method="get" enctype="multipart/form-data" id="saleCuatomerForm"> --}}
                        {{-- @csrf --}}

                        <div class="mx-3 modal-body ">
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control validate"
                                    required>
                                @error('name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control validate">
                                <span id="email_error"></span>
                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                <input type="text" name="phone" id="phone" class="form-control validate"
                                    required>
                                <span id="phone_error"></span>
                                @error('phone')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="password">Password</label>
                                <input type="password" name="password" id="password" class="form-control validate"
                                    value="">
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="address">Address</label>
                                <input type="text" name="address" id="address" Class="form-control validate"
                                    required>
                                @error('address')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="district">District *</label>
                                <select class="form-control validate" name="district" id="district_id"
                                    onChange="getArea()" required>
                                    <option value="">Select District</option>
                                    @foreach ($districts as $item)
                                        <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                    @endforeach
                                </select>
                                @error('district')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 md-form">
                                <label for="state">Area *</label>
                                <span id="ar">
                                    <select class="form-control" name="area_id">
                                        <option value="">Select Area</option>
                                    </select>
                                </span>
                                <span id="area"></span>
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="">Postal Code</label>
                                <input type="text" name="postal" id="postal" class="form-control validate">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="modal-footer d-flex justify-content-center">
                                <button class="btn btn-primary" onclick="saveCustomer()">Add Customer</button>
                            </div>
                        </div>
                        {{-- </form> --}}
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
                        <div class="mx-6 modal-body">
                            <p>Please update the information below. The field labels marked with * are required input
                                fields.</p>
                        </div>

                        {{-- Start Update Modal --}}
                        <div id="UpdateCustomerFormModal"> </div>
                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary" onclick="updateCustomer()">Update Customer</button>
                        </div>
                        {{-- End Update Modal --}}

                    </div>
                </div>
            </div>
            {{-- End Edit Modal --}}

            {{-- Start Show Modal --}}
            <div class="modal fade" id="customerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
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
    </div>
    </div>
    @include('admin.pages.product.product_details_modal');
    @if (count($errors) > 0)
        @if (session(['validation_method_fail' => 'store_from_sale']))
            <script type="text/javascript">
                $(document).ready(function() {
                    $('#modalCustomerADD').modal('show');
                });
            </script>
        @endif
    @endif
@endsection


@push('scripts')
    <script>



        $("#add_item").autocomplete({

            minLength: 5,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var customer_id = $('#customer_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Warehouse');

                } else if (customer_id == '') {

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
                    var web_id = $('#web_id').val();
                    var customer_id = $('#customer_id').val();
                    var titems = parseInt($('#titem').val());
                    // console.log(titems);
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            web_id: web_id,
                            sale_quantity: 1,
                            customer_id: customer_id,
                            type: 1
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                if (web_id == 2) {
                                    $('#cart_quantity').val(1);
                                    var unit_price = response.price_2;
                                    var last_cost_price = response.last_cost_price;
                                    var offer_price = response.offer_price_2;
                                    var quantity = response.quantity;
                                    // var tax_rate = response.tax_rate;

                                    var offer_start_date = Date.parse(response.offer_start_date_2);
                                    var offer_end_date = Date.parse(response.offer_end_date_2);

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
                                    var ckdup = $('#checkDuplicate_' + response.product_id + '')
                                        .val();
                                    if (ckdup) {
                                        var oldQty = $('#quantity_' + response.product_id + '')
                                            .val();
                                        oldQty++;
                                        var total_amount = sale_price * oldQty;
                                        // alert(total_amount);
                                        $('#subTotal_' + response.product_id + '').html(
                                            total_amount);
                                        $('#quantity_' + response.product_id + '').val(oldQty);
                                        sales_get_total_amount_quantity();
                                    } else {
                                        $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                        <td class="text-center">${response.last_sl+1}</td>
                                        <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                            ${response.sku} - ${response.name}
                                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                        </td>
                                        <td class="text-center">${last_cost_price}</td>
                                        <td class="text-center">${unit_price}</td>
                                        <td>
                                            <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control"
                                            onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})" onblur="checkPrice(${ response.product_id },${ response.cost_price },${sale_price},${response.warehouse_id})">
                                        </td>
                                        <td>
                                            <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max="${response.quantity}"  class="form-control"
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

                                        sales_get_total_amount_quantity();
                                    }
                                } else {
                                    $('#cart_quantity').val(1);
                                    var unit_price = response.unit_price;
                                    var last_cost_price = response.last_cost_price;
                                    var mrp_price = response.price;
                                    var offer_price = response.offer_price;
                                    var quantity = response.quantity;
                                    // var tax_rate = response.tax_rate;

                                    var offer_start_date = Date.parse(response.offer_start_date);
                                    var offer_end_date = Date.parse(response.offer_end_date);

                                    if (offer_price > 0 && offer_start_date <= Date.now() &&
                                        offer_end_date >= Date.now()) {
                                        var discount = mrp_price - offer_price;
                                        var sale_price = offer_price;
                                        // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                        var sub_total = sale_price;
                                    } else {
                                        var sale_price = mrp_price;
                                        var discount = 0;
                                        // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                        var sub_total = sale_price;
                                    }
                                    // console.log(response.id);
                                    var ckdup = $('#checkDuplicate_' + response.product_id + '')
                                        .val();
                                    if (ckdup) {
                                        var oldQty = $('#quantity_' + response.product_id + '')
                                            .val();
                                        oldQty++;
                                        var total_amount = sale_price * oldQty;
                                        // alert(total_amount);
                                        $('#subTotal_' + response.product_id + '').html(
                                            total_amount);
                                        $('#quantity_' + response.product_id + '').val(oldQty);
                                        sales_get_total_amount_quantity();
                                    } else {
                                        $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                        <td class="text-center">${response.last_sl+1}</td>
                                        <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                            ${response.sku} - ${response.name}
                                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                        </td>
                                        <td class="text-center">${last_cost_price}</td>
                                        <td class="text-center">${unit_price}</td>
                                        <td>
                                            <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control"
                                            onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})" onblur="checkPrice(${ response.product_id },${ response.cost_price },${sale_price},${response.warehouse_id})">
                                        </td>
                                        <td>
                                            <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max="${response.quantity}"  class="form-control"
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

                                        sales_get_total_amount_quantity();
                                    }
                                }

                            }
                            sales_get_total_amount_quantity();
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
                var web_id = $('#web_id').val();
                var customer_id = $('#customer_id').val();
                var titems = parseInt($('#titem').val());
                // console.log(titems);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_product_details') }}',
                    data: {
                        id: product_id,
                        warehouse_id: warehouse_id,
                        web_id: web_id,
                        sale_quantity: 1,
                        customer_id: customer_id,
                        type: 1
                    },
                    success: function(response) {
                        //console.log('response',response.last_sl);
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {
                            if (web_id == 2) {

                                $('#cart_quantity').val(1);
                                var unit_price = response.price_2;
                                var last_cost_price = response.last_cost_price;
                                var offer_price = response.offer_price_2;
                                var quantity = response.quantity;
                                // var tax_rate = response.tax_rate;

                                var offer_start_date = Date.parse(response.offer_start_date_2);
                                var offer_end_date = Date.parse(response.offer_end_date_2);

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
                                    sales_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                        <td class="text-center">${response.last_sl+1}</td>
                                    <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                    </td>
                                    <td class="text-center">${last_cost_price}</td>
                                    <td class="text-center">${unit_price}</td>
                                    <td>
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control"
                                        onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})" onblur="checkPrice(${ response.product_id },${ response.cost_price }, ${sale_price},${response.warehouse_id})">
                                    </td>
                                    <td>
                                        <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max="${response.quantity}"  class="form-control"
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

                                    sales_get_total_amount_quantity();
                                }

                            } else {

                                $('#cart_quantity').val(1);
                                var unit_price = response.unit_price;
                                var last_cost_price = response.last_cost_price;
                                var mrp_price = response.price;
                                var offer_price = response.offer_price;
                                var quantity = response.quantity;
                                // var tax_rate = response.tax_rate;

                                var offer_start_date = Date.parse(response.offer_start_date);
                                var offer_end_date = Date.parse(response.offer_end_date);

                                if (offer_price > 0 && offer_start_date <= Date.now() &&
                                    offer_end_date >= Date.now()) {
                                    var discount = mrp_price - offer_price;
                                    var sale_price = offer_price;
                                    // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price;
                                } else {
                                    var sale_price = mrp_price;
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
                                    sales_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                    <td class="text-center">${response.last_sl+1}</td>
                                    <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                    </td>
                                    <td class="text-center">${last_cost_price}</td>
                                    <td class="text-center">${unit_price}</td>
                                    <td>
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control"
                                        onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})" onblur="checkPrice(${ response.product_id },${ response.cost_price },${sale_price},${response.warehouse_id})">
                                    </td>
                                    <td>
                                        <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max="${response.quantity}"  class="form-control"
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

                                    sales_get_total_amount_quantity();
                                }

                            }


                        }
                        sales_get_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });


        function removeRow(id) {
            // console.log(id);
            var titems = parseInt(0);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.sales_cart_product_delete') }}',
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
                            var unit_price = value.unit_price;
                            var last_cost_price = value.last_cost_price;
                            var adminsaleing_price = value.adminsaleing_price;
                            var offer_price = value.offer_price;
                            var quantity = value.quantity;
                            var tax_rate = value.tax_rate;

                            var offer_start_date = Date.parse(value.offer_start_date);
                            var offer_end_date = Date.parse(value.offer_end_date);
							if(adminsaleing_price	>0){
								var sale_price = adminsaleing_price;
                                var discount = 0;
                                var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
							}else if (offer_price > 0 && offer_start_date <= Date.now() && offer_end_date >= Date.now()) {
                                var discount = unit_price - offer_price;
                                var sale_price = offer_price;
                                var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            } else {
                                var sale_price = unit_price;
                                var discount = 0;
                                var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            }
                            // console.log(value.id);
                            $('.ui-sortable').prepend(`<tr id="rowId_${value.product_id}">
                                <td class="text-center">${key+1}</td>
                                <td onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${value.sku} - ${value.name}<input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}" value="${value.product_id}"></td>
                                <td class="text-center">${last_cost_price}</td>
                                <td class="text-center">${unit_price}</td>
                                <td>
                                    <input type="number" id="net_price_${value.product_id}" name="net_price" value="${sale_price}" class="form-control">
                                </td>
                                <td>
                                    <input type="number" name="quantity" id="quantity_${value.product_id}" value="${value.sale_quantity}" min="1" max="${value.quantity}" class="form-control"
                                    onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})">
                                </td>
                                <td class="text-right" id="subTotal_${value.product_id}">${sub_total}</td>
                                <td style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${value.product_id})"><i>
                                </td>
                            </tr>`);
                            var ntitems = titems + 1;
                            $('#titems').html(ntitems);
                            $('#titem').val(ntitems);
                            // alert(value.sale_price);
                            total_qty = parseInt(total_qty) + parseInt(value.sale_quantity);
                            total_sales_price = parseInt(total_sales_price) + parseInt(value.price);
                        });
                        $("#total_sales_qty").html(total_qty);
                        $("#total_sales_price").html(total_sales_price);
                        sales_get_total_amount_quantity();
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
                    url: '{{ URL::route('admin.product.search_product_details') }}',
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

                        var unit_price = result.unit_price;
                        var discount_price = (quantity * unit_price) - (sale_price * quantity);
                        var total_product_price = sale_price * quantity;
                        // var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price;
                        // alert(discount_price);
                        $("#net_price_" + id + "").val(sale_price);
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        // $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        sales_get_total_amount_quantity();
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
                    url: '{{ URL::route('admin.product.search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        type: 3
                    },
                    success: function(result) {
                        var tax_rate = result.tax_rate;
                        var cost_price = result.cost_price;
                        var unit_price = result.unit_price;
                        var discount_price = (quantity * unit_price) - (sale_price * quantity);
                        var total_product_price = sale_price * quantity;
                        var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price;
                        // alert(discount_price);
                        // $("#net_price_" + id + "").val(sale_price);
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        // $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        sales_get_total_amount_quantity();
                        // checkPrice(id, cost_price, sale_price, warehouse_id)
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 1000
                });
            }, 1000);
        }

        function sales_get_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.sales_get_total_amount_quantity') }}',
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

                    calculateTaxShippingDiscount();
                    grandTotal();
                    paidAmount();

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function paidAmount() {
            var paid = parseInt($('#paid').val());
            if ($('#paid').val().length === 0) {
                paid = 0;
            }
            var total_amount = parseInt($('#gtotal').html());
            // console.log(total_amount);
            var total_due = parseInt(total_amount - paid);

            if (paid <= total_amount) {
                $("#due").val(total_due);
            } else if (total_amount < paid) {
                alert('Paid Amount More Than Total Amount');
                $("#due").val(0);
            } else {
                $("#due").val(total_due);
            }

            if (paid == 0) {
                $("#payment_status").html(`<option value="0">Due</option>`);
            } else if (paid >= total_amount) {
                $("#payment_status").html(`<option value="1">Paid</option>`);
            } else if (total_due == 0) {
                $("#payment_status").html(`<option value="1">Paid</option>`);
            } else {
                $("#payment_status").html(`<option value="2">Partial</option>`);
            }
        }


        function checkValue() {
            var cart_quantity = $('#cart_quantity').val();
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
            var sale_amount = $("#sub_total_amount").val();
            // console.log(sale_amount);
            var total_tax = Math.ceil((sale_amount * tax_rate) / 100);
            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);

            var shipping_charge = $("#shipping_charge").val();
            // console.log(shipping_charge);
            $("#tship").html(shipping_charge);

            var order_discount = $("#order_discount").val();
            // console.log(order_discount);
            $("#tds").html(order_discount);

            grandTotal();
            paidAmount();

        }

        function shippingNull() {
            var shipping_charge = $("#shipping_charge").val();
            if(shipping_charge=='' || shipping_charge==0){
                document.getElementById("shipping_charge").value = "";
            }

        }

        function orderDiscountNull() {
            var order_discount = $("#order_discount").val();
            if(order_discount=='' || order_discount==0){
                document.getElementById("order_discount").value = "";
            }

        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        function getCustomer() {
            var customerId = $("#customer_id").children("option:selected").val();
            $("#getCustomerId").val(customerId);
            // alert(customerId);
            if (customerId == '' || customerId == null) {
                alert('Select Any Customer');
            } else {
                $.ajax({
                        url: '{{ URL::route('admin.customer.edit_store_from_sale', 'customerId') }}',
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
        }



        function getArea() {
            var district_id = $('#district_id').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" id="area_id" >`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar').hide();
                    $('#area').html(ht);

                }
            });
        }

        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            // console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" id="edit_area_id" required>
                    <option value="">Selecet Area</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }
        // barcode scanner double enter preventDefault
        // $(":input").keypress(function(event) {
        //     if (event.which == '13') {
        //         event.preventDefault();
        //     }
        // });

        function paid_null() {
            document.getElementById("paid").value = "";
        }

        $("#email").keyup(function() {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.customer_email') }}",
                data: {
                    table_name: 'customers',
                    colum_name: 'email',
                    colum_value: email
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#email_error").html(' ');
                    } else {
                        $("#email_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });
        $("#phone").keyup(function() {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.customer_email') }}",
                data: {
                    table_name: 'customers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#phone_error").html(' ');
                    } else {
                        $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        function saveCustomer() {
            // $('#saleCuatomerForm').submit();
            var name = $('#name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var password = $('#password').val();
            var address = $('#address').val();
            var district_id = $('#district_id option:selected').val();
            var area_id = $('#area option:selected').val();
            var zip = $('#postal').val();
            // console.log(name+' name'+email+' email'+phone+' phone'+password+' password'+address+' address'+district_id+' district_id'+area_id+' area_id'+zip+' zip');
            $.ajax({
                type: "get",
                url: "{{ route('admin.customer.store_from_sale') }}",
                data: {
                    name,
                    email,
                    phone,
                    password,
                    address,
                    district_id,
                    area_id,
                    zip,
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    // window.location.reload();
                    // $("#cform")[0].reset();
                    $('#modalCustomerADD').modal('hide');
                    $('#customer_section').html('');
                    $('#replace_customer_section').html(response.html);

                    document.getElementById('name').value = '';
                    document.getElementById('email').value = '';
                    document.getElementById('phone').value = '';
                    document.getElementById('password').value = '';
                    document.getElementById('address').value = '';
                    document.getElementById('district_id').value = '';
                    document.getElementById('area_id').value = '';
                    document.getElementById('postal').value = '';
                }
            });
        }

        function updateCustomer() {
            // $('#saleCuatomerForm').submit();
            var name = $('#edit_name').val();
            var email = $('#edit_email').val();
            var phone = $('#edit_phone').val();
            var password = $('#edit_password').val();
            var address = $('#edit_address').val();
            var district_id = $('#edit_district_id option:selected').val();
            var area_id = $('#edit_area_id option:selected').val();
            var zip = $('#edit_postal').val();
            var customer_id = $('#getCustomerId').val();
            // alert(area_id);
            $.ajax({
                type: "POST",
                url: "{{ route('admin.customer.update_store_from_sale') }}",
                data: {
                    id: customer_id,
                    name: name,
                    email: email,
                    phone: phone,
                    password: password,
                    address: address,
                    district_id: district_id,
                    area_id: area_id,
                    zip: zip

                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(response) {
                    // console.log(response);
                    $('#modalCustomerEdit').modal('hide');
                    $('#customer_section').html('');
                    $('#replace_customer_section').html(response.html);
                }
            });
        }


        function show_online_option() {
            var warehouse_id = $('#warehouse_id').val();
            var we_option_html = `<label for="warehouse_id">Warehouse *</label> <select name="web_id" id="web_id" required
                                                class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option value="1">Savers Hall</option>
                                                    <option value="2">Eurasia Supplies</option>
                                            </select>`;
            if (warehouse_id == 1) {
                $('#show_web_option').html(we_option_html);
            } else {
                $('#show_web_option').html('');
            }
        }

        // //checkPrice
        // function checkPrice(product_id, cost_price, sale_price, warehouse_id) {
        //     console.log('cost', cost_price);
        //     if (cost_price > document.getElementById('net_price_' + product_id).value) {
        //         let confirmChange = confirm('Sale price is less than the cost price. Do you want to proceed?');
        //         if (!confirmChange) {
        //             document.getElementById('net_price_' + product_id).value = sale_price;
        //             salePriceCheck(product_id,warehouse_id);

        //         }
        //     }

        // }
    </script>
    <script>
     //checkPrice
     function checkPrice(product_id, cost_price, sale_price, warehouse_id) {
         console.log('cost', cost_price);
         if (cost_price > document.getElementById('net_price_' + product_id).value) {
             let confirmChange = confirm('Sale price is less than the cost price. Do you want to proceed?');
             if (!confirmChange) {
                 document.getElementById('net_price_' + product_id).value = sale_price;
                 salePriceCheck(product_id,warehouse_id);

             }
         }

     }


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
            // console.log(product_id);
            $("#customer_id").val(product_id);
            // $.ajax({
            //     type: "get",
            //     url: '{{ URL::route('admin.report.report_by_product') }}',
            //     data: {
            //         product_id: product_id,
            //     },
            //     success: function(response) {
            //         console.log(response.term);
            //         // $("#add_item").val('');
            //         $("#reportResult").html(response.html);

            //     },
            //     dataType: 'json',
            //     maxResults: 10,
            //     delay: 100
            // });

        }
        });
 </script>
@endpush

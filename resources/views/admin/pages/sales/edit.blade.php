@extends('admin.layouts.master')
@section('title')
    Edit Sale
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active"> <a href="">Sales</a></li>
                <li>Edit Sale</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Edit Sale</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="{{ route('admin.sales.update', $product_orders->id) }}" method="POST"
                        onSubmit="return checkValue()">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" readonly
                                            value="{{ $product_orders->order_date }}" class="form-control input-tip"
                                            id="order_date" data-bv-field="order_date"> @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" readonly
                                            value="{{ $product_orders->reference_no }}" class="form-control input-tip"
                                            id="reference_no"> @error('reference_no')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="biller_id">Biller </label>
                                        <input name="biller_id" readonly type="hidden" class="form-control"
                                            value="{{ Auth::user()->id }}">
                                        <input type="text" class="form-control" value="{{ Auth::user()->name }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Note: Warehouse & Customer not changeble</div>
                                        <div class="panel-body" style="padding: 5px;">


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <input name="customer_id" id="customer_id" type="hidden"
                                                            class="form-control" value="{{ $product_orders->customer_id }}">
                                                        <input type="text" name="customer_name" class="form-control"
                                                            value="{{ $product_orders->customer ? $product_orders->customer->name : $product_orders->name }}"
                                                            readonly>
                                                        {{-- <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                            <a href="" id="add-customer" class="external"
                                                                data-toggle="modal" data-target="#modalCustomerEditForm"
                                                                tabindex="-1">
                                                                <i class="fa fa-pencil" id="addIcon"
                                                                    style="font-size: 1.2em;">
                                                                </i>
                                                            </a>
                                                        </div> --}}
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#"
                                                                onClick="customerView({{ $product_orders->customer_id }})"
                                                                class="external" data-toggle="modal"
                                                                data-target="#customerModalView" tabindex="-1"> <i
                                                                    class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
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
                                                    <input name="warehouse_id" id="warehouse_id" type="hidden"
                                                        class="form-control" value="{{ $product_orders->warehouse_id }}">
                                                    <input type="text" class="form-control"
                                                        value="{{ ucfirst($product_orders->warehouse->name) }}" readonly>

                                                </div>
                                            </div>

                                            <div class="col-md-4 form-group" id="show_web_option">

                                                <label for="warehouse_id">shop </label>
                                                <select disabled name="web_id" id="web_id" required="required"
                                                    class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option {{ $product_orders->web_id == 1 ? 'selected' : '' }}
                                                        value="1">Savers Hall</option>
                                                    <option {{ $product_orders->web_id == 2 ? 'selected' : '' }}
                                                        value="2">Eurasia Supplies</option>
                                                </select>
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
                                                    onclick="set_null();" id="add_item"
                                                    class="form-control ui-autocomplete-input input-lg"
                                                    placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1">
                                                        <i class="fa fa-plus-circle addIcon fa-2x" id="addIcon"> </i>
                                                    </a>
                                                </div>
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="sellGiftCard" class="tip" title=""
                                                        data-original-title="Sell Gift Card" tabindex="-1">
                                                        <i class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i>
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
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50%">Product (Code - Name)</th>
                                                        <th style="width: 100px">L.&nbsp;P.Price</th>
                                                        <th style="width: 100px">Unit&nbsp;Price</th>
                                                        <th>Sale Price</th>
                                                        @if ($product_orders->reseller_id != null)
                                                            <th>Customer Preice</th>
                                                        @endif
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                        <th style="width: 20px">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="ui-sortable">
                                                    @php

                                                        $pr = 0;
                                                        $qty = 0;
                                                        $disc = 0;
                                                        $s_total = 0;
                                                        $total_tax = 0;

                                                    @endphp
                                                    @if (Session::has('update_cart_product_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                            // $update_cart_product_list = Session::get('update_cart_product_list');
                                                            // print_r($update_cart_product_list);
                                                            $totalItem = 0;
                                                        @endphp

                                                        @foreach (Session::get('update_cart_product_list') as $key => $value)
                                                            @php
                                                                $totalItem += 1;
                                                                // $update_cart_product_list = Session::get('update_cart_product_list');
                                                                $product_id = $value['product_id'];
                                                                $warehouse_id = $value['warehouse_id'];
                                                                $product_name = $value['name'];
                                                                $product_sku = $value['sku'];

                                                                $product_price = $value['price'];
                                                                $product_customer_price =
                                                                    round($value['customer_price'] != 0
                                                                        ? $value['customer_price']
                                                                        : $value['sale_price']);
                                                                $customer_totla_price =
                                                                    round($value['customer_total_amount'] ?? 0);
                                                                $last_cost_price = $value['last_cost_price'] ?? 0;
                                                                $sale_price = round($value['sale_price']);
                                                                $cost_price = $value['cost_price'];
                                                                $product_tax_rate = $value['tax_rate'];
                                                                $quantity = $value['quantity'];
                                                                $available_quantity = $value['available_quantity'];
                                                                $sale_quantity = $value['sale_quantity'];

                                                                // $discount = $value['unit_discount'] * $sale_quantity;
                                                                // $tax_value = ceil(($value['price'] / 100) * $value['tax_rate'] * $value['sale_quantity']);
                                                                $sub_total = round($sale_price * $quantity);
                                                                $s_total += round($sub_total);

                                                                $pr += $value['sale_price'];
                                                                $qty += $value['quantity'];
                                                                // $disc += $discount;
                                                                // $total_tax += $tax_value;
                                                            @endphp
                                                            {{-- <p>cost_price:{{ $cost_price }}</p> --}}
                                                            @if ($quantity > 0)
                                                                <tr>
                                                                    <th onClick="productDetails({{ $product_id }})"
                                                                        data-toggle="modal" data-target="#modalDetails">
                                                                        {{ $product_sku }} - {{ $product_name }}
                                                                        <input type="hidden"
                                                                            id="checkDuplicate_{{ $product_id }}"
                                                                            value="{{ $product_id }}"
                                                                            name="product_id[]">
                                                                    </th>

                                                                    <th class="text-center">
                                                                        {{ $last_cost_price }}
                                                                    </th>
                                                                    <th class="text-center">
                                                                        {{ $product_price }}
                                                                        <input type="hidden" name="unit_price[]"
                                                                            value="{{ $product_price }}">
                                                                    </th>

                                                                    <th>
                                                                        <input type="number"
                                                                            id="net_price_{{ $product_id }}"
                                                                            name="net_price[]"
                                                                            value="{{ $sale_price }}"
                                                                            onKeyup="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                            onchange="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                            onblur="checkPrice({{ $product_id }},{{ $cost_price }}, {{ $sale_price }}, this.value,{{ $warehouse_id }})"
                                                                            class="form-control" style="width: 80px;">
                                                                    </th>
                                                                    @if ($product_orders->reseller_id != null)
                                                                        <th class="text-center">
                                                                            <input type="number"
                                                                                name="customer_price[{{ $key }}]"
                                                                                id="customer_price_{{ $product_id }}"
                                                                                value="{{ $product_customer_price }}"
                                                                                class="form-control" style="width:80px;"
                                                                                onchange="updateCustomerPrice({{ $product_id }}, {{ $warehouse_id }}, this.value, {{ $key }})">
                                                                        </th>
                                                                    @endif
                                                                    @php
                                                                        $maxValue =
                                                                            $sale_quantity + $available_quantity;
                                                                    @endphp
                                                                    <th>
                                                                        <input type="number" name="sale_quantity[]"
                                                                            value="{{ $quantity }}" min="0"
                                                                            max="{{ $maxValue }}"
                                                                            onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                            onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                            id="quantity_{{ $product_id }}"
                                                                            class="form-control">
                                                                        @if ($product_orders->reseller_id == null || $product_orders->reseller_id == 0)
                                                                            <input type="hidden" name="customer_price[]"
                                                                                value="0">
                                                                        @endif
                                                                    </th>
                                                                {{-- <th class="text-right"
                                                                    id="discount_{{ $product_id }}">
                                                                    {{ $discount }}
                                                                    <input type="hidden" name="discount"
                                                                        value="{{ $discount }}">
                                                                </th>
                                                                <th class="text-right"
                                                                    id="tax_{{ $product_id }}">
                                                                    {{ $tax_value }}({{ $product_tax_rate }})
                                                                    <input type="hidden" name="tax_value"
                                                                        value=" {{ $tax_value }}">
                                                                    <input type="hidden" name="product_tax_rate"
                                                                        value=" {{ $product_tax_rate }}">
                                                                </th> --}}
                                                                    <th class="text-right"
                                                                        id="subTotal_{{ $product_id }}">
                                                                        {{ $sub_total }}
                                                                        <input type="hidden" name="sub_total"
                                                                            value="{{ $sub_total }}">
                                                                        <input type="hidden"
                                                                            name="customer_total_amount[]"
                                                                            value="{{ $customer_totla_price }}">
                                                                    </th>
                                                                    <th style="text-align: center;">
                                                                        <i class="fa fa-trash-o"
                                                                            style="opacity:0.5; filter:alpha(opacity=50);"
                                                                            onclick="removeRow({{ $product_id }})"></i>
                                                                    </th>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        @php

                                                            $pr = 0;
                                                            $offer_pr = 0;
                                                            $qty = 0;
                                                            $disc = 0;
                                                            $s_total = 0;
                                                            $total_tax = 0;
                                                            $cart_quantity = 0;
                                                        @endphp
                                                    @endif

                                                </tbody>

                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right">Total</th>
                                                        <th class="text-center"></th>
                                                        <th class="text-right"></th>
                                                        <th class="text-right"></th>
                                                        @if ($product_orders->reseller_id != null)
                                                            <th class="text-right"></th>
                                                        @endif
                                                        <th class="">&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_sales_qty">{{ $qty }}</strong>
                                                            <input type="hidden" name="quantity1" id="sales_total_qty"
                                                                value="{{ $qty }}">
                                                        </th>
                                                        {{-- <th class="text-right" id="discounts">{{ $disc }}
                                                            <input type="hidden" name="discounts" id="discounts_amount"
                                                                value="{{ $disc }}">
                                                        </th>
                                                        <th class="text-right">{{ $total_tax }}
                                                            <input type="hidden" name="tax_s" value="{{ $total_tax }}">
                                                        </th> --}}
                                                        <th class="text-right">
                                                            <strong id="total_sales_price"> {{ round($s_total) }}</strong>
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
                                        <select name="taxes_id" id="taxes_id" class="form-control"
                                            onChange="calculateTaxShippingDiscount()">
                                            <option value="">No Tax</option>
                                            @foreach ($taxes as $tax)
                                                <option value="{{ $tax->id }}"
                                                    {{ $tax->id == $product_orders->tax_rate_id ? 'selected' : '' }}>
                                                    {{ $tax->rate }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="taxes_value" id="tax_value"
                                            value="{{ $product_orders->taxes_value }}">

                                        @error('taxes_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        <input type="text" name="shipping_charge"
                                            value="{{ $product_orders->shipping_charge }}"
                                            class="form-control input-tip set_null" id="shipping_charge"
                                            onKeyUp="calculateTaxShippingDiscount()">

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Order Discount</label>
                                        <input type="text" name="order_discount" id="order_discount"
                                            value="{{ $product_orders->order_discount }}" min="0"
                                            class="form-control set_null" onKeyUp="calculateTaxShippingDiscount()">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid" value="{{ $product_orders->paid }}"
                                            class="form-control" id="paid" onKeyup="paidAmount()" readonly>
                                    </div>
                                </div>
                                @php
                                    $dueAmount =
                                        $s_total +
                                        $product_orders->taxes_value +
                                        $product_orders->shipping_charge -
                                        $product_orders->order_discount -
                                        $product_orders->paid;
                                @endphp
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="text" name="due" id="due" value="{{ $dueAmount }}"
                                            class="form-control" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control input-tip"
                                            required>
                                            @if ($product_orders->payment_status == 0)
                                                <option value="0">Due</option>
                                            @elseif($product_orders->payment_status == 1)
                                                <option value="1">Paid</option>
                                            @else
                                                <option value="2">Partial</option>
                                            @endif
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term</label>
                                        <select name="payment_term" class="form-control input-tip select">
                                            <option value="Cash on Delivery"
                                                {{ $product_orders->payment_term == 'Cash on Delivery' ? 'selected' : '' }}>
                                                Cash on
                                                Delivery</option>
                                            <option value="Cash"
                                                {{ $product_orders->payment_term == 'Cash' ? 'selected' : '' }}>Cash
                                            </option>
                                            <option value="Online Payment"
                                                {{ $product_orders->payment_term == 'Online Payment' ? 'selected' : '' }}>
                                                Online
                                                Payment</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_status">Sale Status</label>

                                        <select name="order_status" id="order_status_{{ $product_orders->id }}"
                                            onchange="changeOrderStatus({{ $product_orders->id }})"
                                            class="form-control select">
                                            @if ($product_orders->order_status == 0)
                                                <option value="0">Cancel</option>
                                            @elseif($product_orders->order_status == 6)
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($product_orders->order_status == 5)
                                                <option value="5">Delivered</option>
                                            @elseif($product_orders->order_status == 4)
                                                <option value="4" selected>Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($product_orders->order_status == 3)
                                                <option value="2">Confirm</option>
                                                <option value="3" selected>Hold</option>
                                                <option value="4">Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                                <option value="0">Cancel</option>
                                            @elseif($product_orders->order_status == 2)
                                                <option value="2" selected>Confirm</option>
                                                <option value="3">Hold</option>
                                                <option value="4">Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($product_orders->order_status == 1)
                                                <option value="1" selected>Pending</option>
                                                <option value="2">Confirm</option>
                                                <option value="3">Hold</option>
                                                <option value="4">Shipped </option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                                <option value="0">Cancel</option>
                                            @endif
                                        </select>
                                        <span id="reason_for_cancel"></span>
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
                                        <label for="reseller_package_price">Select Packet</label>

                                        {{-- <select name="reseller_package_price" class="form-control input-tip">
                                            <option value=""> ==== Select One ==== </option>
                                            <option value="5"
                                                {{ old('reseller_package_price', $product_orders->reseller_package_price) == 5 ? 'selected' : '' }}>
                                                Small Packet</option>
                                            <option value="10"
                                                {{ old('reseller_package_price', $product_orders->reseller_package_price) == 10 ? 'selected' : '' }}>
                                                Medium Packet</option>
                                            <option value="15"
                                                {{ old('reseller_package_price', $product_orders->reseller_package_price) == 15 ? 'selected' : '' }}>
                                                Large Packet</option>
                                            <option value="20"
                                                {{ old('reseller_package_price', $product_orders->reseller_package_price) == 20 ? 'selected' : '' }}>
                                                Extra Packet</option>
                                        </select> --}}

                                        <select name="reseller_package_type" class="form-control input-tip" id="reseller_package_type_select">
                                            <option value="">==== Select One ====</option>
                                            @foreach ($packetsize as $item)
                                                <option value="{{ $item->id }}" data-price="{{ $item->price }}"
                                                    {{ old('reseller_package_type', $product_orders->reseller_package_type) == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                                 <div class="col-sm-4" id="packet_price_wrapper" style="display: ;">
                                <div class="form-group">
                                    <label for="reseller_package_price">Packet Price</label>
                                   <input type="text" id="reseller_package_price" name="reseller_package_price" class="form-control" placeholder="Selected Packet Price" value="{{old('reseller_package_price',$product_orders->reseller_package_price)}}" />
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

                                <input type="hidden" name="total_items" value="" id="total_items"
                                    required="required" data-bv-field="total_items">

                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sale_note">Sale Note</label>
                                                <div>
                                                    <textarea name="sale_note" cols="40" rows="10" class="form-control" id="sale_note" dir="ltr">
                                                        {{ $product_orders->sale_note }}
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="staff_note">Staff Note</label>
                                                <div>
                                                    <textarea name="staff_note" cols="40" rows="10" class="form-control" id="staff_note" dir="ltr">{{ $product_orders->staff_note }}</textarea>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Update" id=""
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.update_sale_session_destroy') }}"
                                            class="btn btn-danger">Reset</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
                <div id="bottom-total" class="well well-sm"
                    style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1197px; z-index: 2;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tbody>
                            <tr class="warning">
                                <td>Items
                                    <span class="totals_val pull-right"
                                        id="titems">{{ $totalItem ? $totalItem : 0 }}</span>
                                    <input type="hidden" id="titem" value="{{ $totalItem ? $totalItem : 0 }}">

                                </td>
                                <td>Total
                                    <span class="totals_val pull-right" id="total">{{ round($s_total) }}</span>
                                </td>
                                <td>Order Discount
                                    <span class="totals_val pull-right"
                                        id="tds">{{ $product_orders->order_discount }}</span>
                                </td>
                                <td>Order Tax
                                    <span class="totals_val pull-right"
                                        id="ttax2">{{ $product_orders->taxes_value }}</span>
                                </td>
                                <td>Shipping
                                    <span class="totals_val pull-right"
                                        id="tship">{{ $product_orders->shipping_charge }}</span>
                                </td>
                                <td>Grand Total
                                    <span class="totals_val pull-right"
                                        id="gtotal">{{ $product_orders->grand_total }}</span>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
            {{-- Start Edit Modal --}}
            <div class="modal fade" id="modalCustomerEditForm">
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
                        <form action="{{ route('admin.customers.update', $product_orders->customer_id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="modal-body mx-3 col-md-6">

                                <div class="md-form mb-4">
                                    <label for="company">Company</label>
                                    <input type="text" id="company" value="{{ $product_orders->company }}"
                                        name="company" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name"
                                        value="{{ $product_orders->name }}" class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email"
                                        value="{{ $product_orders->email }}" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone"
                                        value="{{ $product_orders->phone }}" class="form-control validate" required>
                                </div>

                            </div>

                            <div class="modal-body mx-3 col-md-6">
                                <div class="md-form mb-4">
                                    <label for="address">Address</label>
                                    <input type="text" name="address" id="address"
                                        value="{{ $product_orders->address }}" Class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id" class="form-control tip"
                                        onChange="getCustomerArea()">
                                        @foreach ($district as $item)
                                            @if ($item->id == $product_orders->district_id)
                                                <option selected value="{{ $item->id }}">{{ $item->district_name }}
                                                </option>
                                            @else
                                                <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="area_id">Area</label>
                                    <span id="ar">
                                        <select class="form-control">
                                            @foreach ($order_district_area as $areas)
                                                @if ($areas->id == $product_orders->area_id)
                                                    <option selected value="{{ $areas->id }}">{{ $areas->name }}
                                                    </option>
                                                @else
                                                    <option value="{{ $areas->id }}">{{ $areas->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </span>
                                    <span id="area"></span>
                                </div>

                            </div>
                            <div class="modal-footer">

                                <div class="modal-footer d-flex justify-content-center">
                                    <button class="btn btn-primary">Update Customer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- End Insert Modal --}}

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
            {{-- End Show Modal --}}
        </div>
    </div>
    @include('admin.pages.product.product_details_modal')

@endsection
@push('scripts')
    <script>
        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {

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
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.update_search_product_details') }}',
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

                            if (response.quantity <= 0) {
                                alert("Product out of stock!");
                                return;
                            }

                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {

                                if (web_id == 2) {

                                    $('#cart_quantity').val(1);
                                    var unit_price = response.price_2;
                                    var last_cost_price = response.last_cost_price;
                                    @if ($product_orders->reseller_id != null)
                                        var customer_price = response.offer_price;
                                    @endif
                                    var offer_price = response.offer_price_2;
                                    var quantity = response.quantity;
                                    var tax_rate = response.tax_rate;

                                    console.log(response.tax_rate);
                                    var offer_start_date = Date.parse(response.offer_start_date_2);
                                    var offer_end_date = Date.parse(response.offer_end_date_2);

                                    if (offer_price > 0 && offer_start_date <= Date.now() &&
                                        offer_end_date >= Date.now()) {
                                        var discount = unit_price - offer_price;
                                        var sale_price = offer_price;
                                        var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                        var sub_total = sale_price + tax_value;
                                    } else {
                                        var sale_price = unit_price;
                                        var discount = 0;
                                        var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                        var sub_total = sale_price + tax_value;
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
                                        update_sales_get_total_amount_quantity();
                                    } else {
                                        $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" 
                                        value="${response.product_id}">
                                    </th>
                                    <td class="text-center">${last_cost_price}</td>
                                    <th class="text-center">${unit_price}</th>
                                    <th class="text-right">
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" class="form-control"
                                        value="${sale_price}" onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" 
                                        onchange="salePriceCheck(${ response.product_id },${response.warehouse_id})" >
                                    </th>
                                    @if ($product_orders->reseller_id != null)
                                        <th class="text-center">
                                            <input type="number" class="form-control" name="customer_price[]" id="customer_price_${response.product_id}" 
                                                value="${customer_price}">
                                           
                                        </th>
                                    @endif
                                    <th class="text-right">
                                        <input type="number" name="sale_quantity" class="form-control" id="quantity_${response.product_id}" value="1" min="0"  
                                        max="${response.quantity}" onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                        onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.product_id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;"> 
                                        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="removeRow(${response.product_id})"><i>
                                    </th>
                                </tr>`);
                                        var ntitems = titems + 1;
                                        $('#titems').html(ntitems);
                                        $('#titem').val(ntitems);
                                    }

                                } else {


                                    $('#cart_quantity').val(1);
                                    var unit_price = response.price;
                                    var last_cost_price = response.last_cost_price;
                                    @if ($product_orders->reseller_id != null)
                                        var customer_price = response.offer_price;
                                    @endif
                                    var offer_price = response.offer_price;
                                    var quantity = response.quantity;
                                    var tax_rate = response.tax_rate;

                                    console.log(response.tax_rate);
                                    var offer_start_date = Date.parse(response.offer_start_date);
                                    var offer_end_date = Date.parse(response.offer_end_date);

                                    if (offer_price > 0 && offer_start_date <= Date.now() &&
                                        offer_end_date >= Date.now()) {
                                        var discount = unit_price - offer_price;
                                        var sale_price = offer_price;
                                        var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                        var sub_total = sale_price + tax_value;
                                    } else {
                                        var sale_price = unit_price;
                                        var discount = 0;
                                        var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                        var sub_total = sale_price + tax_value;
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
                                        update_sales_get_total_amount_quantity();
                                    } else {
                                        $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" 
                                        value="${response.product_id}">
                                    </th>
                                    <td class="text-center">${last_cost_price}</td>
                                    <th class="text-center">${unit_price}</th>
                                    <th class="text-right">
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" class="form-control"
                                        value="${sale_price}" onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" 
                                        onchange="salePriceCheck(${ response.product_id },${response.warehouse_id})" >
                                    </th>
                                    @if ($product_orders->reseller_id != null)
                                        <th class="text-center">
                                            <input type="number" class="form-control" name="customer_price[]" id="customer_price_${response.product_id}" 
                                                value="${customer_price}">
                                           
                                        </th>
                                    @endif
                                    <th class="text-right">
                                        <input type="number" name="sale_quantity" class="form-control" id="quantity_${response.product_id}" value="1" min="0"  
                                        max="${response.quantity}" onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                        onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.product_id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;"> 
                                        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="removeRow(${response.product_id})"><i>
                                    </th>
                                </tr>`);
                                        var ntitems = titems + 1;
                                        $('#titems').html(ntitems);
                                        $('#titem').val(ntitems);
                                    }

                                }

                            }
                            update_sales_get_total_amount_quantity();
                            calculateTaxShippingDiscount();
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
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.update_search_product_details') }}',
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
                        if (response.quantity <= 0) {
                            alert("Product out of stock!");
                            return;
                        }
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {

                            if (web_id == 2) {

                                $('#cart_quantity').val(1);
                                var unit_price = response.price_2;
                                var last_cost_price = response.last_cost_price;

                                @if ($product_orders->reseller_id != null)
                                    var customer_price = response.offer_price;
                                @endif
                                var offer_price = response.offer_price_2;
                                var quantity = response.quantity;
                                var tax_rate = response.tax_rate;

                                console.log(response.tax_rate);
                                var offer_start_date = Date.parse(response.offer_start_date_2);
                                var offer_end_date = Date.parse(response.offer_end_date_2);

                                if (offer_price > 0 && offer_start_date <= Date.now() &&
                                    offer_end_date >= Date.now()) {
                                    var discount = unit_price - offer_price;
                                    var sale_price = offer_price;
                                    var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price + tax_value;
                                } else {
                                    var sale_price = unit_price;
                                    var discount = 0;
                                    var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price + tax_value;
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
                                    update_sales_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" 
                                        value="${response.product_id}">
                                    </th>
                                    <td class="text-center">${last_cost_price}</td>
                                    <th class="text-center">${unit_price}</th>
                                    <th class="text-right">
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" class="form-control"
                                        value="${sale_price}" onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" 
                                        onchange="salePriceCheck(${ response.product_id },${response.warehouse_id})" >
                                    </th>
                                    @if ($product_orders->reseller_id != null)
                                        <th class="text-center">
                                            <input type="number" class="form-control" name="customer_price[]" id="customer_price_${response.product_id}" 
                                                value="${customer_price}">
                                            
                                        </th>
                                    @endif
                                    <th class="text-right">
                                        <input type="number" name="sale_quantity" class="form-control" id="quantity_${response.product_id}" value="1" min="0"  
                                        max="${response.quantity}" onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                        onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.product_id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;"> 
                                        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="removeRow(${response.product_id})"><i>
                                    </th>
                                </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                }


                            } else {

                                $('#cart_quantity').val(1);
                                var unit_price = response.price;
                                var last_cost_price = response.last_cost_price;

                                @if ($product_orders->reseller_id != null)
                                    var customer_price = response.offer_price;
                                @endif
                                var offer_price = response.offer_price;
                                var quantity = response.quantity;
                                var tax_rate = response.tax_rate;

                                console.log(response.tax_rate);
                                var offer_start_date = Date.parse(response.offer_start_date);
                                var offer_end_date = Date.parse(response.offer_end_date);

                                if (offer_price > 0 && offer_start_date <= Date.now() &&
                                    offer_end_date >= Date.now()) {
                                    var discount = unit_price - offer_price;
                                    var sale_price = offer_price;
                                    var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price + tax_value;
                                } else {
                                    var sale_price = unit_price;
                                    var discount = 0;
                                    var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price + tax_value;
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
                                    update_sales_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                    <th onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" 
                                        value="${response.product_id}">
                                    </th>
                                    <td class="text-center">${last_cost_price}</td>
                                    <th class="text-center">${unit_price}</th>
                                    <th class="text-right">
                                        <input type="number" id="net_price_${response.product_id}" name="net_price" class="form-control"
                                        value="${sale_price}" onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" 
                                        onchange="salePriceCheck(${ response.product_id },${response.warehouse_id})" >
                                    </th>
                                    @if ($product_orders->reseller_id != null)
                                        <th class="text-center">
                                            <input type="number" class="form-control" name="customer_price[]" id="customer_price_${response.product_id}" 
                                                value="${customer_price}">
                                            
                                        </th>
                                    @endif
                                    <th class="text-right">
                                        <input type="number" name="sale_quantity" class="form-control" id="quantity_${response.product_id}" value="1" min="0"  
                                        max="${response.quantity}" onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" 
                                        onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.product_id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;"> 
                                        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="removeRow(${response.product_id})"><i>
                                    </th>
                                </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                }

                            }


                        }
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });


        function removeRow(id) {
            if (confirm("Are you sure you want to remove this product?")) {
                $.ajax({
                    type: "GET",
                    url: '{{ URL::route('admin.update_sales_cart_product_delete') }}',
                    data: {
                        product_id: id,
                    },
                    success: function(response) {
                        // Clear the current table rows
                        $('.ui-sortable').html('');

                        // Check if the response is empty
                        if (response.length === 0) {
                            alert("No products left in the cart.");
                            return;
                        }

                        // Rebuild the table rows with the updated cart list
                        var total_qty = 0;
                        var total_sales_price = 0;
                        $.each(response, function(key, value) {
                            if (value.quantity == null || value.quantity == 0) {
                                // Do nothing
                            } else {

                                var maxvalue = value.quantity + value.available_quantity;
                                var row = `<tr id="rowId_${value.product_id}">
                                <th onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${value.sku} - ${value.name}
                                    <input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}" value="${value.product_id}">
                                </th>
                                
                                <th class="text-center">${value.last_cost_price}</th>
                                <th class="text-center">${value.price}</th>
                                <th class="text-right">
                                    <input type="number" id="net_price_${value.product_id}" name="net_price" class="form-control"
                                        onkeyup="salePriceCheck(${value.product_id}, ${value.warehouse_id})" value="${value.sale_price}"
                                        onchange="salePriceCheck(${value.product_id}, ${value.warehouse_id})">
                                </th>
                               @if ($product_orders->reseller_id != null)
                                 <th class="text-center">${value.customer_price }</th>
                                @endif
                                <th>
                                    <input type="number" name="sale_quantity" id="quantity_${value.product_id}" min="0" max="${maxvalue}"
                                        value="${value.quantity}" onKeyup="maxMumQuentityCheck(${value.product_id}, ${value.warehouse_id})"
                                        onchange="maxMumQuentityCheck(${value.product_id}, ${value.warehouse_id})" class="form-control">
                                </th>
                                <th class="text-right" id="subTotal_${value.product_id}">${value.sale_quantity * value.sale_price}</th>
                                <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="removeRow(${value.product_id})"></i>
                                </th>
                                </tr>`;
                                $('.ui-sortable').append(row);

                                total_qty += value.quantity;
                                total_sales_price += value.sale_price * value.quantity;
                            }
                        });

                        // Update the total quantity and sales price
                        $("#total_sales_qty").html(total_qty);
                        $("#total_sales_price").html(total_sales_price);

                        // Recalculate totals
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error removing product: ", error);
                        alert("An error occurred while removing the product.");
                    }
                });
            }
        }


        function maxMumQuentityCheck(id, warehouse_id) {
            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));
            // alert('pk');
            if ($("#quantity_" + id + "").val() > max) {
                $("#quantity_" + id + "").val(max);
                alert('Maximun Value is ' + max + '');
            } else if ($("#quantity_" + id + "").val() < min) {
                $("#quantity_" + id + "").val(min);

            }
            var quantity = $("#quantity_" + id + "").val();
            var sale_price = $("#net_price_" + id + "").val();

            setTimeout(() => {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.update_search_product_details') }}',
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
                        //alert(sale_price);

                        var unit_price = result.price;
                        var discount_price = (unit_price - sale_price) * quantity;
                        var total_product_price = sale_price * quantity;
                        var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price + tax_value;
                        // alert(discount_price);
                        $("#net_price_" + id + "").val(sale_price);
                        // $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        // $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 1000);
        }


        function update_sales_get_total_amount_quantity() {
            $.ajax({
                type: "GET",
                url: '{{ URL::route('admin.update_sales_get_total_amount_quantity') }}',
                data: {},
                success: function(result) {
                    // Update the total quantity
                    $("#total_sales_qty").html(result.sale_quantity);
                    $("#sales_total_qty").val(result.sale_quantity);

                    // Update the total discount
                    $("#discounts_amount").val(result.total_discount);
                    $("#discounts").html(result.total_discount);

                    // Update the total sales amount
                    $("#total_sales_price").html(result.sale_amount);
                    $("#sub_total_amount").val(result.sale_amount);

                    // Calculate the due amount
                    var paid = parseFloat($("#paid").val()) || 0;
                    var due = result.sale_amount - paid;
                    $("#due").val(due);

                    // Update the grand total
                    $("#total").html(result.sale_amount);
                    $("#gtotal").html(result.sale_amount);

                    // Recalculate taxes, shipping, and discounts
                    calculateTaxShippingDiscount();
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching total amount and quantity: ", error);
                    alert("An error occurred while fetching the total amount and quantity.");
                }
            });
        }


        function salePriceCheck(id, warehouse_id) {

            var quantity = $("#quantity_" + id + "").val();
            var sale_price = $("#net_price_" + id + "").val();
            setTimeout(() => {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.update_search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        type: 3
                    },
                    success: function(result) {
                        // console.log(result.price);
                        // console.log(sale_price);
                        var tax_rate = result.tax_rate;
                        var unit_price = result.price;
                        var discount_price = (unit_price - sale_price) * quantity;
                        var total_product_price = sale_price * quantity;
                        var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price + tax_value;
                        // alert(discount_price);
                        // $("#net_price_" + id + "").val(sale_price);
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 2000);
        }





        function paidAmount() {
            var paid = parseInt($('#paid').val());
            if ($('#paid').val().length === 0) {
                paid = 0;
            }
            var total_amount = parseInt($('#gtotal').html());
            // console.log(total_amount);
            var total_due = parseInt(total_amount - paid);

            if (paid < total_amount) {
                $("#due").val(total_due);
            } else if (total_amount < paid) {
                alert('Paid Amount More Than Total Amount');
                $("#due").val(0);
            } else {
                $("#due").val(total_due);
            }

            if (paid == 0) {
                $("#payment_status").html('<option value="0">Due</option>');
            } else if (paid >= total_amount) {
                $("#payment_status").html('<option value="1">Paid</option>');
            } else if (total_due == 0) {
                $("#payment_status").html('<option value="1">Paid</option>');
            } else {
                $("#payment_status").html('<option value="2">Partial</option>');
            }
            // grandTotal();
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
            // console.log('shipping_charge '+ shipping_charge);
            // console.log('order_discount '+ order_discount);

        }


        function calculateTaxShippingDiscount() {
            var tax = $("#taxes_id option:selected").text();
            var tax_rate = (tax == "No Tax") ? 0 : parseFloat(tax);

            var sale_amount = parseFloat($("#sub_total_amount").val()) || 0;
            var total_tax = Math.ceil((sale_amount * tax_rate) / 100);
            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);

            var shipping_charge = parseFloat($("#shipping_charge").val()) || 0;
            $("#tship").html(shipping_charge);

            var order_discount = parseFloat($("#order_discount").val()) || 0;
            $("#tds").html(order_discount);

            // Calculate the grand total
            var grand_total = sale_amount + shipping_charge + total_tax - order_discount;
            $("#gtotal").html(grand_total);

            // Calculate the due amount
            var paid = parseFloat($("#paid").val()) || 0;
            var due = grand_total - paid;
            $("#due").val(due);

            // Update the payment status
            if (paid == 0) {
                $("#payment_status").html('<option value="0">Due</option>');
            } else if (paid >= grand_total) {
                $("#payment_status").html('<option value="1">Paid</option>');
            } else {
                $("#payment_status").html('<option value="2">Partial</option>');
            }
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

        function getCustomerArea() {
            var district_id = $('#district_id').val();
            console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.customer.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.areas);
                    var ht = `<select class="form-control" id="area_id" name="area_id">
                        <option value="">Selecet Area</option>`;
                    $.each(response.areas, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar').hide();
                    $('#area').html(ht);

                }
            });
        }

        function customerView(customerId) {
            // alert(customerId);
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
        // for Change Order Status
        function changeOrderStatus(orderId) {
            var order_status = $(`#order_status_${orderId} option:selected`).val();
            // alert(orderId);
            var ht = `<select name="reson_for_cancellation" class="form-control">`;
            ht += `<option value="">Selecet Reason</option>`;
            ht += `<option value="Customer is not available at this time">Customer is not available at this time</option>`;
            ht += `<option value="Customer Unsatisfy">Customer Unsatisfy</option>`;
            ht += `<option value="Others">Others</option>`;
            ht += `</select>`;
            if (order_status == 0) {
                $("#reason_for_cancel").html(ht);
            } else {
                $("#reason_for_cancel").html('');
            }

        }
        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });

        //checkPrice
        function checkPrice(product_id, cost_price, sale_price, new_price, warehouse_id) {
            if (cost_price > new_price) {
                let confirmChange = confirm('Sale price is less than the cost price. Do you want to proceed?');
                if (!confirmChange) {
                    document.getElementById('net_price_' + product_id).value = sale_price;
                    salePriceCheck(product_id, warehouse_id);

                }
            }

        }

        
    </script>
@endpush

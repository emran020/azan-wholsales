@extends('admin.layouts.master')
@section('title')
    Edit Sale
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active"><a href="">Sales</a></li>
                <li>Edit Sale</li>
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
                    <form action="{{ route('admin.sales.update.new', $order->id) }}" method="POST"
                          id="saleForm"
                          onSubmit="if(isUpdatingPrice){event.preventDefault();return false;} return checkValue()">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="page" value="{{ $page }}">
                        <input type="hidden" name="keyword" value="{{ $keyword }}">
                        <input type="hidden" name="per_page_filter" value="{{ $per_page }}">
                        <input type="hidden" name="warehouse_id_filter" value="{{ $warehouse_id }}">
                        <input type="hidden" name="reseller_id_filter" value="{{ $reseller_id }}">
                        <input type="hidden" name="shop_filter" value="{{ $shop }}">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" readonly value="{{ $order->order_date }}"
                                               class="form-control input-tip" id="order_date" data-bv-field="order_date">
                                        @error('order_date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no"
                                               value="{{ $order->reference_no }}" class="form-control input-tip"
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
                                        <div class="panel-heading">Note: Warehouse & Customer not changeable</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <input name="customer_id" id="customer_id" type="hidden"
                                                               class="form-control" value="{{ $order->customer_id }}">
                                                        <input type="text" name="customer_name" class="form-control"
                                                               value="{{ $order->customer ? $order->customer->name : $order->name }}"
                                                               readonly>

                                                        <div class="input-group-addon no-print"
                                                             style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#"
                                                               onClick="customerView({{ $order->customer_id }})"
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
                                                           class="form-control" value="{{ $order->warehouse_id }}">
                                                    <input type="text" class="form-control"
                                                           value="{{ ucfirst($order->warehouse->name) }}" readonly>

                                                </div>
                                            </div>

                                            <div class="col-md-4 form-group" id="show_web_option">

                                                <label for="warehouse_id">shop </label>
                                                <select disabled name="web_id" id="web_id" required="required"
                                                        class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option {{ $order->web_id == 1 ? 'selected' : '' }} value="1">
                                                        SaversPharma
                                                    </option>
                                                    <option {{ $order->web_id == 2 ? 'selected' : '' }} value="2">
                                                        Eurasia Supplies
                                                    </option>
                                                    <option {{ $order->web_id == 3 ? 'selected' : '' }} value="3">
                                                        Azan Wholesale
                                                    </option>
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
                                                     style="padding-left: 10px; padding-right: 10px;"><i
                                                        class="fa fa-barcode addIcon fa-2x"></i></div>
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
                                                    <th style="width: 30px">Sl</th>
                                                    <th style="width: 35%">Product (Code - Name)</th>
                                                    <th style="width: 110px">Code</th>
                                                    <th style="width: 100px">L.&nbsp;P.Price</th>
                                                    <th style="width: 100px">Unit&nbsp;Price</th>
                                                    <th style="width: 100px">L.&nbsp;S.Price</th>
                                                    <th style="width: 120px">Sale Price</th>
                                                    @if ($order->reseller_id != null)
                                                        <th style="width: 120px">Customer Price</th>
                                                    @endif
                                                    <th style="width: 80px">Quantity</th>
                                                    <th>Subtotal (<span class="currency">BDT</span>)</th>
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
                                                    $total_customer_price = 0;
                                                @endphp
                                                @php
                                                    $cart_quantity = 1;
                                                    $totalItem = 0;
                                                    $sl = 0;
                                                @endphp

                                                @foreach ($items as $key => $item)
                                                    @php
                                                        $sl++;
                                                        if ($order->reseller_id != null) {
                                                            $total_customer_price += ($item['customer_price'] ?? 0) * $item['quantity'];
                                                        }
                                                    @endphp
                                                    @if (true)
                                                        <tr id="rowId_{{ $item['product_id'] }}">
                                                            <th class="text-center">
                                                                {{ isset($item['exist_order_id']) ? '' : 'New' }}
                                                                {{ $sl }} </th>
                                                            <input type="hidden"
                                                                   id="exist_order_{{ $item['product_id'] }}"
                                                                   value="{{ $item['exist_order_id'] ?? false ? $item['quantity'] : 0 }}">
                                                            <th onClick="productDetails({{ $item['product_id'] }}, this)">
                                                                {{ $item['sku'] }} - {{ $item['name'] }}
                                                                <input type="hidden"
                                                                       id="checkDuplicate_{{ $item['product_id'] }}"
                                                                       value="{{ $item['product_id'] }}"
                                                                       name="product_id[]">
                                                            </th>

                                                            <th>
                                                                <input type="text"
                                                                       id="code_{{ $item['product_id'] }}"
                                                                       name="code[{{ $item['product_id'] }}]"
                                                                       value="{{ $item['code'] ?? '' }}"
                                                                       placeholder="Code"
                                                                       class="form-control item-code"
                                                                       style="width: 110px;"
                                                                       onKeyup="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'code', this)"
                                                                       oninput="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'code', this)"
                                                                       onchange="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'code', this)">
                                                            </th>

                                                            <th class="text-center">
                                                                {{ $item['last_cost_price'] }}
                                                                <input type="hidden"
                                                                       id="cost_price_{{ $item['product_id'] }}"
                                                                       value="{{ $item['cost_price'] }}">
                                                            </th>
                                                            <th class="text-center">
                                                                {{ $item['unit_price'] }}
                                                                <input type="hidden" name="unit_price[]"
                                                                       value="{{ $item['unit_price'] }}">
                                                            </th>
                                                             <th class="text-center">
                                                                {{ $item['last_selling_price'] ?? 0 }}
                                                            </th>

                                                            <th>
                                                                <input type="number"
                                                                       id="net_price_{{ $item['product_id'] }}"
                                                                       name="net_price[]"
                                                                       value="{{ $item['sale_price'] }}"
                                                                       onKeyup="changeValue({{ $order->id }},{{ $item['product_id'] }}, 'price', this)"
                                                                       oninput="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'price', this); validateUpdateBtn();"
                                                                       onchange="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'quantity', this)"
                                                                       class="form-control net-price"
                                                                       style="width: 120px;">
                                                            </th>
                                                            @if ($order->reseller_id != null)
                                                                <th class="text-center">
                                                                    <input type="number"
                                                                           id="customer_price_{{ $item['product_id'] }}"
                                                                           name="customer_price[{{ $key }}]"
                                                                           onKeyup="changeValue({{ $order->id }},{{ $item['product_id'] }}, 'customer_price', this)"
                                                                           onchange="changeValue({{ $order->id }},{{ $item['product_id'] }}, 'customer_price', this)"
                                                                           value="{{ $item['customer_price'] ?? 0 }}"
                                                                           class="form-control customer-price" style="width:120px;"
                                                                           {{ (int) ($order->delivary_method ?? 0) === 0 ? 'disabled' : '' }} />
                                                                </th>
                                                            @endif

                                                            <th>
                                                                <input type="number" name="sale_quantity[]"
                                                                       value="{{ $item['quantity'] }}" min="0"
                                                                       onKeyup="changeValue({{ $order->id }},{{ $item['product_id'] }}, 'quantity', this)"
                                                                       oninput="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'quantity', this); validateUpdateBtn();"
                                                                       onchange="changeValue({{ $order->id }}, {{ $item['product_id'] }}, 'quantity', this)"
                                                                       id="quantity_{{ $item['product_id'] }}"
                                                                       class="form-control sale-qty" style="width:80px;">

                                                                @if ($order->reseller_id == null || $order->reseller_id == 0)
                                                                    <input type="hidden" name="customer_price[]"
                                                                           value="0">
                                                                @endif
                                                            </th>
                                                            <th class="text-right"
                                                                id="subTotal_{{ $item['product_id'] }}">
                                                                {{ $item['sub_total'] }}
                                                                <input type="hidden" name="sub_total"
                                                                       value="{{ $item['sub_total'] }}">

                                                            </th>
                                                            <th style="text-align: center;">
                                                                <i class="fa fa-trash-o"
                                                                   style="opacity:0.5; filter:alpha(opacity=50);"
                                                                   onclick="removeRow({{ $order->id }},{{ $item['product_id'] }})"></i>
                                                            </th>
                                                        </tr>
                                                    @endif
                                                @endforeach

                                                </tbody>
                                                <tfoot>
                                                <tr id="tfoot" class="tfoot active">
                                                    <th class="text-right">Totals</th>
                                                    <th class="text-center"></th>
                                                    <th class="text-center"></th>
                                                    <th class="text-center"></th>
                                                    <th class="text-center"></th>
                                                    <th class="text-right"></th>
                                                    <th class="text-right"></th>
                                                    @if ($order->reseller_id != null)
                                                        <th class="text-right">
                                                            <strong id="total_customer_price">{{ round($total_customer_price) }}</strong>
                                                        </th>
                                                    @endif
                                                    <th class="">&nbsp;&nbsp;&nbsp;
                                                        <strong
                                                            id="total_sales_qty">{{ $invoiceAmounts['quantity'] }}</strong>
                                                        <input type="hidden" name="quantity1" id="sales_total_qty"
                                                               value="{{ $invoiceAmounts['quantity'] }}">
                                                    </th>
                                                    <th class="text-right">
                                                        <strong id="total_sales_price">
                                                            {{ round($invoiceAmounts['subTotal']) }}</strong>
                                                        <input type="hidden" name="sub_total_amount"
                                                               id="sub_total_amount"
                                                               value="{{ $invoiceAmounts['subTotal'] }}">
                                                    </th>
                                                    <th class="text-center">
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
                                                    {{ $tax->id == $order->tax_rate_id ? 'selected' : '' }}>
                                                    {{ $tax->rate }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="taxes_value" id="tax_value"
                                               value="{{ $order->taxes_value }}">

                                        @error('taxes_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        @php
                                            //dd($order->shipping_charge);
                                        @endphp
                                        <input type="text" name="shipping_charge"
                                               value="{{ $order->shipping_charge ?? 0 }}"
                                               onkeyup="calculateTaxShippingDiscount()"
                                               onfocus="calculateTaxShippingDiscount()" class="form-control input-tip"
                                               id="shipping_charge" {{ $order->payment_status == 1 ? 'readonly' : '' }}>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Order Discount</label>
                                        <input type="text" name="order_discount"
                                               value="{{ $order->order_discount ?? 0 }}"
                                               onkeyup="calculateTaxShippingDiscount()"
                                               onfocus="calculateTaxShippingDiscount()" class="form-control input-tip"
                                               id="order_discount" {{ $order->payment_status == 1 ? 'readonly' : '' }}>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid"
                                               value="{{ $order->paid ?? 0 }}" class="form-control" id="paid"
                                               onKeyup="paidAmount()" readonly>
                                    </div>
                                </div>
                                @php
                                    $dueAmount =
                                        $invoiceAmounts['subTotal'] +
                                        ($order->taxes_value ?? 0) +
                                        ($order->shipping_charge ?? 0) -
                                        ($order->order_discount ?? 0) -
                                        ($order->paid ?? 0);
                                @endphp
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="text" name="due" id="due"
                                               value="{{ $invoiceAmounts['due'] }}" class="form-control" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control input-tip"
                                                required>
                                            @if ($order->payment_status == 0)
                                                <option value="0">Due</option>
                                            @elseif($order->payment_status == 1)
                                                <option value="1">Paid</option>
                                            @else
                                                <option value="2">Partial</option>
                                            @endif
                                        </select>

                                    </div>
                                </div>
                                @if ($order->reseller_id != null)
                                    @php
                                        $isResellerDelivery = (int) ($order->delivary_method ?? 0) === 0;
                                    @endphp
                                    <div class="col-md-12">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="customer_shipping_charge">Customer Shipping</label>
                                                <input type="text" name="customer_shipping_charge"
                                                       value="{{ $order->customer_shipping_charge ?? 0  }}" class="form-control" id="customer_shipping_charge"
                                                       onKeyup="customerPaidAmount()" {{ $isResellerDelivery ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="reseller_discount">Customer Discount</label>
                                                <input type="text" name="reseller_discount"
                                                       value="{{ $order->reseller_discount ?? 0 }}" class="form-control" id="reseller_discount"
                                                       onKeyup="customerPaidAmount()" {{ $isResellerDelivery ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="customer_paid">Customer Paid</label>
                                                <input type="text" name="customer_paid"
                                                       value="{{ $order->customer_paid ?? 0 }}" class="form-control" id="customer_paid"
                                                       onKeyup="customerPaidAmount()" {{ $isResellerDelivery ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="customer_due">Customer Due</label>
                                                <input type="text" name="customer_due" id="customer_due"
                                                       value="{{ $order->customer_due ?? 0 }}" class="form-control" readonly {{ $isResellerDelivery ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="customer_payment_status">Customer Payment Status</label>
                                                <select name="customer_payment_status" id="customer_payment_status" class="form-control input-tip" required {{ $isResellerDelivery ? 'disabled' : '' }}>
                                                    <option value="0" {{ ($order->customer_payment_status ?? 0) == 0 ? 'selected' : '' }}>Due</option>
                                                    <option value="1" {{ ($order->customer_payment_status ?? 0) == 1 ? 'selected' : '' }}>Paid</option>
                                                    <option value="2" {{ ($order->customer_payment_status ?? 0) == 2 ? 'selected' : '' }}>Partial</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term</label>
                                        <select name="payment_term" class="form-control input-tip select">
                                            <option value="Cash on Delivery"
                                                {{ $order->payment_term == 'Cash on Delivery' ? 'selected' : '' }}>
                                                Cash on
                                                Delivery
                                            </option>
                                            <option value="Cash" {{ $order->payment_term == 'Cash' ? 'selected' : '' }}>
                                                Cash
                                            </option>
                                            <option value="Online Payment"
                                                {{ $order->payment_term == 'Online Payment' ? 'selected' : '' }}>
                                                Online
                                                Payment
                                            </option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_status">Sale Status</label>

                                        <select name="order_status" id="order_status_{{ $order->id }}"
                                                onchange="changeOrderStatus({{ $order->id }})"
                                                class="form-control select">
                                            @if ($order->order_status == 0)
                                                <option value="0">Cancel</option>
                                            @elseif($order->order_status == 6)
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($order->order_status == 5)
                                                <option value="5">Delivered</option>
                                            @elseif($order->order_status == 4)
                                                <option value="4" selected>Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($order->order_status == 3)
                                                <option value="2">Confirm</option>
                                                <option value="3" selected>Hold</option>
                                                <option value="4">Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                                <option value="0">Cancel</option>
                                            @elseif($order->order_status == 2)
                                                <option value="2" selected>Confirm</option>
                                                <option value="3">Hold</option>
                                                <option value="4">Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($order->order_status == 1)
                                                <option value="1" selected>Pending</option>
                                                <option value="2">Confirm</option>
                                                <option value="3">Hold</option>
                                                <option value="4">Shipped</option>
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
                                        <select name="reseller_package_type" class="form-control input-tip"
                                                id="reseller_package_type_select">
                                            <option value="">==== Select One ====</option>
                                            @foreach ($packetSizes as $item)
                                                <option value="{{ $item->id }}" data-price="{{ $item->price }}"
                                                    {{ old('reseller_package_type', $order->reseller_package_type) == $item->id ? 'selected' : '' }}>
                                                    {{ $item['name'] }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                                <div class="col-sm-4" id="packet_price_wrapper" style="display: none ;">
                                    <div class="form-group">
                                        <label for="reseller_package_price">Packet Price</label>
                                        <input type="text" id="reseller_package_price" name="reseller_package_price"
                                               class="form-control" placeholder="Selected Packet Price"
                                               value="{{ old('reseller_package_price', $order->reseller_package_price) }}" />
                                    </div>
                                </div>

                                 @if ($order->reseller_id != null)
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="delivary_method">Delivery Method</label>
                                            <select name="delivary_method" class="form-control select">
                                                <option value="0" {{ old('delivary_method', $order->delivary_method) == '0' || old('delivary_method', $order->delivary_method) === null ? 'selected' : '' }}>Send to reseller</option>
                                                <option value="1" {{ old('delivary_method', $order->delivary_method) == '1' ? 'selected' : '' }}>Send to direct customer</option>
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const select = document.getElementById('reseller_package_type_select');
                                        const input = document.getElementById('reseller_package_price');
                                        const wrapper = document.getElementById('packet_price_wrapper');

                                        select.addEventListener('change', function() {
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
                                                        {{ $order->sale_note }}
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="staff_note">Staff Note</label>
                                                <div>
                                                    <textarea name="staff_note" cols="40" rows="10" class="form-control" id="staff_note" dir="ltr">{{ $order->staff_note }}</textarea>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Update" id="update-sale"
                                               class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                        <a href="{{ route('admin.update-sale-cash-remove', $order->id) }}"
                                           class="btn btn-danger">Reset</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
                <div id="bottom-total" class="well well-sm"
                     style="margin-bottom: 0; position: fixed; bottom: 0px; width: 1197px; z-index: 2;">
                    @if (($order->coupon_discount ?? 0) > 0)
                    <style>
                        #bottom-total table.totals td {
                            width: 14.285% !important;
                            padding: 4px 6px !important;
                        }
                    </style>
                    @endif
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0; white-space: nowrap;">
                        <tbody>
                        <tr class="warning" style="white-space: nowrap;">
                            <td>
                                <span class="totals_val pull-right"
                                      id="titems">{{ $totalItem ? $totalItem : 0 }}</span>
                                <input type="hidden" id="titem" value="{{ $totalItem ? $totalItem : 0 }}">
                                Items
                            </td>
                            <td>
                                <span class="totals_val pull-right" id="total">{{ round($s_total) }}</span>
                                Total
                            </td>
                            <td>
                                <span class="totals_val pull-right"
                                      id="tds">{{ $order->order_discount }}</span>
                                Order Discount
                            </td>
                            @if (($order->coupon_discount ?? 0) > 0)
                            <td>
                                <span class="totals_val pull-right"
                                      id="tcoupon">{{ $order->coupon_discount }}</span>
                                Coupon
                            </td>
                            @endif
                            <td>
                                <span class="totals_val pull-right" id="ttax2">{{ $order->taxes_value }}</span>
                                Order Tax
                            </td>
                            <td>
                                <span class="totals_val pull-right"
                                      id="tship">{{ $order->shipping_charge }}</span>
                                Shipping
                            </td>
                            <td>
                                <span class="totals_val pull-right"
                                      id="gtotal">{{ $invoiceAmounts['grandTotal'] }}</span>
                                Grand Total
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
                        <form action="{{ route('admin.customers.update', $order->customer_id) }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="modal-body mx-3 col-md-6">

                                <div class="md-form mb-4">
                                    <label for="company">Company</label>
                                    <input type="text" id="company" value="{{ $order->company }}" name="company"
                                           class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" value="{{ $order->name }}"
                                           class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" value="{{ $order->email }}"
                                           class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" value="{{ $order->phone }}"
                                           class="form-control validate" required>
                                </div>

                            </div>

                            <div class="modal-body mx-3 col-md-6">
                                <div class="md-form mb-4">
                                    <label for="address">Address</label>
                                    <input type="text" name="address" id="address" value="{{ $order->address }}"
                                           Class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id" class="form-control tip"
                                            onChange="getCustomerArea()">
                                        @foreach ($districts as $item)
                                            @if ($item->id == $order->district_id)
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
                                            @foreach ($orderDistrictAreas as $areas)
                                                @if ($areas->id == $order->area_id)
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
                        <span id="customer_details"></span>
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
        const removeProductUrl = "{{ route('admin.remove-product-from-cart') }}";
        const updateSearchProductUrl = "{{ route('admin.update-search-product-details-new') }}";
        const updateSalePrice = "{{ route('admin.update-sale-price') }}";
        const searchProductUrl = "{{ route('admin.product.edit-search') }}";
        const originalSubTotal = parseFloat("{{ $invoiceAmounts['subTotal'] }}") || 0;
        const originalPaid = parseFloat("{{ $order->paid }}") || 0;

        function isResellerDeliveryMethod() {
            const $deliverySelect = $('select[name="delivary_method"]');
            if ($deliverySelect.length) {
                return String($deliverySelect.val()) === '0';
            }
            return "{{ (int) ($order->delivary_method ?? 0) }}" === "0";
        }

        function syncCustomerFieldsByDeliveryMethod() {
            const disableCustomerFields = isResellerDeliveryMethod();
            $('.customer-price').prop('disabled', disableCustomerFields);
            $('#customer_shipping_charge, #reseller_discount, #customer_paid, #customer_due, #customer_payment_status').prop('disabled', disableCustomerFields);
        }

        function renderProductRow(product) {
            const isResellerId = "{{ $order->reseller_id ?? '' }}";
            const salePrice = isResellerId ? product.wholesale_price : product.sale_price;
            const subTotal = isResellerId ? product.wholesale_price : product.sub_total;
            const disabledAttr = isResellerDeliveryMethod() ? 'disabled' : '';

            const customerPriceColumn = isResellerId ?
                `<th class="text-center">
                <input type="number" class="form-control customer-price" name="customer_price[]"
                id="customer_price_${product.product_id}" value="${product.customer_price || 0}" style="width: 120px"
                onKeyup="changeValue(${product.order_id},${product.product_id}, 'customer_price')"
                onchange="changeValue(${product.order_id},${product.product_id}, 'customer_price')" ${disabledAttr}>
              </th>` : "";

            return `
            <tr id="rowId_${product.product_id}">
                <th>New</th>
                <th onClick="productDetails(${product.product_id}, this)">
                    ${product.sku} - ${product.name}
                    <input type="hidden" name="checkDuplicate" id="checkDuplicate_${product.product_id}" value="${product.product_id}">
                    <input type="hidden" name="product_id[]" value="${product.product_id}">
                </th>
                <th>
                    <input type="text"
                           id="code_${product.product_id}"
                           name="code[${product.product_id}]"
                           value="${product.code || ''}"
                           placeholder="Code"
                           class="form-control item-code"
                           style="width: 110px;"
                           onKeyup="changeValue(${product.order_id}, ${product.product_id}, 'code', this)"
                           oninput="changeValue(${product.order_id}, ${product.product_id}, 'code', this)"
                           onchange="changeValue(${product.order_id}, ${product.product_id}, 'code', this)">
                </th>
                <th class="text-center">${product.last_cost_price}</th>
                     <input type="hidden" id="cost_price_${product.product_id}" value="${product.cost_price}">
                </th>
                <th class="text-center">${product.unit_price}</th>
                <th class="text-center">${product.last_selling_price || 0}</th>
                <th class="text-right">
                    <input type="number" id="net_price_${product.product_id}" name="net_price" class="form-control" style="width: 120px"
                    value="${salePrice}"
                    onKeyup="changeValue(${product.order_id},${product.product_id},'price', this)"
                    oninput="changeValue(${product.order_id},${product.product_id},'price', this)"
                    onchange="changeValue(${product.order_id},${product.product_id},'price', this)">
                </th>
                ${customerPriceColumn}
                <th class="text-right">
                    <input type="number" name="sale_quantity" class="form-control" style="width: 80px"
                    id="quantity_${product.product_id}" value="${product.quantity}" min="1"
                    max="${product.available_quantity}"
                    onKeyup="changeValue(${product.order_id},${product.product_id},'quantity', this)"
                    oninput="changeValue(${product.order_id},${product.product_id},'quantity', this)"
                    onchange="changeValue(${product.order_id},${product.product_id},'quantity', this)">
                </th>
                <th class="text-right" id="subTotal_${product.product_id}">${subTotal}</th>
                <th style="width: 30px; text-align: center;">
                    <i class="fa fa-trash-o text-danger" style="cursor:pointer;" onclick="removeRow(${product.order_id}, ${product.product_id})"></i>
                </th>
            </tr>`;
        }

        function addProductRow(product, reseller_id = null) {
            $('.ui-sortable').prepend(renderProductRow(product, reseller_id));
        }

        function clearCartTable() {
            $('.ui-sortable').empty();
        }

        function removeRow(orderId, productId) {
            if (!confirm("Are you sure you want to remove this product?")) return;
            $.ajax({
                type: "GET",
                url: removeProductUrl,
                data: {
                    orderId: orderId,
                    productId: productId,
                    type: 'update',
                },
                success: function(response) {
                    $(`#rowId_${productId}`).remove();

                    updateSalesTotalAmountQuantity(response.invoice_amount);
                    validateUpdateBtn();
                },
                error: function(xhr, status, error) {
                    console.error("Error removing product:", error);
                    alert("An error occurred while removing the product.");
                }
            });
        }

        $("#add_item").autocomplete({
            minLength: 2,
            autoFocus: true,
            source: function(request, response) {
                const web_id = parseInt($('#web_id').val());
                let webId = 0;
                if (web_id) {
                    webId = web_id;
                }

                $.ajax({
                    type: "GET",
                    url: searchProductUrl, // your search route
                    data: {
                        term: request.term,
                        webId
                    },
                    dataType: "json",
                    success: response
                });
            },
            select: function(event, ui) {
                const product_id = ui.item.data || ui.item.id;
                $("#add_item").val('');

                if (!product_id || product_id == 0) {
                    return false;
                }

                if ($(`#quantity_${product_id}`).length) {
                    alert("This product is already in the cart");
                    $(this).val('');
                    return;
                }

                const warehouse_id = $('#warehouse_id').val();
                const web_id = parseInt($('#web_id').val());
                const isReseller = "{{ $order->reseller_id }}";
                const orderId = "{{ $order->id }}";

                $("#update-sale").prop("disabled", true);
                isUpdatingPrice = true;

                $.ajax({
                    type: "GET",
                    url: updateSearchProductUrl, // product details route
                    data: {
                        orderId: orderId,
                        id: product_id,
                        customerId: "{{ $order->customer_id }}",
                        warehouse_id,
                        web_id,
                        sale_quantity: 1,
                        isReseller: isReseller
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.quantity <= 0) {
                            alert("Product out of stock!");
                            $("#update-sale").prop("disabled", false);
                            isUpdatingPrice = false;
                            return;
                        }

                        if (response.product.wholesale_price == 0 && isReseller != null) {
                            //alert("Please Wholesale price add this product");
                            //return;
                        }

                        const {
                            order_id,
                            product_id,
                            sku,
                            name,
                            cost_price,
                            last_cost_price,
                            last_selling_price,
                            unit_price,
                            sale_price,
                            quantity: max_quantity,
                            warehouse_id
                        } = response.product;

                        const product = {
                            order_id,
                            product_id,
                            sku,
                            name,
                            cost_price,
                            last_cost_price,
                            last_selling_price,
                            unit_price,
                            sale_price,
                            quantity: 1,
                            max_quantity,
                            warehouse_id,
                            sub_total: sale_price,
                            wholesale_price: sale_price,
                            code: response.product_code || (response.product && response.product.code) || '',
                        };
                        addProductRow(product);
                        updateSalesTotalAmountQuantity(response.invoice_amount);

                        $("#update-sale").prop("disabled", false);
                        isUpdatingPrice = false;
                    },
                    error: function () {
                        $("#update-sale").prop("disabled", false);
                        isUpdatingPrice = false;
                    }
                });

                return false;
            },
            focus: function(event, ui) {
                event.preventDefault();
            }
        });

        $("#add_item").keypress(function(event) {
            if (event.which === 13) {
                event.preventDefault();
                const term = $(this).val().trim();

                if (term.length >= 2) {
                    const $self = $(this);
                    $.ajax({
                        type: "GET",
                        url: searchProductUrl,
                        data: { term },
                        dataType: "json",
                        success: function(results) {
                            if (results.length === 1 && results[0].data !== 0) {
                                const autocomplete = $self.autocomplete("instance");
                                if (autocomplete) {
                                    autocomplete._trigger("select", null, { item: results[0] });
                                }
                            } else if (results.length > 1) {
                                $self.autocomplete("search", term);
                            }
                        }
                    });
                }

                $(this).val('');
            }
        });

        let debounceTimer;
        let isUpdatingPrice = false;

        function changeValue(orderId, productId, changedField, el) {
            if (el) {
                let currentRow = $(el).closest('tr');
                $('.ui-sortable tr')
                    .not(currentRow)
                    .find('.net-price, .sale-qty, .customer-price, .item-code')
                    .prop('disabled', true);
            }
            $("#update-sale").prop("disabled", true);
            isUpdatingPrice = true;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                validateAndUpdate(orderId, productId, changedField);
            }, 1000);
        }
        let lastInvalid = false;
        let lastQuantityInvalid = false;

        function validateAndUpdate(orderId, productId, changedField) {
            let salePriceField = $("#net_price_" + productId);
            let quantityPriceField = $("#quantity_" + productId);
            let codeField = $("#code_" + productId);
            let code = codeField.length ? codeField.val() : null;
            let oldQty = 0;
            let customerPrice = 0;
            let quantity = parseInt(quantityPriceField.val());
            const existProductField = document.getElementById("exist_order_" + productId);
            const existCustomerField = document.getElementById("customer_price_" + productId);
            if (existProductField) {
                oldQty = parseInt(existProductField.value) || quantity;
            }

            if (existCustomerField) {
                customerPrice = parseInt(existCustomerField.value) || 0;
            }

            let salePrice = parseInt(salePriceField.val());
            const costPrice = parseInt($("#cost_price_" + productId).val());
            const errorLog = [];

            if (changedField === "price") {
                if (Number.isNaN(salePrice)) {
                    salePriceField.css("border", "2px solid red");
                    alert("Sale price cannot be 0");
                    errorLog.push("Sale price cannot be 0");
                }

                if (salePrice < costPrice) {
                    alert("Sale price cannot be less than cost price");
                }
            }

            if (changedField === "quantity") {
                if (Number.isNaN(quantity) || quantity === 0) {
                    quantityPriceField.css("border", "2px solid red");
                    errorLog.push("Quantity cannot be less than 1");
                }
            }

            if (errorLog.length > 0) {
                //$("#update-sale").prop("disabled", true);
                return;
            }

            quantityPriceField.css("border", "");
            //$("#update-sale").prop("disabled", false);

            let currentRow = salePriceField.closest('tr');
            $('.ui-sortable tr').not(currentRow).find('.net-price, .sale-qty, .customer-price, .item-code').prop('disabled', true);

            $("#update-sale").prop("disabled", true);
            isUpdatingPrice = true;

            $.ajax({
                type: "GET",
                url: updateSalePrice,
                data: {
                    orderId,
                    productId,
                    salePrice,
                    customerPrice,
                    quantity,
                    oldQty,
                    code
                },
                dataType: 'json',
                success: function(response) {
                    updateSalesTotalAmountQuantity(response.invoice_amount);
                    $("#subTotal_" + productId).html(response.invoice_amount.sub_total);
                    $("#quantity_" + productId).html(response.invoice_amount.quantity);

                    $("#update-sale").prop("disabled", false);
                    isUpdatingPrice = false;

                    $('.ui-sortable tr').find('.net-price, .sale-qty, .item-code').prop('disabled', false);
                    syncCustomerFieldsByDeliveryMethod();
                },

                error: function(xhr) {
                    $("#update-sale").prop("disabled", false);
                    isUpdatingPrice = false;

                    $('.ui-sortable tr').find('.net-price, .sale-qty, .item-code').prop('disabled', false);
                    syncCustomerFieldsByDeliveryMethod();

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.quantity) {
                            quantityPriceField.css("border", "2px solid red");
                            quantityPriceField.val(existProductQty);
                            alert(errors.quantity[0]);
                        }
                    }
                }
            });
        }


        function updateSalesTotalAmountQuantity(invoiceAmounts) {
            $("#total_sales_qty").html(invoiceAmounts.total_quantity);
            $("#sub_total_amount").val(invoiceAmounts.total_subtotal);
            $("#total_sales_price").html(invoiceAmounts.total_subtotal);


            const initialStatus = "{{ $order->payment_status }}";
            if (initialStatus == 1) {
                if (invoiceAmounts.total_subtotal > originalSubTotal) {
                    $("#shipping_charge").prop("readonly", false);
                    $("#order_discount").prop("readonly", false);
                    $("#paid").prop("readonly", false);
                } else {
                    $("#shipping_charge").prop("readonly", true);
                    $("#order_discount").prop("readonly", true);

                }
            }
            calculateTaxShippingDiscount();

            if ($("#total_customer_price").length) {
                calculateTotalCustomerPrice();
            }
        }

        const shippingInput = document.getElementById('shipping_charge');
        const orderDiscountInput = document.getElementById('order_discount');
        const paidInput = document.getElementById('paid');

        function handleFocus(e) {
            if (e.target.value === '0') {
                e.target.value = '';
            }
        }

        function handleBlur(e) {
            if (e.target.value.trim() === '') {
                e.target.value = '0';
            }
            calculateTaxShippingDiscount();
        }

        shippingInput.addEventListener('focus', handleFocus);
        shippingInput.addEventListener('blur', handleBlur);
        orderDiscountInput.addEventListener('focus', handleFocus);
        orderDiscountInput.addEventListener('blur', handleBlur);

        function calculateTaxShippingDiscount() {

            const tax_rate = parseFloat($("#taxes_id option:selected").text()) || 0;
            const sale_amount = parseFloat($("#sub_total_amount").val()) || 0;
            const shipping_charge = parseFloat($("#shipping_charge").val()) || 0;
            const order_discount = parseFloat($("#order_discount").val()) || 0;
            const coupon_discount = parseFloat("{{ $order->coupon_discount ?? 0 }}") || 0;

            const delivary_method = "{{ $order->delivary_method ?? '' }}";
            if (delivary_method == 0) {
                $("#customer_shipping_charge").val(shipping_charge);
                if (typeof customerPaidAmount === "function") {
                    customerPaidAmount();
                }
            }

            const initialStatus = "{{ $order->payment_status }}";

            let paid = parseFloat($("#paid").val()) || 0;
            const total_tax = Math.ceil((sale_amount * tax_rate) / 100);
            const grand_total = sale_amount + shipping_charge + total_tax - order_discount - coupon_discount;

            // Check if new total is at least the old paid total
            if (grand_total < originalPaid) {
                alert("New total (" + grand_total + ") cannot be less than the already paid amount (" +
                    originalPaid + ")");
                // Optionally reset the field that caused the drop, but for now we just alert
            }

            // For full paid orders, ensure paid amount matches grand total if prices change
             if (initialStatus == 1 && sale_amount <= originalSubTotal) {
                paid = grand_total;
                $("#paid").val(paid);
            }

            const due = grand_total - paid;

            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);
            $("#tship").html(shipping_charge);
            $("#tds").html(order_discount);
            $("#gtotal").html(grand_total);
            $("#due").val(due);


            if (paid == 0) {
                $("#payment_status").html('<option value="0">Due</option>');
            } else if (paid >= grand_total) {
                $("#payment_status").html('<option value="1">Paid</option>');
            } else {
                $("#payment_status").html('<option value="2">Partial</option>');
            }
        }

        function paidAmount() {
            let paid = parseFloat($('#paid').val()) || 0;
            const total_amount = parseFloat($('#gtotal').html()) || 0;
            let total_due = total_amount - paid;

            if (paid > total_amount) {
                alert('Paid Amount More Than Total Amount');
                total_due = 0;
            }
            $("#due").val(total_due);

            if (paid == 0) $("#payment_status").html('<option value="0">Due</option>');
            else if (paid >= total_amount) $("#payment_status").html('<option value="1">Paid</option>');
            else $("#payment_status").html('<option value="2">Partial</option>');
        }

        function checkPrice(product_id, cost_price, sale_price, new_price, warehouse_id) {
            if (cost_price > new_price) {
                let confirmChange = confirm('Sale price is less than the cost price. Do you want to proceed?');
                if (!confirmChange) {
                    document.getElementById('net_price_' + product_id).value = sale_price;
                    salePriceCheck(product_id, warehouse_id);
                }
            }
        }

        function set_null() {
            //document.getElementById("add_item").value = "";
        }

        function checkValue() {
            var cart_quantity = $('#cart_quantity').val();
            if (cart_quantity == 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }

        function validateUpdateBtn() {
            let hasZero = false;

            document.querySelectorAll(".net-price").forEach(function(input) {
                if (!input.value || parseFloat(input.value) === 0) {
                    hasZero = true;
                }
            });

            document.querySelectorAll(".sale-qty").forEach(function(input) {
                if (!input.value || parseFloat(input.value) === 0) {
                    hasZero = true;
                }
            });

            document.getElementById("update-sale").disabled = hasZero;
        }

        function customerView(customerId) {
            $.ajax({
                url: '{{ URL::route('admin.customers.show', 'customerId') }}',
                type: 'GET',
                data: {
                    id: customerId,
                    hide_edit: 1
                },

            })

                .done(function(data) {
                    $("#customer_details").html(data.html);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function calculateTotalCustomerPrice() {
            let totalCustomerPrice = 0;
            $(".customer-price").each(function() {
                const inputId = $(this).attr('id');
                if (inputId) {
                    const productId = inputId.replace('customer_price_', '');
                    const customerPrice = parseFloat($(this).val()) || 0;
                    const quantity = parseFloat($("#quantity_" + productId).val()) || 0;
                    totalCustomerPrice += customerPrice * quantity;
                }
            });
            $("#total_customer_price").html(Math.round(totalCustomerPrice));

            if ($("#customer_paid").length) {
                customerPaidAmount();
            }
        }

        function customerPaidAmount() {
            let customerPaid = parseFloat($('#customer_paid').val()) || 0;
            const customerTotal = parseFloat($('#total_customer_price').html()) || 0;
            let customerShipping = parseFloat($('#customer_shipping_charge').val()) || 0;
            let customerDiscount = parseFloat($('#reseller_discount').val()) || 0;

            let finalCustomerTotal = customerTotal + customerShipping - customerDiscount;
            let customerDue = finalCustomerTotal - customerPaid;

            if (customerPaid > finalCustomerTotal) {
                alert('Customer Paid Amount More Than Customer Total Amount');
                customerDue = 0;
            }
            $("#customer_due").val(Math.round(customerDue));

            if (customerPaid === 0) {
                $("#customer_payment_status").val(0);
            } else if (customerPaid >= finalCustomerTotal) {
                $("#customer_payment_status").val(1);
            } else {
                $("#customer_payment_status").val(2);
            }
        }

        $(document).ready(function() {
            syncCustomerFieldsByDeliveryMethod();
            $('select[name="delivary_method"]').on('change', function() {
                syncCustomerFieldsByDeliveryMethod();
            });

            if ($("#total_customer_price").length) {
                calculateTotalCustomerPrice();
            }

            startRecordLockHeartbeat(@json($order::class), {{ $order->id }});

            $('#saleForm').on('keydown', function(e) {
                if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && !$(e.target).is('#update-sale')) {
                    e.preventDefault();
                }
            });
        });

        function startRecordLockHeartbeat(lockableType, lockableId) {
            let heartbeatInterval = setInterval(function() {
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

            $(window).on('beforeunload', function() {
                $.ajax({
                    url: '{{ route('admin.record-lock.release') }}',
                    type: 'POST',
                    data: {
                        lockable_type: lockableType,
                        lockable_id: lockableId,
                        _token: '{{ csrf_token() }}'
                    },
                    async: false
                });
                clearInterval(heartbeatInterval);
            });
        }
    </script>
@endpush

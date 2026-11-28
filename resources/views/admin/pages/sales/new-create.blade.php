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
                    <form action="{{ route('admin.sales.new-store') }}" enctype="multipart/form-data" method="post"
                          id="saleForm"
                          onsubmit="if(isUpdatingPrice){event.preventDefault();return false;} this.querySelector('#update-sale').disabled = true;">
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
                                               value="{{ $biller->id }}">
                                        <input type="text" class="form-control" value="{{ $biller->name }}" readonly>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12" style="margin-bottom:90px;">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Customer </label>
                                                    <div class="input-group">
                                                        <span id="replace_customer_section">
                                                            <input type="text" class="form-control" name="name" {{ $headerData ? 'readonly' : '' }}
                                                                   value="{{ $headerData ? $headerData['customerName'] : request()->name }}"
                                                                   id="add_customer" placeholder="Enter Customers Name/Phone " autocomplete="on">

                                                            <input type="hidden" id="customer_id" name="customer_id"
                                                                   value="{{ $headerData ? $headerData['customer_id'] :  request()->customer_id }}">
                                                        </span>
                                                        <input type="hidden" id="getCustomerId" value="">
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
                                                    <label for="warehouse_id">Warehouse</label>
                                                    <select name="warehouse_id"
                                                            id="warehouse_id"
                                                            class="form-control select"
                                                            onchange="show_online_option();"
                                                            {{ $headerData ? 'disabled' : '' }}
                                                            required>

                                                        <option value="">Please Select Warehouse</option>

                                                        @foreach ($warehouses as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{
                                                                    ($headerData && $headerData['warehouse_id'] == $item->id) ||
                                                                    (request()->warehouse_id == $item->id)
                                                                    ? 'selected' : ''
                                                                }}>
                                                                {{ ucfirst($item->name) }}
                                                            </option>
                                                        @endforeach
                                                    </select>


                                                </div>
                                            </div>

                                            <div class="col-md-4 form-group" id="show_web_option">
                                                @if($headerData)
                                                    @if($headerData['wareHouseName'] == 'Online Sales')
                                                        <label>Web</label>
                                                        <select name="web_id" id="web_id" required="required"
                                                                class="form-control pos-input-tip">
                                                            @if ($headerData['webId'] == 1)
                                                                <option value="1">
                                                                    SaversPharma</option>
                                                            @endif
                                                            @if ($headerData['webId'] == 2)
                                                                <option value="2">
                                                                    Eurasia Supplies</option>
                                                            @endif
                                                            @if ($headerData['webId'] == 3)
                                                                <option value="3">
                                                                    Azan Wholesale
                                                                </option>
                                                            @endif
                                                        </select>
                                                    @endif
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable" class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th style="width: 35%">Product (Code - Name)</th>
                                                        <th style="width: 110px">Code</th>
                                                        <th style="width: 100px">L.&nbsp;P.Price</th>
                                                        <th >Unit&nbsp;Price</th>
                                                        <th >L.&nbsp;S.Price</th>
                                                        <th style="width: 120px">Sale Price</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="product-table" class="ui-sortable">
                                                    @php
                                                        $pr = 0;
                                                        $qty = 0;
                                                        $disc = 0;
                                                        $s_total = 0;
                                                        $total_tax = 0;

                                                    @endphp
                                                    @php
                                                        $cart_quantity = 1;
                                                        $totalItem = 0;
                                                        $sl = 0;
                                                    @endphp

                                                    @foreach ($items as $key => $item)
                                                        @php
                                                            $sl++;
                                                        @endphp
                                                        @if (true)
                                                            <tr id="rowId_{{ $item['product_id'] }}">
                                                                <th class="text-center">{{ $sl }} </th>
                                                                <input type="hidden"
                                                                       id="exist_order_{{ $item['product_id'] }}"
                                                                       value="{{ ($item['exist_order_id'] ?? false) ? $item['quantity'] : 0 }}">
                                                                <th onClick="productDetails({{ $item['product_id'] }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{$item['sku']}} - {{ $item['name'] }}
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
                                                                           onKeyup="changeValue({{ $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'code', this)"
                                                                           oninput="changeValue({{ $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'code', this)"
                                                                           onchange="changeValue({{ $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'code', this)">
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ $item['last_cost_price'] }}
                                                                    <input type="hidden"  id="cost_price_{{ $item['product_id'] }}"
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
                                                                           onKeyup="changeValue({{ $headerData['customer_id'] }},{{ $item['product_id'] }}, 'price', this)"
                                                                           oninput="changeValue({{ $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'price', this)"
                                                                           onchange="changeValue({{ $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'quantity', this)"
                                                                           class="form-control net-price" style="width: 120px;">
                                                                </th>
                                                                <th>
                                                                    <input type="number" name="sale_quantity[]"
                                                                           value="{{ $item['quantity'] }}" min="0"
                                                                           id="quantity_{{ $item['product_id'] }}"
                                                                           class="form-control sale-qty " style="width:80px;"
                                                                           onKeyup="changeValue({{  $headerData['customer_id'] }},{{ $item['product_id'] }}, 'quantity', this)"
                                                                           oninput="changeValue({{  $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'quantity', this)"
                                                                           onchange="changeValue({{  $headerData['customer_id'] }}, {{ $item['product_id'] }}, 'quantity', this)">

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
                                                                       onclick="removeRow({{ $headerData['customer_id'] }},{{ $item['product_id'] }})"></i>
                                                                </th>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="6">Total</th>
                                                        <th class="text-right">
                                                        </th>
                                                        <th class="">&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_sales_qty">{{ $invoiceAmounts['quantity'] ?? 0 }}</strong>
                                                            <input type="hidden" name="quantity1" id="sales_total_qty"
                                                                   value="{{ $invoiceAmounts['quantity'] ?? 0 }}">
                                                        </th>
                                                        <th class="text-right">
                                                            <strong id="total_sales_price"> {{ $invoiceAmounts['subTotal'] ?? 0 }}</strong>
                                                            <input type="hidden" name="sub_total_amount"
                                                                   id="sub_total_amount" value="{{ $invoiceAmounts['subTotal'] ?? 0 }}">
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
                                        <input type="number" name="shipping_charge"
                                               class="form-control input-tip " id="shipping_charge"
                                               value="0"
                                               onkeyup="calculateTaxShippingDiscount()"
                                               onfocus="calculateTaxShippingDiscount()" />

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_discount">Order Discount</label>
                                        <input type="number" name="order_discount" id="order_discount"
                                              class="form-control" onkeyup="calculateTaxShippingDiscount()"
                                               onfocus="calculateTaxShippingDiscount()"  value="0" />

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
                                        <input type="number" name="due" id="due" value="{{$invoiceAmounts['subTotal'] ?? 0}}"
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
                                        <input type="submit" id="update-sale" value="Submit" class="btn btn-primary"
                                               style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ $headerData
                                                ? route('admin.add-sale-cash-remove', $headerData['customer_id'])
                                                : '#'
                                            }}"
                                           id="resetCartBtn"
                                           data-route-template="{{ route('admin.add-sale-cash-remove', ':customerId') }}"
                                           class="btn btn-danger {{ $headerData ? '' : 'd-none' }}">
                                            Reset
                                        </a>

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
                                            <span class="totals_val pull-right" id="titems"></span>
                                            <input type="hidden" name="" id="titem"
                                                   value="">
                                        @else
                                            <span class="totals_val pull-right" id="titems">0.00</span>
                                            <input type="hidden" name="" id="titem" value="0">
                                        @endif

                                    </td>
                                    <td>Total <span class="totals_val pull-right" id="total"></span>
                                    </td>
                                    <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span></td>
                                    <td>
                                        Order Tax <span class="totals_val pull-right" id="ttax2">0.00</span>
                                    </td>
                                    <td>Shipping <span class="totals_val pull-right" id="tship">0.00</span></td>
                                    <td>Grand Total
                                        <span class="totals_val pull-right"
                                              id="gtotal">{{ $invoiceAmounts['subTotal'] ?? 0 }}</span>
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
                                <input type="text" name="phone" id="phone" minlength="11" maxlength="11" class="form-control validate"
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
                                <select class="form-control validate select2" name="district" id="district_id"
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
                                <label for="state">Area</label>
                                <span id="ar">
                                    <select class="form-control select2" name="area_id">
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

                </div>
            </div>
        </div>
        {{-- End Show Modal --}}
    </div>
    @include('admin.pages.product.product_details_modal')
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
        $(document).ready(function() {
            $('.select2').select2();

            $('#saleForm').on('keydown', function(e) {
                if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && !$(e.target).is('#update-sale')) {
                    e.preventDefault();
                }
            });
        });

        const removeProductUrl = "{{ route('admin.remove-product-from-cart') }}";
        const updateSearchProductUrl = "{{ route('admin.update-search-product-details-new') }}";
        const updateSalePrice = "{{ route('admin.update-sale-price') }}";
        const searchProductUrl = "{{ route('admin.product.search_product') }}";

        $("#add_item").autocomplete({
            minLength: 2,
            autoFocus: true,
            source: function (request, response) {
                $.ajax({
                    type: "GET",
                    url: searchProductUrl, // your search route
                    data: {term: request.term},
                    dataType: "json",
                    success: response
                });
            },
            select: function (event, ui) {
                const product_id = ui.item.data;
                const isReseller = 0;
                $("#add_item").val('');

                if ($(`#quantity_${product_id}`).length) {
                    alert("This product is already in the cart");
                    $(this).val('');
                    return;
                }

                const customerId = $('#customer_id').val();
                const warehouse_id = $('#warehouse_id').val();
                const reference_no = $('#reference_no').val();
                const web_id = parseInt($('#web_id').val());
                const saleType = 'create';
                const input = $('#add_customer');

                if(warehouse_id == null || warehouse_id === '') {
                    alert("Please select warehouse_id");
                    return;
                } else {
                    if (warehouse_id == 1) {
                        console.log('web_id', web_id);
                        if(isNaN(web_id)) {
                            alert("Please select web");
                            return;
                        }
                    }
                }

                if(customerId == null || customerId === '') {
                    alert("Please select customer");
                    return;
                }

                $("#update-sale").prop("disabled", true);
                isUpdatingPrice = true;

                $.ajax({
                    type: "GET",
                    url: updateSearchProductUrl, // product details route
                    data: {
                        id: product_id,
                        customerId,
                        warehouse_id,
                        web_id,
                        isReseller,
                        sale_quantity: 1,
                        saleType,
                        reference_no
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.quantity <= 0) {
                            alert("Product out of stock!");
                            $("#update-sale").prop("disabled", false);
                            isUpdatingPrice = false;
                            return;
                        }

                        if (response.product.wholesale_price == 0 && isReseller != null) {
                            alert("Please Wholesale price add this product");
                            $("#update-sale").prop("disabled", false);
                            isUpdatingPrice = false;
                            return;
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
                          setTimeout(() => {
                            $(`#net_price_${product.product_id}`).focus().select();
                        }, 50);
                        console.log(response.invoice_amount);
                        updateSalesTotalAmountQuantity(response.invoice_amount);
                        $('#warehouse_id').prop('disabled', true);
                        $('#web_id').prop('disabled', true);
                        input.prop('readonly', true);
                        $('#shipping_charge').val(0);
                        $('#order_discount').val(0);
                        $('#paid').val(0);

                        let template = $('#resetCartBtn').data('route-template');
                        let url = template.replace(':customerId', customerId);

                        $('#resetCartBtn')
                            .attr('href', url)
                            .removeClass('d-none');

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
            focus: function (event, ui) {
                event.preventDefault();
            }
        });

        function addProductRow(product, reseller_id = null) {
            $('.ui-sortable').prepend(renderProductRow(product, reseller_id));
        }

        function renderProductRow(product) {
            let rowCount = $('#product-table tr').length;
            const isResellerId = false;
            let customerId = $("#customer_id").val();
            const salePrice = isResellerId ? product.wholesale_price : product.sale_price;
            const subTotal = isResellerId ? product.wholesale_price : product.sub_total;

            const customerPriceColumn = isResellerId
                ? `<th class="text-center">
                <input type="number" readonly class="form-control" name="customer_price[]"
                id="customer_price_${product.id}" value="${product.customer_price}" width="120px">
              </th>` : "";

            return `
            <tr id="rowId_${product.product_id}">
                <th class="text-center">${rowCount + 1}</th>
                <th onClick="productDetails(${product.product_id})" data-toggle="modal" data-target="#modalDetails">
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
                           onKeyup="changeValue(${customerId}, ${product.product_id}, 'code', this)"
                           oninput="changeValue(${customerId}, ${product.product_id}, 'code', this)"
                           onchange="changeValue(${customerId}, ${product.product_id}, 'code', this)">
                </th>
                <th class="text-center">${product.last_cost_price}</th>
                     <input type="hidden" id="cost_price_${product.product_id}" value="${product.cost_price}">
                </th>
                <th class="text-center">${product.unit_price}</th>
                <th class="text-center">${product.last_selling_price || 0}</th>
                <th class="text-right">
                    <input type="number" id="net_price_${product.product_id}" name="net_price" class="form-control net-price" style="width: 120px"
                    value="${salePrice}"
                    onKeyup="changeValue(${customerId},${product.product_id},'price', this)"
                    oninput="changeValue(${customerId},${product.product_id},'price', this)"
                    onchange="changeValue(${customerId},${product.product_id},'price', this)">
                </th>
                ${customerPriceColumn}
                <th class="text-right">
                    <input type="number" name="sale_quantity" class="form-control sale-qty" style="width: 80px"
                    id="quantity_${product.product_id}" value="${product.quantity}" min="1"
                    max="${product.available_quantity}"
                    onKeyup="changeValue(${customerId},${product.product_id},'quantity', this)"
                    oninput="changeValue(${customerId},${product.product_id},'quantity', this)"
                    onchange="changeValue(${customerId},${product.product_id},'quantity' this)">
                </th>
                <th class="text-right" id="subTotal_${product.product_id}">${subTotal}</th>
                <th style="width: 30px; text-align: center;">
                    <i class="fa fa-trash-o text-danger" style="cursor:pointer;" onclick="removeRow(${customerId}, ${product.product_id})"></i>
                </th>
            </tr>`;
        }

        let debounceTimer;
        let isUpdatingPrice = false;

        function changeValue(customerId, productId, changedField, el) {
            let currentRow = $(el).closest('tr');
            $('#product-table tr')
                .not(currentRow)
                .find('.net-price, .sale-qty, .item-code')
                .prop('disabled', true);
            $("#update-sale").prop("disabled", true);
            isUpdatingPrice = true;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                validateAndUpdate(customerId, productId, changedField, el);

            }, 1000);
        }
        let lastInvalid = false;
        let lastQuantityInvalid = false;

        function validateAndUpdate(customerId, productId, changedField, el) {
            let currentRow = $(el).closest('tr');

            console.log('test 1234', currentRow);

            // Lock other rows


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
                if (Number.isNaN(salePrice) || salePrice === 0) {
                    salePriceField.css("border", "2px solid red");
                    errorLog.push("Sale price cannot be 0");
                }

                if (salePrice < costPrice) {
                    //alert("Sale price cannot be less than cost price");
                }
            }

            if (changedField === "quantity") {
                if (Number.isNaN(quantity) || quantity === 0) {
                    quantityPriceField.css("border", "2px solid red");
                    errorLog.push("Quantity cannot be less than 1");
                }
            }

            if (errorLog.length > 0) {
                $("#update-sale").prop("disabled", true);
                return;
            }

            $("#update-sale").prop("disabled", true);
            isUpdatingPrice = true;

            $.ajax({
                type: "GET",
                url: updateSalePrice,
                data: {
                    customerId,
                    orderId: null,
                    productId,
                    salePrice,
                    customerPrice,
                    quantity,
                    oldQty,
                    code
                },
                dataType: 'json',
                success: function (response) {
                    updateSalesTotalAmountQuantity(response.invoice_amount);
                    $("#subTotal_" + productId).html(response.invoice_amount.sub_total);
                    $("#quantity_" + productId).html(response.invoice_amount.quantity);
                    $("#due").val(response.invoice_amount.due);
                    $('#shipping_charge').val(0);
                    $('#order_discount').val(0);
                    $('#paid').val(0);
                    if (!Number.isNaN(salePrice) && salePrice > 0) {
                        salePriceField.css("border", "");
                    }
                    if (!Number.isNaN(quantity) && quantity > 0) {
                        quantityPriceField.css("border", "");
                    }

                    $("#update-sale").prop("disabled", false);
                    isUpdatingPrice = false;

                    $('#product-table tr')
                        .find('.net-price, .sale-qty, .item-code')
                        .prop('disabled', false);
                },

                error: function (xhr) {
                    $("#update-sale").prop("disabled", false);
                    isUpdatingPrice = false;
                    $('#product-table tr')
                        .find('.net-price, .sale-qty, .item-code')
                        .prop('disabled', false);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.quantity) {
                            quantityPriceField.css("border", "2px solid red");
                            quantityPriceField.val(existProductQty);
                            alert(errors.quantity[0]);
                            $("#update-sale").prop("disabled", true);
                            isUpdatingPrice = true;
                        }
                    }
                }
            });
        }

        function removeRow(customerId, productId) {
            if (!confirm("Are you sure you want to remove this product?")) return;
            $.ajax({
                type: "GET",
                url: removeProductUrl,
                data: {
                    customerId: customerId,
                    productId: productId,
                    type: 'create'
                },
                success: function (response) {
                    $(`#rowId_${productId}`).remove();

                    $("#total_sales_qty").html(response.invoice_amount.total_quantity);
                    $("#sub_total_amount").val(response.invoice_amount.total_subtotal);
                    $("#total_sales_price").html(response.invoice_amount.total_subtotal);
                    $("#due").val(response.invoice_amount.due);
                    $("#gtotal").html(response.invoice_amount.grand_total);
                    $('#shipping_charge').val(0);
                    $('#order_discount').val(0);
                    $('#paid').val(0);
                    validateUpdateBtn();

                },
                error: function (xhr, status, error) {
                    console.error("Error removing product:", error);
                    alert("An error occurred while removing the product.");
                }
            });
        }


        function updateSalesTotalAmountQuantity(invoiceAmounts) {
            const paidInput = document.getElementById('paid');
            const due  = invoiceAmounts.grand_total - paidInput.val;
            $("#total_sales_qty").html(invoiceAmounts.total_quantity);
            $("#sub_total_amount").val(invoiceAmounts.total_subtotal);
            $("#total_sales_price").html(invoiceAmounts.total_subtotal);
            $("#gtotal").html(invoiceAmounts.grand_total);
            $("#due").val(invoiceAmounts.due);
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
                        var unit_price = result.unit_price;
                        var discount_price = (quantity * unit_price) - (sale_price * quantity);
                        var total_product_price = sale_price * quantity;
                        var sub_total = total_product_price;
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        sales_get_total_amount_quantity();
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
                    $("#total_sales_price").html(result.sale_amount);
                    $("#sub_total_amount").val(result.sale_amount);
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


        function grandTotal() {
            var shipping_charge = $("#shipping_charge").val() ? $("#shipping_charge").val() : 0;
            var order_discount = $("#order_discount").val() ? $("#order_discount").val() : 0;
            var tax_value = $("#tax_value").val() ? $("#tax_value").val() : 0;
            var sub_total_amount = $('#sub_total_amount').val();
            var grand_total = (parseInt(sub_total_amount) + parseInt(shipping_charge) + parseInt(tax_value)) - parseInt(
                order_discount);
            $("#gtotal").html(grand_total);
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
            alert('tet');
            var customerId = $("#customer_id").children("option:selected").val();
            $("#getCustomerId").val(customerId);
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
                    $("#UpdateCustomerFormModal .select2").select2();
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
                    var ht = `<select class="form-control select2" name="area_id" id="area_id" >`;
                    ht += `<option value="">Select Area</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar').hide();
                    $('#area').html(ht);
                    $('#area .select2').select2();

                }
            });
        }

        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control select2" name="area_id" id="edit_area_id" required>
                    <option value="">Select Area</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);
                    $('#area_modal .select2').select2();

                }
            });
        }

        function paid_null() {
            var paid_amount = $("#paid").val();
            if(paid_amount=='' || paid_amount==0){
                document.getElementById("paid").value = "";
            }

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

        function saveCustomer() {
            var name = $('#name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var password = $('#password').val();
            var address = $('#address').val();
            var district_id = $('#district_id').val();
            var area_id = $('#area_id').val();
            var zip = $('#postal').val();

            // Clear previous errors
            $('.ajax-error').remove();
            $('.form-control').removeClass('is-invalid');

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
                    $('#modalCustomerADD').modal('hide');
                    $('#customer_section').html('');
                    $('#replace_customer_section').html(response.html);

                    $('#name, #email, #phone, #password, #address, #district_id, #area_id, #postal').val('');
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            let field = $('#' + key);
                            if (key === 'district_id') {
                                field = $('#district_id');
                            }
                            field.addClass('is-invalid');
                            field.after('<div class="ajax-error text-danger" style="font-size: 12px; font-weight: bold;">' + value[0] + '</div>');
                        });
                    }
                }
            });
        }

        function updateCustomer() {
            var name = $('#edit_name').val();
            var email = $('#edit_email').val();
            var phone = $('#edit_phone').val();
            var password = $('#edit_password').val();
            var address = $('#edit_address').val();
            var district_id = $('#edit_district_id').val();
            var area_id = $('#edit_area_id').val();
            var zip = $('#edit_postal').val();
            var customer_id = $('#getCustomerId').val();

            // Clear previous errors
            $('.ajax-error').remove();
            $('.form-control').removeClass('is-invalid');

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
                    $('#modalCustomerEdit').modal('hide');
                    $('#customer_section').html('');
                    $('#replace_customer_section').html(response.html);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            let field = $('#edit_' + key);
                            if (key === 'district_id') {
                                field = $('#edit_district_id');
                            }
                            field.addClass('is-invalid');
                            field.after('<div class="ajax-error text-danger" style="font-size: 12px; font-weight: bold;">' + value[0] + '</div>');
                        });
                    }
                }
            });
        }

        function show_online_option() {
            var warehouse_id = $('#warehouse_id').val();
            let referenceNo = $('#reference_no').val();
            if (warehouse_id == 3) {
                if(!(referenceNo)) {
                    alert("Please enter a reference no");
                    return false;
                }
            }
            var we_option_html = `<label for="warehouse_id">Warehouse *</label> <select name="web_id" id="web_id" required
                                                class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option value="1">SaversPharma</option>
                                                    <option value="2">Eurasia Supplies</option>
                                                    <option value="3">Azan Wholesale (API)</option>
                                            </select>`;
            if (warehouse_id == 1) {
                $('#show_web_option').html(we_option_html);
            } else {
                $('#show_web_option').html('');
            }
        }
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
                    url: '{{ URL::route('admin.search-customer') }}',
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
            select: function(event, ui) {
                let customerId = ui.item.data;
                $("#customer_id").val(customerId);
            }
        });

        function checkValue() {
            if ($('#product-table tr').length < 1) {
                alert("Please add at least one product.");
                return false;
            }
        }

    </script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Add Purchase
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Purchase</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Purchase </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.purchase.store') }}" name="purchaseForm" enctype="multipart/form-data"
                        method="post" onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="purchase_date">Date</label>
                                        <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="purchase_date" data-bv-field="purchase_date"
                                            required>
                                        @error('purchase_date')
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
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <select name="warehouse_id" id="warehouse_id" required="required"
                                                        class="form-control select">
                                                  <option value="2" selected>Azan Wholesale</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Suppliers </label>
                                                    <div class="input-group">
                                                        <span id="replace_supplier_section"></span>
                                                        <span id="supplier_section">
                                                            <select name="supplier_id" id="supplier_id"
                                                                onchange="getSupplier();" class="form-control select"
                                                                required>
                                                                @if ($headerInfo && isset($headerInfo['supplier_id']))
                                                                    @php
                                                                        $supplier_id = $headerInfo['supplier_id'];
                                                                    @endphp

                                                                    @foreach ($suppliers as $item)
                                                                        @if ($supplier_id == $item->id)
                                                                            <option value="{{ $supplier_id }}">
                                                                                {{ $item->name }} - {{ $item->phone }}
                                                                            </option>
                                                                        @endif
                                                                    @endforeach
                                                                @else
                                                                    <option value="">Select Supplier
                                                                    </option>
                                                                    @foreach ($suppliers as $item)
                                                                        <option value="{{ $item->id }}">
                                                                            {{ $item->name }} - {{ $item->phone }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </span>
                                                        <input type="hidden" id="getSupplierId" value="">
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 8px; border-left: 0;">
                                                            <a href="" id="add-supplier" class="external"
                                                                data-toggle="modal" data-target="#modalSupplierEdit"
                                                                tabindex="-1">
                                                                <i class="fa fa-pencil" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#" onClick="" class="external"
                                                                data-toggle="modal" data-target="#supplierModalView"
                                                                tabindex="-1">
                                                                <i class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                        <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                            <a href="" id="add-supplier" class="external"
                                                                data-toggle="modal" data-target="#addSupllierModalForm"
                                                                tabindex="-1"> <i class="fa fa-plus-circle"
                                                                    id="addIcon" style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                    </div>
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
                                                <input type="text" name="add_item" value=""
                                                    onchange="set_null();" onclick="set_null();"
                                                    class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                    placeholder="Please add products to Purchase list" autocomplete="on">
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
                                            @php
                                                $showBatchExp = collect($cartItems ?? [])->contains(function ($item) {
                                                    return ($item['product_type'] ?? null) == 4;
                                                });
                                            @endphp
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>

                                                        <th style="width: 50%">Product (Code - Name)</th>
                                                        <th class="batch-exp-col" style="{{ $showBatchExp ? '' : 'display:none;' }}">Batch No</th>
                                                        <th class="batch-exp-col" style="{{ $showBatchExp ? '' : 'display:none;' }}">Exp Date</th>
                                                        <th style="width: 100px">Unit&nbsp;Price</th>
                                                        <th>Purchase Price</th>
                                                        <th>Quantity</th>
                                                        <th>Linetotal (<span class="currency">BDT</span>) </th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php

                                                        $pr = 0;
                                                        $qty = 0;
                                                    @endphp
                                                    @if (!empty($cartItems))
                                                        @php
                                                            $cart_quantity = 1;
                                                        @endphp

                                                        @foreach ($cartItems as $key => $value)
                                                            @php
                                                                $product_name = $value['name'];
                                                                $product_exp_date = $value['product_exp_date'];
                                                                $product_sku = $value['sku'];
                                                                $product_price = $value['ave_cost_price'];
                                                                $product_id = $value['product_id'];
                                                                $quantity = $value['quantity'];
                                                                $purchase_price = $value['price'];
                                                                $prchase_total_price = $value['price'] * $value['quantity'];
                                                                $pr += $prchase_total_price;
                                                                $qty += $value['quantity'];
                                                            @endphp
                                                            <tr>
                                                                <td class="text-center">
                                                                    {{ $loop->iteration }}</td>

                                                                <th onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </th>
                                                                @if (($value['product_type'] ?? null) == 4)
                                                                        <th class="batch-exp-col" style="{{ $showBatchExp ? '' : 'display:none;' }}">
                                                                            <input type="text" name="batch_no[]"
                                                                                id="batch_no_{{ $product_id }}"
                                                                                value="{{ $value['batch_no'] ?? '' }}"
                                                                                placeholder="Batch No"
                                                                                onkeyup="updatePurchaseItem({{ $product_id }}, 'batch_no', this)"
                                                                            onchange="updatePurchaseItem({{ $product_id }}, 'batch_no', this)"
                                                                            class="purchase-batch form-control">
                                                                    </th>
                                                                        <th class="batch-exp-col" style="{{ $showBatchExp ? '' : 'display:none;' }}">
                                                                            <input type="date" name="exp_date[]"
                                                                                id="exp_date_{{ $product_id }}"
                                                                                value="{{ $value['exp_date'] ?? '' }}"
                                                                                onchange="updatePurchaseItem({{ $product_id }}, 'exp_date', this)"
                                                                                class="purchase-expiry form-control">
                                                                        </th>
                                                                @else
                                                                        <th class="batch-exp-col" style="{{ $showBatchExp ? '' : 'display:none;' }}"></th>
                                                                        <th class="batch-exp-col" style="{{ $showBatchExp ? '' : 'display:none;' }}"></th>
                                                                @endif
                                                                <th class="text-center">
                                                                    {{ $product_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                        value="{{ $product_price }}">
                                                                </th>
                                                                <th>
                                                                    <input type="number"
                                                                        id="net_price_{{ $product_id }}"
                                                                        name="net_price[]" value="{{ $purchase_price }}"
                                                                        onKeyup="updatePurchaseItem({{ $product_id }}, 'price', this)"
                                                                        oninput="updatePurchaseItem({{ $product_id }}, 'price', this)"
                                                                        onchange="updatePurchaseItem({{ $product_id }}, 'price', this)"
                                                                         class="purchase-price form-control">
                                                                  </th>
                                                                  <th>
                                                                      <input type="number" name="quantity"
                                                                          value="{{ $quantity }}" min="0"
                                                                          onKeyup="updatePurchaseItem({{ $product_id }}, 'quantity', this)"
                                                                          oninput="updatePurchaseItem({{ $product_id }}, 'quantity', this)"
                                                                          onchange="updatePurchaseItem({{ $product_id }}, 'quantity', this)"
                                                                          id="quantity_{{ $product_id }}"
                                                                         class="purchase-qty form-control">
                                                                </th>
                                                                <th class="text-right" id="subTotal_{{ $product_id }}">
                                                                    {{ $prchase_total_price }}
                                                                    <input type="hidden" name="sub_total"
                                                                        value="{{ $prchase_total_price }}">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        onclick="delete_purech_items({{ $product_id }})"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php

                                                            $pr = 0;
                                                            $qty = 0;
                                                        @endphp
                                                    @endif

                                                </tbody>
                                                <tfoot>

                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="{{ $showBatchExp ? 6 : 4 }}">SubTotal</th>

                                                        <th class="text-left">&nbsp;&nbsp;&nbsp;
                                                            <strong class="text-left" id="total_purchase_qty">
                                                                {{ $qty }} &nbsp; </strong>
                                                            <input type="hidden" id="purchase_total_qty"
                                                                name="purchase_total_qty" value="{{ $qty }}">
                                                        </th>
                                                        <th class="text-right">
                                                            <strong id="total_purchase_price"> {{ $pr }}
                                                            </strong>
                                                            <input type="hidden" id="purchase_total_amount"
                                                                name="purchase_total_amount" value="{{ $pr }}">
                                                        </th>
                                                        <th class="text-center">
                                                            {{-- <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i> --}}

                                                        </th>
                                                    </tr>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="{{ $showBatchExp ? 6 : 4 }}">Discount</th>


                                                        <th colspan="2" class="text-right">

                                                            <input class="form-control  text-right" id="discount_amount"
                                                                onkeyup="calculateDiscount()" name="discount_amount"
                                                                value="{{ old('discount_amount', 0) }}">
                                                        </th>
                                                        <th class="text-center">
                                                            {{-- <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i> --}}

                                                        </th>
                                                    </tr>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="{{ $showBatchExp ? 6 : 4 }}">Grand Total</th>

                                                        {{-- <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_purchase_qty"> {{ $qty }} </strong>
                                                            <input type="hidden" id="purchase_total_qty"
                                                                name="purchase_total_qty" value="{{ $qty }}">
                                                        </th> --}}
                                                        <th colspan="2" class="text-right">
                                                            <strong id="net_total_amount_show"> {{ $pr }}
                                                            </strong>
                                                            <input type="hidden" id="net_total_amount"
                                                                name="net_total_amount" value="{{ $pr }}">
                                                        </th>
                                                        <th class="text-center">
                                                            {{-- <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i> --}}

                                                        </th>
                                                    </tr>

                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="status">Purchase Status</label>

                                        <select name="status" required="required" class="form-control">
                                            <option value="3">Completed</option>
                                            <option value="1">Pending</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control" required>
                                            <option value="0">Due</option>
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

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid" id="paid" value="0"
                                            onclick="paid_null();" class="form-control" onKeyup="paidAmount()">

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="text" name="due" id="due" value="{{ $pr }}"
                                            class="form-control" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="due_date">Due Date</label>
                                        <input type="date" name="due_date" id="due_date" value="0"
                                            class="form-control">

                                    </div>
                                </div>
                                <div class="clearfix"></div>

                                <input type="hidden" name="total_items" value="" id="total_items"
                                    required="required" data-bv-field="total_items">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="note">Payment Gateway</label>
                                        <div>
                                            <select name="payment_gateway" id="payment_gateway" class="form-control"
                                                onChange="paymentGateway('payment_gateway','transation_id')" required>
                                                <option value=""> == Select One ==</option>
                                                <option value="cash">Cash</option>
                                                <option value="check">Check</option>
                                                <option value="bkash">Bkash</option>
                                                <option value="nagad">Nagad</option>
                                                <option value="rocket">Rocket</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for=""> &nbsp; &nbsp; &nbsp;</label>
                                    <span id="transation_id">
                                    </span>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term</label>
                                        <input type="text" name="payment_term" value=""
                                            class="form-control tip">

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="note">Purchase Note</label>
                                        <textarea name="note" cols="5" rows="5" class="form-control" id="note" dir="ltr"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="fprom-group">
                                    <input type="submit" value="Submit" class="btn btn-primary"
                                        style="padding: 6px 15px; margin:15px 0;">
                                    <a href="{{ route('admin.purchase.add-cache-remove') }}"
                                        class="btn btn-danger">Reset</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Start Insert Modal --}}
        <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add SUpplier</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>
                    {{-- <form action="{{ route('admin.supplier.store_from_purchase') }}" method="POST" enctype="multipart/form-data">
                        @csrf --}}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="company">Company</label>
                                    <input type="text" id="company" name="company" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control validate"
                                        required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control validate"
                                        required>
                                    <span id="email_error"></span>
                                    @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control validate"
                                        required>
                                    <span id="phone_error"></span>
                                    @error('phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
                                    <input type="text" name="vat" id="vat" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="gst">GST Number</label>
                                    <input type="text" name="gst" id="gst" class="form-control validate">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="address">Addres</label>
                                    <input type="text" name="address" id="address" class="form-control validate"
                                        required>
                                    @error('address')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="city">City</label>
                                    <input type="text" name="city" id="city" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="state">State</label>
                                    <input type="text" name="state" id="state" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
                                    <input type="text" name="postal" id="postal" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="country">Country</label>
                                    <input type="text" name="country" id="country" class="form-control validate">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer ">
                        <button class="btn btn-primary" onclick="saveSupplier()">Add Supplier</button>
                    </div>
                    {{-- </form> --}}
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}
        {{-- Start Edit Modal --}}
        <div class="modal fade" id="modalSupplierEdit">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Update Supplier Information</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input
                            fields.</p>
                    </div>

                    {{-- Start Update Modal --}}
                    <div id="UpdateSupplierFormModal"> </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary" onclick="updateSupplier()">Update</button>
                    </div>
                    {{-- End Update Modal --}}

                </div>
            </div>
        </div>
        {{-- End Edit Modal --}}
        {{-- Start Show Modal --}}
        <div class="modal fade" id="supplierModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <span id="supplier_details_content"></span>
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
    @include('admin.pages.product.product_details_modal')
@endsection
@push('scripts')
    <script>
        const updatePurchaseCartItemUrl = "{{ route('admin.update_purchase_cart_item') }}";
        let purchaseDebounceTimer;

        function updatePurchaseItem(productId, changedField, el) {
            let currentRow = $(el).closest('tr');
            $('#slTable tbody tr')
                .not(currentRow)
                .find('.purchase-price, .purchase-qty')
                .prop('disabled', true);
            clearTimeout(purchaseDebounceTimer);
            purchaseDebounceTimer = setTimeout(function () {
                validateAndUpdatePurchaseItem(productId, changedField, el);
            }, 800);
        }

        function validateAndUpdatePurchaseItem(productId, changedField, el) {
            var price = parseFloat($("#net_price_" + productId).val());
            var quantity = parseInt($("#quantity_" + productId).val());
            var supplier_id = $('#supplier_id').val();
            var batch_no = $("#batch_no_" + productId).val();
            var exp_date = $("#exp_date_" + productId).val();

            if (isNaN(price) || price <= 0) {
                $("#net_price_" + productId).css("border", "2px solid red");
                return;
            }
            if (isNaN(quantity) || quantity <= 0) {
                $("#quantity_" + productId).css("border", "2px solid red");
                return;
            }
            $("#net_price_" + productId).css("border", "");
            $("#quantity_" + productId).css("border", "");

            $.ajax({
                type: "GET",
                url: updatePurchaseCartItemUrl,
                data: {
                    supplier_id: supplier_id,
                    product_id: productId,
                    purchase_price: price,
                    quantity: quantity,
                    batch_no: batch_no,
                    exp_date: exp_date
                },
                dataType: 'json',
                success: function (response) {
                    $("#subTotal_" + productId).html(response.sub_total);
                    updatePurchaseTotals(response.invoice_amount);
                    calculateDiscount();
                },
                complete: function () {
                    $('.purchase-price, .purchase-qty').prop('disabled', false);
                }
            });
        }

        function updatePurchaseTotals(invoice) {
            $("#total_purchase_qty").html(invoice.total_quantity);
            $("#total_purchase_price").html(invoice.total_amount);
            $("#purchase_total_qty").val(invoice.total_quantity);
            $("#purchase_total_amount").val(invoice.total_amount);
            $("#net_total_amount_show").html(invoice.total_amount);
            $("#net_total_amount").val(invoice.total_amount);
            $("#due").val(invoice.total_amount);
        }

        $("#supplier_id").select2();

        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var supplier_id = $('#supplier_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Warehouse');

                } else if (supplier_id == '') {

                    alert('Please Select Supplier');
                } else {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_product_for_purchase') }}',
                        data: {
                            term: request.term,
                            without_medicine: 1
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
            focus: function(event, ui) {
                event.preventDefault();
            },
            close: function(event, ui) {},
            select: function(event, ui) {
                var product_id = ui.item.data;
                if ($('#checkDuplicate_' + product_id).length) {
                    alert("This product is already in the cart");
                    $("#add_item").val('');
                    return;
                }
                var warehouse_id = $('#warehouse_id').val();
                var supplier_id = $('#supplier_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase_product_details') }}',
                    data: {
                        product_id: product_id,
                        warehouse_id: warehouse_id,
                        sale_quantity: 1,
                        supplier_id: supplier_id,
                        type: 1
                    },
                    success: function(response) {
                        // alert(response);
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {
                            $('#cart_quantity').val(1);
                            var price = response.cost_price;
                            var quantity = 1;
                            var sub_total = price * quantity;

                            var ckdup = $('#checkDuplicate_' + response.id + '').val();
                            // alert(ckdup);
                            if (ckdup) {
                                alert("This product is already in the cart");
                                $("#add_item").val('');
                                return;
                            } else {
                                var batchExpCells = (response.product_type == 4) ? `
                                    <th class="batch-exp-col">
                                        <input type="text" name="batch_no[]" id="batch_no_${response.id}"
                                        onkeyup="updatePurchaseItem(${response.id}, 'batch_no', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'batch_no', this)"
                                        class="purchase-batch form-control" placeholder="Batch No">
                                    </th>
                                    <th class="batch-exp-col">
                                        <input type="date" name="exp_date[]" id="exp_date_${response.id}"
                                        onchange="updatePurchaseItem(${response.id}, 'exp_date', this)"
                                        class="purchase-expiry form-control">
                                    </th>` : `
                                    <th class="batch-exp-col"></th>
                                    <th class="batch-exp-col"></th>`;
                                $('.ui-sortable').prepend(`<tr>
                                    <td class="text-center">${response.last_sl+1}</td>
                                    <th onClick="productDetails(${response.id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="product_id" id="checkDuplicate_${response.id}" value="${response.id}">
                                    </th>
                                    ${batchExpCells}
                                    <th class="text-center">${price}</th>
                                    <th class="text-right">
                                        <input type="number" id="net_price_${response.id}" name="net_price"
                                        onKeyup="updatePurchaseItem(${response.id}, 'price', this)"
                                        oninput="updatePurchaseItem(${response.id}, 'price', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'price', this)" value="${price}" class="purchase-price form-control">
                                    </th>
                                    <th class="text-right">
                                        <input type="number" name="quantity" value="1" min="0"
                                        onKeyup="updatePurchaseItem(${response.id}, 'quantity', this)"
                                        oninput="updatePurchaseItem(${response.id}, 'quantity', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'quantity', this)" id="quantity_${response.id}" class="purchase-qty form-control">
                                    </th>
                                    <th class="text-right" id="subTotal_${response.id}">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="delete_purech_items(${response.id})"></i>
                                    </th>
                                </tr>`);
                                syncBatchExpColumns();
                            }
                        }
                        get_cart_total_amount_quantity();
                        calculateDiscount()
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function get_cart_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.get_total_amount_quantity') }}',
                data: {

                },
                success: function(result) {

                    // alert(result.amount);
                    $("#total_purchase_qty").html(result.quantity);
                    $("#total_purchase_price").html(result.amount);

                    $("#purchase_total_qty").val(result.quantity);
                    $("#purchase_total_amount").val(result.amount);

                    $("#due").val(result.amount);
                    calculateDiscount()


                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
            // calculateDiscount()
        }

        function paidAmount() {
            var paid = parseInt($('#paid').val());
            if ($('#paid').val().length === 0) {
                paid = 0;
            }
            var total_amount = parseInt($('#net_total_amount').val());
            var total_due = parseInt(total_amount - paid);

            if (paid > total_amount) {
                alert('Paid Amount More Than Total Amount');
                $('#paid').val(0);
                paid = 0;
                total_due = total_amount;
            }

            $("#due").val(total_due);

            if (paid == 0) {
                $("#payment_status").html(`<option value="0">Due</option>`);
            } else if (total_due == 0) {
                $("#payment_status").html(`<option value="1">Paid</option>`);
            } else if (paid >= total_amount) {
                $("#payment_status").html(`<option value="1">Paid</option>`);
            } else {
                $("#payment_status").html(`<option value="2">Partial</option>`);
            }
        }

        function count_purchase_total(id) {
            setTimeout(() => {
                var purchase_price = $("#net_price_" + id + "").val();
                var quantity = $("#quantity_" + id + "").val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase_product_details') }}',
                    data: {
                        product_id: id,
                        sale_quantity: quantity,
                        purchase_price: purchase_price,
                        type: 2
                    },
                    success: function(result) {
                        var total_product_price = purchase_price * quantity;
                        //$("#net_price_" + id + "").val(purchase_price);
                        $("#subTotal_" + id + "").html(total_product_price);

                        get_cart_total_amount_quantity();
                        setTimeout(() => {
                            calculateDiscount()
                        }, 300);
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 1000);

        }

        function checkValue() {
            var cart_quantity = $('#purchase_total_qty').val();
            if (cart_quantity == 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }

        function delete_purech_items(id) {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase_cart_product_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_product_price = 0;
                    $.each(response, function(key, value) {

                        var sub_total = value.price * value.quantity;
                        var batchExpCells = (value.product_type == 4) ? `
                            <th class="batch-exp-col">
                                <input type="text" name="batch_no[]" id="batch_no_${value.product_id}" value="${value.batch_no ?? ''}" class="purchase-batch form-control" placeholder="Batch No"
                                onkeyup="updatePurchaseItem(${value.product_id}, 'batch_no', this)"
                                onchange="updatePurchaseItem(${value.product_id}, 'batch_no', this)">
                            </th>
                            <th class="batch-exp-col">
                                <input type="date" name="exp_date[]" id="exp_date_${value.product_id}" value="${value.exp_date ?? ''}" class="purchase-expiry form-control"
                                onchange="updatePurchaseItem(${value.product_id}, 'exp_date', this)">
                            </th>` : `
                            <th class="batch-exp-col"></th>
                            <th class="batch-exp-col"></th>`;
                        $('.ui-sortable').prepend(`<tr>
                            <td class="text-center">${key+1}</td>
							<th onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                ${value.sku} - ${value.name}
                                <input type="hidden" name="product_id" id="checkDuplicate_${value.product_id}" value="${value.product_id}">
                            </th>
							${batchExpCells}
							<th class="text-center">${value.ave_cost_price}</th>
							<th class="text-right">
                                <input type="number" id="net_price_${value.product_id}" name="net_price" value="${value.price}" class="purchase-price form-control"
                                onKeyup="updatePurchaseItem(${value.product_id}, 'price', this)"
                                oninput="updatePurchaseItem(${value.product_id}, 'price', this)"
                                onchange="updatePurchaseItem(${value.product_id}, 'price', this)">
                            </th>
							<th class="text-right">
                                <input type="number" name="quantity" value="${value.quantity}" min="0" id="quantity_${value.product_id}" class="purchase-qty form-control"
                                onKeyup="updatePurchaseItem(${value.product_id}, 'quantity', this)"
                                oninput="updatePurchaseItem(${value.product_id}, 'quantity', this)"
                                onchange="updatePurchaseItem(${value.product_id}, 'quantity', this)">
                            </th>

							<th  class="text-right" id="subTotal_${value.product_id}">${sub_total}</th>
							<th style="width: 30px !important; text-align: center;">
								<i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="delete_purech_items(${value.product_id})"></i>
							</th>
                        </tr>`);

                        total_qty = total_qty + parseInt(value.quantity);
                        total_product_price = total_product_price + (parseFloat(value.price) * parseInt(value.quantity));

                    });
                    syncBatchExpColumns();
                    $("#total_purchase_qty").html(total_qty);
                    $("#total_purchase_price").html(total_product_price);

                    get_cart_total_amount_quantity();
                    calculateDiscount()
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function syncBatchExpColumns() {
            var hasMedicine = $('.ui-sortable .purchase-batch, .ui-sortable .purchase-expiry').length > 0;
            $('.batch-exp-col').toggle(hasMedicine);
            $('#tfoot tr th:first-child').attr('colspan', hasMedicine ? 6 : 4);
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        function paid_null() {
            document.getElementById("paid").value = "";
        }

        function paymentGateway(payment_gateway, transation_id) {
            var payment_gateway = $('#' + payment_gateway + '').val();
            if (payment_gateway == 'cash') {

                var ht =
                    `<input type=text name=transaction_id class="form-control" placeholder="Enter Check No">`;
                $('#' + transation_id + '').html(ht);
                $('#' + transation_id + '').hide();

            } else if (payment_gateway == 'check') {

                var ht =
                    `<input type=text name=transaction_id class="form-control" placeholder="Enter Check No" required>`;
                $('#' + transation_id + '').show();
                $('#' + transation_id + '').html(ht);

            } else {
                var ht =
                    `<input type=text name=transaction_id class="form-control" placeholder="Enter Transaction ID" required>`;
                $('#' + transation_id + '').show();
                $('#' + transation_id + '').html(ht);
            }
        }

        $("#email").keyup(function() {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.supplier_email') }}",
                data: {
                    table_name: 'suppliers',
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
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.supplier_email') }}",
                data: {
                    table_name: 'suppliers',
                    colum_name: 'phone',
                    colum_value: email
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

        function saveSupplier() {
            // $('#saleCuatomerForm').submit();
            var company = $('#company').val();
            var name = $('#name').val();
            var vat = $('#vat').val();
            var gst = $('#gst').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            var city = $('#city').val();
            var state = $('#state').val();
            var postal = $('#postal').val();
            var country = $('#country').val();
            $.ajax({
                type: "get",
                url: "{{ route('admin.supplier.store_from_purchase') }}",
                data: {
                    company,
                    name,
                    vat,
                    gst,
                    email,
                    phone,
                    address,
                    city,
                    state,
                    postal,
                    country,
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.html);
                    $('#addSupllierModalForm').modal('hide');
                    $('#supplier_section').html('');
                    $('#replace_supplier_section').html(response.html);

                    document.getElementById('company').value = '';
                    document.getElementById('name').value = '';
                    document.getElementById('vat').value = '';
                    document.getElementById('gst').value = '';
                    document.getElementById('email').value = '';
                    document.getElementById('phone').value = '';
                    document.getElementById('address').value = '';
                    document.getElementById('city').value = '';
                    document.getElementById('state').value = '';
                    document.getElementById('postal').value = '';
                    document.getElementById('country').value = '';
                }
            });
        }

        function getSupplier() {
            var supplierId = $("#supplier_id").children("option:selected").val();
            $("#getSupplierId").val(supplierId);
            // alert(customerId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.edit_store_from_purchase', 'supplierId') }}',
                    type: 'GET',
                    data: {
                        id: supplierId
                    },

                })

                .done(function(data) {

                    $("#UpdateSupplierFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

            $.ajax({
                    url: '{{ URL::route('admin.suppliers.show', 'supplierId') }}',
                    type: 'GET',
                    data: {
                        id: supplierId,

                    },

                })

                .done(function(data) {

                    $("#supplier_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function updateSupplier() {
            // $('#saleCuatomerForm').submit();
            var company = $('#edit_company').val();
            var name = $('#edit_name').val();
            var vat = $('#edit_vat').val();
            var gst = $('#edit_gst').val();
            var email = $('#edit_email').val();
            var phone = $('#edit_phone').val();
            var address = $('#edit_address').val();
            var city = $('#edit_city').val();
            var state = $('#edit_state').val();
            var postal = $('#edit_postal').val();
            var country = $('#edit_country').val();
            var supplier_id = $('#getSupplierId').val();
            $.ajax({
                type: "POST",
                url: "{{ route('admin.purchase.update_store_from_purchase') }}",
                data: {
                    id: supplier_id,
                    company: company,
                    name: name,
                    vat: vat,
                    gst: gst,
                    email: email,
                    phone: phone,
                    address: address,
                    city: city,
                    state: state,
                    postal: postal,
                    country: country,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(response) {
                    console.log(response.html);
                    $('#modalSupplierEdit').modal('hide');
                    $('#supplier_section').html('');
                    $('#replace_supplier_section').html(response.html);
                }
            });
        }
        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });

        function calculateDiscount() {

            var purchase_total_amount = $("#purchase_total_amount").val();

            var discount_amount = $("#discount_amount").val() ?? 0;

            if (parseFloat(discount_amount) > parseFloat(purchase_total_amount)) {
                alert('Discount amount cannot be greater than total amount');
                $("#discount_amount").val(0);
                discount_amount = 0;
            }

            var net_total_amount = purchase_total_amount - discount_amount;
            $("#net_total_amount_show").html(net_total_amount);
            $("#net_total_amount").val(net_total_amount);

            paidAmount();

        }
    </script>
@endpush

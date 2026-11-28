@extends('admin.layouts.master')
@section('title')
    Purchase Edit
@endsection
@section('content')

    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Edit Purchase</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Edit Purchase</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.purchase.update', $product_details->id) }}" enctype="multipart/form-data"
                        method="POST" onSubmit="return checkValue()">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="purchase_date">Date</label>
                                        <input type="date" name="purchase_date"
                                            value="{{ $product_details->purchase_date }}" class="form-control input-tip "
                                            id="purchase_date" data-bv-field="purchase_date" required>
                                        @error('purchase_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no"
                                            value="{{ $product_details->reference_no }}" class="form-control input-tip"
                                            id="reference_no">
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
                                        <div class="panel-heading">Note: Warehouse & Supplier not changeable</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <input name="warehouse_id" id="warehouse_id" type="hidden"
                                                        class="form-control" value="{{ $product_details->warehouse_id }}">
                                                    <input type="text" class="form-control"
                                                        value="{{ ucfirst($product_details->warehouse->name) }}" readonly>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Suppliers </label>
                                                    <div class="input-group">
                                                        <input name="supplier_id" id="supplier_id" type="hidden"
                                                            class="form-control"
                                                            value="{{ $product_details->supplier_id }}">
                                                        <input type="text" name="supplier_name" class="form-control"
                                                            value="{{ $product_details->supplier ? $product_details->supplier->name : '' }} - {{ $product_details->supplier ? $product_details->supplier->phone : '' }}"
                                                            readonly>
                                                        <input type="hidden" id="getSupplierId" value="">
                                                        {{-- <div class="input-group-addon no-print"
                                                            style="padding: 2px 8px; border-left: 0;">
                                                            <a href="" id="add-supplier" class="external"
                                                                data-toggle="modal" data-target="#modalSupplierEdit"
                                                                tabindex="-1">
                                                                <i class="fa fa-pencil" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div> --}}
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#"
                                                                onClick="supplierView({{ $product_details->supplier_id }})"
                                                                class="external" data-toggle="modal"
                                                                data-target="#supplierModalView" tabindex="-1">
                                                                <i class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                    </div> @error('supplier_id')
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
                                                    onclick="set_null();"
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
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th style="width: 50%">Product (Code - Name)</th>
                                                        <th style="width: 100px">Unit&nbsp;Price</th>
                                                        <th>Purchase Price</th>
                                                        <th>Quantity</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        $qty = 0;
                                                        $pr = 0;
                                                    @endphp
                                                    @if (Session::has('update_cart_purchase_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                        @endphp

                                                        @foreach (Session::get('update_cart_purchase_list') as $key => $value)
                                                            @php

                                                                $cart_purchase_list = Session::get(
                                                                    'update_cart_purchase_list',
                                                                );
                                                                $purchase_item_id = $cart_purchase_list[$key][
                                                                    'purchase_item_id'
                                                                ]
                                                                    ? $cart_purchase_list[$key]['purchase_item_id']
                                                                    : 0;
                                                                $product_name = $cart_purchase_list[$key]['name'];
                                                                $product_exp_date =
                                                                    $cart_purchase_list[$key]['product_exp_date'];
                                                                $product_sku = $cart_purchase_list[$key]['sku'];
                                                                $product_price =
                                                                    $cart_purchase_list[$key]['ave_cost_price'];
                                                                $product_id = $cart_purchase_list[$key]['product_id'];
                                                                $quantity = $cart_purchase_list[$key]['quantity'];
                                                                $purchase_price = $cart_purchase_list[$key]['price'];
                                                                $prchase_total_price =
                                                                    $cart_purchase_list[$key]['price'] *
                                                                    $cart_purchase_list[$key]['quantity'];
                                                                $pr += $prchase_total_price;
                                                                $qty += $cart_purchase_list[$key]['quantity'];

                                                            @endphp
                                                            @if ($quantity > 0)
                                                                <tr>
                                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                                    <th onClick="productDetails({{ $product_id }})"
                                                                        data-toggle="modal" data-target="#modalDetails">
                                                                        {{ $product_sku }} - {{ $product_name }}
                                                                        <input id="checkDuplicate_{{ $product_id }}"
                                                                            type="hidden" value="{{ $product_id }}"
                                                                            name="product_id[]">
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
                                                                            value="{{ $purchase_price }}"
                                                                             onKeyup="updatePurchaseItem({{ $product_id }}, 'price', this)"
                                                                             oninput="updatePurchaseItem({{ $product_id }}, 'price', this)"
                                                                             onchange="updatePurchaseItem({{ $product_id }}, 'price', this)"
                                                                             class="form-control">
                                                                     </th>
                                                                     <th>
                                                                         <input type="number" name="quantity"
                                                                             value="{{ $quantity }}" min="0"
                                                                             onKeyup="updatePurchaseItem({{ $product_id }}, 'quantity', this)"
                                                                             oninput="updatePurchaseItem({{ $product_id }}, 'quantity', this)"
                                                                             onchange="updatePurchaseItem({{ $product_id }}, 'quantity', this)"
                                                                             id="quantity_{{ $product_id }}"
                                                                            class="form-control">
                                                                    </th>
                                                                    <th id="subTotal_{{ $product_id }}"
                                                                        class="text-right">
                                                                        {{ $prchase_total_price }}
                                                                        <input type="hidden" name="sub_total"
                                                                            value="{{ $prchase_total_price }}">
                                                                    </th>
                                                                    <th
                                                                        style="width: 30px !important; text-align: center;">
                                                                        <i class="fa fa-trash-o"
                                                                            onclick="delete_purech_items({{ $product_id }},{{ $purchase_item_id }})"
                                                                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                    </th>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                    @endif

                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="4">Sub Total</th>

                                                        <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_purchase_qty"> {{ $qty }} </strong>
                                                            <input type="hidden" id="purchase_total_qty"
                                                                name="purchase_total_qty" value="{{ $qty }}">
                                                            <input type="hidden" name="total_price"
                                                                value="{{ $pr }}">
                                                        </th>
                                                        <th class="text-right">
                                                            <strong id="total_purchase_price"> {{ $pr }}
                                                            </strong>
                                                            <input type="hidden" id="purchase_total_amount"
                                                                name="purchase_total_amount" value="{{ $pr }}">
                                                        </th>
                                                        <th class="text-center">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>

                                                        </th>
                                                    </tr>

                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="4">Discount</th>


                                                        <th colspan="2" class="text-right">

                                                            <input class="form-control  text-right" id="discount_amount"
                                                                onkeyup="calculateDiscount()" name="discount_amount"
                                                                value="{{ old('discount_amount', $product_details->discount_amount) }}">
                                                        </th>
                                                        <th class="text-center">
                                                            <br>
                                                            {{-- <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i> --}}

                                                        </th>
                                                    </tr>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th class="text-right" colspan="4">Grand Total</th>

                                                        {{-- <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_purchase_qty"> {{ $qty }} </strong>
                                                            <input type="hidden" id="purchase_total_qty"
                                                                name="purchase_total_qty" value="{{ $qty }}">
                                                        </th> --}}
                                                        <th colspan="2" class="text-right">
                                                            <strong id="net_total_amount_show"> {{ $pr-$product_details->discount_amount }}
                                                            </strong>
                                                            <input type="hidden" id="net_total_amount"
                                                                name="net_total_amount" value="{{ $pr - $product_details->discount_amount}}">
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

                                        <select name="status" required="required" class="form-control input-tip select">
                                            <option value="3" {{ $product_details->status == 3 ? 'selected' : '' }}>
                                                Completed</option>
                                            <option value="1" {{ $product_details->status == 1 ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="2" {{ $product_details->status == 2 ? 'selected' : '' }}>
                                                Partial Returned</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="sale_status"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control" required>
                                            @if ($product_details->payment_status == 0)
                                                <option value="0">Due</option>
                                            @endif
                                            @if ($product_details->payment_status == 1)
                                                <option value="1">Paid</option>
                                            @endif
                                            @if ($product_details->payment_status == 2)
                                                <option value="2">Partial</option>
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

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid" id="paid" class="form-control"
                                            value="{{ $product_details->paid }}" onKeyup="paidAmount()" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="text" name="due" id="due" class="form-control"
                                            value="{{ $product_details->due }}" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="due_date">Due Date</label>
                                        <input type="date" name="due_date" id="due_date" class="form-control"
                                            value="{{ $product_details->purchase_date }}">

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
                                                onChange="paymentGateway('payment_gateway','transation_id')">
                                                <option value="cash"
                                                    {{ $product_details->payment_gateway == 'cash' ? 'selected' : '' }}>
                                                    Cash</option>
                                                <option value="check"
                                                    {{ $product_details->payment_gateway == 'check' ? 'selected' : '' }}>
                                                    Check</option>
                                                <option value="bkash"
                                                    {{ $product_details->payment_gateway == 'bkash' ? 'selected' : '' }}>
                                                    Bkash</option>
                                                <option value="nagad"
                                                    {{ $product_details->payment_gateway == 'nagad' ? 'selected' : '' }}>
                                                    Nagad</option>
                                                <option value="rocket"
                                                    {{ $product_details->payment_gateway == 'rocket' ? 'selected' : '' }}>
                                                    Rocket</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for=""> &nbsp; &nbsp; &nbsp;</label>
                                    <span id="transation_id">
                                        @if ($product_details->payment_gateway != 'cash')
                                            <input type=text name=transaction_id class="form-control"
                                                value="{{ $product_details->transaction_id }}" required>
                                        @endif
                                    </span>

                                    {{-- <span id="transation_id">
                                </span> --}}
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term</label>
                                        <input type="text" name="payment_term"
                                            value="{{ $product_details->payment_term }}" class="form-control tip">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="note">Purchase Note</label>
                                        <div>
                                            <textarea name="note" cols="20" rows="10" class="form-control">{{ $product_details->note }}</textarea>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="fprom-group">
                                    <input type="submit" value="Update" class="btn btn-primary"
                                        style="padding: 6px 15px; margin:15px 0;">
                                    <a href="{{ route('admin.purchase.update-cache-remove', $product_details->id) }}"
                                        class="btn btn-danger" id="reset" tabindex="-1">Reset</a>
                                </div>
                            </div>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="total_items"
                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                value
                            </small>
                        </div>
                </div>
            </div>

            </form>
        </div>
    </div>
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
                <form action="{{ route('admin.suppliers.update', $product_details->supplier_id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="company">Company</label>
                                    <input type="text" id="company" name="company"
                                        value="{{ $product_details->supplier->company }}" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">Name</label>
                                    <input type="text" name="name" id="name"
                                        value="{{ $product_details->supplier->name }}" class="form-control validate">
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="email">Email</label>
                                    <input type="email" name="email" id="email"
                                        value="{{ $product_details->supplier->email }}" class="form-control validate"
                                        required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone"
                                        value="{{ $product_details->supplier->phone }}" class="form-control validate">
                                    @error('phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
                                    <input type="text" name="vat" id="vat"
                                        value="{{ $product_details->supplier->vat }}" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="gst">GST Number</label>
                                    <input type="text" name="gst" id="gst"
                                        value="{{ $product_details->supplier->gst }}" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="address">Address</label>
                                    <input type="text" name="address" id="address"
                                        value="{{ $product_details->supplier->address }}" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="city">City</label>
                                    <input type="text" name="city" id="city"
                                        value="{{ $product_details->supplier->city }}" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="state">State</label>
                                    <input type="text" name="state" id="state"
                                        value="{{ $product_details->supplier->state }}" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
                                    <input type="text" name="postal" id="postal"
                                        value="{{ $product_details->supplier->postal }}" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="country">Country</label>
                                    <input type="text" name="country" id="country"
                                        value="{{ $product_details->supplier->country }}" class="form-control">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Update</button>
                    </div>

                </form>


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
    @include('admin.pages.product.product_details_modal')
@endsection
@push('scripts')
    <script>
        const editUpdatePurchaseCartItemUrl = "{{ route('admin.edit_update_purchase_cart_item') }}";
        let purchaseDebounceTimer;

        function updatePurchaseItem(productId, changedField, el) {
            clearTimeout(purchaseDebounceTimer);
            purchaseDebounceTimer = setTimeout(function () {
                validateAndUpdatePurchaseItem(productId, changedField, el);
            }, 800);
        }

        function validateAndUpdatePurchaseItem(productId, changedField, el) {
            var price = parseFloat($("#net_price_" + productId).val());
            var quantity = parseInt($("#quantity_" + productId).val());
            var purchase_id = '{{ $productDetails->id ?? '' }}';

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
                url: editUpdatePurchaseCartItemUrl,
                data: {
                    purchase_id: purchase_id,
                    product_id: productId,
                    purchase_price: price,
                    quantity: quantity
                },
                dataType: 'json',
                success: function (response) {
                    $("#subTotal_" + productId).html(response.sub_total);
                    updatePurchaseTotals(response.invoice_amount);
                    if (typeof calculateDiscount === 'function') calculateDiscount();
                }
            });
        }

        function updatePurchaseTotals(invoice) {
            $("#total_purchase_qty").html(invoice.total_quantity);
            $("#total_purchase_price").html(invoice.total_amount);
            $("#purchase_total_qty").val(invoice.total_quantity);
            $("#purchase_total_amount").val(invoice.total_amount);
            var paid = parseInt($("#paid").val()) || 0;
            $("#due").val(invoice.total_amount - paid);
        }

        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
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
                    if ($('#checkDuplicate_' + product_id).length) {
                        alert("This product is already in the cart");
                        $("#add_item").val('');
                        $(event.target).autocomplete("close");
                        return;
                    }
                    var warehouse_id = $('#warehouse_id').val();
                    var supplier_id = $('#supplier_id').val();
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.edit_purchase_product_details') }}',
                        data: {
                            product_id: product_id,
                            warehouse_id: warehouse_id,
                            sale_quantity: 1,
                            supplier_id: supplier_id,
                        },
                        success: function(response) {
                            // alert(response);
                            $("#add_item").val('');
                            if (response == 0) {
                                alert('Error Corrued');
                            } else {
                                $('#cart_quantity').val(1);
                                var price = response.cost_price;
                                var quantity = 1;
                                var sub_total = price * quantity;

                                var ckdup = $('#checkDuplicate_' + response.id + '').val();
                                if (ckdup) {
                                    alert("This product is already in the cart");
                                    $("#add_item").val('');
                                    $(event.target).autocomplete("close");
                                    return;
                                } else {
                                    var nextSl = $('.ui-sortable tr').length + 1;
                                    $('.ui-sortable').prepend(`<tr>
                                    <td class="text-center">${nextSl}</td>
                                    <th onClick="productDetails(${response.id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name} 
                                        <input type="hidden" name="product_id" id="checkDuplicate_${response.id}" value="${response.id}">
                                    </th>
                                    <th class="text-center">${price}</th>
                                    <th>
                                        <input type="number" id="net_price_${response.id}" name="net_price"  value="${price}" class="form-control"
                                        onKeyup="updatePurchaseItem(${response.id}, 'price', this)"
                                        oninput="updatePurchaseItem(${response.id}, 'price', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'price', this)">
                                    </th>
                                    <th>
                                        <input type="number" name="quantity" value="1" min="0" id="quantity_${response.id}" class="form-control"
                                        onKeyup="updatePurchaseItem(${response.id}, 'quantity', this)"
                                        oninput="updatePurchaseItem(${response.id}, 'quantity', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'quantity', this)">
                                    </th>
                                    <th id="subTotal_${response.id}" class="text-right">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o"
                                    style="opacity:0.5; filter:alpha(opacity=50);" onClick="delete_purech_items(${response.id},0)"></i>
                                    </th>
                                </tr>`);
                                }

                            }
                            get_cart_total_amount_quantity();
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
                if ($('#checkDuplicate_' + product_id).length) {
                    alert("This product is already in the cart");
                    $("#add_item").val('');
                    return;
                }
                var warehouse_id = $('#warehouse_id').val();
                var supplier_id = $('#supplier_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.edit_purchase_product_details') }}',
                    data: {
                        product_id: product_id,
                        warehouse_id: warehouse_id,
                        sale_quantity: 1,
                        supplier_id: supplier_id,
                    },
                    success: function(response) {
                        // alert(response);
                        $("#add_item").val('');
                        if (response == 0) {
                            alert('Error Corrued');
                        } else {
                            $('#cart_quantity').val(1);
                            var price = response.cost_price;
                            var quantity = 1;
                            var sub_total = price * quantity;

                            var ckdup = $('#checkDuplicate_' + response.id + '').val();
                            if (ckdup) {
                                alert("This product is already in the cart");
                                $("#add_item").val('');
                                return;
                            } else {
                                var nextSl = $('.ui-sortable tr').length + 1;
                                $('.ui-sortable').prepend(`<tr>
                                    <td class="text-center">${nextSl}</td>
                                    <th onClick="productDetails(${response.id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name} 
                                        <input type="hidden" name="product_id" id="checkDuplicate_${response.id}" value="${response.id}">
                                    </th>
                                    <th class="text-center">${price}</th>
                                    <th>
                                        <input type="number" id="net_price_${response.id}" name="net_price"  value="${price}" class="form-control"
                                        onKeyup="updatePurchaseItem(${response.id}, 'price', this)"
                                        oninput="updatePurchaseItem(${response.id}, 'price', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'price', this)">
                                    </th>
                                    <th>
                                        <input type="number" name="quantity" value="1" min="0" id="quantity_${response.id}" class="form-control"
                                        onKeyup="updatePurchaseItem(${response.id}, 'quantity', this)"
                                        oninput="updatePurchaseItem(${response.id}, 'quantity', this)"
                                        onchange="updatePurchaseItem(${response.id}, 'quantity', this)">
                                    </th>
                                    <th id="subTotal_${response.id}" class="text-right">${sub_total}</th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o"
                                    style="opacity:0.5; filter:alpha(opacity=50);" onClick="delete_purech_items(${response.id},0)"></i>
                                    </th>
                                </tr>`);
                            }

                        }
                        get_cart_total_amount_quantity();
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
                url: '{{ URL::route('admin.edit_get_total_amount_quantity') }}',
                data: {

                },
                success: function(result) {

                    // alert(result.amount);
                    $("#total_purchase_qty").html(result.quantity);
                    $("#total_purchase_price").html(result.amount);

                    $("#purchase_total_qty").val(result.quantity);
                    $("#purchase_total_amount").val(result.amount);

                    $paid = parseInt($("#paid").val());
                    $("#due").val(result.amount - $paid);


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
            var total_amount = parseInt($('#net_total_amount').val());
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
                    url: '{{ URL::route('admin.edit_purchase_product_details') }}',
                    data: {
                        product_id: id,
                        sale_quantity: quantity,
                        purchase_price: purchase_price
                    },
                    success: function(result) {
                        var total_product_price = purchase_price * quantity;
                        // $("#net_price_" + id + "").val(purchase_price);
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

        function delete_purech_items(product_id, purchase_item_id) {
            // console.log(product_id);
            // console.log(purchase_item_id);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.edit_purchase_cart_product_delete') }}',
                data: {
                    product_id: product_id,
                    purchase_item_id: purchase_item_id,
                },
                success: function(response) {
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_product_price = 0;
                    $.each(response, function(key, value) {

                        var sub_total = value.price * value.quantity;
                        var slNo = key + 1;
                        $('.ui-sortable').prepend(`<tr>
                            <td class="text-center">${slNo}</td>
							<th onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                ${value.sku} - ${value.name}
                                <input type="hidden" name="product_id" id="checkDuplicate_${value.product_id}" value="${value.product_id}">
                            </th>
							<th class="text-center">${value.ave_cost_price}</th>
							<th>
                                <input type="number" id="net_price_${value.product_id}" name="net_price" value="${value.price}" class="form-control"
                                onKeyup="updatePurchaseItem(${value.product_id}, 'price', this)"
                                oninput="updatePurchaseItem(${value.product_id}, 'price', this)"
                                onchange="updatePurchaseItem(${value.product_id}, 'price', this)">
                            </th>
							<th>
                                <input type="number" name="quantity" value="${value.quantity}" min="0" id="quantity_${value.product_id}" class="form-control" 
                                onKeyup="updatePurchaseItem(${value.product_id}, 'quantity', this)"
                                oninput="updatePurchaseItem(${value.product_id}, 'quantity', this)"
                                onchange="updatePurchaseItem(${value.product_id}, 'quantity', this)">
                            </th>
							<th class="text-right" id="subTotal_${value.product_id}">${sub_total}</th>
							<th style="width: 30px !important; text-align: center;">
								<i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onclick="delete_purech_items(${value.product_id})"></i>
							</th>
                        </tr>`);

                        total_qty = total_qty + value.quantity;
                        total_product_price = total_product_price + value.price;

                    });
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

        function set_null() {
            document.getElementById("add_item").value = "";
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

        function supplierView(supplierId) {
            // alert(supplierId);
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
        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });

        function calculateDiscount() {

            // console.log(tax_rate);
            var purchase_total_amount = $("#purchase_total_amount").val();

            var discount_amount = $("#discount_amount").val() ?? 0;
            // console.log(order_discount);

            var net_total_amount = purchase_total_amount - discount_amount;
            $("#net_total_amount_show").html(net_total_amount);
            $("#net_total_amount").val(net_total_amount);

            // grandTotal();
            paidAmount();

        }
    </script>
@endpush

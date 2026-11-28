@extends('admin.layouts.master_pos')
@section('title')
    Pos Sales List
@endsection
@section('content')
    @php
        $warehouseId = Auth::user()->warehouse_id ?? null;
    @endphp
    <div id="ajaxCall" style="display: none;"><i class="fa fa-spinner fa-pulse"></i></div>
    <div id="wrapper">
        @include('admin.partials.pos-header')
        <div id="content">
            <div class="c1">
                <div class="pos">
                    <div id="pos">
                        <div id="cp">
                            <div id="cpinner">
                                <div class="quick-menu">
                                    <div id="proContainer">
                                        <div style="margin-bottom: 10px;">
                                            <input type="text" class="form-control" id="product_search"
                                                placeholder="Search Product...">
                                        </div>
                                        <div id="ajaxproducts">
                                            <div id="item-list" class="pos-item-list">
                                                <div id="product-content">
                                                    @foreach ($data['products'] as $item)
                                                        @php
                                                            $posImage = $item->resolveFeatureImage();
                                                            $whId = ($warehouseId && $warehouseId != 1) ? $warehouseId : ($data['warehouses']->first()?->id ?? 2);
                                                            $selectedPrice = $item->productPrices->firstWhere('warehouse_id', $whId);
                                                            $qty = $selectedPrice ? $selectedPrice->quantity : 0;
                                                        @endphp
                                                        <button id="" type="button" value=""
                                                            onclick="addProduct({{ $item->id }})" title=""
                                                            class="btn-prni btn-default product pos-tip"
                                                            style="height: auto; min-height: 110px; padding: 5px;">
                                                            <div style="position: relative; display: inline-block;">
                                                                <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                                                                    alt="{{ $item->name }}" class="img-rounded">
                                                                @if($item->weight)
                                                                    <span
                                                                        style="min-width:auto;height:auto;position: absolute; bottom: 0; right: 0; background-color: black; color: white; padding: 2px 4px; font-size: 10px; border-radius: 2px;">
                                                                        {{ $item->weight }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            <span>{{ $item->name }}</span>
                                                            @if ($whId == 1)
                                                                @if ($qty > 5)
                                                                    <span
                                                                        style="font-size: 15px; display: block; color: #2ee04c; margin-top: 2px;">
                                                                        Stock: <b>{{ $qty }}</b>
                                                                    </span>
                                                                @else
                                                                    <span
                                                                        style="font-size: 15px; display: block; color: #e0332e; margin-top: 2px;">
                                                                        Stock: <b>{{ $qty }}</b>
                                                                    </span>
                                                                @endif
                                                            @else
                                                                @if ($qty > 5)
                                                                    <span
                                                                        style="font-size: 15px; display: block; color: #2ee04c; margin-top: 2px;">
                                                                        Stock: <b>{{ $qty }}</b>
                                                                    </span>
                                                                @else
                                                                    <span
                                                                        style="font-size: 15px; display: block; color: #e0332e; margin-top: 2px;">
                                                                        Stock: <b>{{ $qty }}</b>
                                                                    </span>
                                                                @endif
                                                                <span
                                                                    style="font-size: 16px; display: block; color: #555; margin-top: 2px;">
                                                                    Price: <b>{{ $selectedPrice ? $selectedPrice->price : 0 }}</b>
                                                                </span>
                                                            @endif
                                                        </button>
                                                    @endforeach
                                                </div>
                                                <div id="pos-load-more"
                                                    style="display:none; text-align:center; padding:10px; clear:both;">
                                                    <i class="fa fa-spinner fa-pulse"></i> Loading more products...
                                                </div>
                                                <div id="pos-scroll-sentinel" style="height:1px; clear:both;"></div>
                                            </div>
                                            <div class="btn-group btn-group-justified pos-grid-nav">
                                                <div class="btn-group">
                                                    <button style="z-index:10002;" class="btn btn-primary pos-tip" title=""
                                                        type="button" id="previous" data-original-title="Previous"
                                                        tabindex="-1" disabled="disabled">
                                                        <i class="fa fa-chevron-left"></i>
                                                    </button>
                                                </div>
                                                <div class="btn-group">
                                                    <button style="z-index:10003;" class="btn btn-primary pos-tip"
                                                        type="button" id="sellGiftCard" data-toggle="modal"
                                                        data-target="#gcModal" title="" data-original-title="Sell Gift Card"
                                                        tabindex="-1">
                                                        <i class="fa fa-credit-card" id="addIcon"></i> Sell Gift Card
                                                    </button>
                                                </div>
                                                <div class="btn-group">
                                                    <button style="z-index:10004;" class="btn btn-primary pos-tip" title=""
                                                        type="button" id="next" data-original-title="Next" tabindex="-1">
                                                        <i class="fa fa-chevron-right"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="clear:both;"></div>
                                    </div>
                                </div>
                            </div>
                            <div style="clear:both;"></div>
                        </div>
                        <form action="{{ route('admin.pos.store') }}" enctype="multipart/form-data" data-toggle="validator"
                            role="form" id="pos-sale-form" method="POST" accept-charset="utf-8"
                            onSubmit="return checkValue()">
                            @csrf
                            <div id="leftdiv">
                                <div id="printhead">
                                    <h4 style="text-transform:uppercase;">Azan Wholesale</h4>
                                    <h5 style="text-transform:uppercase;">Order List</h5>Date 25/08/2022 11:06
                                </div>
                                <div id="left-top">
                                    <div style="position: absolute; left:-9999px;"><input type="text" name="test" value=""
                                            id="test" class="kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                            aria-haspopup="true" role="textbox">
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <!--span id="replace_customer_section"></span-->

                                            <span id="add_customer_span">

                                                <input type="text" class="form-control" name="name"
                                                    value="{{ request()->name }}" id="add_customer"
                                                    placeholder="Enter Customers Name/Phone " autocomplete="off"
                                                    maxlength="11"
                                                    oninput="this.maxLength = /^[0-9]+$/.test(this.value) ? 11 : 100;">
                                                <input type="hidden" onchange="getCustomer();" id="customer_id"
                                                    name="customer_id" value="{{ request()->customer_id }}">
                                            </span>

                                            <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                <a href="" id="add-customer" class="external" data-toggle="modal"
                                                    data-target="#modalCustomerEdit" tabindex="-1">
                                                    <i class="fa fa-pencil" id="addIcon" style="font-size: 1.2em;">
                                                    </i>
                                                </a>
                                            </div>
                                            <div class="input-group-addon no-print"
                                                style="padding: 2px 7px; border-left: 0;">
                                                <a href="#" onClick="" class="external" data-toggle="modal"
                                                    data-target="#customerModalView" tabindex="-1"> <i class="fa fa-eye"
                                                        id="addIcon" style="font-size: 1.2em;"></i> </a>
                                            </div>
                                            <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                <a href="" id="add-customer" class="external" data-toggle="modal"
                                                    data-target="#modalCustomerADD" tabindex="-1"> <i
                                                        class="fa fa-plus-circle" id="addIcon"
                                                        style="font-size: 1.2em;"></i> </a>
                                            </div>
                                        </div>

                                        @error('customer_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group" id="customer_details_short">

                                    </div>
                                    <div class="no-print">
                                        <div class="form-group">
                                            <select name="warehouse_id" onchange="show_online_option();" id="warehouse_id"
                                                required="required" class="form-control pos-input-tip" @if($warehouseId != null && $warehouseId != 1) style="pointer-events:none;" @endif>
                                                @foreach ($data['warehouses'] as $wh)
                                                    <option value="{{ $wh->id }}" {{ $wh->id == $warehouseId ? 'selected' : '' }}>
                                                        {{ $wh->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group" id="show_web_option">
                                        </div>
                                        <div class="form-group" style="margin-top: 10px;">
                                            <div class="input-group">
                                                <input type="text" name="add_item" id="add_item" onclick="set_null();"
                                                    class="form-control pos-tip ui-autocomplete-input"
                                                    placeholder="Scan/Search product by name/code" autocomplete="off">
                                                <div class="input-group-addon" style="padding: 2px 8px;">
                                                    <a href="#" id="addManually" tabindex="-1">
                                                        <i class="fa fa-plus-circle" id="addIcon"
                                                            style="font-size: 1.5em;"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <span id="response_message"></span>
                                </div>
                                <div id="print">
                                    <div id="left-middle" style="height: 53vh; min-height: 400px;">
                                        <div id="product-list" style="height: 0px; min-height: 400px;" class="ps-container">
                                            <table
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table"
                                                id="posTable" style="margin-bottom: 0px; padding: 0px;">
                                                <thead class="tableFloatingHeaderOriginal">
                                                    <tr>
                                                        <th width="20%">Image</th>
                                                        <th width="30%">Product</th>
                                                        <th width="15%">Price</th>
                                                        <th width="15%">Qty</th>
                                                        <th width="10%">Subtotal</th>
                                                        <th style="width: 5%; text-align: center;">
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
                                                        $totalItem = 0;
                                                        $s_total = 0;
                                                    @endphp
                                                    @php
                                                        $cart_items = $data['cart_products'] ?? app(\App\Services\Pos\PosCacheService::class)->getCartProducts();
                                                    @endphp
                                                    @if (!empty($cart_items))
                                                        @php
                                                            $cart_quantity = 1;
                                                            $s_total = 0;
                                                            $totalItem = 0;
                                                        @endphp

                                                        @foreach ($cart_items as $key => $value)
                                                            @php
                                                                $totalItem += 1;
                                                                $product_name = $value['name'];
                                                                $product_sku = $value['sku'];
                                                                $product_price = $value['price'];
                                                                $product_id = $value['product_id'];
                                                                $warehouse_id = $value['warehouse_id'];
                                                                $quantity = $value['quantity'];
                                                                $sale_quantity = $value['sale_quantity'];

                                                                $total_sale = $value['sale_price'] * $value['sale_quantity'];
                                                                $sub_total = $total_sale;
                                                                $sale_price = $value['sale_price'];

                                                                $pr += $value['price'];
                                                                $offer_pr += $value['sale_price'];
                                                                $qty += $value['sale_quantity'];
                                                                $s_total += $sub_total;
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    <img src="{{ $value['image'] ?: asset('admin/images/no_image.png') }}"
                                                                        alt="{{ $value['name'] }}"
                                                                        style="width: 50px; height: 50px;">
                                                                </td>
                                                                <td onClick="productDetails({{ $product_id }})" data-toggle="modal"
                                                                    data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}" name="product_id[]">
                                                                </td>

                                                                <td class="text-center">
                                                                    <input type="text" id="net_price_{{ $product_id }}"
                                                                        onBlur="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        name="net_price[]" value="{{ $sale_price }}"
                                                                        class="form-control" {{ $warehouse_id == 1 ? 'readonly' : '' }}>
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="quantity" min="0"
                                                                        max="{{ $quantity }}" value="{{ $sale_quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}" class="form-control">
                                                                </td>
                                                                <td class="text-right" id="subTotal_{{ $product_id }}">
                                                                    {{ $sub_total }}
                                                                    <input type="hidden" name="sub_total" value="{{ $sub_total }}">
                                                                </td>
                                                                <td style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-times"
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
                                            </table>
                                            <div style="clear:both;"></div>
                                            <div class="ps-scrollbar-x-rail"
                                                style="width: 480px; display: none; left: 0px; bottom: 3px;">
                                                <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
                                            </div>
                                            <div class="ps-scrollbar-y-rail"
                                                style="top: 0px; height: 277px; display: none; right: 3px;">
                                                <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="clear:both;"></div>
                                    <div id="left-bottom">
                                        <table id="totalTable"
                                            style="width:100%; float:right; padding:5px; color:#000; background: #FFF;">
                                            <tbody>
                                                <tr>
                                                    <td style="padding: 5px 10px;border-top: 1px solid #DDD;">Items</td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;font-size: 14px; border-top: 1px solid #DDD;">
                                                        <span id="titems">{{ $totalItem }}</span>
                                                        <input type="hidden" name="" id="titem" value="{{ $totalItem }}">

                                                        (<strong id="total_sales_qty"> {{ $qty }} </strong>)
                                                        <input type="hidden" name="quantity1" id="sales_total_qty"
                                                            value="{{ $qty }}">
                                                    </td>
                                                    <td style="padding: 5px 10px;border-top: 1px solid #DDD;">Total</td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
                                                        <span id="total">
                                                            <strong id="total_sales_price">{{ $s_total }}</strong>
                                                        </span>

                                                        <input type="hidden" name="sub_total_amount" id="sub_total_amount"
                                                            value="{{ $s_total }}">

                                                        <input type="hidden" id="cart_quantity" value="{{ $cart_quantity }}"
                                                            name="cart_quantity">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px 10px;">Order Tax <a href="#" id="pptax2"
                                                            tabindex="-1">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;font-size: 14px; font-weight:bold;">
                                                        <span id="ttax2">0.00</span>
                                                        <input type="hidden" name="taxes_value" id="tax_value" value="0">
                                                    </td>
                                                    <td style="padding: 5px 10px;">Discount <a href="#" id="ppdiscount"
                                                            tabindex="-1">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-right" style="padding: 5px 10px;font-weight:bold;">
                                                        <span id="tds">0.00</span>
                                                        <input type="hidden" name="ord_discount" id="ord_discount"
                                                            value="0">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    @php
                                                        $shipping_charge = 0;
                                                        $warehouse_customer_data = $data['warehouse_customer'] ?? app(\App\Services\Pos\PosCacheService::class)->getWarehouseCustomer();
                                                        if (!empty($warehouse_customer_data)) {
                                                            $shipping_charge = $warehouse_customer_data['shipping_charge'] ?? 0;
                                                        }
                                                    @endphp
                                                    <td
                                                        style="padding: 5px 10px; border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#ed51c4; color:#FFF;">
                                                        Shipping Charge <!--a href="#" style="color: #333;" id="pshipping" tabindex="-1">
                                                                                    <i class="fa fa-plus-square"></i>
                                                                                </a>-->
                                                        <span id="tship">{{ $shipping_charge }}</span>
                                                        <input type="hidden" name="shipping" id="shipping"
                                                            value="{{ $shipping_charge }}">
                                                        <input type="hidden" id="shipping_charge"
                                                            value="{{ $shipping_charge }}">
                                                    </td>
                                                    <td
                                                        style="padding: 5px 10px; border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#ed51c4; color:#FFF;">
                                                        Coupon <a href="#" style="color: #333;" data-toggle="modal"
                                                            data-target="#couponModal" tabindex="-1">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#ed51c4; color:#FFF;">
                                                        <span id="coupon_code_display"
                                                            style="font-weight:normal; font-size: 12px; display:block;"></span>
                                                        <span id="coupon_discount_display">0.00</span>
                                                        <input type="hidden" name="coupon_code" id="coupon_code_input"
                                                            value="">
                                                        <input type="hidden" name="coupon_discount" id="coupon_discount"
                                                            value="0">
                                                        <input type="hidden" name="coupon_type" id="coupon_type_input"
                                                            value="">
                                                    </td>
                                                    <td class="text-right"
                                                        style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#ed51c4; color:#FFF;"
                                                        colspan="2">
                                                        Total Payable: <span
                                                            id="gtotal">{{ $s_total + $shipping_charge }}</span>
                                                    </td>
                                                    <input type="hidden" name="g_total" id="g_total"
                                                        value="{{ $s_total + $shipping_charge }}">
                                                    <input type="hidden" name="total_payment" id="total_payment" value="0">
                                                </tr>
                                            </tbody>
                                        </table>

                                        <div class="clearfix"></div>
                                        <div id="botbuttons" class="text-center col-xs-12">
                                            <input type="hidden" name="biller" id="biller" value="24">
                                            <div class="row">
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <div class="btn-group-vertical btn-block">
                                                        <button type="button" class="btn btn-warning btn-block btn-flat"
                                                            id="suspend" data-toggle="modal" data-target="#suspendModal"
                                                            onclick="return checkSuspendValue()" tabindex="-1">
                                                            Suspend </button>
                                                        <a href="{{ route('admin.pos.session_destroy') }}"
                                                            class="btn btn-danger btn-block btn-flat" id="reset"
                                                            tabindex="-1">
                                                            Cancel </a>
                                                    </div>

                                                </div>
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <div class="btn-group-vertical btn-block">
                                                        <button type="button" class="btn btn-info btn-block"
                                                            id="print_order" tabindex="-1">
                                                            Order </button>

                                                        <button type="button" class="btn btn-primary btn-block"
                                                            id="print_bill" tabindex="-1">
                                                            Bill </button>
                                                    </div>
                                                </div>
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <button type="button" class="btn btn-success btn-block"
                                                        onclick="return checkValue()" id="payment" data-toggle="modal"
                                                        data-target="" style="height:67px;" tabindex="-1">
                                                        <i class="fa fa-money" style="margin-right: 5px;"></i>Payment
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="clear:both; height:5px;"></div>
                                        <div id="num">
                                            <div id="icon"></div>
                                        </div>
                                        <span id="hidesuspend"></span>

                                    </div>
                                </div>

                            </div>
                            <div class="modal fade in" id="suspendModal" tabindex="-1" role="dialog"
                                aria-labelledby="payModalLabel" aria-hidden="true">
                                <span id="suspendModalContent">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"
                                                    tabindex="-1"><i class="fa fa-2x">×</i></button>
                                                <h4 class="modal-title" id="susModalLabel">Suspend Sale</h4>
                                            </div>
                                            <div class="modal-body">
                                                <p>Please type reference note and submit to suspend this sale</p>

                                                <div class="form-group">
                                                    <label for="reference_note">Reference Note</label>
                                                    <input type="text" name="reference_note" value="" class="form-control"
                                                        id="reference_note">
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary" tabindex="-1"
                                                    onclick="saveSuspend()">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </span>

                            </div>
                            <div class="modal fade in" id="paymentModal" tabindex="-1" role="dialog"
                                aria-labelledby="payModalLabel" aria-hidden="true">
                                <span id="paymentModalContent">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                                                        aria-hidden="true"><i class="fa fa-2x">×</i></span><span
                                                        class="sr-only">Close</span></button>
                                                <h4 class="modal-title" id="payModalLabel">Finalize Sale</h4>
                                            </div>
                                            <div class="modal-body" id="payment_content">
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12">
                                                        <div class="form-group">
                                                            <label for="biller">Biller</label>
                                                            <select name="biller" class="form-control" id="posbiller"
                                                                required="required" readonly>
                                                                @foreach ($data['users'] as $user)
                                                                    <option value="{{ $user->id }}" {{ Auth::user()->id == $user->id ? 'selected' : '' }}>
                                                                        {{ $user->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <textarea name="sale_note" id="sale_note"
                                                                        class="form-control" style="height: 100px;"
                                                                        placeholder="Sale Note" maxlength="250"></textarea>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <textarea name="staff_note" id="staff_note"
                                                                        class="form-control" style="height: 100px;"
                                                                        placeholder="Staff Note" maxlength="250"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="clearfir"></div>
                                                        <div id="payments">
                                                            <div class="well well-sm well_1">
                                                                <div class="payment">
                                                                    <input type="hidden" id="increment_1" name="increment"
                                                                        value="1">
                                                                    <div class="row">
                                                                        <div class="col-sm-5">
                                                                            <div class="form-group">
                                                                                <label for="amount_1">Amount *</label>
                                                                                <input name="amount[]" type="number"
                                                                                    id="amount_1" value="{{ $s_total }}"
                                                                                    onkeyup="paymentCalculation(1)"
                                                                                    onclick="paymentCalculation(1)"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-5 col-sm-offset-1">
                                                                            <div class="form-group">
                                                                                <label for="paid_by_1">Paying by</label>
                                                                                <select name="paid_by[]" id="paid_by_1"
                                                                                    class="form-control paid_by"
                                                                                    onchange="payingBy(1)">
                                                                                    <option value="Cash">Cash</option>
                                                                                    <option value="Bkash">Bkash</option>
                                                                                    <option value="Nagad">Nagad</option>
                                                                                    <option value="Rocket">Rocket</option>
                                                                                    <option value="Gift Card">Gift Card
                                                                                    </option>
                                                                                    <option value="Credit Card">Credit Card
                                                                                    </option>
                                                                                    <option value="Cheque">Cheque</option>
                                                                                    <option value="Other">Other</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-sm-11">
                                                                            <span id="changable-field_1"></span>

                                                                            <input type="hidden" id="pcc_no_1"
                                                                                name="pcc_no[]" value="">
                                                                            <input type="hidden" id="pcc_holder_1"
                                                                                name="pcc_holder[]" value="">
                                                                            <input type="hidden" id="phone_1" name="phone[]"
                                                                                value="">
                                                                            <input type="hidden" id="cheque_no_1"
                                                                                name="cheque_no[]" value="">
                                                                            <input type="hidden" id="gift_card_no_1"
                                                                                name="gift_card_no[]" value="">
                                                                            <input type="hidden" id="mobile_banking_1"
                                                                                name="mobile_banking[]" value="">

                                                                            <div class="form-group">
                                                                                <label for="payment_note">Payment
                                                                                    Note</label>
                                                                                <textarea name="note[]" id="payment_note_1"
                                                                                    class="pa form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
                                                                                    aria-haspopup="true"
                                                                                    role="textbox"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="multi-payment"></div>
                                                        <input type="hidden" name="total_payment_number"
                                                            id="total_payment_number" value="1">
                                                        <button type="button" class="btn btn-primary col-md-12 addButton"
                                                            onclick="addMorePayment()"><i class="fa fa-plus"></i> Add More
                                                            Payments</button>
                                                        <div style="clear:both; height:15px;"></div>
                                                        <div class="font16">
                                                            <table
                                                                class="table table-bordered table-condensed table-striped"
                                                                style="margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="25%">Total Items</td>
                                                                        <td width="25%" class="text-right">
                                                                            <span id="item_count">{{ $qty }}</span>
                                                                        </td>
                                                                        <td width="25%">Total Payable</td>
                                                                        <td width="25%" class="text-right">
                                                                            <span id="twt">{{ $s_total }}</span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Paid</td>
                                                                        <td class="text-right">
                                                                            <span id="total_paying">0.00</span>
                                                                        </td>
                                                                        <td>Due</td>
                                                                        <td class="text-right">
                                                                            <span id="balance">{{ $s_total }}</span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-block btn-lg btn-primary" id="submit-sale"
                                                    tabindex="-1">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </span>

                            </div>
                        </form>
                        <div style="clear:both;"></div>
                    </div>
                    <div style="clear:both;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="rotate btn-cat-con" id="btnCatCon">
        <button type="button" id="open-category" class="btn btn-primary open-category" tabindex="-1" title="Open Categories">
            <i class="fa fa-th-large"></i> Categories
        </button>
        <button type="button" id="open-brands" class="btn btn-info open-brands" tabindex="-1" title="Open Brands">
            <i class="fa fa-tags"></i> Brands
        </button>
    </div>
    <div id="brands-slider">
        <div style="margin: 10px;">
            <input type="text" id="brand_search" class="form-control" placeholder="Search Brand...">
        </div>
        <div id="brands-list" class="ps-container">
            <div id="brand-content">
                @foreach ($data['brands'] as $item)
                    <button id="brand" type="button" value="" class="btn-prni brand" tabindex="-1"
                        onclick="productByChange({{ $item->id }},2)">
                        @if ($item->logo)
                            <img src="{{ @App::make('url')->to('/') . '/' . $item->logo }}" class="img-rounded img-thumbnail">
                        @else
                            <img src="{{ asset('admin/images') }}/no_image.png" class="img-rounded img-thumbnail">
                        @endif
                        <span>{{ $item->brand_name }}</span>
                    </button>
                @endforeach
            </div>
            <div class="ps-scrollbar-x-rail" style="width: 0px; display: none; left: 0px; bottom: 3px;">
                <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps-scrollbar-y-rail" style="top: 0px; height: 0px; display: none; right: 3px;">
                <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
            </div>
        </div>
    </div>
    <div id="category-slider">
        <div style="margin: 10px;">
            <input type="text" id="category_search" class="form-control" placeholder="Search Category...">
        </div>
        <div id="categories-list" class="ps-container" style="max-height: 80vh; overflow-y: auto;">
            <div id="category-content">
                @foreach ($data['categories'] as $category)
                    <div class="category-parent" style="margin-bottom: 5px;">
                        <button type="button" class="btn btn-primary btn-block cat-child" tabindex="-1"
                            onclick="categoryToggle({{ $category->id }})" id="cat-btn-{{ $category->id }}"
                            style="text-align: left; padding: 6px 10px; margin-bottom: 2px;">
                            <i class="fa fa-folder" style="margin-right: 5px;"></i> {{ $category->name }}
                            @if($category->subcategories->count())
                                <i class="fa fa-chevron-down pull-right" id="cat-icon-{{ $category->id }}"></i>
                            @endif
                        </button>
                        <div id="subcats-{{ $category->id }}" class="subcategory-list"
                            style="display: none; padding-left: 20px;">
                            <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                                onclick="productByCategory({{ $category->id }})"
                                style="text-align: left; padding: 4px 10px; font-size: 12px;">
                                <i class="fa fa-tag" style="margin-right: 5px;"></i> All {{ $category->name }}
                            </button>
                            @foreach ($category->subcategories as $sub)
                                <div class="subcategory-parent">
                                    <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                                        @if($sub->subcategories->count()) onclick="subCategoryToggle({{ $sub->id }})" @else
                                        onclick="productByCategory({{ $sub->id }})" @endif
                                        style="text-align: left; padding: 4px 10px; font-size: 12px;">
                                        <i class="fa fa-tag" style="margin-right: 5px;"></i> {{ $sub->name }}
                                        @if($sub->subcategories->count())
                                            <i class="fa fa-chevron-down pull-right" id="subcat-icon-{{ $sub->id }}"></i>
                                        @endif
                                    </button>
                                    @if($sub->subcategories->count())
                                        <div id="subsubcats-{{ $sub->id }}" class="subsubcategory-list"
                                            style="display: none; padding-left: 20px;">
                                            <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                                                onclick="productByCategory({{ $sub->id }})"
                                                style="text-align: left; padding: 3px 10px; font-size: 11px;">
                                                <i class="fa fa-tag" style="margin-right: 5px;"></i> All {{ $sub->name }}
                                            </button>
                                            @foreach ($sub->subcategories as $subsub)
                                                <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                                                    onclick="productByCategory({{ $subsub->id }})"
                                                    style="text-align: left; padding: 3px 10px; font-size: 11px;">
                                                    <i class="fa fa-tag" style="margin-right: 5px;"></i> {{ $subsub->name }}
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="modal" id="cmModal" tabindex="-1" role="dialog" aria-labelledby="cmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span aria-hidden="true">
                            <i class="fa fa-2x">×</i></span>
                        <span class="sr-only">Close</span>
                    </button>
                    <h4 class="modal-title" id="cmModalLabel"></h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <div class="form-group">
                        <label for="icomment">Comment</label>
                        <textarea name="comment" cols="40" rows="10" class="form-control" id="icomment"
                            style="height:80px;"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="iordered">Ordered</label><select name="ordered" class="form-control" id="iordered">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                    <input type="hidden" id="irow_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="editComment" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="prModal" tabindex="-1" role="dialog" aria-labelledby="prModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span aria-hidden="true"><i
                                class="fa fa-2x">×</i></span><span class="sr-only">Close</span></button>
                    <h4 class="modal-title" id="prModalLabel"></h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <form class="form-horizontal" role="form">
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Product Tax</label>
                            <div class="col-sm-8">
                                <select name="ptax" id="ptax" class="form-control pos-input-tip">
                                    <option value="" selected="selected"></option>
                                    <option value="1">No Tax</option>
                                    <option value="2">VAT @10%</option>
                                    <option value="3">GST @6%</option>
                                    <option value="4">VAT @20%</option>
                                    <option value="5">VAT@2</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pserial" class="col-sm-4 control-label">Serial No</label>
                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pserial" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pquantity" class="col-sm-4 control-label">Quantity</label>
                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pquantity" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="punit" class="col-sm-4 control-label">Product Unit</label>
                            <div class="col-sm-8">
                                <div id="punits-div"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="poption" class="col-sm-4 control-label">Product Option</label>
                            <div class="col-sm-8">
                                <div id="poptions-div"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pdiscount" class="col-sm-4 control-label">Product Discount</label>
                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pdiscount" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pprice" class="col-sm-4 control-label">Unit Price</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pprice" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:25%;">Net Unit Price</th>
                                    <th style="width:25%;"><span id="net_price"></span></th>
                                    <th style="width:25%;">Product Tax</th>
                                    <th style="width:25%;"><span id="pro_tax"></span></th>
                                </tr>
                            </tbody>
                        </table>
                        <div class="form-group">
                            <label for="psubt" class="col-sm-4 control-label">Subtotal</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="psubt" disabled="disabled">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pdiscount" class="col-sm-4 control-label">Adjust Subtotal</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="padiscount" placeholder="Nearest Subtotal">
                            </div>
                        </div>
                        <input type="hidden" id="punit_price" value="">
                        <input type="hidden" id="old_tax" value="">
                        <input type="hidden" id="old_qty" value="">
                        <input type="hidden" id="old_price" value="">
                        <input type="hidden" id="row_id" value="">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="editItem" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="gcModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1"><i
                            class="fa fa-2x">×</i></button>
                    <h4 class="modal-title" id="myModalLabel">Sell Gift Card</h4>
                </div>
                <div class="modal-body">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.</p>

                    <div class="alert alert-danger gcerror-con" style="display: none;">
                        <button data-dismiss="alert" class="close" type="button" tabindex="-1">×</button>
                        <span id="gcerror"></span>
                    </div>
                    <div class="form-group">
                        <label for="gccard_no">Card No</label> *
                        <div class="input-group">
                            <input type="text" name="gccard_no" value="" class="form-control" id="gccard_no">
                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                <a href="#" id="genNo" tabindex="-1"><i class="fa fa-cogs"></i></a>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="gcname" value="Gift Card" id="gcname">

                    <div class="form-group">
                        <label for="gcvalue">Value</label> *
                        <input type="text" name="gcvalue" value="" class="form-control" id="gcvalue">
                    </div>
                    <div class="form-group">
                        <label for="gcprice">Price</label> *
                        <input type="text" name="gcprice" value="" class="form-control" id="gcprice">
                    </div>
                    <div class="form-group">
                        <label for="gccustomer">Customer</label>
                        <input type="text" name="gccustomer" value="" class="form-control" id="gccustomer" tabindex="-1"
                            title="Customer" style="display: none;">
                    </div>
                    <div class="form-group">
                        <label for="gcexpiry">Expiry Date</label> <input type="text" name="gcexpiry" value="25/08/2024"
                            class="form-control date" id="gcexpiry">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="addGiftCard" class="btn btn-primary" tabindex="-1">Sell Gift
                        Card</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="mModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span aria-hidden="true"><i
                                class="fa fa-2x">×</i></span><span class="sr-only">Close</span></button>
                    <h4 class="modal-title" id="mModalLabel">Add Product Manually</h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <form class="form-horizontal" role="form">
                        <div class="form-group">
                            <label for="mcode" class="col-sm-4 control-label">Product Code *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mcode" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mname" class="col-sm-4 control-label">Product Name *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mname" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mtax" class="col-sm-4 control-label">Product Tax *</label>

                            <div class="col-sm-8">
                                <select name="mtax" id="mtax" class="form-control pos-input-tip">
                                    <option value="" selected="selected"></option>
                                    <option value="1">No Tax</option>
                                    <option value="2">VAT @10%</option>
                                    <option value="3">GST @6%</option>
                                    <option value="4">VAT @20%</option>
                                    <option value="5">VAT@2</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mquantity" class="col-sm-4 control-label">Quantity *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mquantity" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mdiscount" class="col-sm-4 control-label">Product Discount</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mdiscount" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mprice" class="col-sm-4 control-label">Unit Price *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mprice" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:25%;">Net Unit Price</th>
                                    <th style="width:25%;"><span id="mnet_price"></span></th>
                                    <th style="width:25%;">Product Tax</th>
                                    <th style="width:25%;"><span id="mpro_tax"></span></th>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="addItemManually" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="sckModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span aria-hidden="true">
                            <i class="fa fa-2x">×</i></span><span class="sr-only">Close</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();" tabindex="-1">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="mModalLabel">Shortcut Keys</h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <table class="table table-bordered table-striped table-condensed table-hover"
                        style="margin-bottom: 0px;">
                        <thead>
                            <tr>
                                <th>Shortcut Keys</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Ctrl+F3</td>
                                <td>Focus Add Item Input</td>
                            </tr>
                            <tr>
                                <td>Ctrl+Shift+M</td>
                                <td>Add Manual Item to Sale</td>
                            </tr>
                            <tr>
                                <td>Ctrl+Shift+C</td>
                                <td>Customer Input</td>
                            </tr>
                            <tr>
                                <td>Ctrl+Shift+A</td>
                                <td>Add Customer</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F11</td>
                                <td>Toggle Categories Slider</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F12</td>
                                <td>Toggle Subcategories Slider</td>
                            </tr>
                            <tr>
                                <td>F4</td>
                                <td>Cancel Sale</td>
                            </tr>
                            <tr>
                                <td>F7</td>
                                <td>Suspend Sale</td>
                            </tr>
                            <tr>
                                <td>F9</td>
                                <td>Print items list</td>
                            </tr>
                            <tr>
                                <td>F8</td>
                                <td>Finalize Sale</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F1</td>
                                <td>Today's Sale</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F2</td>
                                <td>Open Suspended Sales</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F10</td>
                                <td>Close Register</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="dsModal" tabindex="-1" role="dialog" aria-labelledby="dsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1">
                        <i class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="dsModalLabel">Edit Order Discount</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="order_discount">Order Discount</label>
                        <input type="text" name="order_discount" value="0" min="0"
                            class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                            id="order_discount" onclick="orderDiscountNull()">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateOrderDiscount" onClick="calculateTaxShippingDiscount()"
                        class="btn btn-primary" tabindex="-1">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="couponModal" tabindex="-1" role="dialog" aria-labelledby="couponModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1">
                        <i class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="couponModalLabel">Coupon</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="coupon_code">Coupon Code</label>
                        <input type="text" name="coupon_code" value=""
                            class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all" id="coupon_code"
                            onclick="couponNull()">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateCoupon" onclick="calculateCoupon()" class="btn btn-primary"
                        tabindex="-1">Add</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="sModal" tabindex="-1" role="dialog" aria-labelledby="sModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1">
                        <i class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="sModalLabel">Shipping</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="shipping_input">Shipping</label>
                        <input type="text" name="shipping_charge" value="0"
                            class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                            id="shipping_charge" onclick="shippingNull()">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateShipping" onclick="calculateTaxShippingDiscount()"
                        class="btn btn-primary" tabindex="-1">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="txModal" tabindex="-1" role="dialog" aria-labelledby="txModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1"><i
                            class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="txModalLabel">Edit Order Tax</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="taxes">Order Tax</label>
                        <select name="taxes" id="taxes_id" class="form-control pos-input-tip">
                            <option value="">No Tax</option>
                            @foreach ($data['taxes'] as $item)
                                <option value="{{ $item->id }}">{{ $item->rate }}</option>
                            @endforeach
                        </select>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateOrderTax" onClick="calculateTaxShippingDiscount()"
                        class="btn btn-primary" tabindex="-1">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="susModal" tabindex="-1" role="dialog" aria-labelledby="susModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1"><i
                            class="fa fa-2x">×</i></button>
                    <h4 class="modal-title" id="susModalLabel">Suspend Sale</h4>
                </div>
                <div class="modal-body">
                    <p>Please type reference note and submit to suspend this sale</p>

                    <div class="form-group">
                        <label for="reference_note">Reference Note</label> <input type="text" name="reference_note" value=""
                            class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                            id="reference_note" aria-haspopup="true" role="textbox">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div id="order_tbl"><span id="order_span"></span>
        <table id="order-table" class="table prT table-striped" style="margin-bottom:0;" width="100%"></table>
    </div>
    <div id="bill_tbl"><span id="bill_span"></span>
        <table id="bill-table" width="100%" class="table prT table-striped" style="margin-bottom:0;"></table>
        <table id="bill-total-table" class="table prT" style="margin-bottom:0;" width="100%"></table>
        <span id="bill_footer"></span>
    </div>
    <div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    </div>
    <div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" aria-hidden="true">
    </div>
    <div id="modal-loading" style="display: none;">
        <div class="blackbg"></div>
        <div class="loader"></div>
    </div>

    {{-- Start Customer Modal --}}
    <div class="modal fade" id="modalCustomerADD" role="dialog" aria-labelledby="modalCustomerADDLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content customer-glass-card">
                <div class="modal-header">
                    <div class="modal-header-content">
                        <div class="customer-modal-badge">
                            <i class="fa fa-user-plus"></i>
                        </div>
                        <div>
                            <h4 class="modal-title" id="modalCustomerADDLabel">Add Customer</h4>
                            <p class="modal-subtitle">Quickly register and link customer details to this sale</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body customer-modal-body">
                    <div class="row">
                        <!-- Name Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_name" class="glass-label">
                                <i class="fa fa-user"></i> Full Name <span class="required-star">*</span>
                            </label>
                            <div class="glass-input-wrap">
                                <input type="text" name="add_name" id="add_name" class="form-control glass-input" placeholder="e.g. John Doe" required autocomplete="off">
                            </div>
                            <small class="text-danger glass-error" id="add_error-name"></small>
                        </div>

                        <!-- Phone Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_phone" class="glass-label">
                                <i class="fa fa-phone"></i> Phone Number <span class="required-star">*</span>
                                <span class="phone-badge">11 Digits</span>
                            </label>
                            <div class="glass-input-wrap">
                                <input type="text" name="add_phone" id="add_phone" maxlength="11" minlength="11" pattern="[0-9]{11}"
                                    class="form-control glass-input" placeholder="01XXXXXXXXX"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" required autocomplete="off">
                            </div>
                            <span id="add_phone_error"></span>
                            <small class="text-danger glass-error" id="add_error-phone"></small>
                        </div>

                        <!-- Email Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_email" class="glass-label">
                                <i class="fa fa-envelope"></i> Email Address <span class="optional-label">(Optional)</span>
                            </label>
                            <div class="glass-input-wrap">
                                <input type="email" name="add_email" id="add_email" class="form-control glass-input" placeholder="customer@domain.com" autocomplete="off">
                            </div>
                            <span id="add_email_error"></span>
                            <small class="text-danger glass-error" id="add_error-email"></small>
                        </div>

                        <!-- District Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_district_id" class="glass-label">
                                <i class="fa fa-map-marker"></i> District <span class="required-star">*</span>
                            </label>
                            <div class="glass-select-wrap">
                                <select class="form-control glass-select select2" name="add_district_id" id="add_district_id"
                                    onChange="getArea()" required>
                                    <option value="">Select District</option>
                                    @foreach ($data['districts'] as $item)
                                        <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="text-danger glass-error" id="add_error-district"></small>
                        </div>

                        <!-- Area Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_area_id" class="glass-label">
                                <i class="fa fa-compass"></i> Area <span class="optional-label">(Optional)</span>
                            </label>
                            <div class="glass-select-wrap">
                                <span id="add_ar">
                                    <select class="form-control glass-select select2" id="add_area_id" name="add_area_id">
                                        <option value="">Select Area</option>
                                    </select>
                                </span>
                                <span id="add_area"></span>
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_address" class="glass-label">
                                <i class="fa fa-home"></i> Street Address <span class="required-star">*</span>
                            </label>
                            <div class="glass-input-wrap">
                                <input type="text" name="add_address" id="add_address" class="form-control glass-input" placeholder="House, Road, Block..." required autocomplete="off">
                            </div>
                            <small class="text-danger glass-error" id="add_error-address"></small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer customer-modal-footer">
                    <button type="button" class="btn btn-customer-cancel" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-customer-submit" onclick="saveCustomer()">
                        <i class="fa fa-check-circle"></i> Add Customer
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalCustomerEdit" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content customer-glass-card">
                <div class="modal-header">
                    <div class="modal-header-content">
                        <div class="customer-modal-badge" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <h4 class="modal-title">Update Customer Information</h4>
                            <p class="modal-subtitle">Modify customer profile details</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateCustomerFormModal" class="customer-modal-body"> </div>
                <div class="modal-footer customer-modal-footer">
                    <button type="button" class="btn btn-customer-cancel" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-customer-submit" onclick="updateCustomer()">
                        <i class="fa fa-check-circle"></i> Update Customer
                    </button>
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
                    $(document).ready(function () {
                        $('.tip').tooltip();
                    });
                </script>
            </div>
        </div>
    </div>
    </div>
    {{-- End Show Modal --}}

    {{-- Start Product Details Modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="productDetailsLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print</button>
                    <h4 class="modal-title" id="productDetailsLabel">Product Details</h4>
                </div>
                <div class="modal-body">
                    <div id="product_details_loading" style="text-align:center; padding:30px; display:none;">
                        <i class="fa fa-spinner fa-pulse fa-2x"></i>
                        <p>Loading product details...</p>
                    </div>
                    <span id="details_content"></span>
                </div>
            </div>
        </div>
    </div>
    {{-- End Product Details Modal --}}
@endsection

@push('styles')
    <link href="{{ asset('admin') }}/styles/helpers/select2.min.css" rel="stylesheet" />
    <style>
        #item-list.pos-item-list {
            height: 70vh !important;
            max-height: 70vh !important;
            min-height: 320px !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        #modalCustomerADD .modal-dialog,
        #modalCustomerEdit .modal-dialog {
            max-width: 640px !important;
            width: 94% !important;
            margin: 40px auto !important;
        }

        .customer-glass-card {
            background: rgba(255, 255, 255, 0.88) !important;
            backdrop-filter: blur(28px) saturate(200%) !important;
            -webkit-backdrop-filter: blur(28px) saturate(200%) !important;
            border: 1px solid rgba(255, 255, 255, 0.95) !important;
            border-radius: 22px !important;
            box-shadow:
                0 25px 65px -15px rgba(15, 23, 42, 0.35),
                0 0 0 1px rgba(255, 255, 255, 0.7) inset,
                0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
            overflow: hidden !important;
            position: relative !important;
        }

        .customer-glass-card::before {
            content: "";
            position: absolute;
            top: -70px;
            right: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.22) 0%, rgba(99, 102, 241, 0.12) 40%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .customer-glass-card::after {
            content: "";
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(20, 184, 166, 0.18) 0%, rgba(59, 130, 246, 0.1) 45%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .customer-glass-card .modal-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 18px 24px !important;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.75) 0%, rgba(241, 245, 249, 0.6) 100%) !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
            position: relative;
            z-index: 1;
        }

        .modal-header-content {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .modal-subtitle {
            font-size: 12.5px;
            color: #64748b;
            margin: 2px 0 0 0;
            font-weight: 500;
        }

        .customer-modal-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 50%, #6366f1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 19px;
            box-shadow: 0 6px 16px -2px rgba(14, 165, 233, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.4);
            flex-shrink: 0;
        }

        .customer-glass-card .modal-title {
            font-family: inherit;
            font-size: 18px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            letter-spacing: -0.02em;
            margin: 0 !important;
            line-height: 1.25 !important;
        }

        .customer-glass-card .modal-header .close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(241, 245, 249, 0.85) !important;
            border: 1px solid rgba(203, 213, 225, 0.8) !important;
            color: #475569 !important;
            opacity: 0.85;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            line-height: 1;
            padding: 0;
            margin: 0 !important;
            float: none !important;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        }

        .customer-glass-card .modal-header .close:hover {
            background: rgba(239, 68, 68, 0.12) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #ef4444 !important;
            opacity: 1;
            transform: rotate(90deg) scale(1.05);
        }

        .customer-modal-body {
            padding: 22px 24px 12px 24px !important;
            position: relative;
            z-index: 1;
            max-height: calc(88vh - 140px);
            overflow-y: auto;
        }

        .customer-modal-body::-webkit-scrollbar {
            width: 6px;
        }
        .customer-modal-body::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.5);
            border-radius: 8px;
        }

        .form-group-glass {
            margin-bottom: 16px !important;
        }

        .glass-label {
            display: flex;
            align-items: center;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            color: #334155 !important;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .glass-label i {
            font-size: 12px;
            color: #0284c7 !important;
            margin-right: 6px;
        }

        .glass-label .required-star {
            color: #ef4444;
            margin-left: 2px;
            font-size: 13px;
        }

        .glass-label .optional-label {
            font-size: 10.5px;
            color: #94a3b8;
            font-weight: 500;
            text-transform: none;
            margin-left: 5px;
        }

        .phone-badge {
            font-size: 9.5px;
            background: rgba(14, 165, 233, 0.12);
            color: #0284c7;
            padding: 2px 7px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: none;
            margin-left: 6px;
            border: 1px solid rgba(14, 165, 233, 0.25);
        }

        .customer-glass-card .form-control.glass-input,
        .customer-glass-card .form-control.glass-select {
            background: rgba(255, 255, 255, 0.8) !important;
            border: 1px solid rgba(203, 213, 225, 0.9) !important;
            border-radius: 11px !important;
            padding: 10px 14px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            font-weight: 500 !important;
            height: 42px !important;
            line-height: normal !important;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .customer-glass-card .form-control.glass-input:focus,
        .customer-glass-card .form-control.glass-select:focus {
            background: #ffffff !important;
            border-color: #0ea5e9 !important;
            box-shadow: 0 0 0 3.5px rgba(14, 165, 233, 0.2), inset 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            outline: none !important;
        }

        .customer-glass-card .form-control.glass-input::placeholder {
            color: #94a3b8 !important;
            font-size: 13px !important;
            font-weight: 400 !important;
        }

        /* Select2 Integration for Customer Glass Card */
        .customer-glass-card .select2-container {
            width: 100% !important;
        }
        .customer-glass-card .select2-container .select2-choice {
            background: rgba(255, 255, 255, 0.8) !important;
            border: 1px solid rgba(203, 213, 225, 0.9) !important;
            border-radius: 11px !important;
            height: 42px !important;
            line-height: 40px !important;
            padding: 0 12px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            font-weight: 500 !important;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .customer-glass-card .select2-container-active .select2-choice {
            border-color: #0ea5e9 !important;
            box-shadow: 0 0 0 3.5px rgba(14, 165, 233, 0.2) !important;
        }

        .customer-glass-card .select2-container .select2-choice .select2-arrow {
            background: transparent !important;
            border-left: none !important;
            padding-right: 8px !important;
        }

        /* ==========================================================================
           Select2 Dropdown Searchable Enhancements (Modals & POS)
           ========================================================================== */
        .select2-drop {
            z-index: 999999 !important;
            border-radius: 12px !important;
            border: 1px solid rgba(203, 213, 225, 0.9) !important;
            box-shadow: 0 16px 36px -4px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(255, 255, 255, 0.8) inset !important;
            overflow: hidden !important;
            background: #ffffff !important;
        }

        .select2-drop .select2-search {
            padding: 8px 10px !important;
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            display: block !important;
        }

        .select2-drop .select2-search input {
            height: 38px !important;
            line-height: 38px !important;
            padding: 6px 12px 6px 30px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            background: #ffffff url('{{ asset("admin/images/select2.png") }}') no-repeat 8px -23px !important;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.05) !important;
            box-sizing: border-box !important;
            transition: all 0.2s ease !important;
        }

        .select2-drop .select2-search input:focus {
            border-color: #0ea5e9 !important;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2) !important;
            outline: none !important;
        }

        .select2-drop .select2-results {
            max-height: 220px !important;
            padding: 4px !important;
            margin: 0 !important;
        }

        .select2-drop .select2-results .select2-result {
            margin-bottom: 2px;
        }

        .select2-drop .select2-results .select2-result-label {
            padding: 8px 12px !important;
            font-size: 13.5px !important;
            border-radius: 6px !important;
            color: #334155 !important;
            cursor: pointer;
        }

        .select2-drop .select2-results .select2-highlighted .select2-result-label {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%) !important;
            color: #ffffff !important;
        }

        .select2-drop .select2-no-results,
        .select2-drop .select2-searching {
            padding: 10px 12px !important;
            font-size: 13px !important;
            color: #64748b !important;
            background: transparent !important;
        }

        .glass-error {
            display: block;
            margin-top: 4px;
            font-size: 11.5px !important;
            font-weight: 600;
        }

        .customer-modal-footer {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 12px;
            padding: 16px 24px !important;
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.8) 0%, rgba(241, 245, 249, 0.85) 100%) !important;
            border-top: 1px solid rgba(226, 232, 240, 0.8) !important;
            position: relative;
            z-index: 1;
        }

        .btn-customer-cancel {
            background: rgba(255, 255, 255, 0.85) !important;
            border: 1px solid rgba(203, 213, 225, 0.9) !important;
            color: #475569 !important;
            border-radius: 12px !important;
            padding: 10px 18px !important;
            font-weight: 600 !important;
            font-size: 13.5px !important;
            transition: all 0.2s ease !important;
        }
        .btn-customer-cancel:hover {
            background: #ffffff !important;
            border-color: #94a3b8 !important;
            color: #0f172a !important;
            transform: translateY(-1px);
        }

        .btn-customer-submit {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%) !important;
            border: 1px solid rgba(37, 99, 235, 0.8) !important;
            color: #ffffff !important;
            border-radius: 12px !important;
            padding: 10px 22px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.01em;
            box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .btn-customer-submit:hover {
            background: linear-gradient(135deg, #0284c7 0%, #1d4ed8 100%) !important;
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.45) !important;
            transform: translateY(-1px);
        }
        .btn-customer-submit:active {
            transform: translateY(1px);
        }

        @media (max-width: 768px) {
            #modalCustomerADD .modal-dialog,
            #modalCustomerEdit .modal-dialog {
                width: 95% !important;
                margin: 12px auto !important;
            }
            .customer-modal-body {
                padding: 14px 16px !important;
            }
            .customer-glass-card .modal-header {
                padding: 12px 16px !important;
            }
            .customer-modal-footer {
                padding: 12px 16px !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        //$("#customer_id").select2();

        // Infinite scroll state for the product grid (49 items per page)
        var posPage = {{ $data['products']->currentPage() }};
        var posLastPage = {{ $data['products']->lastPage() }};
        var posHasMore = {{ $data['products']->hasMorePages() ? 'true' : 'false' }};
        var posLoading = false;
        var posFilter = {};
        var posXhr = null;
        var posScrollObserver = null;

        function getPosScrollRoot() {
            var el = document.getElementById('item-list');
            if (!el) {
                return null;
            }
            if (el.scrollHeight > el.clientHeight + 1) {
                return el;
            }
            return null;
        }

        function resetPosScrollTop() {
            var el = document.getElementById('item-list');
            if (el) {
                el.scrollTop = 0;
            }
        }

        function posNearBottom() {
            var el = document.getElementById('item-list');
            if (!el) {
                return false;
            }
            return (el.scrollTop + el.clientHeight) >= (el.scrollHeight - 100);
        }

        function ensurePosListFilled() {
            var el = document.getElementById('item-list');
            if (!el || posLoading || !posHasMore) {
                return;
            }
            if (el.scrollHeight <= el.clientHeight + 1) {
                loadMorePosProducts();
            }
        }

        function initPosScrollObserver() {
            var sentinel = document.getElementById('pos-scroll-sentinel');
            var list = document.getElementById('item-list');
            if (!sentinel || !list || typeof IntersectionObserver === 'undefined') {
                return;
            }

            if (posScrollObserver) {
                posScrollObserver.disconnect();
            }

            posScrollObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting && !posLoading && posHasMore) {
                        loadMorePosProducts();
                    }
                });
            }, {
                root: getPosScrollRoot(),
                rootMargin: '120px',
                threshold: 0
            });

            posScrollObserver.observe(sentinel);
        }

        function bindPosScrollEvents() {
            var $list = $('#item-list');
            $list.off('scroll.posInfinite').on('scroll.posInfinite', function () {
                if (posLoading || !posHasMore) {
                    return;
                }
                if (posNearBottom()) {
                    loadMorePosProducts();
                }
            });
        }

        function refreshPosScrollWatchers() {
            initPosScrollObserver();
            ensurePosListFilled();
        }

        function updatePosNavButtons() {
            $('#next').prop('disabled', !posHasMore || posLoading);
        }

        function loadPosProducts(append) {
            append = append || false;

            if (posLoading) {
                return;
            }
            if (append && !posHasMore) {
                return;
            }

            var requestPage = append ? posPage + 1 : posPage;
            var loadSucceeded = false;

            if (!append && posXhr) {
                posXhr.abort();
            }

            posLoading = true;
            updatePosNavButtons();
            if (append) {
                $('#pos-load-more').show();
            } else {
                $('#ajaxCall').css('display', 'block');
            }

            var data = $.extend({}, posFilter, { page: requestPage });
            posXhr = $.ajax({
                url: '{{ URL::route('admin.pos.get_products') }}',
                type: 'GET',
                data: data,
                dataType: 'json',
            })
                .done(function (resp) {
                    if (!resp || !resp.html) {
                        return;
                    }
                    if (append) {
                        $("#product-content").append(resp.html);
                    } else {
                        $("#product-content").html(resp.html);
                    }
                    posPage = parseInt(resp.page, 10) || requestPage;
                    posLastPage = parseInt(resp.lastPage, 10) || posLastPage;
                    posHasMore = resp.hasMore === true || posPage < posLastPage;
                    loadSucceeded = true;
                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    if (jqXHR.statusText === 'abort') {
                        return;
                    }
                    alert("server not responding....");
                })
                .always(function () {
                    posLoading = false;
                    posXhr = null;
                    $('#pos-load-more').hide();
                    $('#ajaxCall').css('display', 'none');
                    updatePosNavButtons();
                    if (loadSucceeded) {
                        refreshPosScrollWatchers();
                    }
                });
        }

        function resetPosProducts(filter) {
            posFilter = filter || {};
            posPage = 1;
            posHasMore = true;
            resetPosScrollTop();
            loadPosProducts(false);
        }

        function loadMorePosProducts() {
            loadPosProducts(true);
        }

        $(document).ready(function () {
            bindPosScrollEvents();
            refreshPosScrollWatchers();
        });

        // Product Details Modal — loads via AJAX (same as product/index page)
        function productDetails(productId) {
            $('#details_content').html('');
            $('#product_details_loading').show();
            $.ajax({
                url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
                data: { id: productId },
            })
                .done(function (data) {
                    $('#product_details_loading').hide();
                    $('#details_content').html(data.html);
                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    $('#product_details_loading').hide();
                    $('#details_content').html('<div class="alert alert-danger">Failed to load product details.</div>');
                });
        }

        function lockWarehouseWebId() {
            $('#warehouse_id').css('pointer-events', 'none').css('background-color', '#e9ecef');
            $('#web_id').css('pointer-events', 'none').css('background-color', '#e9ecef');
        }

        $(document).ready(function () {
            show_online_option();
            var titems = parseInt($('#titem').val());
            if (titems > 0) {
                lockWarehouseWebId();
            }

            // Prevent Bootstrap modal from stealing focus from Select2 search input
            if ($.fn.modal && $.fn.modal.Constructor) {
                $.fn.modal.Constructor.prototype.enforceFocus = function () {};
            }

            $('#add_district_id').select2({ width: '100%', placeholder: 'Select District' });
            $('#add_area_id').select2({ width: '100%', placeholder: 'Select Area' });

            $('#modalCustomerADD').on('shown.bs.modal', function () {
                $('#add_district_id').select2({ width: '100%', placeholder: 'Select District' });
                $('#add_area_id').select2({ width: '100%', placeholder: 'Select Area' });
            });
        });

        $('#pos-sale-form').on('submit', function () {
            $('#sale_note').val('');
            $('#staff_note').val('');
            localStorage.removeItem('posnote');
            localStorage.removeItem('staffnote');
        });

        function productByChange(id, type) {
            // console.log(id);
            resetPosProducts({
                id: id,
                type: type
            });
        }
        function categoryToggle(categoryId) {
            var subcats = $('#subcats-' + categoryId);
            var icon = $('#cat-icon-' + categoryId);
            if (subcats.is(':visible')) {
                subcats.slideUp(200);
                icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
            } else {
                // Close other open subcategories
                $('.subcategory-list').slideUp(200);
                $('.subsubcategory-list').slideUp(200);
                $('.category-parent .fa-chevron-up').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $('.subcategory-parent .fa-chevron-up').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                subcats.slideDown(200);
                icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }
        }

        function subCategoryToggle(subId) {
            var subsubcats = $('#subsubcats-' + subId);
            var icon = $('#subcat-icon-' + subId);
            if (subsubcats.is(':visible')) {
                subsubcats.slideUp(200);
                icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
            } else {
                // Close other open sub-subcategories at the same level
                $('.subsubcategory-list').slideUp(200);
                $('.subcategory-parent .fa-chevron-up').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                subsubcats.slideDown(200);
                icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }
        }

        function productByCategory(categoryId) {
            resetPosProducts({
                id: categoryId,
                type: 3
            });
        }

        function bindProductAutocomplete() {
            if ($("#add_item").length === 0) return;
            $("#add_item").autocomplete({
                minLength: 2,
                source: function (request, response) {
                    var warehouse_id = $('#warehouse_id').val();
                    if (warehouse_id == '') {
                        alert('Please Select Warehouse');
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
                autoFocus: true,
                select: function (event, ui) {
                    var product_id = ui.item.data;
                    var warehouse_id = $('#warehouse_id').val();
                    var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;

                    if (warehouse_id == 1 && !web_id) {
                        alert('Please Select Web Warehouse');
                        $("#add_item").val('');
                        return false;
                    }

                    var customer_id = $('#customer_id').val();
                    var titems = parseInt($('#titem').val());
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.pos.search_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            web_id: web_id,
                            sale_quantity: 1,
                            customer_id: customer_id,
                            type: 1
                        },
                        success: function (response) {
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                $('#cart_quantity').val(1);
                                var unit_price = (web_id == 2) ? response.price_2 : response.price;
                                var offer_price = (web_id == 2) ? response.offer_price_2 : response.offer_price;
                                var quantity = response.quantity;

                                var offer_start_date = Date.parse((web_id == 2) ? response.offer_start_date_2 : response.offer_start_date);
                                var offer_end_date = Date.parse((web_id == 2) ? response.offer_end_date_2 : response.offer_end_date);

                                var special_price = 0;
                                var special_price_start = 0;
                                var special_price_end = 0;
                                if (web_id == 2) {
                                    special_price = response.special_price_eu;
                                    special_price_start = Date.parse(response.special_price_start_date_eu);
                                    special_price_end = Date.parse(response.special_price_end_date_eu);
                                } else {
                                    special_price = response.special_price_sh;
                                    special_price_start = Date.parse(response.special_price_start_date_sh);
                                    special_price_end = Date.parse(response.special_price_end_date_sh);
                                }

                                var sale_price = unit_price;
                                if (special_price_start <= Date.now() && special_price_end >= Date.now() && special_price > 0) {
                                    sale_price = special_price;
                                } else if (offer_price > 0 && offer_start_date <= Date.now() && offer_end_date >= Date.now()) {
                                    sale_price = offer_price;
                                }

                                var sub_total = sale_price;
                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                if (ckdup) {
                                    var oldQty = $('#quantity_' + response.product_id + '').val();
                                    oldQty++;
                                    var total_amount = sale_price * oldQty;
                                    $('#subTotal_' + response.product_id + '').html(total_amount);
                                    $('#quantity_' + response.product_id + '').val(oldQty);
                                    sales_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                                                <td>
                                                                    <img src="${response.image}" alt="${response.name}" style="width: 50px; height: 50px;">
                                                                </td>
                                                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                                                    ${response.sku} - ${response.name}
                                                                    <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                                                    <input type="hidden" value="${response.product_id}" id="checkDuplicate_${response.product_id}" name="product_id[]">
                                                                </td>
                                                                <td class="text-center">
                                                                    <input type="text" id="net_price_${response.product_id}" name="net_price[]" value="${sale_price}" class="form-control" ${(warehouse_id == 1 ? 'readonly' : '')} onBlur="salePriceCheck(${response.product_id},${response.warehouse_id})">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="1" class="form-control"
                                                                    onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                                                </td>
                                                                <td class="text-right" id="subTotal_${response.product_id}">${sub_total}</td>
                                                                <td style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"></i>
                                                                </td>
                                                            </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                    lockWarehouseWebId();
                                    sales_get_total_amount_quantity();
                                }
                            }
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            });
        }

        function updateWarehouseOrWeb() {
            var warehouse_id = $('#warehouse_id').val();
            var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;
            var customer_id = $('#customer_id').val();
            var titems = parseInt(0);

            // 1. Fetch updated product grid
            resetPosProducts({
                warehouse_id: warehouse_id,
                web_id: web_id
            });

            // 2. Fetch updated cart products session prices and redraw
            $.ajax({
                type: "GET",
                url: '{{ URL::route('admin.pos.get_cart_products') }}',
                data: {
                    warehouse_id: warehouse_id,
                    web_id: web_id
                },
                success: function (response) {
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_sales_price = 0;
                    if (response == 0 || response.length == 0) {
                        $('#titems').html(0);
                        $('#titem').val(0);
                        $("#total_sales_qty").html(0);
                        $("#total_sales_price").html(0);
                        $("#item_count").html(0);
                        sales_get_total_amount_quantity();
                    } else {
                        $.each(response, function (key, value) {
                            $('#cart_quantity').val(1);
                            var unit_price = value.price;
                            var offer_price = value.offer_price;
                            var quantity = value.quantity;
                            var tax_rate = value.tax_rate;
                            var sale_price = value.sale_price;
                            var sub_total = sale_price * value.sale_quantity;

                            $('.ui-sortable').prepend(`<tr id="rowId_${value.product_id}">
                                                        <td>
                                                            <img src="${value.image}" alt="${value.name}" style="width: 50px; height: 50px;">
                                                        </td>
                                                        <td onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                                            ${value.sku} - ${value.name}
                                                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}" value="${value.product_id}">
                                                            <input type="hidden" value="${value.product_id}" id="checkDuplicate_${value.product_id}" name="product_id[]">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" id="net_price_${value.product_id}" name="net_price[]" value="${sale_price}" class="form-control" ${(warehouse_id == 1 ? 'readonly' : '')} onBlur="salePriceCheck(${value.product_id},${value.warehouse_id})">
                                                        </td>
                                                        <td>
                                                            <input type="number" name="quantity" id="quantity_${value.product_id}" value="${value.sale_quantity}" min="1" max="${value.quantity}" class="form-control"
                                                            onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})">
                                                        </td>
                                                        <td class="text-right" id="subTotal_${value.product_id}">${sub_total}</td>
                                                        <td style="width: 30px !important; text-align: center;">
                                                            <i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${value.product_id})"></i>
                                                        </td>
                                                    </tr>`);

                            var ntitems = titems + 1;
                            titems = ntitems;
                            total_qty = parseInt(total_qty) + parseInt(value.sale_quantity);
                            total_sales_price = parseInt(total_sales_price) + parseInt(sub_total);
                        });
                        $('#titems').html(titems);
                        $('#titem').val(titems);
                        $("#total_sales_qty").html(total_qty);
                        $("#total_sales_price").html(total_sales_price);
                        $("#item_count").html(total_qty);

                        sales_get_total_amount_quantity();
                    }
                }
            });
        }

        function addProduct(productId) {
            var product_id = productId;
            var warehouse_id = $('#warehouse_id').val();
            var web_id = 0;

            if (warehouse_id == 1) {
                web_id = $('#web_id').val();
                if (!web_id) {
                    alert('Please Select Web Warehouse');
                    return false;
                }
            }

            var customer_id = $('#customer_id').val();
            var titems = parseInt($('#titem').val()) || 0;

            if (warehouse_id == '') {
                alert('Please Select Warehouse');
            } else {
                if (warehouse_id) {
                    var readonlyAttr = (warehouse_id == 1) ? 'readonly' : '';
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.pos.search_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            web_id: web_id,
                            sale_quantity: 1,
                            customer_id: customer_id,
                            type: 1
                        },
                        success: function (response) {

                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                // Resolve sale price based on web channel and active offers/special prices
                                var unit_price, offer_price, sale_price, sub_total;

                                if (web_id == 2) {
                                    unit_price = parseFloat(response.price_2) || 0;
                                    offer_price = parseFloat(response.offer_price_2) || 0;
                                    var offer_start = Date.parse(response.offer_start_date_2);
                                    var offer_end = Date.parse(response.offer_end_date_2);
                                    var sp_start = Date.parse(response.special_price_start_date_eu);
                                    var sp_end = Date.parse(response.special_price_end_date_eu);
                                    var sp = parseFloat(response.special_price_eu) || 0;

                                    if (sp > 0 && sp_start <= Date.now() && sp_end >= Date.now()) {
                                        sale_price = sp;
                                    } else if (offer_price > 0 && offer_start <= Date.now() && offer_end >= Date.now()) {
                                        sale_price = offer_price;
                                    } else {
                                        sale_price = unit_price;
                                    }
                                } else {
                                    unit_price = parseFloat(response.price) || 0;
                                    offer_price = parseFloat(response.offer_price) || 0;
                                    var offer_start = Date.parse(response.offer_start_date);
                                    var offer_end = Date.parse(response.offer_end_date);
                                    var sp_start = Date.parse(response.special_price_start_date_sh);
                                    var sp_end = Date.parse(response.special_price_end_date_sh);
                                    var sp = parseFloat(response.special_price_sh) || 0;

                                    if (sp > 0 && sp_start <= Date.now() && sp_end >= Date.now()) {
                                        sale_price = sp;
                                    } else if (offer_price > 0 && offer_start <= Date.now() && offer_end >= Date.now()) {
                                        sale_price = offer_price;
                                    } else {
                                        sale_price = unit_price;
                                    }
                                }

                                // qty=1 on first add; sub_total formatted
                                sub_total = parseFloat(sale_price).toFixed(2);

                                var ckdup = $('#checkDuplicate_' + response.product_id).val();
                                if (ckdup) {
                                    // Product already in cart — increment qty and recalculate line total
                                    var oldQty = parseInt($('#quantity_' + response.product_id).val()) || 0;
                                    oldQty += 1;
                                    var newLineTotal = (parseFloat(sale_price) * oldQty).toFixed(2);
                                    $('#quantity_' + response.product_id).val(oldQty);
                                    $('#subTotal_' + response.product_id).html(newLineTotal);
                                    // cart_quantity stays the same (same number of unique products)
                                } else {
                                    // New product — add row to cart
                                    var readonlyAttr = (warehouse_id == 1) ? 'readonly' : '';
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                                                    <img src="${response.image}" alt="${response.name}" style="width: 50px; height: 50px;">
                                                                </td>
                                                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                                                    ${response.sku} - ${response.name}
                                                                    <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                                                </td>
                                                                <td class="text-center">
                                                                    <input type="text" id="net_price_${response.product_id}" name="net_price[]" value="${sale_price}" class="form-control" ${readonlyAttr} onBlur="salePriceCheck(${response.product_id},${response.warehouse_id})">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="1" max="${response.quantity}" class="form-control"
                                                                    onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                                                </td>
                                                                <td class="text-right" id="subTotal_${response.product_id}">${sub_total}</td>
                                                                <td style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                                                </td>
                                                            </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                    // Update cart_quantity (unique line count) for checkValue() validation
                                    $('#cart_quantity').val(ntitems);
                                    lockWarehouseWebId();
                                }

                            }
                            // Single call after all DOM updates — avoids double-AJAX race conditions
                            sales_get_total_amount_quantity();
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            }
        }

        function removeRow(id) {
            // console.log(id);
            var warehouse_id = $('#warehouse_id').val();
            if (warehouse_id == 1) {
                var web_id = $('#web_id').val();
            } else {
                var web_id = 0;
            }
            var titems = 0;
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.pos.product_delete') }}',
                data: {
                    product_id: id,
                    warehouse_id: warehouse_id,
                    web_id: web_id
                },
                success: function (response) {
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_sales_price = 0;
                    if (response == 0) {
                        // Cart is now empty — reset all counters and totals to zero
                        $('#titems').html(0);
                        $('#titem').val(0);
                        $('#cart_quantity').val(0);
                        $("#total_sales_qty").html(0);
                        $("#sales_total_qty").val(0);
                        $("#total_sales_price").html(0);
                        $("#sub_total_amount").val(0);
                        $("#total").html(0);
                        $("#gtotal").html(0);
                        $("#g_total").val(0);
                        $("#item_count").html(0);
                        $("#twt").html(0);
                        $("#amount_1").val(0);
                        $("#balance").html(0);
                        calculateTaxShippingDiscount();
                        grandTotal();
                        paidAmount();
                    } else {

                        // console.log(response);
                        $.each(response, function (key, value) {
                            // Use the stored sale_price from the cart record — do NOT re-derive from offer logic
                            // (offer dates may have changed since the item was added)
                            var sale_price = parseFloat(value.sale_price) || parseFloat(value.price) || 0;
                            var sale_qty = parseInt(value.sale_quantity) || 0;
                            var sub_total = sale_price * sale_qty;
                            // console.log(value.id);
                            $('.ui-sortable').prepend(`<tr id="rowId_${value.product_id}">
                                                        <td>
                                                            <img src="${value.image}" alt="${value.name}" style="width: 50px; height: 50px;">
                                                        </td>
                                                    <td onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                                            ${value.sku} - ${value.name}<input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}" value="${value.product_id}"></td>
                                                        <td class="text-center">
                                                            <input type="text" id="net_price_${value.product_id}" name="net_price[]" value="${sale_price}" class="form-control" ${(warehouse_id == 1 ? 'readonly' : '')} onBlur="salePriceCheck(${value.product_id},${value.warehouse_id})">
                                                        </td>
                                                        <td>
                                                            <input type="number" name="quantity" id="quantity_${value.product_id}" value="${value.sale_quantity}" min="1" max="${value.quantity}" class="form-control"
                                                            onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})">
                                                        </td>
                                                        <td class="text-right" id="subTotal_${value.product_id}">${sub_total.toFixed(2)}</td>
                                                        <td style="width: 30px !important; text-align: center;">
                                                            <i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${value.product_id})"><i>
                                                        </td>
                                                    </tr>`);

                            titems = titems + 1;
                            $('#titems').html(titems);
                            $('#titem').val(titems);
                            total_qty = parseInt(total_qty) + sale_qty;
                            total_sales_price = parseFloat(total_sales_price) + sub_total;
                        });
                        $("#total_sales_qty").html(total_qty);
                        $("#total_sales_price").html(total_sales_price.toFixed(2));
                        $("#item_count").html(total_qty);
                        // Update unique product count for checkValue() validation
                        $('#cart_quantity').val(titems);

                        sales_get_total_amount_quantity();
                    }
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }


        function salePriceCheck(id, warehouse_id) {
            if (warehouse_id == 1) {
                return;
            }
            var quantity = parseFloat($("#quantity_" + id).val()) || 0;
            var sale_price = parseFloat($("#net_price_" + id).val()) || 0;
            var sub_total = sale_price * quantity;

            // Update subTotal display immediately with correct formatted value
            $("#subTotal_" + id).html(sub_total.toFixed(2));

            var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;
            var customer_id = $('#customer_id').val();
            //git issue solved
            setTimeout(() => {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.pos.search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        web_id: web_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        customer_id: customer_id,
                        type: 3
                    },
                    success: function (response) {
                        // Re-read values after server save in case price was adjusted
                        var updated_price = parseFloat($("#net_price_" + id).val()) || 0;
                        var updated_qty = parseFloat($("#quantity_" + id).val()) || 0;
                        //alert(response.cost_price);
                        if (response.last_cost_price > updated_price) {
                            alert("Last Purchase price is less than sale price");
                            $("#net_price_" + id).val(response.last_cost_price);
                            $("#subTotal_" + id).html((response.last_cost_price * updated_qty).toFixed(2));

                            // Update server cart with the corrected price before fetching totals
                            $.ajax({
                                type: "get",
                                url: '{{ URL::route('admin.pos.search_product_details') }}',
                                data: {
                                    id: id,
                                    warehouse_id: warehouse_id,
                                    web_id: web_id,
                                    sale_price: response.last_cost_price,
                                    sale_quantity: updated_qty,
                                    customer_id: customer_id,
                                    type: 3
                                },
                                success: function () {
                                    sales_get_total_amount_quantity();
                                }
                            });
                        } else {
                            $("#subTotal_" + id).html((updated_price * updated_qty).toFixed(2));
                            sales_get_total_amount_quantity();
                        }
                    }
                });
            }, 500);
        }


        function maxMumQuentityCheck(id, warehouse_id) {

            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));

            // Use numeric comparison to avoid string comparison bugs
            if (parseInt($("#quantity_" + id + "").val()) > max) {
                $("#quantity_" + id + "").val(max);
                alert('Maximum Value is ' + max + '');
            } else if (parseInt($("#quantity_" + id + "").val()) < min) {
                $("#quantity_" + id + "").val(min);
            }

            // Parse as numbers to avoid string multiplication bugs
            var quantity = parseInt($("#quantity_" + id + "").val()) || 0;
            var sale_price = parseFloat($("#net_price_" + id + "").val()) || 0;

            // Update subtotal immediately so the UI feels instant
            $("#subTotal_" + id + "").html((sale_price * quantity).toFixed(2));

            if (warehouse_id == 3) {
                var customer_id = $('#customer_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.pos.search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        web_id: 0,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        customer_id: customer_id,
                        type: 2
                    },
                    success: function (result) {
                        // Re-read in case server adjusted the price
                        var updated_price = parseFloat($("#net_price_" + id + "").val()) || 0;
                        var updated_qty = parseInt($("#quantity_" + id + "").val()) || 0;
                        $("#subTotal_" + id + "").html((updated_price * updated_qty).toFixed(2));
                        sales_get_total_amount_quantity();
                    }
                });
            } else {
                var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;
                setTimeout(() => {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.pos.search_product_details') }}',
                        data: {
                            id: id,
                            warehouse_id: warehouse_id,
                            web_id: web_id,
                            sale_price: sale_price,
                            sale_quantity: quantity,
                            type: 2
                        },
                        success: function (result) {
                            // Parse tier thresholds as numbers for correct numeric comparisons
                            var tier_quantity_three = parseInt(result.tier_quantity_three) || 0;
                            var tier_quantity_two = parseInt(result.tier_quantity_two) || 0;
                            var tier_quantity_one = parseInt(result.tier_quantity_one) || 0;

                            var unit_price, resolved_price;

                            if (web_id == 2) {
                                unit_price = parseFloat(result.price_2) || 0;
                            } else {
                                unit_price = parseFloat(result.price) || 0;
                            }

                            // Numeric tier comparison (was string comparison before — wrong for multi-digit quantities)
                            if (quantity >= tier_quantity_three && tier_quantity_three > 0) {
                                resolved_price = parseFloat(result.tier_price_three) || sale_price;
                            } else if (quantity >= tier_quantity_two && tier_quantity_two > 0) {
                                resolved_price = parseFloat(result.tier_price_two) || sale_price;
                            } else if (quantity >= tier_quantity_one && tier_quantity_one > 0) {
                                resolved_price = parseFloat(result.tier_price_one) || sale_price;
                            } else {
                                resolved_price = parseFloat($("#net_price_" + id + "").val()) || sale_price;
                            }

                            var discount_price = (unit_price - resolved_price) * quantity;
                            var sub_total = resolved_price * quantity;

                            $("#net_price_" + id + "").val(resolved_price.toFixed(2));
                            if ($("#discount_" + id + "").length) {
                                $("#discount_" + id + "").html(discount_price.toFixed(2));
                            }
                            $("#subTotal_" + id + "").html(sub_total.toFixed(2));

                            sales_get_total_amount_quantity();
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }, 300);
            }
        }

        function sales_get_total_amount_quantity() {
            var warehouse_id = $('#warehouse_id').val();
            var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.pos.get_total_amount_quantity') }}',
                data: {
                    warehouse_id: warehouse_id,
                    web_id: web_id
                },
                success: function (result) {
                    var sale_qty = result.sale_quantity || 0;
                    var sale_amount = parseFloat(result.sale_amount) || 0;

                    $("#total_sales_qty").html(sale_qty);
                    $("#sales_total_qty").val(sale_qty);
                    $("#total_sales_price").html(sale_amount.toFixed(2));
                    $("#sub_total_amount").val(sale_amount);
                    $("#total").html(sale_amount.toFixed(2));
                    $("#item_count").html(sale_qty);

                    // grandTotal() will compute and set #gtotal, #twt, #balance correctly
                    calculateTaxShippingDiscount();
                    grandTotal();
                    paidAmount();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function grandTotal() {
            var shipping_charge = $("#shipping_charge").val() ? parseFloat($("#shipping_charge").val()) : 0;
            var order_discount = $("#order_discount").val() ? parseFloat($("#order_discount").val()) : 0;
            var coupon_discount = $("#coupon_discount").val() ? parseFloat($("#coupon_discount").val()) : 0;
            var tax_value = $("#tax_value").val() ? parseFloat($("#tax_value").val()) : 0;
            var sub_total_amount = parseFloat($('#sub_total_amount').val()) || 0;
            var coupon_type = $('#coupon_type_input').val();
            var warehouse_id = $('#warehouse_id').val();

            if (warehouse_id == 3) {
                shipping_charge = 0;
                $("#shipping_charge").val(0);
                $('#shipping').val(0);
                $("#tship").html(0);
            }

            if (coupon_type && coupon_type.toLowerCase().indexOf('freeshipping') !== -1) {
                // Effective shipping charge is 0 for free shipping
                shipping_charge = 0;
                $('#shipping').val(shipping_charge);
                $("#tship").html(shipping_charge);
            }

            var grand_total = (parseFloat(sub_total_amount) + shipping_charge + tax_value) - order_discount - coupon_discount;
            grand_total = grand_total.toFixed(2);

            $("#gtotal").html(grand_total);
            $("#g_total").val(grand_total);
            $("#twt").html(grand_total);
            $("#balance").html(grand_total);
            // $("#gtotal").html(sub_total_amount);
            // console.log('shipping_charge ' + shipping_charge);
            // console.log('order_discount ' + order_discount);

        }

        function paidAmount() {
            var paid = parseFloat($('#paid').val()) || 0;
            var total_amount = parseFloat($('#gtotal').html()) || 0;
            var total_due = (total_amount - paid).toFixed(2);

            if (paid <= total_amount) {
                $("#due").val(total_due);
            } else if (total_amount < paid) {
                alert('Paid Amount More Than Total Amount');
                $("#due").val(0);
            } else {
                $("#due").val(total_due);
            }

        }

        function calculateTaxShippingDiscount() {
            var tax = $("#taxes_id option:selected").text();
            if (tax == "No Tax") {
                tax_rate = parseInt(0);
            } else {
                tax_rate = parseInt(tax);
            }
            // alert(tax_rate);
            var sale_amount = parseFloat($("#sub_total_amount").val()) || 0;
            var total_tax = Math.ceil((sale_amount * tax_rate) / 100);
            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);

            var shipping_charge = parseInt($("#shipping_charge").val());
            if (isNaN(shipping_charge)) shipping_charge = 0;
            var warehouse_id = $('#warehouse_id').val();
            if (warehouse_id == 3) {
                shipping_charge = 0;
                $("#shipping_charge").val(0);
            }
            // console.log(shipping_charge);
            $("#tship").html(shipping_charge);
            $("#shipping").val(shipping_charge);

            var order_discount = parseFloat($("#order_discount").val()) || 0;
            $("#tds").html(order_discount.toFixed(2));
            $("#ord_discount").val(order_discount);

            grandTotal();
            paidAmount();

        }

        function checkValue() {
            if (typeof activeAjaxRequests !== 'undefined' && activeAjaxRequests > 0) {
                alert('Please wait for the background requests to complete.');
                return false;
            }
            var cart_quantity = $('#cart_quantity').val();
            var customer_id = $('#customer_id').val();
            if (customer_id == '') {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please Select Customer');
                } else {
                    alert('Please Select Customer');
                }
                if ($('#customer_id').hasClass('select2-hidden-accessible')) {
                    $('#customer_id').select2('open');
                } else {
                    $('#customer_id').focus();
                }
                return false;
            } else if (cart_quantity == 0) {
                if (typeof bootbox !== 'undefined') {
                    bootbox.alert('Please add product before payment. Thank you!');
                } else {
                    alert('Please add product before payment. Thank you!');
                }
                return false;
            } else {
                $('#paymentModal').modal('show');
            }
        }

        function checkSuspendValue() {
            var cart_quantity = $('#cart_quantity').val();
            if (cart_quantity == 0) {
                if (typeof bootbox !== 'undefined') {
                    bootbox.alert('Please add product before suspend. Thank you!');
                } else {
                    alert('Please add product before suspend. Thank you!');
                }
                return false;
            }
        }

        function saveSuspend() {
            var reference_note = $('#reference_note').val();
            var customer_id = $('#customer_id').val();
            var warehouse_id = $('#warehouse_id').val();
            var sales_total_qty = $('#sales_total_qty').val();
            var g_total = $('#g_total').val();
            // console.log(reference_note);
            $.ajax({
                type: "get",
                url: "{{ route('admin.pos.suspend_store') }}",
                data: {
                    reference_note,
                    customer_id,
                    warehouse_id,
                    sales_total_qty,
                    g_total,
                },
                dataType: "json",
                success: function (response) {
                    console.log(response.html);
                    $('#suspendModal').modal('hide');
                    $('#response_message').html(response.html);
                    window.location.reload();
                }
            });
        }

        function removePaymentSection(i) {

            // var currentPayment = parseInt($('#total_payment').val());
            // var minusPayment = parseInt($('#amount_' + i).val());

            // netPayment = currentPayment - minusPayment;

            // $('#total_payment').val(netPayment);
            // $('#total_paying').html(netPayment);

            // var grand_total = parseInt($('#g_total').val());
            // var balance = 0;
            // balance = grand_total - netPayment;
            // $('#balance').html(balance);

            $('.well_' + i).remove();
            $('#close_' + i).remove();
            var total_payment_number = $('#total_payment_number').val();
            $('#total_payment_number').val(parseInt(total_payment_number) - 1);
            paymentCalculation(1);
        }

        var inc = 1;

        function addMorePayment() {
            var totalPayment = 0;
            for (let index = 1; index <= inc; index++) {
                totalPayment = parseInt($('#amount_' + index + '').val());
                // alert(totalPayment);
                if (!totalPayment) {
                    alert('Please add amount value!!');
                    return false;
                }
            }
            inc++;
            // alert(inc);
            $('#multi-payment').append(
                `<button type="button"  id="close_${inc}" onClick="removePaymentSection(${inc})" class="close close-payment" style="margin: -10px 0px 0 0;">
                                                <i class="fa fa-2x">×</i>
                                        </button>
                                        <div class="well well-sm well_${inc}">
                                            <div class="payment">
                                                <input type="hidden" id="increment_${inc}" name="increment" value="${inc}">
                                                <div class="row">
                                                    <div class="col-sm-5">
                                                        <div class="form-group">
                                                            <label for="amount_${inc}">Amount *</label>
                                                            <input name="amount[]" type="number" id="amount_${inc}" onkeyup="paymentCalculation(${inc})"
                                                            onclick="paymentCalculation(${inc})" class="form-control"  value="0" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-5 col-sm-offset-1">
                                                        <div class="form-group">
                                                            <label for="paid_by_${inc}">Paying by</label>
                                                            <select name="paid_by[]" id="paid_by_${inc}" onchange="payingBy(${inc})"
                                                                class="form-control paid_by">
                                                                <option value="Cash">Cash</option>
                                                                <option value="Bkash">Bkash</option>
                                                                <option value="Nagad">Nagad</option>
                                                                <option value="Rocket">Rocket</option>
                                                                <option value="Gift Card">Gift Card</option>
                                                                <option value="Credit Card">Credit Card</option>
                                                                <option value="Cheque">Cheque</option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-11">
                                                        <div class="form-group">
                                                            <span id="changable-field_${inc}"></span>

                                                            <label for="payment_note">Payment Note</label>
                                                            <textarea name="note[]" id="payment_note_${inc}"
                                                                class="pa form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
                                                                aria-haspopup="true" role="textbox"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`
            );
            var total_payment_number = $('#total_payment_number').val();
            $('#total_payment_number').val(parseInt(total_payment_number) + 1);
            // console.log(total_number_payment);
        }

        function payingBy(inc) {
            var paid_by = document.getElementById('paid_by_' + inc).value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'Credit Card') {
                ht = `<div class="pcc_${inc}">
                                                <div class="form-group">
                                                    <input name="pcc_no[]" type="text" id="pcc_no_${inc}" class="form-control" placeholder="Credit Card No" required>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input name="pcc_holder[]" type="text" id="pcc_holder_${inc}" class="form-control" placeholder="Holder Name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input type="text" name="phone[]" id="phone_${inc}" class="form-control" placeholder="Phone Number" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="hidden" id="cheque_no_${inc}" name="cheque_no[]" value="">
                                                <input type="hidden" id="gift_card_no_${inc}" name="gift_card_no[]" value="">
                                                <input type="hidden" id="mobile_banking_${inc}" name="mobile_banking[]" value="">
                                            </div>`;
                $("#changable-field_" + inc).html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="pcheque_${inc}">
                                                <div class="form-group">
                                                    <label for="cheque_no_${inc}">Cheque No *</label>
                                                    <input name="cheque_no[]" type="text" id="cheque_no_${inc}" class="form-control cheque_no" required>
                                                </div>
                                                <input type="hidden" id="pcc_no_${inc}" name="pcc_no[]" value="">
                                                <input type="hidden" id="pcc_holder_${inc}" name="pcc_holder[]" value="">
                                                <input type="hidden" id="phone_${inc}" name="phone[]" value="">
                                                <input type="hidden" id="gift_card_no_${inc}" name="gift_card_no[]" value="">
                                                <input type="hidden" id="mobile_banking_${inc}" name="mobile_banking[]" value="">
                                            </div>`;
                $("#changable-field_" + inc).html(ht);
            } else if (paid_by == 'Gift Card') {
                ht = `<div class="form-group gc_${inc}">
                                                    <label for="gift_card_no_${inc}">Gift Card No *</label>
                                                    <input name="gift_card_no[]" type="text" id="gift_card_no_${inc}"
                                                        class="pa form-control" required>
                                                    <input type="hidden" id="pcc_no_${inc}" name="pcc_no[]" value="">
                                                    <input type="hidden" id="pcc_holder_${inc}" name="pcc_holder[]" value="">
                                                    <input type="hidden" id="phone_${inc}" name="phone[]" value="">
                                                    <input type="hidden" id="cheque_no_${inc}" name="cheque_no[]" value="">
                                                    <input type="hidden" id="mobile_banking_${inc}" name="mobile_banking[]" value="">
                                                </div>`;
                $("#changable-field_" + inc).html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group">
                                                <label for="mobile_banking__${inc}">Transaction No *</label>
                                                <input name="mobile_banking[]" type="number" id="mobile_banking_${inc}" class="form-control" placeholder="Enter Transaction Number" required>
                                                <input type="hidden" id="pcc_no_${inc}" name="pcc_no[]" value="">
                                                <input type="hidden" id="pcc_holder_${inc}" name="pcc_holder[]" value="">
                                                <input type="hidden" id="phone_${inc}" name="phone[]" value="">
                                                <input type="hidden" id="cheque_no_${inc}" name="cheque_no[]" value="">
                                                <input type="hidden" id="gift_card_no_${inc}" name="gift_card_no[]" value="">
                                            </div>`;
                $("#changable-field_" + inc).html(ht);
            } else {
                ht = ``;
                $("#changable-field_" + inc).html(ht);
            }
        }


        function paymentCalculation(i) {
            // alert(i);
            setTimeout(() => {
                var total_payment_number = $('#total_payment_number').val();
                var totalPayment = 0;
                for (let index = 1; index <= total_payment_number; index++) {
                    totalPayment += parseInt($('#amount_' + index + '').val());
                }
                // alert(totalPayment);
                // $("input[class *= 'pa']").each(function() {
                //     totalPayment += +$(this).val();
                // });
                $(".pa").each(function () {
                    totalPayment += +$(this).val();
                });
                $('#total_payment').val(totalPayment);
                $('#total_paying').html(totalPayment);

                var grand_total = parseInt($('#g_total').val());
                var balance = parseInt(0);
                balance = grand_total - totalPayment;

                $('#balance').html(balance);

            }, 500);

        }

        function shippingNull() {
            document.getElementById("shipping_charge").value = "";
        }

        function couponNull() {
            // No reset needed here usually, but if needed logic can go here
            document.getElementById("coupon_code").value = "";
        }

        function orderDiscountNull() {
            document.getElementById("order_discount").value = "";
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        // Bind product autocomplete on load so pasted input works immediately
        bindProductAutocomplete();

        // Use 'input' event to catch typing, paste, and autofill
        $('#add_item').on('input', function () {
            if ($(this).val().length > 2) {
                $("#add_item").autocomplete("search", $(this).val());
            }
        });

        $("#phone").keyup(function () {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'customers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function (res) {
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

            // clear old errors
            $('.text-danger').text('');
            $('#ajaxCall').css('display', 'block');

            var name = $('#add_name').val().trim();
            var email = $('#add_email').val().trim();
            var phone = $('#add_phone').val().trim();
            var address = $('#add_address').val().trim();
            var district = $('#add_district_id').val().trim();
            var area = $('#add_area_id').val().trim();

            let hasError = false;

            if (name === '') {
                $('#add_error-name').text('Name is required');
                hasError = true;
            }

            if (phone === '') {
                $('#add_error-phone').text('Phone is required');
                hasError = true;
            } else if (!/^\d{11}$/.test(phone)) {
                $('#add_error-phone').text('Phone must be exactly 11 digits');
                hasError = true;
            }

            if (address === '') {
                $('#add_error-address').text('address is required');
                hasError = true;
            }

            if (district === '') {
                $('#add_error-district').text('District is required');
                hasError = true;
            }

            if (hasError) return;

            $.ajax({
                type: "GET",
                url: "{{ route('admin.customer.store_from_pos') }}",
                data: { name, email, phone, address, district, area },
                dataType: "json",
                success: function (response) {
                    $('#modalCustomerADD').modal('hide');
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Customer registered and selected successfully');
                    }
                    $('#add_name, #add_email, #add_phone, #add_address').val('');
                    $('#add_district_id').val('').trigger('change');
                    var defaultAreaHt = '<select class="form-control glass-select select2" id="add_area_id" name="add_area_id"><option value="">Select Area</option></select>';
                    $('#add_ar').html(defaultAreaHt);
                    $('#add_area').html('');
                    $('#add_ar #add_area_id').select2({ width: '100%', placeholder: 'Select Area' });
                    $('#name, #email, #phone, #address, #district').val('');
                    // $("#add_customer_span").html(response.html);

                    // Directly update the existing inputs to preserve autocomplete binding
                    $("#add_customer").val(response.customer_name);
                    $("#customer_id").val(response.customer_id);

                    $('#ajaxCall').css('display', 'none');

                    // Call getCustomer to update shipping and UI details
                    getCustomer();
                    // updateShippingByDistrict(district);
                },
                error: function (xhr) {
                    // Laravel validation errors
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.name) $('#error-name').text(errors.name[0]);
                        if (errors.email) $('#error-email').text(errors.email[0]);
                        if (errors.phone) $('#error-phone').text(errors.phone[0]);
                        if (errors.address) $('#error-address').text(errors.address[0]);
                        if (errors.district) $('#error-district').text(errors.district[0]);
                    }
                }
            });
        }


        function getCustomer() {
            var customerId = '';
            if ($("#customer_id_select").length > 0) {
                customerId = $("#customer_id_select").children("option:selected").val();
            }
            if (!customerId) {
                customerId = $("#customer_id").val();
            }

            $("#getCustomerId").val(customerId);

            updateShippingByDistrict(null, customerId);

            //alert(customerId);
            if (customerId == '' || customerId == null) {
                alert('Select Any Customer');
            } else {
                $.ajax({
                    url: '{{ URL::route('admin.customer.edit_store_from_pos', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId
                    },

                })

                    .done(function (data) {

                        $("#UpdateCustomerFormModal").html(data.html);

                        // console.log(data);
                        $("#UpdateCustomerFormModal .select2").select2();

                    })
                    .fail(function (jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })

                $.ajax({
                    url: '{{ URL::route('admin.customers.show', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId,

                    },

                })

                    .done(function (data) {

                        $("#customer_details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function (jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })

                $.ajax({
                    url: '{{ URL::route('admin.customer.get_customer_details', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId,

                    },

                })

                    .done(function (data) {
                        $("#customer_details_short").html(data.html);
                        // console.log(data);

                    })
                    .fail(function (jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })


            }
        }

        function updateCustomer() {
            // $('#saleCuatomerForm').submit();
            var name = $('#edit_name').val();
            var email = $('#edit_email').val();
            var phone = $('#edit_phone').val();
            var password = '';//$('#edit_password').val();
            var address = $('#edit_address').val();
            var district_id = $('#edit_district_id option:selected').val();
            var area_id = $('#edit_area_id option:selected').val();
            var zip = $('#edit_postal').val();
            var customer_id = $('#customer_id').val();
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
                success: function (response) {
                    // console.log(response);
                    $('#modalCustomerEdit').modal('hide');
                    $('#customer_section').html('');
                    //$('#replace_customer_section').html(response.html);

                    // Update the customer input fields
                    $("#add_customer").val(response.customer_name);
                    $("#customer_id").val(response.customer_id);

                    // Call getCustomer to update shipping and UI details
                    getCustomer();
                }
            });
        }


        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            if (!district_id) {
                var emptyHt = '<select class="form-control glass-select select2" name="area_id" id="edit_area_id"><option value="">Select Area</option></select>';
                $('#ar_modal').html('');
                $('#area_modal').html(emptyHt);
                $('#area_modal #edit_area_id').select2({ width: '100%', placeholder: 'Select Area' });
                return;
            }
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function (response) {
                    var ht = '<select class="form-control glass-select select2" name="area_id" id="edit_area_id">';
                    ht += '<option value="">Select Area</option>';
                    if (response.area && response.area.length > 0) {
                        $.each(response.area, function (key, value) {
                            ht += '<option value="' + value.id + '">' + value.name + '</option>';
                        });
                    }
                    ht += '</select>';
                    $('#ar_modal').html('');
                    $('#area_modal').html(ht);
                    $('#area_modal #edit_area_id').select2({
                        width: '100%',
                        placeholder: 'Select Area'
                    });
                }
            });
        }

        function getArea() {
            var district_id = $('#add_district_id').val();
            if (!district_id) {
                var emptyHt = '<select class="form-control glass-select select2" name="add_area_id" id="add_area_id"><option value="">Select Area</option></select>';
                $('#add_ar').html('');
                $('#add_area').html(emptyHt);
                $('#add_area #add_area_id').select2({ width: '100%', placeholder: 'Select Area' });
                return;
            }
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function (response) {
                    var ht = '<select class="form-control glass-select select2" name="add_area_id" id="add_area_id">';
                    ht += '<option value="">Select Area</option>';
                    if (response.area && response.area.length > 0) {
                        $.each(response.area, function (key, value) {
                            ht += '<option value="' + value.id + '">' + value.name + '</option>';
                        });
                    }
                    ht += '</select>';
                    $('#add_ar').html('');
                    $('#add_area').html(ht);
                    $('#add_area #add_area_id').select2({
                        width: '100%',
                        placeholder: 'Select Area'
                    });
                }
            });
        }

        function show_online_option() {
            var warehouse_id = $('#warehouse_id').val();
            var we_option_html = `
                                        <select name="web_id" id="web_id" required="required" onchange="updateWarehouseOrWeb();" class="form-control pos-input-tip">
                                            <option value="">Select Warehouse</option>
                                            <option value="1">Savers Hall</option>
                                            <option value="2" selected>Eurasia Supplies</option>
                                            <option value="3">Azan Wholesale</option>
                                        </select>
                                        `;
            if (warehouse_id == 1) {
                $('#show_web_option').html(we_option_html);
                $('input[id^="net_price_"]').prop('readonly', true);
                //bindProductAutocomplete();
            } else {
                $('#show_web_option').html('');
                if (warehouse_id == 3) {
                    $('input[id^="net_price_"]').prop('readonly', false);
                    // bindProductAutocomplete();
                }
            }
            updateWarehouseOrWeb();
        }
    </script>
    <script>
        $("#add_customer").autocomplete({

            minLength: 2,
            source: function (request, response) {

                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.customer.search_product_for_people') }}',
                    data: {
                        term: request.term
                    },
                    success: function (data) {
                        if (data.length === 1 && data[0].data === 0) {
                            response([{ label: 'Add "' + request.term + '" as new customer', data: 'new_customer', phone: request.term }]);
                        } else {
                            response(data);
                        }
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            },

            autoFocus: true,
            open: function (event) { },
            close: function () { },
            focus: function (event, ui) {

            },
            open: function () {

            },
            select: function (event, ui) {

                if (ui.item.data === 'new_customer') {
                    $('#add_customer').val('');
                    $('#customer_id').val('');

                    // Check if the typed term is a phone number (mostly digits/symbols) or a name
                    var term = ui.item.phone; // term typed by the user
                    var isPhone = /^[0-9\+\-\s]+$/.test(term);

                    if (isPhone) {
                        $('#add_phone').val(term);
                        $('#add_name').val('');
                    } else {
                        $('#add_name').val(term);
                        $('#add_phone').val('');
                    }

                    // Fix target IDs to point to the Add Customer modal fields
                    $('#add_address').val('SKS Tower');
                    $('#add_district_id').html('<option value="65">Dhaka Inside</option>');
                    $('#add_area_id').html('<option value="560">Mohakhali DOSH</option>');

                    $('#modalCustomerADD').modal('show');
                    return false;
                }

                var customer_id = ui.item.data;
                $("#customer_id").val(customer_id);
                getCustomer();
            }
        });

        var timeout = null;
        $("#product_search").keyup(function () {
            var warehouse_id = $('#warehouse_id').val();
            if (warehouse_id == 1) {
                var web_id = $('#web_id').val();
            } else {
                var web_id = 0;
            }
            var keyword = $(this).val();
            // Clear previous timeout
            if (timeout) {
                clearTimeout(timeout);
            }
            // Set new timeout
            timeout = setTimeout(function () {
                resetPosProducts({
                    keyword: keyword,
                    warehouse_id: warehouse_id,
                    web_id: web_id
                });
            }, 500); // 500ms delay
        });

        var brandTimeout = null;
        $("#brand_search").keyup(function () {
            var keyword = $(this).val();
            // Clear previous timeout
            if (brandTimeout) {
                clearTimeout(brandTimeout);
            }
            // Set new timeout
            brandTimeout = setTimeout(function () {
                $.ajax({
                    url: '{{ route('admin.pos.get_brands') }}',
                    type: 'GET',
                    data: { keyword: keyword },
                    success: function (data) {
                        $("#brand-content").html(data.html);
                    }
                });
            }, 500);
        });

        var categoryTimeout = null;
        $("#category_search").keyup(function () {
            var keyword = $(this).val();
            if (categoryTimeout) {
                clearTimeout(categoryTimeout);
            }
            categoryTimeout = setTimeout(function () {
                $.ajax({
                    url: '{{ route('admin.pos.get_categories') }}',
                    type: 'GET',
                    data: { keyword: keyword },
                    success: function (data) {
                        $("#category-content").html(data.html);
                    }
                });
            }, 500);
        });

        function calculateCoupon() {
            var coupon_code = $('#coupon_code').val();
            var customer_id = $('#customer_id').val();
            var amount = $('#sub_total_amount').val();

            if (coupon_code == '') {
                alert('Please enter coupon code');
                return;
            }

            $.ajax({
                type: "GET",
                url: "{{ route('admin.pos.check_coupon') }}",
                data: {
                    coupon_code: coupon_code,
                    customer_id: customer_id,
                    amount: amount
                },
                dataType: "json",
                success: function (response) {
                    if (response.status) {
                        $('#coupon_discount').val(response.discount);
                        $('#coupon_code_input').val(coupon_code);
                        $('#coupon_type_input').val(response.coupon_type);
                        if (response.coupon_type.toLowerCase().indexOf('freeshipping') !== -1) {
                            $('#shipping').val(0);
                            $('#tship').html(0);
                        }
                        $('#coupon_code_display').html(coupon_code);
                        $('#coupon_discount_display').html(response.discount);
                        $('#couponModal').modal('hide');

                        grandTotal();
                        //alert(response.message);
                    } else {
                        $('#coupon_discount').val(0);
                        $('#coupon_code_input').val('');
                        $('#coupon_type_input').val('');
                        $('#coupon_code_display').html('');
                        $('#coupon_discount_display').html(0.00);
                        grandTotal();
                        alert(response.message);
                    }
                }
            });
        }

        function updateShippingByDistrict(district_id = null, customer_id = null) {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.pos.get_shipping_charge') }}",
                data: {
                    district_id: district_id,
                    customer_id: customer_id
                },
                dataType: "json",
                success: function (response) {
                    $('#shipping_charge').val(response.charge);
                    $('#tship').html(response.charge);
                    $('#shipping').val(response.charge);
                    calculateTaxShippingDiscount();
                }
            });
        }

        var activeAjaxRequests = 0;

        $(document).ajaxSend(function (event, jqxhr, settings) {
            activeAjaxRequests++;
            $('#ajaxCall').show();
            // Disable all inputs and buttons to prevent overlapping actions
            $('#pos-sale-form input:not(#add_item):not(#product_search):not(#add_customer), #pos-sale-form select, #pos-sale-form button:not(#add_item), .btn-prni, .cat-child').css('pointer-events', 'none').prop('readonly', true);
            $('.btn-prni, .cat-child, #payment, #submit-sale').prop('disabled', true);
        });

        $(document).ajaxComplete(function (event, jqxhr, settings) {
            activeAjaxRequests--;
            if (activeAjaxRequests <= 0) {
                activeAjaxRequests = 0;
                $('#ajaxCall').hide();
                // Re-enable inputs and buttons
                $('#pos-sale-form input:not(#add_item):not(#product_search):not(#add_customer), #pos-sale-form select, #pos-sale-form button:not(#add_item), .btn-prni, .cat-child').css('pointer-events', 'auto').prop('readonly', false);
                $('.btn-prni, .cat-child, #payment, #submit-sale').prop('disabled', false);

                // If warehouse_id is 1, keep the price inputs readonly
                if ($('#warehouse_id').val() == 1) {
                    $('input[name="net_price[]"]').prop('readonly', true);
                }
            }
        });



    </script>
@endpush

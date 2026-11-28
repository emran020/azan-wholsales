@extends('admin.layouts.master_pos')
@section('title')
    Pos Sales List
@endsection
@section('content')
    @php
        $warehouse_customer_data = $data['warehouse_customer'] ?? app(\App\Services\Pos\PosCacheService::class)->getWarehouseCustomer();
        $cart_items = $data['cart_products'] ?? app(\App\Services\Pos\PosCacheService::class)->getCartProducts();
        $cachedCustomerId = $warehouse_customer_data['customer_id'] ?? request()->customer_id;
        $cachedCustomerName = $warehouse_customer_data['customer_name'] ?? request()->name;
        $cachedWarehouseId = $warehouse_customer_data['warehouse_id'] ?? null;
        $cachedWebId = $warehouse_customer_data['web_id'] ?? null;
        $warehouseId = $data['warehouse_id'] ?? ($cachedWarehouseId ?? (Auth::user()->warehouse_id ?? null));
        $hasCartItems = !empty($cart_items);
        $hasCustomer = !empty($cachedCustomerId);
        $hasCache = $hasCartItems || $hasCustomer;
    @endphp
    <div id="ajaxCall" style="display: none;"><i class="fa fa-spinner fa-pulse"></i></div>
    <div id="wrapper">
        @include('admin.partials.pos-header')
        <div id="content">
            <div class="c1">
                <div class="pos">
                    <div id="posMobileTabs" class="pos-mobile-nav">
                        <button type="button" class="pos-mob-btn active" id="posTabBtnCatalog"
                            onclick="switchMobilePosTab('catalog')">
                            <i class="fa fa-th-large"></i> Products
                        </button>
                        <button type="button" class="pos-mob-btn" id="posTabBtnCart" onclick="switchMobilePosTab('cart')">
                            <i class="fa fa-shopping-cart"></i> Cart (<span
                                id="mobCartBadge">{{ $data['item_count'] ?? (count($cart_items ?? [])) }}</span>)
                        </button>
                    </div>
                    <div id="pos" class="mobile-view-catalog">
                        <div id="cp">
                            <div id="cpinner">
                                <div class="quick-menu">
                                    <div id="proContainer">
                                        <div style="margin-bottom: 8px;">
                                            <div class="pos-glass-group pos-catalog-search-group">
                                                <span class="pos-glass-lead-addon pos-catalog-lead-icon"
                                                    title="Search Product Catalog">
                                                    <i class="fa fa-search"></i>
                                                </span>
                                                <input type="text" class="form-control pos-glass-input" id="product_search"
                                                    placeholder="Search Product...">
                                            </div>
                                        </div>
                                        <div id="ajaxproducts">
                                            <div id="item-list" class="pos-item-list">
                                                <div id="product-content">
                                                    @foreach ($data['products'] as $item)
                                                        @php
                                                            $posImage = $item->resolveFeatureImage();
                                                            $whId = $data['warehouse_id'] ?? ($cachedWarehouseId ?? (Auth::user()->warehouse_id ?? 1));
                                                            $selectedPrice = $item->productPrices->firstWhere('warehouse_id', $whId);
                                                            $qty = ($whId == 1) ? $item->productPrices->sum('quantity') : ($selectedPrice ? $selectedPrice->quantity : 0);
                                                            $price = $selectedPrice ? $selectedPrice->price : ($item->productPrices->first()->price ?? 0);
                                                        @endphp
                                                        @if ($qty > 0)
                                                            <button type="button" onclick="addProduct({{ $item->id }})"
                                                                title="{{ $item->name }}"
                                                                class="btn-prni btn-default product pos-tip">
                                                                <div class="p-thumb-wrap">
                                                                    <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                                                                        alt="{{ $item->name }}" class="p-thumb">
                                                                    @if($item->weight)
                                                                        <span class="p-weight">{{ $item->weight }}</span>
                                                                    @endif
                                                                </div>
                                                                <div class="p-title" title="{{ $item->name }}">{{ $item->name }}
                                                                </div>
                                                                @if(!empty($item->sku))
                                                                    <div class="p-sku" title="{{ $item->sku }}">{{ $item->sku }}</div>
                                                                @endif
                                                                <div class="p-footer">
                                                                    @if ($whId != 1)
                                                                        <span class="p-price">৳{{ $price }}</span>
                                                                    @endif
                                                                    <span
                                                                        class="p-stock {{ $qty > 5 ? 'stk-ok' : 'stk-low' }}">{{ $whId == 1 ? 'Stock: ' . $qty : 'Stk: ' . $qty }}</span>
                                                                </div>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                onclick="alert('{{ addslashes($item->name) }} is out of stock.');"
                                                                title="{{ $item->name }}"
                                                                class="btn-prni btn-default product pos-tip out-of-stock">
                                                                <div class="p-thumb-wrap">
                                                                    <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                                                                        alt="{{ $item->name }}" class="p-thumb">
                                                                    <span class="p-badge-oos">Out</span>
                                                                    @if($item->weight)
                                                                        <span class="p-weight">{{ $item->weight }}</span>
                                                                    @endif
                                                                </div>
                                                                <div class="p-title" title="{{ $item->name }}">{{ $item->name }}
                                                                </div>
                                                                @if(!empty($item->sku))
                                                                    <div class="p-sku" title="{{ $item->sku }}">{{ $item->sku }}</div>
                                                                @endif
                                                                <div class="p-footer">
                                                                    @if ($whId != 1)
                                                                        <span class="p-price">৳{{ $price }}</span>
                                                                    @endif
                                                                    <span
                                                                        class="p-stock stk-zero">{{ $whId == 1 ? 'Stock: 0' : 'Stk: 0' }}</span>
                                                                </div>
                                                            </button>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div id="pos-load-more"
                                                    style="display:none; text-align:center; padding:10px; clear:both;">
                                                    <i class="fa fa-spinner fa-pulse"></i> Loading more products...
                                                </div>
                                                <div id="pos-scroll-sentinel" style="height:1px; clear:both;"></div>
                                            </div>
                                        </div>
                                        <div style="clear:both;"></div>
                                    </div>
                                </div>
                            </div>
                            <div style="clear:both;"></div>
                        </div>
                        <form action="{{ route('admin.pos.new-create.new-store') }}" enctype="multipart/form-data"
                            novalidate role="form" id="pos-sale-form" method="POST" accept-charset="utf-8"
                            onSubmit="return validatePosSaleForm()">
                            @csrf
                            <div id="leftdiv">
                                @if (session('error'))
                                    <div class="alert alert-danger alert-dismissible" style="margin: 10px; border-radius: 4px;">
                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                        <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                                    </div>
                                @endif
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible"
                                        style="margin: 10px; border-radius: 4px;">
                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                                    </div>
                                @endif
                                <div id="printhead">
                                    <h4 style="text-transform:uppercase;">Azan Wholesale</h4>
                                    <h5 style="text-transform:uppercase;">Order List</h5>Date 25/08/2022 11:06
                                </div>
                                <div id="left-top">
                                    <div style="position: absolute; left:-9999px;"><input type="text" name="test" value=""
                                            id="test" class="kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                            aria-haspopup="true" role="textbox">
                                    </div>
                                    <div class="form-group mb-2" id="customer_form_group">
                                        <div class="input-group pos-glass-group" id="customer_glass_group">
                                            <span class="input-group-addon pos-glass-lead-addon pos-customer-lead-icon"
                                                title="Customer">
                                                <i class="fa fa-user"></i>
                                            </span>

                                            <span id="add_customer_span">
                                                <input type="text" class="form-control pos-glass-input" name="name"
                                                    value="{{ $cachedCustomerName }}" id="add_customer"
                                                    placeholder="Enter Customer Name / Phone" autocomplete="off"
                                                    maxlength="11" {{ ($hasCartItems && $hasCustomer) ? 'readonly' : '' }}
                                                    oninput="this.maxLength = /^[0-9]+$/.test(this.value) ? 11 : 100;">
                                                <input type="hidden" onchange="getCustomer();" id="customer_id"
                                                    name="customer_id" value="{{ $cachedCustomerId }}">
                                                <span id="customerInputActions" class="customer-input-actions"
                                                    style="display: none;">
                                                    <a href="" id="customerEditBtn" class="customer-input-action no-print"
                                                        data-toggle="modal" data-target="#modalCustomerEdit" tabindex="-1"
                                                        title="Edit Customer">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" id="customerViewBtn"
                                                        class="customer-input-action no-print" data-toggle="modal"
                                                        data-target="#customerModalView" tabindex="-1"
                                                        title="View Customer Details">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" id="customerResetBtn"
                                                        class="customer-input-action customer-input-reset no-print"
                                                        tabindex="-1" title="Reset Customer">
                                                        <i class="fa fa-undo"></i>
                                                    </a>
                                                </span>
                                            </span>

                                            <div class="input-group-addon no-print customer-toggle-addon pos-glass-btn-addon"
                                                id="customerToggleAddon" style="display: none;"
                                                onclick="toggleCustomerInfoCollapse();"
                                                title="Toggle Customer Info (Collapse / Expand)">
                                                <a href="javascript:void(0);" tabindex="-1">
                                                    <i class="fa fa-chevron-up" id="customerInputGroupChevron"></i>
                                                </a>
                                            </div>
                                            <div class="input-group-addon no-print pos-glass-btn-addon pos-glass-btn-add"
                                                title="Add New Customer">
                                                <a href="" id="add-customer" class="external" data-toggle="modal"
                                                    data-target="#modalCustomerADD" tabindex="-1">
                                                    <i class="fa fa-plus-circle" id="addIcon"></i>
                                                </a>
                                            </div>
                                        </div>

                                        @error('customer_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group" id="customer_details_short">

                                    </div>
                                    <div class="no-print">
                                        <div class="form-group mb-2" id="warehouse_form_group">
                                            <div class="pos-select-lock-wrap {{ (Auth::user()->warehouse_id != null || $hasCartItems) ? 'is-locked' : '' }}"
                                                id="warehouse_lock_wrap">
                                                <div class="input-group pos-glass-group" id="warehouse_glass_group">
                                                    <span class="input-group-addon pos-glass-lead-addon pos-wh-lead-icon"
                                                        title="Warehouse">
                                                        <i class="fa fa-building-o"></i>
                                                    </span>
                                                    <select name="warehouse_id" onchange="show_online_option();"
                                                        id="warehouse_id" required="required"
                                                        class="form-control pos-glass-select pos-input-tip {{ (Auth::user()->warehouse_id != null || $hasCartItems) ? 'is-pos-readonly' : '' }}"
                                                        @if(Auth::user()->warehouse_id != null || $hasCartItems)
                                                            tabindex="-1" aria-readonly="true"
                                                            style="pointer-events:none; cursor: not-allowed;"
                                                        title="Warehouse cannot be changed while items are in cart" @endif>
                                                        @foreach ($data['warehouses'] as $wh)
                                                            <option value="{{ $wh->id }}" {{ $wh->id == ($cachedWarehouseId ?? $warehouseId) ? 'selected' : '' }}>
                                                                {{ $wh->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <span class="pos-select-lock-badge" id="warehouse_lock_badge"
                                                    style="display: {{ (Auth::user()->warehouse_id != null || $hasCartItems) ? 'inline-flex' : 'none' }};">
                                                    <i class="fa fa-lock" style="font-size: 10px;"></i> Readonly
                                                </span>
                                                <div class="pos-readonly-overlay" id="warehouse_readonly_overlay"
                                                    style="display: {{ (Auth::user()->warehouse_id != null || $hasCartItems) ? 'block' : 'none' }};"
                                                    title="Warehouse cannot be changed while products are in cart"></div>
                                            </div>
                                        </div>
                                        <div class="form-group mb-2" id="show_web_option">
                                            @if(($cachedWarehouseId ?? $warehouseId) == 1 || ($cachedWarehouseId ?? $warehouseId) == null)
                                                <div class="pos-select-lock-wrap {{ $hasCartItems ? 'is-locked' : '' }}"
                                                    id="web_lock_wrap">
                                                    <div class="input-group pos-glass-group" id="web_glass_group">
                                                        <span class="input-group-addon pos-glass-lead-addon pos-web-lead-icon"
                                                            title="Website Channel">
                                                            <i class="fa fa-globe"></i>
                                                        </span>
                                                        <select name="web_id" id="web_id" onchange="updateWarehouseOrWeb();"
                                                            class="form-control pos-glass-select pos-input-tip {{ $hasCartItems ? 'is-pos-readonly' : '' }}"
                                                            @if($hasCartItems) tabindex="-1" aria-readonly="true"
                                                                style="pointer-events:none; cursor: not-allowed;"
                                                            title="Website cannot be changed while items are in cart" @endif>
                                                            <option value="1" {{ ($cachedWebId ?? 2) == 1 ? 'selected' : '' }}>
                                                                Savers Pharma</option>
                                                            <option value="2" {{ ($cachedWebId ?? 2) == 2 ? 'selected' : '' }}>
                                                                Eurasia Supplies</option>
                                                            <option value="3" {{ ($cachedWebId ?? 2) == 3 ? 'selected' : '' }}>
                                                                Azan Wholesale</option>
                                                        </select>
                                                    </div>
                                                    <span class="pos-select-lock-badge" id="web_lock_badge"
                                                        style="display: {{ $hasCartItems ? 'inline-flex' : 'none' }};">
                                                        <i class="fa fa-lock" style="font-size: 10px;"></i> Readonly
                                                    </span>
                                                    <div class="pos-readonly-overlay" id="web_readonly_overlay"
                                                        style="display: {{ $hasCartItems ? 'block' : 'none' }};"
                                                        title="Website cannot be changed while products are in cart"></div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="form-group" style="margin-top: 8px; margin-bottom: 6px;">
                                            <div class="input-group pos-glass-group pos-glass-search-group"
                                                id="search_glass_group">
                                                <span class="input-group-addon pos-glass-lead-addon pos-search-lead-icon"
                                                    title="Scan Barcode or Search Product">
                                                    <i class="fa fa-barcode"></i>
                                                </span>
                                                <input type="text" name="add_item" id="add_item" onclick="set_null();"
                                                    class="form-control pos-glass-input pos-tip ui-autocomplete-input"
                                                    placeholder="Scan Barcode or Search product..." autocomplete="off">
                                                <div class="input-group-addon no-print pos-glass-btn-addon pos-glass-btn-add"
                                                    style="padding: 2px 10px;" title="Add Product Manually">
                                                    <a href="#" id="addManually" tabindex="-1">
                                                        <i class="fa fa-plus-circle" id="addIcon"
                                                            style="font-size: 1.35em;"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <span id="response_message"></span>
                                </div>
                                <div id="print">
                                    <div id="left-middle">
                                        <div id="product-list">
                                            <table
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table"
                                                id="posTable" style="margin-bottom: 0px; padding: 0px;">
                                                <thead class="tableFloatingHeaderOriginal">
                                                    <tr>
                                                        <th class="cart-col-thumb"><i class="fa fa-picture-o"
                                                                title="Image"></i></th>
                                                        <th class="cart-col-name">Product</th>
                                                        <th class="cart-col-price">Price</th>
                                                        <th class="cart-col-qty">Qty</th>
                                                        <th class="cart-col-subtotal">Total</th>
                                                        <th class="cart-col-del">
                                                            <i class="fa fa-trash-o" title="Remove Item"></i>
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
                                                            <tr id="rowId_{{ $product_id }}">
                                                                <td class="cart-col-thumb"
                                                                    onClick="productDetails({{ $product_id }})">
                                                                    <img src="{{ $value['image'] ?: asset('admin/images/no_image.png') }}"
                                                                        alt="{{ $value['name'] }}" class="cart-thumb-img">
                                                                </td>
                                                                <td class="cart-col-name"
                                                                    onClick="productDetails({{ $product_id }})">
                                                                    <div class="cart-item-title-wrap">
                                                                        <span class="cart-item-sku">{{ $product_sku }}</span>
                                                                        <div class="cart-item-name">{{ $product_name }}</div>
                                                                    </div>
                                                                    <input type="hidden" name="checkDuplicate"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        value="{{ $product_id }}">
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}" name="product_id[]">
                                                                </td>

                                                                <td class="cart-col-price text-center">
                                                                    <input type="text" id="net_price_{{ $product_id }}"
                                                                        onBlur="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        name="net_price[]" value="{{ $sale_price }}"
                                                                        class="form-control" {{ $warehouse_id == 1 ? 'readonly' : '' }}>
                                                                </td>
                                                                <td class="cart-col-qty text-center">
                                                                    <input type="number" name="quantity" min="0"
                                                                        max="{{ $quantity }}" value="{{ $sale_quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}" class="form-control">
                                                                </td>
                                                                <td class="cart-col-subtotal text-right"
                                                                    id="subTotal_{{ $product_id }}">
                                                                    {{ $sub_total }}
                                                                    <input type="hidden" name="sub_total" value="{{ $sub_total }}">
                                                                </td>
                                                                <td class="cart-col-del text-center">
                                                                    <i class="fa fa-times tip pointer posdel"
                                                                        onClick="confirmRemoveRow({{ $product_id }}, event)"
                                                                        title="Remove item" role="button" tabindex="0"></i>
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
                                </div>

                                <div id="pos-sticky-footer" class="pos-sticky-footer no-print">
                                    <div id="left-bottom" style="margin-top: 0;">
                                        <table id="totalTable" class="pos-total-glass">
                                            <tbody>
                                                <tr class="ptg-row ptg-row-summary">
                                                    <td class="ptg-label">Items</td>
                                                    <td class="ptg-value text-right">
                                                        <span id="titems"
                                                            class="ptg-badge ptg-badge-indigo">{{ $totalItem }}</span>
                                                        <input type="hidden" name="" id="titem" value="{{ $totalItem }}">
                                                        <span class="ptg-qty">(<strong
                                                                id="total_sales_qty">{{ $qty }}</strong>)</span>
                                                        <input type="hidden" name="quantity1" id="sales_total_qty"
                                                            value="{{ $qty }}">
                                                    </td>
                                                    <td class="ptg-label">Total</td>
                                                    <td class="ptg-value ptg-total text-right">
                                                        <span id="total"><strong
                                                                id="total_sales_price">{{ $s_total }}</strong></span>
                                                        <input type="hidden" name="sub_total_amount" id="sub_total_amount"
                                                            value="{{ $s_total }}">
                                                        <input type="hidden" id="cart_quantity" value="{{ $cart_quantity }}"
                                                            name="cart_quantity">
                                                    </td>
                                                </tr>
                                                <tr class="ptg-row ptg-row-adjust">
                                                    <td class="ptg-field-cell" colspan="2">
                                                        <div class="ptg-extra-field">
                                                            <span class="ptg-label ptg-extra-label">Order Tax</span>
                                                            <div class="ptg-extra-control">
                                                                <input type="text" id="order_tax" value="" placeholder="0"
                                                                    inputmode="decimal" autocomplete="off"
                                                                    class="pos-inline-input ptg-field-input"
                                                                    oninput="calculateTaxShippingDiscount()"
                                                                    onkeydown="if (event.key === 'Enter') { event.preventDefault(); calculateTaxShippingDiscount(); }">
                                                                <span id="ttax2" style="display: none;">0.00</span>
                                                                <input type="hidden" name="taxes_value" id="tax_value"
                                                                    value="0">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    @php
                                                        $shipping_charge = 0;
                                                        $warehouse_customer_data = $data['warehouse_customer'] ?? app(\App\Services\Pos\PosCacheService::class)->getWarehouseCustomer();
                                                        $activeWhId = $data['warehouse_id'] ?? ($warehouseId ?? ($cachedWarehouseId ?? 1));
                                                        if ($activeWhId == 1 && !empty($warehouse_customer_data)) {
                                                            $shipping_charge = $warehouse_customer_data['shipping_charge'] ?? 0;
                                                        }
                                                    @endphp
                                                    <td class="ptg-field-cell" colspan="2">
                                                        <div class="ptg-extra-field">
                                                            <span class="ptg-label ptg-extra-label">Discount</span>
                                                            <div class="ptg-extra-control">
                                                                <input type="text" id="order_discount" value=""
                                                                    placeholder="0" inputmode="decimal" autocomplete="off"
                                                                    class="pos-inline-input ptg-field-input"
                                                                    oninput="calculateTaxShippingDiscount()"
                                                                    onkeydown="if (event.key === 'Enter') { event.preventDefault(); calculateTaxShippingDiscount(); }">
                                                                <span id="tds" style="display: none;">0.00</span>
                                                                <input type="hidden" name="ord_discount" id="ord_discount"
                                                                    value="0">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ptg-row ptg-row-extra">
                                                    <td class="ptg-field-cell" colspan="2">
                                                        <div class="ptg-extra-field">
                                                            <span class="ptg-label ptg-extra-label">Shipping</span>
                                                            <div class="ptg-extra-control">
                                                                <span id="tship"
                                                                    class="ptg-badge ptg-badge-sky">{{ $shipping_charge }}</span>
                                                            </div>
                                                            <input type="hidden" name="shipping" id="shipping"
                                                                value="{{ $shipping_charge }}">
                                                            <input type="hidden" id="shipping_charge"
                                                                value="{{ $shipping_charge }}">
                                                        </div>
                                                    </td>
                                                    <td class="ptg-field-cell" colspan="2">
                                                        <div class="ptg-extra-field ptg-extra-field-coupon">
                                                            <span class="ptg-label ptg-extra-label">Coupon</span>
                                                            <div class="ptg-extra-control">
                                                                <div class="ptg-coupon" id="ptgCouponBox">
                                                                    <input type="text" id="coupon_code"
                                                                        placeholder="Enter code" autocomplete="off"
                                                                        class="pos-inline-input ptg-coupon-input"
                                                                        onkeydown="if (event.key === 'Enter') { event.preventDefault(); calculateCoupon(); }">
                                                                    <button type="button"
                                                                        class="pos-inline-btn ptg-coupon-apply"
                                                                        id="couponApplyBtn" onclick="calculateCoupon()">
                                                                        <i class="fa fa-check"></i> Apply
                                                                    </button>
                                                                </div>
                                                                <div id="coupon_status" class="ptg-coupon-status"
                                                                    style="display: none;">
                                                                    <span class="ptg-coupon-applied">
                                                                        <i class="fa fa-tags"></i>
                                                                        <span id="coupon_code_display"
                                                                            class="ptg-coupon-applied-code"></span>
                                                                        <span class="ptg-coupon-applied-off">-<span
                                                                                id="coupon_discount_display">0</span></span>
                                                                    </span>
                                                                    <a href="javascript:void(0);" id="couponRemoveBtn"
                                                                        class="ptg-coupon-remove" title="Remove coupon"
                                                                        onclick="removeCoupon()">
                                                                        <i class="fa fa-times"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="coupon_code" id="coupon_code_input"
                                                                value="">
                                                            <input type="hidden" name="coupon_discount" id="coupon_discount"
                                                                value="0">
                                                            <input type="hidden" name="coupon_type" id="coupon_type_input"
                                                                value="">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ptg-row ptg-row-payable">
                                                    <td class="ptg-payable" colspan="4">
                                                        <div class="ptg-payable-inner">
                                                            <span class="ptg-payable-label">Payable</span>
                                                            <span id="gtotal"
                                                                class="ptg-payable-val">{{ $s_total + $shipping_charge }}</span>
                                                        </div>
                                                        <input type="hidden" name="g_total" id="g_total"
                                                            value="{{ $s_total + $shipping_charge }}">
                                                        <input type="hidden" name="total_payment" id="total_payment"
                                                            value="0">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="clearfix"></div>
                                        <div style="clear:both; height:5px;"></div>
                                        <div id="num">
                                            <div id="icon"></div>
                                        </div>
                                        <span id="hidesuspend"></span>
                                    </div>

                                    <div id="botbuttons" class="text-center col-xs-12 no-print">
                                        <input type="hidden" name="biller" id="biller" value="{{ Auth::id() }}">
                                        <div class="pos-action-btn-group" id="posActionButtons">
                                            <div class="{{ $hasCache ? 'col-xs-8' : 'col-xs-12' }}" id="paymentBtnCol">
                                                <button type="button" class="btn btn-success btn-block"
                                                    onclick="return checkValue()" id="payment" data-toggle="modal"
                                                    data-target="" tabindex="-1">
                                                    <i class="fa fa-money"></i><span>Payment</span>
                                                </button>
                                            </div>
                                            <div class="col-xs-4 {{ $hasCache ? '' : 'd-none' }}" id="resetBtnCol">
                                                <a href="{{ $hasCache ? route('admin.pos.session_destroy') : '#' }}"
                                                    id="resetCartBtn" data-route="{{ route('admin.pos.session_destroy') }}"
                                                    class="btn btn-warning btn-block" tabindex="-1">
                                                    <i class="fa fa-refresh"></i><span>Reset</span>
                                                </a>
                                            </div>
                                        </div>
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
                                <div id="paymentModalContent">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <div class="modal-header-content">
                                                    <div class="modal-header-badge">
                                                        <i class="fa fa-credit-card"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="modal-title" id="payModalLabel">Finalize Sale</h4>
                                                        <p class="modal-subtitle">Review order summary and complete payment
                                                        </p>
                                                    </div>
                                                </div>
                                                <button type="button" class="close" data-dismiss="modal" tabindex="-1"
                                                    aria-label="Close"><span aria-hidden="true">&times;</span><span
                                                        class="sr-only">Close</span></button>
                                            </div>
                                            <div class="modal-body" id="payment_content">
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12">
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <label for="sale_note">Sale Note</label>
                                                                    <textarea name="sale_note" id="sale_note"
                                                                        class="form-control" style="height: 65px;"
                                                                        placeholder="Sale Note" maxlength="250"></textarea>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="staff_note">Staff Note</label>
                                                                    <textarea name="staff_note" id="staff_note"
                                                                        class="form-control" style="height: 65px;"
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
                                                                                    id="amount_1" value="" placeholder="0"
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
                                                                                    class="form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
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
                                                            onclick="addMorePayment()"><i class="fa fa-plus-circle"></i> Add
                                                            More Payments</button>
                                                        <div style="clear:both; height:15px;"></div>
                                                        <div class="modal-summary-grid">
                                                            <div class="summary-card card-items">
                                                                <span class="summary-label"><i class="fa fa-cubes"></i>
                                                                    Total Items</span>
                                                                <span class="summary-val" id="item_count">{{ $qty }}</span>
                                                            </div>
                                                            <div class="summary-card card-payable">
                                                                <span class="summary-label"><i class="fa fa-calculator"></i>
                                                                    Total Payable</span>
                                                                <span class="summary-val" id="twt">{{ $s_total }}</span>
                                                            </div>
                                                            <div class="summary-card card-paid">
                                                                <span class="summary-label"><i
                                                                        class="fa fa-check-circle-o"></i> Paid</span>
                                                                <span class="summary-val"
                                                                    id="total_paying">{{ $s_total }}</span>
                                                            </div>
                                                            <div class="summary-card card-due">
                                                                <span class="summary-label"><i
                                                                        class="fa fa-hourglass-half"></i> Due</span>
                                                                <span class="summary-val" id="balance">0.00</span>
                                                            </div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-block btn-lg btn-primary"
                                                    id="submit-sale" tabindex="-1"><i class="fa fa-check-circle"></i> Submit
                                                    &amp; Finalize Sale</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true"
                                style="z-index: 1060;">
                                <div class="modal-dialog modal-sm" style="max-width: 400px; width: 90%; margin: 80px auto;">
                                    <div class="modal-content confirm-glass-card">
                                        <div class="modal-body text-center" style="padding: 26px 22px 20px 22px;">
                                            <div class="confirm-icon-pulse">
                                                <i class="fa fa-trash-o"></i>
                                            </div>
                                            <h4 class="confirm-title">Remove from Cart?</h4>
                                            <p class="confirm-message">
                                                Are you sure you want to remove <br><span id="confirmDeleteProductName"
                                                    class="confirm-item-name">this product</span>?
                                            </p>
                                            <div class="confirm-actions">
                                                <button type="button" class="btn btn-cancel-confirm" data-dismiss="modal">
                                                    <i class="fa fa-times"></i> Cancel
                                                </button>
                                                <button type="button" class="btn btn-danger-confirm" id="btnConfirmDelete">
                                                    <i class="fa fa-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
        <button type="button" id="open-category" class="btn btn-primary open-category" tabindex="-1"
            title="Open Categories">
            <i class="fa fa-th-large"></i> Categories
        </button>
        <button type="button" id="open-brands" class="btn btn-info open-brands" tabindex="-1" title="Open Brands">
            <i class="fa fa-tags"></i> Brands
        </button>
    </div>
    <div id="brands-slider">
        <div class="pos-drawer-header">
            <div class="pos-drawer-title"><i class="fa fa-tags"></i> Brands</div>
            <button type="button" class="pos-drawer-close" onclick="closePosDrawers()" title="Close Drawer">&times;</button>
        </div>
        <div class="pos-drawer-search">
            <input type="text" id="brand_search" class="form-control" placeholder="Search Brand...">
        </div>
        <div id="brands-list">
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
        </div>
    </div>
    <div id="category-slider">
        <div class="pos-drawer-header">
            <div class="pos-drawer-title"><i class="fa fa-th-large"></i> Categories</div>
            <button type="button" class="pos-drawer-close" onclick="closePosDrawers()" title="Close Drawer">&times;</button>
        </div>
        <div class="pos-drawer-search">
            <input type="text" id="category_search" class="form-control" placeholder="Search Category...">
        </div>
        <div id="categories-list">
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
                        <input type="text" name="shipping_charge" value="{{ $shipping_charge }}"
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
                                <input type="text" name="add_name" id="add_name" class="form-control glass-input"
                                    placeholder="e.g. John Doe" required autocomplete="off">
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
                                <input type="text" name="add_phone" id="add_phone" maxlength="11" minlength="11"
                                    pattern="[0-9]{11}" class="form-control glass-input" placeholder="01XXXXXXXXX"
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
                                <input type="email" name="add_email" id="add_email" class="form-control glass-input"
                                    placeholder="customer@domain.com" autocomplete="off">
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
                                <input type="hidden" name="add_district_id" id="add_district_id" value="">
                            </div>
                            <small class="text-danger glass-error" id="add_error-district"></small>
                        </div>

                        <!-- Area Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_area_id" class="glass-label">
                                <i class="fa fa-compass"></i> Area <span class="optional-label">(Optional)</span>
                            </label>
                            <div class="glass-select-wrap">
                                <span id="add_area">
                                    <select class="form-control glass-select select2" id="add_area_id" name="add_area_id">
                                        <option value="">Select Area</option>
                                    </select>
                                </span>
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div class="col-md-6 form-group-glass">
                            <label for="add_address" class="glass-label">
                                <i class="fa fa-home"></i> Street Address <span class="required-star">*</span>
                            </label>
                            <div class="glass-input-wrap">
                                <input type="text" name="add_address" id="add_address" class="form-control glass-input"
                                    placeholder="House, Road, Block..." required autocomplete="off">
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
                        <div class="customer-modal-badge">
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
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content customer-glass-card">
                <div id="customer_details_content"></div>
            </div>
        </div>
    </div>
    {{-- End Show Modal --}}

    {{-- Start Product Details Modal --}}
    @include('admin.pages.pos.partials.product_details_modal')
    {{-- End Product Details Modal --}}
@endsection

@push('styles')
    <link href="{{ asset('admin') }}/styles/helpers/select2.min.css" rel="stylesheet" />
    <style>
        /* ========================================================
                   FULL-PAGE LIQUID GLASS (GLASSMORPHISM) DESIGN SYSTEM
                   ======================================================== */

        /* 1. Global Ambient Backdrop & Viewport Lock (Prevents Broken Outer Scrollbars) */
        html,
        body {
            height: 100% !important;
            max-height: 100% !important;
            overflow: hidden !important;
            background: radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.07) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(245, 158, 11, 0.06) 0px, transparent 50%),
                #f1f5f9 !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            color: #1e293b !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #wrapper {
            background: transparent !important;
            height: 100vh !important;
            height: 100dvh !important;
            max-height: 100vh !important;
            max-height: 100dvh !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
        }

        #header.navbar {
            flex: 0 0 auto !important;
            margin-bottom: 0 !important;
            min-height: 44px !important;
            height: auto !important;
            background: rgba(255, 255, 255, 0.78) !important;
            backdrop-filter: blur(18px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(180%) contrast(92%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.85) !important;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04), inset 0 -1px 0 rgba(226, 232, 240, 0.6) !important;
        }

        #header.navbar .container {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 10px !important;
            padding-right: 10px !important;
            box-sizing: border-box !important;
        }

        #content {
            background: transparent !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
            height: auto !important;
            max-height: 100% !important;
            overflow: hidden !important;
            padding: 4px 6px 6px 6px !important;
            box-sizing: border-box !important;
        }

        .c1,
        .pos {
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
        }

        #pos {
            flex: 1 1 0% !important;
            min-height: 0 !important;
            height: 100% !important;
            max-height: 100% !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: row !important;
            box-sizing: border-box !important;
            gap: 0 !important;
        }

        /* Mobile Segmented View Tabs (Hidden on Tablet & Desktop) */
        #posMobileTabs {
            display: none !important;
        }

        /* 2. Liquid Glass Navbar Header */
        #header.navbar {
            background: rgba(255, 255, 255, 0.78) !important;
            backdrop-filter: blur(18px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(180%) contrast(92%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.85) !important;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04), inset 0 -1px 0 rgba(226, 232, 240, 0.6) !important;
        }

        #header.navbar .navbar-brand,
        #header.navbar .navbar-brand .logo,
        #header.navbar .navbar-brand span {
            color: #1e293b !important;
            text-shadow: none !important;
        }

        #header.navbar .navbar-brand {
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        #header.navbar .nav>li>a.btn {
            border-radius: 10px !important;
            transition: all 0.2s ease !important;
        }

        #header.navbar .nav>li>a.btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08) !important;
        }

        /* Account dropdown button on the light glass navbar */
        #header.navbar .header-nav {
            background: transparent !important;
            color: #1e293b !important;
        }

        #header.navbar .header-nav a.btn.account {
            background: rgba(15, 23, 42, 0.05) !important;
            color: #1e293b !important;
            height: 40px !important;
            padding: 4px 12px 4px 6px !important;
            border-radius: 999px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            margin: 2px 3px !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }

        #header.navbar .header-nav a.btn.account:hover,
        #header.navbar .header-nav a.btn.account:focus {
            background: rgba(15, 23, 42, 0.09) !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08) !important;
            transform: none !important;
        }

        #header.navbar .header-nav a.btn.account .mini_avatar {
            float: none !important;
            margin: 0 !important;
            width: 30px !important;
            height: 30px !important;
            max-height: 30px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            border: 1px solid rgba(15, 23, 42, 0.08) !important;
        }

        #header.navbar .header-nav a.btn.account .user {
            display: inline-block !important;
            margin: 0 !important;
            text-align: left !important;
            line-height: 1.15 !important;
        }

        #header.navbar .header-nav a.btn.account .user span {
            display: block !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            white-space: nowrap !important;
        }

        #header.navbar .header-nav>ul.navbar-nav:first-of-type .dropdown-menu {
            background: #ffffff !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            border-radius: 12px !important;
            box-shadow: 0 12px 30px -8px rgba(15, 23, 42, 0.22) !important;
            margin-top: 6px !important;
            padding: 6px !important;
            min-width: 180px;
        }

        #header.navbar .header-nav>ul.navbar-nav:first-of-type .dropdown-menu li a {
            color: #334155 !important;
            border-radius: 8px !important;
            font-size: 13px !important;
        }

        #header.navbar .header-nav>ul.navbar-nav:first-of-type .dropdown-menu li a:hover {
            background: rgba(15, 23, 42, 0.06) !important;
            color: #0f172a !important;
        }

        /* 3. Left Column: Checkout & Cart Glass Panel */
        #pos #pos-sale-form {
            width: 40% !important;
            flex: 0 0 40% !important;
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            max-height: 100% !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
        }

        #pos #leftdiv {
            position: relative !important;
            display: flex !important;
            flex-direction: column !important;
            flex: 1 1 auto !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            box-sizing: border-box !important;
            background: rgba(255, 255, 255, 0.75) !important;
            backdrop-filter: blur(20px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) contrast(92%) !important;
            border: 1px solid rgba(255, 255, 255, 0.9) !important;
            border-radius: 18px !important;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.06),
                inset 0 1px 1px rgba(255, 255, 255, 0.95) !important;
            margin: 0 4px 0 0 !important;
            padding: 10px 10px 0 10px !important;
            overflow: hidden !important;
        }

        /* Top Search and Select Controls */
        #left-top {
            flex: 0 0 auto !important;
            margin-bottom: 6px !important;
        }

        #left-top .form-group {
            margin-bottom: 6px !important;
        }

        #pos #print {
            display: flex !important;
            flex-direction: column !important;
            flex: 1 1 auto !important;
            min-height: 0 !important;
            overflow: hidden !important;
            margin-bottom: 6px !important;
        }

        /* ========================================================
                   LIQUID GLASS TOP INPUT SYSTEM (Customer, Warehouse, Search)
                   ======================================================== */
        .pos-glass-group {
            display: flex !important;
            align-items: stretch !important;
            position: relative !important;
            width: 100% !important;
            height: 38px !important;
            background: rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(14px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(14px) saturate(180%) contrast(92%) !important;
            border: 1px solid rgba(255, 255, 255, 0.9) !important;
            border-radius: 11px !important;
            box-shadow: 0 2px 8px -1px rgba(15, 23, 42, 0.05),
                0 0 0 1px rgba(203, 213, 225, 0.65),
                inset 0 1px 1px rgba(255, 255, 255, 0.95) !important;
            overflow: hidden !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
            box-sizing: border-box !important;
        }

        .pos-glass-group:hover {
            background: rgba(255, 255, 255, 0.85) !important;
            border-color: rgba(255, 255, 255, 1) !important;
            box-shadow: 0 4px 14px -2px rgba(99, 102, 241, 0.08),
                0 0 0 1px rgba(165, 180, 252, 0.7),
                inset 0 1px 1px rgba(255, 255, 255, 1) !important;
        }

        .pos-glass-group:focus-within {
            background: #ffffff !important;
            border-color: rgba(255, 255, 255, 1) !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18),
                0 6px 18px -2px rgba(99, 102, 241, 0.12),
                0 0 0 1px #6366f1,
                inset 0 1px 2px rgba(255, 255, 255, 0.95) !important;
        }

        /* Specific group accents on focus-within */
        #warehouse_glass_group:focus-within {
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18), 0 6px 18px -2px rgba(2, 132, 199, 0.12), 0 0 0 1px #0284c7, inset 0 1px 2px #fff !important;
        }

        #web_glass_group:focus-within {
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.18), 0 6px 18px -2px rgba(13, 148, 136, 0.12), 0 0 0 1px #0d9488, inset 0 1px 2px #fff !important;
        }

        #search_glass_group:focus-within {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18), 0 6px 18px -2px rgba(16, 185, 129, 0.12), 0 0 0 1px #10b981, inset 0 1px 2px #fff !important;
        }

        /* Leading Icon Addons */
        .pos-glass-lead-addon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 38px !important;
            min-width: 38px !important;
            max-width: 38px !important;
            padding: 0 !important;
            background: rgba(248, 250, 252, 0.7) !important;
            border: none !important;
            border-right: 1px solid rgba(226, 232, 240, 0.75) !important;
            border-radius: 0 !important;
            font-size: 14px !important;
            transition: all 0.2s ease !important;
            box-sizing: border-box !important;
        }

        .pos-glass-group:focus-within .pos-glass-lead-addon {
            background: rgba(238, 242, 255, 0.7) !important;
            border-right-color: rgba(199, 210, 254, 0.8) !important;
        }

        /* Specific icon colors */
        .pos-customer-lead-icon {
            color: #6366f1 !important;
        }

        .pos-wh-lead-icon {
            color: #0284c7 !important;
        }

        .pos-web-lead-icon {
            color: #0d9488 !important;
        }

        .pos-search-lead-icon {
            color: #10b981 !important;
            font-size: 16px !important;
        }

        /* Input & Select inside pos-glass-group */
        #add_customer_span {
            position: relative !important;
            flex: 1 1 auto !important;
            display: flex !important;
            min-width: 0 !important;
            height: 100% !important;
        }

        /* Edit / View icons overlaid inside the customer search input (shown once a customer is selected) */
        .customer-input-actions {
            position: absolute !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            display: flex;
            align-items: center !important;
            gap: 4px !important;
            padding: 0 7px 0 4px !important;
            z-index: 3 !important;
        }

        .customer-input-action {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 22px !important;
            height: 22px !important;
            border-radius: 999px !important;
            color: #4f46e5 !important;
            background: rgba(99, 102, 241, 0.14) !important;
            text-decoration: none !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background 0.16s ease, color 0.16s ease !important;
        }

        .customer-input-action i {
            font-size: 11.5px !important;
            line-height: 1 !important;
        }

        .customer-input-action:hover {
            background: rgba(99, 102, 241, 0.26) !important;
            color: #4338ca !important;
            transform: scale(1.1) !important;
        }

        .customer-input-action.customer-input-reset {
            color: #dc2626 !important;
            background: rgba(220, 38, 38, 0.14) !important;
        }

        .customer-input-action.customer-input-reset:hover {
            background: rgba(220, 38, 38, 0.26) !important;
            color: #b91c1c !important;
        }

        #add_customer_span #add_customer.has-actions {
            padding-right: 84px !important;
        }

        .pos-glass-input {
            flex: 1 1 auto !important;
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            min-height: 0 !important;
            padding: 0 11px !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #0f172a !important;
            outline: none !important;
            box-sizing: border-box !important;
        }

        .pos-glass-input::placeholder {
            color: #94a3b8 !important;
            font-weight: 400 !important;
        }

        .pos-glass-input:focus {
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            outline: none !important;
        }

        .pos-inline-input {
            width: 100%;
            max-width: 96px;
            display: inline-block;
            padding: 4px 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(148, 163, 184, 0.4);
            border-radius: 8px;
            outline: none;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.05);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }

        .pos-inline-input:focus {
            background: rgba(255, 255, 255, 0.92);
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.16), inset 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .pos-inline-btn {
            flex: 0 0 auto;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            line-height: 1.4;
        }

        .pos-inline-btn:hover {
            filter: brightness(1.05);
        }

        /* ============================================================
                   Apple Liquid-Glass Total Table
                   ============================================================ */
        .pos-total-glass {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 18px;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.6) 0%, rgba(255, 255, 255, 0) 42%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.86) 0%, rgba(255, 255, 255, 0.6) 100%);
            backdrop-filter: blur(24px) saturate(200%) contrast(96%);
            -webkit-backdrop-filter: blur(24px) saturate(200%) contrast(96%);
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow:
                0 14px 34px -12px rgba(15, 23, 42, 0.22),
                0 3px 10px -3px rgba(15, 23, 42, 0.10),
                inset 0 1px 1px rgba(255, 255, 255, 0.95),
                inset 0 -1px 1px rgba(255, 255, 255, 0.5);
            transition: box-shadow 0.3s ease;
        }

        .pos-total-glass:hover {
            box-shadow:
                0 18px 42px -12px rgba(15, 23, 42, 0.28),
                0 4px 12px -3px rgba(15, 23, 42, 0.12),
                inset 0 1px 1px rgba(255, 255, 255, 1),
                inset 0 -1px 1px rgba(255, 255, 255, 0.6);
        }

        .pos-total-glass .ptg-row+.ptg-row>td {
            border-top: 1px solid rgba(226, 232, 240, 0.55);
        }

        /* Center divider separating the two field halves */
        .pos-total-glass .ptg-row-summary>td:nth-child(3),
        .pos-total-glass .ptg-row-adjust>td:nth-child(2),
        .pos-total-glass .ptg-row-extra>td:nth-child(2) {
            border-left: 1px solid rgba(226, 232, 240, 0.55);
        }

        .pos-total-glass .ptg-row>td {
            padding: 8px 12px;
            vertical-align: middle;
            position: relative;
        }

        .pos-total-glass .ptg-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .pos-total-glass .ptg-value {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .pos-total-glass .ptg-total strong {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
        }

        .pos-total-glass .ptg-badge {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
            border-radius: 999px;
            padding: 3px 9px;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.6);
        }

        .pos-total-glass .ptg-badge-indigo {
            background: rgba(99, 102, 241, 0.16);
            color: #4f46e5;
        }

        .pos-total-glass .ptg-badge-sky {
            background: rgba(14, 165, 233, 0.16);
            color: #0284c7;
        }

        .pos-total-glass .ptg-qty {
            font-size: 11px;
            font-weight: 500;
            color: #94a3b8;
        }

        .pos-total-glass .ptg-qty strong {
            color: #475569;
        }

        /* Field rows: label + control pairs (Order Tax/Shipping, Discount/Coupon) */
        .pos-total-glass .ptg-field-cell {
            background: rgba(241, 245, 249, 0.5);
            padding: 8px 12px !important;
        }

        .pos-total-glass .ptg-extra-field {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: nowrap;
        }

        .pos-total-glass .ptg-extra-label {
            flex: 0 0 auto;
            min-width: 66px;
        }

        .pos-total-glass .ptg-extra-control {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex: 0 1 auto;
            min-width: 0;
        }

        .pos-total-glass .ptg-field-input {
            width: 104px;
            max-width: 104px;
        }

        .pos-total-glass .ptg-extra-field-coupon .ptg-extra-control {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }

        .pos-total-glass .ptg-coupon {
            display: flex;
            gap: 6px;
            max-width: 100%;
            align-items: stretch;
        }

        .pos-total-glass .ptg-coupon-input {
            flex: 0 1 104px;
            min-width: 64px;
            max-width: 104px !important;
            text-align: left;
        }

        .pos-total-glass .ptg-coupon-apply {
            flex: 0 0 auto;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .pos-total-glass .ptg-coupon-input:disabled,
        .pos-total-glass .ptg-coupon-apply:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pos-total-glass .ptg-coupon-status {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            max-width: 100%;
        }

        .pos-total-glass .ptg-coupon-applied {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.38);
            color: #047857;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
        }

        .pos-total-glass .ptg-coupon-applied i {
            flex: 0 0 auto;
        }

        .pos-total-glass .ptg-coupon-applied-code {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 140px;
        }

        .pos-total-glass .ptg-coupon-applied-off {
            color: #065f46;
            font-weight: 800;
        }

        .pos-total-glass .ptg-coupon-remove {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 999px;
            background: rgba(220, 38, 38, 0.12);
            color: #dc2626;
            text-decoration: none;
            transition: background 0.16s ease, color 0.16s ease, transform 0.16s ease;
        }

        .pos-total-glass .ptg-coupon-remove:hover {
            background: rgba(220, 38, 38, 0.26);
            color: #b91c1c;
            transform: scale(1.08);
        }

        /* Glassy gradient Payable cell */
        .pos-total-glass .ptg-payable {
            padding: 0 !important;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.38) 0%, rgba(255, 255, 255, 0) 55%),
                linear-gradient(135deg, #6366f1 0%, #7c3aed 55%, #a855f7 100%);
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.5),
                inset 0 -3px 8px rgba(49, 46, 129, 0.35);
        }

        .pos-total-glass .ptg-payable-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            color: #ffffff;
        }

        .pos-total-glass .ptg-payable-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: 0.92;
        }

        .pos-total-glass .ptg-payable-val {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #ffffff;
            text-shadow: 0 1px 3px rgba(30, 27, 75, 0.35);
        }


        .ui-helper-hidden-accessible {
            border: 0;
            clip: rect(0 0 0 0);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
        }

        ul.ui-autocomplete {
            background: #ffffff !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            border-radius: 14px !important;
            padding: 8px !important;
            margin: 8px 0 0 0 !important;
            box-shadow: 0 18px 50px -12px rgba(15, 23, 42, 0.30), 0 0 0 1px rgba(255, 255, 255, 0.6) inset !important;
            list-style: none !important;
            max-height: 380px;
            overflow-y: auto;
            z-index: 1200 !important;
            animation: posAutocompleteIn 0.16s ease-out;
        }

        @keyframes posAutocompleteIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        ul.ui-autocomplete::-webkit-scrollbar {
            width: 6px;
        }

        ul.ui-autocomplete::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, 0.45);
            border-radius: 999px;
        }

        ul.ui-autocomplete::-webkit-scrollbar-track {
            background: transparent;
        }

        ul.ui-autocomplete li.ui-menu-item {
            list-style: none !important;
            margin: 0 !important;
            border-radius: 9px !important;
            cursor: pointer !important;
            transition: background-color 0.08s ease-out, color 0.08s ease-out, transform 0.08s ease-out;
            will-change: background-color, transform;
        }

        ul.ui-autocomplete li.ui-menu-item>.pos-ac-item,
        ul.ui-autocomplete li.ui-menu-item>.pos-ac-new {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 9px 12px !important;
        }

        ul.ui-autocomplete li.ui-menu-item:not(.pos-ac-row) {
            padding: 10px 14px !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            line-height: 1.3 !important;
        }

        ul.ui-autocomplete li.ui-menu-item.ui-state-hover,
        ul.ui-autocomplete li.ui-menu-item.ui-state-focus,
        ul.ui-autocomplete li.ui-menu-item:hover {
            background: rgba(99, 102, 241, 0.12) !important;
            background-image: none !important;
            color: #0f172a !important;
            transform: translateX(3px);
        }

        ul.ui-autocomplete .pos-ac-icon {
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.14), rgba(14, 165, 233, 0.14));
            color: #6366f1;
            font-size: 15px;
        }

        ul.ui-autocomplete .pos-ac-new .pos-ac-icon {
            color: #10b981;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.16), rgba(14, 165, 233, 0.14));
        }

        ul.ui-autocomplete .pos-ac-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1 1 auto;
        }

        ul.ui-autocomplete .pos-ac-name {
            font-weight: 600;
            color: #0f172a;
            font-size: 13.5px;
        }

        ul.ui-autocomplete .pos-ac-phone {
            font-weight: 400;
            color: #64748b;
            font-size: 12px;
            margin-top: 2px;
        }

        ul.ui-autocomplete .pos-ac-chevron {
            color: #cbd5e1;
            font-size: 12px;
            flex: 0 0 auto;
        }

        .pos-glass-select {
            flex: 1 1 auto !important;
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            min-height: 0 !important;
            padding: 0 32px 0 11px !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #0f172a !important;
            outline: none !important;
            cursor: pointer !important;
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 11px center !important;
            box-sizing: border-box !important;
        }

        .pos-glass-select:focus {
            background-color: transparent !important;
            box-shadow: none !important;
            border: none !important;
            outline: none !important;
        }

        /* Action Buttons Addons */
        .pos-glass-btn-addon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 35px !important;
            max-width: 38px !important;
            padding: 0 !important;
            background: rgba(248, 250, 252, 0.45) !important;
            border: none !important;
            border-left: 1px solid rgba(226, 232, 240, 0.7) !important;
            border-radius: 0 !important;
            color: #64748b !important;
            transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1) !important;
            cursor: pointer !important;
            box-sizing: border-box !important;
        }

        .pos-glass-btn-addon a {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 100% !important;
            color: inherit !important;
            text-decoration: none !important;
            padding: 0 8px !important;
            box-sizing: border-box !important;
        }

        .pos-glass-btn-addon a i {
            font-size: 13.5px !important;
            transition: transform 0.18s ease, color 0.18s ease !important;
        }

        .pos-glass-btn-addon:hover {
            background: #ffffff !important;
            color: #4f46e5 !important;
        }

        .pos-glass-btn-addon:hover a i {
            transform: scale(1.15) !important;
        }

        /* Add Button Accent (Add Customer & Add Manually) */
        .pos-glass-btn-add {
            color: #059669 !important;
        }

        .pos-glass-btn-add:hover {
            background: rgba(236, 253, 245, 0.95) !important;
            color: #047857 !important;
        }

        /* Readonly Lock integration for Glass Group */
        .pos-select-lock-wrap.is-locked .pos-glass-group {
            background: rgba(241, 245, 249, 0.82) !important;
            border-color: rgba(203, 213, 225, 0.7) !important;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.03) !important;
        }

        .pos-select-lock-wrap.is-locked .pos-glass-lead-addon {
            background: rgba(226, 232, 240, 0.6) !important;
            color: #94a3b8 !important;
        }

        .pos-select-lock-wrap .pos-select-lock-badge {
            right: 30px !important;
        }

        /* General Fallback for modal and non-glass form controls */
        #pos-sale-form .form-control:not(.pos-glass-input):not(.pos-glass-select) {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(203, 213, 225, 0.8) !important;
            border-radius: 10px !important;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.03) !important;
            font-size: 13px !important;
            color: #1e293b !important;
            height: 38px !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        #pos-sale-form .form-control:not(.pos-glass-input):not(.pos-glass-select):focus {
            background: #ffffff !important;
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18), inset 0 1px 1px rgba(0, 0, 0, 0.02) !important;
            outline: none !important;
        }

        /* 4. Cart Items Glass Table Container - Natural Fill & Smart Overflow */
        #pos #left-middle {
            background: transparent !important;
            border-radius: 14px !important;
            flex: 1 1 auto !important;
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            min-height: 0 !important;
            height: 100% !important;
            position: relative !important;
            overflow: hidden !important;
            margin: 0 !important;
        }

        #pos #product-list {
            position: relative !important;
            width: 100% !important;
            height: 100% !important;
            min-height: 80px !important;
            max-height: 100% !important;
            flex: 1 1 auto !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.5) transparent;
            background: rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(14px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(14px) saturate(180%) contrast(92%) !important;
            border: 1px solid rgba(255, 255, 255, 0.95) !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04), inset 0 1px 2px rgba(255, 255, 255, 0.8) !important;
        }

        /* Selected Items Table Styling */
        #posTable {
            table-layout: fixed !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: 100% !important;
            background: transparent !important;
            margin: 0 !important;
        }

        #posTable thead {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 25 !important;
        }

        #posTable thead tr {
            background: transparent !important;
            border: none !important;
        }

        #posTable thead th,
        #posTable>thead>tr>th,
        #posTable>thead:first-child>tr:first-child>th,
        .table#posTable>thead:first-child>tr:first-child>th,
        .tableFloatingHeader th {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.96) 0%, rgba(15, 23, 42, 0.98) 100%) !important;
            backdrop-filter: blur(14px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(14px) saturate(180%) !important;
            color: #ffffff !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 0.05em !important;
            text-transform: uppercase !important;
            border: none !important;
            border-bottom: 2px solid rgba(99, 102, 241, 0.7) !important;
            border-top: none !important;
            padding: 9px 5px !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15), inset 0 1px 1px rgba(255, 255, 255, 0.15) !important;
            white-space: nowrap !important;
            vertical-align: middle !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.4) !important;
        }

        #posTable thead th:first-child,
        #posTable>thead:first-child>tr:first-child>th:first-child {
            border-top-left-radius: 12px !important;
        }

        #posTable thead th:last-child,
        #posTable>thead:first-child>tr:first-child>th:last-child {
            border-top-right-radius: 12px !important;
        }

        #posTable thead th i {
            margin-right: 3px;
            font-size: 11px;
            opacity: 0.9;
            color: #a5b4fc;
        }

        #posTable thead th:nth-child(1),
        #posTable .cart-col-thumb {
            width: 46px !important;
            text-align: center !important;
        }

        #posTable thead th:nth-child(2),
        #posTable .cart-col-name {
            width: auto !important;
            text-align: left !important;
        }

        #posTable thead th:nth-child(3),
        #posTable .cart-col-price {
            width: 72px !important;
            text-align: center !important;
        }

        #posTable thead th:nth-child(4),
        #posTable .cart-col-qty {
            width: 68px !important;
            text-align: center !important;
        }

        #posTable thead th:nth-child(5),
        #posTable .cart-col-subtotal {
            width: 78px !important;
            text-align: right !important;
        }

        #posTable thead th:nth-child(6),
        #posTable .cart-col-del {
            width: 34px !important;
            text-align: center !important;
        }

        #posTable tbody tr {
            background: rgba(255, 255, 255, 0.78) !important;
            transition: all 0.15s ease !important;
        }

        #posTable tbody tr:nth-child(even) {
            background: rgba(248, 250, 252, 0.65) !important;
        }

        #posTable tbody tr:hover {
            background: #ffffff !important;
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.25) !important;
        }

        #posTable tbody td {
            border: none !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.65) !important;
            padding: 5px 4px !important;
            vertical-align: middle !important;
            font-size: 12px !important;
            color: #1e293b !important;
        }

        #posTable tbody td:nth-child(1),
        #posTable tbody td.cart-col-thumb {
            width: 46px !important;
            text-align: center !important;
        }

        #posTable tbody td:nth-child(2),
        #posTable tbody td.cart-col-name {
            width: auto !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            line-height: 1.35 !important;
            cursor: pointer !important;
            word-break: break-word !important;
        }

        #posTable tbody td:nth-child(2):hover,
        #posTable tbody td.cart-col-name:hover {
            color: #4f46e5 !important;
        }

        #posTable tbody td:nth-child(3),
        #posTable tbody td.cart-col-price {
            width: 72px !important;
            text-align: center !important;
        }

        #posTable tbody td:nth-child(4),
        #posTable tbody td.cart-col-qty {
            width: 68px !important;
            text-align: center !important;
        }

        #posTable tbody td:nth-child(5),
        #posTable tbody td.cart-col-subtotal {
            width: 78px !important;
            text-align: right !important;
        }

        #posTable tbody td:nth-child(6),
        #posTable tbody td.cart-col-del {
            width: 34px !important;
            text-align: center !important;
        }

        #posTable tbody td img,
        #posTable img {
            width: 36px !important;
            height: 36px !important;
            object-fit: cover !important;
            border-radius: 8px !important;
            border: 1px solid rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.08) !important;
            display: block !important;
            margin: 0 auto !important;
        }

        #posTable input.form-control {
            height: 28px !important;
            padding: 2px 4px !important;
            border-radius: 7px !important;
            border: 1px solid rgba(203, 213, 225, 0.85) !important;
            background: rgba(255, 255, 255, 0.95) !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            text-align: center !important;
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.04) !important;
            transition: all 0.2s ease !important;
        }

        #posTable input.form-control:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2) !important;
            background: #ffffff !important;
            outline: none !important;
        }

        #posTable td.text-right,
        #posTable td[id^="subTotal_"],
        #posTable span.ssubtotal {
            font-weight: 700 !important;
            color: #0f172a !important;
            font-size: 13px !important;
        }

        /* Delete button cursor & micro-interaction */
        #posTable .cart-col-del,
        #posTable .cart-col-del i,
        #posTable .cart-col-del .fa-times,
        #posTable .fa-times,
        #posTable tbody td.cart-col-del,
        #posTable thead th.cart-col-del {
            cursor: pointer !important;
            user-select: none !important;
        }

        #posTable .fa-times {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 24px !important;
            height: 24px !important;
            border-radius: 50% !important;
            color: #ef4444 !important;
            background: rgba(239, 68, 68, 0.1) !important;
            border: 1px solid rgba(239, 68, 68, 0.25) !important;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1) !important;
            cursor: pointer !important;
            font-size: 11px !important;
            box-shadow: 0 1px 3px rgba(239, 68, 68, 0.08) !important;
        }

        #posTable .fa-times:hover {
            background: #ef4444 !important;
            border-color: #ef4444 !important;
            color: #ffffff !important;
            transform: scale(1.22) rotate(90deg) !important;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
        }

        #posTable .fa-times:active {
            transform: scale(0.95) rotate(90deg) !important;
        }

        /* Row deletion smooth transition states */
        #posTable tbody tr.row-target-delete {
            background: rgba(239, 68, 68, 0.09) !important;
            outline: 1.5px dashed rgba(239, 68, 68, 0.5) !important;
            outline-offset: -2px;
        }

        #posTable tbody tr.row-deleting {
            background: rgba(239, 68, 68, 0.15) !important;
            transform: translateX(30px) scale(0.96) !important;
            opacity: 0 !important;
            pointer-events: none !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        /* Confirm Delete Liquid Glass Modal */
        #confirmDeleteModal .confirm-glass-card {
            background: rgba(255, 255, 255, 0.88) !important;
            backdrop-filter: blur(28px) saturate(200%) !important;
            -webkit-backdrop-filter: blur(28px) saturate(200%) !important;
            border: 1px solid rgba(255, 255, 255, 0.95) !important;
            border-radius: 20px !important;
            box-shadow: 0 25px 60px -12px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.7) inset !important;
            overflow: hidden;
            position: relative;
        }

        .confirm-icon-pulse {
            width: 58px;
            height: 58px;
            margin: 0 auto 16px auto;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(244, 63, 94, 0.2) 100%);
            border: 2px solid rgba(239, 68, 68, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ef4444;
            font-size: 24px;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.2);
            animation: confirmPulse 2s infinite ease-in-out;
        }

        @keyframes confirmPulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 20px rgba(239, 68, 68, 0.2);
            }

            50% {
                transform: scale(1.06);
                box-shadow: 0 0 28px rgba(239, 68, 68, 0.35);
            }
        }

        .confirm-title {
            font-size: 18px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            margin: 0 0 8px 0 !important;
            letter-spacing: -0.01em;
        }

        .confirm-message {
            font-size: 13.5px !important;
            color: #475569 !important;
            line-height: 1.5 !important;
            margin-bottom: 22px !important;
        }

        .confirm-item-name {
            font-weight: 700;
            color: #0f172a;
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: bottom;
        }

        .confirm-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .btn-cancel-confirm {
            flex: 1;
            background: rgba(241, 245, 249, 0.9) !important;
            border: 1px solid rgba(203, 213, 225, 0.9) !important;
            color: #475569 !important;
            border-radius: 12px !important;
            padding: 10px 18px !important;
            font-weight: 600 !important;
            font-size: 13.5px !important;
            transition: all 0.2s ease !important;
        }

        .btn-cancel-confirm:hover {
            background: #ffffff !important;
            border-color: #94a3b8 !important;
            color: #0f172a !important;
            transform: translateY(-1px);
        }

        .btn-danger-confirm {
            flex: 1;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
            border: 1px solid rgba(239, 68, 68, 0.6) !important;
            color: #ffffff !important;
            border-radius: 12px !important;
            padding: 10px 18px !important;
            font-weight: 700 !important;
            font-size: 13.5px !important;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35) !important;
            transition: all 0.2s ease !important;
        }

        .btn-danger-confirm:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.45) !important;
            transform: translateY(-1px);
        }

        /* Modern Toastr Notification Design */
        #toast-container {
            z-index: 999999 !important;
        }

        #toast-container>div {
            border-radius: 14px !important;
            box-shadow: 0 16px 36px -6px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.2) inset !important;
            opacity: 0.98 !important;
            padding: 16px 18px 16px 52px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            letter-spacing: -0.01em !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
        }

        #toast-container>.toast-warning {
            background-color: #f59e0b !important;
            color: #ffffff !important;
        }

        #toast-container>.toast-success {
            background-color: #10b981 !important;
            color: #ffffff !important;
        }

        #toast-container>.toast-error {
            background-color: #ef4444 !important;
            color: #ffffff !important;
        }

        #toast-container>.toast-info {
            background-color: #0284c7 !important;
            color: #ffffff !important;
        }

        #toast-container .toast-close-button {
            font-size: 18px !important;
            font-weight: 400 !important;
            color: #ffffff !important;
            opacity: 0.8 !important;
            text-shadow: none !important;
            top: -2px !important;
            right: 2px !important;
        }

        #toast-container .toast-close-button:hover {
            opacity: 1 !important;
        }

        #toast-container .toast-progress {
            background-color: rgba(255, 255, 255, 0.45) !important;
            height: 3px !important;
        }

        /* 5. Liquid Glass Sticky Footer: totalTable + Payment & Reset buttons */
        #pos-sticky-footer {
            margin-top: auto !important;
            position: -webkit-sticky !important;
            position: sticky !important;
            bottom: 0 !important;
            z-index: 999 !important;
            width: 100% !important;
            box-sizing: border-box !important;
            flex-shrink: 0 !important;
            flex-grow: 0 !important;
            background: rgba(255, 255, 255, 0.94) !important;
            backdrop-filter: blur(20px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) contrast(92%) !important;
            padding: 6px 8px 8px 8px !important;
            border-top: 1px solid rgba(255, 255, 255, 0.95) !important;
            border-radius: 16px 16px 0 0 !important;
            box-shadow: 0 -10px 28px rgba(15, 23, 42, 0.12),
                0 -1px 3px rgba(15, 23, 42, 0.06),
                inset 0 1px 1px rgba(255, 255, 255, 0.95) !important;
        }

        /* Top crystalline refraction line */
        #pos-sticky-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.9) 25%,
                    rgba(255, 255, 255, 1) 50%,
                    rgba(255, 255, 255, 0.9) 75%,
                    rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
        }

        #pos-sticky-footer #left-bottom {
            margin: 0 0 6px 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        #pos-sticky-footer #num,
        #pos-sticky-footer #hidesuspend {
            display: none !important;
        }

        #pos-sticky-footer #botbuttons {
            position: static !important;
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            width: 100% !important;
            float: none !important;
            clear: both !important;
            flex-shrink: 0 !important;
        }

        #pos-sticky-footer #botbuttons::before {
            display: none !important;
        }

        /* Unbreakable Side-by-Side Flex Layout: Payment and Reset always beside each other, never another column or row */
        #botbuttons .pos-action-btn-group,
        #botbuttons #posActionButtons,
        #botbuttons .row {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: stretch !important;
            justify-content: space-between !important;
            gap: 6px !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box !important;
            float: none !important;
            clear: both !important;
        }

        /* Suppress Bootstrap 3 table pseudo-elements that act as rogue flex items */
        #botbuttons .pos-action-btn-group::before,
        #botbuttons .pos-action-btn-group::after,
        #botbuttons #posActionButtons::before,
        #botbuttons #posActionButtons::after,
        #botbuttons .row::before,
        #botbuttons .row::after {
            display: none !important;
            content: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        /* Payment column dynamically takes all available space beside Reset */
        #botbuttons #paymentBtnCol,
        #paymentBtnCol {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            width: auto !important;
            float: none !important;
            padding: 0 !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Reset column stays locked beside Payment on the same row without wrapping */
        #botbuttons #resetBtnCol,
        #resetBtnCol {
            flex: 0 0 28% !important;
            width: 28% !important;
            min-width: 72px !important;
            max-width: 110px !important;
            float: none !important;
            padding: 0 !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .d-none,
        #botbuttons #resetBtnCol.d-none,
        #resetBtnCol.d-none,
        #botbuttons #resetCartBtn.d-none,
        #resetCartBtn.d-none {
            display: none !important;
            width: 0 !important;
            max-width: 0 !important;
            min-width: 0 !important;
            flex: 0 0 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Liquid Glass Emerald Payment Button */
        #botbuttons #payment {
            position: relative !important;
            width: 100% !important;
            height: 48px !important;
            min-height: 48px !important;
            margin: 0 !important;
            padding: 0 10px !important;
            border-radius: 12px !important;
            font-size: 14.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            color: #ffffff !important;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.94) 0%, rgba(5, 150, 105, 0.96) 50%, rgba(4, 120, 87, 0.98) 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.38),
                inset 0 1px 2px rgba(255, 255, 255, 0.5),
                inset 0 -2px 4px rgba(0, 0, 0, 0.12) !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25) !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
            box-sizing: border-box !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            line-height: normal !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        #botbuttons #payment i {
            margin-right: 6px !important;
            font-size: 1.1em !important;
            flex-shrink: 0 !important;
        }

        /* Liquid Glass Specular Reflection Highlight */
        #botbuttons #payment::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 8%;
            right: 8%;
            height: 40%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.38) 0%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: 10px 10px 50% 50%;
            pointer-events: none;
        }

        #botbuttons #payment:hover {
            background: linear-gradient(135deg, rgba(52, 211, 153, 0.96) 0%, rgba(16, 185, 129, 0.98) 50%, rgba(5, 150, 105, 1) 100%) !important;
            transform: translateY(-2px) scale(1.005) !important;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.52),
                inset 0 1px 3px rgba(255, 255, 255, 0.7) !important;
        }

        #botbuttons #payment:active {
            transform: translateY(1px) scale(0.995) !important;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.35),
                inset 0 1px 1px rgba(0, 0, 0, 0.15) !important;
        }

        /* Liquid Glass Amber Reset Button */
        #botbuttons #resetCartBtn {
            position: relative !important;
            width: 100% !important;
            height: 48px !important;
            min-height: 48px !important;
            margin: 0 !important;
            padding: 0 8px !important;
            border-radius: 12px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            color: #ffffff !important;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.94) 0%, rgba(217, 119, 6, 0.96) 50%, rgba(180, 83, 9, 0.98) 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.38),
                inset 0 1px 2px rgba(255, 255, 255, 0.5),
                inset 0 -2px 4px rgba(0, 0, 0, 0.12) !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25) !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
            box-sizing: border-box !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none !important;
            cursor: pointer !important;
            line-height: normal !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        #botbuttons #resetCartBtn i {
            margin-right: 5px !important;
            font-size: 1.05em !important;
            flex-shrink: 0 !important;
        }

        /* Liquid Glass Specular Reflection Highlight for Reset */
        #botbuttons #resetCartBtn::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 8%;
            right: 8%;
            height: 40%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.38) 0%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: 10px 10px 50% 50%;
            pointer-events: none;
        }

        #botbuttons #resetCartBtn:hover {
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.96) 0%, rgba(245, 158, 11, 0.98) 50%, rgba(217, 119, 6, 1) 100%) !important;
            transform: translateY(-2px) scale(1.005) !important;
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.52),
                inset 0 1px 3px rgba(255, 255, 255, 0.7) !important;
            color: #ffffff !important;
            text-decoration: none !important;
        }

        #botbuttons #resetCartBtn:active {
            transform: translateY(1px) scale(0.995) !important;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.35),
                inset 0 1px 1px rgba(0, 0, 0, 0.15) !important;
        }

        /* 6. Right Column: Product Catalog Glass Panel */
        #pos #cp {
            width: 60% !important;
            flex: 0 0 60% !important;
            height: 100% !important;
            max-height: 100% !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
        }

        #pos #cp #cpinner {
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            box-sizing: border-box !important;
            background: rgba(255, 255, 255, 0.75) !important;
            backdrop-filter: blur(20px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) contrast(92%) !important;
            border: 1px solid rgba(255, 255, 255, 0.9) !important;
            border-radius: 18px !important;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.06),
                inset 0 1px 1px rgba(255, 255, 255, 0.95) !important;
            margin: 0 0 0 4px !important;
            padding: 10px !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
        }

        #pos .quick-menu {
            height: 100% !important;
            max-height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            flex: 1 1 auto !important;
            min-height: 0 !important;
        }

        #pos #proContainer {
            height: 100% !important;
            max-height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            flex: 1 1 auto !important;
            min-height: 0 !important;
            padding: 0 !important;
        }

        #pos #ajaxproducts {
            flex: 1 1 auto !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
        }

        #item-list.pos-item-list {
            flex: 1 1 auto !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        /* Product Search Glass Pill */
        .pos-catalog-search-group {
            background: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(14px) saturate(180%) contrast(92%) !important;
            -webkit-backdrop-filter: blur(14px) saturate(180%) contrast(92%) !important;
            border: 1px solid rgba(255, 255, 255, 0.95) !important;
            border-radius: 20px !important;
            box-shadow: 0 4px 14px -2px rgba(15, 23, 42, 0.05), 0 0 0 1px rgba(203, 213, 225, 0.65), inset 0 1px 1px #fff !important;
            height: 38px !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .pos-catalog-search-group:hover {
            background: rgba(255, 255, 255, 0.95) !important;
            border-color: #ffffff !important;
            box-shadow: 0 6px 18px rgba(139, 92, 246, 0.1), 0 0 0 1px rgba(196, 181, 253, 0.8), inset 0 1px 1px #fff !important;
        }

        .pos-catalog-search-group:focus-within {
            background: #ffffff !important;
            border-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2), 0 6px 20px -2px rgba(139, 92, 246, 0.15), 0 0 0 1px #8b5cf6, inset 0 1px 2px #fff !important;
        }

        .pos-catalog-search-group .pos-glass-lead-addon {
            width: 36px !important;
            min-width: 36px !important;
            border-radius: 20px 0 0 20px !important;
            border-right: none !important;
            background: transparent !important;
            padding-left: 12px !important;
            color: #8b5cf6 !important;
            font-size: 14.5px !important;
        }

        .pos-catalog-search-group #product_search {
            height: 100% !important;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            padding: 0 16px 0 6px !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            outline: none !important;
        }

        .pos-catalog-search-group #product_search::placeholder {
            color: #94a3b8 !important;
        }

        /* 6b. Product Grid (6 in Large & Medium, 4 in Small) */
        #pos #product-content {
            display: grid !important;
            grid-template-columns: repeat(6, 1fr) !important;
            gap: 7px !important;
            padding: 2px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* -------------------------------------------------------------
                   RESPONSIVE SYSTEM FOR ALL DEVICES
                   ------------------------------------------------------------- */

        /* A. Large Desktops & Wide Monitors (>= 1200px) */
        @media (min-width: 1200px) {
            #posMobileTabs {
                display: none !important;
            }

            #pos {
                display: flex !important;
                flex-direction: row !important;
            }

            #pos #pos-sale-form,
            #pos.mobile-view-catalog #pos-sale-form,
            #pos.mobile-view-cart #pos-sale-form {
                display: flex !important;
                width: 40% !important;
                flex: 0 0 40% !important;
            }

            #pos #cp,
            #pos.mobile-view-catalog #cp,
            #pos.mobile-view-cart #cp {
                display: flex !important;
                width: 60% !important;
                flex: 0 0 60% !important;
            }

            #pos #product-content {
                grid-template-columns: repeat(6, 1fr) !important;
                gap: 7px !important;
            }
        }

        /* B. iPad Mini & Tablets (721px to 1199px)
                      - iPad Mini 6 Portrait: 744px
                      - iPad Mini 1-5 Portrait: 768px
                      - iPad Mini 1-5 Landscape: 1024px
                      - iPad Mini 6 Landscape: 1133px
                      - iPad Air / Pro / Tablets: 820px - 1199px
                */
        @media (min-width: 721px) and (max-width: 1199px) {
            #posMobileTabs {
                display: none !important;
            }

            #pos {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                overflow: hidden !important;
            }

            /* Balanced split: 48% Cart, 52% Catalog on iPad Mini Portrait */
            #pos #pos-sale-form,
            #pos.mobile-view-catalog #pos-sale-form,
            #pos.mobile-view-cart #pos-sale-form {
                display: flex !important;
                flex-direction: column !important;
                width: 48% !important;
                flex: 0 0 48% !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                overflow: hidden !important;
            }

            #pos #cp,
            #pos.mobile-view-catalog #cp,
            #pos.mobile-view-cart #cp {
                display: flex !important;
                flex-direction: column !important;
                width: 52% !important;
                flex: 0 0 52% !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                overflow: hidden !important;
            }

            #pos #leftdiv {
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                flex: 1 1 0% !important;
                padding: 6px 6px 4px 6px !important;
                border-radius: 14px !important;
                margin: 0 3px 0 0 !important;
                overflow: hidden !important;
                box-sizing: border-box !important;
            }

            #pos #cp #cpinner {
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                flex: 1 1 0% !important;
                padding: 6px !important;
                border-radius: 14px !important;
                margin: 0 0 0 3px !important;
                overflow: hidden !important;
            }

            #pos #proContainer {
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                flex: 1 1 0% !important;
                overflow: hidden !important;
            }

            #pos #ajaxproducts {
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                flex: 1 1 0% !important;
                overflow: hidden !important;
            }

            #pos #item-list {
                flex: 1 1 0% !important;
                min-height: 0 !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }

            /* Product Grid: 3 clean, spacious cards per row on iPad Mini Portrait */
            #pos #product-content {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 6px !important;
                padding: 2px !important;
                box-sizing: border-box !important;
            }

            #pos .btn-prni,
            .btn-prni {
                height: 192px !important;
                min-height: 192px !important;
                max-height: 192px !important;
                padding: 5px 4px !important;
            }

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 100px !important;
                min-height: 100px !important;
                max-height: 100px !important;
            }

            #pos .btn-prni .p-title,
            .btn-prni .p-title {
                font-size: 11.5px !important;
                line-height: 1.25 !important;
                max-height: 28px !important;
            }

            #pos .btn-prni .p-footer,
            .btn-prni .p-footer {
                height: 20px !important;
                min-height: 20px !important;
                max-height: 20px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 2px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            #pos .btn-prni .p-price,
            .btn-prni .p-price {
                font-size: 10.5px !important;
                max-width: 54% !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                min-width: 0 !important;
                line-height: 1.2 !important;
            }

            #pos .btn-prni .p-stock,
            .btn-prni .p-stock {
                font-size: 9.5px !important;
                padding: 1.5px 5px !important;
                max-width: 100% !important;
                white-space: nowrap !important;
                flex-shrink: 0 !important;
                min-width: 0 !important;
                line-height: 1.2 !important;
                box-sizing: border-box !important;
            }

            #pos .btn-prni .p-footer:not(:has(.p-price)) .p-stock,
            #pos .btn-prni .p-stock:only-child,
            .btn-prni .p-stock:only-child {
                margin: 0 auto !important;
                font-size: 10px !important;
                padding: 2px 7px !important;
                max-width: 100% !important;
            }

            /* Cart container flex containment: ensures footer with Payment & Reset buttons NEVER gets pushed off-screen */
            #left-top {
                flex: 0 0 auto !important;
            }

            #pos #print {
                display: flex !important;
                flex-direction: column !important;
                flex: 1 1 0% !important;
                min-height: 0 !important;
                max-height: 100% !important;
                overflow: hidden !important;
                margin-bottom: 2px !important;
            }

            #pos #left-middle {
                display: flex !important;
                flex-direction: column !important;
                flex: 1 1 0% !important;
                min-height: 0 !important;
                max-height: 100% !important;
                overflow: hidden !important;
            }

            #pos #product-list {
                position: relative !important;
                width: 100% !important;
                height: auto !important;
                flex: 1 1 0% !important;
                min-height: 0 !important;
                max-height: 100% !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                -webkit-overflow-scrolling: touch !important;
                border-radius: 10px !important;
            }

            /* Cart Item Table: Perfectly dimensioned columns, no header collision, no clipped numbers */
            #posTable {
                width: 100% !important;
                table-layout: fixed !important;
            }

            #posTable thead th,
            #posTable tbody td {
                padding: 4px 2px !important;
                box-sizing: border-box !important;
                vertical-align: middle !important;
            }

            #posTable thead th {
                font-size: 9.5px !important;
                font-weight: 700 !important;
                letter-spacing: 0.2px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            /* Col 1: Thumb */
            #posTable thead th:nth-child(1),
            #posTable tbody td:nth-child(1),
            #posTable .cart-col-thumb {
                width: 34px !important;
                max-width: 34px !important;
                min-width: 34px !important;
                text-align: center !important;
                padding: 3px 1px !important;
                overflow: hidden !important;
            }

            #posTable tbody td img.cart-thumb-img,
            #posTable img.cart-thumb-img,
            #posTable tbody td:nth-child(1) img {
                width: 26px !important;
                height: 26px !important;
                border-radius: 5px !important;
                margin: 0 auto !important;
                display: block !important;
            }

            /* Col 2: Name & SKU */
            #posTable thead th:nth-child(2),
            #posTable tbody td:nth-child(2),
            #posTable .cart-col-name {
                width: auto !important;
                font-size: 11px !important;
                line-height: 1.25 !important;
                word-break: break-word !important;
                overflow: hidden !important;
                padding: 3px 4px !important;
            }

            #posTable .cart-item-sku {
                font-size: 9.5px !important;
                color: #64748b !important;
                display: block !important;
            }

            #posTable .cart-item-name {
                font-size: 11px !important;
                font-weight: 600 !important;
                color: #1e293b !important;
                line-height: 1.25 !important;
            }

            /* Col 3: Price */
            #posTable thead th:nth-child(3),
            #posTable tbody td:nth-child(3),
            #posTable .cart-col-price {
                width: 54px !important;
                max-width: 54px !important;
                min-width: 54px !important;
                text-align: center !important;
                padding: 3px 1px !important;
                white-space: nowrap !important;
            }

            /* Col 4: Qty */
            #posTable thead th:nth-child(4),
            #posTable tbody td:nth-child(4),
            #posTable .cart-col-qty {
                width: 44px !important;
                max-width: 44px !important;
                min-width: 44px !important;
                text-align: center !important;
                padding: 3px 1px !important;
            }

            #posTable input.form-control {
                height: 25px !important;
                font-size: 11.5px !important;
                font-weight: 700 !important;
                padding: 1px 2px !important;
                width: 100% !important;
                text-align: center !important;
                border-radius: 6px !important;
                -moz-appearance: textfield !important;
            }

            #posTable input[type="number"]::-webkit-outer-spin-button,
            #posTable input[type="number"]::-webkit-inner-spin-button {
                -webkit-appearance: none !important;
                margin: 0 !important;
            }

            /* Col 5: Subtotal */
            #posTable thead th:nth-child(5),
            #posTable tbody td:nth-child(5),
            #posTable .cart-col-subtotal {
                width: 60px !important;
                max-width: 60px !important;
                min-width: 60px !important;
                font-size: 11.5px !important;
                font-weight: 700 !important;
                text-align: right !important;
                padding: 3px 2px !important;
                white-space: nowrap !important;
            }

            /* Col 6: Delete */
            #posTable thead th:nth-child(6),
            #posTable tbody td:nth-child(6),
            #posTable .cart-col-del {
                width: 24px !important;
                max-width: 24px !important;
                min-width: 24px !important;
                text-align: center !important;
                padding: 3px 1px !important;
            }

            #posTable .fa-times {
                width: 19px !important;
                height: 19px !important;
                font-size: 9px !important;
                line-height: 19px !important;
            }

            /* Sticky Footer & Unbreakable Payment & Reset Buttons */
            #pos-sticky-footer {
                flex: 0 0 auto !important;
                flex-shrink: 0 !important;
                margin-top: auto !important;
                padding: 4px 6px 5px 6px !important;
                border-radius: 12px 12px 0 0 !important;
                background: rgba(255, 255, 255, 0.96) !important;
                z-index: 999 !important;
                overflow: hidden !important;
                box-sizing: border-box !important;
                width: 100% !important;
            }

            #pos-sticky-footer #left-bottom {
                margin: 0 0 3px 0 !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            #pos-sticky-footer table#totalTable {
                width: 100% !important;
                table-layout: fixed !important;
                margin: 0 !important;
                box-sizing: border-box !important;
            }

            #pos-sticky-footer table#totalTable td {
                padding: 3px 4px !important;
                font-size: 10.5px !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }

            #pos-sticky-footer table#totalTable .ptg-row-summary td:nth-child(1) {
                width: 17% !important;
            }

            #pos-sticky-footer table#totalTable .ptg-row-summary td:nth-child(2) {
                width: 33% !important;
            }

            #pos-sticky-footer table#totalTable .ptg-row-summary td:nth-child(3) {
                width: 17% !important;
            }

            #pos-sticky-footer table#totalTable .ptg-row-summary td:nth-child(4) {
                width: 33% !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-field-cell {
                width: 50% !important;
                padding: 3px 5px !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-extra-field {
                gap: 4px !important;
                width: 100% !important;
                justify-content: space-between !important;
                min-width: 0 !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-extra-label {
                min-width: 44px !important;
                max-width: 50px !important;
                font-size: 10.5px !important;
                flex: 0 0 auto !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-extra-control {
                gap: 3px !important;
                flex: 1 1 auto !important;
                min-width: 0 !important;
                justify-content: flex-end !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-field-input {
                width: 100% !important;
                max-width: 72px !important;
                min-width: 44px !important;
                height: 24px !important;
                padding: 2px 4px !important;
                font-size: 11px !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon {
                gap: 3px !important;
                width: 100% !important;
                justify-content: flex-end !important;
                min-width: 0 !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-input {
                width: 100% !important;
                max-width: 60px !important;
                min-width: 38px !important;
                flex: 1 1 auto !important;
                height: 24px !important;
                padding: 2px 4px !important;
                font-size: 10.5px !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-apply {
                padding: 2px 6px !important;
                font-size: 10.5px !important;
                height: 24px !important;
                line-height: 20px !important;
                flex: 0 0 auto !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-apply i {
                font-size: 9.5px !important;
                margin-right: 2px !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-status {
                gap: 4px !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-applied {
                padding: 2px 5px !important;
                font-size: 10px !important;
                gap: 3px !important;
                min-width: 0 !important;
                max-width: calc(100% - 20px) !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-applied-code {
                max-width: 50px !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                white-space: nowrap !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-coupon-remove {
                width: 16px !important;
                height: 16px !important;
                line-height: 16px !important;
                font-size: 10px !important;
                flex: 0 0 auto !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-badge {
                padding: 2px 6px !important;
                font-size: 10.5px !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-qty {
                font-size: 10px !important;
            }

            #pos-sticky-footer .pos-total-glass .ptg-total strong {
                font-size: 13.5px !important;
                white-space: nowrap !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable {
                padding: 0 !important;
                width: 100% !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable .ptg-payable-inner {
                padding: 5px 8px !important;
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable .ptg-payable-label {
                font-size: 12px !important;
            }

            #pos-sticky-footer table#totalTable td #gtotal {
                font-size: 15px !important;
                font-weight: 800 !important;
            }

            #botbuttons .pos-action-btn-group,
            #botbuttons #posActionButtons,
            #botbuttons .row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: stretch !important;
                justify-content: space-between !important;
                gap: 5px !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-sizing: border-box !important;
            }

            #paymentBtnCol {
                flex: 1 1 0% !important;
                min-width: 0 !important;
                width: auto !important;
                float: none !important;
                padding: 0 !important;
                margin: 0 !important;
                display: flex !important;
            }

            #resetBtnCol {
                flex: 0 0 28% !important;
                min-width: 68px !important;
                max-width: 100px !important;
                width: auto !important;
                float: none !important;
                padding: 0 !important;
                margin: 0 !important;
                display: flex !important;
            }

            #resetBtnCol.d-none,
            #resetCartBtn.d-none {
                display: none !important;
                width: 0 !important;
                min-width: 0 !important;
                max-width: 0 !important;
                flex: 0 0 0 !important;
            }

            #botbuttons #payment {
                width: 100% !important;
                height: 42px !important;
                font-size: 13px !important;
                padding: 0 6px !important;
                border-radius: 9px !important;
                white-space: nowrap !important;
                letter-spacing: 0.3px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                touch-action: manipulation !important;
                -webkit-tap-highlight-color: transparent !important;
            }

            #botbuttons #payment i {
                margin-right: 5px !important;
                font-size: 1.05em !important;
            }

            #botbuttons #resetCartBtn {
                width: 100% !important;
                height: 42px !important;
                font-size: 12px !important;
                padding: 0 4px !important;
                border-radius: 9px !important;
                white-space: nowrap !important;
                letter-spacing: 0.3px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                touch-action: manipulation !important;
                -webkit-tap-highlight-color: transparent !important;
            }

            #botbuttons #resetCartBtn i {
                margin-right: 4px !important;
                font-size: 0.95em !important;
            }

            /* Inputs & Search on iPad Mini */
            #left-top .form-group {
                margin-bottom: 2px !important;
            }

            #left-top .form-control,
            #left-top .pos-glass-group {
                height: 32px !important;
            }

            #left-top .pos-glass-lead-addon {
                width: 32px !important;
                min-width: 32px !important;
                max-width: 32px !important;
                font-size: 12px !important;
            }

            #left-top .pos-glass-btn-addon {
                min-width: 28px !important;
                max-width: 30px !important;
            }

            #left-top .pos-glass-btn-addon a i {
                font-size: 11.5px !important;
            }

            #left-top .pos-glass-input,
            #left-top .pos-glass-select {
                font-size: 11.5px !important;
            }

            .pos-catalog-search-group {
                height: 32px !important;
            }

            .pos-catalog-search-group #product_search {
                font-size: 12px !important;
            }
        }

        /* Landscape iPad Mini & 992px-1199px Tablets (e.g. 1024x768) */
        @media (min-width: 992px) and (max-width: 1199px) {

            #pos #pos-sale-form,
            #pos.mobile-view-catalog #pos-sale-form,
            #pos.mobile-view-cart #pos-sale-form {
                width: 47% !important;
                flex: 0 0 47% !important;
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                overflow: hidden !important;
            }

            #pos #cp,
            #pos.mobile-view-catalog #cp,
            #pos.mobile-view-cart #cp {
                width: 53% !important;
                flex: 0 0 53% !important;
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
                max-height: 100% !important;
                min-height: 0 !important;
                overflow: hidden !important;
            }

            #pos #product-content {
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 6px !important;
                padding: 2px !important;
            }

            #pos .btn-prni,
            .btn-prni {
                height: 188px !important;
                min-height: 188px !important;
                max-height: 188px !important;
                padding: 5px 4px !important;
            }

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 96px !important;
                min-height: 96px !important;
                max-height: 96px !important;
            }

            #pos .btn-prni .p-title,
            .btn-prni .p-title {
                font-size: 11px !important;
                line-height: 1.25 !important;
                max-height: 28px !important;
            }

            #pos .btn-prni .p-footer,
            .btn-prni .p-footer {
                height: 20px !important;
                min-height: 20px !important;
                max-height: 20px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 2px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            #pos .btn-prni .p-price,
            .btn-prni .p-price {
                font-size: 10.5px !important;
                max-width: 54% !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                min-width: 0 !important;
            }

            #pos .btn-prni .p-stock,
            .btn-prni .p-stock {
                font-size: 9.5px !important;
                padding: 1.5px 5px !important;
                max-width: 100% !important;
                white-space: nowrap !important;
                flex-shrink: 0 !important;
                min-width: 0 !important;
            }

            #pos .btn-prni .p-footer:not(:has(.p-price)) .p-stock,
            #pos .btn-prni .p-stock:only-child,
            .btn-prni .p-stock:only-child {
                margin: 0 auto !important;
                font-size: 10px !important;
                padding: 2px 7px !important;
                max-width: 100% !important;
            }

            /* Container Flex Containment */
            #pos #print {
                display: flex !important;
                flex-direction: column !important;
                flex: 1 1 0% !important;
                min-height: 0 !important;
                max-height: 100% !important;
                overflow: hidden !important;
                margin-bottom: 2px !important;
            }

            #pos #left-middle {
                display: flex !important;
                flex-direction: column !important;
                flex: 1 1 0% !important;
                min-height: 0 !important;
                max-height: 100% !important;
                overflow: hidden !important;
            }

            #pos #product-list {
                position: relative !important;
                width: 100% !important;
                height: auto !important;
                flex: 1 1 0% !important;
                min-height: 0 !important;
                max-height: 100% !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                -webkit-overflow-scrolling: touch !important;
                border-radius: 10px !important;
            }

            /* Cart Table Columns: perfectly aligned header and body, no clipped numbers or headers */
            #posTable {
                width: 100% !important;
                table-layout: fixed !important;
            }

            #posTable thead th {
                font-size: 10px !important;
                font-weight: 700 !important;
                letter-spacing: 0.3px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                padding: 4px 2px !important;
            }

            #posTable tbody td {
                padding: 3px 2px !important;
                vertical-align: middle !important;
            }

            /* Col 1: Thumb */
            #posTable thead th:nth-child(1),
            #posTable tbody td:nth-child(1),
            #posTable .cart-col-thumb {
                width: 36px !important;
                min-width: 36px !important;
                max-width: 36px !important;
                text-align: center !important;
                padding: 3px 1px !important;
            }

            /* Col 2: Name */
            #posTable thead th:nth-child(2),
            #posTable tbody td:nth-child(2),
            #posTable .cart-col-name {
                width: auto !important;
                padding: 3px 4px !important;
            }

            #posTable .cart-item-name {
                font-size: 11.5px !important;
                line-height: 1.25 !important;
            }

            #posTable .cart-item-sku {
                font-size: 10px !important;
            }

            /* Col 3: Price */
            #posTable thead th:nth-child(3),
            #posTable tbody td:nth-child(3),
            #posTable .cart-col-price {
                width: 62px !important;
                min-width: 62px !important;
                max-width: 62px !important;
                text-align: center !important;
                padding: 3px 2px !important;
            }

            /* Col 4: Qty */
            #posTable thead th:nth-child(4),
            #posTable tbody td:nth-child(4),
            #posTable .cart-col-qty {
                width: 48px !important;
                min-width: 48px !important;
                max-width: 48px !important;
                text-align: center !important;
                padding: 3px 1px !important;
            }

            /* Col 5: Subtotal */
            #posTable thead th:nth-child(5),
            #posTable tbody td:nth-child(5),
            #posTable .cart-col-subtotal {
                width: 70px !important;
                min-width: 70px !important;
                max-width: 70px !important;
                text-align: right !important;
                padding: 3px 3px !important;
                font-size: 11.5px !important;
                font-weight: 700 !important;
            }

            /* Col 6: Delete */
            #posTable thead th:nth-child(6),
            #posTable tbody td:nth-child(6),
            #posTable .cart-col-del {
                width: 26px !important;
                min-width: 26px !important;
                max-width: 26px !important;
                text-align: center !important;
                padding: 3px 1px !important;
            }

            /* Sticky Footer & Unbreakable Action Buttons */
            #pos-sticky-footer {
                flex: 0 0 auto !important;
                flex-shrink: 0 !important;
                margin-top: auto !important;
                padding: 4px 6px 5px 6px !important;
                border-radius: 12px 12px 0 0 !important;
                background: rgba(255, 255, 255, 0.96) !important;
                z-index: 999 !important;
            }

            #botbuttons .pos-action-btn-group,
            #botbuttons #posActionButtons,
            #botbuttons .row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: stretch !important;
                justify-content: space-between !important;
                gap: 5px !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-sizing: border-box !important;
            }

            #paymentBtnCol {
                flex: 1 1 0% !important;
                min-width: 0 !important;
                width: auto !important;
                float: none !important;
                padding: 0 !important;
                margin: 0 !important;
                display: flex !important;
            }

            #resetBtnCol {
                flex: 0 0 28% !important;
                min-width: 75px !important;
                max-width: 110px !important;
                width: auto !important;
                float: none !important;
                padding: 0 !important;
                margin: 0 !important;
                display: flex !important;
            }

            #resetBtnCol.d-none,
            #resetCartBtn.d-none {
                display: none !important;
                width: 0 !important;
                min-width: 0 !important;
                max-width: 0 !important;
                flex: 0 0 0 !important;
            }

            #botbuttons #payment,
            #botbuttons #resetCartBtn {
                width: 100% !important;
                height: 42px !important;
                font-size: 13px !important;
                padding: 0 6px !important;
                border-radius: 9px !important;
                white-space: nowrap !important;
                letter-spacing: 0.3px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                touch-action: manipulation !important;
                -webkit-tap-highlight-color: transparent !important;
            }
        }

        /* Special containment for Short Landscape Viewports (e.g. 1024x768 display, iPad Safari <= 768px height) */
        @media (min-width: 721px) and (max-height: 768px) {
            #header.navbar {
                min-height: 40px !important;
                height: 40px !important;
            }

            #header.navbar .navbar-brand {
                padding: 5px 10px !important;
                font-size: 14.5px !important;
            }

            #header.navbar .nav>li>a.btn {
                padding: 3px 7px !important;
                font-size: 11px !important;
            }

            #content {
                padding: 2px 4px 3px 4px !important;
            }

            #left-top .form-group {
                margin-bottom: 2px !important;
            }

            #left-top .form-control,
            #left-top .pos-glass-group {
                height: 30px !important;
            }

            #left-top .pos-glass-lead-addon {
                width: 30px !important;
                min-width: 30px !important;
                max-width: 30px !important;
                font-size: 11px !important;
            }

            #left-top .pos-glass-btn-addon {
                min-width: 26px !important;
                max-width: 28px !important;
            }

            #left-top .pos-glass-input,
            #left-top .pos-glass-select {
                font-size: 11px !important;
                padding: 0 6px !important;
            }

            .pos-catalog-search-group {
                height: 30px !important;
            }

            .pos-catalog-search-group #product_search {
                font-size: 11.5px !important;
            }

            #posTable thead th {
                padding: 3px 2px !important;
                font-size: 9.5px !important;
            }

            #posTable tbody td {
                padding: 2px 2px !important;
                font-size: 11px !important;
            }

            #posTable input.form-control {
                height: 24px !important;
                font-size: 11px !important;
                padding: 1px 2px !important;
            }

            #pos-sticky-footer {
                padding: 3px 5px 4px 5px !important;
                flex: 0 0 auto !important;
                flex-shrink: 0 !important;
                position: relative !important;
                bottom: 0 !important;
            }

            #pos-sticky-footer #left-bottom {
                margin: 0 0 2px 0 !important;
            }

            #pos-sticky-footer table#totalTable {
                width: 100% !important;
                table-layout: fixed !important;
            }

            #pos-sticky-footer table#totalTable td {
                padding: 1px 3px !important;
                font-size: 10px !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable {
                padding: 0 !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable .ptg-payable-inner {
                padding: 5px 9px !important;
            }

            #pos-sticky-footer table#totalTable td #gtotal {
                font-size: 14px !important;
            }

            #botbuttons #payment,
            #botbuttons #resetCartBtn {
                height: 36px !important;
                font-size: 12px !important;
            }

            #pos .btn-prni,
            .btn-prni {
                height: 178px !important;
                min-height: 178px !important;
                max-height: 178px !important;
                padding: 4px !important;
            }

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 88px !important;
                min-height: 88px !important;
                max-height: 88px !important;
                margin-bottom: 2px !important;
            }

            #pos .btn-prni .p-title,
            .btn-prni .p-title {
                font-size: 10px !important;
                line-height: 1.2 !important;
                max-height: 25px !important;
            }

            #pos .btn-prni .p-footer,
            .btn-prni .p-footer {
                height: 20px !important;
                min-height: 20px !important;
                max-height: 20px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 2px !important;
                width: 100% !important;
            }

            #pos .btn-prni .p-price,
            .btn-prni .p-price {
                font-size: 10px !important;
                max-width: 54% !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            #pos .btn-prni .p-stock,
            .btn-prni .p-stock {
                font-size: 9.5px !important;
                padding: 1.5px 5px !important;
                max-width: 100% !important;
                white-space: nowrap !important;
                flex-shrink: 0 !important;
            }

            #pos .btn-prni .p-footer:not(:has(.p-price)) .p-stock,
            #pos .btn-prni .p-stock:only-child,
            .btn-prni .p-stock:only-child {
                margin: 0 auto !important;
                font-size: 10px !important;
                padding: 2px 7px !important;
                max-width: 100% !important;
            }
        }

        /* C. Mobile Phones & Handheld Devices Only (<= 720px) */
        @media (max-width: 720px) {
            #content {
                padding: 2px 4px 4px 4px !important;
            }

            #header.navbar .navbar-brand {
                font-size: 14px !important;
                padding: 8px 6px !important;
            }

            #header.navbar .btn-group.visible-xs .btn {
                padding: 4px 6px !important;
                font-size: 11px !important;
            }

            /* Show Mobile Segmented View Tabs */
            #posMobileTabs {
                display: flex !important;
                flex: 0 0 auto !important;
                margin: 0 0 4px 0 !important;
                padding: 3px !important;
                background: rgba(255, 255, 255, 0.85) !important;
                backdrop-filter: blur(12px) !important;
                border-radius: 12px !important;
                gap: 4px !important;
                border: 1px solid rgba(255, 255, 255, 0.95) !important;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05) !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .pos-mob-btn {
                flex: 1 1 50% !important;
                height: 36px !important;
                border-radius: 9px !important;
                font-size: 13px !important;
                font-weight: 700 !important;
                border: none !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 6px !important;
                cursor: pointer !important;
                background: transparent !important;
                color: #64748b !important;
                transition: all 0.2s ease !important;
            }

            .pos-mob-btn.active {
                background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%) !important;
                color: #ffffff !important;
                box-shadow: 0 3px 10px rgba(99, 102, 241, 0.35) !important;
            }

            .pos-mob-btn .badge {
                background: rgba(255, 255, 255, 0.28) !important;
                color: #ffffff !important;
                font-size: 11px !important;
                padding: 2px 6px !important;
                border-radius: 8px !important;
            }

            .pos-mob-btn:not(.active) .badge {
                background: #e2e8f0 !important;
                color: #475569 !important;
            }

            /* Tab 1: Catalog View */
            #pos.mobile-view-catalog #pos-sale-form {
                display: none !important;
            }

            #pos.mobile-view-catalog #cp {
                display: flex !important;
                width: 100% !important;
                flex: 1 1 100% !important;
            }

            #pos.mobile-view-catalog #cp #cpinner {
                width: 100% !important;
                margin: 0 !important;
                padding: 8px !important;
                border-radius: 14px !important;
            }

            /* Tab 2: Cart & Checkout View */
            #pos.mobile-view-cart #cp {
                display: none !important;
            }

            #pos.mobile-view-cart #pos-sale-form {
                display: flex !important;
                width: 100% !important;
                flex: 1 1 100% !important;
            }

            #pos.mobile-view-cart #leftdiv {
                width: 100% !important;
                margin: 0 !important;
                padding: 8px 8px 0 8px !important;
                border-radius: 14px !important;
            }

            /* Mobile Product Grid: 3 per row on landscape phone, 2 on portrait phone */
            #pos #product-content {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 5px !important;
            }

            #pos .btn-prni,
            .btn-prni {
                height: 152px !important;
                min-height: 152px !important;
                max-height: 152px !important;
                padding: 5px 4px !important;
            }

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 72px !important;
                min-height: 72px !important;
                max-height: 72px !important;
            }

            /* Mobile Cart Table */
            #posTable thead th:nth-child(1),
            #posTable tbody td:nth-child(1) {
                width: 38px !important;
            }

            #posTable thead th:nth-child(3),
            #posTable tbody td:nth-child(3) {
                width: 62px !important;
            }

            #posTable thead th:nth-child(4),
            #posTable tbody td:nth-child(4) {
                width: 56px !important;
            }

            #posTable thead th:nth-child(5),
            #posTable tbody td:nth-child(5) {
                width: 70px !important;
            }

            #posTable thead th:nth-child(6),
            #posTable tbody td:nth-child(6) {
                width: 28px !important;
            }

            #botbuttons #payment,
            #botbuttons #resetCartBtn {
                height: 48px !important;
                font-size: 15px !important;
                white-space: nowrap !important;
            }

            /* Compact Order Tax / Shipping / Discount / Coupon fields */
            #pos-sticky-footer table#totalTable td.ptg-field-cell {
                padding: 4px 6px !important;
            }

            .pos-total-glass .ptg-extra-field {
                gap: 6px;
            }

            .pos-total-glass .ptg-extra-label {
                min-width: 48px;
                font-size: 10.5px;
            }

            .pos-total-glass .ptg-field-input {
                width: 76px;
                max-width: 76px;
            }

            .pos-total-glass .ptg-coupon-input {
                flex-basis: 76px;
                max-width: 76px !important;
            }

            .pos-total-glass .ptg-coupon-applied-code {
                max-width: 80px;
            }
        }

        /* D. Extra Small Phones (< 480px, e.g. iPhone SE, 360px-420px) */
        @media (max-width: 480px) {
            #pos #product-content {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 6px !important;
            }

            #pos .btn-prni,
            .btn-prni {
                height: 168px !important;
                min-height: 168px !important;
                max-height: 168px !important;
            }

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 85px !important;
                min-height: 85px !important;
                max-height: 85px !important;
            }
        }

        /* F. Low-Height Displays & Laptops (< 720px Height, e.g. 1366x768, 1024x600, Landscape Phone) */
        @media (max-height: 720px) {
            #header.navbar {
                min-height: 38px !important;
            }

            #header.navbar .navbar-brand {
                font-size: 13.5px !important;
                padding: 4px 6px !important;
            }

            #left-top .form-group {
                margin-bottom: 2px !important;
            }

            #left-top .form-control,
            #left-top .pos-glass-group {
                height: 28px !important;
            }

            #left-top .pos-glass-lead-addon {
                width: 28px !important;
                min-width: 28px !important;
                max-width: 28px !important;
                font-size: 11px !important;
            }

            #left-top .pos-glass-btn-addon {
                min-width: 24px !important;
                max-width: 26px !important;
            }

            #left-top .pos-glass-input,
            #left-top .pos-glass-select {
                font-size: 10.5px !important;
                padding: 0 5px !important;
            }

            #pos-sticky-footer {
                padding: 4px 6px 4px 6px !important;
            }

            #pos-sticky-footer #left-bottom {
                margin: 0 0 3px 0 !important;
            }

            #pos-sticky-footer table#totalTable td {
                padding: 1px 4px !important;
                font-size: 10.5px !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable {
                padding: 0 !important;
            }

            #pos-sticky-footer table#totalTable td.ptg-payable .ptg-payable-inner {
                padding: 6px 10px !important;
            }

            #botbuttons #payment,
            #botbuttons #resetCartBtn {
                height: 38px !important;
                font-size: 12.5px !important;
                white-space: nowrap !important;
            }

            #product_search {
                height: 32px !important;
                font-size: 12px !important;
                padding: 4px 12px !important;
            }

            #pos .btn-prni,
            .btn-prni {
                height: 130px !important;
                min-height: 130px !important;
                max-height: 130px !important;
                padding: 4px !important;
            }

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 58px !important;
                min-height: 58px !important;
                max-height: 58px !important;
                margin-bottom: 2px !important;
            }

            #pos .btn-prni .p-title,
            .btn-prni .p-title {
                height: 22px !important;
                min-height: 22px !important;
                max-height: 22px !important;
                font-size: 9.5px !important;
            }

            #pos .btn-prni .p-footer,
            .btn-prni .p-footer {
                height: 18px !important;
                min-height: 18px !important;
                max-height: 18px !important;
            }
        }

        /* Liquid Glass Product Card */
        #pos .btn-prni,
        .btn-prni {
            background: rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(190%) contrast(94%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(190%) contrast(94%) !important;
            border: 1px solid rgba(255, 255, 255, 0.9) !important;
            border-radius: 13px !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05),
                inset 0 1px 1px rgba(255, 255, 255, 0.95),
                inset 0 -1px 2px rgba(15, 23, 42, 0.02) !important;
            margin: 0 !important;
            padding: 7px 6px !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 190px !important;
            min-height: 190px !important;
            max-height: 190px !important;
            cursor: pointer !important;
            position: relative !important;
            overflow: hidden !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            text-align: center !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 991px) {

            #pos .btn-prni,
            .btn-prni {
                height: 200px !important;
                min-height: 200px !important;
                max-height: 200px !important;
            }
        }

        /* Disable sheen overlay that interferes with the image area */
        .btn-prni::before {
            display: none !important;
            content: none !important;
        }

        #pos .btn-prni:hover,
        .btn-prni:hover {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(24px) saturate(200%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(200%) !important;
            transform: translateY(-3px) scale(1.015) !important;
            border-color: rgba(99, 102, 241, 0.5) !important;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.16),
                inset 0 1px 1px rgba(255, 255, 255, 1) !important;
            z-index: 3 !important;
        }

        #pos .btn-prni:active,
        .btn-prni:active {
            transform: translateY(1px) scale(0.99) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08) !important;
        }

        #pos .btn-prni.out-of-stock,
        .btn-prni.out-of-stock {
            opacity: 0.65 !important;
            filter: grayscale(35%) !important;
            background: rgba(248, 250, 252, 0.7) !important;
        }

        /* Frosted Glass Thumbnail Container */
        #pos .btn-prni .p-thumb-wrap,
        .btn-prni .p-thumb-wrap {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 98px !important;
            min-height: 98px !important;
            max-height: 98px !important;
            margin: 0 0 5px 0 !important;
            padding: 3px !important;
            border-radius: 9px !important;
            overflow: hidden !important;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(226, 232, 240, 0.85) !important;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03), 0 2px 5px rgba(15, 23, 42, 0.02) !important;
            flex-shrink: 0 !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 991px) {

            #pos .btn-prni .p-thumb-wrap,
            .btn-prni .p-thumb-wrap {
                height: 106px !important;
                min-height: 106px !important;
                max-height: 106px !important;
            }
        }

        #pos .btn-prni img,
        #pos .btn-prni .p-thumb,
        .btn-prni img,
        .btn-prni .p-thumb {
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            max-height: 100% !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 auto !important;
            padding: 0 !important;
            border-radius: 6px !important;
            box-sizing: border-box !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            image-rendering: -webkit-optimize-contrast !important;
            transition: transform 0.2s ease !important;
        }

        #pos .btn-prni:hover .p-thumb,
        #pos .btn-prni:hover img,
        .btn-prni:hover .p-thumb,
        .btn-prni:hover img {
            transform: scale(1.06) !important;
        }

        /* Clean overlay badges inside thumbnail frame */
        #pos .btn-prni .p-weight,
        .btn-prni .p-weight {
            position: absolute !important;
            bottom: 2px !important;
            right: 2px !important;
            background: rgba(15, 23, 42, 0.78) !important;
            color: #ffffff !important;
            font-size: 8.5px !important;
            font-weight: 600 !important;
            padding: 1px 4px !important;
            border-radius: 4px !important;
            line-height: 1.2 !important;
            height: auto !important;
            min-height: 0 !important;
            max-height: 16px !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: calc(100% - 6px) !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            z-index: 2 !important;
            pointer-events: none !important;
            text-transform: none !important;
            display: inline-block !important;
            backdrop-filter: blur(2px) !important;
            -webkit-backdrop-filter: blur(2px) !important;
        }

        #pos .btn-prni .p-badge-oos,
        .btn-prni .p-badge-oos {
            position: absolute !important;
            top: 2px !important;
            left: 2px !important;
            background: rgba(239, 68, 68, 0.92) !important;
            color: #ffffff !important;
            font-size: 8px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.3px !important;
            padding: 1px 4px !important;
            border-radius: 4px !important;
            line-height: 1.2 !important;
            height: auto !important;
            min-height: 0 !important;
            max-height: 16px !important;
            width: auto !important;
            min-width: 0 !important;
            display: inline-block !important;
            z-index: 2 !important;
            pointer-events: none !important;
        }

        /* 2-Line Clamped Title with fixed 26px height */
        #pos .btn-prni .p-title,
        .btn-prni .p-title {
            display: -webkit-box !important;
            -webkit-line-clamp: 2 !important;
            -webkit-box-orient: vertical !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            height: 26px !important;
            min-height: 26px !important;
            max-height: 26px !important;
            line-height: 1.2 !important;
            font-size: 10.5px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            text-align: center !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            word-break: break-word !important;
            box-sizing: border-box !important;
        }

        /* Clean SKU label directly under title */
        #pos .btn-prni .p-sku,
        .btn-prni .p-sku {
            font-size: 9.5px !important;
            font-weight: 600 !important;
            color: #64748b !important;
            line-height: 1.2 !important;
            height: 14px !important;
            min-height: 14px !important;
            max-height: 14px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            text-align: center !important;
            width: 100% !important;
            margin: 1px 0 2px 0 !important;
            letter-spacing: 0.1px !important;
            box-sizing: border-box !important;
            display: block !important;
        }

        #pos .btn-prni:hover .p-sku,
        .btn-prni:hover .p-sku {
            color: #4338ca !important;
        }

        /* Single-Row Footer for Price & Stock */
        #pos .btn-prni .p-footer,
        .btn-prni .p-footer {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 2px !important;
            width: 100% !important;
            height: 20px !important;
            min-height: 20px !important;
            max-height: 20px !important;
            margin-top: auto !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        #pos .btn-prni .p-price,
        .btn-prni .p-price {
            font-size: 11px !important;
            font-weight: 800 !important;
            color: #4338ca !important;
            letter-spacing: -0.2px !important;
            white-space: nowrap !important;
            height: auto !important;
            min-width: 0 !important;
            max-width: 100% !important;
            line-height: 1.2 !important;
            text-transform: none !important;
            display: inline-block !important;
            box-sizing: border-box !important;
        }

        /* High-Visibility Stock Badges */
        #pos .btn-prni span,
        .btn-prni span {
            max-width: 100% !important;
        }

        #pos .btn-prni .p-stock,
        #pos .btn-prni span.p-stock,
        .btn-prni .p-stock,
        .btn-prni span.p-stock {
            font-size: 10px !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
            letter-spacing: 0.1px !important;
            padding: 2px 6px !important;
            border-radius: 6px !important;
            white-space: nowrap !important;
            height: auto !important;
            min-width: 0 !important;
            max-width: 100% !important;
            flex-shrink: 0 !important;
            text-transform: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin-left: auto !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
            box-sizing: border-box !important;
        }

        #pos .btn-prni .p-stock.stk-ok,
        .btn-prni .p-stock.stk-ok {
            color: #065f46 !important;
            background: rgba(16, 185, 129, 0.18) !important;
            border: 1px solid rgba(16, 185, 129, 0.38) !important;
        }

        #pos .btn-prni .p-stock.stk-low,
        .btn-prni .p-stock.stk-low {
            color: #92400e !important;
            background: rgba(245, 158, 11, 0.22) !important;
            border: 1px solid rgba(245, 158, 11, 0.45) !important;
        }

        #pos .btn-prni .p-stock.stk-zero,
        .btn-prni .p-stock.stk-zero {
            color: #991b1b !important;
            background: rgba(239, 68, 68, 0.18) !important;
            border: 1px solid rgba(239, 68, 68, 0.38) !important;
        }

        #pos .btn-prni .p-footer:not(:has(.p-price)) .p-stock,
        #pos .btn-prni .p-stock:only-child,
        .btn-prni .p-stock:only-child {
            margin: 0 auto !important;
            max-width: 100% !important;
        }

        /* Neutralize legacy styles for brand cards & legacy spans */
        .btn-prni.brand {
            min-height: 85px !important;
            height: auto !important;
        }

        #pos .btn-prni>span:not(.p-stock):not(.p-price):not(.p-title):not(.p-weight):not(.p-badge-oos),
        .btn-prni>span:not(.p-stock):not(.p-price):not(.p-title):not(.p-weight):not(.p-badge-oos) {
            display: block !important;
            font-size: 10.5px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            line-height: 1.2 !important;
            text-align: center !important;
            white-space: normal !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            width: 100% !important;
            height: auto !important;
            min-width: 0 !important;
        }

        #pos .btn-prni span[style*="font-size"],
        .btn-prni span[style*="font-size"] {
            font-size: 9.5px !important;
            line-height: 1.15 !important;
            height: auto !important;
            min-width: 0 !important;
            margin-top: 1px !important;
        }


        /* 7. Grid Navigation Buttons */
        .pos-grid-nav {
            margin-top: 10px !important;
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(255, 255, 255, 0.85) !important;
            border-radius: 12px !important;
            padding: 4px !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04) !important;
        }

        .pos-grid-nav .btn-primary {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.9) 0%, rgba(79, 70, 229, 0.95) 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 6px rgba(99, 102, 241, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.4) !important;
            font-weight: 600 !important;
            transition: all 0.2s ease !important;
        }

        .pos-grid-nav .btn-primary:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35) !important;
        }

        /* 8. Elegant Liquid Glass Scrollbars */
        #item-list::-webkit-scrollbar,
        #product-list::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        #item-list::-webkit-scrollbar-track,
        #product-list::-webkit-scrollbar-track {
            background: rgba(241, 245, 249, 0.5);
            border-radius: 10px;
        }

        #item-list::-webkit-scrollbar-thumb,
        #product-list::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.45);
            backdrop-filter: blur(6px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        #item-list::-webkit-scrollbar-thumb:hover,
        #product-list::-webkit-scrollbar-thumb:hover {
            background: rgba(99, 102, 241, 0.6);
        }


        /* Frosted backdrop */
        .modal-backdrop.in {
            opacity: 1 !important;
            background: rgba(15, 23, 42, 0.62) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
        }

        /* Product Details modal styles live in its partial (matches Finalize Sale) */

        #paymentModal {
            z-index: 1050;
            overflow-y: auto !important;
        }

        #paymentModal .modal-dialog {
            max-width: 780px;
            width: 92%;
            margin: 28px auto;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @media (min-width: 992px) {
            #paymentModal .modal-dialog {
                width: 760px;
            }
        }


        #paymentModal .modal-content {
            background: rgba(255, 255, 255, 0.84) !important;
            backdrop-filter: blur(30px) saturate(195%) !important;
            -webkit-backdrop-filter: blur(30px) saturate(195%) !important;
            border: 1px solid rgba(255, 255, 255, 0.88) !important;
            border-radius: 22px !important;
            box-shadow:
                0 25px 65px -15px rgba(15, 23, 42, 0.38),
                0 0 0 1px rgba(255, 255, 255, 0.65) inset,
                0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
            overflow: hidden;
            position: relative;
        }


        #paymentModal .modal-content::before {
            content: "";
            position: absolute;
            top: -90px;
            right: -90px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.22) 0%, rgba(217, 70, 239, 0.12) 40%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        #paymentModal .modal-content::after {
            content: "";
            position: absolute;
            bottom: -70px;
            left: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.18) 0%, rgba(59, 130, 246, 0.1) 45%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* Header */
        #paymentModal .modal-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 16px 24px !important;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.7) 0%, rgba(241, 245, 249, 0.55) 100%) !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
            position: relative;
            z-index: 1;
        }

        .modal-header-content {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .modal-header-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #d946ef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 19px;
            box-shadow: 0 6px 16px -2px rgba(79, 70, 229, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.4);
            flex-shrink: 0;
        }

        #paymentModal .modal-title {
            font-family: inherit;
            font-size: 19px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            letter-spacing: -0.02em;
            margin: 0 !important;
            line-height: 1.25 !important;
        }

        .modal-subtitle {
            font-size: 12.5px;
            color: #64748b;
            margin: 2px 0 0 0;
            font-weight: 500;
        }

        /* Circular Frosted Close Button */
        #paymentModal .modal-header .close {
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

        #paymentModal .modal-header .close:hover {
            background: rgba(239, 68, 68, 0.12) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #ef4444 !important;
            opacity: 1;
            transform: rotate(90deg) scale(1.05);
        }

        /* Modal Body */
        #paymentModal .modal-body {
            padding: 20px 24px !important;
            position: relative;
            z-index: 1;
            max-height: calc(88vh - 140px);
            overflow-y: auto;
        }

        #paymentModal .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        #paymentModal .modal-body::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.5);
            border-radius: 8px;
        }

        /* Form Controls & Labels */
        #paymentModal label {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #334155 !important;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        #paymentModal .form-control {
            background: rgba(255, 255, 255, 0.78) !important;
            border: 1px solid rgba(203, 213, 225, 0.85) !important;
            border-radius: 10px !important;
            padding: 9px 13px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            font-weight: 500 !important;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            transition: all 0.2s ease !important;
        }

        #paymentModal .form-control:focus {
            background: #ffffff !important;
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18), inset 0 1px 2px rgba(15, 23, 42, 0.02) !important;
            outline: none !important;
        }

        #paymentModal select.form-control {
            height: 40px !important;
        }

        #paymentModal textarea.form-control {
            resize: vertical;
        }

        /* Payment Section Wells */
        #paymentModal .well {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.82) 0%, rgba(248, 250, 252, 0.65) 100%) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            border-radius: 14px !important;
            padding: 16px 18px !important;
            margin-bottom: 14px !important;
            box-shadow: 0 4px 14px -2px rgba(15, 23, 42, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.85) !important;
            position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        #paymentModal .well:hover {
            box-shadow: 0 6px 20px -2px rgba(15, 23, 42, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.95) !important;
        }

        /* Close payment row button */
        #paymentModal .close-payment {
            background: rgba(239, 68, 68, 0.1) !important;
            border: 1px solid rgba(239, 68, 68, 0.25) !important;
            color: #ef4444 !important;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            opacity: 0.9;
            font-size: 16px;
            float: right;
            margin-top: -6px !important;
            margin-right: -4px !important;
            margin-bottom: 6px !important;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        #paymentModal .close-payment:hover {
            background: #ef4444 !important;
            color: #ffffff !important;
            transform: scale(1.1);
            opacity: 1;
        }

        /* Add More Payment Button */
        #paymentModal .addButton {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%) !important;
            border: 1.5px dashed rgba(99, 102, 241, 0.45) !important;
            color: #4f46e5 !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
            font-size: 13.5px !important;
            padding: 10px 16px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            box-shadow: none !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            cursor: pointer;
        }

        #paymentModal .addButton:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%) !important;
            border-color: #4f46e5 !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px -1px rgba(79, 70, 229, 0.3) !important;
        }

        /* Modern Summary Grid */
        .modal-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 14px;
            margin-bottom: 4px;
        }

        .summary-card {
            border-radius: 14px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .summary-card:hover {
            transform: translateY(-2px);
        }

        .summary-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .summary-val {
            font-size: 18px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        /* Card 1: Total Items (Slate/Steel) */
        .card-items {
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.9) 0%, rgba(241, 245, 249, 0.7) 100%);
            border-color: rgba(203, 213, 225, 0.85);
        }

        .card-items .summary-label {
            color: #64748b;
        }

        .card-items .summary-val {
            color: #1e293b;
        }

        /* Card 2: Total Payable (Indigo) */
        .card-payable {
            background: linear-gradient(135deg, rgba(238, 242, 255, 0.95) 0%, rgba(224, 231, 255, 0.7) 100%);
            border-color: rgba(199, 210, 254, 0.9);
        }

        .card-payable .summary-label {
            color: #4f46e5;
        }

        .card-payable .summary-val {
            color: #3730a3;
        }

        /* Card 3: Paid (Emerald) */
        .card-paid {
            background: linear-gradient(135deg, rgba(236, 253, 245, 0.95) 0%, rgba(209, 250, 229, 0.7) 100%);
            border-color: rgba(167, 243, 208, 0.9);
        }

        .card-paid .summary-label {
            color: #059669;
        }

        .card-paid .summary-val {
            color: #065f46;
        }

        /* Card 4: Due (Rose) */
        .card-due {
            background: linear-gradient(135deg, rgba(255, 241, 242, 0.95) 0%, rgba(255, 228, 230, 0.7) 100%);
            border-color: rgba(254, 205, 211, 0.9);
        }

        .card-due .summary-label {
            color: #e11d48;
        }

        .card-due .summary-val {
            color: #9f1239;
        }

        /* Modal Footer & Submit Button */
        #paymentModal .modal-footer {
            padding: 14px 24px 18px 24px !important;
            background: linear-gradient(180deg, rgba(248, 250, 252, 0.5) 0%, rgba(241, 245, 249, 0.8) 100%) !important;
            border-top: 1px solid rgba(226, 232, 240, 0.8) !important;
            position: relative;
            z-index: 1;
        }

        #paymentModal #submit-sale {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border: 1px solid rgba(16, 185, 129, 0.6) !important;
            border-radius: 12px !important;
            color: #ffffff !important;
            font-size: 15.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.01em !important;
            padding: 13px 24px !important;
            box-shadow: 0 8px 20px -3px rgba(16, 185, 129, 0.38), inset 0 1px 1px rgba(255, 255, 255, 0.35) !important;
            cursor: pointer;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 10px !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        #paymentModal #submit-sale:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -2px rgba(16, 185, 129, 0.48), inset 0 1px 1px rgba(255, 255, 255, 0.4) !important;
        }

        #paymentModal #submit-sale:active {
            transform: translateY(0);
            box-shadow: 0 4px 10px -2px rgba(16, 185, 129, 0.3) !important;
        }

        /* Tablet / iPad Landscape / Portrait Responsive Adjustments */
        @media (max-width: 1024px) {
            #paymentModal .modal-dialog {
                width: 90%;
                margin: 20px auto;
            }

            #paymentModal .modal-body {
                max-height: calc(88vh - 150px) !important;
            }
        }

        @media (max-width: 768px) {
            #paymentModal .modal-dialog {
                width: 95%;
                margin: 12px auto;
            }

            #paymentModal .modal-header {
                padding: 12px 16px !important;
            }

            #paymentModal .modal-body {
                padding: 14px 16px !important;
                max-height: calc(85vh - 130px) !important;
            }

            .modal-summary-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }

            .summary-card {
                padding: 10px 12px;
            }

            .summary-val {
                font-size: 16px;
            }
        }

        #modalCustomerADD .modal-dialog,
        #modalCustomerEdit .modal-dialog,
        #customerModalView .modal-dialog {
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

        .select2-drop .select2-search.select2-search-hidden,
        .select2-drop .select2-search.select2-offscreen,
        .select2-drop:not(.select2-with-searchbox) .select2-search {
            display: none !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            height: 0 !important;
            min-height: 0 !important;
        }

        .select2-drop .select2-search input {
            height: 38px !important;
            line-height: 38px !important;
            padding: 6px 12px 6px 30px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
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

        /* Customer View Modal - info grid */
        .cust-view-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cust-view-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(203, 213, 225, 0.8);
            border-radius: 12px;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .cust-view-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #334155;
            flex-shrink: 0;
        }

        .cust-view-label i {
            font-size: 13px;
            color: #0284c7;
            width: 15px;
            text-align: center;
        }

        .cust-view-value {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            word-break: break-word;
        }

        @media (max-width: 768px) {

            #modalCustomerADD .modal-dialog,
            #modalCustomerEdit .modal-dialog,
            #customerModalView .modal-dialog {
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

        /* ==========================================================================
                   Collapsible & Expandable Customer Info Card (Liquid Glass Effect)
                   ========================================================================== */
        #customer_details_short {
            margin-top: 6px;
            margin-bottom: 8px;
            transition: all 0.25s ease;
        }

        .pos-customer-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            overflow: hidden;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .pos-customer-card:hover {
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 6px 20px -2px rgba(99, 102, 241, 0.1), 0 3px 8px -1px rgba(15, 23, 42, 0.04);
        }

        .pos-customer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 12px;
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.98), rgba(241, 245, 249, 0.9));
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            cursor: pointer;
            user-select: none;
            transition: all 0.2s ease;
        }

        .pos-customer-header:hover {
            background: linear-gradient(135deg, rgba(241, 245, 249, 0.98), rgba(226, 232, 240, 0.92));
        }

        .pos-customer-header.is-collapsed {
            border-bottom: none;
        }

        .pos-customer-title {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
            flex: 1;
            overflow: hidden;
        }

        .pos-customer-icon {
            color: #4f46e5;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            background: rgba(99, 102, 241, 0.12);
            border-radius: 6px;
            flex-shrink: 0;
        }

        .pos-customer-label {
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .pos-customer-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: #3730a3;
            padding: 1.5px 7px;
            border-radius: 9999px;
            font-size: 10.5px;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 235px;
        }

        .pos-customer-pill .pill-divider {
            color: rgba(99, 102, 241, 0.4);
            font-size: 9px;
        }

        .pos-customer-pill .pill-phone {
            font-size: 10px;
            color: #4338ca;
        }

        .pos-customer-toggle-btn {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(203, 213, 225, 0.95);
            border-radius: 6px;
            padding: 2.5px 8px;
            font-size: 10.5px;
            font-weight: 600;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none !important;
            flex-shrink: 0;
            margin-left: 6px;
        }

        .pos-customer-toggle-btn:hover {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
        }

        .pos-customer-toggle-btn .toggle-icon {
            font-size: 9.5px;
            transition: transform 0.2s ease;
        }

        .pos-customer-body {
            padding: 8px 12px;
            font-size: 11.5px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(8px);
        }

        .pos-customer-grid {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .pos-customer-row {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 3px 0;
            border-bottom: 1px dashed rgba(226, 232, 240, 0.7);
            font-size: 11px;
        }

        .pos-customer-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .pos-customer-field-label {
            min-width: 66px;
            color: #64748b;
            font-weight: 600;
            font-size: 10.5px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }

        .pos-customer-field-value {
            color: #1e293b;
            flex: 1;
            word-break: break-word;
            line-height: 1.35;
        }

        .pos-customer-location-badge {
            margin-top: 3px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(241, 245, 249, 0.95);
            border: 1px solid rgba(203, 213, 225, 0.75);
            color: #475569;
            padding: 1.5px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 500;
        }

        .customer-toggle-addon {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .customer-toggle-addon:hover {
            background-color: #e0e7ff !important;
        }

        /* Warehouse & Web Select Lock / Readonly State */
        .pos-select-lock-wrap {
            position: relative;
            width: 100%;
        }

        .pos-select-lock-wrap.is-locked {
            cursor: not-allowed !important;
        }

        .pos-select-lock-wrap .pos-readonly-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            cursor: not-allowed !important;
            z-index: 10;
            background: transparent;
        }

        .form-control.is-pos-readonly,
        select.pos-input-tip.is-pos-readonly {
            pointer-events: none !important;
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            border-color: #cbd5e1 !important;
            cursor: not-allowed !important;
            -webkit-user-select: none !important;
            -moz-user-select: none !important;
            user-select: none !important;
        }

        .pos-select-lock-badge {
            position: absolute;
            right: 26px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
            padding: 2px 7px;
            border-radius: 4px;
            pointer-events: none;
            z-index: 2;
            letter-spacing: 0.3px;
            line-height: 1.2;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        /* ========================================================
                   SPACE-OPTIMIZED CLOCKWISE ROTATED CATEGORY & BRAND TABS
                   ======================================================== */
        .btn-cat-con {
            display: none !important;
            position: fixed !important;
            align-items: stretch !important;
            gap: 2px !important;
            left: 100vw !important;
            right: auto !important;
            top: 60px !important;
            z-index: 1040 !important;
            width: 260px !important;
            height: 52px !important;
            padding: 0 !important;
            margin: 0 !important;
            pointer-events: none !important;
            /* Critical: no invisible overlay blocking clicks */
            -webkit-transform-origin: 0 0 !important;
            -moz-transform-origin: 0 0 !important;
            -ms-transform-origin: 0 0 !important;
            -o-transform-origin: 0 0 !important;
            transform-origin: 0 0 !important;
            -webkit-transform: rotate(90deg) !important;
            -moz-transform: rotate(90deg) !important;
            -ms-transform: rotate(90deg) !important;
            -o-transform: rotate(90deg) !important;
            transform: rotate(90deg) !important;
        }

        .btn-cat-con .btn {
            pointer-events: auto !important;
            flex: 1 1 auto !important;
            height: 52px !important;
            line-height: 52px !important;
            padding: 0 6px !important;
            /* Reduced front & end empty padding */
            font-size: 12px !important;
            font-weight: 800 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            border: none !important;
            border-radius: 0 0 10px 10px !important;
            /* Inner side (facing left into page) rounded */
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 2px !important;
            /* Reduced front space between icon and text */
            cursor: pointer !important;
            white-space: nowrap !important;
            box-shadow: -3px 0 10px rgba(0, 0, 0, 0.18) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            user-select: none !important;
        }

        .btn-cat-con .btn i {
            font-size: 13px !important;
            margin-right: 2px !important;
        }

        /* Categories Button: Indigo Modern Gradient */
        .btn-cat-con .open-category {
            background: linear-gradient(180deg, #4f46e5 0%, #4338ca 100%) !important;
            color: #ffffff !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.25) !important;
        }

        .btn-cat-con .open-category:hover {
            background: linear-gradient(180deg, #4338ca 0%, #3730a3 100%) !important;
            filter: brightness(1.08) !important;
            box-shadow: -4px 0 16px rgba(79, 70, 229, 0.45) !important;
        }

        /* Brands Button: Sky/Teal Modern Gradient */
        .btn-cat-con .open-brands {
            background: linear-gradient(180deg, #0284c7 0%, #0369a1 100%) !important;
            color: #ffffff !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.25) !important;
        }

        .btn-cat-con .open-brands:hover {
            background: linear-gradient(180deg, #0369a1 0%, #075985 100%) !important;
            filter: brightness(1.08) !important;
            box-shadow: -4px 0 16px rgba(14, 165, 233, 0.45) !important;
        }

        /* ========================================================
                   MODERN POLISHED SLIDING DRAWERS (CATEGORY & BRAND)
                   ======================================================== */
        #category-slider,
        #brands-slider {
            position: fixed !important;
            top: 50px !important;
            right: 0 !important;
            width: 440px !important;
            max-width: 90vw !important;
            height: calc(100vh - 50px) !important;
            max-height: calc(100vh - 50px) !important;
            background: #ffffff !important;
            border-left: 1px solid #e2e8f0 !important;
            border-top: none !important;
            border-bottom: none !important;
            border-right: none !important;
            box-shadow: -12px 0 35px rgba(15, 23, 42, 0.16) !important;
            border-radius: 0 !important;
            z-index: 1065 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            padding: 0 !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            transform: translateX(105%) !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.28s !important;
        }

        #category-slider.show-drawer,
        #brands-slider.show-drawer {
            transform: translateX(0%) !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }

        .pos-drawer-header {
            flex-shrink: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 14px 18px !important;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .pos-drawer-title {
            font-size: 16px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            display: flex !important;
            align-items: center !important;
            gap: 9px !important;
            letter-spacing: -0.01em !important;
            margin: 0 !important;
        }

        .pos-drawer-title i {
            font-size: 16px !important;
            color: #4f46e5 !important;
        }

        #brands-slider .pos-drawer-title i {
            color: #0284c7 !important;
        }

        .pos-drawer-close {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #64748b !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            width: 30px !important;
            height: 30px !important;
            border-radius: 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.15s ease !important;
            padding: 0 !important;
        }

        .pos-drawer-close:hover {
            background: #fee2e2 !important;
            border-color: #fecaca !important;
            color: #ef4444 !important;
            transform: rotate(90deg);
        }

        .pos-drawer-search {
            flex-shrink: 0 !important;
            padding: 12px 18px 8px 18px !important;
            background: #ffffff !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        #brand_search,
        #category_search {
            height: 40px !important;
            border-radius: 10px !important;
            border: 1.5px solid #e2e8f0 !important;
            padding: 8px 14px !important;
            font-size: 13.5px !important;
            background: #f8fafc !important;
            color: #1e293b !important;
            width: 100% !important;
            box-sizing: border-box !important;
            transition: all 0.2s ease !important;
        }

        #brand_search:focus,
        #category_search:focus {
            background: #ffffff !important;
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
            outline: none !important;
        }

        #brands-list,
        #categories-list {
            flex: 1 1 auto !important;
            position: static !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            width: 100% !important;
            height: auto !important;
            max-height: none !important;
            padding: 12px 18px 24px 18px !important;
            box-sizing: border-box !important;
        }

        #brands-list::-webkit-scrollbar,
        #categories-list::-webkit-scrollbar {
            width: 6px;
        }

        #brands-list::-webkit-scrollbar-thumb,
        #categories-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        #brands-list::-webkit-scrollbar-thumb:hover,
        #categories-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        #brand-content {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
            padding: 2px 0 !important;
        }

        #brand-content .btn-prni {
            flex: 0 0 calc(33.333% - 7px) !important;
            width: calc(33.333% - 7px) !important;
            max-width: calc(33.333% - 7px) !important;
            min-width: 0 !important;
            margin: 0 !important;
            border-radius: 12px !important;
            border: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
            padding: 10px 6px !important;
            text-align: center !important;
            transition: all 0.2s ease !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
            box-sizing: border-box !important;
        }

        #brand-content .btn-prni:hover {
            border-color: #0284c7 !important;
            background: #ffffff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.16) !important;
        }

        #brand-content .btn-prni img {
            width: 100% !important;
            height: 52px !important;
            object-fit: contain !important;
            margin-bottom: 6px !important;
            border: none !important;
            background: transparent !important;
            padding: 2px !important;
        }

        #brand-content .btn-prni span {
            display: block !important;
            font-size: 11.5px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            padding: 0 2px !important;
        }

        #category-content .category-parent {
            margin-bottom: 6px !important;
        }

        #category-content .btn.cat-child {
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: all 0.15s ease !important;
        }

        #category-content .btn-primary.cat-child {
            background: #4f46e5 !important;
            border-color: #4338ca !important;
            color: #ffffff !important;
        }

        #category-content .btn-primary.cat-child:hover {
            background: #4338ca !important;
        }

        #category-content .btn-default.cat-child {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
            margin-bottom: 4px !important;
        }

        #category-content .btn-default.cat-child:hover {
            background: #e0e7ff !important;
            color: #3730a3 !important;
            border-color: #c7d2fe !important;
        }

        @media print {
            #botbuttons {
                display: none !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Smooth Category & Brand Sliding Drawer Handlers
        var drawerToggling = false;
        window.openPosDrawer = function (type) {
            if (drawerToggling) return;
            drawerToggling = true;
            setTimeout(function () { drawerToggling = false; }, 250);

            var $target = (type === 'category') ? $('#category-slider') : $('#brands-slider');
            var $other = (type === 'category') ? $('#brands-slider') : $('#category-slider');

            if ($('#subcategory-slider').length) {
                $('#subcategory-slider').hide();
            }

            $other.removeClass('show-drawer');

            if ($target.hasClass('show-drawer')) {
                $target.removeClass('show-drawer');
            } else {
                $target.addClass('show-drawer');
                setTimeout(function () {
                    if (type === 'category') {
                        $('#category_search').focus();
                    } else {
                        $('#brand_search').focus();
                    }
                }, 150);
            }
        };

        window.closePosDrawers = function () {
            $('#category-slider, #brands-slider').removeClass('show-drawer');
        };

        $(document).off('click.posdrawer', '.open-brands').on('click.posdrawer', '.open-brands', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            window.openPosDrawer('brands');
        });

        $(document).off('click.posdrawer', '.open-category').on('click.posdrawer', '.open-category', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            window.openPosDrawer('category');
        });

        $(document).off('click.posdrawer_inside', '#brands-slider, #category-slider')
            .on('click.posdrawer_inside', '#brands-slider, #category-slider', function (e) {
                e.stopPropagation();
            });

        $(document).off('click.posdrawer_outside').on('click.posdrawer_outside', function (e) {
            if (!$(e.target).closest('.open-brands, .open-category, #brands-slider, #category-slider').length) {
                window.closePosDrawers();
            }
        });

        $(document).off('keydown.posdrawer').on('keydown.posdrawer', function (e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                window.closePosDrawers();
            }
        });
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

            var currentWhId = $('#warehouse_id').val() || 1;
            var currentWebId = (currentWhId == 1) ? ($('#web_id').val() || 2) : 0;
            var data = $.extend({ warehouse_id: currentWhId, web_id: currentWebId }, posFilter, { page: requestPage });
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
        var productDetailsCache = {};

        function productDetails(productId) {
            var cached = productDetailsCache[productId];
            if (cached) {
                $('#details_content').html(cached.html);
                $('#productDetailsFooter').html(cached.footer);
                $('#product_details_loading').hide();
                $('#modalDetails').modal('show');
                return;
            }

            $('#details_content').html('');
            $('#productDetailsFooter').html('');
            $('#product_details_loading').show();
            // Show the modal immediately so the click feels instant; the spinner
            // is displayed while the details are fetched.
            $('#modalDetails').modal('show');
            $.ajax({
                url: '{{ route('admin.pos.product_details', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
            })
                .done(function (data) {
                    productDetailsCache[productId] = { html: data.html, footer: data.footer };
                    $('#product_details_loading').hide();
                    $('#details_content').html(data.html);
                    $('#productDetailsFooter').html(data.footer);
                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    $('#product_details_loading').hide();
                    $('#details_content').html('<div class="alert alert-danger">Failed to load product details.</div>');
                });
        }

        // Prefetch product details on row hover so the modal opens instantly.
        function prefetchProductDetails(productId) {
            if (productDetailsCache[productId]) {
                return;
            }
            $.ajax({
                url: '{{ route('admin.pos.product_details', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
            }).done(function (data) {
                if (data && data.html && !productDetailsCache[productId]) {
                    productDetailsCache[productId] = { html: data.html, footer: data.footer };
                }
            });
        }

        $(document).on('mouseenter', 'tr[id^="rowId_"] .cart-col-thumb, tr[id^="rowId_"] .cart-col-name', function () {
            var m = String($(this).closest('tr[id^="rowId_"]').attr('id') || '').match(/^rowId_(\d+)$/);
            if (m) {
                prefetchProductDetails(m[1]);
            }
        });

        function hasCartItems() {
            return $('input[name="product_id[]"]').length > 0 ||
                (parseInt($('#titem').val(), 10) || 0) > 0 ||
                (parseInt($('#cart_quantity').val(), 10) || 0) > 0 ||
                $('.ui-sortable tr[id^="rowId_"]').length > 0;
        }

        function lockWarehouseWebId() {
            window.activeWarehouseId = $('#warehouse_id').val();
            window.activeWebId = $('#web_id').val();

            // Lock Warehouse Select & Show Readonly State
            $('#warehouse_lock_wrap').addClass('is-locked');
            $('#warehouse_id')
                .addClass('is-pos-readonly')
                .attr('tabindex', '-1')
                .attr('aria-readonly', 'true')
                .css({
                    'pointer-events': 'none',
                    'background-color': '#f1f5f9',
                    'cursor': 'not-allowed',
                    'color': '#475569'
                })
                .attr('title', 'Warehouse cannot be changed while items are in cart');
            $('#warehouse_lock_badge').css('display', 'inline-flex');
            $('#warehouse_readonly_overlay').show();

            // Lock Web Select & Show Readonly State
            $('#web_lock_wrap').addClass('is-locked');
            $('#web_id')
                .addClass('is-pos-readonly')
                .attr('tabindex', '-1')
                .attr('aria-readonly', 'true')
                .css({
                    'pointer-events': 'none',
                    'background-color': '#f1f5f9',
                    'cursor': 'not-allowed',
                    'color': '#475569'
                })
                .attr('title', 'Website cannot be changed while items are in cart');
            $('#web_lock_badge').css('display', 'inline-flex');
            $('#web_readonly_overlay').show();

            var custId = $('#customer_id').val();
            if (custId) {
                $('#add_customer').prop('readonly', true);
            }
        }

        function unlockWarehouseWebId() {
            @if(Auth::user()->warehouse_id == null)
                $('#warehouse_lock_wrap').removeClass('is-locked');
                $('#warehouse_id')
                    .removeClass('is-pos-readonly')
                    .attr('tabindex', '0')
                    .removeAttr('aria-readonly')
                    .css({
                        'pointer-events': 'auto',
                        'background-color': '#ffffff',
                        'cursor': 'default',
                        'color': ''
                    })
                    .removeAttr('title');
                $('#warehouse_lock_badge').hide();
                $('#warehouse_readonly_overlay').hide();
            @endif

            $('#web_lock_wrap').removeClass('is-locked');
            $('#web_id')
                .removeClass('is-pos-readonly')
                .attr('tabindex', '0')
                .removeAttr('aria-readonly')
                .css({
                    'pointer-events': 'auto',
                    'background-color': '#ffffff',
                    'cursor': 'default',
                    'color': ''
                })
                .removeAttr('title');
            $('#web_lock_badge').hide();
            $('#web_readonly_overlay').hide();

            $('#add_customer').prop('readonly', false);
        }

        function switchMobilePosTab(tab) {
            if (tab === 'cart') {
                $('#pos').removeClass('mobile-view-catalog').addClass('mobile-view-cart');
                $('#posTabBtnCart').addClass('active');
                $('#posTabBtnCatalog').removeClass('active');
            } else {
                $('#pos').removeClass('mobile-view-cart').addClass('mobile-view-catalog');
                $('#posTabBtnCatalog').addClass('active');
                $('#posTabBtnCart').removeClass('active');
            }
        }

        function updateMobileCartBadge(count) {
            var badgeVal = 0;
            if (typeof count !== 'undefined' && count !== null) {
                badgeVal = count;
            } else {
                var c = $('#count').text() || '0';
                var match = c.match(/\((\d+)\)/);
                if (match && match[1]) {
                    badgeVal = parseInt(match[1], 10);
                } else {
                    badgeVal = parseInt($('#titem').val(), 10) || 0;
                }
            }
            $('#mobCartBadge').text(badgeVal);
        }

        function updateResetButtonVisibility(show) {
            if (show) {
                $('#resetBtnCol').removeClass('d-none');
                $('#paymentBtnCol').removeClass('col-xs-12').addClass('col-xs-8');
                $('#resetCartBtn').attr('href', '{{ route('admin.pos.session_destroy') }}').removeClass('d-none');
            } else {
                $('#resetBtnCol').addClass('d-none');
                $('#paymentBtnCol').removeClass('col-xs-8').addClass('col-xs-12');
                $('#resetCartBtn').addClass('d-none');
            }
        }

        function performCartReset(callback) {
            var resetBtn = $('#resetCartBtn');
            if (resetBtn.hasClass('disabled') || resetBtn.prop('disabled')) {
                return false;
            }
            var resetUrl = resetBtn.data('route') || "{{ route('admin.pos.session_destroy') }}";
            resetBtn.prop('disabled', true).addClass('disabled').css('pointer-events', 'none');

            $.ajax({
                url: resetUrl,
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (resp) {
                    resetBtn.prop('disabled', false).removeClass('disabled').css('pointer-events', 'auto');

                    // 1. Clear cart item rows from the table
                    $('.ui-sortable').empty();
                    $('#posTable tbody').empty();

                    // 2. Clear totals, counters and inputs
                    $('#count').text('0 (0)');
                    $('#titems').html(0);
                    $('#titem').val(0);
                    $('#total').text('0.00');
                    $('#total_sales_qty').html(0);
                    $('#sales_total_qty').val(0);
                    $('#total_sales_price').text('0.00');
                    $('#sub_total_amount').val('0');
                    $('#cart_quantity').val('0');
                    $('#item_count').text('0');
                    $('#twt').text('0.00');
                    $('#ttax2').text('0.00');
                    $('#order_tax').val('');
                    $('#tax_value').val('0');
                    $('#tds').text('0.00');
                    $('#order_discount').val('');
                    $('#ord_discount').val('0');
                    $('#tship').text('0');
                    $('#shipping').val('0');
                    $('#shipping_charge').val('0');
                    $('#gtotal').text('0.00');
                    $('#g_total').val('0');
                    $('#total_payment').val('0');
                    $('#amount_1').val('');
                    $('#total_paying').text('0.00');
                    $('#balance').text('0.00');
                    $('#multi-payment').empty();
                    inc = 1;
                    $('#total_payment_number').val(1);

                    // 3. Clear customer selection
                    $('#customer_id').val('');
                    $('#getCustomerId').val('');
                    $('#add_customer').val('');
                    $('#customer_details_short').empty();
                    $('#customerToggleAddon').hide();
                    $('#customerInputActions').hide();
                    $('#add_customer').removeClass('has-actions');
                    $('#customer_details_content').empty();
                    $('#UpdateCustomerFormModal').empty();

                    // 3b. Clear applied coupon
                    resetCouponUI();
                    $('#coupon_code').val('');

                    // 4. Recalculate
                    calculateTaxShippingDiscount();
                    grandTotal();
                    paidAmount();

                    // 5. Unlock warehouse and web id selects
                    unlockWarehouseWebId();

                    // 6. Hide the Reset button cleanly & update badge
                    updateResetButtonVisibility(false);
                    updateMobileCartBadge(0);

                    // 7. Provide visual feedback without scroll or reload jump
                    if (typeof toastr !== 'undefined') {
                        toastr.info(resp.message || "Cart has been reset successfully.");
                    }

                    if (typeof callback === 'function') {
                        callback(true);
                    }
                },
                error: function (xhr) {
                    resetBtn.prop('disabled', false).removeClass('disabled').css('pointer-events', 'auto');
                    // Fallback to hard reload if AJAX fails
                    window.location.href = resetUrl;
                }
            });
        }

        function resetAll() {
            performCartReset();
            return false;
        }

        $(document).ready(function () {
            if (typeof toastr !== 'undefined') {
                toastr.options = {
                    closeButton: true,
                    debug: false,
                    newestOnTop: true,
                    progressBar: true,
                    positionClass: "toast-top-right",
                    preventDuplicates: true,
                    onclick: null,
                    showDuration: "300",
                    hideDuration: "1000",
                    timeOut: "3500",
                    extendedTimeOut: "1000",
                    showEasing: "swing",
                    hideEasing: "linear",
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut"
                };
            }

            window.activeWarehouseId = $('#warehouse_id').val();
            window.activeWebId = $('#web_id').val();

            updateCustomerInputActions();
            $(document).on('change', '#customer_id', updateCustomerInputActions);

            $(document).on('click', '#customerResetBtn', function (e) {
                e.preventDefault();
                resetCustomer();
            });

            if (hasCartItems()) {
                lockWarehouseWebId();
                updateResetButtonVisibility(true);
                recalculateCartTotalsLocally();
            } else {
                show_online_option();
                var customerId = $('#customer_id').val();
                if (customerId) {
                    updateResetButtonVisibility(true);
                }
                calculateTaxShippingDiscount();
                grandTotal();
            }

            // Guard warehouse and web select when items are in cart
            $(document).on('click', '#warehouse_readonly_overlay, #web_readonly_overlay', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Warehouse cannot be changed while products are in cart. Please clear or reset the cart first.');
                } else {
                    alert('Warehouse cannot be changed while products are in cart. Please clear or reset the cart first.');
                }
            });

            $('#warehouse_id').on('change', function (e) {
                if (hasCartItems()) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (window.activeWarehouseId) {
                        $(this).val(window.activeWarehouseId);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('Warehouse cannot be changed while products are in cart. Please clear or reset the cart first.');
                    }
                    return false;
                }
                window.activeWarehouseId = $(this).val();
            });

            $('#web_id').on('change', function (e) {
                if (hasCartItems()) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (window.activeWebId) {
                        $(this).val(window.activeWebId);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('Website cannot be changed while products are in cart. Please clear or reset the cart first.');
                    }
                    return false;
                }
                window.activeWebId = $(this).val();
            });

            $(document).on('keydown focus', '#warehouse_id, #web_id', function (e) {
                if (hasCartItems()) {
                    $(this).blur();
                    e.preventDefault();
                    return false;
                }
            });

            // Ensure product delete button (.posdel) triggers cleanly without event bubbling issues
            $(document).on('click', '.posdel', function (e) {
                e.stopPropagation();
            });

            $(document).on('keydown', '.posdel', function (e) {
                if (e.which === 13 || e.which === 32) { // Enter or Space
                    e.preventDefault();
                    e.stopPropagation();
                    $(this).trigger('click');
                }
            });
            @if($hasCustomer)
                getCustomer();
            @endif
            initCustomerCollapseState();

            // Prevent Bootstrap modal from stealing focus from Select2 search input
            if ($.fn.modal && $.fn.modal.Constructor) {
                $.fn.modal.Constructor.prototype.enforceFocus = function () { };
            }

            // District dropdown: searchable, shows only 10 by default until the user types
            var posDistricts = {!! json_encode($data['districts']->map(function ($d) {
        return ['id' => (string) $d->id, 'text' => $d->district_name];
    })->values(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

            function initAddDistrictSelect2() {
                var $district = $('#add_district_id');
                $district.select2({
                    width: '100%',
                    placeholder: 'Select District',
                    minimumResultsForSearch: 0,
                    allowClear: true,
                    initSelection: function (element, callback) {
                        var val = $.trim(element.val() || '');
                        if (val === '') {
                            callback(null);
                            return;
                        }
                        var found = $.grep(posDistricts, function (d) {
                            return d.id === val;
                        });
                        callback(found.length > 0 ? found[0] : null);
                    },
                    query: function (query) {
                        var term = $.trim(query.term || '').toLowerCase();
                        var results = $.grep(posDistricts, function (d) {
                            return term === '' || (d.text || '').toLowerCase().indexOf(term) !== -1;
                        });
                        query.callback({
                            results: term === '' ? results.slice(0, 10) : results
                        });
                    }
                });
                $district.off('change.districtArea').on('change.districtArea', function () {
                    if (typeof getArea === 'function') {
                        getArea();
                    }
                });
            }

            initAddDistrictSelect2();
            $('#add_area_id').select2({ width: '100%', placeholder: 'Select Area', minimumResultsForSearch: 0 });

            $('#modalCustomerADD').on('shown.bs.modal', function () {
                initAddDistrictSelect2();
                $('#add_area_id').select2({ width: '100%', placeholder: 'Select Area', minimumResultsForSearch: 0 });
            });

            updateMobileCartBadge();

            $('#resetCartBtn').on('click', function (e) {
                e.preventDefault();
                performCartReset();
            });

            syncFinalizeModalAmounts(true);

            $('#paymentModal').on('show.bs.modal', function () {
                syncFinalizeModalAmounts(true);
            });

            $(document).on('input keyup change', 'input[name="amount[]"]', function () {
                paymentCalculation(1);
            });

            // Placeholder-style inputs (Order Tax, Discount, Amount): clear a
            // leftover default "0" on focus so the box is blank ready to type
            // and the placeholder shows through.
            $(document).on('focus', '#order_tax, #order_discount, input[name="amount[]"]', function () {
                var v = $.trim($(this).val());
                if (v === '0' || v === '0.00') {
                    $(this).val('');
                }
            });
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

        function renderPosTableRow(product_id, image, name, sku, sale_price, quantity, max_quantity, sub_total, warehouse_id) {
            var readonlyAttr = (warehouse_id == 1) ? 'readonly' : '';
            var formattedSubTotal = (typeof sub_total === 'number') ? sub_total.toFixed(2) : parseFloat(sub_total || 0).toFixed(2);
            var formattedPrice = (typeof sale_price === 'number') ? sale_price.toFixed(2) : sale_price;
            var maxAttr = max_quantity ? `max="${max_quantity}"` : '';

            return `<tr id="rowId_${product_id}">
                        <td class="cart-col-thumb" onClick="productDetails(${product_id})">
                            <img src="${image || '{{ asset('admin/images/no_image.png') }}'}" alt="${name}" class="cart-thumb-img">
                        </td>
                        <td class="cart-col-name" onClick="productDetails(${product_id})">
                            <div class="cart-item-title-wrap">
                                <span class="cart-item-sku">${sku || ''}</span>
                                <div class="cart-item-name">${name || ''}</div>
                            </div>
                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${product_id}" value="${product_id}">
                            <input type="hidden" value="${product_id}" id="checkDuplicate_${product_id}" name="product_id[]">
                        </td>
                        <td class="cart-col-price text-center">
                            <input type="text" id="net_price_${product_id}" name="net_price[]" value="${formattedPrice}" class="form-control" ${readonlyAttr} onBlur="salePriceCheck(${product_id},${warehouse_id})">
                        </td>
                        <td class="cart-col-qty text-center">
                            <input type="number" name="quantity" id="quantity_${product_id}" value="${quantity}" min="1" ${maxAttr} class="form-control"
                            onKeyup="maxMumQuentityCheck(${product_id},${warehouse_id})" onChange="maxMumQuentityCheck(${product_id},${warehouse_id})">
                        </td>
                        <td class="cart-col-subtotal text-right" id="subTotal_${product_id}">${formattedSubTotal}</td>
                        <td class="cart-col-del text-center">
                            <i class="fa fa-times tip pointer posdel" onClick="confirmRemoveRow(${product_id}, event)" title="Remove item" role="button" tabindex="0"></i>
                        </td>
                    </tr>`;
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
                    if (ui.item && ui.item.data) {
                        addSearchedProductToCart(ui.item.data);
                    }
                    $("#add_item").val('');
                    return false;
                }
            });
        }

        function addSearchedProductToCart(productId) {
            var product_id = productId;
            if (!product_id || product_id === 0) {
                $("#add_item").val('');
                return false;
            }

            var warehouse_id = $('#warehouse_id').val();
            if (!warehouse_id) {
                alert('Please Select Warehouse');
                return false;
            }
            var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;
            if (warehouse_id == 1 && !web_id) {
                alert('Please Select Web Warehouse');
                $("#add_item").val('');
                return false;
            }

            // Check if product is already in cart
            if ($('#checkDuplicate_' + product_id).length > 0 || $('#rowId_' + product_id).length > 0) {
                toastr.warning('Product already added');
                $("#add_item").val('');
                return false;
            }

            var customer_id = $('#customer_id').val();
            var titems = parseInt($('#titem').val()) || 0;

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
                    if (!response || response.data == 0) {
                        toastr.error(response && response.msg ? response.msg : 'Product not found or out of stock');
                        return false;
                    }

                    // Secondary check if product is already in cart
                    if ($('#checkDuplicate_' + response.product_id).length > 0 || $('#rowId_' + response.product_id).length > 0) {
                        toastr.warning('Product already added');
                        return false;
                    }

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

                    sub_total = parseFloat(sale_price).toFixed(2);

                    $('.ui-sortable').prepend(renderPosTableRow(
                        response.product_id,
                        response.image,
                        response.name,
                        response.sku,
                        sale_price,
                        1,
                        response.quantity,
                        sub_total,
                        warehouse_id
                    ));

                    var ntitems = titems + 1;
                    $('#titems').html(ntitems);
                    $('#titem').val(ntitems);
                    $('#cart_quantity').val(ntitems);
                    lockWarehouseWebId();
                    updateResetButtonVisibility(true);
                    sales_get_total_amount_quantity();
                },
                error: function () {
                    $("#add_item").val('');
                    alert('Server not responding. Please try again.');
                },
                dataType: 'json'
            });

            return false;
        }

        function updateWarehouseOrWeb() {
            if (typeof hasCartItems === 'function' && hasCartItems()) {
                if (window.activeWarehouseId) {
                    $('#warehouse_id').val(window.activeWarehouseId);
                }
                if (window.activeWebId) {
                    $('#web_id').val(window.activeWebId);
                }
                return false;
            }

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
                        unlockWarehouseWebId();
                    } else {
                        $.each(response, function (key, value) {
                            $('#cart_quantity').val(1);
                            var unit_price = value.price;
                            var offer_price = value.offer_price;
                            var quantity = value.quantity;
                            var tax_rate = value.tax_rate;
                            var sale_price = value.sale_price;
                            var sub_total = sale_price * value.sale_quantity;

                            $('.ui-sortable').prepend(renderPosTableRow(
                                value.product_id,
                                value.image,
                                value.name,
                                value.sku,
                                sale_price,
                                value.sale_quantity,
                                value.quantity,
                                sub_total,
                                warehouse_id
                            ));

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
                        lockWarehouseWebId();
                    }
                }
            });
        }

        function addProduct(productId) {
            var product_id = productId;

            // Block adding a product that is already in the sale item list
            if ($('#checkDuplicate_' + product_id).length > 0 || $('#rowId_' + product_id).length > 0) {
                toastr.warning('Product already in cart');
                return false;
            }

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
                                toastr.error(response.msg);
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

                                // Secondary guard: the product could have been added
                                // between the click and this response.
                                if ($('#checkDuplicate_' + response.product_id).length > 0 || $('#rowId_' + response.product_id).length > 0) {
                                    toastr.warning('Product already in cart');
                                } else {
                                    $('.ui-sortable').prepend(renderPosTableRow(
                                        response.product_id,
                                        response.image,
                                        response.name,
                                        response.sku,
                                        sale_price,
                                        1,
                                        response.quantity,
                                        sub_total,
                                        warehouse_id
                                    ));
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                    // Update cart_quantity (unique line count) for checkValue() validation
                                    $('#cart_quantity').val(ntitems);
                                    lockWarehouseWebId();
                                    updateResetButtonVisibility(true);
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

        var pendingDeleteProductId = null;

        function removeRow(id, event) {
            confirmRemoveRow(id, event);
        }

        function confirmRemoveRow(id, event) {
            if (event && event.stopPropagation) {
                event.stopPropagation();
            }
            pendingDeleteProductId = id;
            var $row = $('#rowId_' + id);
            var pName = $row.find('.cart-item-name').text().trim();
            if (!pName) {
                pName = 'this product';
            }
            $('#confirmDeleteProductName').text(pName);

            // Highlight the candidate row
            $('#posTable tbody tr').removeClass('row-target-delete');
            $row.addClass('row-target-delete');

            if ($('#confirmDeleteModal').length) {
                $('#confirmDeleteModal').modal('show');
            } else if (typeof bootbox !== 'undefined' && bootbox.confirm) {
                bootbox.confirm('Are you sure you want to remove "' + pName + '" from the cart?', function (result) {
                    if (result) {
                        executeSmoothRemoveRow(id);
                    } else {
                        $row.removeClass('row-target-delete');
                    }
                });
            } else {
                if (confirm('Are you sure you want to remove "' + pName + '" from the cart?')) {
                    executeSmoothRemoveRow(id);
                } else {
                    $row.removeClass('row-target-delete');
                }
            }
        }

        $(document).on('hidden.bs.modal', '#confirmDeleteModal', function () {
            if (pendingDeleteProductId) {
                $('#rowId_' + pendingDeleteProductId).removeClass('row-target-delete');
            }
        });

        $(document).on('click', '#btnConfirmDelete', function () {
            var id = pendingDeleteProductId;
            $('#confirmDeleteModal').modal('hide');
            if (id) {
                executeSmoothRemoveRow(id);
            }
        });

        function executeSmoothRemoveRow(id) {
            var $row = $('#rowId_' + id);
            if ($row.length) {
                $row.addClass('row-deleting');
            }

            var warehouse_id = $('#warehouse_id').val();
            var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;

            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.pos.product_delete') }}',
                data: {
                    product_id: id,
                    warehouse_id: warehouse_id,
                    web_id: web_id
                },
                success: function (response) {
                    if ($row.length) {
                        $row.slideUp(250, function () {
                            $(this).remove();
                            handleDeleteSuccess(response, warehouse_id);
                        });
                    } else {
                        handleDeleteSuccess(response, warehouse_id);
                    }
                },
                error: function () {
                    if ($row.length) {
                        $row.removeClass('row-deleting row-target-delete');
                    }
                    alert('Failed to remove product. Please try again.');
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function handleDeleteSuccess(response, warehouse_id) {
            var total_qty = 0;
            var total_sales_price = 0;
            var titems = 0;

            if (typeof toastr !== 'undefined') {
                toastr.success('Product removed from cart');
            }

            if (response == 0) {
                // Cart is now empty — reset all counters and totals to zero
                $('.ui-sortable').html('');
                $('#count').text('0 (0)');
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
                $('#multi-payment').empty();
                inc = 1;
                $('#total_payment_number').val(1);
                $("#item_count").html(0);
                $("#twt").html(0);
                $("#amount_1").val('0.00');
                $("#total_payment").val('0.00');
                $("#total_paying").html('0.00');
                $("#balance").html('0.00');
                calculateTaxShippingDiscount();
                grandTotal();
                paidAmount();
                unlockWarehouseWebId();
                var custId = $('#customer_id').val();
                if (!custId) {
                    updateResetButtonVisibility(false);
                }
                updateMobileCartBadge(0);
            } else {
                $.each(response, function (key, value) {
                    var sale_price = parseFloat(value.sale_price) || parseFloat(value.price) || 0;
                    var sale_qty = parseInt(value.sale_quantity) || 0;
                    var sub_total = sale_price * sale_qty;
                    titems = titems + 1;
                    total_qty = parseInt(total_qty) + sale_qty;
                    total_sales_price = parseFloat(total_sales_price) + sub_total;
                });

                $('#titems').html(titems);
                $('#titem').val(titems);
                $('#cart_quantity').val(titems);
                $("#total_sales_qty").html(total_qty);
                $("#sales_total_qty").val(total_qty);
                $("#total_sales_price").html(total_sales_price.toFixed(2));
                $("#item_count").html(total_qty);

                sales_get_total_amount_quantity();
                updateMobileCartBadge(total_qty);
            }
        }


        function recalculateCartTotalsLocally() {
            var total_qty = 0;
            var total_amount = 0;
            var seen = {};

            $('#posTable tbody tr, .ui-sortable tr').each(function () {
                var row = $(this);
                var productId = row.find('input[name="product_id[]"]').val()
                    || row.find('input[name="checkDuplicate"]').val()
                    || (row.attr('id') ? row.attr('id').replace('rowId_', '') : null);

                if (!productId || seen[productId]) return;
                seen[productId] = true;

                var netPriceInput = row.find('input[name="net_price[]"], input[id^="net_price_"]');
                var qtyInput = row.find('input[id^="quantity_"], input[name="quantity"]');

                var salePrice = parseFloat(netPriceInput.val()) || 0;
                var qty = parseFloat(qtyInput.val()) || 0;
                var rowSubTotal = salePrice * qty;

                $('#subTotal_' + productId).html(rowSubTotal.toFixed(2));
                total_qty += qty;
                total_amount += rowSubTotal;
            });

            $("#total_sales_qty").html(total_qty);
            $("#sales_total_qty").val(total_qty);
            $("#total_sales_price").html(total_amount.toFixed(2));
            $("#sub_total_amount").val(total_amount);
            $("#total").html(total_amount.toFixed(2));
            $("#item_count").html(total_qty);
            if (typeof updateMobileCartBadge === 'function') {
                updateMobileCartBadge(total_qty);
            }

            calculateTaxShippingDiscount();
            grandTotal();
            paidAmount();
        }

        var priceInputDebounceTimers = {};

        function syncPriceToServer(id, onSuccess) {
            var $priceInput = $("#net_price_" + id);
            if ($priceInput.length === 0) return;

            var warehouse_id = $('#warehouse_id').val();
            if (warehouse_id == 1) {
                return;
            }

            var quantity = parseFloat($("#quantity_" + id).val()) || 1;
            var sale_price = parseFloat($priceInput.val()) || 0;
            var sub_total = sale_price * quantity;

            $("#subTotal_" + id).html(sub_total.toFixed(2));
            recalculateCartTotalsLocally();

            var web_id = (warehouse_id == 1) ? $('#web_id').val() : 0;
            var customer_id = $('#customer_id').val();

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
                    var updated_price = parseFloat($("#net_price_" + id).val()) || 0;
                    var updated_qty = parseFloat($("#quantity_" + id).val()) || 0;
                    if (response && response.last_cost_price && response.last_cost_price > updated_price) {
                        var warningMsg = "Last Purchase price is less than sale price";
                        if (typeof toastr !== 'undefined') {
                            toastr.warning(warningMsg);
                        } else {
                            alert(warningMsg);
                        }
                        $("#net_price_" + id).val(response.last_cost_price);
                        $("#subTotal_" + id).html((response.last_cost_price * updated_qty).toFixed(2));
                        recalculateCartTotalsLocally();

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
                                if (typeof onSuccess === 'function') onSuccess();
                            }
                        });
                    } else {
                        $("#subTotal_" + id).html((updated_price * updated_qty).toFixed(2));
                        sales_get_total_amount_quantity();
                        if (typeof onSuccess === 'function') onSuccess();
                    }
                }
            });
        }

        function salePriceCheck(id, warehouse_id) {
            if (priceInputDebounceTimers[id]) {
                clearTimeout(priceInputDebounceTimers[id]);
                delete priceInputDebounceTimers[id];
            }
            syncPriceToServer(id);
        }

        $(document).on('input', 'input[id^="net_price_"], input[name="net_price[]"]', function () {
            var $this = $(this);
            var id = $this.attr('id') ? $this.attr('id').replace('net_price_', '') : $this.closest('tr').find('input[name="product_id[]"]').val();
            if (id) {
                var qty = parseFloat($('#quantity_' + id).val()) || 0;
                var price = parseFloat($this.val()) || 0;
                $('#subTotal_' + id).html((price * qty).toFixed(2));

                // Auto-sync to cache in background while typing after 2s pause
                if (priceInputDebounceTimers[id]) {
                    clearTimeout(priceInputDebounceTimers[id]);
                }
                priceInputDebounceTimers[id] = setTimeout(function () {
                    syncPriceToServer(id);
                    delete priceInputDebounceTimers[id];
                }, 3000);
            }
            recalculateCartTotalsLocally();
        });

        $(document).on('change blur', 'input[id^="net_price_"], input[name="net_price[]"]', function () {
            var id = $(this).attr('id') ? $(this).attr('id').replace('net_price_', '') : $(this).closest('tr').find('input[name="product_id[]"]').val();
            if (id) {
                if (priceInputDebounceTimers[id]) {
                    clearTimeout(priceInputDebounceTimers[id]);
                    delete priceInputDebounceTimers[id];
                }
                syncPriceToServer(id);
            }
        });

        $(document).on('keydown', 'input[id^="net_price_"], input[name="net_price[]"]', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                $(this).trigger('blur');
            }
        });

        $(window).on('beforeunload', function () {
            for (var id in priceInputDebounceTimers) {
                if (priceInputDebounceTimers[id]) {
                    clearTimeout(priceInputDebounceTimers[id]);
                    syncPriceToServer(id);
                }
            }
        });


        function maxMumQuentityCheck(id, warehouse_id) {
            warehouse_id = $('#warehouse_id').val() || warehouse_id;

            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));

            // Use numeric comparison to avoid string comparison bugs
            if (parseInt($("#quantity_" + id + "").val()) > max) {
                $("#quantity_" + id + "").val(max);
                var maxQtyMsg = 'Maximum Value is ' + max + '. Quantity is out of stock.';
                if (typeof toastr !== 'undefined') {
                    toastr.warning(maxQtyMsg);
                } else {
                    alert(maxQtyMsg);
                }
            } else if (parseInt($("#quantity_" + id + "").val()) < min) {
                $("#quantity_" + id + "").val(min);
            }

            // Parse as numbers to avoid string multiplication bugs
            var quantity = parseInt($("#quantity_" + id + "").val()) || 0;
            var sale_price = parseFloat($("#net_price_" + id + "").val()) || 0;

            // Update subtotal immediately so the UI feels instant
            $("#subTotal_" + id + "").html((sale_price * quantity).toFixed(2));
            recalculateCartTotalsLocally();

            if (warehouse_id == 2 || warehouse_id == 3 || warehouse_id != 1) {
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
                    updateMobileCartBadge(sale_qty);

                    // grandTotal() will compute and set #gtotal, #twt, #balance correctly
                    calculateTaxShippingDiscount();
                    grandTotal();
                    paidAmount();

                    // Free shipping depends on the sub total, so refresh the
                    // server calculated shipping charge whenever the cart changes.
                    if (warehouse_id == 1 && $('#customer_id').val() && isFreeShippingCouponApplied() === false) {
                        updateShippingByDistrict(null, $('#customer_id').val());
                    }

                    if (sale_qty > 0) {
                        lockWarehouseWebId();
                    } else if (typeof hasCartItems === 'function' && !hasCartItems()) {
                        unlockWarehouseWebId();
                    }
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

            if (warehouse_id == 2 || warehouse_id == 3 || warehouse_id != 1) {
                shipping_charge = 0;
                $("#shipping_charge, input[name=\"shipping_charge\"]").val(0);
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

            // Dynamically synchronize Finalize Sale modal amounts
            syncFinalizeModalAmounts();
        }

        function syncFinalizeModalAmounts(forceFullAmount) {
            var payableAmount = parseFloat($('#g_total').val());
            if (isNaN(payableAmount)) {
                payableAmount = parseFloat($('#gtotal').text()) || 0;
            }

            var totalQty = parseFloat($('#sales_total_qty').val());
            if (isNaN(totalQty) || totalQty === 0) {
                totalQty = parseFloat($('#total_sales_qty').text()) || 0;
            }
            if (isNaN(totalQty) || totalQty === 0) {
                var items = (typeof collectCartItems === 'function') ? collectCartItems() : [];
                totalQty = items.length || 0;
            }

            // Always update Total Items and Total Payable in modal
            $('#item_count').text(totalQty);
            $('#twt').text(payableAmount.toFixed(2));

            if (forceFullAmount) {
                $('#amount_1').val('');
            }

            paymentCalculation(1);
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
            var total_tax = parseFloat($("#order_tax").val()) || 0;
            $("#ttax2").html(total_tax.toFixed(2));
            $("#tax_value").val(total_tax);

            var shipping_charge = parseInt($("#shipping_charge").val());
            if (isNaN(shipping_charge)) shipping_charge = 0;
            var warehouse_id = $('#warehouse_id').val();
            if (warehouse_id == 2 || warehouse_id == 3 || warehouse_id != 1) {
                shipping_charge = 0;
                $("#shipping_charge, input[name=\"shipping_charge\"]").val(0);
                $('#shipping').val(0);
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

        function collectCartItems() {
            var items = [];
            var seen = {};
            var defaultWhId = $('#warehouse_id').val() || 1;

            $('#posTable tbody tr, .ui-sortable tr').each(function () {
                var row = $(this);
                var productId = row.find('input[name="product_id[]"]').val()
                    || row.find('input[name="checkDuplicate"]').val()
                    || (row.attr('id') ? row.attr('id').replace('rowId_', '') : null);

                if (!productId || seen[productId]) return;
                seen[productId] = true;

                var netPriceInput = row.find('input[name="net_price[]"], input[id^="net_price_"]');
                var qtyInput = row.find('input[id^="quantity_"], input[name="quantity"]');

                var salePrice = parseFloat(netPriceInput.val()) || 0;
                var qty = parseFloat(qtyInput.val()) || 1;

                items.push({
                    product_id: parseInt(productId),
                    warehouse_id: parseInt(defaultWhId),
                    sale_price: salePrice,
                    sale_quantity: qty,
                    quantity: qty
                });
            });

            return items;
        }

        function checkValue() {
            if (typeof activeAjaxRequests !== 'undefined' && activeAjaxRequests > 0) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please wait for the background requests to complete.');
                } else {
                    alert('Please wait for the background requests to complete.');
                }
                return false;
            }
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
            }

            var items = collectCartItems();
            var totalQty = parseFloat($('#sales_total_qty').val()) || 0;
            var cartQuantity = parseInt($('#cart_quantity').val()) || 0;

            if (items.length === 0 && totalQty <= 0 && cartQuantity <= 0) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please add product before payment. Thank you!');
                } else if (typeof bootbox !== 'undefined') {
                    bootbox.alert('Please add product before payment. Thank you!');
                } else {
                    alert('Please add product before payment. Thank you!');
                }
                return false;
            }

            var effectiveCount = items.length || cartQuantity || 1;
            $('#cart_quantity').val(effectiveCount);

            syncFinalizeModalAmounts(true);

            $('#paymentModal').modal('show');
            return false;
        }

        function validatePosSaleForm() {
            if (typeof activeAjaxRequests !== 'undefined' && activeAjaxRequests > 0) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please wait for the background requests to complete.');
                } else {
                    alert('Please wait for the background requests to complete.');
                }
                return false;
            }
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
            }

            var items = collectCartItems();
            var totalQty = parseFloat($('#sales_total_qty').val()) || 0;
            var cartQuantity = parseInt($('#cart_quantity').val()) || 0;

            if (items.length === 0 && totalQty <= 0 && cartQuantity <= 0) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please add product before payment. Thank you!');
                } else if (typeof bootbox !== 'undefined') {
                    bootbox.alert('Please add product before payment. Thank you!');
                } else {
                    alert('Please add product before payment. Thank you!');
                }
                return false;
            }

            if (items.length > 0) {
                if ($('#cart_items_json').length === 0) {
                    $('#pos-sale-form').append('<input type="hidden" name="cart_items_json" id="cart_items_json">');
                }
                $('#cart_items_json').val(JSON.stringify(items));
                $('#cart_quantity').val(items.length);
            }

            // Block finalizing when the paying amount exceeds the total payable amount.
            if (getTotalPayment() - getGrandTotal() > 0.009) {
                var msgOverpaid = 'Paying amount cannot be greater than the total amount (' + getGrandTotal().toFixed(2) + ').';
                if (typeof toastr !== 'undefined') {
                    toastr.warning(msgOverpaid);
                } else {
                    alert(msgOverpaid);
                }
                return false;
            }

            setTimeout(function () {
                $('#submit-sale').prop('disabled', true).text('Processing...');
            }, 50);
            return true;
        }

        function checkSuspendValue() {
            var items = collectCartItems();
            var totalQty = parseFloat($('#sales_total_qty').val()) || 0;
            var cart_quantity = parseInt($('#cart_quantity').val()) || 0;
            if (items.length === 0 && totalQty <= 0 && cart_quantity <= 0) {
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
            var total_payment_number = parseInt($('#total_payment_number').val()) || 1;
            $('#total_payment_number').val(Math.max(1, total_payment_number - 1));
            paymentCalculation(1);
        }

        var inc = 1;

        function addMorePayment() {
            var hasInvalid = false;
            $('input[name="amount[]"]').each(function () {
                var val = parseFloat($(this).val());
                if (isNaN(val) || val <= 0) {
                    hasInvalid = true;
                }
            });
            if (hasInvalid) {
                alert('Please add valid amount value!!');
                return false;
            }
            inc++;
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
                                                                    onclick="paymentCalculation(${inc})" class="form-control" placeholder="0" value="" required>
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
                                                                        class="form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
                                                                        aria-haspopup="true" role="textbox"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>`
            );
            var total_payment_number = parseInt($('#total_payment_number').val()) || 1;
            $('#total_payment_number').val(total_payment_number + 1);
            paymentCalculation(inc);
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


        function getGrandTotal() {
            var grand_total = parseFloat($('#g_total').val());
            if (isNaN(grand_total)) {
                grand_total = parseFloat($('#gtotal').text()) || 0;
            }
            return grand_total;
        }

        function getTotalPayment() {
            var totalPayment = 0;
            $('input[name="amount[]"]').each(function () {
                var val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    totalPayment += val;
                }
            });
            return totalPayment;
        }

        // True when the paying amount exceeds the total payable amount
        // (0.009 tolerance absorbs floating point rounding on cents).
        function isPaymentOverpaid() {
            return getTotalPayment() - getGrandTotal() > 0.009;
        }

        function paymentCalculation(i) {
            var totalPayment = getTotalPayment();
            var grand_total = getGrandTotal();
            var balance = grand_total - totalPayment;
            var overpaid = (totalPayment - grand_total) > 0.009;

            // Paying amount must never exceed the total payable amount:
            // warn and disable "Submit & Finalize Sale" until it is fixed.
            if (overpaid) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Paying amount cannot be greater than the total amount (' + grand_total.toFixed(2) + ').');
                } else {
                    alert('Paying amount cannot be greater than the total amount (' + grand_total.toFixed(2) + ').');
                }
            }
            $('#submit-sale').prop('disabled', overpaid);

            $('#total_payment').val(totalPayment.toFixed(2));
            $('#total_paying').text(totalPayment.toFixed(2));
            $('#twt').text(grand_total.toFixed(2));
            $('#balance').text(balance.toFixed(2));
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

        // Handle barcode scan / Enter key in #add_item
        $('#add_item').on('keydown', function (e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                e.preventDefault();
                var term = $(this).val().trim();
                if (term.length === 0) return false;

                if ($(this).data("ui-autocomplete")) {
                    $(this).autocomplete("close");
                }

                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_product') }}',
                    data: { term: term },
                    dataType: 'json',
                    success: function (data) {
                        if (data && data.length > 0 && data[0].data && data[0].data !== 0) {
                            addSearchedProductToCart(data[0].data);
                        } else {
                            alert('Product not found!');
                            $("#add_item").val('');
                        }
                    },
                    error: function () {
                        $("#add_item").val('');
                    }
                });
                return false;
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
                data: { name, email, phone, address, district, area, warehouse_id: $('#warehouse_id').val(), web_id: ($('#warehouse_id').val() == 1) ? ($('#web_id').val() || 0) : 0 },
                dataType: "json",
                success: function (response) {
                    $('#modalCustomerADD').modal('hide');
                    $('#add_name, #add_email, #add_phone, #add_address').val('');
                    $('#add_district_id').val('').trigger('change');
                    var defaultAreaHt = '<select class="form-control glass-select select2" id="add_area_id" name="add_area_id"><option value="">Select Area</option></select>';
                    $('#add_area').html(defaultAreaHt);
                    $('#add_area #add_area_id').select2({ width: '100%', placeholder: 'Select Area', minimumResultsForSearch: 0 });
                    $('#name, #email, #phone, #address, #district').val('');

                    // Directly update the existing inputs to preserve autocomplete binding
                    $("#add_customer").val(response.customer_name);
                    $("#customer_id").val(response.customer_id);
                    updateResetButtonVisibility(true);

                    $('#ajaxCall').css('display', 'none');

                    if (typeof toastr !== 'undefined') {
                        toastr.success('Customer registered and selected successfully');
                    }

                    // Call getCustomer to update shipping and UI details
                    getCustomer();
                    // updateShippingByDistrict(district);
                },
                error: function (xhr) {
                    $('#ajaxCall').css('display', 'none');

                    // Laravel validation errors
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let messages = [];

                        if (errors.name) {
                            $('#error-name').text(errors.name[0]);
                            messages.push(errors.name[0]);
                        }
                        if (errors.email) {
                            $('#error-email').text(errors.email[0]);
                            messages.push(errors.email[0]);
                        }
                        if (errors.phone) {
                            $('#error-phone').text(errors.phone[0]);
                            messages.push(errors.phone[0]);
                        }
                        if (errors.address) {
                            $('#error-address').text(errors.address[0]);
                            messages.push(errors.address[0]);
                        }
                        if (errors.district) {
                            $('#error-district').text(errors.district[0]);
                            messages.push(errors.district[0]);
                        }

                        if (messages.length > 0 && typeof toastr !== 'undefined') {
                            messages.forEach(function (msg) {
                                toastr.error(msg);
                            });
                        }
                    }
                }
            });
        }


        function updateCustomerInputActions() {
            var hasCustomer = !!$('#customer_id').val();
            if (hasCustomer) {
                $('#customerInputActions').css('display', 'flex');
                $('#add_customer').addClass('has-actions');
            } else {
                $('#customerInputActions').hide();
                $('#add_customer').removeClass('has-actions');
            }
        }

        function resetCustomer() {
            if (!$('#customer_id').val() && !$('#add_customer').val()) {
                return;
            }

            // Clear local customer state / UI immediately
            // (set value directly without triggering change to avoid the inline getCustomer() call)
            $('#customer_id').val('');
            $('#getCustomerId').val('');
            updateCustomerInputActions();
            $('#add_customer').val('').removeClass('has-actions').prop('readonly', false);
            $('#customerInputActions').hide();
            $('#customer_details_short').empty();
            $('#customer_details_content').empty();
            $('#UpdateCustomerFormModal').empty();
            $('#customerToggleAddon').hide();

            // Reset customer-based shipping and recalculate totals
            $('#shipping').val('0');
            $('#shipping_charge, input[name="shipping_charge"]').val(0);
            $('#tship').text('0');
            calculateTaxShippingDiscount();
            grandTotal();
            paidAmount();

            // Keep the bottom Reset button only when there are still cart items
            updateResetButtonVisibility(hasCartItems());

            // Clear cached customer in session, then recompute shipping with no customer
            $.ajax({
                type: 'GET',
                url: "{{ route('admin.pos.clear_customer') }}",
                dataType: 'json',
                success: function () {
                    updateShippingByDistrict(null, '');
                },
                error: function () {
                    updateShippingByDistrict(null, '');
                }
            });

            if (typeof toastr !== 'undefined') {
                toastr.info('Customer selection cleared');
            }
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
            updateCustomerInputActions();

            updateShippingByDistrict(null, customerId);

            //alert(customerId);
            if (customerId == '' || customerId == null) {
                // No customer selected: nothing to load.
            } else {
                $.ajax({
                    url: '{{ URL::route('admin.customer.edit_store_from_pos', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId,
                        warehouse_id: $('#warehouse_id').val()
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
                    url: '{{ URL::route('admin.customer.get_customer_view', 'customerId') }}',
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
                        initCustomerCollapseState();
                    })
                    .fail(function (jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })


            }
        }

        function toggleCustomerInfoCollapse() {
            var $body = $('#posCustomerBody');
            var $icon = $('#posCustomerToggleIcon');
            var $addonIcon = $('#customerInputGroupChevron');
            var $btnText = $('#posCustomerToggleBtn .toggle-text');
            var $header = $('#posCustomerInfoHeader');

            if ($body.length === 0) return;

            if ($body.is(':visible')) {
                $body.stop(true, true).slideUp(200, function () {
                    $header.addClass('is-collapsed');
                });
                $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                if ($addonIcon.length) {
                    $addonIcon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
                $btnText.text('Expand');
                $('#posCustomerToggleBtn').attr('title', 'Expand customer details');
                localStorage.setItem('pos_customer_collapsed', '1');
            } else {
                $header.removeClass('is-collapsed');
                $body.stop(true, true).slideDown(200);
                $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                if ($addonIcon.length) {
                    $addonIcon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
                $btnText.text('Collapse');
                $('#posCustomerToggleBtn').attr('title', 'Collapse customer details');
                localStorage.setItem('pos_customer_collapsed', '0');
            }
        }

        function initCustomerCollapseState(forceOpen) {
            if ($('#posCustomerBody').length === 0) {
                $('#customerToggleAddon').hide();
                return;
            }
            $('#customerToggleAddon').show();

            var isCollapsed = !forceOpen && (localStorage.getItem('pos_customer_collapsed') === '1');
            if (isCollapsed) {
                $('#posCustomerBody').hide();
                $('#posCustomerInfoHeader').addClass('is-collapsed');
                $('#posCustomerToggleIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $('#customerInputGroupChevron').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $('#posCustomerToggleBtn .toggle-text').text('Expand');
                $('#posCustomerToggleBtn').attr('title', 'Expand customer details');
            } else {
                $('#posCustomerBody').show();
                $('#posCustomerInfoHeader').removeClass('is-collapsed');
                $('#posCustomerToggleIcon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $('#customerInputGroupChevron').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $('#posCustomerToggleBtn .toggle-text').text('Collapse');
                $('#posCustomerToggleBtn').attr('title', 'Collapse customer details');
            }
        }

        function updateCustomer() {
            // $('#saleCuatomerForm').submit();
            var name = ($('#edit_name').val() || '').trim();
            var email = ($('#edit_email').val() || '').trim();
            var phone = ($('#edit_phone').val() || '').trim();
            var password = '';//$('#edit_password').val();
            var address = ($('#edit_address').val() || '').trim();
            var district_id = $('#edit_district_id option:selected').val();
            var area_id = $('#edit_area_id option:selected').val();
            var zip = $('#edit_postal').val();
            var customer_id = $('#customer_id').val();

            $('#phone_error, #email_error').text('');

            var messages = [];
            if (name === '') {
                messages.push('Name is required');
            }
            if (phone === '') {
                messages.push('Phone is required');
            } else if (!/^\d{11}$/.test(phone)) {
                messages.push('Phone must be exactly 11 digits');
            }
            if (address === '') {
                messages.push('Address is required');
            }
            if (!district_id) {
                messages.push('District is required');
            }

            if (messages.length > 0) {
                if (typeof toastr !== 'undefined') {
                    toastr.clear();
                    messages.forEach(function (msg) { toastr.error(msg); });
                }
                return;
            }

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
                    zip: zip,
                    warehouse_id: $('#warehouse_id').val(),
                    web_id: ($('#warehouse_id').val() == 1) ? ($('#web_id').val() || 0) : 0

                },
                dataType: "json",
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
                    updateResetButtonVisibility(true);

                    if (typeof toastr !== 'undefined') {
                        toastr.success('Customer updated successfully');
                    }

                    // Call getCustomer to update shipping and UI details
                    getCustomer();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];

                        if (errors.name) {
                            errorMessages.push(errors.name[0]);
                        }
                        if (errors.email) {
                            $('#email_error').text(errors.email[0]);
                            errorMessages.push(errors.email[0]);
                        }
                        if (errors.phone) {
                            $('#phone_error').text(errors.phone[0]);
                            errorMessages.push(errors.phone[0]);
                        }
                        if (errors.address) {
                            errorMessages.push(errors.address[0]);
                        }
                        if (errors.district_id) {
                            errorMessages.push(errors.district_id[0]);
                        }
                        if (errors.area_id) {
                            errorMessages.push(errors.area_id[0]);
                        }

                        if (errorMessages.length > 0 && typeof toastr !== 'undefined') {
                            toastr.clear();
                            errorMessages.forEach(function (msg) { toastr.error(msg); });
                        }
                    } else if (typeof toastr !== 'undefined') {
                        toastr.error('Something went wrong. Please try again.');
                    }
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
                $('#add_area').html(emptyHt);
                $('#add_area #add_area_id').select2({ width: '100%', placeholder: 'Select Area', minimumResultsForSearch: 0 });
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
                    $('#add_area').html(ht);
                    $('#add_area #add_area_id').select2({
                        width: '100%',
                        placeholder: 'Select Area',
                        minimumResultsForSearch: 0
                    });
                }
            });
        }

        function show_online_option() {
            if (typeof hasCartItems === 'function' && hasCartItems()) {
                if (window.activeWarehouseId) {
                    $('#warehouse_id').val(window.activeWarehouseId);
                }
                return false;
            }
            var warehouse_id = $('#warehouse_id').val();
            window.activeWarehouseId = warehouse_id;
            var we_option_html = `
                        <div class="pos-select-lock-wrap" id="web_lock_wrap">
                            <div class="input-group pos-glass-group" id="web_glass_group">
                                <span class="input-group-addon pos-glass-lead-addon pos-web-lead-icon" title="Website Channel">
                                    <i class="fa fa-globe"></i>
                                </span>
                                <select name="web_id" id="web_id" onchange="updateWarehouseOrWeb();" class="form-control pos-glass-select pos-input-tip">
                                    <option value="1">Savers Pharma</option>
                                    <option value="2" selected>Eurasia Supplies</option>
                                    <option value="3">Azan Wholesale</option>
                                </select>
                            </div>
                            <span class="pos-select-lock-badge" id="web_lock_badge" style="display: none;">
                                <i class="fa fa-lock" style="font-size: 10px;"></i> Readonly
                            </span>
                            <div class="pos-readonly-overlay" id="web_readonly_overlay" style="display: none;" title="Website cannot be changed while products are in cart"></div>
                        </div>
                    `;
            if (warehouse_id == 1) {
                $('#show_web_option').html(we_option_html);
                $('input[id^="net_price_"]').prop('readonly', true);
            } else {
                $('#show_web_option').html('');
                $('input[id^="net_price_"]').prop('readonly', false);
                $('#shipping_charge, input[name="shipping_charge"]').val(0);
                $('#shipping').val(0);
                $('#tship').html(0);
                if (typeof calculateTaxShippingDiscount === 'function') {
                    calculateTaxShippingDiscount();
                }
            }
            updateWarehouseOrWeb();
        }
    </script>
    <script>
        $("#add_customer").autocomplete({

            minLength: 3,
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
                    updateCustomerInputActions();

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
                    $('#add_district_id').val('65').trigger('change');
                    // Load areas for Dhaka Inside and set default
                    $.ajax({
                        type: "get",
                        url: "{{ route('admin.people.getArea') }}",
                        data: { district_id: 65 },
                        dataType: "json",
                        success: function (response) {
                            var ht = '<select class="form-control glass-select select2" name="add_area_id" id="add_area_id">';
                            ht += '<option value="">Select Area</option>';
                            if (response.area && response.area.length > 0) {
                                $.each(response.area, function (key, value) {
                                    ht += '<option value="' + value.id + '"' + (value.id == 560 ? ' selected' : '') + '>' + value.name + '</option>';
                                });
                            }
                            ht += '</select>';
                            $('#add_area').html(ht);
                            $('#add_area #add_area_id').select2({ width: '100%', placeholder: 'Select Area', minimumResultsForSearch: 0 });
                        }
                    });
                    setTimeout(function () { $('#add_area_id').val('560').trigger('change'); }, 100);

                    $('#modalCustomerADD').modal('show');
                    return false;
                }

                var customer_id = ui.item.data;
                $("#customer_id").val(customer_id);
                updateResetButtonVisibility(true);
                getCustomer();
            }
        });

        var ac = $("#add_customer").data("ui-autocomplete") || $("#add_customer").data("autocomplete");
        if (ac) {
            ac._renderItem = function (ul, item) {
                var li = $('<li>').addClass('ui-menu-item pos-ac-row');
                if (item.data === 'new_customer') {
                    $('<div>')
                        .addClass('pos-ac-new')
                        .append('<span class="pos-ac-icon"><i class="fa fa-plus"></i></span>')
                        .append($('<span>').addClass('pos-ac-main').text(item.label))
                        .appendTo(li);
                } else {
                    var extra = '';
                    var m = String(item.label || '').match(/\(([^)]+)\)/);
                    if (m) {
                        extra = m[1];
                    }
                    var main = $('<span>').addClass('pos-ac-main')
                        .append($('<span>').addClass('pos-ac-name').text(item.value));
                    if (extra) {
                        main.append($('<span>').addClass('pos-ac-phone').text(extra));
                    }
                    $('<div>')
                        .addClass('pos-ac-item')
                        .append('<span class="pos-ac-icon"><i class="fa fa-user-circle-o"></i></span>')
                        .append(main)
                        .append('<span class="pos-ac-chevron"><i class="fa fa-chevron-right"></i></span>')
                        .appendTo(li);
                }
                return li.appendTo(ul);
            };
        }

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

        function resetCouponUI() {
            $('#coupon_discount').val(0);
            $('#coupon_code_input').val('');
            $('#coupon_type_input').val('');
            $('#coupon_code_display').html('');
            $('#coupon_discount_display').html('0');
            $('#coupon_status').hide();
            $('#coupon_code, #couponApplyBtn').prop('disabled', false);
        }

        function isFreeShippingCouponApplied() {
            var couponType = ($('#coupon_type_input').val() || '').toLowerCase();
            return couponType.indexOf('freeshipping') !== -1 || couponType.indexOf('free shipping') !== -1;
        }

        function removeCoupon() {
            var wasFreeShipping = ($('#coupon_type_input').val() || '').toLowerCase().indexOf('freeshipping') !== -1;
            resetCouponUI();
            $('#coupon_code').val('');

            // Restore the customer/district based shipping if the coupon zeroed it
            if (wasFreeShipping) {
                updateShippingByDistrict(null, $('#customer_id').val() || '');
            }

            grandTotal();
            if (typeof toastr !== 'undefined') {
                toastr.info('Coupon removed');
            }
        }

        function calculateCoupon() {
            var coupon_code = ($('#coupon_code').val() || '').trim();
            var customer_id = $('#customer_id').val();
            var amount = $('#sub_total_amount').val();

            if (coupon_code == '') {
                toastr.error('Please enter coupon code');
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

                        // Show applied state and lock the input
                        $('#coupon_code_display').html(coupon_code);
                        $('#coupon_discount_display').html(response.discount);
                        $('#coupon_status').css('display', 'flex');
                        $('#coupon_code, #couponApplyBtn').prop('disabled', true);

                        grandTotal();
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || 'Coupon applied successfully');
                        }
                    } else {
                        resetCouponUI();
                        grandTotal();
                        toastr.error(response.message);
                    }
                }
            });
        }

        function updateShippingByDistrict(district_id = null, customer_id = null) {
            var current_warehouse_id = $('#warehouse_id').val();
            if (current_warehouse_id == 2 || current_warehouse_id == 3 || current_warehouse_id != 1) {
                $('#shipping_charge, input[name="shipping_charge"]').val(0);
                $('#tship').html(0);
                $('#shipping').val(0);
                calculateTaxShippingDiscount();
                return;
            }

            $.ajax({
                type: "GET",
                url: "{{ route('admin.pos.get_shipping_charge') }}",
                data: {
                    district_id: district_id,
                    customer_id: customer_id,
                    warehouse_id: current_warehouse_id,
                    web_id: (current_warehouse_id == 1) ? ($('#web_id').val() || 0) : 0,
                    sub_total_amount: parseFloat($('#sub_total_amount').val()) || 0
                },
                dataType: "json",
                success: function (response) {
                    var charge = (current_warehouse_id == 2 || current_warehouse_id == 3 || current_warehouse_id != 1) ? 0 : (response.charge || 0);
                    $('#shipping_charge, input[name="shipping_charge"]').val(charge);
                    $('#tship').html(charge);
                    $('#shipping').val(charge);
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
                $('.btn-prni, .cat-child, #payment').prop('disabled', false);
                // Keep "Submit & Finalize Sale" disabled while the paying amount exceeds the total
                $('#submit-sale').prop('disabled', (typeof isPaymentOverpaid === 'function') && isPaymentOverpaid());

                // If warehouse_id is 1, keep the price inputs readonly
                if ($('#warehouse_id').val() == 1) {
                    $('input[name="net_price[]"]').prop('readonly', true);
                }
            }
        });

        @if (session('error'))
            $(document).ready(function () {
                if (typeof toastr !== 'undefined') {
                    toastr.error("{{ addslashes(session('error')) }}");
                } else if (typeof bootbox !== 'undefined') {
                    bootbox.alert("{{ addslashes(session('error')) }}");
                } else {
                    alert("{{ addslashes(session('error')) }}");
                }
            });
        @endif
        @if (session('success'))
            $(document).ready(function () {
                if (typeof toastr !== 'undefined') {
                    toastr.success("{{ addslashes(session('success')) }}");
                }
            });
        @endif

    </script>
@endpush
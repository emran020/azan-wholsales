@extends('admin.layouts.master')

@section('title')
    Add Combo Products
@endsection
@push('styles')
    <link href="image.css" rel="stylesheet" type="text/css" />
    <!-- CSS -->
    <link href="{{ asset('admin') }}/smart_wizard/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* product details scroll style */
        .descripDiv {
            max-height: 690px;
            overflow-y: auto;
        }

        /* image preview style */
        input[type="file"] {
            display: block;
        }

        .imageThumb {
            max-height: 75px;
            max-width: 75px;
            border: 2px solid;
            padding: 1px;
            cursor: pointer;
        }

        .pip {
            display: inline-block;
            margin: 10px 10px 0 0;
        }

        .remove {
            display: block;
            background: #444;
            border: 1px solid black;
            color: white;
            text-align: center;
            cursor: pointer;
        }

        .remove:hover {
            background: white;
            color: black;
        }

        .file-block {
            display: inline-block;
            vertical-align: top;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
            margin: 8px 8px 0 0;
        }

        .step4-combo-summary {
            margin-top: 15px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            background: #fff;
            overflow: hidden;
        }

        .step4-combo-summary-header {
            background: #f5f7fa;
            padding: 8px 12px;
            font-weight: 600;
            color: #333;
            border-bottom: 1px solid #dce3ec;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .step4-combo-summary table {
            margin-bottom: 0;
            font-size: 12px;
        }
    </style>
    <script src="{{ asset('admin') }}/smart_wizard/jquery.min.js"></script>
@endpush
@section('content')
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Combo Product</h2>
        <div class="box-icon">
        </div>

    </div>
    <div id="smartwizard" style="width: 70%; margin:0px auto;">
        <ul class="nav">
            <li>
                <a class="nav-link" href="#step-1">
                    Product Information
                </a>
            </li>

            <li>
                <a class="nav-link" href="#step-2">
                    Combo Products Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-3">
                    Combo products Price & Quantity
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-4">
                    Product Additional Information
                </a>
            </li>
        </ul>

        <div class="tab-content" style="min-height: 690px">


            <div id="step-1" class="tab-pane" role="tabpanel">
                <form action="">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_1">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="product_type">Product Type</label>
                            <select class="form-control" name="product_type" id="product_type" required>
                                <option value="3" selected>Combo</option>
                            </select>
                            <label for="name">Product Name </label>
                            <input class="form-control" type="text" name="name" id="name"
                                value="{{ $product->name }}" required>
                            <span id="name_error"></span>

                            <label for="sku">SKU </label>
                            <input class="form-control" type="text" name="sku" id="sku"
                                value="{{ $product->sku }}" required>
                            <span id="sku_error"></span>

                            <label for="slug">Slug </label>
                            <input class="form-control" type="text" name="slug" id="slug"
                                value="{{ $product->slug }}" required>
                            <span id="slug_error"></span>

                            {{-- <label for="product_size">Product Size </label>
                            <select class="form-control" name="product_size_id" id="product_size">
                                <option value=""> -----Select One----- </option>
                                @forelse ($sizes as $size)
                                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                                @empty
                                @endforelse

                            </select> --}}

                            {{-- <label for="product_color">Product Color</label>
                            <select class="form-control" name="product_color_id" id="product_color">
                                <option value=""> -----Select One----- </option>
                                @forelse ($colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>

                                @empty
                                @endforelse
                            </select> --}}

                            <label for="top_selling">Top Selling</label>
                            <select class="form-control" name="top_selling" id="top_selling" required>
                                <option value="0" {{ $product->top_selling == '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ $product->top_selling == '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                            <label for="stock_aleart">Stock aleart</label>
                            <input class="form-control set_null" type="number" min="1"
                                value="{{ $product->stock_aleart }}" name="stock_aleart" id="stock_aleart" required>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id">Category</label>
                            {{-- <select class="form-control" name="category_id[]" multiple="" id="category_id">

                                <option value="" disabled> -----Select Category----- </option>

                                @forelse($catgories as $category)
                                    <option value="{{ $category->id }}"> <strong>
                                            {{ Str::upper($category->name) }}</strong></option>

                                

                                    @forelse($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">&#10145; {{ $subcategory->name }}
                                        </option>
                                        @forelse($subcategory->subcategories as $subsubcategory)
                                            <option value="{{ $subsubcategory->id }}">&#10145; &#10145;
                                                {{ $subsubcategory->name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    @empty
                                    @endforelse
                                    

                                @empty
                                @endforelse
                            </select> --}}


                            <select class="form-control" name="category_id[]" multiple="" id="category_id" required>
                                @if (!empty($product->categories))
                                    @forelse ($product->categories as $item)
                                        <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                    @empty
                                    @endforelse
                                @endif

                                @forelse($catgories as $category)
                                    <option value="{{ $category->id }}"> <strong>
                                            {{ Str::upper($category->name) }}</strong></option>

                                    {{-- <optgroup label="Sub For {{ Str::upper($category->name) }}"> --}}

                                    @forelse($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">&#10145; {{ $subcategory->name }}
                                        </option>
                                        @forelse($subcategory->subcategories as $subsubcategory)
                                            <option value="{{ $subsubcategory->id }}">&#10145; &#10145;
                                                {{ $subsubcategory->name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    @empty
                                    @endforelse
                                    {{-- </optgroup> --}}

                                @empty
                                @endforelse
                            </select>
                            <span id="category_id_error"></span>


                            <label for="brand">Brand</label>
                            <select class="form-control select" name="brand_id" id="brand" required>
                                <option value="" disabled> -----Select Brand----- </option>
                                @forelse ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ @$product->brand_id == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                            {{-- <div class="text-right">
                                <span class="row_status label label-info">{{ $product->brand->brand_name }}</span>
                            </div> --}}
                            <span id="brand_error"></span>

                            <label for="shipping_type">Shipping Type</label>
                            <select class="form-control" name="shipping_type" id="shipping_type" required>
                                <option value="flat rate" {{ $product->shipping_type == 'flat rate' ? 'selected' : '' }}>
                                    flat rate</option>
                                <option value="free shipping"
                                    {{ $product->shipping_type == 'free shipping' ? 'selected' : '' }}>free shipping
                                </option>
                                <option value="no free shipping"
                                    {{ $product->shipping_type == 'no free shipping' ? 'selected' : '' }}>no free
                                    shipping
                                </option>
                            </select>
                            <label for="flat_rate_value">Flat Rate Value</label>
                            <input class="form-control" type="number" min="1" name="flat_rate_value"
                                id="flat_rate_value" value="{{ $product->flat_rate_value }}"
                                placeholder="(if shipping type is flat rate)">

                            <label for="product_availability">Product Availability</label>
                            <select class="form-control" name="product_availability_id" id="product_availability"
                                required>
                                @forelse ($product_availability as $iten)
                                    <option value="{{ $iten->id }}"
                                        {{ $product->product_availability_id == $iten->id ? 'selected' : '' }}>
                                        {{ $iten->title }}</option>
                                @empty
                                @endforelse
                            </select>
                            <span id="product_availability_error"></span>

                            <label for="stock_avilability">Stock Avilability</label>
                            <select class="form-control" name="stock_avilability" id="stock_avilability" required>
                                <option value="1" {{ $product->stock_avilability == '1' ? 'selected' : '' }}>Yes
                                </option>
                                <option value="0" {{ $product->stock_avilability == '0' ? 'selected' : '' }}>No
                                </option>
                            </select>
                            <label for="manufacture_country">Manufacture Country</label>
                            <select class="form-control" name="manufacture_country_id" id="manufacture_country" required>
                                <option value="" class="form-control">Select Country</option>
                                @forelse ($m_countries as $m_country)
                                    <option value="{{ $m_country->id }}"
                                        {{ $product->manufacture_country_id == $m_country->id ? 'selected' : '' }}>
                                        {{ $m_country->name }}</option>
                                @empty
                                @endforelse
                            </select>

                        </div>
                    </div>
                </form>
            </div>

            <div id="step-2" class="tab-pane" role="tabpanel" style="overflow:auto;">
                <form action="">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_2">

                    <div class="row mb-3">
                        <div class="col-md-12 mb-3">

                            <div class="input-group wide-tip">
                                <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                    <i class="fa fa-barcode addIcon fa-2x"></i>
                                </div>
                                <input type="text" name="add_item" value="" onclick="set_null();"
                                    id="add_item" class="form-control ui-autocomplete-input input-lg"
                                    placeholder="Please add products to Combo list" autocomplete="on">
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
                    </div>

                    <div class="row mt-5">
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label">Combo Items </label>
                                <div class="controls table-controls" style="max-height: 450px; overflow-y: auto;">
                                    <table id="slTable"
                                        class="table items table-striped table-bordered table-condensed table-hover">
                                        <thead>
                                            {{-- <tr>
                                                <th style="width: 50%">Product (Code - Name)</th>
                                                <th style="width: 100px">Unit&nbsp;Price</th>
                                                <th>Sale Price</th>
                                                <th>Quantity</th>
                                                <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                <th>Action</th>
                                            </tr> --}}
                                            <tr>
                                                {{-- <th style="width: 50%">Product (Code - Name)</th> --}}
                                                {{-- <th style="width: 100px">Unit&nbsp;Price</th> --}}
                                                <th>sku</th>
                                                <th>Product</th>
                                                <th class="text-center">SH Price</th>
                                                <th class="text-center">SH Offer</th>
                                                <th class="text-center">EU Price</th>
                                                <th class="text-center">EU Offer</th>
                                                <th style="width: 80px">Quantity</th>
                                                {{-- <th>Subtotal (<span class="currency">BDT</span>) </th> --}}
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="ui-sortable">
                                            @forelse ($oldProduct as $item)
                                                <tr id="rowId_{{ $item->id }}"
                                                    data-sku="{{ $item->sku }}"
                                                    data-name="{{ $item->name }}"
                                                    data-price="{{ $item->price ?? 0 }}"
                                                    data-offer-price="{{ $item->offer_price ?? 0 }}"
                                                    data-price2="{{ $item->price_2 ?? 0 }}"
                                                    data-offer-price2="{{ $item->offer_price_2 ?? 0 }}">
                                                    <td style="cursor: pointer;" onClick="productDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->sku }}
                                                        <input type="hidden" name="product_id[]" id="checkDuplicate_{{ $item->id }}"
                                                            value="{{ $item->id }}">
                                                    </td>
                                                    <td style="cursor: pointer;" onClick="productDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->name }}
                                                    </td>
                                                    <td class="text-center" style="cursor: pointer;" onClick="productDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->price ?? 0 }}
                                                    </td>
                                                    <td class="text-center" style="cursor: pointer;" onClick="productDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->offer_price ?? 0 }}
                                                    </td>
                                                    <td class="text-center" style="cursor: pointer;" onClick="productDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->price_2 ?? 0 }}
                                                    </td>
                                                    <td class="text-center" style="cursor: pointer;" onClick="productDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->offer_price_2 ?? 0 }}
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control" name="quantity[]"
                                                            id="quantity_{{ $item->id }}" value="{{ $item->offer_quantity }}" min="1"
                                                            oninput="calculateComboTotalPrices()" onchange="calculateComboTotalPrices()">
                                                    </td>
                                                    <td
                                                        style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                                        <i class="fa fa-trash-o"
                                                            style="opacity:0.5; filter:alpha(opacity=50);"
                                                            onClick="removeRow({{ $item->id }})"><i>
                                                    </td>
                                                </tr>

                                            @empty
                                            @endforelse

                                        </tbody>
                                        <tfoot>
                                            <tr style="background-color: #f9f9f9; font-weight: bold;">
                                                <td colspan="2" class="text-right">Total:</td>
                                                <td class="text-center" id="step2_total_sh_price">0</td>
                                                <td class="text-center" id="step2_total_sh_offer">0</td>
                                                <td class="text-center" id="step2_total_eu_price">0</td>
                                                <td class="text-center" id="step2_total_eu_offer">0</td>
                                                <td class="text-center" id="step2_total_qty">0</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div id="step-3" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_3">
                    @forelse ($warehouses as $item)
                        @if ($item->id == 1)
                            <div class="row">
                            @else
                                <div class="row" style="display: none">
                        @endif
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="warehouse_{{ $item->id }}">Warehouse</label>
                                    <select class="form-control" name="warehouse_id[]"
                                        id="warehouse_{{ $item->id }}" required>
                                        <option value="{{ $item->id }}"
                                            {{ $product->warehouse_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }} ({{ $item->type }})
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="quantity_{{ $item->id }}">Quantity</label>
                                    <input class="form-control" type="number" min="1" name="quantity[]"
                                        id="quantity_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['quantity'] ?? 0 }}">
                                    <div class="error-msg" id="quantity_{{ $item->id }}_error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="price_{{ $item->id }}">SH Price</label>
                                    <input class="form-control" type="number" min="1"
                                        value="{{ @$product->productPrices[$loop->index]['price'] ?? 0 }}" name="price[]"
                                        id="price_{{ $item->id }}" readonly
                                        style="background-color: #eee; pointer-events: none;" required>
                                    <div class="error-msg" id="price_{{ $item->id }}_error"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="price_2_{{ $item->id }}">EU Price</label>
                                    <input class="form-control" type="number" min="1"
                                        value="{{ @$product->productPrices[$loop->index]['price_2'] ?? 0 }}"
                                        name="price_2[]" id="price_2_{{ $item->id }}" readonly
                                        style="background-color: #eee; pointer-events: none;" required>
                                    <div class="error-msg" id="price_2_{{ $item->id }}_error"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_price_{{ $item->id }}">SH Offer Price</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="offer_price[]"
                                        value="{{ @$product->productPrices[$loop->index]['offer_price'] ?? 0 }}"
                                        id="offer_price_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_price_2_{{ $item->id }}">EU Offer Price</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="offer_price_2[]"
                                        value="{{ @$product->productPrices[$loop->index]['offer_price_2'] ?? 0 }}"
                                        id="offer_price_2_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_start_date_{{ $item->id }}">Offer Start Date SH</label>
                                    <input class="form-control" type="date" name="offer_start_date[]"
                                        value="{{ @$product->productPrices[$loop->index]['offer_start_date'] }}"
                                        id="offer_start_date_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_start_date_2_{{ $item->id }}">Offer Start Date EU</label>
                                    <input class="form-control" type="date" name="offer_start_date_2[]"
                                        value="{{ @$product->productPrices[$loop->index]['offer_start_date_2'] }}"
                                        id="offer_start_date_2_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_end_date_{{ $item->id }}">Offer End Date SH</label>
                                    <input class="form-control" type="date" name="offer_end_date[]"
                                        value="{{ @$product->productPrices[$loop->index]['offer_end_date'] }}"
                                        id="offer_end_date_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_end_date_2_{{ $item->id }}">Offer End Date EU</label>
                                    <input class="form-control" type="date" name="offer_end_date_2[]"
                                        value="{{ @$product->productPrices[$loop->index]['offer_end_date_2'] }}"
                                        id="offer_end_date_2_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                        </div>
            </div>

        @empty
            @endforelse
            </form>
        </div>


        <div id="step-4" class="tab-pane" role="tabpanel">
            <form action="{{ route('admin.combo-products.update', $product->id) }}" method="POST"
                enctype="multipart/form-data">
                @method('PATCH')
                @csrf
                <input type="hidden" name="step" value="step_4">
                <div class="row">
                    <div class="col-md-6 descripDiv">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="product_created_date">Product Created Date</label>
                                <input class="form-control" type="date" name="product_created_date"
                                    id="product_created_date" value="{{ $product->product_created_date }}">
                                <span id="product_created_date_error"></span>

                                <label for="visibility">Visibility</label>
                                <select class="form-control" name="visibility" id="visibility">
                                    <option value="CatalogSearch"
                                        {{ $product->visibility == 'CatalogSearch' ? 'selected' : '' }}>CatalogSearch
                                    </option>
                                    <option value="Catalog" {{ $product->visibility == 'Catalog' ? 'selected' : '' }}>
                                        Catalog</option>
                                </select>

                            </div>
                            <div class="col-md-6">
                                <label for="product_exp_date">Product Expired Date</label>
                                <input class="form-control" type="date" name="product_exp_date" id="product_exp_date"
                                    value="{{ $product->product_exp_date }}">
                                <span id="product_exp_date_error"></span>

                                <label for="group_display_type">Combo Display Type</label>
                                <select class="form-control" name="group_display_type" id="group_display_type">
                                    <option value="0" {{ $product->group_display_type == '0' ? 'selected' : '' }}>
                                        Single</option>
                                    <option value="1" {{ $product->group_display_type == '1' ? 'selected' : '' }}>
                                        Group</option>
                                </select>

                            </div>
                        </div>

                        <label for="packaging">Packaging</label>
                        <input class="form-control" type="text" name="packaging" id="packaging"
                            value="{{ $product->packaging }}">

                        <label for="manual">Manual</label>
                        <input class="form-control" type="file" accept=".pdf" name="manual" id="manual">
                        @php
                            $currentManual = $product->getFile('manual');
                        @endphp
                        @if ($currentManual)
                            <div class="mt-1">
                                <a href="{{ $currentManual['url'] }}" target="_blank">
                                    <i class="fa fa-file-pdf-o"></i> {{ $currentManual['name'] }}
                                </a>
                                <small> (current manual &mdash; upload a new file above to replace)</small>
                            </div>
                        @endif

                        <label for="meta_title">Meta Title</label>
                        <input class="form-control" type="text" name="meta_title" id="meta_title"
                            value="{{ $product->meta_title }}">
                        <label for="meta_keyword">Meta Keyword</label>
                        <input class="form-control" type="text" name="meta_keyword" id="meta_keyword"
                            value="{{ $product->meta_keyword }}">
                        <label for="meta_description">Meta Description</label>
                        <input class="form-control" type="text" name="meta_description" id="meta_description"
                            value="{{ $product->meta_description }}">

                        <div class="row">
                            <div class="col-md-6">
                                <label><input type="checkbox" name="hide_pos" id="hide_pos"
                                        {{ $product->hide_pos == 'true' ? 'checked' : '' }}> <strong>Hide in POS
                                        Module</strong></label>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label><input type="checkbox" name="hide_shop" id="hide_shop"
                                        {{ $product->hide_shop == 'true' ? 'checked' : '' }}> <strong>Hide in Shop
                                        Module</strong></label>
                            </div>
                        </div>

                        <div class="">
                            <label for="feature_image">Feature Image (leave blank to keep current)</label>
                            <input type="file" class="form-control" name="feature_image"
                                accept=".jpg, .jpeg, .png, .jfif, .gif" id="feature_image" />
                            <span class="error-msg" id="feature_image_error"></span>
                            @php
                                $featureImage = $product->resolveFeatureImage();
                            @endphp
                            <div id="feature-image-preview" class="mt-2" style="{{ $featureImage ? '' : 'display: none;' }}">
                                <img src="{{ $featureImage['url'] ?? '' }}" alt="Feature Image Preview" style="max-width: 150px; max-height: 150px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="image">Gallery Images</label>
                            <input type="file" style="margin-top: 2px" class="form-control" name="image[]"
                                accept=".jpg, .jpeg, .png, .jfif, .gif" id="image" multiple />
                            <span class="error-msg" id="image_error"></span>
                        </div>
                        <div id="files-area">
                            <span id="filesList">
                                <span id="files-names"></span>
                            </span>
                        </div>
                        <div id="old-files-area" class="mt-3">
                            <label>Current Gallery Images (Drag to sort)</label>
                            <div id="old-files-names">
                                @php
                                    $i = 0;
                                @endphp
                                @php $galleryImages = $product->resolveGalleryImages(); @endphp
                                @forelse ($galleryImages as $file)
                                    <span class="pip" id="oldImage_{{ $file['id'] }}">
                                        <a href="{{ $file['url'] }}" data-toggle="lightbox">
                                            <img class="imageThumb" src="{{ $file['url'] }}" alt="{{ $file['name'] }}">
                                        </a><br>
                                        <span class="remove" onclick="deleteOldImage({{ $file['id'] }}, {{ $file['legacy'] ? 'true' : 'false' }})">Delete</span>
                                    </span>
                                    @php $i++; @endphp
                                @empty
                                    <img class="imageThumb" src="{{ asset('admin/assets/images') }}/bg2.png" alt="">
                                @endforelse
                                <input type="hidden" id="total_image" name="total_image" value="{{ $i }}">
                            </div>
                        </div>

                        <div id="step4-selected-products-wrap" class="step4-combo-summary" style="display: none;">
                            <div class="step4-combo-summary-header">
                                <span><i class="fa fa-cubes"></i> Selected Combo Products</span>
                                <span class="badge" style="background:#337ab7;" id="step4_selected_count">0 Items</span>
                            </div>
                            <div class="table-responsive" style="max-height: 240px; overflow-y: auto;">
                                <table class="table table-bordered table-striped table-condensed table-hover">
                                    <thead>
                                        <tr>
                                            <th>SKU</th>
                                            <th>Product</th>
                                            <th class="text-center">SH Price</th>
                                            <th class="text-center">EU Price</th>
                                            <th class="text-center">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody id="step4_selected_products_body">
                                    </tbody>
                                    <tfoot>
                                        <tr style="background-color: #f9f9f9; font-weight: bold;">
                                            <td colspan="2" class="text-right">Total:</td>
                                            <td class="text-center" id="step4_total_sh_price">0</td>
                                            <td class="text-center" id="step4_total_eu_price">0</td>
                                            <td class="text-center" id="step4_total_qty">0</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 descripDiv">
                        <label for="method">Description</label>
                        <x-ai.generate-button field="description" target="description" :subject-id="$product->id" />
                        <textarea name="description" id="description" cols="30" rows="10">{!! $product->description !!}</textarea>
                        <label for="short_description">Short Description</label>
                        <x-ai.generate-button field="short_description" target="short_description" :subject-id="$product->id" />
                        <textarea name="short_description" id="short_description" cols="30" rows="10">{!! $product->short_description !!}</textarea>
                        <label for="specifications">Specifications</label>
                        <x-ai.generate-button field="specifications" target="specifications" :subject-id="$product->id" />
                        <textarea name="specifications" id="specifications" class="form-control skip" rows="5" style="margin-bottom:15px;">{{ html_to_plain_text($product->specifications) }}</textarea>
                        <label for="warning">Warning</label>
                        <x-ai.generate-button field="warning" target="warning" :subject-id="$product->id" />
                        <textarea name="warning" id="warning" cols="30" rows="10">{!! $product->warning !!}</textarea>
                    </div>
                </div>

            </form>
        </div>


    </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
                <div class="modal-body">
                    <span id="details_content"></span>
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <!-- Include SmartWizard JavaScript source -->
    <script src="{{ asset('admin') }}/smart_wizard/jquery.smartWizard.min.js" type="text/javascript"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            // Toolbar extra buttons
            var btnFinish = $('<button></button>').text('Finish')
                .addClass('btn btn-info btn-finish disabled')
                .on('click', function() {
                    //alert('Finish Clicked');
                    // var result = $('#step-4 form').serialize();

                    // if ($('#image').val() == "") {
                    //     $("#image_error").html(
                    //         '<b style="color:red;">Image is required</b><br/>');
                    //     return false;

                    // } else {
                    //     $('#step-4 form').submit();
                    // }
                    $('#step-4 form').submit();

                });

            var btnCancel = $('<button></button>').text('Cancel')
                .addClass('btn btn-danger')
                .on('click', function() {
                    $('#smartwizard').smartWizard("reset");
                });

            // Step show event
            $("#smartwizard #smartwizard2").on("showStep", function(e, anchorObject, stepNumber, stepDirection,
                stepPosition) {

                $("#prev-btn").removeClass('disabled');
                $("#next-btn").removeClass('disabled');
                if (stepPosition === 'first') {
                    $("#prev-btn").addClass('disabled');
                } else if (stepPosition === 'last') {
                    $("#next-btn").addClass('disabled');
                } else {
                    $("#prev-btn").removeClass('disabled');
                    $("#next-btn").removeClass('disabled');
                }
            });

            // Smart Wizard
            $('#smartwizard').smartWizard({
                selected: 0,
                theme: 'arrows',
                // disabledSteps: [1,2],
                transition: {
                    animation: 'slide-bottom', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                },
                toolbarSettings: {
                    toolbarPosition: 'bottom', // both bottom
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });
            $("#prev-btn").on("click", function() {
                // Navigate previous
                $('#smartwizard').smartWizard("prev");
                return true;
            });

            $("#smartwizard").on("leaveStep", function(e, anchorObject, stepNumber, stepDirection) {
                // return confirm("Do you want to leave the step " + stepNumber + "?");

                switch (stepNumber) {
                    case (0):
                        if ($('#name').val() == "") {
                            $("#name_error").html('<b style="color:red;">Name field is required</b><br/>');
                            return false;
                        } else if ($('#sku').val() == "") {
                            $("#sku_error").html('<b style="color:red;">SKU field is required</b><br/>');
                            return false;
                        } else if ($('#slug').val() == "") {
                            $("#slug_error").html('<b style="color:red;">Slug field is required</b><br/>');
                            return false;
                        } else if ($('#product_availability').val() == "") {
                            $("#product_availability_error").html(
                                '<b style="color:red;">Product Availability field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (1):
                        if ($('input[name^="product_id\\[\\]"]').length == 0) {
                            alert("Product Select is required");
                            return false;
                        } else {
                            return true;
                        }
                        break;


                    default:
                }


            });

            $("#next-btn").on("click", function() {
                // Navigate next
                $('#smartwizard').smartWizard("next");
                return true;

            });


            function onFinishCallback() {
                $.ajax({
                    type: 'POST',
                    url: 'index.cfm?action=addClassData&nolayout',
                    data: $('#classEditForm').serialize(),
                    cache: false,
                    success: function() {
                        alert("successful post");
                        /*$("#editPage").jqmHide();*/
                    }
                });
            }

            $("#animation").on("change", function() {
                // Change theme
                var options = {
                    transition: {
                        animation: $(this).val()
                    },
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            $("#theme_selector").on("change", function() {
                // Change theme
                var options = {
                    theme: $(this).val()
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            // Smart Wizard 2nd
            $('#smartwizard2').smartWizard({
                selected: 0,
                theme: 'dots',
                enableURLhash: false,
                transition: {
                    animation: 'slide-horizontal', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                },
                toolbarSettings: {
                    toolbarPosition: 'both', // both bottom
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });

            // Ajax content loading with "stepContent" event
            $("#smartwizard").on("stepContent", function(e, anchorObject, stepIndex, stepDirection) {
                // good way to remove disabled class in btn-finish
                if (stepIndex == 3) {
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $(".btn-finish").addClass('disabled');
                }

                // another way to remove disabled class in btn-finish
                // if (window.location.hash.substr(1) === 'step-3') {
                //     $(".btn-finish").removeClass('disabled');
                // } else {
                //     $(".btn-finish").addClass('disabled');
                // }
                // console.log(stepIndex);
                var result = $('#step-' + stepIndex + ' form').serialize();

                // Ajax call to fetch your content
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.combo-product.receive') }}",
                    data: result,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // alert("successful post");
                        // JSON.stringify(console.log(res));
                        /*$("#editPage").jqmHide();*/
                    }
                });
            });

            // SmartWizard initialize
            $('#smartwizard').smartWizard();

        });
    </script>

    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
    <script>
        $("#category_id").select2();

        let optgroupState = {};

        $("body").on('click', '.select2-container--open .select2-results__group', function() {
            $(this).siblings().toggle();
            let id = $(this).closest('.select2-results__options').attr('id');
            let index = $('.select2-results__group').index(this);
            optgroupState[id][index] = !optgroupState[id][index];
        })

        $('#category_id').on('select2:open', function() {
            $('.select2-dropdown--below').css('opacity', 0);
            setTimeout(() => {
                let groups = $('.select2-container--open .select2-results__group');
                let id = $('.select2-results__options').attr('id');
                if (!optgroupState[id]) {
                    optgroupState[id] = {};
                }
                $.each(groups, (index, v) => {
                    optgroupState[id][index] = optgroupState[id][index] || false;
                    optgroupState[id][index] ? $(v).siblings().show() : $(v).siblings().hide();
                })
                $('.select2-dropdown--below').css('opacity', 1);
            }, 0);
        });
    </script>

    <script>
        $("#name").keyup(function() {
            setTimeout(() => {
                var name = $(this).val();
                Text = name.toLowerCase();
                Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'products',
                        colum_name: 'name',
                        colum_value: name
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // console.log(res);
                        if (res == 0) {
                            $("#slug").val(Text);

                        } else {
                            $("#slug").val(Text);
                            $("#name_error").html('<b style="color:red;">' +
                                'It has already been used!' +
                                '</b><br/>');
                            $("#slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                        }

                    }
                });
            }, 2000);
        });

        $("#slug").keyup(function() {
            setTimeout(() => {
                var name = $(this).val();
                Text = name.toLowerCase();
                Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'products',
                        colum_name: 'slug',
                        colum_value: Text
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        console.log(res);
                        if (res == 0) {
                            $("#slug").val(Text);
                            $("#slug_error").html(' ');
                        } else {
                            $("#slug").val(Text);
                            $("#slug_error").html('<b style="color:red;">' +
                                'It has already been used!' +
                                '</b><br/>');
                        }

                    }
                });
            }, 2000);
        });

        $("#sku").keyup(function() {
            setTimeout(() => {
                var sku = $(this).val();
                sku = sku.replace(/[^a-zA-Z0-9]+/g, '');

                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'products',
                        colum_name: 'sku',
                        colum_value: sku
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // console.log(res);
                        if (res == 0) {
                            $("#sku").val(sku);
                            $("#sku_error").html(' ');
                        } else {

                            $("#sku_error").html('<b style="color:red;">' + sku +
                                '</b> has already been used<br/>');
                        }

                    }
                });
            }, 2000);
        });
    </script>

    <script>
        function getProductList() {
            var keyword = $('#keyword').val();
            // console.log(product_id);
            $.ajax({
                    url: '{{ URL::route('admin.single.products') }}',
                    type: 'GET',
                    data: {
                        keyword: keyword
                    },

                })

                .done(function(data) {

                    $("#single_products").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true,
                paging: false,
                "bPaginate": false,
                order: [
                    [2, 'desc']
                ],
            });


        });
    </script>

    <script>
        const dt = new DataTransfer(); // Permet de manipuler les fichiers de l'input file
        
        function enableSortable() {
            if ($("#files-names").length) {
                $("#files-names").sortable({
                    items: '.file-block',
                    cursor: 'move',
                    opacity: 0.6,
                    update: function(event, ui) {
                        $('#files-names .file-block').each(function(index) {
                            $(this).find('.image-priority').val(index);
                        });
                        
                        let new_dt = new DataTransfer();
                        $('#files-names .file-block').each(function() {
                            let name = $(this).find('.file-delete').data('name');
                            for (let i = 0; i < dt.items.length; i++) {
                                if (name === dt.items[i].getAsFile().name) {
                                    new_dt.items.add(dt.items[i].getAsFile());
                                    break;
                                }
                            }
                        });
                        while (dt.items.length > 0) {
                            dt.items.remove(0);
                        }
                        for (let i = 0; i < new_dt.files.length; i++) {
                            dt.items.add(new_dt.files[i]);
                        }
                        document.getElementById('image').files = dt.files;
                    }
                });
            }

            if ($("#old-files-names").length) {
                $("#old-files-names").sortable({
                    items: '.file-block',
                    cursor: 'move',
                    opacity: 0.6,
                    update: function(event, ui) {
                        $('#old-files-names .file-block').each(function(index) {
                            $(this).find('.old-image-priority').val(index);
                        });
                    }
                });
            }
        }

        if(typeof $.ui === 'undefined' || typeof $.ui.sortable === 'undefined') {
            $.getScript("https://code.jquery.com/ui/1.13.2/jquery-ui.min.js", function() {
                enableSortable();
            });
        } else {
            enableSortable();
        }

        $(document).ready(function() {
            if (window.File && window.FileList && window.FileReader) {
                $("#feature_image").on('change', function(e) {
                    if (this.files && this.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $('#feature-image-preview img').attr('src', e.target.result);
                            $('#feature-image-preview').show();
                        }
                        reader.readAsDataURL(this.files[0]);
                    } else {
                        $('#feature-image-preview').hide();
                    }
                });

                $("#image").on('change', function(e) {
                    var files = e.target.files,
                        filesLength = files.length,
                        image_url = e.target.result;
                    for (var i = 0; i < this.files.length; i++) {
                        let f = files[i]
                        let fileBloc = $('<span/>', {
                                class: 'file-block'
                            }),
                            fileName = $('<span/>', {
                                class: 'name',
                            });
                        var fileReader = new FileReader();
                        fileReader.onload = (function(e) {
                            fileBloc.append(
                                    `<span class="pip" style="cursor: move;">
                                        <img class="imageThumb" src="${e.target.result}" title="${f.name}"/><br/>
                                        <input type="hidden" name="image_priority[]" class="image-priority" value="0">
                                        <span class="remove file-delete" data-name="${f.name}">Remove</span>
                                    </span>`
                                )
                                .append(fileName);
                            $("#filesList > #files-names").append(fileBloc);
                            
                            $('#files-names .file-block').each(function(index) {
                                $(this).find('.image-priority').val(index);
                            });
                        });
                        fileReader.readAsDataURL(f);


                    };
                    // Ajout des fichiers dans l'objet DataTransfer
                    for (let file of this.files) {
                        dt.items.add(file);
                    }
                    // Mise à jour des fichiers de l'input file après ajout
                    this.files = dt.files;

                    // EventListener pour le bouton de suppression créé
                    $('span.file-delete').click(function() {
                        let name = $(this).data('name');
                        // Supprimer l'affichage du nom de fichier
                        $(this).parent().parent().remove();
                        for (let i = 0; i < dt.items.length; i++) {
                            // Correspondance du fichier et du nom
                            if (name === dt.items[i].getAsFile().name) {
                                // Suppression du fichier dans l'objet DataTransfer
                                dt.items.remove(i);
                                break;
                            }
                        }
                        // Mise à jour des fichiers de l'input file après suppression
                        document.getElementById('image').files = dt.files;
                        
                        $('#files-names .file-block').each(function(index) {
                            $(this).find('.image-priority').val(index);
                        });
                    });
                });
            } else {
                alert("Your browser doesn't support to File API")
            }
        });
    </script>

    <script>
        // Delete old Image from database
        function deleteOldImage(imageId, isLegacy = false) {
            var totalImage = $("#total_image").val();
            if (totalImage > 1) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.remove.product.image') }}",
                    // Legacy product_images rows are removed by plain id; S3 files by file_id.
                    data: isLegacy ? { id: imageId } : { file_id: imageId },
                    headers: { 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') },
                    success: function(response) {
                        $("#oldImage_" + imageId).remove();
                        $("#total_image").val(parseInt(totalImage) - 1);
                    }
                });
            }
        }
    </script>







    {{-- add new --}}

    <script>
        $("#add_item").autocomplete({

            minLength: 4,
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
                    var customer_id = $('#customer_id').val();
                    var titems = parseInt($('#titem').val());
                    // console.log(titems);
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_combo_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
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

                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                if (ckdup) {
                                    alert('Alrady add this item');
                                } else {
                                    $('#slTable tbody.ui-sortable').prepend(`<tr id="rowId_${response.product_id}" data-sku="${response.sku}" data-name="${response.name}" data-price="${response.price ?? 0}" data-offer-price="${response.offer_price ?? 0}" data-price2="${response.price_2 ?? 0}" data-offer-price2="${response.offer_price_2 ?? 0}">
                                <td style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.sku} 
                                    <input type="hidden" name="product_id[]" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                </td>
                                <td style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                     ${response.name}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.price ?? 0}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.offer_price ?? 0}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.price_2 ?? 0}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.offer_price_2 ?? 0}
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="quantity[]" id="quantity_${response.product_id}" value="1" min="1" oninput="calculateComboTotalPrices()" onchange="calculateComboTotalPrices()">
                                </td>
                                <td style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                </td>
                            </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                    calculateComboTotalPrices();
                                }
                            }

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
                var titems = parseInt($('#titem').val());
                // console.log(titems);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_combo_product_details') }}',
                    data: {
                        id: product_id,
                        warehouse_id: warehouse_id,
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

                            var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                            if (ckdup) {
                                alert('Alrady add this item');
                            } else {

                                $('#slTable tbody.ui-sortable').prepend(`<tr id="rowId_${response.product_id}" data-sku="${response.sku}" data-name="${response.name}" data-price="${response.price ?? 0}" data-offer-price="${response.offer_price ?? 0}" data-price2="${response.price_2 ?? 0}" data-offer-price2="${response.offer_price_2 ?? 0}">
                                <td style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.sku} 
                                    <input type="hidden" name="product_id[]" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                </td>
                                <td style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                     ${response.name}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.price ?? 0}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.offer_price ?? 0}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.price_2 ?? 0}
                                </td>
                                <td class="text-center" style="cursor: pointer;" onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.offer_price_2 ?? 0}
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="quantity[]" id="quantity_${response.product_id}" value="1" min="1" oninput="calculateComboTotalPrices()" onchange="calculateComboTotalPrices()">
                                </td>
                                <td style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                </td>
                            </tr>`);
                                var ntitems = titems + 1;
                                $('#titems').html(ntitems);
                                $('#titem').val(ntitems);
                                calculateComboTotalPrices();



                            }
                        }

                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function productDetails(productId) {
            $.ajax({
                    url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                    type: 'GET',
                    data: {
                        id: productId
                    },
                })
                .done(function(data) {
                    $("#details_content").html(data.html);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                });
        }

        function calculateComboTotalPrices() {
            var totalPrice = 0;
            var totalOfferPrice = 0;
            var totalPrice2 = 0;
            var totalOfferPrice2 = 0;
            var totalQty = 0;
            var step4RowsHtml = '';
            var itemCount = 0;

            $('#slTable tbody.ui-sortable tr').each(function() {
                var productId = ($(this).attr('id') || '').replace('rowId_', '');
                var sku = $(this).data('sku') || $(this).find('td:eq(0)').text().trim();
                var name = $(this).data('name') || $(this).find('td:eq(1)').text().trim();
                var price = parseFloat($(this).data('price')) || 0;
                var offerPrice = parseFloat($(this).data('offer-price')) || 0;
                var price2 = parseFloat($(this).data('price2')) || 0;
                var offerPrice2 = parseFloat($(this).data('offer-price2')) || 0;
                var qty = parseFloat($(this).find('input[name="quantity[]"]').val()) || 1;

                totalPrice += price * qty;
                totalOfferPrice += offerPrice * qty;
                totalPrice2 += price2 * qty;
                totalOfferPrice2 += offerPrice2 * qty;
                totalQty += qty;
                itemCount++;

                step4RowsHtml += `<tr>
                    <td style="cursor: pointer;" onClick="productDetails(${productId})" data-toggle="modal" data-target="#modalDetails">${sku}</td>
                    <td style="cursor: pointer;" onClick="productDetails(${productId})" data-toggle="modal" data-target="#modalDetails">${name}</td>
                    <td class="text-center">${price}</td>
                    <td class="text-center">${price2}</td>
                    <td class="text-center"><strong>${qty}</strong></td>
                </tr>`;
            });

            $('#step2_total_sh_price').text(totalPrice);
            $('#step2_total_sh_offer').text(totalOfferPrice);
            $('#step2_total_eu_price').text(totalPrice2);
            $('#step2_total_eu_offer').text(totalOfferPrice2);
            $('#step2_total_qty').text(totalQty);

            $('#step4_selected_products_body').html(step4RowsHtml);
            $('#step4_total_sh_price').text(totalPrice);
            $('#step4_total_eu_price').text(totalPrice2);
            $('#step4_total_qty').text(totalQty);
            $('#step4_selected_count').text(itemCount + (itemCount === 1 ? ' Item' : ' Items'));

            if (itemCount > 0) {
                $('#step4-selected-products-wrap').show();
            } else {
                $('#step4-selected-products-wrap').hide();
            }

            $('#price_1').val(totalPrice);
            $('#price_2_1').val(totalPrice2);
        }

        function removeRow(id) {
            // console.log(id);
            // var titems = parseInt(0);
            var row = $(`#rowId_${id}`);
            row.remove();
            calculateComboTotalPrices();

        }

        $(document).ready(function() {
            calculateComboTotalPrices();
        });
    </script>
@endpush

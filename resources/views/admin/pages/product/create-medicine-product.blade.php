@extends('admin.layouts.master')

@section('title')
    Add Medicine Product
@endsection
@push('styles')
    <!-- CSS -->
    <link href="{{ asset('admin') }}/smart_wizard/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* product details scroll style */
        .descripDiv {
            max-height: 600px;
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
            padding: 5px;
            margin: 5px 5px 0 0;
        }

        /* Medicine-specific panel */
        .medicine-panel {
            background: linear-gradient(135deg, #eef9f6 0%, #e7f3fb 100%);
            border: 1px solid #bfe3d8;
            border-left: 4px solid #14a67f;
            border-radius: 6px;
            padding: 15px 18px;
            margin-bottom: 20px;
        }

        .medicine-panel-header {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .medicine-panel-header i {
            font-size: 20px;
            color: #14a67f;
            margin-right: 8px;
        }

        .medicine-panel-header h4 {
            margin: 0;
            color: #0d7a5f;
            font-weight: 600;
        }

        .medicine-panel-help {
            color: #6c8b83;
            font-size: 12px;
            margin: -6px 0 12px 0;
        }

        .cold-chain-switch {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid #d7e8e2;
            border-radius: 4px;
            padding: 10px 12px;
            margin-top: 6px;
        }

        .cold-chain-switch label {
            margin: 0 0 0 10px;
            font-weight: 600;
            color: #333;
            cursor: pointer;
        }

        .cold-chain-switch input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .cold-chain-switch .cold-chain-icon {
            font-size: 18px;
            margin-left: auto;
        }

        .cold-chain-switch .cold-chain-icon.is-required {
            color: #2196c9;
        }

        .cold-chain-switch .cold-chain-icon.is-free {
            color: #e08a1e;
        }
    </style>
    <script src="{{ asset('admin') }}/smart_wizard/jquery.min.js"></script>
@endpush
@section('content')
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-medkit"></i>Add Medicine Product</h2>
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
                    Price & Quantity Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-3">
                    Product Unit Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-4">
                    Product Additional Information
                </a>
            </li>
        </ul>

        <div class="tab-content" style="height: 690px;">
            <div id="step-1" class="tab-pane" role="tabpanel">
                <form action="" id="quickForm">
                    <input type="hidden" name="step" value="step_1">

                    <div class="medicine-panel">
                        <div class="medicine-panel-header">
                            <i class="fa fa-medkit"></i>
                            <h4>Medicine Details</h4>
                        </div>
                        <p class="medicine-panel-help">Generic and Product Form identify this medicine; Cold Chain
                            flags items that require refrigerated storage/transport.</p>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="generic_id">Generic</label>
                                <select class="form-control" name="generic_id" id="generic_id" required>
                                    <option value=""> -----Select Generic----- </option>
                                    @forelse ($generics as $generic)
                                        <option value="{{ $generic->id }}">{{ $generic->name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                                <div class="error-msg" id="generic_id_error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="product_form_id">Product Form</label>
                                <select class="form-control" name="product_form_id" id="product_form_id" required>
                                    <option value=""> -----Select Form----- </option>
                                    @forelse ($productForms as $form)
                                        <option value="{{ $form->id }}">{{ $form->name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                                <div class="error-msg" id="product_form_id_error"></div>
                            </div>
                            <div class="col-md-4">
                                <label>Cold Chain</label>
                                <div class="cold-chain-switch">
                                    <input type="checkbox" name="cold_chain" id="cold_chain" value="1">
                                    <label for="cold_chain" id="cold_chain_label">Cold Chain Free</label>
                                    <i class="fa fa-sun-o cold-chain-icon is-free" id="cold_chain_icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label for="product_type">Product Type</label>
                            <select class="form-control" name="product_type" id="product_type" required>
                                <option value="4">Medicine</option>
                            </select>
                            <label for="name">Product Name </label>
                            <input class="form-control" type="text" name="name" id="name" autocomplete="off"
                                required>
                            <div class="error-msg" id="name_error"></div>

                            <label for="sku">SKU </label>
                            <input class="form-control" type="text" name="sku" id="sku" value="{{ $autoSku ?? '' }}" required>
                            <div class="error-msg" id="sku_error"></div>
                            <input type="text" hidden  value="" id="sku_error2">


                            <label for="slug">Slug </label>
                            <input class="form-control" type="text" name="slug" id="slug" required>
                            <div class="error-msg" id="slug_error"></div>

                            <label for="product_size">Product Size </label>
                            <select class="form-control" name="product_size_id" id="product_size">
                                <option value=""> -----Select One----- </option>
                                @forelse ($sizes as $size)
                                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                                @empty
                                @endforelse
                            </select>

                            <label for="product_color">Product Color</label>
                            <select class="form-control" name="product_color_id" id="product_color">
                                <option value=""> -----Select One----- </option>
                                @forelse ($colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>

                                @empty
                                @endforelse
                            </select>

                            <label for="top_selling">Top Selling</label>
                            <select class="form-control" name="top_selling" id="top_selling" required>
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                            <label for="stock_aleart">Stock aleart</label>
                            <input class="form-control set_null" type="number" min="1" value="5"
                                name="stock_aleart" id="stock_aleart" required>

                            <label for="top_selling">Buy With Points</label>
                            <select class="form-control" name="buy_with_point" id="buy_with_point" required>
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id">Category</label>
                            <select class="form-control" name="category_id[]" multiple="" id="category_id"
                                required="required">

                                @forelse($catgories as $category)
                                    <option value="{{ $category->id }}"> <strong>
                                            {{ Str::upper($category->name) }}</strong></option>

                                    @forelse($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">&#10145; {{ $subcategory->name }}
                                            ({{ $subcategory->parent->name }})
                                        </option>
                                        @forelse($subcategory->subcategories as $subsubcategory)
                                            <option value="{{ $subsubcategory->id }}">&#10145; &#10145;
                                                {{ $subsubcategory->name }} ({{ $subsubcategory->parent->name }})
                                            </option>
                                        @empty
                                        @endforelse
                                    @empty
                                    @endforelse

                                @empty
                                @endforelse
                            </select>
                            <div class="error-msg" id="category_id_error"></div>

                            <label for="brand">Brand</label>
                            <select class="form-control select" name="brand_id" id="brand" required>
                                <option value=""> -----Select Brand----- </option>
                                @forelse ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                                @empty
                                @endforelse
                            </select>
                            <div class="error-msg" id="brand_error"></div>

                            <label for="shipping_type">Shipping Type</label>
                            <select class="form-control" name="shipping_type" id="shipping_type" required>
                                <option value="flat rate">flat rate</option>
                                <option value="free shipping">free shipping</option>
                                <option value="no free shipping">no free shipping</option>
                            </select>
                            <label for="flat_rate_value">Flat Rate Value</label>
                            <input class="form-control" type="number" min="1" name="flat_rate_value"
                                id="flat_rate_value" placeholder="(if shipping type is flat rate)">

                            <label for="product_availability">Product Availability</label>
                            <select class="form-control" name="product_availability_id" id="product_availability"
                                required>
                                @forelse ($product_availability as $iten)
                                    <option value="{{ $iten->id }}">{{ $iten->title }}</option>
                                @empty
                                @endforelse
                            </select>
                            <div class="error-msg" id="product_availability_error"></div>

                            <label for="stock_avilability">Stock Avilability</label>
                            <select class="form-control" name="stock_avilability" id="stock_avilability" required>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>

                            <label for="manufacture_country">Manufacture Country</label>
                            <select class="form-control" name="manufacture_country_id" id="manufacture_country" required>
                                <option value="" class="form-control">Select Country</option>
                                @forelse ($m_countries as $m_country)
                                    <option value="{{ $m_country->id }}">{{ $m_country->name }}</option>
                                @empty
                                @endforelse
                            </select>
                            <div class="error-msg" id="manufacture_country_error"></div>
                            <label for="cost_price">Cost Price </label>
                            <input class="form-control set_null" readonly type="number" value="0" name="cost_price"
                                id="cost_price" />
							<label for="wholesale_price">WholeSale Price </label>
                            <input class="form-control set_null" type="number" value="0" name="wholesale_price"
                                id="wholesale_price" />
                        </div>
                    </div>
                </form>
            </div>

            <div id="step-2" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    <input type="hidden" name="step" value="step_2">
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
                                        <option value="{{ $item->id }}">
                                            {{ $item->name }} ({{ $item->type }})
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="quantity_{{ $item->id }}">Quantity</label>
                                    <input class="form-control" type="number" min="1" name="quantity[]"
                                        id="quantity_{{ $item->id }}" value="0" readonly>
                                    <div class="error-msg" id="quantity_{{ $item->id }}_error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="price_{{ $item->id }}">SH Price</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="price[]" id="price_{{ $item->id }}" required>
                                    <div class="error-msg" id="price_{{ $item->id }}_error"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="price_2_{{ $item->id }}">EU Price</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="price_2[]" id="price_2_{{ $item->id }}" required>
                                    <div class="error-msg" id="price_2_{{ $item->id }}_error"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_price_{{ $item->id }}">SH Offer Price</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="offer_price[]" value="0" id="offer_price_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_price_2_{{ $item->id }}">EU Offer Price</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="offer_price_2[]" value="0" id="offer_price_2_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_start_date_{{ $item->id }}">Offer Start Date SH</label>
                                    <input class="form-control" type="date" name="offer_start_date[]"
                                        value="{{ date('Y-m-d') }}" id="offer_start_date_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_start_date_2_{{ $item->id }}">Offer Start Date EU</label>
                                    <input class="form-control" type="date" name="offer_start_date_2[]"
                                        value="{{ date('Y-m-d') }}" id="offer_start_date_2_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_end_date_{{ $item->id }}">Offer End Date SH</label>
                                    <input class="form-control" type="date" name="offer_end_date[]"
                                        value="{{ date('Y-m-d') }}" id="offer_end_date_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_end_date_2_{{ $item->id }}">Offer End Date EU</label>
                                    <input class="form-control" type="date" name="offer_end_date_2[]"
                                        value="{{ date('Y-m-d') }}" id="offer_end_date_2_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_price_one_{{ $item->id }}">Tier Price One</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="tier_price_one[]" id="tier_price_one_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_one_{{ $item->id }}">Tier Quantity One</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="tier_quantity_one[]" id="tier_quantity_one_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_price_two_{{ $item->id }}">Tier Price Two</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="tier_price_two[]" id="tier_price_two_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_two_{{ $item->id }}">Tier Quantity Two</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="tier_quantity_two[]" id="tier_quantity_two_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_price_three_{{ $item->id }}">Tier Price Three</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="tier_price_three[]" id="tier_price_three_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_three_{{ $item->id }}">Tier Quantity Three</label>
                                    <input class="form-control set_null" type="number" min="1" value="0"
                                        name="tier_quantity_three[]" id="tier_quantity_three_{{ $item->id }}">
                                    <div class="error-msg" id=""></div>
                                </div>
                            </div>
                            <div class="row"></div>
                        </div>
            </div>
        @empty
            @endforelse
            </form>
        </div>

        <div id="step-3" class="tab-pane" role="tabpanel">
            <form action="" enctype="multipart/form-data">
                <input type="hidden" name="step" value="step_3">
                <div class="row">
                    <div class="col-md-6">
                        <label for="unit">Product Unit</label>
                        <select class="form-control" name="product_unit_id" id="unit" required>

                            @forelse ($product_units as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @empty
                                <option value="">Data Not Found!</option>
                            @endforelse
                        </select>
                        <span class="error-msg" id="unit_error"></span>

                        <label for="pack_label">Package Label</label>
                        <input class="form-control" type="text" name="pack_label" id="pack_label"
                            placeholder="e.g. Strip of 10 Tablet">
                        <small class="text-muted">Leave blank to generate it from unit, pack size and form.</small>

                        <label for="pack_size">Pack Size (base units per pack/strip)</label>
                        <input class="form-control" type="number" min="1" name="pack_size" id="pack_size"
                            placeholder="e.g. 10">
                        <small class="text-muted" id="pack_size_preview"></small>

                        <label for="box_size">Box Size (packs/strips per box; base units if no pack)</label>
                        <input class="form-control" type="number" min="1" name="box_size" id="box_size"
                            placeholder="e.g. 100">

                        <label for="strength">Strength</label>
                        <input class="form-control" type="text" name="strength" id="strength">

                        <div class="cold-chain-switch" style="margin-top:12px;">
                            <input type="checkbox" name="age_restriction_enabled" id="age_restriction_enabled" value="1">
                            <label for="age_restriction_enabled">Age Restriction Enabled</label>
                        </div>

                        <div class="cold-chain-switch" style="margin-top:12px;">
                            <input type="checkbox" name="preorder_enabled" id="preorder_enabled" value="1">
                            <label for="preorder_enabled">Preorder Enabled</label>
                        </div>

                        <label for="length">length</label>
                        <input class="form-control" type="text" name="length" id="length">
                        <label for="width">Width</label>
                        <input class="form-control" type="text" name="width" id="width">
                        <label for="height">Height</label>
                        <input class="form-control" type="text" name="height" id="height">
                    </div>
                    <div class="col-md-6">

                        <label for="tax_rate">Tax Rate </label>
                        <input class="form-control" type="number" min="1" name="tax_rate" id="tax_rate">
                        <label for="featured">Featured</label>
                        <input class="form-control" type="text" name="featured" id="featured">
                        <label for="hsn_code">HSN Code</label>
                        <input class="form-control" type="text" name="hsn_code" id="hsn_code">

                    </div>
                </div>
            </form>
        </div>

        <div id="step-4" class="tab-pane" role="tabpanel">
            <form action="{{ route('admin.medicine-products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="step" value="step_4">
                <div class="row">
                    <div class="col-md-6 descripDiv" style="height: 590px; overflow-y:auto;">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="product_created_date">Product Created Date</label>
                                <input class="form-control" type="date" name="product_created_date"
                                    id="product_created_date">
                                <span class="error-msg" id="product_created_date_error"></span>

                                <label for="visibility">Visibility</label>
                                <select class="form-control" name="visibility" id="visibility">
                                    <option value="CatalogSearch">CatalogSearch</option>
                                    <option value="Catalog">Catalog</option>
                                </select>

                            </div>
                            <div class="col-md-6">
                                <label for="product_exp_date">Product Expired Date</label>
                                <input class="form-control" type="date" name="product_exp_date"
                                    id="product_exp_date">
                                <span class="error-msg" id="product_exp_date_error"></span>

                                <label for="group_display_type">Group Display Type</label>
                                <select class="form-control" name="group_display_type" id="group_display_type">
                                    <option value="0">Single</option>
                                    <option value="1">Group</option>
                                </select>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="mfr_part_number">MFR Part Number</label>
                                <input class="form-control" type="text" name="mfr_part_number" id="mfr_part_number">
                            </div>
                            <div class="col-md-6">
                                <label for="packaging">Packaging</label>
                                <input class="form-control" type="text" name="packaging" id="packaging">
                            </div>
                        </div>

                        <label for="manual">Manual</label>
                        <input class="form-control" type="file" accept=".pdf" name="manual" id="manual">

                        <label for="meta_title">Meta Title</label>
                        <input class="form-control" type="text" name="meta_title" id="meta_title">
                        <label for="meta_keyword">Meta Keyword</label>
                        <input class="form-control" type="text" name="meta_keyword" id="meta_keyword">
                        <label for="meta_description">Meta Description</label>
                        <input class="form-control" type="text" name="meta_description" id="meta_description">
                        <div class="row">
                            <div class="col-md-6">

                                <label><input type="checkbox" name="hide_pos" id="hide_pos"> <strong>Hide in POS
                                        Module</strong></label>
                            </div>
                            <div class="col-md-6">
                                <label><input type="checkbox" name="hide_shop" id="hide_shop"> <strong>Hide in Shop
                                        Module</strong></label>
                            </div>
                        </div>

                        <div class="">
                            <label for="feature_image">Feature Image</label>
                            <input type="file" class="form-control" name="feature_image"
                                accept=".jpg, .jpeg, .png, .jfif, .gif" id="feature_image" required />
                            <span class="error-msg" id="feature_image_error"></span>
                            <div id="feature-image-preview" class="mt-2" style="display: none;">
                                <img src="" alt="Feature Image Preview" style="max-width: 150px; max-height: 150px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="image">Gallery Images</label>
                            <input type="file" class="form-control" name="image[]"
                                accept=".jpg, .jpeg, .png, .jfif, .gif" id="image" multiple />
                            <span class="error-msg" id="image_error"></span>
                        </div>
                        <div id="files-area">
                            <span id="filesList">
                                <span id="files-names"></span>
                            </span>
                        </div>

                    </div>
                    <div class="col-md-6 descripDiv">
                        <label for="method">Description</label>
                        <x-ai.generate-button field="description" target="description" />
                        <textarea name="description" id="description" data-convert-divs="false" cols="30" rows="10"></textarea>
                        <label for="short_description">Short Description</label>
                        <x-ai.generate-button field="short_description" target="short_description" />
                        <textarea name="short_description" id="short_description" cols="30" rows="10"></textarea>
                        <label for="specifications">Specifications</label>
                        <x-ai.generate-button field="specifications" target="specifications" />
                        <textarea name="specifications" id="specifications" class="form-control skip" rows="5" style="margin-bottom:15px;"></textarea>
                        <label for="warning">Warning</label>
                        <x-ai.generate-button field="warning" target="warning" />
                        <textarea name="warning" id="warning" cols="30" rows="10"></textarea>
                    </div>
                </div>

            </form>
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
                    let isValid = true;
                    if ($('#feature_image').val() == "") {
                        $("#feature_image_error").html(
                            '<b style="color:red;">Feature Image is required</b><br/>');
                        isValid = false;
                    } else {
                        $("#feature_image_error").html('');
                    }

                    if (isValid) {
                        $('#step-4 form').submit();
                    } else {
                        return false;
                    }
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
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $("#prev-btn").removeClass('disabled');
                    $("#next-btn").removeClass('disabled');
                }
            });

            // Smart Wizard
            $('#smartwizard').smartWizard({
                selected: 0,
                theme: 'arrows',
                transition: {
                    animation: 'slide-bottom',
                },
                toolbarSettings: {
                    toolbarPosition: 'bottom',
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });
            $("#prev-btn").on("click", function() {
                $('#smartwizard').smartWizard("prev");
                return true;
            });

            $("#smartwizard").on("leaveStep", function(e, anchorObject, stepNumber, stepDirection) {
                switch (stepNumber) {
                    case (0):
                        if ($('#generic_id').val() == "") {
                            $("#generic_id_error").html('<b style="color:red;">Generic field is required</b><br/>');
                            return false;
                        } else if ($('#product_form_id').val() == "") {
                            $("#product_form_id_error").html('<b style="color:red;">Product Form field is required</b><br/>');
                            return false;
                        } else if ($('#name').val() == "") {
                            $("#name_error").html('<b style="color:red;">Name field is required</b><br/>');
                            return false;
                        } else if ($('#sku').val() == "") {
                            $("#sku_error").html('<b style="color:red;">SKU field is required</b><br/>');
                            return false;
                        } else if ($('#sku_error2').val() == "500") {
                            return false;
                        } else if ($('#slug').val() == "") {
                            $("#slug_error").html('<b style="color:red;">Slug field is required</b><br/>');
                            return false;

                        } else if ($('#brand').val() == "") {
                            $("#brand_error").html(
                                '<b style="color:red;">Brand field is required</b><br/>');
                            return false;
                        } else if ($('#product_availability').val() == "") {
                            $("#product_availability_error").html(
                                '<b style="color:red;">Product Availability field is required</b><br/>');
                            return false;
                        } else if ($('#manufacture_country').val() == "") {
                            $("#manufacture_country_error").html(
                                '<b style="color:red;">Manufacture Country field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (1):
                        if ($('#quantity_1').val() == "") {
                            $("#quantity_1_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_1').val() == "") {
                            $("#price_1_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#quantity_2').val() == "") {
                            $("#quantity_2_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_2').val() == "") {
                            $("#price_2_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#quantity_3').val() == "") {
                            $("#quantity_3_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_3').val() == "") {
                            $("#price_3_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#quantity_4').val() == "") {
                            $("#quantity_4_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_4').val() == "") {
                            $("#price_4_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (2):
                        if ($('#unit').val() == "") {
                            $("#unit_error").html('<b style="color:red;">Unit field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;
                    default:
                }


            });

            $("#next-btn").on("click", function() {
                $('#smartwizard').smartWizard("next");
                return true;
            });

            $("#animation").on("change", function() {
                var options = {
                    transition: {
                        animation: $(this).val()
                    },
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            $("#theme_selector").on("change", function() {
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
                    animation: 'slide-horizontal',
                },
                toolbarSettings: {
                    toolbarPosition: 'both',
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });
            // Ajax content loading with "stepContent" event
            $("#smartwizard").on("stepContent", function(e, anchorObject, stepIndex, stepDirection) {
                if (stepIndex == 3) {
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $(".btn-finish").addClass('disabled');
                }

                var result = $('#step-' + stepIndex + ' form').serialize();
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.medicine-product.receive') }}",
                    data: result,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        JSON.stringify(console.log(res));
                    }
                });
            });
            // SmartWizard initialize
            $('#smartwizard').smartWizard();

        });
    </script>

    <script>
        // Make every dropdown in this form searchable.
        // #category_id gets its own optgroup-aware init below; ".select" (e.g. #brand)
        // is already select2-initialized globally by core.js - re-initializing it here
        // corrupts the widget (breaks its internal query handler), so it's excluded too.
        $('select').not('#category_id, .select').select2();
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
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);
                        $("#name_error").html(' ');
                        cheakSlug()

                    } else {
                        $("#name_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                        $("#slug").val(Text + '-' + Math.floor(Math.random() * 9) + 1);
                        cheakSlug()
                    }
                }
            });
        });
        $("#slug").keyup(function() {

            cheakSlug()

        });

        function cheakSlug() {
            var name = $("#slug").val();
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
                        $("#slug_error").html('');
                    } else {
                        $("#slug").val(Text);
                        $("#slug_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');

                    }
                }
            });

        }

        $("#sku").keyup(function() {
            setTimeout(() => {
                var sku = $(this).val();
                sku = sku.replace(/[^a-zA-Z0-9-]+/g, '');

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
                        if (res == 0) {
                            $("#sku_error").html(' ');
                            $("#sku_error2").val('');
                        } else {
                            $("#sku_error").html('<b style="color:red;">' + sku +
                                '</b> has already been used<br/>');
                                $("#sku_error2").val('500');
                        }
                    }
                });
            }, 1000);

        });
    </script>

    <script>
        const dt = new DataTransfer();
        $(document).ready(function() {
            function enableSortable() {
                if ($("#files-names").length) {
                    $("#files-names").sortable({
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
            }

            if(typeof $.ui === 'undefined' || typeof $.ui.sortable === 'undefined') {
                $.getScript("https://code.jquery.com/ui/1.13.2/jquery-ui.min.js", function() {
                    enableSortable();
                });
            } else {
                enableSortable();
            }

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
                    for (let file of this.files) {
                        dt.items.add(file);
                    }
                    this.files = dt.files;

                    $('.file-delete').off('click').on('click', function() {
                        let name = $(this).data('name');
                        $(this).closest('.file-block').remove();
                        for (let i = 0; i < dt.items.length; i++) {
                            if (name === dt.items[i].getAsFile().name) {
                                dt.items.remove(i);
                                break;
                            }
                        }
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
        function updateColdChainIndicator() {
            var required = $('#cold_chain').is(':checked');
            $('#cold_chain_label').text(required ? 'Requires Cold Chain' : 'Cold Chain Free');
            $('#cold_chain_icon')
                .toggleClass('fa-tint', required)
                .toggleClass('fa-sun-o', !required)
                .toggleClass('is-required', required)
                .toggleClass('is-free', !required);
        }
        $('#cold_chain').on('change', updateColdChainIndicator);
        updateColdChainIndicator();

        function updatePackSizePreview() {
            var unitName = $('#unit option:selected').text().trim();
            var canEditPackSize = ['pieces', 'vial', 'sachet'].indexOf(unitName.toLowerCase()) !== -1;
            $('#pack_size').prop('readonly', !canEditPackSize);
            if (!canEditPackSize) $('#pack_size').val(1);

            var manualLabel = $.trim($('#pack_label').val() || '');
            if (manualLabel) {
                $('#pack_size_preview').text('= ' + manualLabel);
                return;
            }

            var formName = $('#product_form_id option:selected').text().trim();
            var packSize = $('#pack_size').val();

            if (!unitName || !formName || !packSize || unitName === 'Data Not Found!' || formName === '-----Select Form-----') {
                $('#pack_size_preview').text('');
                return;
            }

            $('#pack_size_preview').text('= ' + unitName + ' of ' + packSize + ' ' + formName);
        }
        $('#unit, #pack_label, #pack_size, #product_form_id').on('change keyup', updatePackSizePreview);
        updatePackSizePreview();
    </script>
@endpush

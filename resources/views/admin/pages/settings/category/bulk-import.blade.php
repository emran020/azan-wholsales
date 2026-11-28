@extends('admin.layouts.master')

@section('title')
    Bulk Category Import
@endsection

@push('styles')
    <style>
        .bulk-filter-card {
            margin-bottom: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 15px 15px 10px;
        }

        .bulk-filter-card label {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 4px;
            display: block;
        }

        .bulk-filter-card .form-group-compact {
            margin-bottom: 10px;
        }

        .bulk-filter-card .select2-container {
            width: 100% !important;
        }

        .bulk-filter-card .select2-container .select2-choice {
            height: 34px;
            line-height: 32px;
            border-color: #cbd5e1;
        }

        .bulk-filter-card .select2-container .select2-choice .select2-arrow b {
            background-position: 0 3px;
        }

        .bulk-filter-card .select2-container-multi.form-control,
        .bulk-filter-card .select2-container-multi {
            display: block !important;
            width: 100% !important;
            height: auto !important;
            min-height: 34px;
            padding: 0 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px;
            background: #fff !important;
            box-shadow: none !important;
        }

        .bulk-filter-card .select2-container-multi .select2-choices {
            height: auto !important;
            min-height: 32px;
            max-height: 88px;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding: 3px 5px !important;
            margin: 0 !important;
            border: none !important;
            background: transparent !important;
            background-image: none !important;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .bulk-filter-card .select2-container-multi .select2-choices .select2-search-choice {
            float: none !important;
            margin: 0 !important;
            padding: 2px 7px 2px 19px !important;
            border-radius: 4px !important;
            background: #eef2ff !important;
            border: 1px solid #c3dafe !important;
            color: #3730a3 !important;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.4;
            max-width: 100%;
            white-space: normal;
            word-break: break-word;
            position: relative;
        }

        .bulk-filter-card .select2-container-multi .select2-choices .select2-search-choice-close {
            top: 3px !important;
            left: 4px !important;
        }

        .bulk-filter-card .select2-container-multi .select2-choices .select2-search-field {
            float: none !important;
            margin: 0 !important;
            flex: 1 1 90px;
            min-width: 80px;
        }

        .bulk-filter-card .select2-container-multi .select2-choices .select2-search-field input {
            margin: 0 !important;
            padding: 2px 4px !important;
            height: 24px !important;
            width: 100% !important;
            box-sizing: border-box;
        }

        .bulk-filter-advanced {
            margin-top: 8px;
            padding-top: 12px;
            border-top: 1px dashed #cbd5e1;
        }

        .bulk-filter-actions {
            margin-top: 6px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .bulk-filter-badge-count {
            display: inline-block;
            min-width: 18px;
            padding: 1px 6px;
            font-size: 11px;
            font-weight: 700;
            line-height: 15px;
            color: #fff;
            background-color: #3182ce;
            border-radius: 10px;
            margin-left: 4px;
        }

        .bulk-cat-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .bulk-cat-badge {
            background: #eef2ff;
            color: #434190;
            border: 1px solid #c3dafe;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 12px;
            display: inline-block;
        }

        .bulk-type-badge {
            font-size: 10px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 10px;
            display: inline-block;
            margin-top: 3px;
        }

        .bulk-type-single { background: #edf2f7; color: #2d3748; }
        .bulk-type-group { background: #e9d8fd; color: #553c9a; }
        .bulk-type-combo { background: #fefcbf; color: #975a16; }
        .bulk-type-medicine { background: #e6fffa; color: #234e52; }

        .bulk-stock-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .bulk-stock-in { background: #c6f6d5; color: #22543d; }
        .bulk-stock-low { background: #feebc8; color: #9c4221; }
        .bulk-stock-out { background: #fed7d7; color: #9b2c2c; }

        .bulk-pagination-bar {
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .bulk-selection-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            padding: 8px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }

        .bulk-selection-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e6fffa;
            color: #234e52;
            border: 1px solid #81e6d9;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .bulk-select-all-banner {
            margin-bottom: 10px;
            background: #ebf8ff;
            border: 1px solid #bee3f8;
            color: #2b6cb0;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 12px;
            text-align: center;
        }

        .bulk-checkbox-col {
            width: 38px;
            text-align: center;
            vertical-align: middle !important;
        }

        .bulk-checkbox-col input[type="checkbox"] {
            width: 15px;
            height: 15px;
            cursor: pointer;
            margin: 0;
            vertical-align: middle;
        }

        table.table tbody tr.bulk-row-selected > td {
            background-color: #ebf8ff !important;
        }

        .bulk-assign-card {
            margin-bottom: 12px;
            background: #f0f7ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 12px 15px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .bulk-assign-card.is-remove-mode {
            background: #fff5f5;
            border-color: #feb2b2;
        }

        .bulk-assign-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dbeafe;
        }

        .bulk-assign-card.is-remove-mode .bulk-assign-card-header {
            border-bottom-color: #fed7d7;
        }

        .bulk-assign-card label {
            font-size: 12px;
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 4px;
            display: block;
        }

        .bulk-assign-card.is-remove-mode label {
            color: #9b2c2c;
        }

        .bulk-assign-card.is-remove-mode .select2-container-multi.form-control,
        .bulk-assign-card.is-remove-mode .select2-container-multi {
            border-color: #fc8181 !important;
        }

        .bulk-assign-card .select2-container-multi.form-control,
        .bulk-assign-card .select2-container-multi {
            display: block !important;
            width: 100% !important;
            height: auto !important;
            min-height: 36px;
            padding: 0 !important;
            border: 1px solid #93c5fd !important;
            border-radius: 4px;
            background: #fff !important;
            box-shadow: none !important;
        }

        .bulk-assign-card .select2-container-multi .select2-choices {
            height: auto !important;
            min-height: 34px;
            max-height: 110px;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding: 4px 6px !important;
            margin: 0 !important;
            border: none !important;
            background: transparent !important;
            background-image: none !important;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .bulk-assign-card .select2-container-multi .select2-choices .select2-search-choice {
            float: none !important;
            margin: 0 !important;
            padding: 3px 8px 3px 20px !important;
            border-radius: 4px !important;
            background: #eef2ff !important;
            border: 1px solid #c3dafe !important;
            color: #3730a3 !important;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
            max-width: 100%;
            white-space: normal;
            word-break: break-word;
            position: relative;
        }

        .bulk-assign-card .select2-container-multi .select2-choices .select2-search-choice-close {
            top: 4px !important;
            left: 5px !important;
        }

        .bulk-assign-card .select2-container-multi .select2-choices .select2-search-field {
            float: none !important;
            margin: 0 !important;
            flex: 1 1 120px;
            min-width: 100px;
        }

        .bulk-assign-card .select2-container-multi .select2-choices .select2-search-field input {
            margin: 0 !important;
            padding: 3px 4px !important;
            height: 24px !important;
            width: 100% !important;
            box-sizing: border-box;
        }

        .bulk-assign-mode-hint {
            font-size: 11px;
            color: #475569;
            margin-top: 4px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="#">Settings</a></li>
                <li><a href="{{ route('admin.categories.index') }}">Categories</a></li>
                <li class="active">Bulk Category Import</li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-upload"></i>Bulk Category Import
                @if (!empty($filters['warehouse_id']))
                    @php
                        $selectedWarehouse = $filterOptions['warehouses']->firstWhere('id', (int) $filters['warehouse_id']);
                    @endphp
                    @if ($selectedWarehouse)
                        ({{ $selectedWarehouse->name }})
                    @endif
                @endif
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="tip" title="All Categories">
                            <i class="icon fa fa-folder-open"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">
                        Filter products by category, brand, name, SKU, price, stock, and additional attributes to prepare bulk category operations.
                    </p>
                    @include('admin.alert_message')

                    {{-- Product Filter Form --}}
                    <div class="well well-sm bulk-filter-card">
                        <form id="bulk-product-filter-form" action="{{ route('admin.category.bulk_import') }}" method="GET">
                            {{-- Primary Filter Row 1 --}}
                            <div class="row">
                                <div class="col-sm-6 col-md-3 form-group-compact">
                                    <label for="filter_keyword">Search (Name / SKU / Barcode / Slug)</label>
                                    <input type="text"
                                           name="keyword"
                                           id="filter_keyword"
                                           class="form-control"
                                           placeholder="Name, SKU, barcode, slug or ID..."
                                           value="{{ $filters['keyword'] ?? '' }}"
                                           autocomplete="off">
                                </div>

                                @php
                                    $selectedFilterCategories = array_map(
                                        'strval',
                                        is_array($filters['category_id'] ?? null)
                                            ? $filters['category_id']
                                            : (($filters['category_id'] ?? '') !== '' ? [$filters['category_id']] : [])
                                    );
                                    $selectedAllCategories = array_map(
                                        'strval',
                                        is_array($filters['category_all_ids'] ?? null)
                                            ? $filters['category_all_ids']
                                            : (($filters['category_all_ids'] ?? '') !== '' ? [$filters['category_all_ids']] : [])
                                    );
                                @endphp
                                <div class="col-sm-6 col-md-3 form-group-compact">
                                    <label for="filter_category_id">Categories (Match Any / OR)</label>
                                    <select name="category_id[]"
                                            id="filter_category_id"
                                            class="form-control skip js-bulk-filter-categories"
                                            multiple="multiple"
                                            data-placeholder="Any selected category...">
                                        <option value="uncategorized" {{ in_array('uncategorized', $selectedFilterCategories, true) ? 'selected' : '' }}>
                                            Uncategorized (No Category)
                                        </option>
                                        <option value="categorized" {{ in_array('categorized', $selectedFilterCategories, true) ? 'selected' : '' }}>
                                            Categorized (Has Category)
                                        </option>
                                        @foreach ($filterOptions['categories'] as $catOption)
                                            <option value="{{ $catOption['id'] }}"
                                                    {{ in_array((string) $catOption['id'], $selectedFilterCategories, true) ? 'selected' : '' }}>
                                                {{ $catOption['label'] }} {{ $catOption['site_tag'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-3 form-group-compact">
                                    <label for="filter_category_all_ids">Categories (Match All / AND)</label>
                                    <select name="category_all_ids[]"
                                            id="filter_category_all_ids"
                                            class="form-control skip js-bulk-filter-categories-all"
                                            multiple="multiple"
                                            data-placeholder="Must have ALL selected (e.g. A & B)...">
                                        @foreach ($filterOptions['categories'] as $catOption)
                                            <option value="{{ $catOption['id'] }}"
                                                    {{ in_array((string) $catOption['id'], $selectedAllCategories, true) ? 'selected' : '' }}>
                                                {{ $catOption['label'] }} {{ $catOption['site_tag'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-3 form-group-compact">
                                    <label for="filter_brand_id">Brand</label>
                                    <select name="brand_id" id="filter_brand_id" class="form-control skip js-bulk-select2">
                                        <option value="">All Brands</option>
                                        <option value="none" {{ ($filters['brand_id'] ?? '') === 'none' ? 'selected' : '' }}>
                                            No Brand
                                        </option>
                                        @foreach ($filterOptions['brands'] as $brand)
                                            <option value="{{ $brand->id }}"
                                                    {{ (string) ($filters['brand_id'] ?? '') === (string) $brand->id ? 'selected' : '' }}>
                                                {{ $brand->brand_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Primary Filter Row 2 --}}
                            <div class="row">
                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_product_type">Product Type</label>
                                    <select name="product_type" id="filter_product_type" class="form-control">
                                        <option value="all" {{ ($filters['product_type'] ?? '1') === 'all' ? 'selected' : '' }}>All Types</option>
                                        @foreach ($filterOptions['product_types'] as $typeValue => $typeLabel)
                                            <option value="{{ $typeValue }}"
                                                    {{ (string) ($filters['product_type'] ?? '1') === (string) $typeValue ? 'selected' : '' }}>
                                                {{ $typeLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_stock_status">Stock Status</label>
                                    <select name="stock_status" id="filter_stock_status" class="form-control">
                                        <option value="">All Stock</option>
                                        <option value="in_stock" {{ ($filters['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' }}>
                                            In Stock (&gt; 0)
                                        </option>
                                        <option value="low_stock" {{ ($filters['stock_status'] ?? '') === 'low_stock' ? 'selected' : '' }}>
                                            Low Stock
                                        </option>
                                        <option value="out_of_stock" {{ ($filters['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' }}>
                                            Out of Stock (0)
                                        </option>
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_price_min">Price Min</label>
                                    <input type="number"
                                           step="any"
                                           min="0"
                                           name="price_min"
                                           id="filter_price_min"
                                           class="form-control"
                                           placeholder="Min price"
                                           value="{{ $filters['price_min'] ?? '' }}">
                                </div>

                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_price_max">Price Max</label>
                                    <input type="number"
                                           step="any"
                                           min="0"
                                           name="price_max"
                                           id="filter_price_max"
                                           class="form-control"
                                           placeholder="Max price"
                                           value="{{ $filters['price_max'] ?? '' }}">
                                </div>

                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_status">Status (SaversPharma)</label>
                                    <select name="status" id="filter_status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>Unpublish</option>
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_status_2">Status (Eurasia)</label>
                                    <select name="status_2" id="filter_status_2" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ ($filters['status_2'] ?? '') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ ($filters['status_2'] ?? '') === '0' ? 'selected' : '' }}>Unpublish</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Primary Filter Row 3 (Sort & Per Page) --}}
                            <div class="row">
                                <div class="col-sm-6 col-md-3 form-group-compact">
                                    <label for="filter_sort">Sort By</label>
                                    <select name="sort" id="filter_sort" class="form-control">
                                        <option value="id_desc" {{ ($filters['sort'] ?? 'id_desc') === 'id_desc' ? 'selected' : '' }}>Latest First</option>
                                        <option value="id_asc" {{ ($filters['sort'] ?? '') === 'id_asc' ? 'selected' : '' }}>Oldest First</option>
                                        <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>Price: Low to High (ASC)</option>
                                        <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>Price: High to Low (DESC)</option>
                                        <option value="stock_desc" {{ ($filters['sort'] ?? '') === 'stock_desc' ? 'selected' : '' }}>Stock: High to Low (DESC)</option>
                                        <option value="stock_asc" {{ ($filters['sort'] ?? '') === 'stock_asc' ? 'selected' : '' }}>Stock: Low to High (ASC)</option>
                                        <option value="cost_asc" {{ ($filters['sort'] ?? '') === 'cost_asc' ? 'selected' : '' }}>Cost Price: Low to High</option>
                                        <option value="cost_desc" {{ ($filters['sort'] ?? '') === 'cost_desc' ? 'selected' : '' }}>Cost Price: High to Low</option>
                                        <option value="name_asc" {{ ($filters['sort'] ?? '') === 'name_asc' ? 'selected' : '' }}>Name (A–Z)</option>
                                        <option value="name_desc" {{ ($filters['sort'] ?? '') === 'name_desc' ? 'selected' : '' }}>Name (Z–A)</option>
                                        <option value="sku_asc" {{ ($filters['sort'] ?? '') === 'sku_asc' ? 'selected' : '' }}>SKU (A–Z)</option>
                                        <option value="sku_desc" {{ ($filters['sort'] ?? '') === 'sku_desc' ? 'selected' : '' }}>SKU (Z–A)</option>
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-2 form-group-compact">
                                    <label for="filter_per_page">Per Page</label>
                                    <select name="per_page" id="filter_per_page" class="form-control">
                                        @foreach ([25, 50, 100, 200] as $size)
                                            <option value="{{ $size }}" {{ (int) $perPage === $size ? 'selected' : '' }}>
                                                {{ $size }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Collapsible More Filters --}}
                            <div id="bulk-advanced-filters"
                                 class="bulk-filter-advanced"
                                 style="{{ $advancedFilterCount > 0 ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-6 col-md-2 form-group-compact">
                                        <label for="filter_warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" id="filter_warehouse_id" class="form-control">
                                            <option value="">All Warehouses</option>
                                            @foreach ($filterOptions['warehouses'] as $warehouse)
                                                <option value="{{ $warehouse->id }}"
                                                        {{ (string) ($filters['warehouse_id'] ?? '') === (string) $warehouse->id ? 'selected' : '' }}>
                                                    {{ $warehouse->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-sm-6 col-md-2 form-group-compact">
                                        <label for="filter_stock_min">Stock Min</label>
                                        <input type="number"
                                               step="1"
                                               min="0"
                                               name="stock_min"
                                               id="filter_stock_min"
                                               class="form-control"
                                               placeholder="Min qty"
                                               value="{{ $filters['stock_min'] ?? '' }}">
                                    </div>

                                    <div class="col-sm-6 col-md-2 form-group-compact">
                                        <label for="filter_stock_max">Stock Max</label>
                                        <input type="number"
                                               step="1"
                                               min="0"
                                               name="stock_max"
                                               id="filter_stock_max"
                                               class="form-control"
                                               placeholder="Max qty"
                                               value="{{ $filters['stock_max'] ?? '' }}">
                                    </div>

                                    <div class="col-sm-6 col-md-3 form-group-compact">
                                        <label for="filter_generic_id">Generic</label>
                                        <select name="generic_id" id="filter_generic_id" class="form-control skip js-bulk-select2">
                                            <option value="">All Generics</option>
                                            @foreach ($filterOptions['generics'] as $generic)
                                                <option value="{{ $generic->id }}"
                                                        {{ (string) ($filters['generic_id'] ?? '') === (string) $generic->id ? 'selected' : '' }}>
                                                    {{ $generic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-sm-6 col-md-3 form-group-compact">
                                        <label for="filter_product_form_id">Product Form</label>
                                        <select name="product_form_id" id="filter_product_form_id" class="form-control skip js-bulk-select2">
                                            <option value="">All Forms</option>
                                            @foreach ($filterOptions['product_forms'] as $form)
                                                <option value="{{ $form->id }}"
                                                        {{ (string) ($filters['product_form_id'] ?? '') === (string) $form->id ? 'selected' : '' }}>
                                                    {{ $form->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6 col-md-2 form-group-compact">
                                        <label for="filter_has_offer">Offer / Discount</label>
                                        <select name="has_offer" id="filter_has_offer" class="form-control">
                                            <option value="">All</option>
                                            <option value="1" {{ ($filters['has_offer'] ?? '') === '1' ? 'selected' : '' }}>Has Active Offer</option>
                                            <option value="0" {{ ($filters['has_offer'] ?? '') === '0' ? 'selected' : '' }}>No Active Offer</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 col-md-2 form-group-compact">
                                        <label for="filter_cold_chain">Cold Chain</label>
                                        <select name="cold_chain" id="filter_cold_chain" class="form-control">
                                            <option value="">All</option>
                                            <option value="1" {{ ($filters['cold_chain'] ?? '') === '1' ? 'selected' : '' }}>Cold Chain</option>
                                            <option value="0" {{ ($filters['cold_chain'] ?? '') === '0' ? 'selected' : '' }}>Cold Chain Free</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 col-md-3 form-group-compact">
                                        <label for="filter_flag">Product Flags</label>
                                        <select name="flag" id="filter_flag" class="form-control">
                                            <option value="">All Flags</option>
                                            <option value="featured" {{ ($filters['flag'] ?? '') === 'featured' ? 'selected' : '' }}>Featured</option>
                                            <option value="top_selling" {{ ($filters['flag'] ?? '') === 'top_selling' ? 'selected' : '' }}>Top Selling</option>
                                            <option value="hide_shop" {{ ($filters['flag'] ?? '') === 'hide_shop' ? 'selected' : '' }}>Hidden on Shop</option>
                                            <option value="hide_pos" {{ ($filters['flag'] ?? '') === 'hide_pos' ? 'selected' : '' }}>Hidden on POS</option>
                                            <option value="preorder_enabled" {{ ($filters['flag'] ?? '') === 'preorder_enabled' ? 'selected' : '' }}>Pre-order Enabled</option>
                                            <option value="age_restriction_enabled" {{ ($filters['flag'] ?? '') === 'age_restriction_enabled' ? 'selected' : '' }}>Age Restricted</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 col-md-2 form-group-compact">
                                        <label for="filter_date_from">Created From</label>
                                        <input type="date"
                                               name="date_from"
                                               id="filter_date_from"
                                               class="form-control"
                                               value="{{ $filters['date_from'] ?? '' }}">
                                    </div>

                                    <div class="col-sm-6 col-md-3 form-group-compact">
                                        <label for="filter_date_to">Created To</label>
                                        <input type="date"
                                               name="date_to"
                                               id="filter_date_to"
                                               class="form-control"
                                               value="{{ $filters['date_to'] ?? '' }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Action Bar --}}
                            <div class="bulk-filter-actions">
                                <div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-filter"></i> Filter
                                    </button>
                                    <button type="button"
                                            id="btn-toggle-advanced-filters"
                                            class="btn btn-default"
                                            style="margin-left: 5px;">
                                        <i class="fa fa-sliders"></i>
                                        <span id="toggle-advanced-label">{{ $advancedFilterCount > 0 ? 'Hide More Filters' : 'More Filters' }}</span>
                                        @if ($advancedFilterCount > 0)
                                            <span class="bulk-filter-badge-count">{{ $advancedFilterCount }}</span>
                                        @endif
                                    </button>
                                    @if ($hasActiveFilters)
                                        <a href="{{ route('admin.category.bulk_import') }}" class="btn btn-default" style="margin-left: 5px;">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                    @endif
                                </div>
                                <span style="font-size: 12px; color: #64748b; font-weight: 600;">
                                    @if ($products->total() > 0)
                                        Showing {{ number_format($products->firstItem()) }} – {{ number_format($products->lastItem()) }} of {{ number_format($products->total()) }} products
                                    @else
                                        0 products found
                                    @endif
                                </span>
                            </div>
                        </form>
                    </div>

                    {{-- Bulk Category Assignment Panel & Selection Controls --}}
                    <div id="bulk-product-selection-root"
                         data-total-products="{{ $products->total() }}"
                         data-filter-signature="{{ md5(json_encode($filters)) }}"
                         data-clear-selection="{{ session()->has('bulk_assign_cleared') ? '1' : '0' }}">
                        <div id="js-bulk-assign-card" class="bulk-assign-card {{ old('assign_mode') === 'detach' ? 'is-remove-mode' : '' }}">
                            <div class="bulk-assign-card-header">
                                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                                    <span id="js-bulk-assign-card-title" style="font-size: 13px; font-weight: 700; color: {{ old('assign_mode') === 'detach' ? '#9b2c2c' : '#1e3a8a' }};">
                                        @if (old('assign_mode') === 'detach')
                                            <i class="fa fa-trash-o"></i> Remove Categories from Selected Products
                                        @else
                                            <i class="fa fa-sitemap"></i> Assign Categories to Selected Products
                                        @endif
                                    </span>
                                    @if ($products->total() > 0)
                                        <button type="button"
                                                id="js-bulk-select-all-matching-btn"
                                                class="btn btn-default btn-xs"
                                                style="border-radius: 16px; padding: 3px 10px; font-weight: 600; color: #2b6cb0; border-color: #cbd5e1;"
                                                title="Select all {{ number_format($products->total()) }} matching products across all pages">
                                            <i class="fa fa-check-square-o"></i> Select All ({{ number_format($products->total()) }})
                                        </button>
                                    @endif
                                    <span id="js-bulk-selected-badge" class="bulk-selection-badge" style="display: none;">
                                        <span><span id="js-bulk-selected-count">0</span> Selected</span>
                                        <a href="#" class="js-bulk-clear-selection" style="color: #c53030; text-decoration: none; font-size: 14px; line-height: 1;" title="Clear selection">&times;</a>
                                    </span>
                                </div>
                                <div style="font-size: 11px; color: #475569;">
                                    Tip: Select products below (or <strong>Shift + Click</strong> for range), choose categories &amp; mode, then apply.
                                </div>
                            </div>

                            <form id="bulk-category-assign-form"
                                  action="{{ old('assign_mode') === 'detach' ? route('admin.category.bulk_import.remove') : route('admin.category.bulk_import.assign') }}"
                                  data-assign-url="{{ route('admin.category.bulk_import.assign') }}"
                                  data-remove-url="{{ route('admin.category.bulk_import.remove') }}"
                                  method="POST">
                                @csrf

                                {{-- Preserve active filters for cross-page Select All --}}
                                @foreach ($filters as $filterKey => $filterVal)
                                    @if (is_array($filterVal))
                                        @foreach ($filterVal as $itemVal)
                                            @if ($itemVal !== '' && $itemVal !== null)
                                                <input type="hidden" name="{{ $filterKey }}[]" value="{{ $itemVal }}">
                                            @endif
                                        @endforeach
                                    @elseif ($filterVal !== '' && $filterVal !== null)
                                        <input type="hidden" name="{{ $filterKey }}" value="{{ $filterVal }}">
                                    @endif
                                @endforeach
                                <input type="hidden" name="select_all" id="js-bulk-assign-select-all" value="0">
                                <div id="js-bulk-assign-hidden-inputs"></div>

                                <div class="row">
                                    <div class="col-md-6 col-sm-12" style="margin-bottom: 8px;">
                                        <label for="bulk_assign_category_ids">
                                            Target Categories <span class="text-danger">*</span>
                                        </label>
                                        <select name="target_category_ids[]"
                                                id="bulk_assign_category_ids"
                                                class="form-control skip js-bulk-assign-categories"
                                                multiple="multiple"
                                                data-placeholder="Search and select one or more categories...">
                                            @php
                                                $oldAssignCategories = array_map('strval', (array) old('target_category_ids', []));
                                            @endphp
                                            @foreach ($filterOptions['categories'] as $catOption)
                                                <option value="{{ $catOption['id'] }}"
                                                        {{ in_array((string) $catOption['id'], $oldAssignCategories, true) ? 'selected' : '' }}>
                                                    {{ $catOption['label'] }} {{ $catOption['site_tag'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('target_category_ids')
                                            <div class="text-danger" style="font-size: 12px; font-weight: 600; margin-top: 4px;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;">
                                        <label for="bulk_assign_mode">Action Mode</label>
                                        <select name="assign_mode" id="bulk_assign_mode" class="form-control skip">
                                            <option value="attach" {{ old('assign_mode', 'attach') === 'attach' ? 'selected' : '' }}>
                                                Add (Keep existing categories)
                                            </option>
                                            <option value="sync" {{ old('assign_mode') === 'sync' ? 'selected' : '' }}>
                                                Replace (Overwrite existing)
                                            </option>
                                            <option value="detach" {{ old('assign_mode') === 'detach' ? 'selected' : '' }}>
                                                Remove (Detach selected categories)
                                            </option>
                                        </select>
                                        <div id="js-bulk-assign-mode-hint" class="bulk-assign-mode-hint">
                                            Adds selected categories without removing existing ones.
                                        </div>
                                    </div>

                                    <div class="col-md-3 col-sm-6" style="margin-bottom: 8px; padding-top: 21px;">
                                        <button type="submit"
                                                id="js-bulk-assign-submit-btn"
                                                class="btn {{ old('assign_mode') === 'detach' ? 'btn-danger' : 'btn-success' }} btn-block"
                                                disabled>
                                            <i id="js-bulk-assign-btn-icon" class="fa {{ old('assign_mode') === 'detach' ? 'fa-trash-o' : 'fa-check-circle' }}"></i>
                                            <span id="js-bulk-assign-btn-label">{{ old('assign_mode') === 'detach' ? 'Remove Categories' : 'Assign Categories' }}</span> (<span id="js-bulk-assign-btn-count">0</span>)
                                        </button>
                                    </div>
                                </div>

                                <div id="js-bulk-assign-error"
                                     class="alert alert-danger"
                                     style="display: none; margin: 6px 0 0; padding: 7px 12px; font-size: 12px; font-weight: 600;"></div>
                            </form>
                        </div>

                        @if ($products->total() > $products->count())
                            <div id="js-bulk-select-all-banner" class="bulk-select-all-banner" style="display: none;"></div>
                        @endif

                    {{-- Products Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped table-condensed reports-table">
                            <thead>
                                <tr>
                                    <th class="bulk-checkbox-col">
                                        <input type="checkbox"
                                               class="skip"
                                               id="js-bulk-select-all-products"
                                               title="Select all products on this page"
                                               {{ $products->isEmpty() ? 'disabled' : '' }}>
                                    </th>
                                    <th style="width: 45px; text-align: center;">SL</th>
                                    <th style="width: 48px; text-align: center;">Image</th>
                                    <th style="width: 115px;">SKU</th>
                                    <th>Product Name</th>
                                    <th>Categories</th>
                                    <th>Brand</th>
                                    <th style="width: 90px; text-align: right;">Cost</th>
                                    <th style="width: 105px; text-align: right;">Price</th>
                                    <th style="width: 85px; text-align: center;">Stock</th>
                                    <th style="width: 100px; text-align: center;">Status <small>(Savers)</small></th>
                                    <th style="width: 100px; text-align: center;">Status <small>(Eurasia)</small></th>
                                    <th style="width: 80px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    @php
                                        $featureImage = $product->resolveFeatureImage();
                                        $totalStock = (int) ($product->total_stock ?? 0);
                                        $sellingPrice = (float) ($product->selling_price ?? 0);
                                        $activeOfferPrice = (float) ($product->active_offer_price ?? 0);
                                        $stockAlert = is_numeric($product->stock_aleart) && (int) $product->stock_aleart > 0
                                            ? (int) $product->stock_aleart
                                            : 10;

                                        if ($totalStock <= 0) {
                                            $stockClass = 'bulk-stock-out';
                                        } elseif ($totalStock <= $stockAlert) {
                                            $stockClass = 'bulk-stock-low';
                                        } else {
                                            $stockClass = 'bulk-stock-in';
                                        }

                                        $typeMeta = match ((int) $product->product_type) {
                                            2 => ['label' => 'Group', 'class' => 'bulk-type-group'],
                                            3 => ['label' => 'Combo', 'class' => 'bulk-type-combo'],
                                            4 => ['label' => 'Medicine', 'class' => 'bulk-type-medicine'],
                                            default => ['label' => 'Single', 'class' => 'bulk-type-single'],
                                        };
                                    @endphp
                                    <tr class="js-bulk-product-row" data-product-id="{{ $product->id }}">
                                        <td class="bulk-checkbox-col">
                                            <input type="checkbox"
                                                   class="skip js-bulk-product-checkbox"
                                                   name="product_ids[]"
                                                   value="{{ $product->id }}">
                                        </td>
                                        <td class="text-center">{{ $products->firstItem() + $loop->index }}</td>
                                        <td class="text-center">
                                            @if (!empty($featureImage['url']))
                                                <a href="{{ $featureImage['url'] }}" data-toggle="lightbox">
                                                    <img src="{{ $featureImage['url'] }}"
                                                         alt="{{ $product->name }}"
                                                         style="width: 32px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid #e2e8f0;">
                                                </a>
                                            @else
                                                <span style="color: #cbd5e1;"><i class="fa fa-cube fa-lg"></i></span>
                                            @endif
                                        </td>
                                        <td>
                                            <code>{{ $product->sku ?: '—' }}</code>
                                            @if (!empty($product->bar_code))
                                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                                    <i class="fa fa-barcode"></i> {{ $product->bar_code }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: #1e293b;">{{ $product->name }}</div>
                                            <div>
                                                <span class="bulk-type-badge {{ $typeMeta['class'] }}">{{ $typeMeta['label'] }}</span>
                                                @if ($product->generic)
                                                    <span class="label label-info" style="font-size: 10px;">{{ $product->generic->name }}</span>
                                                @endif
                                                @if ($product->productForm)
                                                    <span class="label label-default" style="font-size: 10px;">{{ $product->productForm->name }}</span>
                                                @endif
                                                @if ($product->cold_chain)
                                                    <span class="label label-primary" style="font-size: 10px;"><i class="fa fa-snowflake-o"></i> Cold Chain</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if ($product->categories->isNotEmpty())
                                                <div class="bulk-cat-badges">
                                                    @foreach ($product->categories as $cat)
                                                        <span class="bulk-cat-badge">{{ $cat->name }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted" style="font-size: 11px;">Uncategorized</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->brand?->brand_name ?: '—' }}</td>
                                        <td class="text-right">{{ number_format((float) ($product->cost_price ?? 0), 2) }}</td>
                                        <td class="text-right">
                                            @if ($activeOfferPrice > 0)
                                                <div style="font-weight: 700; color: #16a34a;">{{ number_format($activeOfferPrice, 2) }}</div>
                                                <div style="font-size: 11px; color: #94a3b8; text-decoration: line-through;">{{ number_format($sellingPrice, 2) }}</div>
                                            @else
                                                <span style="font-weight: 600;">{{ number_format($sellingPrice, 2) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="bulk-stock-pill {{ $stockClass }}">{{ number_format($totalStock) }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if ((int) $product->status === 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ((int) $product->status_2 === 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.product.all_details', $product->id) }}"
                                               target="_blank"
                                               class="btn btn-xs btn-info tip"
                                               title="Product Details">
                                                <i class="fa fa-file-text-o"></i>
                                            </a>
                                            @canany(['products-edit', 'medicine-products-edit'])
                                                <a href="{{ $product->edit_route }}"
                                                   target="_blank"
                                                   class="btn btn-xs btn-primary tip"
                                                   title="Edit Product">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endcanany
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center" style="padding: 30px; color: #64748b;">
                                            <i class="fa fa-cubes fa-2x" style="display: block; margin-bottom: 8px; opacity: 0.45;"></i>
                                            No products matched your filter criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </div>

                    @if ($products->hasPages())
                        <div class="bulk-pagination-bar">
                            <div style="font-size: 12px; color: #64748b;">
                                Showing {{ number_format($products->firstItem()) }} – {{ number_format($products->lastItem()) }} of {{ number_format($products->total()) }} products
                            </div>
                            <div>
                                {{ $products->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            function initSearchableSelects($container) {
                if (!$.fn.select2) {
                    return;
                }

                $container.find('.js-bulk-select2').each(function () {
                    var $select = $(this);
                    if ($select.data('select2')) {
                        return;
                    }

                    $select.select2({
                        minimumResultsForSearch: 0,
                        width: '100%'
                    });
                });
            }

            initSearchableSelects($('#bulk-product-filter-form'));

            // Searchable multi-select for Filter Categories (Any & Match All)
            if ($.fn.select2) {
                $('#filter_category_id').select2({
                    placeholder: 'Any selected category...',
                    width: '100%'
                });
                $('#filter_category_all_ids').select2({
                    placeholder: 'Must have ALL selected (e.g. A & B)...',
                    width: '100%'
                });
            }

            // Searchable multi-select for Target Categories
            if ($.fn.select2) {
                $('#bulk_assign_category_ids').select2({
                    placeholder: 'Search and select one or more categories...',
                    width: '100%'
                });
            }

            // Update card theme, form route, button & hint when Action Mode changes
            function syncAssignModeUI() {
                var mode = $('#bulk_assign_mode').val();
                var $form = $('#bulk-category-assign-form');
                var $card = $('#js-bulk-assign-card');
                var $title = $('#js-bulk-assign-card-title');
                var $hint = $('#js-bulk-assign-mode-hint');
                var $btn = $('#js-bulk-assign-submit-btn');
                var $btnIcon = $('#js-bulk-assign-btn-icon');
                var $btnLabel = $('#js-bulk-assign-btn-label');

                if (mode === 'detach') {
                    $form.attr('action', $form.data('remove-url'));
                    $card.addClass('is-remove-mode');
                    $title.css('color', '#9b2c2c').html('<i class="fa fa-trash-o"></i> Remove Categories from Selected Products');
                    $hint.html('<span class="text-danger"><i class="fa fa-info-circle"></i> Removes only the selected categories; other categories stay intact.</span>');
                    $btn.removeClass('btn-success').addClass('btn-danger');
                    $btnIcon.removeClass('fa-check-circle').addClass('fa-trash-o');
                    $btnLabel.text('Remove Categories');
                } else if (mode === 'sync') {
                    $form.attr('action', $form.data('assign-url'));
                    $card.removeClass('is-remove-mode');
                    $title.css('color', '#1e3a8a').html('<i class="fa fa-sitemap"></i> Assign Categories to Selected Products');
                    $hint.html('<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> Replaces all current categories on selected products.</span>');
                    $btn.removeClass('btn-danger').addClass('btn-success');
                    $btnIcon.removeClass('fa-trash-o').addClass('fa-check-circle');
                    $btnLabel.text('Assign Categories');
                } else {
                    $form.attr('action', $form.data('assign-url'));
                    $card.removeClass('is-remove-mode');
                    $title.css('color', '#1e3a8a').html('<i class="fa fa-sitemap"></i> Assign Categories to Selected Products');
                    $hint.text('Adds selected categories without removing existing ones.');
                    $btn.removeClass('btn-danger').addClass('btn-success');
                    $btnIcon.removeClass('fa-trash-o').addClass('fa-check-circle');
                    $btnLabel.text('Assign Categories');
                }
            }
            $('#bulk_assign_mode').on('change', syncAssignModeUI);
            syncAssignModeUI();

            $('#btn-toggle-advanced-filters').on('click', function () {
                var $panel = $('#bulk-advanced-filters');
                var isVisible = $panel.is(':visible');
                $panel.slideToggle(180, function () {
                    if (!isVisible) {
                        initSearchableSelects($panel);
                    }
                });
                $('#toggle-advanced-label').text(isVisible ? 'More Filters' : 'Hide More Filters');
            });

            // Auto-submit when per_page or sort changes
            $('#filter_per_page, #filter_sort').on('change', function () {
                $('#bulk-product-filter-form').submit();
            });

            // Multi & Single Product Checkbox Selection (persists across pagination for same filters)
            var $root = $('#bulk-product-selection-root');
            var totalProducts = parseInt($root.data('total-products'), 10) || 0;
            var filterSignature = String($root.data('filter-signature') || '');
            var shouldClearSelection = String($root.data('clear-selection') || '0') === '1';
            var storageKey = 'bulk_category_import_selection_v1';

            var selectionState = {
                signature: filterSignature,
                selectAll: false,
                selectedIds: {},
                excludedIds: {}
            };

            try {
                if (shouldClearSelection) {
                    window.sessionStorage.removeItem(storageKey);
                } else {
                    var savedRaw = window.sessionStorage.getItem(storageKey);
                    if (savedRaw) {
                        var saved = JSON.parse(savedRaw);
                        if (saved && saved.signature === filterSignature) {
                            selectionState.selectAll = !!saved.selectAll;
                            selectionState.selectedIds = saved.selectedIds || {};
                            selectionState.excludedIds = saved.excludedIds || {};
                        } else {
                            window.sessionStorage.removeItem(storageKey);
                        }
                    }
                }
            } catch (e) {}

            var lastCheckedCheckbox = null;

            function persistSelection() {
                try {
                    window.sessionStorage.setItem(storageKey, JSON.stringify(selectionState));
                } catch (e) {}
            }

            function getSelectedCount() {
                if (selectionState.selectAll) {
                    return Math.max(0, totalProducts - Object.keys(selectionState.excludedIds).length);
                }
                return Object.keys(selectionState.selectedIds).length;
            }

            function isProductSelected(pid) {
                if (selectionState.selectAll) {
                    return !selectionState.excludedIds[pid];
                }
                return !!selectionState.selectedIds[pid];
            }

            function setProductSelected(pid, checked) {
                if (selectionState.selectAll) {
                    if (checked) {
                        delete selectionState.excludedIds[pid];
                    } else {
                        selectionState.excludedIds[pid] = true;
                    }
                } else {
                    if (checked) {
                        selectionState.selectedIds[pid] = true;
                    } else {
                        delete selectionState.selectedIds[pid];
                    }
                }
            }

            function clearAllSelections() {
                selectionState.selectAll = false;
                selectionState.selectedIds = {};
                selectionState.excludedIds = {};
                lastCheckedCheckbox = null;
                persistSelection();
                syncSelectionUI();
            }

            function syncSelectionUI() {
                var $checkboxes = $('.js-bulk-product-checkbox');
                var $selectAllHeader = $('#js-bulk-select-all-products');
                var $selectAllBtn = $('#js-bulk-select-all-matching-btn');
                var $badge = $('#js-bulk-selected-badge');
                var $count = $('#js-bulk-selected-count');
                var $banner = $('#js-bulk-select-all-banner');

                var visibleCount = $checkboxes.length;
                var visibleCheckedCount = 0;

                $checkboxes.each(function () {
                    var $cb = $(this);
                    var pid = String($cb.val());
                    var checked = isProductSelected(pid);
                    $cb.prop('checked', checked);
                    $cb.closest('tr').toggleClass('bulk-row-selected', checked);
                    if (checked) {
                        visibleCheckedCount++;
                    }
                });

                var selectedCount = getSelectedCount();
                if (selectionState.selectAll && selectedCount === 0) {
                    selectionState.selectAll = false;
                    selectionState.excludedIds = {};
                    persistSelection();
                }

                if ($selectAllHeader.length) {
                    $selectAllHeader.prop('checked', visibleCount > 0 && visibleCheckedCount === visibleCount);
                    $selectAllHeader.prop('indeterminate', visibleCheckedCount > 0 && visibleCheckedCount < visibleCount);
                }

                if (selectedCount > 0) {
                    $count.text(selectedCount.toLocaleString());
                    $badge.show();
                } else {
                    $badge.hide();
                }

                // Sync Assign Categories button state & count
                $('#js-bulk-assign-btn-count').text(selectedCount.toLocaleString());
                $('#js-bulk-assign-submit-btn').prop('disabled', selectedCount <= 0);
                if (selectedCount > 0) {
                    $('#js-bulk-assign-error').hide().text('');
                }

                if ($selectAllBtn.length) {
                    if (selectionState.selectAll && selectedCount === totalProducts) {
                        $selectAllBtn
                            .html('<i class="fa fa-check-square"></i> All Selected (' + totalProducts.toLocaleString() + ')')
                            .css({ background: '#ebf8ff', borderColor: '#63b3ed', color: '#2b6cb0' });
                    } else {
                        $selectAllBtn
                            .html('<i class="fa fa-check-square-o"></i> Select All (' + totalProducts.toLocaleString() + ')')
                            .css({ background: '#fff', borderColor: '#cbd5e1', color: '#2b6cb0' });
                    }
                }

                if ($banner.length) {
                    if (selectionState.selectAll) {
                        var excludedCount = Object.keys(selectionState.excludedIds).length;
                        var msg = excludedCount > 0
                            ? '<strong>' + selectedCount.toLocaleString() + '</strong> of <strong>' + totalProducts.toLocaleString() + '</strong> matching products across all pages are selected (' + excludedCount.toLocaleString() + ' excluded).'
                            : 'All <strong>' + totalProducts.toLocaleString() + '</strong> matching products across all pages are selected.';
                        $banner.html(msg + ' <a href="#" class="js-bulk-clear-selection" style="font-weight:700; margin-left:6px; text-decoration:underline;">Clear selection</a>').show();
                    } else if (visibleCount > 0 && visibleCheckedCount === visibleCount && totalProducts > visibleCount) {
                        $banner.html(
                            'All <strong>' + visibleCount.toLocaleString() + '</strong> products on this page are selected. ' +
                            '<a href="#" class="js-bulk-select-all-across-pages" style="font-weight:700; margin-left:4px; text-decoration:underline;">Select all ' + totalProducts.toLocaleString() + ' matching products</a>'
                        ).show();
                    } else {
                        $banner.hide().empty();
                    }
                }
            }

            // Header checkbox: toggle all products on current page
            $('#js-bulk-select-all-products').on('change', function () {
                var shouldCheck = $(this).is(':checked');
                $('.js-bulk-product-checkbox').each(function () {
                    setProductSelected(String($(this).val()), shouldCheck);
                });
                persistSelection();
                syncSelectionUI();
            });

            // Single row checkbox (+ Shift+Click range selection)
            $(document).on('click', '.js-bulk-product-checkbox', function (e) {
                var $checkboxes = $('.js-bulk-product-checkbox');
                var isChecked = $(this).is(':checked');

                if (e.shiftKey && lastCheckedCheckbox && lastCheckedCheckbox !== this) {
                    var start = $checkboxes.index(this);
                    var end = $checkboxes.index(lastCheckedCheckbox);
                    if (start > -1 && end > -1) {
                        $checkboxes.slice(Math.min(start, end), Math.max(start, end) + 1).each(function () {
                            setProductSelected(String($(this).val()), isChecked);
                        });
                    }
                } else {
                    setProductSelected(String($(this).val()), isChecked);
                }

                lastCheckedCheckbox = this;
                persistSelection();
                syncSelectionUI();
            });

            // Select All Matching button (toggle across all pages)
            $(document).on('click', '#js-bulk-select-all-matching-btn', function () {
                if (selectionState.selectAll && getSelectedCount() === totalProducts) {
                    clearAllSelections();
                } else {
                    selectionState.selectAll = true;
                    selectionState.selectedIds = {};
                    selectionState.excludedIds = {};
                    persistSelection();
                    syncSelectionUI();
                }
            });

            // Cross-page banner "Select all N matching products"
            $(document).on('click', '.js-bulk-select-all-across-pages', function (e) {
                e.preventDefault();
                selectionState.selectAll = true;
                selectionState.selectedIds = {};
                selectionState.excludedIds = {};
                persistSelection();
                syncSelectionUI();
            });

            // Clear selection links
            $(document).on('click', '.js-bulk-clear-selection', function (e) {
                e.preventDefault();
                clearAllSelections();
            });

            // Clear inline error when categories change
            $('#bulk_assign_category_ids').on('change', function () {
                var val = ($.fn.select2 && $(this).data('select2')) ? $(this).select2('val') : $(this).val();
                if (val && val.length > 0) {
                    $('#js-bulk-assign-error').hide().text('');
                }
            });

            // Handle Bulk Assign form submit
            $('#bulk-category-assign-form').on('submit', function (e) {
                var $error = $('#js-bulk-assign-error');
                var selectedCount = getSelectedCount();
                var $catSelect = $('#bulk_assign_category_ids');
                var selectedCategories = ($.fn.select2 && $catSelect.data('select2'))
                    ? ($catSelect.select2('val') || [])
                    : ($catSelect.val() || []);

                if (selectedCount <= 0) {
                    e.preventDefault();
                    $error.text('Please select at least one product first.').show();
                    return;
                }

                if (!selectedCategories || selectedCategories.length === 0) {
                    e.preventDefault();
                    $error.text('Please select at least one target category to assign.').show();
                    return;
                }

                var assignMode = $('#bulk_assign_mode').val();
                if (assignMode === 'detach') {
                    var removeConfirm = window.confirm(
                        'Remove ' + selectedCategories.length + ' selected category(ies) from ' +
                        selectedCount.toLocaleString() + ' selected product(s)? Other categories on these products will remain untouched.'
                    );
                    if (!removeConfirm) {
                        e.preventDefault();
                        return;
                    }
                } else if (assignMode === 'sync') {
                    var replaceConfirm = window.confirm(
                        'You are about to REPLACE all existing categories for ' + selectedCount.toLocaleString() +
                        ' product(s) with ' + selectedCategories.length + ' selected category(ies). Continue?'
                    );
                    if (!replaceConfirm) {
                        e.preventDefault();
                        return;
                    }
                } else if (selectionState.selectAll) {
                    var allConfirm = window.confirm(
                        'Assign ' + selectedCategories.length + ' selected category(ies) to all ' +
                        selectedCount.toLocaleString() + ' matching product(s) across all pages?'
                    );
                    if (!allConfirm) {
                        e.preventDefault();
                        return;
                    }
                }

                $error.hide().text('');

                // Ensure form action matches active mode right before submit
                var $form = $(this);
                $form.attr('action', assignMode === 'detach' ? $form.data('remove-url') : $form.data('assign-url'));

                // Populate hidden product selection inputs
                var $hiddenContainer = $('#js-bulk-assign-hidden-inputs').empty();
                if (selectionState.selectAll) {
                    $('#js-bulk-assign-select-all').val('1');
                    Object.keys(selectionState.excludedIds).forEach(function (pid) {
                        $hiddenContainer.append($('<input>', {
                            type: 'hidden',
                            name: 'excluded_product_ids[]',
                            value: pid
                        }));
                    });
                } else {
                    $('#js-bulk-assign-select-all').val('0');
                    Object.keys(selectionState.selectedIds).forEach(function (pid) {
                        $hiddenContainer.append($('<input>', {
                            type: 'hidden',
                            name: 'product_ids[]',
                            value: pid
                        }));
                    });
                }

                $('#js-bulk-assign-submit-btn')
                    .prop('disabled', true)
                    .html(assignMode === 'detach'
                        ? '<i class="fa fa-spinner fa-spin"></i> Removing...'
                        : '<i class="fa fa-spinner fa-spin"></i> Assigning...');
            });

            // Expose helper for upcoming bulk actions
            window.bulkCategoryProductSelection = {
                getState: function () {
                    return {
                        select_all: selectionState.selectAll,
                        product_ids: Object.keys(selectionState.selectedIds).map(Number),
                        excluded_product_ids: Object.keys(selectionState.excludedIds).map(Number),
                        selected_count: getSelectedCount()
                    };
                },
                clear: clearAllSelections
            };

            syncSelectionUI();
        });
    </script>
@endpush

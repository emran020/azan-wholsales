@extends('admin.layouts.master')
@section('title')
    Review List
@endsection
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Summary Stat Cards */
        .review-stats-row {
            margin-bottom: 18px;
        }
        .review-stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            margin-bottom: 12px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .review-stat-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.07);
        }
        .review-stat-info h4 {
            margin: 0 0 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
        }
        .review-stat-info .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
        }
        .review-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .stat-total .review-stat-icon { background: #eff6ff; color: #2563eb; }
        .stat-published .review-stat-icon { background: #ecfdf5; color: #059669; }
        .stat-unpublished .review-stat-icon { background: #fffbeb; color: #d97706; }
        .stat-rating .review-stat-icon { background: #fefce8; color: #eab308; }

        /* Filter Panel */
        .review-filter-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 16px;
            margin-bottom: 18px;
        }
        .review-filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .review-filter-title {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin: 0;
        }
        .review-filter-card .form-group {
            margin-bottom: 12px;
        }
        .review-filter-card label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 4px;
            display: block;
        }
        .review-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
            margin-top: 6px;
        }

        /* Select2 Adjustments */
        .select2-container {
            width: 100% !important;
        }
        .select2-container .select2-selection--single {
            height: 34px !important;
            border: 1px solid #ccc !important;
            border-radius: 4px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
            padding-left: 10px !important;
            color: #333 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear {
            height: 32px !important;
            margin-right: 6px !important;
        }

        /* Active Filter Pills */
        .active-filters-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
        }
        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Table Enhancements */
        .reviews-table th {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            font-weight: 600;
            vertical-align: middle !important;
        }
        .reviews-table td {
            vertical-align: middle !important;
        }
        .reviewer-cell .reviewer-name {
            font-weight: 600;
            color: #1e293b;
        }
        .reviewer-cell .reviewer-meta {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }
        .product-cell .product-name {
            font-weight: 600;
            color: #0f172a;
        }
        .product-cell .product-sku {
            display: inline-block;
            font-size: 11px;
            color: #475569;
            background: #f1f5f9;
            padding: 1px 6px;
            border-radius: 3px;
            margin-top: 2px;
        }
        .badge-web {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-web-savers {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .badge-web-eurasia {
            background: #dbeafe;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none !important;
            transition: opacity 0.15s ease;
        }
        .badge-status:hover {
            opacity: 0.85;
        }
        .badge-status-published {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .badge-status-unpublished {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .table-stars {
            white-space: nowrap;
            color: #f59e0b;
            font-size: 14px;
        }
        .table-stars .fa-star-o {
            color: #cbd5e1;
        }
        .rating-num-badge {
            display: inline-block;
            margin-left: 4px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            background: #f1f5f9;
            padding: 1px 5px;
            border-radius: 4px;
        }
        .review-desc-wrap {
            max-width: 340px;
            line-height: 1.45;
            color: #334155;
            word-break: break-word;
        }
        .review-toggle-link {
            font-size: 11px;
            font-weight: 600;
            color: #2563eb;
            cursor: pointer;
            margin-left: 4px;
            text-decoration: none;
        }
        .review-toggle-link:hover {
            text-decoration: underline;
        }

        /* Modal Star Rating Input */
        .star-rating-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .star-rating .fa {
            font-size: 26px;
            color: #cbd5e1;
            cursor: pointer;
            margin-right: 4px;
            transition: color 0.15s ease, transform 0.1s ease;
        }
        .star-rating .fa:hover {
            transform: scale(1.12);
        }
        .star-rating .fa.hover,
        .star-rating .fa.selected {
            color: #f59e0b;
        }
        .rating-label-text {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        /* Action Buttons */
        .action-btn-group {
            display: inline-flex;
            gap: 4px;
            align-items: center;
        }
        .empty-state-box {
            padding: 40px 20px;
            text-align: center;
            color: #64748b;
        }
        .empty-state-box i {
            font-size: 38px;
            color: #cbd5e1;
            margin-bottom: 10px;
            display: block;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.reviews.index') }}">Review</a></li>
                <li class="active">Reviews</li>
            </ul>
        </div>
    </div>

    @php
        $hasActiveFilters = request()->filled('customer_id')
            || request()->filled('product_id')
            || request()->filled('rating')
            || request()->filled('web_id')
            || (request()->filled('status') && in_array((string) request('status'), ['0', '1'], true))
            || request()->filled('start_date')
            || request()->filled('end_date')
            || request()->filled('search');
    @endphp

    {{-- Summary KPI Cards --}}
    <div class="row review-stats-row">
        <div class="col-lg-3 col-sm-6">
            <div class="review-stat-card stat-total">
                <div class="review-stat-info">
                    <h4>{{ $hasActiveFilters ? 'Filtered Reviews' : 'Total Reviews' }}</h4>
                    <div class="stat-value">{{ number_format($stats['total'] ?? $reviews->total()) }}</div>
                </div>
                <div class="review-stat-icon">
                    <i class="fa fa-comments"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="review-stat-card stat-published">
                <div class="review-stat-info">
                    <h4>Published</h4>
                    <div class="stat-value">{{ number_format($stats['published'] ?? 0) }}</div>
                </div>
                <div class="review-stat-icon">
                    <i class="fa fa-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="review-stat-card stat-unpublished">
                <div class="review-stat-info">
                    <h4>Unpublished</h4>
                    <div class="stat-value">{{ number_format($stats['unpublished'] ?? 0) }}</div>
                </div>
                <div class="review-stat-icon">
                    <i class="fa fa-eye-slash"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="review-stat-card stat-rating">
                <div class="review-stat-info">
                    <h4>Average Rating</h4>
                    <div class="stat-value">
                        {{ number_format($stats['avg_rating'] ?? 0, 1) }}
                        <small style="font-size: 13px; color: #f59e0b;">★ / 5</small>
                    </div>
                </div>
                <div class="review-stat-icon">
                    <i class="fa fa-star"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-star"></i> Review List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    @can('review-create')
                        <li style="margin-right: 8px;">
                            <a href="javascript:void(0)" id="openAddReviewModalBtn" class="btn btn-primary btn-xs"
                                style="color: #fff; padding: 4px 10px; margin-top: 4px; border-radius: 3px;">
                                <i class="fa fa-plus"></i> Add Review
                            </a>
                        </li>
                    @endcan
                </ul>
            </div>
        </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    @include('admin.alert_message')

                    {{-- Filter Panel --}}
                    <div class="review-filter-card">
                        <div class="review-filter-header">
                            <h3 class="review-filter-title">
                                <i class="fa fa-filter text-primary"></i> Filter &amp; Search Reviews
                            </h3>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="text-muted" style="font-size: 12px;">Show</span>
                                <select class="form-control input-sm" style="width: 75px; display: inline-block;"
                                    name="per_page" form="filter-form"
                                    onchange="document.getElementById('filter-form').submit();" id="per_page">
                                    @foreach ([10, 25, 50, 100] as $size)
                                        <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>
                                            {{ $size }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-muted" style="font-size: 12px;">entries</span>
                            </div>
                        </div>

                        <form id="filter-form" action="{{ route('admin.reviews.index') }}" method="GET">
                            <div class="row">
                                {{-- Customer Filter --}}
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="filter_customer_id"><i class="fa fa-user"></i> Customer</label>
                                        <select id="filter_customer_id" name="customer_id" class="form-control">
                                            <option value="">All Customers</option>
                                            @if (!empty($selectedCustomer))
                                                <option value="{{ $selectedCustomer->id }}" selected>
                                                    {{ $selectedCustomer->name }}{{ $selectedCustomer->phone ? ' (' . $selectedCustomer->phone . ')' : '' }}
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                {{-- Product Filter --}}
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="filter_product_id"><i class="fa fa-cube"></i> Product</label>
                                        <select id="filter_product_id" name="product_id" class="form-control">
                                            <option value="">All Products</option>
                                            @if (!empty($selectedProduct))
                                                <option value="{{ $selectedProduct->id }}" selected>
                                                    {{ $selectedProduct->name }}{{ $selectedProduct->sku ? ' (' . $selectedProduct->sku . ')' : '' }}
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                {{-- Rating Filter --}}
                                <div class="col-md-2 col-sm-4">
                                    <div class="form-group">
                                        <label for="filter_rating"><i class="fa fa-star text-warning"></i> Rating</label>
                                        <select id="filter_rating" name="rating" class="form-control">
                                            <option value="">All Ratings</option>
                                            @for ($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" {{ (string) request('rating') === (string) $r ? 'selected' : '' }}>
                                                    {{ $r }} {{ str_repeat('★', $r) }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                {{-- Start Date --}}
                                <div class="col-md-2 col-sm-4">
                                    <div class="form-group">
                                        <label for="filter_start_date"><i class="fa fa-calendar"></i> From Date</label>
                                        <input type="date" id="filter_start_date" name="start_date"
                                            class="form-control" value="{{ request('start_date') }}">
                                    </div>
                                </div>

                                {{-- End Date --}}
                                <div class="col-md-2 col-sm-4">
                                    <div class="form-group">
                                        <label for="filter_end_date"><i class="fa fa-calendar"></i> To Date</label>
                                        <input type="date" id="filter_end_date" name="end_date"
                                            class="form-control" value="{{ request('end_date') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Website Filter --}}
                                <div class="col-md-3 col-sm-4">
                                    <div class="form-group">
                                        <label for="filter_web_id"><i class="fa fa-globe"></i> Website</label>
                                        <select id="filter_web_id" name="web_id" class="form-control">
                                            <option value="">All Websites</option>
                                            <option value="1" {{ request('web_id') == '1' ? 'selected' : '' }}>SaversPharma.com</option>
                                            <option value="2" {{ request('web_id') == '2' ? 'selected' : '' }}>EurasiaSupplies.com</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Status Filter --}}
                                <div class="col-md-2 col-sm-4">
                                    <div class="form-group">
                                        <label for="filter_status"><i class="fa fa-toggle-on"></i> Status</label>
                                        <select id="filter_status" name="status" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="1" {{ (string) request('status') === '1' ? 'selected' : '' }}>Published</option>
                                            <option value="0" {{ (string) request('status') === '0' ? 'selected' : '' }}>Unpublished</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Keyword Search --}}
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label for="filter_search"><i class="fa fa-search"></i> Keyword Search</label>
                                        <input type="text" id="filter_search" name="search" class="form-control"
                                            placeholder="Reviewer name, product, SKU, or review text..."
                                            value="{{ request('search') }}">
                                    </div>
                                </div>

                                {{-- Filter Action Buttons --}}
                                <div class="col-md-3 col-sm-12">
                                    <label>&nbsp;</label>
                                    <div class="review-filter-actions">
                                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                                            <i class="fa fa-search"></i> Apply Filters
                                        </button>
                                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-default" title="Reset all filters">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Active Filter Pills --}}
                    @if ($hasActiveFilters)
                        <div class="active-filters-bar">
                            <span style="font-size: 12px; font-weight: 600; color: #64748b;">Active Filters:</span>
                            @if (!empty($selectedCustomer))
                                <span class="filter-pill">
                                    Customer: {{ $selectedCustomer->name }}
                                </span>
                            @endif
                            @if (!empty($selectedProduct))
                                <span class="filter-pill">
                                    Product: {{ \Illuminate\Support\Str::limit($selectedProduct->name, 30) }}
                                </span>
                            @endif
                            @if (request()->filled('rating'))
                                <span class="filter-pill">
                                    Rating: {{ request('rating') }} ★
                                </span>
                            @endif
                            @if (request()->filled('start_date') || request()->filled('end_date'))
                                <span class="filter-pill">
                                    Date: {{ request('start_date', 'Any') }} &rarr; {{ request('end_date', 'Any') }}
                                </span>
                            @endif
                            @if (request()->filled('web_id'))
                                <span class="filter-pill">
                                    Web: {{ request('web_id') == 1 ? 'SaversPharma' : 'EurasiaSupplies' }}
                                </span>
                            @endif
                            @if (request()->filled('status') && in_array((string) request('status'), ['0', '1'], true))
                                <span class="filter-pill">
                                    Status: {{ request('status') == '1' ? 'Published' : 'Unpublished' }}
                                </span>
                            @endif
                            @if (request()->filled('search'))
                                <span class="filter-pill">
                                    Keyword: "{{ request('search') }}"
                                </span>
                            @endif
                            <a href="{{ route('admin.reviews.index') }}" class="btn btn-xs btn-link text-danger" style="font-weight: 600;">
                                <i class="fa fa-times"></i> Clear All
                            </a>
                        </div>
                    @endif

                    {{-- Reviews Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped reviews-table">
                            <thead>
                                <tr>
                                    <th style="width: 45px; text-align: center;">SL</th>
                                    <th style="min-width: 150px;">Customer / Reviewer</th>
                                    <th style="min-width: 180px;">Product</th>
                                    <th style="width: 140px; text-align: center;">Website</th>
                                    <th style="min-width: 240px;">Review Comment</th>
                                    <th style="width: 130px; text-align: center;">Rating</th>
                                    <th style="width: 110px; text-align: center;">Review Date</th>
                                    <th style="width: 115px; text-align: center;">Status</th>
                                    <th style="width: 115px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reviews as $key => $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($reviews->firstItem() ?? 1) + $key }}
                                        </td>
                                        <td class="reviewer-cell">
                                            <div class="reviewer-name">{{ $item->customer_name }}</div>
                                            @if ($item->customer)
                                                <div class="reviewer-meta">
                                                    @if ($item->customer->phone)
                                                        <i class="fa fa-phone"></i> {{ $item->customer->phone }}
                                                    @elseif ($item->customer->email)
                                                        <i class="fa fa-envelope-o"></i> {{ $item->customer->email }}
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="product-cell">
                                            @if ($item->product)
                                                <div class="product-name">{{ $item->product->name }}</div>
                                                @if ($item->product->sku)
                                                    <span class="product-sku">SKU: {{ $item->product->sku }}</span>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->web_id == 1)
                                                <span class="badge-web badge-web-savers">
                                                    <i class="fa fa-globe"></i> SaversPharma
                                                </span>
                                            @else
                                                <span class="badge-web badge-web-eurasia">
                                                    <i class="fa fa-globe"></i> EurasiaSupplies
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $cleanDesc = strip_tags($item->description);
                                                $isLong = mb_strlen($cleanDesc) > 100;
                                            @endphp
                                            <div class="review-desc-wrap">
                                                @if ($isLong)
                                                    <span class="desc-short">{{ \Illuminate\Support\Str::limit($cleanDesc, 100) }}</span>
                                                    <span class="desc-full" style="display: none;">{{ $cleanDesc }}</span>
                                                    <a href="javascript:void(0)" class="review-toggle-link" onclick="toggleReviewDesc(this)">Read more</a>
                                                @else
                                                    {{ $cleanDesc }}
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="table-stars" title="{{ $item->rating }} out of 5 stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fa {{ $i <= (int) $item->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                                                @endfor
                                                <span class="rating-num-badge">{{ (int) $item->rating }}/5</span>
                                            </div>
                                        </td>
                                        <td class="text-center" style="white-space: nowrap;">
                                            {{ $item->review_date ? \Carbon\Carbon::parse($item->review_date)->format('d M, Y') : 'N/A' }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.reviews.status-change', $item->id) }}"
                                                class="badge-status {{ $item->status ? 'badge-status-published' : 'badge-status-unpublished' }}"
                                                title="Click to {{ $item->status ? 'Unpublish' : 'Publish' }}">
                                                <i class="fa {{ $item->status ? 'fa-check-circle' : 'fa-clock-o' }}"></i>
                                                {{ $item->status ? 'Published' : 'Unpublished' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-btn-group">
                                                <a href="{{ route('admin.reviews.status-change', $item->id) }}"
                                                    class="btn btn-xs {{ $item->status ? 'btn-warning' : 'btn-success' }} tip"
                                                    title="{{ $item->status ? 'Unpublish Review' : 'Publish Review' }}">
                                                    <i class="fa {{ $item->status ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                                </a>

                                                @can('review-edit')
                                                    <button type="button" onclick="editReview({{ $item->id }})"
                                                        class="btn btn-xs btn-info tip" title="Edit Review">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                @endcan

                                                @can('review-delete')
                                                    <button type="button" class="btn btn-xs btn-danger tip" title="Delete Review"
                                                        onclick="if(confirm('Are you sure you want to delete this review?')){ document.getElementById('delete-form-{{ $item->id }}').submit(); }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                    <form method="POST" id="delete-form-{{ $item->id }}"
                                                        action="{{ route('admin.reviews.delete', [$item->id]) }}" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">
                                            <div class="empty-state-box">
                                                <i class="fa fa-comment-o"></i>
                                                <h4 style="margin: 0 0 6px; font-weight: 600; color: #334155;">No reviews found</h4>
                                                <p style="margin: 0 0 12px; font-size: 13px;">
                                                    @if ($hasActiveFilters)
                                                        No reviews match your selected filter criteria.
                                                    @else
                                                        There are no customer reviews recorded yet.
                                                    @endif
                                                </p>
                                                @if ($hasActiveFilters)
                                                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-default">
                                                        <i class="fa fa-refresh"></i> Reset Filters
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Pagination Footer --}}
            <div class="row" style="margin-top: 10px; display: flex; align-items: center; flex-wrap: wrap;">
                <div class="col-sm-6 col-md-6 text-muted" style="font-size: 13px;">
                    @if ($reviews->total() > 0)
                        Showing <strong>{{ $reviews->firstItem() }}</strong> to <strong>{{ $reviews->lastItem() }}</strong>
                        of <strong>{{ number_format($reviews->total()) }}</strong> reviews
                    @endif
                </div>
                <div class="text-right col-sm-6 col-md-6">
                    {{ $reviews->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Shared Modal for Add/Edit --}}
    <div class="modal fade" id="reviewModalForm" tabindex="-1" role="dialog" aria-labelledby="reviewModalTitle"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="review_form" method="POST" action="{{ route('admin.reviews.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="form_method">
                    <input type="hidden" name="review_id" id="review_id">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                        <h4 class="modal-title font-weight-bold" id="reviewModalTitle">
                            <i class="fa fa-star text-warning"></i> Add Review
                        </h4>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="product_id">Select Product <span class="text-danger">*</span></label>
                            <select id="product_id" name="product_id" class="form-control" required></select>
                        </div>

                        <div class="form-group">
                            <label for="customer_id">Select Customer <span class="text-danger">*</span></label>
                            <select id="customer_id" name="customer_id" class="form-control" required></select>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="customer_name">Reviewer Display Name <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_name" id="customer_name" class="form-control"
                                        placeholder="Enter display name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="web_id">Website <span class="text-danger">*</span></label>
                                    <select name="web_id" id="web_id" class="form-control" required>
                                        <option value="">Select Website</option>
                                        <option value="1">SaversPharma.com</option>
                                        <option value="2">EurasiaSupplies.com</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-7">
                                <div class="form-group">
                                    <label>Rating <span class="text-danger">*</span></label>
                                    <div class="star-rating-wrap">
                                        <div id="rating-stars" class="star-rating">
                                            <span class="fa fa-star-o" data-value="1"></span>
                                            <span class="fa fa-star-o" data-value="2"></span>
                                            <span class="fa fa-star-o" data-value="3"></span>
                                            <span class="fa fa-star-o" data-value="4"></span>
                                            <span class="fa fa-star-o" data-value="5"></span>
                                        </div>
                                        <span id="rating-label" class="rating-label-text">Select rating</span>
                                    </div>
                                    <input type="hidden" name="rating" id="rating" value="" required>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <label for="review_date">Review Date</label>
                                    <input type="date" name="review_date" id="review_date" class="form-control"
                                        value="{{ now()->toDateString() }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="description_textarea">Review Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description_textarea" class="form-control skip"
                                rows="4" placeholder="Write the customer review comment..." required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fa fa-check"></i> Save Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        var ratingLabels = {
            1: '1 - Poor',
            2: '2 - Fair',
            3: '3 - Good',
            4: '4 - Very Good',
            5: '5 - Excellent'
        };

        function updateModalStars(ratingValue) {
            var val = parseInt(ratingValue, 10) || 0;
            var $stars = $('#rating-stars .fa');
            $stars.each(function (i) {
                var isSelected = i < val;
                $(this).toggleClass('selected', isSelected)
                    .toggleClass('fa-star', isSelected)
                    .toggleClass('fa-star-o', !isSelected);
            });
            $('#rating-label').text(val ? ratingLabels[val] : 'Select rating');
        }

        function toggleReviewDesc(linkEl) {
            var $wrap = $(linkEl).closest('.review-desc-wrap');
            var $short = $wrap.find('.desc-short');
            var $full = $wrap.find('.desc-full');

            if ($full.is(':visible')) {
                $full.hide();
                $short.show();
                $(linkEl).text('Read more');
            } else {
                $short.hide();
                $full.show();
                $(linkEl).text('Show less');
            }
        }

        $(document).ready(function () {
            // Initialize Filter Select2 inputs
            $('#filter_product_id').select2({
                placeholder: 'All Products (Search name/SKU)',
                allowClear: true,
                ajax: {
                    url: '{{ route('admin.reviews.product-search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term || '' };
                    },
                    processResults: function (data) {
                        return { results: data };
                    },
                    cache: true
                }
            });

            $('#filter_customer_id').select2({
                placeholder: 'All Customers (Search name/phone)',
                allowClear: true,
                ajax: {
                    url: '{{ route('admin.reviews.customer-search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term || '' };
                    },
                    processResults: function (data) {
                        return { results: data };
                    },
                    cache: true
                }
            });

            // Initialize Modal Select2 inputs once
            $('#product_id').select2({
                dropdownParent: $('#reviewModalForm'),
                placeholder: 'Search for a product by name or SKU',
                allowClear: true,
                ajax: {
                    url: '{{ route('admin.reviews.product-search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term || '' };
                    },
                    processResults: function (data) {
                        return { results: data };
                    },
                    cache: true
                }
            });

            $('#customer_id').select2({
                dropdownParent: $('#reviewModalForm'),
                placeholder: 'Search for a customer by name or phone',
                allowClear: true,
                ajax: {
                    url: '{{ route('admin.reviews.customer-search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term || '' };
                    },
                    processResults: function (data) {
                        return { results: data };
                    },
                    cache: true
                }
            });

            $('#customer_id').on('select2:select', function (e) {
                var selectedData = e.params.data;
                $('#customer_name').val(selectedData.name || selectedData.text);
            });

            // Interactive Star Rating in Modal
            var $stars = $('#rating-stars .fa');
            $stars.on('mouseover', function () {
                var index = $(this).data('value');
                $stars.each(function (i) {
                    $(this).toggleClass('hover', i < index);
                });
                $('#rating-label').text(ratingLabels[index] || 'Select rating');
            }).on('mouseout', function () {
                $stars.removeClass('hover');
                var currentVal = parseInt($('#rating').val(), 10) || 0;
                $('#rating-label').text(currentVal ? ratingLabels[currentVal] : 'Select rating');
            }).on('click', function () {
                var selected = $(this).data('value');
                $('#rating').val(selected);
                updateModalStars(selected);
            });

            // Open Add Review Modal
            $('#openAddReviewModalBtn').on('click', function () {
                $('#review_form')[0].reset();
                $('#product_id').val(null).trigger('change');
                $('#customer_id').val(null).trigger('change');
                $('#review_id').val('');
                $('#rating').val('');
                $('#review_date').val('{{ now()->toDateString() }}');
                $('#form_method').val('POST');
                $('#review_form').attr('action', "{{ route('admin.reviews.store') }}");
                updateModalStars(0);
                $('#reviewModalTitle').html('<i class="fa fa-plus-circle text-primary"></i> Add Review');
                $('#reviewModalForm').modal('show');
            });

            // Validate rating before submit
            $('#review_form').on('submit', function (e) {
                if (!$('#rating').val()) {
                    e.preventDefault();
                    alert('Please select a star rating (1 to 5).');
                    return false;
                }
            });
        });

        function editReview(id) {
            $.ajax({
                url: '{{ url('admin/reviews/edit') }}/' + id,
                type: 'GET',
                success: function (data) {
                    $('#product_id').empty();
                    if (data.product_id && data.product_name) {
                        var prodOption = new Option(data.product_name, data.product_id, true, true);
                        $('#product_id').append(prodOption).trigger('change');
                    }

                    $('#customer_id').empty();
                    if (data.customer_id && data.customer_name) {
                        var custOption = new Option(data.customer_name, data.customer_id, true, true);
                        $('#customer_id').append(custOption).trigger('change');
                    }

                    $('#customer_name').val(data.customer_name || '');
                    $('#web_id').val(data.web_id);
                    $('#description_textarea').val(data.description || '');
                    $('#rating').val(data.rating);
                    $('#review_date').val(data.review_date || '{{ now()->toDateString() }}');
                    $('#review_id').val(data.id);
                    $('#form_method').val('PUT');
                    $('#review_form').attr('action', '{{ url('admin/reviews/update') }}/' + id);
                    $('#reviewModalTitle').html('<i class="fa fa-edit text-info"></i> Edit Review');

                    updateModalStars(data.rating);
                    $('#reviewModalForm').modal('show');
                },
                error: function () {
                    alert('Could not load review details. Please try again.');
                }
            });
        }
    </script>
@endpush
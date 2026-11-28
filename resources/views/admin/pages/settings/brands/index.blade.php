@extends('admin.layouts.master')
@section('title')
    Brand List
@endsection

@push('styles')
    <style>
        /* Modern Brand Modals & Form UI (Matched to Existing Admin Theme) */
        .brand-modern-modal.modal-dialog {
            width: 94%;
            max-width: 840px;
            margin: 28px auto;
        }

        .brand-modern-modal .modal-content {
            border: 1px solid #dbdee0;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
            background: #f7f7f8;
        }

        .brand-modal-header {
            background: #357ebd;
            padding: 14px 20px;
            border-bottom: 1px solid #2a6496;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-modal-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-modal-badge {
            width: 36px;
            height: 36px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .brand-modal-header .modal-title {
            margin: 0;
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            text-transform: none;
        }

        .brand-modal-subtitle {
            margin: 2px 0 0;
            color: rgba(255, 255, 255, 0.85);
            font-size: 12px;
        }

        .brand-modal-header .close {
            color: #ffffff;
            opacity: 0.8;
            text-shadow: none;
            font-size: 24px;
            line-height: 1;
            margin: 0;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.15s ease, opacity 0.15s ease;
        }

        .brand-modal-header .close:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.15);
        }

        .brand-modal-body {
            padding: 18px 20px;
            max-height: calc(100vh - 185px);
            overflow-y: auto;
            background: #f7f7f8;
        }

        .brand-form-section {
            background: #ffffff;
            border: 1px solid #dbdee0;
            border-radius: 5px;
            padding: 16px 18px;
            margin-bottom: 15px;
        }

        .brand-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 11px;
            margin-bottom: 15px;
            border-bottom: 1px solid #eceeef;
        }

        .brand-section-icon {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            background: #eef5fb;
            border: 1px solid #d4e6f6;
            color: #428bca;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .brand-section-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #34383c;
        }

        .brand-section-subtitle {
            margin: 2px 0 0;
            font-size: 12px;
            color: #777777;
        }

        .brand-field-group {
            margin-bottom: 14px;
        }

        .brand-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #34383c;
            margin-bottom: 5px;
        }

        .brand-required {
            color: #d9534f;
            margin-left: 2px;
        }

        .brand-modern-form .brand-input.form-control {
            height: 36px;
            border-radius: 4px;
            border: 1px solid #ced1d4;
            background: #fff;
            color: #34383c;
            font-size: 13px;
            padding: 6px 11px;
            box-shadow: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .brand-modern-form textarea.brand-input.form-control {
            height: auto;
            min-height: 74px;
            resize: vertical;
        }

        .brand-modern-form .brand-input.form-control:focus {
            border-color: #428bca;
            box-shadow: 0 0 0 2px rgba(66, 139, 202, 0.16);
            outline: none;
        }

        .brand-help-text {
            display: block;
            margin-top: 6px;
            font-size: 11.5px;
            color: #777777;
        }

        .brand-error-text {
            margin-top: 5px;
            font-size: 12px;
            color: #d9534f;
            font-weight: 600;
        }

        /* Feature Pills */
        .brand-feature-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .brand-feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 4px;
            border: 1px solid #ced1d4;
            background: #f9f9f9;
            color: #34383c;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin: 0;
            user-select: none;
            transition: all 0.15s ease;
        }

        .brand-feature-pill:hover {
            border-color: #428bca;
            background: #f4f8fc;
        }

        .brand-feature-pill input[type="checkbox"] {
            margin: 0;
            width: 15px;
            height: 15px;
            accent-color: #428bca;
            cursor: pointer;
        }

        .brand-feature-pill .brand-pill-icon {
            color: #777777;
            font-size: 13px;
        }

        .brand-feature-pill.is-checked {
            border-color: #428bca;
            background: #eef5fb;
            color: #2a6496;
        }

        .brand-feature-pill.is-checked .brand-pill-icon {
            color: #428bca;
        }

        /* Media & Banner Upload Cards */
        .brand-media-group {
            margin-bottom: 14px;
        }

        .brand-site-banner-box {
            border-radius: 5px;
            padding: 13px 14px 4px;
            margin-bottom: 14px;
            border: 1px solid #dbdee0;
            background: #f7f7f8;
        }

        .brand-site-banner-box.site-savers {
            border-left: 3px solid #428bca;
        }

        .brand-site-banner-box.site-eurasia {
            border-left: 3px solid #5bc0de;
        }

        .brand-site-banner-heading {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #34383c;
            margin-bottom: 10px;
        }

        .site-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .dot-savers {
            background: #428bca;
        }

        .dot-eurasia {
            background: #5bc0de;
        }

        .brand-upload-card {
            background: #ffffff;
            border: 1px solid #dbdee0;
            border-radius: 4px;
            padding: 11px;
            margin-bottom: 10px;
            transition: border-color 0.15s ease;
        }

        .brand-upload-card:hover {
            border-color: #428bca;
        }

        .brand-upload-card.has-image {
            border-color: #b9d7f0;
        }

        .brand-upload-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .brand-platform-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 3px;
            white-space: nowrap;
            border: 1px solid #dbdee0;
            background: #f7f7f8;
            color: #555555;
        }

        .badge-logo {
            background: #eef5fb;
            border-color: #cde2f5;
            color: #428bca;
        }

        .badge-web {
            background: #eef5fb;
            border-color: #cde2f5;
            color: #31708f;
        }

        .badge-app {
            background: #fcf8e3;
            border-color: #faebcc;
            color: #8a6d3b;
        }

        .brand-view-full-link {
            font-size: 11.5px;
            font-weight: 600;
            color: #428bca;
            text-decoration: none;
        }

        .brand-view-full-link:hover {
            color: #2a6496;
            text-decoration: underline;
        }

        .brand-dropzone {
            display: block;
            margin: 0;
            cursor: pointer;
            font-weight: normal;
        }

        .brand-file-input {
            display: none !important;
        }

        .brand-preview-box {
            height: 102px;
            border: 1px dashed #ced1d4;
            border-radius: 4px;
            background: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .brand-dropzone:hover .brand-preview-box {
            border-color: #428bca;
            background: #f4f8fc;
        }

        .brand-preview-box img {
            max-width: 100%;
            max-height: 94px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .brand-preview-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            color: #777777;
            font-size: 12px;
            text-align: center;
            padding: 8px;
        }

        .brand-preview-placeholder i {
            font-size: 22px;
            color: #999999;
        }

        .brand-upload-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 8px;
        }

        .brand-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 3px;
            background: #f7f7f8;
            border: 1px solid #ced1d4;
            color: #34383c;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .brand-dropzone:hover .brand-upload-btn {
            background: #428bca;
            border-color: #357ebd;
            color: #fff;
        }

        .brand-file-info {
            font-size: 11.5px;
            color: #777777;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Modal Footer */
        .brand-modal-footer {
            background: #f7f7f8;
            border-top: 1px solid #dbdee0;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .brand-btn-cancel {
            border-radius: 4px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #ced1d4;
            background: #fff;
            color: #34383c;
        }

        .brand-btn-submit {
            border-radius: 4px;
            padding: 7px 20px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #357ebd;
            background: #428bca;
            color: #fff;
        }

        .brand-btn-submit:hover,
        .brand-btn-submit:focus {
            background: #3071a9;
            border-color: #285e8e;
            color: #fff;
        }

        /* Table Banner Thumbnails */
        .brand-thumb-pair {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .brand-thumb-link {
            display: inline-block;
            border-radius: 3px;
            overflow: hidden;
            border: 1px solid #dbdee0;
            background: #fff;
            line-height: 0;
        }

        .brand-thumb-link img {
            width: 30px;
            height: 30px;
            object-fit: cover;
        }

        /* Redactor inside modern form */
        .brand-modern-form .redactor_box {
            border: 1px solid #ced1d4;
            border-radius: 4px;
            overflow: hidden;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Brands </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Brand List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('brands-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addBrandModalForm">
                                        <i class="fa fa-plus"></i> Add Brands </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o"></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            @can('brands-delete')
                                <li>
                                    <a href="#" id="delete" data-action="delete">
                                        <i class="fa fa-trash-o"></i> Delete
                                        Brands </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <form id="filter-form" action="{{ route('admin.brands.index') }}" method="GET">

                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ request()->per_page == '10' ? 'selected' : '' }}>10
                                            </option>
                                            <option value="25" {{ request()->per_page == '25' ? 'selected' : '' }}>25
                                            </option>
                                            <option value="50" {{ request()->per_page == '50' ? 'selected' : '' }}>50
                                            </option>
                                            <option value="100" {{ request()->per_page == '100' ? 'selected' : '' }}>100
                                            </option>
                                        </select>
                                    </div>
                                </th>

                                <th style="width: 300px"></th>
                                <th style="width: 300px"></th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                            onkeyup="getProductsByFilter()" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search By name or slug"
                                            autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th style="min-width:45px; width: 45px; text-align: center;">
                                        Logo
                                    </th>
                                    <th style="min-width:85px; width: 85px; text-align: center;">
                                        Banner <small>(Savers)</small>
                                    </th>
                                    <th style="min-width:85px; width: 85px; text-align: center;">
                                        Banner <small>(Eurasia)</small>
                                    </th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Code</th>
                                    <th>Status <small>(Savers Pharma)</small></th>
                                    <th>Status <small>(Eurasia)</small> </th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @php
                                    $noImage = asset('admin/images/no_image.png');
                                    $resolveTableImage = static function ($rawValue) use ($noImage): string {
                                        $path = trim((string) $rawValue);
                                        if ($path === '') {
                                            return $noImage;
                                        }
                                        if (str_starts_with($path, 'http')) {
                                            return $path;
                                        }
                                        $relative = ltrim($path, '/');

                                        return $relative !== '' && is_file(public_path($relative))
                                            ? asset($relative)
                                            : $noImage;
                                    };
                                @endphp
                                @foreach ($brands as $brand)
                                    @php
                                        $brandLogoUrl = $resolveTableImage($brand->logo);
                                        $brandBannerUrl = $resolveTableImage($brand->banner);
                                        $brandBannerAppUrl = $resolveTableImage($brand->banner_app);
                                        $brandEuBannerUrl = $resolveTableImage($brand->eu_banner);
                                        $brandEuBannerAppUrl = $resolveTableImage($brand->eu_banner_app);
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $brandLogoUrl }}" data-toggle="lightbox" class="brand-thumb-link" title="Logo">
                                                    <img src="{{ $brandLogoUrl }}" alt="{{ $brand->brand_name }}"
                                                        onerror="this.onerror=null;this.src='{{ $noImage }}';if(this.parentElement.tagName==='A'){this.parentElement.href='{{ $noImage }}';}">
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="brand-thumb-pair">
                                                    <a href="{{ $brandBannerUrl }}" data-toggle="lightbox" class="brand-thumb-link tip" title="Savers Banner (Web)">
                                                        <img src="{{ $brandBannerUrl }}" alt="{{ $brand->brand_name }}"
                                                            onerror="this.onerror=null;this.src='{{ $noImage }}';if(this.parentElement.tagName==='A'){this.parentElement.href='{{ $noImage }}';}">
                                                    </a>
                                                    <a href="{{ $brandBannerAppUrl }}" data-toggle="lightbox" class="brand-thumb-link tip" title="Savers Banner (App)">
                                                        <img src="{{ $brandBannerAppUrl }}" alt="{{ $brand->brand_name }}"
                                                            onerror="this.onerror=null;this.src='{{ $noImage }}';if(this.parentElement.tagName==='A'){this.parentElement.href='{{ $noImage }}';}">
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="brand-thumb-pair">
                                                    <a href="{{ $brandEuBannerUrl }}" data-toggle="lightbox" class="brand-thumb-link tip" title="Eurasia Banner (Web)">
                                                        <img src="{{ $brandEuBannerUrl }}" alt="{{ $brand->brand_name }}"
                                                            onerror="this.onerror=null;this.src='{{ $noImage }}';if(this.parentElement.tagName==='A'){this.parentElement.href='{{ $noImage }}';}">
                                                    </a>
                                                    <a href="{{ $brandEuBannerAppUrl }}" data-toggle="lightbox" class="brand-thumb-link tip" title="Eurasia Banner (App)">
                                                        <img src="{{ $brandEuBannerAppUrl }}" alt="{{ $brand->brand_name }}"
                                                            onerror="this.onerror=null;this.src='{{ $noImage }}';if(this.parentElement.tagName==='A'){this.parentElement.href='{{ $noImage }}';}">
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="sorting_1">{{ $brand->brand_name }}</td>
                                        <td>{{ $brand->slug }}</td>
                                        <td>{{ $brand->code }}</td>
                                        <td class="text-center">
                                            @if ($brand->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($brand->status_2 == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            @if ($brand->status == 0)
                                                                <a href="{{ route('admin.brand.publish', $brand->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> Publish <small>(Savers Pharma)</small>
                                                                </a>
                                                            @else
                                                                <a href="{{ route('admin.brand.unpublish', $brand->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish <small>(Savers Pharma)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            @if ($brand->status_2 == 0)
                                                                <a href="{{ route('admin.brand.publish.eurasia', $brand->id) }}">
                                                                    <i class="fa fa-toggle-off"></i>
                                                                    Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a href="{{ route('admin.brand.unpublish.eurasia', $brand->id) }}">
                                                                    <i class="fa fa-toggle-on"></i>
                                                                    UnPublish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        @can('brands-edit')
                                                            <li>
                                                                <a href="" onclick="editBrandModal({{ $brand->id }})"
                                                                    data-toggle="modal" data-target="#modalEditBrandForm"
                                                                    class="tip" data-original-title="Edit Brand"><i
                                                                        class="fa fa-edit"></i> Edit Brand
                                                                </a>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-6"></div>
                <div class="text-right col-sm-6 col-md-6"> {{ $brands->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addBrandModalForm" tabindex="-1" role="dialog" aria-labelledby="addBrandModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg brand-modern-modal" role="document">
            <div class="modal-content">
                <div class="modal-header brand-modal-header">
                    <div class="brand-modal-header-left">
                        <span class="brand-modal-badge"><i class="fa fa-plus-circle"></i></span>
                        <div>
                            <h4 class="modal-title" id="addBrandModalLabel">Add Brand</h4>
                            <p class="brand-modal-subtitle">Fields marked with * are required</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('admin.brands.store') }}" id="brand_form" method="POST"
                    enctype="multipart/form-data" class="brand-modern-form">
                    @csrf
                    <div class="modal-body brand-modal-body">
                        {{-- Section 1: Visibility & Ordering --}}
                        @include('admin.pages.settings.brands.feature-for', [
                            'featureForm' => 'add',
                            'selectedFeatures' => [],
                            'showingOrderSa' => null,
                            'showingOrderEur' => null,
                        ])

                        {{-- Section 2: Brand Information --}}
                        <div class="brand-form-section">
                            <div class="brand-section-header">
                                <span class="brand-section-icon"><i class="fa fa-tag"></i></span>
                                <div>
                                    <h5 class="brand-section-title">Brand Information</h5>
                                    <p class="brand-section-subtitle">Core identity, URL slug, and brand overview</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-5">
                                    <div class="brand-field-group">
                                        <label class="brand-label" for="brand_name">Name <span class="brand-required">*</span></label>
                                        <input type="text" name="brand_name" id="brand_name"
                                            class="form-control brand-input validate" placeholder="Enter brand name" required>
                                        <div class="brand-error-text" id="brand_name_error"></div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="brand-field-group">
                                        <label class="brand-label" for="slug">Slug <span class="brand-required">*</span></label>
                                        <input type="text" name="slug" id="slug"
                                            class="form-control brand-input validate" placeholder="brand-slug" required>
                                        <div class="brand-error-text" id="slug_error"></div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="brand-field-group">
                                        <label class="brand-label" for="add_code">Code</label>
                                        <input type="text" id="add_code" name="code"
                                            class="form-control brand-input validate" placeholder="e.g. BR-01">
                                    </div>
                                </div>
                            </div>

                            <div class="brand-field-group" style="margin-bottom: 0;">
                                <label class="brand-label" for="logo_description">Description</label>
                                <textarea name="logo_description" id="logo_description" rows="4"
                                    class="form-control brand-input"
                                    placeholder="Write a short description about this brand..."></textarea>
                            </div>
                        </div>

                        {{-- Section 3: Brand Logo & Banners --}}
                        <div class="brand-form-section">
                            <div class="brand-section-header">
                                <span class="brand-section-icon"><i class="fa fa-picture-o"></i></span>
                                <div>
                                    <h5 class="brand-section-title">Brand Logo &amp; Banners</h5>
                                    <p class="brand-section-subtitle">Uploaded images keep their original resolution (JPG, PNG, WEBP, GIF, SVG &mdash; max 5 MB)</p>
                                </div>
                            </div>

                            {{-- Brand Logo --}}
                            <div class="brand-media-group">
                                <div class="brand-upload-card">
                                    <div class="brand-upload-card-top">
                                        <label class="brand-label" for="add_logo" style="margin: 0;">Logo</label>
                                        <span class="brand-platform-badge badge-logo"><i class="fa fa-certificate"></i> Brand Logo</span>
                                    </div>
                                    <label class="brand-dropzone">
                                        <input type="file" id="add_logo" name="logo" class="brand-file-input js-brand-image-input"
                                            accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                        <div class="brand-preview-box">
                                            <img src="" alt="Logo preview" class="js-brand-preview-img" style="display:none;">
                                            <div class="brand-preview-placeholder js-brand-preview-placeholder">
                                                <i class="fa fa-cloud-upload"></i>
                                                <span>Click to upload brand logo</span>
                                            </div>
                                        </div>
                                        <div class="brand-upload-meta">
                                            <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> Choose File</span>
                                            <span class="brand-file-info js-brand-file-info">No file selected</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Savers Pharma Banners --}}
                            <div class="brand-site-banner-box site-savers">
                                <div class="brand-site-banner-heading">
                                    <span class="site-dot dot-savers"></span> Savers Pharma Banners
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="brand-upload-card">
                                            <div class="brand-upload-card-top">
                                                <label class="brand-label" for="add_banner" style="margin: 0;">Banner Photo (Savers Pharma)</label>
                                                <span class="brand-platform-badge badge-web"><i class="fa fa-desktop"></i> Web</span>
                                            </div>
                                            <label class="brand-dropzone">
                                                <input type="file" id="add_banner" name="banner" class="brand-file-input js-brand-image-input"
                                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                                <div class="brand-preview-box">
                                                    <img src="" alt="Savers Banner preview" class="js-brand-preview-img" style="display:none;">
                                                    <div class="brand-preview-placeholder js-brand-preview-placeholder">
                                                        <i class="fa fa-picture-o"></i>
                                                        <span>Upload Savers web banner</span>
                                                    </div>
                                                </div>
                                                <div class="brand-upload-meta">
                                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> Choose</span>
                                                    <span class="brand-file-info js-brand-file-info">No file selected</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="brand-upload-card">
                                            <div class="brand-upload-card-top">
                                                <label class="brand-label" for="add_banner_app" style="margin: 0;">Banner Photo (Savers Pharma) App</label>
                                                <span class="brand-platform-badge badge-app"><i class="fa fa-mobile"></i> App</span>
                                            </div>
                                            <label class="brand-dropzone">
                                                <input type="file" id="add_banner_app" name="banner_app" class="brand-file-input js-brand-image-input"
                                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                                <div class="brand-preview-box">
                                                    <img src="" alt="Savers App Banner preview" class="js-brand-preview-img" style="display:none;">
                                                    <div class="brand-preview-placeholder js-brand-preview-placeholder">
                                                        <i class="fa fa-mobile"></i>
                                                        <span>Upload Savers app banner</span>
                                                    </div>
                                                </div>
                                                <div class="brand-upload-meta">
                                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> Choose</span>
                                                    <span class="brand-file-info js-brand-file-info">No file selected</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Eurasia Banners --}}
                            <div class="brand-site-banner-box site-eurasia" style="margin-bottom: 0;">
                                <div class="brand-site-banner-heading">
                                    <span class="site-dot dot-eurasia"></span> Eurasia Banners
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="brand-upload-card">
                                            <div class="brand-upload-card-top">
                                                <label class="brand-label" for="add_eu_banner" style="margin: 0;">Banner Photo (Eurasia)</label>
                                                <span class="brand-platform-badge badge-web"><i class="fa fa-desktop"></i> Web</span>
                                            </div>
                                            <label class="brand-dropzone">
                                                <input type="file" id="add_eu_banner" name="eu_banner" class="brand-file-input js-brand-image-input"
                                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                                <div class="brand-preview-box">
                                                    <img src="" alt="Eurasia Banner preview" class="js-brand-preview-img" style="display:none;">
                                                    <div class="brand-preview-placeholder js-brand-preview-placeholder">
                                                        <i class="fa fa-picture-o"></i>
                                                        <span>Upload Eurasia web banner</span>
                                                    </div>
                                                </div>
                                                <div class="brand-upload-meta">
                                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> Choose</span>
                                                    <span class="brand-file-info js-brand-file-info">No file selected</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="brand-upload-card">
                                            <div class="brand-upload-card-top">
                                                <label class="brand-label" for="add_eu_banner_app" style="margin: 0;">Banner Photo (Eurasia) App</label>
                                                <span class="brand-platform-badge badge-app"><i class="fa fa-mobile"></i> App</span>
                                            </div>
                                            <label class="brand-dropzone">
                                                <input type="file" id="add_eu_banner_app" name="eu_banner_app" class="brand-file-input js-brand-image-input"
                                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                                <div class="brand-preview-box">
                                                    <img src="" alt="Eurasia App Banner preview" class="js-brand-preview-img" style="display:none;">
                                                    <div class="brand-preview-placeholder js-brand-preview-placeholder">
                                                        <i class="fa fa-mobile"></i>
                                                        <span>Upload Eurasia app banner</span>
                                                    </div>
                                                </div>
                                                <div class="brand-upload-meta">
                                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> Choose</span>
                                                    <span class="brand-file-info js-brand-file-info">No file selected</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 4: SEO & Meta Details --}}
                        <div class="brand-form-section" style="margin-bottom: 0;">
                            <div class="brand-section-header">
                                <span class="brand-section-icon"><i class="fa fa-search"></i></span>
                                <div>
                                    <h5 class="brand-section-title">SEO &amp; Meta Information</h5>
                                    <p class="brand-section-subtitle">Optional search engine metadata for brand pages</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="brand-field-group">
                                        <label class="brand-label" for="meta_title">Meta Title</label>
                                        <input type="text" name="meta_title" id="meta_title"
                                            class="form-control brand-input validate" placeholder="SEO page title">
                                        @error('meta_title')
                                            <div class="brand-error-text">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="brand-field-group">
                                        <label class="brand-label" for="meta_keyword">Meta Keyword</label>
                                        <input type="text" name="meta_keyword" id="meta_keyword"
                                            class="form-control brand-input validate" placeholder="keyword1, keyword2">
                                        @error('meta_keyword')
                                            <div class="brand-error-text">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="brand-field-group" style="margin-bottom: 0;">
                                <label class="brand-label" for="meta_description">Meta Description</label>
                                <textarea name="meta_description" id="meta_description" rows="2"
                                    class="form-control brand-input skip"
                                    placeholder="Brief meta description for search engines..."></textarea>
                                @error('meta_description')
                                    <div class="brand-error-text">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer brand-modal-footer">
                        <button type="button" class="btn btn-default brand-btn-cancel" data-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary brand-btn-submit">
                            <i class="fa fa-plus"></i> Add Brand
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditBrandForm" tabindex="-1" role="dialog" aria-labelledby="editBrandModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg brand-modern-modal" role="document">
            <div class="modal-content">
                <div class="modal-header brand-modal-header">
                    <div class="brand-modal-header-left">
                        <span class="brand-modal-badge"><i class="fa fa-pencil"></i></span>
                        <div>
                            <h4 class="modal-title" id="editBrandModalLabel">Edit Brand</h4>
                            <p class="brand-modal-subtitle">Update brand details, banners, and SEO settings</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                {{-- Start Update Modal Content --}}
                <div id="UpdateBrandFormModal">
                </div>
                {{-- End Update Modal Content --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}

    <div class="modal fade" id="deactiveModal" tabindex="-1" role="dialog" aria-labelledby="deactiveModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Deactive</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.brand.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="brand_id" id="deactive_brand_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the brand?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Deactivate" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="activeModal" tabindex="-1" role="dialog" aria-labelledby="activeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Active</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.brand.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="brand_id" id="active_brand_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the brand?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="1" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Activate" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function editBrandModal(brandId) {
            $("#UpdateBrandFormModal").html(
                '<div style="padding:48px 24px; text-align:center; color:#777777;">' +
                '<i class="fa fa-spinner fa-spin fa-2x" style="color:#428bca;"></i>' +
                '<div style="margin-top:10px; font-size:13px; font-weight:600;">Loading brand details...</div>' +
                '</div>'
            );

            $.ajax({
                url: '{{ URL::route('admin.brands.edit', 'brandId') }}',
                type: 'GET',
                data: {
                    id: brandId
                },
            })
                .done(function (data) {
                    $("#UpdateBrandFormModal").html(data.html);
                })
                .fail(function () {
                    $("#UpdateBrandFormModal").html(
                        '<div style="padding:36px 24px; text-align:center; color:#dc2626; font-weight:600;">' +
                        '<i class="fa fa-exclamation-triangle"></i> Server not responding. Please try again.' +
                        '</div>'
                    );
                });
        }

        // Toggle active state on Feature For pills (works for both Add & AJAX Edit modals)
        $(document).on('change', '.js-brand-feature-checkbox', function () {
            $(this).closest('.brand-feature-pill').toggleClass('is-checked', $(this).is(':checked'));
        });

        // Live preview + original resolution readout for uploaded images
        $(document).on('change', '.js-brand-image-input', function () {
            var file = this.files && this.files[0] ? this.files[0] : null;
            var $card = $(this).closest('.brand-upload-card');
            var $img = $card.find('.js-brand-preview-img');
            var $placeholder = $card.find('.js-brand-preview-placeholder');
            var $info = $card.find('.js-brand-file-info');

            if (!file) {
                return;
            }

            var sizeKb = Math.max(1, Math.round(file.size / 1024));
            var objectUrl = URL.createObjectURL(file);

            $img.attr('src', objectUrl).show();
            $placeholder.hide();
            $card.addClass('has-image');
            $info.text(file.name + ' (' + sizeKb + ' KB)');

            var probe = new Image();
            probe.onload = function () {
                if (probe.naturalWidth && probe.naturalHeight) {
                    $info.text(probe.naturalWidth + ' \u00D7 ' + probe.naturalHeight + ' px \u2022 ' + sizeKb + ' KB');
                }
            };
            probe.src = objectUrl;
        });

        var addSlugTimer = null;
        var addNameTimer = null;

        $("#brand_name").on('keyup', function () {
            var rawName = $(this).val();
            var slugText = rawName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');

            clearTimeout(addSlugTimer);
            addSlugTimer = setTimeout(function () {
                if (!slugText) {
                    $("#slug").val('');
                    return;
                }
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'slug',
                        colum_value: slugText
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function (res) {
                        if (res == 0) {
                            $("#slug").val(slugText);
                        } else {
                            $("#slug").val(slugText + '-' + (Math.floor(Math.random() * 5) + 1));
                        }
                        $("#slug_error").html('');
                    }
                });
            }, 600);

            clearTimeout(addNameTimer);
            addNameTimer = setTimeout(function () {
                if (!rawName) {
                    $("#brand_name_error").html('');
                    return;
                }
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.brand_name') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'brand_name',
                        colum_value: rawName
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function (res) {
                        if (res == 0) {
                            $("#brand_name_error").html('');
                        } else {
                            $("#brand_name_error").html('<strong>' + $('<div>').text(rawName).html() + '</strong> has already been used.');
                        }
                    }
                });
            }, 600);
        });

        $("#slug").on('keyup', function () {
            var slugText = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            clearTimeout(addSlugTimer);
            addSlugTimer = setTimeout(function () {
                if (!slugText) {
                    $("#slug_error").html('');
                    return;
                }
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'slug',
                        colum_value: slugText
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function (res) {
                        if (res == 0) {
                            $("#slug").val(slugText);
                            $("#slug_error").html('');
                        } else {
                            $("#slug_error").html('<strong>' + $('<div>').text(slugText).html() + '</strong> has already been used.');
                        }
                    }
                });
            }, 600);
        });

        function getBrandID(brandID) {
            $('#deactive_brand_id').val(brandID);
            $('#active_brand_id').val(brandID);
        }

        $(document).ready(function () {
            $('#example').DataTable({
                responsive: true
            });
        });

        function getProductsByFilter() {
            setTimeout(() => {
                $('#filter-form').submit();
            }, 2000);
        }
    </script>
@endpush

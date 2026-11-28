@extends('admin.layouts.master')
@section('title')
    Medicine Product List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">Medicine Products List</li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-medkit"></i>Medicine Products
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('medicine-products-create')
                                <li>
                                    <a href="{{ route('admin.medicine-products.create') }}">
                                        <i class="fa fa-plus"></i> Add Medicine Product </a>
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
                    <p class="introtext">Please use the table below to navigate or filter the results.</p>
                    @include('admin.alert_message')
                    <div class="">
                        <form id="filter-form" action="{{ route('admin.medicine-products.index') }}" method="GET">
                            <div class="row" style="margin-bottom: 15px;">
                                <div class="col-md-3" style="margin-bottom: 10px;">
                                    <label>Search</label>
                                    <input type="text" name="keyword" value="{{ $keyword }}"
                                        id="keyword" class="form-control" placeholder="Search by name or SKU"
                                        autocomplete="off">
                                </div>
                                <div class="col-md-2" style="margin-bottom: 10px;">
                                    <label>Generic</label>
                                    <select class="form-control select-filter" name="generic_id" id="filter_generic_id">
                                        <option value="">All Generics</option>
                                        @foreach ($generics as $generic)
                                            <option value="{{ $generic->id }}" {{ (string) ($filters['generic_id'] ?? '') === (string) $generic->id ? 'selected' : '' }}>{{ $generic->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2" style="margin-bottom: 10px;">
                                    <label>Product Form</label>
                                    <select class="form-control select-filter" name="product_form_id" id="filter_product_form_id">
                                        <option value="">All Forms</option>
                                        @foreach ($productForms as $form)
                                            <option value="{{ $form->id }}" {{ (string) ($filters['product_form_id'] ?? '') === (string) $form->id ? 'selected' : '' }}>{{ $form->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2" style="margin-bottom: 10px;">
                                    <label>Brand</label>
                                    <select class="form-control select-filter" name="brand_id" id="filter_brand_id">
                                        <option value="">All Brands</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ (string) ($filters['brand_id'] ?? '') === (string) $brand->id ? 'selected' : '' }}>{{ $brand->brand_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2" style="margin-bottom: 10px;">
                                    <label>Cold Chain</label>
                                    <select class="form-control" name="cold_chain" id="filter_cold_chain">
                                        <option value="">All</option>
                                        <option value="1" {{ ($filters['cold_chain'] ?? '') === '1' ? 'selected' : '' }}>Cold Chain</option>
                                        <option value="0" {{ ($filters['cold_chain'] ?? '') === '0' ? 'selected' : '' }}>Cold Chain Free</option>
                                    </select>
                                </div>
                                <div class="col-md-2" style="margin-bottom: 10px;">
                                    <label>Status</label>
                                    <select class="form-control" name="status" id="filter_status">
                                        <option value="">All</option>
                                        <option value="1" {{ ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>Unpublished</option>
                                    </select>
                                </div>
                                <div class="col-md-1" style="margin-bottom: 10px;">
                                    <label>Per Page</label>
                                    <select class="form-control" name="per_page" id="per_page">
                                        <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                        <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Search</button>
                                    <a href="{{ route('admin.medicine-products.index') }}" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i> Reset</a>
                                </div>
                            </div>
                        </form>
                        <table id="example" class="table table-bordered table-hover table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Image</th>
                                    <th>Sku</th>
                                    <th>Name</th>
                                    <th>Generic</th>
                                    <th>Product Form</th>
                                    <th>Pack Size</th>
                                    <th>Cold Chain</th>
                                    <th>Brand</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    @php
                                        $medicineImage = $product->resolveFeatureImage();
                                    @endphp
                                    <tr style="cursor:pointer;" onclick="handleMedicineRowClick(event, {{ $product->id }})">
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="js-no-row-click">
                                            <div class="text-center">
                                                @if ($medicineImage)
                                                    <a href="{{ $medicineImage['url'] }}" data-toggle="lightbox">
                                                        <img src="{{ $medicineImage['url'] }}" alt=""
                                                            style="width:30px; height:30px;">
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $product->sku }}</td>
                                        <td class="">{{ $product->name }}</td>
                                        <td class="">
                                            @if ($product->generic)
                                                <span class="label label-info">{{ $product->generic->name }}</span>
                                            @endif
                                        </td>
                                        <td class="">
                                            @if ($product->productForm)
                                                <span class="label label-default">{{ $product->productForm->name }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $product->pack_label ?? '-' }}</td>
                                        <td class="text-center">
                                            @if ($product->cold_chain)
                                                <span style="display:inline-flex; align-items:center; gap:5px; background:#e7f3fb; color:#1c7fb0; border:1px solid #bcdff5; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; white-space:nowrap;">
                                                    <i class="fa fa-tint"></i> Cold Chain
                                                </span>
                                            @else
                                                <span style="display:inline-flex; align-items:center; gap:5px; background:#fff6ea; color:#b96d0e; border:1px solid #f5dcb3; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; white-space:nowrap;">
                                                    <i class="fa fa-sun-o"></i> Cold Chain Free
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $product->brand ? $product->brand->brand_name : '' }}</td>
                                        <td class="text-center">
                                            @php
                                                $shPrice = $product->productPrices->where('warehouse_id', 1)->first();
                                            @endphp
                                            <strong>{{ $shPrice ? $shPrice->price : 0 }}</strong>
                                        </td>
                                        <td class="text-center">
                                            @if ($product->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="js-no-row-click">
                                            <div class="text-center">
                                                <div class="text-left btn-group">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.product.all-medecine-details', $product->id) }}">
                                                                <i class="fa fa-file-text"></i> Product All Details
                                                            </a>
                                                        </li>
                                                        @can('medicine-products-edit')
                                                            <li>
                                                                <a href="{{ route('admin.medicine-products.edit', $product->id) }}">
                                                                    <i class="fa fa-edit"></i>Edit Product
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        <li>
                                                            @if ($product->status == 0)
                                                                <a href="#"
                                                                    onclick="event.preventDefault(); document.getElementById('publish-form-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-toggle-off"></i> Publish
                                                                </a>
                                                                <form method="POST" id="publish-form-{{ $product->id }}"
                                                                    action="{{ route('admin.product.publish', $product->id) }}">
                                                                    {{ csrf_field() }}
                                                                </form>
                                                            @else
                                                                <a href="#"
                                                                    onclick="event.preventDefault(); document.getElementById('unpublish-form-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                                <form method="POST" id="unpublish-form-{{ $product->id }}"
                                                                    action="{{ route('admin.product.unpublish', $product->id) }}">
                                                                    {{ csrf_field() }}
                                                                </form>
                                                            @endif
                                                        </li>
                                                        @can('medicine-products-delete')
                                                            <li>
                                                                <a class="" href="#"
                                                                    onclick="
                                                                        var result = confirm('Are you sure you want to delete this record?');
                                                                        if(result){
                                                                        event.preventDefault();
                                                                        document.getElementById('delete-form-{{ $product->id }}').submit();
                                                                        }">
                                                                    <i class="fa fa-trash-o"></i>Delete Product
                                                                </a>
                                                                <form method="POST" id="delete-form-{{ $product->id }}"
                                                                    action="{{ route('admin.medicine-products.destroy', [$product->id]) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                </form>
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
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $products->links() }}</div>
                        </div>
                    </div>
                </div>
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
                    <h4 class="modal-title" id="myModalLabel">Medicine Product Details</h4>
                </div>
                <div class="modal-body">
                    <span id="details_content"></span>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function medicineProductDetails(productId) {
            $.ajax({
                url: '{{ route('admin.medicine-products.show', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
            })
                .done(function(data) {
                    $("#details_content").html(data.html);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                });
        }

        // Row is fully clickable and opens the same details popup as the
        // "Product Details" action, but clicks inside the image (lightbox)
        // or Actions dropdown must not also trigger it.
        function handleMedicineRowClick(event, productId) {
            if ($(event.target).closest('.js-no-row-click').length) {
                return;
            }

            medicineProductDetails(productId);
            $('#modalDetails').modal('show');
        }

        function getProductsByFilter() {
            $('#filter-form').submit();
        }

        $(document).ready(function() {
            $('.select-filter').select2();
            $('.select-filter, #filter_cold_chain, #filter_status, #per_page').on('change', getProductsByFilter);
        });
    </script>
@endpush

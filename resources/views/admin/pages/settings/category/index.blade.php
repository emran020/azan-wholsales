@extends('admin.layouts.master')
@section('title')
    Category List
@endsection
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Category List</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('categories-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#modalAddCategoryForm">
                                        <i class="fa fa-plus"></i> Add Category </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#" id="excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#" id="pdf">
                                    <i class="fa fa-file-pdf-o"></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="">
                                    <i class="fa fa-plus"></i>Add Category by CSV </a>
                            </li>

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

                    <div class="well well-sm" style="margin-bottom: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 15px;">
                        <form action="{{ route('admin.categories.index') }}" method="GET">
                            <div class="row">
                                <div class="col-sm-6 col-md-3" style="margin-bottom: 10px;">
                                    <label for="filter_search" style="font-size: 12px; font-weight: 600;">Search</label>
                                    <input type="text" name="search" id="filter_search" class="form-control"
                                        placeholder="Search by name, code or slug..." value="{{ request('search') }}"
                                        autocomplete="off">
                                </div>

                                <div class="col-sm-6 col-md-3" style="margin-bottom: 10px;">
                                    <label for="filter_parent_id" style="font-size: 12px; font-weight: 600;">Parent Category</label>
                                    <select name="parent_id" id="filter_parent_id" class="form-control">
                                        <option value="">All Categories</option>
                                        <option value="root" {{ request('parent_id') === 'root' ? 'selected' : '' }}>Main Categories Only</option>
                                        @foreach ($parent_categories as $parentCat)
                                            <option value="{{ $parentCat->id }}" {{ (string) request('parent_id') === (string) $parentCat->id ? 'selected' : '' }}>
                                                {{ Str::upper($parentCat->name) }}
                                            </option>
                                            @foreach ($parentCat->subcategories as $subCat)
                                                <option value="{{ $subCat->id }}" {{ (string) request('parent_id') === (string) $subCat->id ? 'selected' : '' }}>
                                                    &nbsp;&nbsp;&#10145; {{ $subCat->name }} ({{ $parentCat->name }})
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                    <label for="filter_has_products" style="font-size: 12px; font-weight: 600;">Products</label>
                                    <select name="has_products" id="filter_has_products" class="form-control">
                                        <option value="">All</option>
                                        <option value="with_products" {{ request('has_products') === 'with_products' ? 'selected' : '' }}>Has Products (&gt; 0)</option>
                                        <option value="without_products" {{ request('has_products') === 'without_products' ? 'selected' : '' }}>No Products (0)</option>
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                    <label for="filter_status" style="font-size: 12px; font-weight: 600;">Status (SaversPharma)</label>
                                    <select name="status" id="filter_status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Unpublish</option>
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                    <label for="filter_status_2" style="font-size: 12px; font-weight: 600;">Status (Eurasia)</label>
                                    <select name="status_2" id="filter_status_2" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status_2') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ request('status_2') === '0' ? 'selected' : '' }}>Unpublish</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 col-md-2" style="margin-bottom: 5px;">
                                    <label for="filter_sort" style="font-size: 12px; font-weight: 600;">Sort By</label>
                                    <select name="sort" id="filter_sort" class="form-control">
                                        <option value="id_desc" {{ request('sort', 'id_desc') === 'id_desc' ? 'selected' : '' }}>Latest</option>
                                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name (A–Z)</option>
                                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name (Z–A)</option>
                                        <option value="products_desc" {{ request('sort') === 'products_desc' ? 'selected' : '' }}>Most Products</option>
                                        <option value="products_asc" {{ request('sort') === 'products_asc' ? 'selected' : '' }}>Fewest Products</option>
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-2" style="margin-bottom: 5px;">
                                    <label for="filter_per_page" style="font-size: 12px; font-weight: 600;">Per Page</label>
                                    <select name="per_page" id="filter_per_page" class="form-control">
                                        @foreach ([25, 50, 100] as $n)
                                            <option value="{{ $n }}" {{ (int) ($per_page ?? 50) === $n ? 'selected' : '' }}>{{ $n }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-8" style="margin-bottom: 5px; padding-top: 23px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                        @if(request()->anyFilled(['search', 'parent_id', 'has_products', 'status', 'status_2', 'sort', 'per_page']))
                                            <a href="{{ route('admin.categories.index') }}" class="btn btn-default" style="margin-left: 5px;">
                                                <i class="fa fa-refresh"></i> Reset
                                            </a>
                                        @endif
                                    </div>
                                    <span style="font-size: 12px; color: #718096; font-weight: 600;">
                                        @if ($categories->total() > 0)
                                            Showing {{ $categories->firstItem() }} – {{ $categories->lastItem() }} of {{ $categories->total() }} categories
                                        @else
                                            0 categories found
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Cover Image </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Banner Image </th>
                                    <th>Category Code</th>
                                    <th>Category Name</th>
                                    <th>Slug</th>
                                    <th>Parent Category</th>
                                    <th style="text-align: center;">Products</th>
                                    <th>Status<small>(SaversPhrame)</small></th>
                                    <th>Status<small>(EurasiaSupplies)</small></th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $baseUrl = url('/');
                                @endphp
                                @forelse ($categories as $category)
                                    @php
                                        //$categoryCoverUrl = str_starts_with((string) $category->cover_photo, 'http') ? $category->cover_photo : ($baseUrl . $category->cover_photo ?: public_path('admin/images/no_image.png'));
                                        //$categoryBannerUrl = str_starts_with((string) $category->banner_photo, 'http') ? $category->banner_photo : ($baseUrl . $category->banner_photo ?: public_path('admin/images/no_image.png'));
                                        $categoryCoverUrl = $category->cover_photo ? $category->cover_photo : asset('admin/images/no_image.png');
                                        $categoryBannerUrl = $category->banner_photo ? $category->banner_photo : asset('admin/images/no_image.png');
                                    @endphp
                                    <tr>
                                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ $categoryCoverUrl }}" data-toggle="lightbox"><img
                                                        src="{{ $categoryCoverUrl }}" alt=""
                                                        style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $categoryBannerUrl }}" data-toggle="lightbox"><img
                                                        src="{{ $categoryBannerUrl }}" alt=""
                                                        style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $category->code }}</td>
                                        <td class=" sorting_1">{{ $category->name }}</td>
                                        <td class="">{{ $category->slug }}</td>
                                        @if ($category->parent_id != '')
                                            @if ($category->parent)
                                                <td>{{ $category->parent->name }}</td>
                                            @else
                                                <td>Parent Category Deleted</td>
                                            @endif
                                        @else
                                            <td> </td>
                                        @endif
                                        @php
                                            $productCount = (int) ($category->products_count ?? 0);
                                        @endphp
                                        <td class="text-center">
                                            <button type="button"
                                                    class="js-show-category-products"
                                                    data-category-id="{{ $category->id }}"
                                                    data-url="{{ route('admin.categories.show', $category->id) }}"
                                                    data-category-name="{{ $category->name }}"
                                                    style="background:{{ $productCount > 0 ? '#ebf4ff' : '#edf2f7' }}; color:{{ $productCount > 0 ? '#2b6cb0' : '#718096' }}; border:1px solid {{ $productCount > 0 ? '#bee3f8' : '#e2e8f0' }}; font-size:11px; font-weight:700; padding:3px 11px; border-radius:20px; cursor:pointer; display:inline-flex; align-items:center; gap:5px;"
                                                    title="Show Products ({{ $productCount }})">
                                                <i class="fa fa-cubes"></i> <span class="js-category-product-count">{{ $productCount }}</span>
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            @if ($category->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($category->status_2 == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="#"
                                                               class="js-show-category-products"
                                                               data-category-id="{{ $category->id }}"
                                                               data-url="{{ route('admin.categories.show', $category->id) }}"
                                                               data-category-name="{{ $category->name }}">
                                                                <i class="fa fa-eye"></i> Show Products (<span class="js-category-product-count">{{ $productCount }}</span>)
                                                            </a>
                                                        </li>
                                                        <li>
                                                            @if ($category->status == 0)
                                                                <a href="{{ route('admin.category.publish', $category->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> Publish <small>(SaversPharma)</small>
                                                                </a>
                                                            @else
                                                                <a href="{{ route('admin.category.unpublish', $category->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish <small>(SaversPharma)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            @if ($category->status_2 == 0)
                                                                <a
                                                                    href="{{ route('admin.category.publish.eurasia', $category->id) }}">
                                                                    <i class="fa fa-toggle-off"></i>
                                                                    Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.category.unpublish.eurasia', $category->id) }}">
                                                                    <i class="fa fa-toggle-on"></i>
                                                                    UnPublish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        @can('categories-edit')
                                                            <li>
                                                                <a href="" onclick="editCatModal({{ $category->id }})"
                                                                    data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                                    data-original-title="Edit Category"><i
                                                                        class="fa fa-edit"></i>Edit Category</a>
                                                            </li>
                                                        @endcan
                                                        @can('categories-delete')
                                                            <li>
                                                                <a class="" href="#"
                                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $category->id }}').submit();}">
                                                                    <i class="fa fa-trash-o"></i>Delete Category</a>

                                                                <form method="POST" id="delete-form-{{ $category->id }}"
                                                                    action="{{ route('admin.categories.destroy', [$category->id]) }}">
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
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center" style="padding: 28px; color: #718096;">
                                            No categories found matching your filter criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $categories->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAddCategoryForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Categories</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>

                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">
                                        Category Name
                                    </label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="slug">Slug </label>
                                    <input type="text" id="slug" name="slug" class="form-control validate" required>
                                    @error('slug')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="error-msg" id="slug_error"></div>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_title">Meta Title </label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword
                                    </label>
                                    <input type="text" name="meta_keyword" id="meta_keyword" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_description">Meta
                                        Description</label>
                                    <input type="text" name="meta_description" id="meta_description" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo">Cover Photo </label>
                                    <input type="file" value="" id="cover_photo" name="cover_photo"
                                        class="form-control validate">
                                    @error('cover_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo_description">Cover
                                        Description</label>
                                    <input type="text" id="cover_photo_description" name="cover_photo_description"
                                        class="form-control">
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="web_id">Website *</label>
                                    <select id="web_id" name="web_id" class="form-control" required>
                                        <option value="1" selected>SaversPharma</option>
                                        <option value="2">EurasiaSupplies</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="parent_id">Parent Category</label>

                                    <select id="parent_id" name="parent_id" class="form-control select">
                                        <option value="">Select Category</option>

                                        @forelse($parent_categories->where('status', 1) as $category)
                                            <option value="{{ $category->id }}"> <strong>
                                                    {{ Str::upper($category->name) }}</strong></option>

                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">

                                                @forelse($category->subcategories->where('status', 1) as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                                    </option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </select>

                                    <script type="text/template" id="savers_parent_options">
                                        <option value="">Select Category</option>
                                        @forelse($parent_categories->where('status', 1) as $category)
                                            <option value="{{ $category->id }}"><strong>{{ Str::upper($category->name) }}</strong></option>
                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                                @forelse($category->subcategories->where('status', 1) as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </script>

                                    <script type="text/template" id="eurasia_parent_options">
                                        <option value="">Select Category</option>
                                        @forelse($parent_categories->where('status_2', 1) as $category)
                                            <option value="{{ $category->id }}"><strong>{{ Str::upper($category->name) }}</strong></option>
                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                                @forelse($category->subcategories->where('status_2', 1) as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </script>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu">Top Menu </label>
                                    <select id="top_menu" name="top_menu" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu_2">Top Menu
                                        (EurasiaSupplies)</label>
                                    <select id="top_menu_2" name="top_menu_2" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category">Home View
                                        Category</label>
                                    <select id="home_view_category" name="home_view_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category_2">Home View
                                        (EurasiaSupplies)
                                        Category</label>
                                    <select id="home_view_category_2" name="home_view_category_2" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category">Special
                                        Category</label>
                                    <select id="special_category" name="special_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category_image">Special
                                        Category Image </label>
                                    <input type="file" value="" id="special_category_image" name="special_category_image"
                                        class="form-control">
                                    @error('special_category_image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo">Banner Photo
                                    </label>
                                    <input type="file" value="" id="banner_photo" name="banner_photo" class="form-control">
                                    @error('banner_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo_description">Banner
                                        Description</label>
                                    <input type="text" id="banner_photo_description" name="banner_photo_description"
                                        class="form-control">
                                </div>
                            </div>

                        </div>


                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateCateModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}

    {{-- Category Products Modal --}}
    <style>
        .select2-drop, .select2-dropdown { z-index: 9999 !important; }
        #categoryProductsModal .modal-body {
            max-height: 74vh;
            overflow-y: auto;
        }
        #categoryProductsModal .category-table-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            max-width: 220px;
            max-height: 72px;
            overflow-y: auto;
            padding-right: 2px;
        }
    </style>
    <div class="modal fade" id="categoryProductsModal" role="dialog" aria-labelledby="categoryProductsModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="width:94%; max-width:1080px;">
            <div class="modal-content" style="border-radius:12px; overflow:hidden; border:none;">
                <div class="modal-header" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); border:none; padding:15px 20px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:.9; font-size:22px;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="categoryProductsModalTitle" style="color:#fff; font-weight:700; font-size:16px; margin:0;">
                        <i class="fa fa-cubes"></i> Products of <span id="categoryProductsModalName">Category</span>
                    </h4>
                </div>
                <div class="modal-body" id="categoryProductsModalBody" style="padding:18px 20px;">
                    <div style="text-align:center; padding:35px; color:#718096;">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e2e8f0; padding:12px 20px; display:flex; justify-content:flex-end; align-items:center; gap:8px;">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius:7px; font-weight:600;">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function editCatModal(catId) {
            // console.log(brandId);
            $.ajax({
                url: '{{ URL::route('admin.categories.edit', 'catId') }}',
                type: 'GET',
                data: {
                    id: catId
                },

            })

                .done(function (data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateCateModal").html(data.html);
                    //console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }




        $("#web_id").on("change", function () {
            var webId = $(this).val();
            var optionsHtml = webId == "2"
                ? $("#eurasia_parent_options").html()
                : $("#savers_parent_options").html();

            var $parentSelect = $("#parent_id");
            if ($parentSelect.data("select2")) {
                $parentSelect.select2("destroy");
            }
            $parentSelect.html(optionsHtml).val("");
            $parentSelect.select2({ minimumResultsForSearch: 7 });
        });

        $("#name").keyup(function () {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'categories',
                    colum_name: 'slug',
                    colum_value: Text
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function (res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);

                    } else {

                        $("#slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                    }

                }
            });

        });
        $("#slug").keyup(function () {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'categories',
                    colum_name: 'slug',
                    colum_value: Text
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function (res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);
                        $("#slug_error").html(' ');
                    } else {

                        $("#slug_error").html('<b style="color:red;">' + Text +
                            '</b> has already been used<br/>');
                    }

                }
            });

        });

        function loadCategoryProductsModal(url, data) {
            var $body = $('#categoryProductsModalBody');
            $body.html('<div style="text-align:center; padding:35px; color:#718096;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');

            $.ajax({
                url: url,
                type: 'GET',
                data: data || {},
                dataType: 'json',
                success: function (res) {
                    if (res.category_name) {
                        $('#categoryProductsModalName').text(res.category_name);
                    }
                    $body.html(res.html || '<div class="alert alert-warning" style="margin:0;">No products found.</div>');
                },
                error: function () {
                    $body.html('<div class="alert alert-danger" style="margin:0;">Failed to load products for this category. Please try again.</div>');
                }
            });
        }

        $(document).on('click', '.js-show-category-products', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var url = $btn.data('url');
            var categoryName = $btn.data('category-name');

            $('#categoryProductsModalName').text(categoryName || 'Category');
            $('#categoryProductsModal').modal('show');

            loadCategoryProductsModal(url, {});
        });

        $(document).on('submit', '.js-category-products-search-form', function (e) {
            e.preventDefault();
            var $form = $(this);
            loadCategoryProductsModal($form.attr('action'), $form.serialize());
        });

        $(document).on('change', '.js-category-products-per-page', function () {
            var $form = $(this).closest('.js-category-products-search-form');
            loadCategoryProductsModal($form.attr('action'), $form.serialize());
        });

        $(document).on('click', '.js-category-products-reset', function (e) {
            e.preventDefault();
            var perPage = parseInt($('.js-category-products-per-page').val(), 10) || 15;
            loadCategoryProductsModal($(this).data('url'), perPage !== 15 ? { per_page: perPage } : {});
        });

        $(document).on('click', '#categoryProductsModalBody .js-category-products-pagination a', function (e) {
            e.preventDefault();
            var pageUrl = $(this).attr('href');
            if (pageUrl && pageUrl !== '#') {
                loadCategoryProductsModal(pageUrl, {});
            }
        });
    </script>
@endpush
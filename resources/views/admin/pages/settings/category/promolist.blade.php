@extends('admin.layouts.master')
@section('title')
    Category List
@endsection
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container {
            width: 100% !important;
        }
        .select2-container .select2-selection--single {
            height: 34px !important;
            border: 1px solid #ccc !important;
            border-radius: 0 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Promo Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Promo Category List</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('promo-categories-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAddCategoryForm">
                                    <i class="fa fa-plus"></i> Add Promo Category </a>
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
                                    <i class="fa fa-plus"></i>Add Slider Category by CSV </a>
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
                        <form action="{{ route('admin.category.promo_list') }}" method="GET">
                            <div class="row">
                                <div class="col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                    <label for="filter_web_id" style="font-size: 12px; font-weight: 600;">Web</label>
                                    <select name="web_id" id="filter_web_id" class="form-control">
                                        <option value="">All Websites</option>
                                        <option value="1" {{ request('web_id') === '1' ? 'selected' : '' }}>SaversPharma</option>
                                        <option value="2" {{ request('web_id') === '2' ? 'selected' : '' }}>Eurasia</option>
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-3" style="margin-bottom: 10px;">
                                    <label for="filter_category_id" style="font-size: 12px; font-weight: 600;">Category Name</label>
                                    <select name="category_id" id="filter_category_id" class="form-control">
                                        <option value="">All Categories</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                    <label for="filter_status" style="font-size: 12px; font-weight: 600;">Status</label>
                                    <select name="status" id="filter_status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Unpublish</option>
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-3" style="margin-bottom: 10px;">
                                    <label for="filter_search" style="font-size: 12px; font-weight: 600;">Search</label>
                                    <input type="text" name="search" id="filter_search" class="form-control"
                                        placeholder="Search by category name, URL, or position..." value="{{ request('search') }}" autocomplete="off">
                                </div>

                                <div class="col-sm-6 col-md-2" style="margin-bottom: 10px; padding-top: 23px;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-filter"></i> Filter
                                    </button>
                                    @if(request()->anyFilled(['web_id', 'category_id', 'status', 'search']))
                                        <a href="{{ route('admin.category.promo_list') }}" class="btn btn-default" style="margin-left: 5px;">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table id="promoTable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Web</th>
                                    <th>Cover Image </th>
                                    <th>Category Name</th>
                                    <th>Url</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $noImage = asset('admin/images/no_image.png');
                                @endphp
                                @foreach ($promoCategories as $slidercategory)
                                    @php
                                        $imagePath = $slidercategory->image;
                                        $promoCategoryImageUrl = $imagePath
                                            ? (str_starts_with((string) $imagePath, 'http') ? $imagePath : asset($imagePath))
                                            : $noImage;
                                    @endphp
                                    <tr>
                                        <td>{{ ($promoCategories->currentPage() - 1) * $promoCategories->perPage() + $loop->iteration }}</td>
                                        <td>
                                            @if ($slidercategory->web_id == 1)
                                                SaversPharma
                                            @elseif ($slidercategory->web_id == 2)
                                                Eurasia
                                            @endif
                                        </td>
                                        <td class="">

                                            <img src="{{ $promoCategoryImageUrl }}" alt="Promo Image"
                                                onerror="this.onerror=null;this.src='{{ $noImage }}';"
                                                class="img-fluid" style="width:50px; height:50px;">
                                        </td>

                                        <td class=" sorting_1">{{ $slidercategory->category?->name }}</td>
                                        <td class=" sorting_1">{{ $slidercategory->url }}</td>
                                        <td class="text-center">{{ $slidercategory->position_in_row }}</td>
                                        <td class="text-center">
                                            @if ($slidercategory->status == 1)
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
                                                            @if ($slidercategory->status == 0)
                                                                <a
                                                                    href="{{ route('admin.category.promo_publish', $slidercategory->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> Publish
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.category.promo_unpublish', $slidercategory->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        @can('promo-categories-edit')
                                                        <li>
                                                            <a href=""
                                                                onclick="editCatModal({{ $slidercategory->id }})"
                                                                data-toggle="modal" data-target="#modalEditForm"
                                                                class="tip" data-original-title="Edit Category"><i
                                                                    class="fa fa-edit"></i>Edit Category</a>

                                                        </li>
                                                        @endcan
                                                        @can('promo-categories-delete')
                                                        <li>
                                                            <a href="{{ route('admin.category.promo_delete', $slidercategory->id) }}"
                                                                onclick="return confirm('Are you sure to delete this category?')"
                                                                class="tip" data-original-title="Delete Category"><i
                                                                    class="fa fa-trash-o"></i>Delete Category</a>
                                                        </li>
                                                        @endcan

                                                        {{-- <li>
                                                            <a class="" href="#"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $category->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>Delete Category</a>

                                                            <form method="POST" id="delete-form-{{ $category->id }}"
                                                                action="{{ route('admin.categories.destroy', [$category->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li> --}}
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
                            <div class="text-right col-sm-6 col-md-6"> {{ $promoCategories->links() }}</div>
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
                    <h4 class="modal-title w-100 font-weight-bold">Add Promo Categories</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>

                <form action="{{ route('admin.category.promo_store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="web_id">Website *</label>
                                    <select name="web_id" id="web_id" class="form-control validate select input-xs" required>
                                        <option value="">Select Website</option>
                                        <option value="1" {{ old('web_id') == 1 ? 'selected' : '' }}>SaversPharma</option>
                                        <option value="2" {{ old('web_id') == 2 ? 'selected' : '' }}>Eurasia</option>
                                    </select>
                                    @error('web_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="category_id">
                                        Category Name *
                                    </label>
                                    @php
                                        if ((int) old('web_id') === 1) {
                                            $initialPromoCategories = $categories->where('status', 1);
                                        } elseif ((int) old('web_id') === 2) {
                                            $initialPromoCategories = $categories->where('status_2', 1);
                                        } else {
                                            $initialPromoCategories = collect();
                                        }
                                    @endphp
                                    <select name="category_id" id="category_id" class="form-control select2" required>
                                        <option value="" selected disabled>Select Category</option>
                                        @foreach ($initialPromoCategories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <script type="text/template" id="empty_promo_category_options">
                                        <option value="" selected disabled>Select Category</option>
                                    </script>

                                    <script type="text/template" id="savers_promo_category_options">
                                        <option value="" selected disabled>Select Category</option>
                                        @foreach ($categories->where('status', 1) as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </script>

                                    <script type="text/template" id="eurasia_promo_category_options">
                                        <option value="" selected disabled>Select Category</option>
                                        @foreach ($categories->where('status_2', 1) as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </script>

                                    @error('category_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="image">Image </label>
                                    <input type="file" value="" id="image" name="image"
                                        class="form-control validate">
                                    @error('image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="url"> Url</label>
                                    <input type="text" id="url" name="url" class="form-control" value="{{ old('url') }}">
                                    @error('url')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Promo Category</button>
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
                <div class="modal-body">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                    <div id="UpdateCateModal" class="form-group"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            function initPromoCategorySelect2() {
                $('#category_id').select2({
                    placeholder: "Select or search a category",
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#modalAddCategoryForm')
                });
            }

            initPromoCategorySelect2();

            $('#filter_category_id').select2({
                width: '100%'
            });

            $('#web_id').on('change', function() {
                const webId = $(this).val();
                let optionsHtml = $('#empty_promo_category_options').html();
                if (webId == '1') {
                    optionsHtml = $('#savers_promo_category_options').html();
                } else if (webId == '2') {
                    optionsHtml = $('#eurasia_promo_category_options').html();
                }

                const $catSelect = $('#category_id');
                if ($catSelect.data('select2')) {
                    $catSelect.select2('destroy');
                }
                $catSelect.html(optionsHtml).val('');
                initPromoCategorySelect2();
            });

            // Handle the selected value
            $('#category_id').on('change', function() {
                const selectedCategory = $(this).val();
                console.log("Selected Category ID:", selectedCategory);
            });
        });
    </script>



    <script>
        function editCatModal(catId) {
            let url = "{{ route('admin.category.promo_edit', ':id') }}";
            url = url.replace(':id', catId);

            $.ajax({
                url: url,
                type: 'GET'
            })
            .done(function(data) {
                $("#UpdateCateModal").html(data.html);
            })
            .fail(function() {
                alert("server not responding....");
            });
        }



        $("#name").keyup(function() {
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
                success: function(res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);

                    } else {

                        $("#slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                    }

                }
            });

        });
        $("#slug").keyup(function() {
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
                success: function(res) {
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
    </script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Product Color
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Product Color</a></li>
                <li class="active">Product Color List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Product Color</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('color-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addColorModalForm">
                                        <i class="fa fa-plus"></i> Add Product Color </a>
                                </li>
                            @endcan
                            @can('color-delete')
                                <li class="divider"></li>
                                <li>
                                    <a href="#" id="delete" data-action="delete">
                                        <i class="fa fa-trash-o"></i> Delete Product Color </a>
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
                    <form id="filter-form" action="{{ route('admin.productcolor.index') }}" method="GET">
                        <table class="table">
                            <th style="width: 15%">
                                <select name="per_page" id="per_page" class="form-control" onchange="getProductsByFilter()">
                                    <option value="">Select One</option>
                                    <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                    <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                    <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100
                                    </option>
                                </select>
                            </th>
                            <th> </th>


                            <th style="width: 20%">
                                <input type="text" id="keyword" name="keyword" class="form-control" placeholder="Search"
                                    onkeyup="getProductsByFilter()" value="{{ request()->keyword }}">
                            </th>
                        </table>
                    </form>
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th style="width:200px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($productcolor as $item)
                                    @php
                                        $colorImageUrl = str_starts_with((string) $item->color_image, 'http') ? $item->color_image : (@App::make('url')->to('/') . $item->color_image);
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $colorImageUrl }}" data-toggle="lightbox"><img
                                                        src="{{ $colorImageUrl }}" alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center">

                                            @if ($item->status == 1)
                                                <strong class="text-success">Active</strong>
                                            @else
                                                <strong class="text-warning">InActive</strong>
                                            @endif

                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @if ($item->status == 1)
                                                    <a href="{{ route('admin.productcolor.status', $item->id) }}">
                                                        <i class="fa fa-unlock"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.productcolor.status', $item->id) }}">
                                                        <i class="fa fa-lock"></i>
                                                    </a>
                                                @endif
                                                <span> &nbsp; &nbsp; &nbsp; </span>
                                                @can('color-edit')
                                                    <a href="" onclick="editColorModalForm({{ $item->id }})" data-toggle="modal"
                                                        data-target="#editColorModalForm" class="tip"
                                                        data-original-title="Edit Product Color"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                {{-- @can('color-delete')
                                                <span> &nbsp;</span>
                                                <a class="" href="#"
                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit(); }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $item->id }}"
                                                    action="{{ route('admin.productcolor.destroy', [$item->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
                                                @endcan --}}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $productcolor->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addColorModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Product Coloe</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <form action="{{ route('admin.productcolor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-12">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label for="color_image">Color Image</label>
                            <input type="file" name="color_image" id="color_image" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Product Color</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editColorModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Product Color</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateColorModalForm">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function getProductsByFilter() {
            $('#filter-form').submit();
        }

        function editColorModalForm(colorId) {
            // console.log(brandId);
            $.ajax({
                url: '{{ URL::route('admin.productcolor.edit', 'colorId') }}',
                type: 'GET',
                data: {
                    id: colorId
                },

            })

                .done(function (data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateColorModalForm").html(data.html);
                    //    console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        $(document).ready(function () {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>
@endpush
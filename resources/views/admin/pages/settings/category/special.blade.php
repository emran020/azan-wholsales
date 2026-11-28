@extends('admin.layouts.master')
@section('title')
    Special Category List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Settings</a></li>
                <li class="active">Special Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Special Category List</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('special-categories-create')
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

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">You can update or change Special Category but can not add new. Because there are
                        four item fixed</p>
                    @include('admin.alert_message')

                    <div class="well well-sm" style="margin-bottom: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 15px;">
                        <form action="{{ route('admin.category.special') }}" method="GET">
                            <div class="row">
                                <div class="col-sm-4 col-md-3" style="margin-bottom: 10px;">
                                    <label for="filter_web_id" style="font-size: 12px; font-weight: 600;">Web</label>
                                    <select name="web_id" id="filter_web_id" class="form-control">
                                        <option value="">All Websites</option>
                                        <option value="1" {{ request('web_id') === '1' ? 'selected' : '' }}>SaversPharma</option>
                                        <option value="2" {{ request('web_id') === '2' ? 'selected' : '' }}>Eurasia</option>
                                    </select>
                                </div>

                                <div class="col-sm-4 col-md-3" style="margin-bottom: 10px;">
                                    <label for="filter_status" style="font-size: 12px; font-weight: 600;">Status</label>
                                    <select name="status" id="filter_status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Deactive</option>
                                    </select>
                                </div>

                                <div class="col-sm-6 col-md-4" style="margin-bottom: 10px;">
                                    <label for="filter_search" style="font-size: 12px; font-weight: 600;">Search</label>
                                    <input type="text" name="search" id="filter_search" class="form-control"
                                        placeholder="Search special category by name..." value="{{ request('search') }}" autocomplete="off">
                                </div>

                                <div class="col-sm-6 col-md-2" style="margin-bottom: 10px; padding-top: 23px;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-filter"></i> Filter
                                    </button>
                                    @if(request()->anyFilled(['web_id', 'status', 'search']))
                                        <a href="{{ route('admin.category.special') }}" class="btn btn-default" style="margin-left: 5px;">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table id="specialTable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Web</th>
                                    <th>Image </th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $baseUrl = url('/');
                                    $noImage = asset('admin/images/no_image.png');
                                @endphp
                                @foreach ($specials as $special)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($specials->currentPage() - 1) * $specials->perPage() + $loop->iteration }}
                                        </td>
                                        <td>
                                            @if ($special->web_id == 1)
                                                SaversPharma
                                            @elseif ($special->web_id == 2)
                                                Eurasia
                                            @endif
                                        </td>
                                        @php
                                            $imagePath = $special->special_category_image;
                                            $specialImageUrl = $imagePath
                                                ? (str_starts_with((string) $imagePath, 'http') ? $imagePath : ($baseUrl . '/' . ltrim((string) $imagePath, '/')))
                                                : $noImage;
                                        @endphp
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ $specialImageUrl }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ $specialImageUrl }}"
                                                        onerror="this.onerror=null;this.src='{{ $noImage }}';"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">
                                            {{ $special->name }}
                                        </td>
                                        <td class="text-center">
                                            @if ($special->status == 0)
                                                <span onclick="getSpecialID({{ $special->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($special->status == 1)
                                                <span onclick="getSpecialID({{ $special->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        @can('special-categories-edit')
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="" onclick="editSpCatModal({{ $special->id }})"
                                                        data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                        data-original-title="Edit Special Category"><i class="fa fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $specials->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Special Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateSpCateFormModal">

                </div>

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
                {{-- Start  Deactive --}}
                <form action="{{ route('admin.category.special.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="special_id" id="deactive_special_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the special?</p>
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
                {{-- End  Deactive --}}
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
                {{-- Start  Deactive --}}
                <form action="{{ route('admin.category.special.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="special_id" id="active_special_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the special?</p>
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
                {{-- End  Deactive --}}
            </div>
        </div>
    </div>
    {{-- Add Category Modal --}}
    @include('admin.pages.settings.category.category-add-modal')
@endsection
@push('scripts')
    <script>
        function editSpCatModal(specialId) {
            console.log(specialId);
            $.ajax({
                    url: '{{ URL::route('admin.category.special_edit', 'specialId') }}',
                    type: 'GET',
                    data: {
                        id: specialId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSpCateFormModal").html(data.html);
                    //console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }



        function getSpecialID(specialID) {
            // console.log(specialID);
            $('#deactive_special_id').val(specialID);
            $('#active_special_id').val(specialID);
        }
    </script>
@endpush

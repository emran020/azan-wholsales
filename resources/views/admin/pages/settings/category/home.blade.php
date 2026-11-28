@extends('admin.layouts.master')
@section('title')
    Home Category List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Settings</a></li>
                <li class="active">Home Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Home Category List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('home-categories-create')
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
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-sm-6">
                            <h2 style="margin: 0;">Category list for <span class="text-primary">Saverspharma </span></h2>
                        </div>
                        <div class="col-sm-6 text-right">
                            <form action="{{ route('admin.category.home') }}" method="GET" class="form-inline" style="display: inline-block;">
                                @if(request('search_home2'))
                                    <input type="hidden" name="search_home2" value="{{ request('search_home2') }}">
                                @endif
                                @if(request('page_home2'))
                                    <input type="hidden" name="page_home2" value="{{ request('page_home2') }}">
                                @endif
                                <div class="form-group" style="position: relative; display: inline-block;">
                                    <input type="text" name="search_home" class="form-control" placeholder="Search saverspharma categories..." value="{{ request('search_home') }}" style="width: 260px; padding-right: 30px;" autocomplete="off">
                                    @if(request('search_home'))
                                        <a href="{{ route('admin.category.home', array_filter(['search_home2' => request('search_home2'), 'page_home2' => request('page_home2')])) }}" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #999; text-decoration: none;">&times;</a>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-primary" style="margin-left: 5px;"><i class="fa fa-search"></i> Search</button>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="homeTable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    {{-- <th>Image </th> --}}
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($home as $key =>$item)
                                    <tr>
                                        <div class="odd">
                                            <td class="text-center">
                                                {{ ($home->currentPage() - 1) * $home->perPage() + $loop->iteration }}
                                            </td>
                                            {{-- <td class="">
                                                <div class="text-center">
                                                    <a href="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td> --}}
                                            <td class="">
                                                {{ $item->name }}
                                            </td>
                                            <td>
                                                @if ($item->status == 0)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#activeModal" class="row_status label label-danger">
                                                        <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                    </span>
                                                @elseif ($item->status == 1)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#deactiveModal" class="row_status label label-success">
                                                        <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                    </span>
                                                @endif
                                            </td>


                                            <td class="text-center">

                                                <span class="me-2"
                                                    style="cursor: pointer; {{ ($home->currentPage() == $home->lastPage() && $loop->last) ? 'display:none' : '' }}"
                                                    onclick="moveCategoryDown({{ $item->id }},'home')" title="Down">
                                                    <i class="fa fa-long-arrow-down"></i>
                                                </span>
                                                <span>&nbsp;</span>
                                                <span style="cursor: pointer; {{ ($home->onFirstPage() && $loop->first) ? 'display:none' : '' }}"
                                                    onclick="moveCategoryUp({{ $item->id }}, 'home')" title="Up">
                                                    <i class="fa fa-long-arrow-up"></i>
                                                </span>
                                            </td>
                                            @can('home-categories-edit')
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="" onclick="editSpCatModal({{ $item->id }})"
                                                        data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                        data-original-title="Edit Special Category"><i
                                                            class="fa fa-edit"></i></a>
                                                </div>
                                            </td>
                                            @endcan
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $home->links() }}</div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <br>











                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-sm-6">
                            <h2 style="margin: 0;">Category list for <span class="text-primary">Eurasia Supplies</span></h2>
                        </div>
                        <div class="col-sm-6 text-right">
                            <form action="{{ route('admin.category.home') }}" method="GET" class="form-inline" style="display: inline-block;">
                                @if(request('search_home'))
                                    <input type="hidden" name="search_home" value="{{ request('search_home') }}">
                                @endif
                                @if(request('page_home'))
                                    <input type="hidden" name="page_home" value="{{ request('page_home') }}">
                                @endif
                                <div class="form-group" style="position: relative; display: inline-block;">
                                    <input type="text" name="search_home2" class="form-control" placeholder="Search Eurasia Supplies categories..." value="{{ request('search_home2') }}" style="width: 260px; padding-right: 30px;" autocomplete="off">
                                    @if(request('search_home2'))
                                        <a href="{{ route('admin.category.home', array_filter(['search_home' => request('search_home'), 'page_home' => request('page_home')])) }}" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #999; text-decoration: none;">&times;</a>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-primary" style="margin-left: 5px;"><i class="fa fa-search"></i> Search</button>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="home2Table" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    {{-- <th>Image </th> --}}
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($home2 as $key => $item)
                                    <tr>
                                        <div class="odd">
                                            <td class="text-center">
                                                {{ ($home2->currentPage() - 1) * $home2->perPage() + $loop->iteration }}
                                            </td>
                                            {{-- <td class="">
                                                <div class="text-center">
                                                    <a href="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td> --}}
                                            <td class="">
                                                {{ $item->name }}
                                            </td>
                                            <td>
                                                @if ($item->status_2 == 0)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#activeModal" class="row_status label label-danger">
                                                        <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                    </span>
                                                @elseif ($item->status_2 == 1)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#deactiveModal" class="row_status label label-success">
                                                        <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">

                                                <span class="me-2"
                                                    style="cursor: pointer; {{ ($home2->currentPage() == $home2->lastPage() && $loop->last) ? 'display:none' : '' }}"
                                                    onclick="moveCategoryDown({{ $item->id }},'home2')" title="Down">
                                                    <i class="fa fa-long-arrow-down"></i>
                                                </span>
                                                <span>&nbsp;</span>
                                                <span style="cursor: pointer; {{ ($home2->onFirstPage() && $loop->first) ? 'display:none' : '' }}"
                                                    onclick="moveCategoryUp({{ $item->id }}, 'home2')" title="Up">
                                                    <i class="fa fa-long-arrow-up"></i>
                                                </span>
                                            </td>
                                             @can('home-categories-edit')
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="" onclick="editSpCatModal({{ $item->id }})"
                                                        data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                        data-original-title="Edit Special Category"><i
                                                            class="fa fa-edit"></i></a>
                                                </div>
                                            </td>
                                            @endcan
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $home2->links() }}</div>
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
                    <h4 class="modal-title w-100 font-weight-bold">Edit Home Category</h4>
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
                <form action="{{ route('admin.category.home.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="home_id" id="deactive_home_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the home Category?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0" checked> No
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
                <form action="{{ route('admin.category.home.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="home_id" id="active_home_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the home Category?</p>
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
        function editSpCatModal(homeId) {
            // console.log(homeId);
            $.ajax({
                    url: '{{ URL::route('admin.category.home_edit', 'homeId') }}',
                    type: 'GET',
                    data: {
                        id: homeId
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

        function getHomeID(homeID) {
            // console.log(homeID);
            $('#deactive_home_id').val(homeID);
            $('#active_home_id').val(homeID);
        }

    </script>

    <script type="text/javascript">
        function moveCategoryUp(id,from) {
            console.log(from);
            
            $.post('{{ route('admin.category.topMenuOrderUpdate') }}', {
                _token: '{{ csrf_token() }}',
                id: id,
                from: from,
                type: 'up'
            }, function(data) {
                console.log(data);

                if (data.success) {
                    location.reload();
                    console.log(data);

                } else {
                    alert("Something went wrong");

                }
            });
        }

        function moveCategoryDown(id,from) {
            // console.log(id);
            $.post('{{ route('admin.category.topMenuOrderUpdate') }}', {
                _token: '{{ csrf_token() }}',
                id: id,
                from: from,
                type: 'down'
            }, function(data) {
                console.log(data);
                if (data.success) {
                    location.reload();
                } else {
                    alert("Something went wrong");

                }
            });
        }
    </script>
@endpush

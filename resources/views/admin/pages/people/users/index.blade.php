@extends('admin.layouts.master')
@section('title')
    Users
@endsection
@push('styles')
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">People</a></li>
                <li class="active">Users</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>User List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('user-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#modalAddUserForm">
                                        <i class="fa fa-plus"></i> Add Users </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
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
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-md-6 pull-right text-right">
                            <form action="{{ route('admin.users.index') }}" method="GET" class="form-inline">
                                <div class="form-group">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search name, email, phone..." value="{{ request()->search }}">
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                @if(request()->search)
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-danger"><i class="fa fa-times"
                                            aria-hidden="true"></i></a>
                                @endif
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Primary Role</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">{{ $user->name }}</td>
                                        <td class="">{{ $user->email }}</td>
                                        <td class="">{{ $user->phone }}</td>
                                        <td class="">{{ $user->address }}</td>
                                        <td class="text-center"><span class="label label-info">{{ $user->primary_role }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if (!empty($user->getRoleNames()))
                                                @foreach ($user->getRoleNames() as $v)
                                                    <span class="label label-info">{{ $v }}</span>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($user->status == 0)
                                                <span onclick="getStufID({{ $user->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($user->status == 1)
                                                <span onclick="getStufID({{ $user->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @can('user-edit')
                                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="tip"
                                                        data-original-title="Edit Warehouse"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6">
                            {{ $users->appends(request()->except('page'))->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalAddUserForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add User</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required fields.</p>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body mx-6">

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="address">Address</label>
                            <input type="text" name="address" id="address" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="password">Password</label>
                            <input type="password" name="password" id="password" Class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="password_confirmation">Confirm
                                Password</label>
                            <input type="password" name="confirm-password" id="password_confirmation"
                                class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="primary_role">Primary Role</label>

                            <span id="selectPrimaryRole">
                                <select name="primary_role" id="primary_role" class="form-control select">
                                    <option value="">Select Primary Role</option>
                                    @forelse ($primaryRolePlay as $role)
                                        <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                                    @empty
                                        <option value="">Data not found</option>
                                    @endforelse
                                </select>
                            </span>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="role">User Roles</label>

                            <span id="selectRole">
                                <select name="role[]" id="role" class="form-control select" multiple="">
                                    @forelse ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @empty
                                        <option value="">Data not fund</option>
                                    @endforelse
                                </select>
                            </span>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                            <select name="warehouse_id" id="warehouse_id" class="form-control select">
                                <option value="">Select Warehouse</option>
                                @forelse ($warehouse as $item)
                                    <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                @empty
                                    <option value="">Data not fund</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="status">Status</label>
                            <select name="status" id="status" class="form-control select" required>
                                <option value="1">Active</option>
                                <option value="0">Deactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Users</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- start edit Modal --}}
    <div class="modal fade" id="modalUserEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update User</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required fields.</p>
                </div>
                <div id="UpdateUserFormModal">

                </div>
            </div>
        </div>
    </div>
    {{-- end edit Modal --}}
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
                {{-- Start Deactive --}}
                <form action="{{ route('admin.user.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="user_id" id="deactive_user_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the user?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0"> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Deactivate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Deactive --}}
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
                {{-- Start Deactive --}}
                <form action="{{ route('admin.user.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="user_id" id="active_user_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the user?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="1"> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Activate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Deactive --}}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>

        function getStufID(userID) {
            // console.log(userID);
            $('#deactive_user_id').val(userID);
            $('#active_user_id').val(userID);
        }


    </script>
@endpush
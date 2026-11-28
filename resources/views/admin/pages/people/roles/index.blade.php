@extends('admin.layouts.master')
@section('title')
    Roles
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Roles</a></li>
                <li class="active">Roles List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Roles
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('role-create')
                            <li>
                                <a href="{{ route('admin.roles.create') }}">
                                    <i class="fa fa-plus"></i> Add Roles </a>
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
                            <form action="{{ route('admin.roles.index') }}" method="GET" class="form-inline">
                                <div class="form-group">
                                    <input type="text" name="keyword" class="form-control"
                                        placeholder="Search by role name..." value="{{ request()->keyword }}">
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                @if(request()->keyword)
                                    <a href="{{ route('admin.roles.index') }}" class="btn btn-danger"><i class="fa fa-times"
                                            aria-hidden="true"></i></a>
                                @endif
                            </form>
                        </div>
                    </div>
                    <div class="">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Name</th>
                                    <th>Permissions</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($roles as $role)
                                    <tr class="">
                                        <td class="">
                                            <div class="text-center">
                                                {{ $loop->iteration }}
                                            </div>
                                        </td>
                                        <td class="">{{ $role->name }}</td>
                                        <td class="">
                                            @if(!empty($role->permissions))
                                                @php
                                                    $permissionCount = $role->permissions->count();
                                                    $displayLimit = 3; // Show only first 3 permissions
                                                @endphp
                                                
                                                <div class="permissions-container">
                                                    @foreach($role->permissions->take($displayLimit) as $v)
                                                        <span class="badge badge-success" style="margin: 2px; font-size: 10px;">{{ $v->name }}</span>
                                                    @endforeach
                                                    
                                                    @if($permissionCount > $displayLimit)
                                                        <span class="badge badge-info" style="margin: 2px; font-size: 10px; cursor: pointer;" 
                                                              data-toggle="modal" 
                                                              data-target="#permissionsModal-{{ $role->id }}"
                                                              title="Click to view all permissions">
                                                            +{{ $permissionCount - $displayLimit }} more
                                                        </span>
                                                    @endif
                                                </div>

                                                <!-- Modal for all permissions -->
                                                <div class="modal fade" id="permissionsModal-{{ $role->id }}" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                <h4 class="modal-title">
                                                                    <i class="fa fa-user-circle"></i> {{ $role->name }} - All Permissions
                                                                </h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                @php
                                                                    $groupedPermissions = $role->permissions->groupBy('group_name');
                                                                @endphp
                                                                
                                                                @if($groupedPermissions->count() > 0)
                                                                    @foreach($groupedPermissions as $groupName => $permissions)
                                                                        <div class="permission-group" style="margin-bottom: 15px;">
                                                                            <h5 style="color: #337ab7; font-weight: 600; margin-bottom: 8px;">
                                                                                <i class="fa fa-folder"></i> 
                                                                                {{ $groupName ?: 'General' }} 
                                                                                <small style="color: #666;">({{ $permissions->count() }} permissions)</small>
                                                                            </h5>
                                                                            <div style="padding-left: 20px;">
                                                                                @foreach($permissions as $permission)
                                                                                    <span class="badge badge-success" style="margin: 2px 4px 2px 0; font-size: 11px;">
                                                                                        {{ $permission->name }}
                                                                                    </span>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    <p class="text-muted">No permissions assigned to this role.</p>
                                                                @endif
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                @can('role-edit')
                                                                <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-primary">
                                                                    <i class="fa fa-edit"></i> Edit Role
                                                                </a>
                                                                @endcan
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="badge badge-warning" style="font-size: 10px;">No permissions</span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @can('role-edit')
                                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                    class="tip" data-original-title="Edit Warehouse"><i
                                                        class="fa fa-edit"></i>
                                                </a>
                                                @endcan
                                                {{-- <a class="" href="#" onclick="
                                                     var result = confirm('Are you sure you want to delete this record?');
                                                     if(result){
                                                     event.preventDefault();
                                                     document.getElementById('delete-form-{{ $role->id }}').submit();
                                                     }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $role->id }}"
                                                    action="{{ route('admin.roles.destroy', [$role->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form> --}}

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
						<div class="row">
							<div class="col-sm-6 col-md-6"></div>
							<div class="text-right col-sm-6 col-md-6"> {{ $roles->links() }}</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        // $(document).ready(function() {
            // var table = $('#example').DataTable({
                // responsive: true
            // });

        // });
    </script>

@endpush

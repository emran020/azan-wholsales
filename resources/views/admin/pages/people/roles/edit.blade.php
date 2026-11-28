@extends('admin.layouts.master')
@section('title')
    Roles Update
@endsection
@section('content')
    @php
        $permission_groups = $permission_groups ?? collect();
        $all_permissions = $all_permissions ?? collect();
    @endphp
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Roles</a></li>
                <li class="active">Update Role</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
   
        <div class="col-lg-10 col-lg-offset-1">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h4><i class="fa fa-edit"></i> Update Role</h4>
                </div>
                <div class="panel-body">
                    @include('admin.alert_message')
                    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST" class="form-horizontal">
                        @method('PATCH')
                        @csrf

                        <div class="form-group">
                            <label for="name" class="col-sm-3 control-label">Role Name</label>
                            <div class="col-sm-9">
                                <input type="text"
                                    class="form-control @if ($errors->has('name')) has-error @endif" id="name"
                                    name="name" placeholder="Enter a Role Name" value="{{ old('name', $role->name) }}"
                                    required>
                                @if ($errors->has('name'))
                                    <span class="help-block">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Permissions</label>
                            <div class="col-sm-9">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" id="checkPermissionAll" value="1"
                                            {{ App\Models\User::roleHasPermissions($role, $all_permissions) ? 'checked' : '' }}>
                                        Select All Permissions
                                    </label>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                    <input type="text" class="form-control" id="permissionSearch"
                                        placeholder="Search permissions by name or group...">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-offset-3 col-sm-9">
                                <div class="permissions-container">
                                    @php $i = 1; @endphp
                                    @foreach ($permission_groups as $group)
                                        @php
                                            $permissions = App\Models\User::getpermissionsByGroupName($group->name);
                                        @endphp
                                        <div class="panel panel-default permission-group"
                                            data-group="{{ strtolower($group->name) }}">
                                            <div class="panel-heading">
                                                <div class="checkbox-inline">
                                                    <label>
                                                        <input type="checkbox" class="group-checkbox"
                                                            id="{{ $i }}Management" value="{{ $group->name }}"
                                                            onclick="checkPermissionByGroup('role-{{ $i }}-management-checkbox', this)"
                                                            {{ App\Models\User::roleHasPermissions($role, $permissions) ? 'checked' : '' }}>
                                                        {{ $group->name }}
                                                    </label>
                                                </div>
                                                <span class="pull-right text-muted small">({{ count($permissions) }}
                                                    permissions)</span>
                                            </div>
                                            <div class="panel-body">
                                                <div class="row role-{{ $i }}-management-checkbox">
                                                    @foreach ($permissions as $permission)
                                                        <div class="col-md-6 permission-item"
                                                            data-permission="{{ strtolower($permission->name) }}">
                                                            <div class="checkbox">
                                                                <label>
                                                                    <input type="checkbox" class="permission-checkbox"
                                                                        name="permissions[]"
                                                                        id="checkPermission{{ $permission->id }}"
                                                                        value="{{ $permission->name }}"
                                                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                                                        onchange="checkSinglePermission('role-{{ $i }}-management-checkbox', '{{ $i }}Management')">
                                                                    {{ $permission->name }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @php $i++; @endphp
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-offset-3 col-sm-9">
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-default">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Role</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        /**
         * Update the state of a group checkbox (checked, indeterminate, or unchecked)
         */
        function updateGroupState(groupCheckbox, allCheckboxesInGroup) {
            const checkedCount = allCheckboxesInGroup.filter(':checked').length;
            const total = allCheckboxesInGroup.length;

            if (total === 0) {
                groupCheckbox.prop('checked', false).prop('indeterminate', false);
            } else if (checkedCount === total) {
                groupCheckbox.prop('checked', true).prop('indeterminate', false);
            } else if (checkedCount > 0) {
                groupCheckbox.prop('checked', false).prop('indeterminate', true);
            } else {
                groupCheckbox.prop('checked', false).prop('indeterminate', false);
            }
        }

        /**
         * Global search for permissions and groups
         */
        $("#permissionSearch").on('keyup', function() {
            const searchTerm = $(this).val().toLowerCase();
            $('.permission-group').each(function() {
                const groupName = $(this).data('group');
                const hasGroupMatch = groupName.includes(searchTerm);
                let visibleCount = 0;

                $(this).find('.permission-item').each(function() {
                    const permissionName = $(this).data('permission');
                    const hasPermissionMatch = permissionName.includes(searchTerm);
                    if (hasGroupMatch || hasPermissionMatch) {
                        $(this).show();
                        visibleCount++;
                    } else {
                        $(this).hide();
                    }
                });

                // Show/hide group panel based on matches
                const groupPanel = $(this);
                if (visibleCount > 0 || hasGroupMatch) {
                    groupPanel.show();
                } else {
                    groupPanel.hide();
                }

                // Update group checkbox state
                const groupCheckbox = $(this).find('.group-checkbox');
                const allCheckboxes = $(this).find('.permission-checkbox');
                updateGroupState(groupCheckbox, allCheckboxes);
            });
            implementAllChecked();
        });

        /**
         * Check all the permissions
         */
        $("#checkPermissionAll").click(function() {
            if ($(this).is(':checked')) {
                $('input[type="checkbox"].permission-checkbox').prop('checked', true).prop('indeterminate', false);
                $('.group-checkbox').prop('checked', true).prop('indeterminate', false);
                $("#checkPermissionAll").prop('indeterminate', false);
            } else {
                $('input[type="checkbox"].permission-checkbox').prop('checked', false).prop('indeterminate', false);
                $('.group-checkbox').prop('checked', false).prop('indeterminate', false);
                $("#checkPermissionAll").prop('indeterminate', false);
            }
            updateGroupCheckboxes();
            implementAllChecked();
        });

        function checkPermissionByGroup(className, checkThis) {
            const groupIdName = $("#" + checkThis.id);
            const classCheckBox = $('.' + className + ' input.permission-checkbox');
            if (groupIdName.is(':checked')) {
                classCheckBox.prop('checked', true).prop('indeterminate', false);
            } else {
                classCheckBox.prop('checked', false).prop('indeterminate', false);
            }
            updateGroupCheckboxes();
            implementAllChecked();
        }

        function checkSinglePermission(groupClassName, groupID) {
            const classCheckbox = $('.' + groupClassName + ' input.permission-checkbox');
            const groupIDCheckBox = $("#" + groupID);
            updateGroupState(groupIDCheckBox, classCheckbox);
            implementAllChecked();
        }

        function updateGroupCheckboxes() {
            $('.permission-group').each(function() {
                const allCheckboxes = $(this).find('.permission-checkbox');
                const groupCheckbox = $(this).find('.group-checkbox');
                updateGroupState(groupCheckbox, allCheckboxes);
            });
        }

        function implementAllChecked() {
            const countPermissions = {{ count($all_permissions) }};
            const allPermCheckboxes = $('.permission-checkbox');
            const checkedCount = allPermCheckboxes.filter(':checked').length;
            const total = allPermCheckboxes.length;
            const allCheckbox = $("#checkPermissionAll");
            if (total === 0) {
                allCheckbox.prop('checked', false).prop('indeterminate', false);
            } else if (checkedCount === total) {
                allCheckbox.prop('checked', true).prop('indeterminate', false);
            } else if (checkedCount > 0) {
                allCheckbox.prop('checked', false).prop('indeterminate', true);
            } else {
                allCheckbox.prop('checked', false).prop('indeterminate', false);
            }
        }

        // Initial call
        updateGroupCheckboxes();
        implementAllChecked();
    </script>
@endpush

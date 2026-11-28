@extends('admin.layouts.master')
@section('title')
    Users update
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Update Users</a></li>
                <li class="active">Users List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Update Users
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>

                                <a href="#" data-toggle="modal" data-target="#modalAddUserForm">
                                    <i class="fa fa-plus"></i> Add Users </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Users by CSV </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Users </a>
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
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="mx-3 col-md-12">

                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="name">Name</label>
                                <input type="text" name="name" value="{{ $user->name }}" id="name"
                                    class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                <input type="email" name="email" id="email" value="{{ $user->email }}"
                                    class="form-control validate" readonly required>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                <input type="text" name="phone" id="phone" value="{{ $user->phone }}"
                                    class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="address">Address</label>
                                <input type="text" name="address" id="address" value="{{ $user->address }}"
                                    class="form-control validate">
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="password">Password</label>
                                <input type="password" name="password" id="password" Class="form-control validate">
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="password_confirmation">Confirm
                                    Password</label>
                                <input type="password" name="confirm-password" id="password_confirmation"
                                    class="form-control validate">
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="primary_role">Primary Role</label>
                                <select name="primary_role" id="primary_role" class="form-control select">
                                    <option value="">Select Primary Role</option>
                                    @forelse ($primaryRolePlay as $role)
                                        <option value="{{ $role }}"
                                            {{ $user->primary_role == $role ? 'selected' : '' }}>
                                            {{ ucfirst($role) }}</option>
                                    @empty
                                        <option value="">Data not found</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="md-form mb-4" style="height: auto;">
                                <label data-error="wrong" data-success="right" for="role">User Roles</label>

                                <span id="selectRole">
                                    <select name="role[]" id="role" class="form-control select" multiple=""
                                        style="height: auto;">
                                        @forelse ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ $user->hasRole($role->id) ? 'selected' : '' }}>
                                                {{ $role->name }}</option>
                                        @empty
                                            <option value="">Data not fund</option>
                                        @endforelse
                                    </select>
                                </span>

                                {{-- show permissions of a role --}}
                                <div id="role-permissions-preview" class="well" style="margin-top:10px; display:none;">
                                    <a href="#" id="toggle-role-permissions"
                                        style="display:flex; align-items:center; gap:6px;">
                                        <strong>Permissions of selected roles</strong>
                                        <i class="fa fa-chevron-down" id="role-permissions-caret" aria-hidden="true"></i>
                                    </a>
                                    <div id="role-permissions-body" style="margin-top:6px; display:none;">
                                        <div id="role-permissions-list"></div>
                                    </div>
                                </div>

                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control select">
                                    <option value="">Select Warehouse</option>
                                    @forelse ($warehouse as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $user->warehouse_id == $item->id ? 'selected' : '' }}>
                                            {{ ucfirst($item->name) }}</option>
                                    @empty
                                        <option value="">Data not fund</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="status">Status</label>
                                <select name="status" id="status" class="form-control select" required>
                                    <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Deactive</option>
                                </select>
                            </div>
                            <div class="md-form mb-4">
                                <hr>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for=""></label>
                                <button class="btn btn-primary">Update User</button>
                            </div>
                        </div>



                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script>
        (function() {
            function expandPanel() {
                const $preview = $('#role-permissions-preview');
                const $body = $('#role-permissions-body');
                const $caret = $('#role-permissions-caret');
                $preview.show();
                $body.stop(true, true).slideDown(150);
                $caret.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }

            function collapsePanel(hideCompletely = false) {
                const $preview = $('#role-permissions-preview');
                const $body = $('#role-permissions-body');
                const $caret = $('#role-permissions-caret');
                $body.stop(true, true).slideUp(120, function() {
                    if (hideCompletely) $preview.hide();
                });
                $caret.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                if (hideCompletely) $preview.hide();
            }

            function renderRoles(res) {
                const $wrap = $('#role-permissions-list').empty();
                const roles = (res && res.roles) || [];

                // Update the header text with role names
                const $headerText = $('#selected-roles-text');
                if (!roles.length) {
                    $headerText.text('Permissions of selected roles');
                    collapsePanel(true);
                    return;
                }

                // Show role names in the header
                const roleNames = roles.map(role => role.name).join(', ');
                $headerText.html('<i class="fa fa-users" style="margin-right:6px;"></i>Roles: ' + roleNames);

                // Create horizontal role layout - roles displayed side by side
                let html =
                    '<div class="roles-horizontal-container" style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px;">';

                roles.forEach(function(role) {
                    const perms = role.permissions || [];
                    const groups = {};
                    perms.forEach(function(p) {
                        const g = p.group_name || 'General';
                        (groups[g] = groups[g] || []).push(p);
                    });

                    const roleId = 'role-' + role.id;

                    // Role card - horizontal layout with consistent width
                    html +=
                        '<div class="role-card" style="flex: 1; min-width: 280px; max-width: 400px; border: 1px solid #ddd; border-radius: 4px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">';

                    // Role header (clickable to expand/collapse)
                    html += '<div class="role-header" data-target="#' + roleId +
                        '" style="cursor: pointer; padding: 12px 15px; background: #f5f5f5; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s ease;">';
                    html += '<div style="display: flex; align-items: center;">';
                    html += '<i class="fa fa-user" style="margin-right: 8px; color: #337ab7;"></i>';
                    html += '<span style="font-weight: 500; font-size: 14px; color: #333;">' + role.name +
                        '</span>';
                    html += '</div>';
                    html +=
                        '<i class="fa fa-chevron-down role-caret" style="font-size: 12px; color: #666; transition: transform 0.3s ease;"></i>';
                    html += '</div>';

                    // Role permissions container (initially collapsed)
                    html += '<div id="' + roleId +
                        '" class="role-permissions" style="display: none; max-height: 350px; overflow-y: auto;">';

                    // Create expandable groups within the role
                    Object.keys(groups).forEach(function(groupName, index) {
                        const groupId = 'group-' + role.id + '-' + groupName.replace(/[^a-zA-Z0-9]/g,
                            '');

                        html +=
                            '<div class="permission-group" style="border-bottom: 1px solid #f0f0f0;">';
                        html += '<div class="group-header" data-target="#' + groupId +
                            '" style="cursor: pointer; padding: 10px 15px; background: #fafafa; display: flex; justify-content: space-between; align-items: center; transition: background 0.2s ease;">';
                        html += '<span style="font-weight: 400; color: #555; font-size: 13px;">';
                        html +=
                            '<i class="fa fa-folder-o" style="margin-right: 6px; color: #888;"></i>';
                        html += groupName + ' <span style="color: #999; font-size: 11px;">(' + groups[
                            groupName].length + ')</span>';
                        html += '</span>';
                        html +=
                            '<i class="fa fa-chevron-right group-caret" style="color: #888; font-size: 10px; transition: transform 0.3s ease;"></i>';
                        html += '</div>';

                        html += '<div id="' + groupId +
                            '" class="group-permissions" style="display: none; padding: 12px 15px; background: #fff;">';
                        html += '<div style="display: flex; flex-wrap: wrap; gap: 4px;">';
                        html += groups[groupName].map(function(p) {
                            return '<span class="permission-badge" style="display: inline-block; margin: 2px; padding: 3px 6px; background: #e8f4fd; color: #2c5aa0; border: 1px solid #bee5eb; border-radius: 3px; font-size: 10px; font-weight: normal; white-space: nowrap;">' +
                                p.name + '</span>';
                        }).join('');
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    });

                    html += '</div>'; // Close role-permissions
                    html += '</div>'; // Close role-card
                });

                html += '</div>'; // Close roles-horizontal-container
                $wrap.append(html);

                // Show the preview panel
                $('#role-permissions-preview').show();
                expandPanel();

                // Add click handlers for role expansion with auto-expand groups
                $('.role-header').off('click').on('click', function(e) {
                    e.preventDefault();
                    const $this = $(this);
                    const target = $this.data('target');
                    const $permissions = $(target);
                    const $caret = $this.find('.role-caret');

                    if ($permissions.is(':visible')) {
                        // Collapse role and all its groups
                        $permissions.slideUp(250);
                        $caret.css('transform', 'rotate(0deg)');
                        $this.css('background', '#f5f5f5');

                        // Also collapse all groups within this role
                        $permissions.find('.group-permissions').slideUp(200);
                        $permissions.find('.group-caret').css('transform', 'rotate(0deg)');
                        $permissions.find('.group-header').css('background', '#fafafa');
                    } else {
                        // Expand role
                        $permissions.slideDown(250, function() {
                            // After role is expanded, auto-expand all groups
                            $permissions.find('.group-permissions').slideDown(200);
                            $permissions.find('.group-caret').css('transform', 'rotate(90deg)');
                            $permissions.find('.group-header').css('background', '#f0f8ff');
                        });
                        $caret.css('transform', 'rotate(180deg)');
                        $this.css('background', '#e8f4fd');
                    }
                });

                // Add click handlers for individual group expansion within roles
                $('.group-header').off('click').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // Prevent role header click
                    const $this = $(this);
                    const target = $this.data('target');
                    const $permissions = $(target);
                    const $caret = $this.find('.group-caret');

                    if ($permissions.is(':visible')) {
                        $permissions.slideUp(200);
                        $caret.css('transform', 'rotate(0deg)');
                        $this.css('background', '#fafafa');
                    } else {
                        $permissions.slideDown(200);
                        $caret.css('transform', 'rotate(90deg)');
                        $this.css('background', '#f0f8ff');
                    }
                });

                // Add hover effects
                $('.role-header').hover(
                    function() {
                        if (!$($(this).data('target')).is(':visible')) {
                            $(this).css('background', '#eeeeee');
                        }
                    },
                    function() {
                        if (!$($(this).data('target')).is(':visible')) {
                            $(this).css('background', '#f5f5f5');
                        }
                    }
                );

                $('.group-header').hover(
                    function() {
                        if (!$($(this).data('target')).is(':visible')) {
                            $(this).css('background', '#f0f0f0');
                        }
                    },
                    function() {
                        if (!$($(this).data('target')).is(':visible')) {
                            $(this).css('background', '#fafafa');
                        }
                    }
                );
            }

            function fetchPermissions(ids) {
                if (!ids || !ids.length) return renderRoles({
                    roles: []
                });
                $.get("{{ route('admin.roles.permissions') }}", {
                        ids: ids
                    })
                    .done(renderRoles)
                    .fail(function() {
                        console.error('Failed to fetch permissions');
                    });
            }

            $(function() {
                // Toggle main panel by clicking the header
                $('#toggle-role-permissions').on('click', function(e) {
                    e.preventDefault();
                    const $body = $('#role-permissions-body');
                    if ($body.is(':visible')) {
                        collapsePanel(false);
                    } else {
                        expandPanel();
                    }
                });

                // Auto-expand when roles change
                $('#role').on('change', function() {
                    fetchPermissions($(this).val() || []);
                });

                // Initial load: show all selected roles
                const initialRoles = $('#role').val() || [];
                if (initialRoles.length > 0) {
                    fetchPermissions(initialRoles);
                }
            });
        })();
    </script>
@endpush

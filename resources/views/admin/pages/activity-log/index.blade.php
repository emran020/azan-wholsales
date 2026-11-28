@extends('admin.layouts.master')

@section('title')
    Activity Logs
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ url('/admin/dashboard') }}">Home</a></li>
                <li class="active">Activity Logs</li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-history"></i>Activity Logs</h2>
            @hasanyrole('SuperAdmin')
                <div class="box-icon" style="padding: 6px 12px;">
                    <button type="button" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#cleanActivityLogsModal">
                        <i class="fa fa-trash-o"></i> Clean Logs
                    </button>
                </div>
            @endhasanyrole
        </div>

        <div class="box-content">
            @include('admin.alert_message')

            <form action="{{ route('admin.activity-logs.index') }}" method="GET" style="margin-bottom: 18px; background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 4px;">
                <div class="row">
                    <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                        <label>Module</label>
                        <select name="log_name" class="form-control">
                            <option value="">All Modules</option>
                            @foreach ($logNames as $name)
                                <option value="{{ $name }}" {{ request('log_name') === $name ? 'selected' : '' }}>
                                    {{ ucfirst($name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                        <label>Event</label>
                        <select name="event" class="form-control">
                            <option value="">All Events</option>
                            @foreach ($events as $evt)
                                <option value="{{ $evt }}" {{ request('event') === $evt ? 'selected' : '' }}>
                                    {{ str_replace('_', ' ', ucfirst($evt)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                        <label>Performed By</label>
                        <select name="causer_id" class="form-control">
                            <option value="">All Users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ (string) request('causer_id') === (string) $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                        <label>From Date</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                        <label>To Date</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>

                    <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                        <label>Per Page</label>
                        <select name="per_page" class="form-control">
                            @foreach ([25, 50, 100, 200] as $size)
                                <option value="{{ $size }}" {{ (int) request('per_page', 50) === $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 col-sm-6" style="margin-bottom: 8px;">
                        <input type="text" name="keyword" class="form-control" placeholder="Search description, coupon code, field values..." value="{{ request('keyword') }}">
                    </div>
                    <div class="col-md-2 col-sm-3" style="margin-bottom: 8px;">
                        <input type="text" name="subject_type" class="form-control" placeholder="Model (e.g. Coupon)" value="{{ request('subject_type') }}">
                    </div>
                    <div class="col-md-2 col-sm-3" style="margin-bottom: 8px;">
                        <input type="text" name="subject_id" class="form-control" placeholder="Record ID" value="{{ request('subject_id') }}">
                    </div>
                    <div class="col-md-4 col-sm-12 text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped reports-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th style="width: 155px;">Date &amp; Time</th>
                            <th style="width: 120px;">Module</th>
                            <th style="width: 135px;">Event</th>
                            <th>Description</th>
                            <th style="width: 150px;">Subject</th>
                            <th style="width: 165px;">User</th>
                            <th style="width: 125px;">IP Address</th>
                            <th style="width: 90px;" class="text-center">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            @php
                                $event = (string) $log->event;
                                $badgeClass = match ($event) {
                                    'created'        => 'label-success',
                                    'updated'        => 'label-info',
                                    'deleted', 'image_deleted' => 'label-danger',
                                    'status_changed' => 'label-warning',
                                    default          => 'label-primary',
                                };
                                $meta = $log->metaValues();
                            @endphp
                            <tr>
                                <td class="text-center">#{{ $log->id }}</td>
                                <td>
                                    {{ $log->created_at?->format('d M Y, h:i:s A') }}
                                </td>
                                <td class="text-center">
                                    <span class="label label-default">{{ $log->log_name ?: 'default' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="label {{ $badgeClass }}">{{ $event ?: 'logged' }}</span>
                                </td>
                                <td>{{ $log->description }}</td>
                                <td class="text-center">
                                    <code>{{ $log->subjectLabel() }}</code>
                                </td>
                                <td>
                                    @if ($log->causer)
                                        <strong>{{ $log->causer->name }}</strong>
                                        <br><small class="text-muted">{{ $log->causer->email }}</small>
                                    @else
                                        <span class="text-muted">System / Guest</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $meta['ip'] ?? '—' }}
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-xs btn-info js-view-activity-log"
                                            data-url="{{ route('admin.activity-logs.show', $log->id) }}">
                                        <i class="fa fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted" style="padding: 25px;">
                                    No activity logs found matching the current filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    @if ($logs->total() > 0)
                        <p class="text-muted" style="margin-top: 18px;">
                            Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} entries
                        </p>
                    @endif
                </div>
                <div class="col-sm-6 text-right">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="activityLogDetailModal" tabindex="-1" role="dialog" aria-labelledby="activityLogDetailTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="activityLogDetailTitle">
                        <i class="fa fa-history"></i> Activity Log Details
                    </h4>
                </div>
                <div class="modal-body" id="activityLogDetailBody">
                    <div class="text-center" style="padding: 30px;">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @hasanyrole('SuperAdmin')
        <div class="modal fade" id="cleanActivityLogsModal" tabindex="-1" role="dialog" aria-labelledby="cleanActivityLogsTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{ route('admin.activity-logs.clean') }}" method="POST" id="cleanActivityLogsForm">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title" id="cleanActivityLogsTitle">
                                <i class="fa fa-trash-o text-danger"></i> Clean Activity Logs
                            </h4>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-info" style="margin-bottom: 15px;">
                                <i class="fa fa-info-circle"></i>
                                Matching records are <strong>permanently hard-deleted from the database</strong> to free storage.
                            </div>

                            <div class="form-group">
                                <label for="clean_retention">Retention Period *</label>
                                <select name="retention" id="clean_retention" class="form-control" required>
                                    <option value="1">Delete logs older than 1 day</option>
                                    <option value="7">Delete logs older than 7 days</option>
                                    <option value="30">Delete logs older than 30 days</option>
                                    <option value="60">Delete logs older than 60 days</option>
                                    <option value="90" selected>Delete logs older than 90 days (Recommended)</option>
                                    <option value="180">Delete logs older than 180 days</option>
                                    <option value="365">Delete logs older than 365 days</option>
                                    <option value="all">Delete All Logs (Hard Delete All)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="clean_log_name">Module Scope</label>
                                <select name="log_name" id="clean_log_name" class="form-control">
                                    <option value="">All Modules</option>
                                    @foreach ($logNames as $name)
                                        <option value="{{ $name }}">{{ ucfirst($name) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="deleteAllWarningBox" class="alert alert-danger" style="display: none; margin-bottom: 0;">
                                <strong><i class="fa fa-exclamation-triangle"></i> Warning:</strong>
                                Selecting <strong>Delete All Logs</strong> permanently hard-deletes all matching records from the database (including today's logs) and cannot be undone.
                                <div class="checkbox" style="margin-top: 8px; margin-bottom: 0;">
                                    <label style="cursor: pointer;">
                                        <input type="checkbox" class="skip" name="confirm_delete_all" id="confirm_delete_all" value="1">
                                        I understand and want to permanently hard-delete all matching logs from the database
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger" id="cleanLogsSubmitBtn">
                                <i class="fa fa-trash-o"></i> Hard Delete Logs
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endhasanyrole

    <script type="text/javascript">
        $(document).on('click', '.js-view-activity-log', function (e) {
            e.preventDefault();
            var url = $(this).data('url');
            var $modal = $('#activityLogDetailModal');
            var $body = $('#activityLogDetailBody');

            $body.html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');
            $modal.modal('show');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function (res) {
                    $body.html(res.html || '<div class="alert alert-warning">No details available.</div>');
                },
                error: function () {
                    $body.html('<div class="alert alert-danger">Failed to load activity log details.</div>');
                }
            });
        });

        function updateCleanSubmitState() {
            var isAll = $('#clean_retention').val() === 'all';
            var $warning = $('#deleteAllWarningBox');
            var $confirm = $('#confirm_delete_all');
            var $submit = $('#cleanLogsSubmitBtn');

            if (isAll) {
                $warning.slideDown(120);
                $submit.prop('disabled', !$confirm.is(':checked'));
            } else {
                $warning.slideUp(120);
                $submit.prop('disabled', false);
            }
        }

        $(document).on('change', '#clean_retention', function () {
            if ($(this).val() !== 'all') {
                var $confirm = $('#confirm_delete_all');
                $confirm.prop('checked', false);
                if ($.fn.iCheck) {
                    $confirm.iCheck('update');
                }
            }
            updateCleanSubmitState();
        });

        $(document).on('ifChanged change click', '#confirm_delete_all', function () {
            updateCleanSubmitState();
        });

        $(document).on('shown.bs.modal', '#cleanActivityLogsModal', function () {
            updateCleanSubmitState();
        });
    </script>
@endsection

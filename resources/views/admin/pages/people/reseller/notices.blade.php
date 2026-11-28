@extends('admin.layouts.master')

@section('title', 'Reseller Notice Read / Unread Tracking')

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ url('admin/dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.resellers.index') }}">Resellers</a></li>
                <li class="active">Notice Read / Unread Tracking</li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-bell"></i>
                Reseller Notice Read / Unread Tracking
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.resellers.index') }}" title="Back to Resellers">
                            <i class="icon fa fa-users tip" data-placement="left" title="Back to Resellers"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="box-content">
            {{-- Filter Form --}}
            <form method="GET" action="{{ route('admin.resellers.notices_tracking') }}" class="well well-sm" style="margin-bottom: 15px;">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="row">
                    <div class="col-md-5" style="margin-bottom: 8px;">
                        <label style="font-weight: 600;">Select Notice (Broadcast or Specific)</label>
                        <select name="notice_id" class="form-control skip" onchange="this.form.submit()">
                            <option value="">-- All Individual Notices + Broadcast Summary --</option>
                            @foreach ($noticeOptions as $opt)
                                <option value="{{ $opt->id }}" {{ (int) $noticeId === (int) $opt->id ? 'selected' : '' }}>
                                    #{{ $opt->id }} - {{ \Illuminate\Support\Str::limit($opt->notice_title, 48) }}
                                    ({{ $opt->reseller_status === 'all_reseller' ? 'All Resellers' : ($opt->reseller_name ?: 'Reseller #' . $opt->reseller_id) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4" style="margin-bottom: 8px;">
                        <label style="font-weight: 600;">Search</label>
                        <input type="text" name="search" class="form-control" value="{{ $search }}"
                               placeholder="{{ $selectedNotice ? 'Store name, reseller name, phone...' : 'Notice title, store name, reseller name, phone...' }}">
                    </div>
                    <div class="col-md-3" style="margin-top: 24px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.resellers.notices_tracking') }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- Selected Notice Banner --}}
            @if ($selectedNotice)
                <div class="alert alert-info" style="background: #f4f9fd; color: #245269; border-color: #bce8f1;">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 style="margin-top: 0; margin-bottom: 6px;">
                                <i class="fa fa-bullhorn"></i> {{ $selectedNotice->notice_title }}
                            </h4>
                            <div style="margin-bottom: 6px; font-size: 12px;">
                                <strong>Target:</strong>
                                @if ($selectedNotice->reseller_status === 'all_reseller')
                                    <span class="label label-primary">All Resellers ({{ $totalResellersCount }})</span>
                                @else
                                    <span class="label label-info">Specific Reseller: {{ $selectedNotice->target_reseller_name ?: ('#' . $selectedNotice->reseller_id) }}</span>
                                @endif
                                &nbsp;|&nbsp;
                                <strong>Created:</strong>
                                {{ $selectedNotice->created_at ? \Carbon\Carbon::parse($selectedNotice->created_at)->format('d M Y h:i A') : '-' }}
                            </div>
                        </div>
                        <div class="pull-right">
                            <a href="{{ route('admin.resellers.notices_tracking') }}" class="btn btn-xs btn-default">
                                <i class="fa fa-arrow-left"></i> Back to All Notices
                            </a>
                        </div>
                    </div>
                    <div style="background: #fff; border: 1px solid #d9edf7; padding: 8px 12px; border-radius: 3px; margin-top: 4px;">
                        {!! nl2br(e($selectedNotice->notice_details)) !!}
                    </div>
                </div>
            @endif

            {{-- Broadcast Notices Summary (shown in Overview mode) --}}
            @if (!$selectedNotice && $broadcastNotices->isNotEmpty())
                <div class="panel panel-default" style="margin-bottom: 20px;">
                    <div class="panel-heading" style="font-weight: 600;">
                        <i class="fa fa-bullhorn text-primary"></i> Broadcast Notices (Sent to All {{ $totalResellersCount }} Resellers) — Click to View Read / Unread Reseller List
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover" style="margin-bottom: 0;">
                            <thead>
                                <tr class="active">
                                    <th style="width: 60px;">ID</th>
                                    <th>Notice Title</th>
                                    <th style="width: 160px;">Created At</th>
                                    <th class="text-center" style="width: 130px;">Read</th>
                                    <th class="text-center" style="width: 130px;">Unread</th>
                                    <th class="text-center" style="width: 140px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($broadcastNotices as $bNotice)
                                    @php
                                        $bRead = (int) $bNotice->read_count;
                                        $bUnread = max(0, $totalResellersCount - $bRead);
                                    @endphp
                                    <tr>
                                        <td>#{{ $bNotice->id }}</td>
                                        <td>
                                            <strong>{{ $bNotice->notice_title }}</strong>
                                            <div class="text-muted" style="font-size: 12px;">
                                                {{ \Illuminate\Support\Str::limit($bNotice->notice_details, 100) }}
                                            </div>
                                        </td>
                                        <td>{{ $bNotice->created_at ? \Carbon\Carbon::parse($bNotice->created_at)->format('d M Y h:i A') : '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.resellers.notices_tracking', ['notice_id' => $bNotice->id, 'status' => 'read']) }}"
                                               class="label label-success" style="font-size: 12px;">
                                                Read: {{ $bRead }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.resellers.notices_tracking', ['notice_id' => $bNotice->id, 'status' => 'unread']) }}"
                                               class="label label-warning" style="font-size: 12px;">
                                                Unread: {{ $bUnread }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.resellers.notices_tracking', ['notice_id' => $bNotice->id]) }}"
                                               class="btn btn-xs btn-primary">
                                                <i class="fa fa-list"></i> Reseller List
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Status Tabs --}}
            <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                <li class="{{ $statusFilter === 'all' ? 'active' : '' }}">
                    <a href="{{ route('admin.resellers.notices_tracking', array_filter(['notice_id' => $noticeId ?: null, 'status' => 'all', 'search' => $search !== '' ? $search : null])) }}">
                        All <span class="badge">{{ $counts['all'] }}</span>
                    </a>
                </li>
                <li class="{{ $statusFilter === 'read' ? 'active' : '' }}">
                    <a href="{{ route('admin.resellers.notices_tracking', array_filter(['notice_id' => $noticeId ?: null, 'status' => 'read', 'search' => $search !== '' ? $search : null])) }}">
                        <i class="fa fa-check-circle text-success"></i> Read <span class="badge" style="background-color: #3c763d;">{{ $counts['read'] }}</span>
                    </a>
                </li>
                <li class="{{ $statusFilter === 'unread' ? 'active' : '' }}">
                    <a href="{{ route('admin.resellers.notices_tracking', array_filter(['notice_id' => $noticeId ?: null, 'status' => 'unread', 'search' => $search !== '' ? $search : null])) }}">
                        <i class="fa fa-clock-o text-warning"></i> Unread <span class="badge" style="background-color: #8a6d3b;">{{ $counts['unread'] }}</span>
                    </a>
                </li>
            </ul>

            {{-- Main Tracking Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 55px;">SL</th>
                            @if (!$selectedNotice)
                                <th>Notice Title &amp; Details</th>
                                <th style="width: 145px;">Notice Date</th>
                            @endif
                            <th>Store Name</th>
                            <th>Reseller Name</th>
                            <th style="width: 130px;">Phone</th>
                            <th class="text-center" style="width: 100px;">Status</th>
                            <th class="text-center" style="width: 175px;">Read At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $row)
                            <tr>
                                <td>{{ ($records->currentPage() - 1) * $records->perPage() + $loop->iteration }}</td>
                                @if (!$selectedNotice)
                                    <td>
                                        <a href="{{ route('admin.resellers.notices_tracking', ['notice_id' => $row->notice_id]) }}" style="font-weight: 600;">
                                            {{ $row->notice_title }}
                                        </a>
                                        <div class="text-muted" style="font-size: 12px;">
                                            {{ \Illuminate\Support\Str::limit($row->notice_details, 95) }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ $row->notice_created_at ? \Carbon\Carbon::parse($row->notice_created_at)->format('d M Y h:i A') : '-' }}
                                    </td>
                                @endif
                                <td>{{ $row->store_name ?: '-' }}</td>
                                <td>
                                    @if ($row->reseller_id)
                                        <a href="{{ route('admin.reseller.details', $row->reseller_id) }}">
                                            {{ $row->reseller_name ?: ('Reseller #' . $row->reseller_id) }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $row->reseller_phone ?: '-' }}</td>
                                <td class="text-center">
                                    @if ((int) $row->is_read === 1)
                                        <span class="label label-success">Read</span>
                                    @else
                                        <span class="label label-warning">Unread</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($row->read_at)
                                        <div>{{ \Carbon\Carbon::parse($row->read_at)->format('d M Y h:i A') }}</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($row->read_at)->diffForHumans() }}</small>
                                    @elseif ((int) $row->is_read === 1)
                                        @php
                                            $fallbackReadAt = $selectedNotice ? ($selectedNotice->updated_at ?? null) : ($row->notice_updated_at ?? null);
                                        @endphp
                                        @if ($fallbackReadAt)
                                            <div>{{ \Carbon\Carbon::parse($fallbackReadAt)->format('d M Y h:i A') }}</div>
                                        @else
                                            <span class="text-muted">Read</span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $selectedNotice ? 6 : 8 }}" class="text-center text-muted" style="padding: 25px;">
                                    No notice tracking records found for this filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="clearfix">
                <div class="pull-left text-muted" style="margin-top: 10px;">
                    Showing {{ $records->firstItem() ?? 0 }} to {{ $records->lastItem() ?? 0 }} of {{ $records->total() }} entries
                </div>
                <div class="pull-right">
                    {{ $records->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

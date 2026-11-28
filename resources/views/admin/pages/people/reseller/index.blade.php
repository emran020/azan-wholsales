@extends('admin.layouts.master')
@section('title')
    Reseller List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Resellers</a></li>
                <li class="active">List Resellers</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Resellers
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('resellers-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#modalResellerADD" onclick="resetAddressBlocks()">
                                        <i class="fa fa-plus"></i>Add Resellers </a>
                                </li>
                            @endcan
                            @can('resellers-edit')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#autoDeactivateModal">
                                        <i class="fa fa-clock-o text-danger"></i> Auto-Deactivate 30d Inactive ({{ $tabCounts['inactive_30d'] ?? 0 }})
                                    </a>
                                </li>
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#noticeTemplatesModal">
                                        <i class="fa fa-bell-o text-primary"></i> Dynamic Notice Templates
                                    </a>
                                </li>
                            @endcan
                            <li>
                                <a href="{{ route('admin.resellers.notices_tracking') }}">
                                    <i class="fa fa-check-square-o text-success"></i> Notice Read / Unread Tracking
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.resellers.index', ['tab' => 'deactivated']) }}">
                                    <i class="fa fa-user-times"></i> Deactivated Resellers ({{ $tabCounts['deactivated'] ?? 0 }})
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.resellers.index', ['tab' => 'deactivated_stores']) }}">
                                    <i class="fa fa-ban"></i> Deactivated Stores ({{ $tabCounts['deactivated_stores'] ?? 0 }})
                                </a>
                            </li>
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
                    <p class="introtext">Please use the tabs and filters below to manage active, inactive (no order in last 30 days), and deactivated resellers &amp; reseller stores.
                    </p>

                    @php
                        $currentTab = $activeTab ?? request('tab', 'all');
                    @endphp

                    <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                        <li class="{{ $currentTab === 'all' ? 'active' : '' }}">
                            <a href="{{ route('admin.resellers.index', ['tab' => 'all']) }}">
                                <i class="fa fa-list"></i> All Resellers
                                <span class="badge">{{ $tabCounts['all'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li class="{{ $currentTab === 'inactive_30d' ? 'active' : '' }}">
                            <a href="{{ route('admin.resellers.index', ['tab' => 'inactive_30d']) }}">
                                <i class="fa fa-exclamation-triangle text-warning"></i> No Order &gt; 30 Days (Active)
                                <span class="badge" style="background-color:#f0ad4e;">{{ $tabCounts['inactive_30d'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li class="{{ $currentTab === 'active' ? 'active' : '' }}">
                            <a href="{{ route('admin.resellers.index', ['tab' => 'active']) }}">
                                <i class="fa fa-check-circle text-success"></i> Active
                                <span class="badge" style="background-color:#5cb85c;">{{ $tabCounts['active'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li class="{{ $currentTab === 'deactivated' ? 'active' : '' }}">
                            <a href="{{ route('admin.resellers.index', ['tab' => 'deactivated']) }}">
                                <i class="fa fa-user-times text-danger"></i> Deactivated Resellers
                                <span class="badge" style="background-color:#d9534f;">{{ $tabCounts['deactivated'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li class="{{ $currentTab === 'deactivated_stores' ? 'active' : '' }}">
                            <a href="{{ route('admin.resellers.index', ['tab' => 'deactivated_stores']) }}">
                                <i class="fa fa-ban text-danger"></i> Deactivated Stores
                                <span class="badge" style="background-color:#d9534f;">{{ $tabCounts['deactivated_stores'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li class="{{ $currentTab === 'pending' ? 'active' : '' }}">
                            <a href="{{ route('admin.resellers.index', ['tab' => 'pending']) }}">
                                <i class="fa fa-hourglass-half text-info"></i> Pending Approval
                                <span class="badge">{{ $tabCounts['pending'] ?? 0 }}</span>
                            </a>
                        </li>
                    </ul>

                    @if ($currentTab === 'inactive_30d')
                        <div class="alert alert-warning" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <div>
                                <i class="fa fa-info-circle"></i>
                                <strong>Eligible for Auto-Deactivation:</strong>
                                Showing active resellers (past the 30-day grace period) with no valid order in the last 30 days. The daily scheduler automatically deactivates them at 02:00 AM, or you can run it now.
                            </div>
                            @can('resellers-edit')
                                @if (($tabCounts['inactive_30d'] ?? 0) > 0)
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#autoDeactivateModal">
                                        <i class="fa fa-bolt"></i> Deactivate All {{ $tabCounts['inactive_30d'] }} Eligible Now
                                    </button>
                                @endif
                            @endcan
                        </div>
                    @endif

                    <div id="form" style="display: {{ request()->search == '1' || request()->filled('deactivation_filter') || request()->filled('activity_filter') ? 'block' : 'none' }};">

                        <form action="{{ route('admin.resellers.index') }}" method="GET" accept-charset="utf-8">
                            <input type="hidden" name="search" value="1">
                            <input type="hidden" name="tab" value="{{ $currentTab }}">

                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="reseller_store_name">Store Name</label>
                                        <input type="text" class="form-control" name="store_name"
                                               value="{{ request()->store_name }}" id="reseller_store_name"
                                               placeholder="Enter Store Name" autocomplete="on">

                                        <input type="hidden" id="reseller_store_id" name="reseller_store_id"
                                               value="{{ request()->reseller_store_id }}">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="reseller_name">Reseller Name</label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ request()->name }}" id="reseller_name"
                                            placeholder="Enter Owner Name" autocomplete="on">

                                        <input type="hidden" id="reseller_id" name="reseller_id"
                                            value="{{ request()->reseller_id }}">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" minlength="11" maxlength="11" name="phone" value="{{ request()->phone }}"
                                            class="form-control" id="phone" placeholder="Enter Phone Number">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="deactivation_filter">Deactivation Type</label>
                                        <select name="deactivation_filter" id="deactivation_filter" class="form-control">
                                            <option value="">All Types</option>
                                            <option value="auto_inactivity" {{ request('deactivation_filter') === 'auto_inactivity' ? 'selected' : '' }}>Auto (30d No Order)</option>
                                            <option value="manual" {{ request('deactivation_filter') === 'manual' ? 'selected' : '' }}>Manual Deactivated</option>
                                            @if (in_array($currentTab, ['deactivated', 'deactivated_stores'], true))
                                                <option value="all_inactive" {{ request('deactivation_filter') === 'all_inactive' ? 'selected' : '' }}>Include Unapproved</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                @if ($currentTab !== 'deactivated_stores')
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="activity_filter">Order Activity</label>
                                            <select name="activity_filter" id="activity_filter" class="form-control">
                                                <option value="">All Activity</option>
                                                <option value="no_order_30d" {{ request('activity_filter') === 'no_order_30d' ? 'selected' : '' }}>No Order in 30 Days</option>
                                                <option value="no_order_60d" {{ request('activity_filter') === 'no_order_60d' ? 'selected' : '' }}>No Order in 60 Days</option>
                                                <option value="never_ordered" {{ request('activity_filter') === 'never_ordered' ? 'selected' : '' }}>Never Ordered</option>
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="email">Owner Email</label>
                                            <input type="email" name="email" value="{{ request()->email }}"
                                                class="form-control" id="email" placeholder="Enter Email">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-sm-2">
                                    <label>&nbsp;</label>
                                    <div style="display:flex; gap:6px;">
                                        <button type="submit" id="sub" name="submit_report" value="Submit"
                                            class="btn btn-primary" style="flex:1;">
                                            Filter
                                        </button>
                                        <a href="{{ route('admin.resellers.index', ['tab' => $currentTab]) }}" class="btn btn-danger" style="flex:1;">Reset</a>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    @include('admin.alert_message')

                    @if ($currentTab === 'deactivated_stores')
                        {{-- DEACTIVATED RESELLER STORES LIST --}}
                        @can('resellers-edit')
                            <form id="bulkReactivateStoresForm" action="{{ route('admin.resellers.bulk_reactivate') }}" method="POST" style="margin-bottom: 10px; display:none;">
                                @csrf
                                <input type="hidden" name="target_type" value="stores">
                                <div id="bulkStoreHiddenInputs"></div>
                                <div class="well well-sm" style="margin-bottom:0; display:flex; align-items:center; justify-content:space-between;">
                                    <span><strong id="selectedStoresCount">0</strong> deactivated store(s) selected</span>
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Reactivate all selected reseller stores (and their owner resellers if deactivated)? They will receive a 30-day grace period.');">
                                        <i class="fa fa-check-circle"></i> Reactivate Selected Stores
                                    </button>
                                </div>
                            </form>
                        @endcan

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped reports-table">
                                <thead>
                                    <tr>
                                        @can('resellers-edit')
                                            <th style="width:32px; text-align:center;">
                                                <input type="checkbox" id="selectAllStores" class="skip" style="width:16px; height:16px; cursor:pointer; margin:0;">
                                            </th>
                                        @endcan
                                        <th style="width:40px; text-align:center;">SL</th>
                                        <th>Store Name &amp; URL</th>
                                        <th>Store Phone</th>
                                        <th>Owner Reseller</th>
                                        <th>Last Order</th>
                                        <th>Deactivated Reason &amp; Date</th>
                                        <th style="width:120px; text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($deactivatedStores as $store)
                                        <tr>
                                            @can('resellers-edit')
                                                <td class="text-center">
                                                    <input type="checkbox" class="bulk-store-checkbox skip" value="{{ $store->id }}" style="width:16px; height:16px; cursor:pointer; margin:0;">
                                                </td>
                                            @endcan
                                            <td class="text-center">{{ ($deactivatedStores->currentPage() - 1) * $deactivatedStores->perPage() + $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $store->store_name }}</strong>
                                                @if ($store->store_url)
                                                    <br><small class="text-muted">{{ $store->store_url }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $store->store_phone ?: '-' }}</td>
                                            <td>
                                                @if ($store->reseller)
                                                    <a href="{{ route('admin.reseller.details', $store->reseller->id) }}">
                                                        {{ $store->reseller->name }}
                                                    </a>
                                                    <br><small class="text-muted">{{ $store->reseller->phone }}</small>
                                                    @if ((int) $store->reseller->status === 1)
                                                        <span class="label label-success" style="font-size:10px;">Owner Active</span>
                                                    @else
                                                        <span class="label label-danger" style="font-size:10px;">Owner Deactive</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($store->last_order_date)
                                                    <span>{{ \Carbon\Carbon::parse($store->last_order_date)->format('d M Y') }}</span>
                                                    <br><small class="text-muted">({{ \Carbon\Carbon::parse($store->last_order_date)->diffForHumans() }})</small>
                                                @else
                                                    <span class="text-muted">Never</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($store->deactivation_type === 'auto_inactivity')
                                                    <span class="label label-warning"><i class="fa fa-clock-o"></i> Auto (30d No Order)</span>
                                                @elseif ($store->deactivation_type === 'manual')
                                                    <span class="label label-danger"><i class="fa fa-hand-paper-o"></i> Manual</span>
                                                @else
                                                    <span class="label label-default">Inactive</span>
                                                @endif
                                                @if ($store->deactivated_at)
                                                    <br><small class="text-muted">On {{ $store->deactivated_at->format('d M Y H:i') }}</small>
                                                @endif
                                                @if ($store->deactivation_reason)
                                                    <br><small class="text-muted">{{ $store->deactivation_reason }}</small>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @can('resellers-edit')
                                                    <button type="button" class="btn btn-success btn-xs"
                                                        onclick="openStoreStatusModal({{ $store->id }}, 1, @js($store->store_name))">
                                                        <i class="fa fa-refresh"></i> Reactivate
                                                    </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted" style="padding: 25px;">
                                                No deactivated reseller stores found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6">{{ $deactivatedStores->links() }}</div>
                            </div>
                        </div>
                    @else
                        {{-- RESELLERS LIST --}}
                        @can('resellers-edit')
                            @if ($currentTab === 'deactivated')
                                <form id="bulkReactivateResellersForm" action="{{ route('admin.resellers.bulk_reactivate') }}" method="POST" style="margin-bottom: 10px; display:none;">
                                    @csrf
                                    <input type="hidden" name="target_type" value="resellers">
                                    <input type="hidden" name="reactivate_stores" value="1">
                                    <div id="bulkResellerHiddenInputs"></div>
                                    <div class="well well-sm" style="margin-bottom:0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                                        <span><strong id="selectedResellersCount">0</strong> deactivated reseller(s) selected</span>
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Reactivate all selected resellers and their stores? They will receive a 30-day grace period.');">
                                            <i class="fa fa-check-circle"></i> Reactivate Selected Resellers &amp; Stores
                                        </button>
                                    </div>
                                </form>
                            @endif
                        @endcan

                        <div class="table-responsive">
                            <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                                <thead>
                                    <tr>
                                        @can('resellers-edit')
                                            @if ($currentTab === 'deactivated')
                                                <th style="width:32px; text-align:center;">
                                                    <input type="checkbox" id="selectAllResellers" class="skip" style="width:16px; height:16px; cursor:pointer; margin:0;">
                                                </th>
                                            @endif
                                        @endcan
                                        <th style="min-width:30px; width: 30px; text-align: center;">
                                            SL
                                        </th>
                                        <th>Store(s)</th>
                                        <th>Owner Name</th>
                                        <th>Email Address</th>
                                        <th>Phone</th>
                                        <th class="text-center">Last Order</th>
                                        <th class="text-center">Status</th>
                                        <th style="width:100px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                    @forelse ($resellers as $reseller)
                                        <tr>
                                            @can('resellers-edit')
                                                @if ($currentTab === 'deactivated')
                                                    <td class="text-center">
                                                        <input type="checkbox" class="bulk-reseller-checkbox skip" value="{{ $reseller->id }}" style="width:16px; height:16px; cursor:pointer; margin:0;">
                                                    </td>
                                                @endif
                                            @endcan
                                            <td class="text-center">
                                                {{ ($resellers->currentPage() - 1) * $resellers->perPage() + $loop->iteration }}
                                            </td>
                                            <td>
                                                @if ($reseller->stores && $reseller->stores->isNotEmpty())
                                                    @foreach ($reseller->stores as $storeItem)
                                                        <div style="margin-bottom: 3px;">
                                                            <span>{{ $storeItem->store_name }}</span>
                                                            @if ((int) $storeItem->status === 1)
                                                                <span class="label label-success" style="font-size:10px; cursor:pointer;"
                                                                    @can('resellers-edit') onclick="openStoreStatusModal({{ $storeItem->id }}, 0, @js($storeItem->store_name))" title="Click to deactivate store" @endcan>
                                                                    Active
                                                                </span>
                                                            @else
                                                                <span class="label label-danger" style="font-size:10px; cursor:pointer;"
                                                                    @can('resellers-edit') onclick="openStoreStatusModal({{ $storeItem->id }}, 1, @js($storeItem->store_name))" title="Click to reactivate store" @endcan>
                                                                    {{ $storeItem->deactivation_type === 'auto_inactivity' ? 'Auto-Off' : 'Off' }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td onClick="showResellerModal({{ $reseller->id }})" data-toggle="modal"
                                                data-target="#resellerModalView" tabindex="-1" style="cursor:pointer;">
                                                {{ $reseller->name }}
                                            </td>
                                            <td onClick="showResellerModal({{ $reseller->id }})" data-toggle="modal"
                                                data-target="#resellerModalView" tabindex="-1" style="cursor:pointer;">{{ $reseller->email }}</td>
                                            <td onClick="showResellerModal({{ $reseller->id }})" data-toggle="modal"
                                                data-target="#resellerModalView" tabindex="-1" style="cursor:pointer;">{{ $reseller->phone }}</td>
                                            <td class="text-center">
                                                @if ($reseller->last_order_date)
                                                    @php
                                                        $lastOrderCarbon = \Carbon\Carbon::parse($reseller->last_order_date);
                                                        $isOver30d = $lastOrderCarbon->lt(\Carbon\Carbon::today()->subDays(30));
                                                    @endphp
                                                    <span class="{{ $isOver30d ? 'text-danger' : 'text-success' }}" style="font-weight:600;">
                                                        {{ $lastOrderCarbon->format('d M Y') }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">({{ $lastOrderCarbon->diffForHumans() }} &middot; {{ (int) $reseller->valid_orders_count }} ord)</small>
                                                @else
                                                    <span class="text-muted">Never</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($reseller->status == 0)
                                                    @if ($reseller->deactivation_type === 'auto_inactivity')
                                                        <span onclick="getResellerID({{ $reseller->id }})" data-toggle="modal"
                                                            data-target="#activeModal" class="row_status label label-warning tip"
                                                            title="{{ $reseller->deactivation_reason ?: 'Auto-deactivated due to 30 days without orders' }}"
                                                            style="cursor:pointer;">
                                                            <i class="fa fa-clock-o"></i>&nbsp;Auto-Deactive (30d)
                                                        </span>
                                                    @elseif ($reseller->deactivation_type === 'manual')
                                                        <span onclick="getResellerID({{ $reseller->id }})" data-toggle="modal"
                                                            data-target="#activeModal" class="row_status label label-danger tip"
                                                            title="{{ $reseller->deactivation_reason ?: 'Manually deactivated' }}"
                                                            style="cursor:pointer;">
                                                            <i class="fa fa-close"></i>&nbsp;Manual Deactive
                                                        </span>
                                                    @elseif ((int) $reseller->valid_orders_count === 0)
                                                        <span onclick="getResellerID({{ $reseller->id }})" data-toggle="modal"
                                                            data-target="#activeModal" class="row_status label label-default tip"
                                                            title="Click to approve &amp; activate reseller"
                                                            style="cursor:pointer;">
                                                            <i class="fa fa-hourglass-o"></i>&nbsp;Pending
                                                        </span>
                                                    @else
                                                        <span onclick="getResellerID({{ $reseller->id }})" data-toggle="modal"
                                                            data-target="#activeModal" class="row_status label label-danger"
                                                            style="cursor:pointer;">
                                                            <i class="fa fa-close"></i>&nbsp;Deactive
                                                        </span>
                                                    @endif
                                                    @if ($reseller->deactivated_at)
                                                        <div style="font-size:11px; color:#777; margin-top:3px;">
                                                            {{ $reseller->deactivated_at->format('d M Y') }}
                                                        </div>
                                                    @endif
                                                @elseif ($reseller->status == 1)
                                                    <span onclick="getResellerID({{ $reseller->id }})" data-toggle="modal"
                                                        data-target="#deactiveModal" class="row_status label label-success"
                                                        style="cursor:pointer;">
                                                        <i class="fa fa-check"></i>&nbsp;Active
                                                    </span>
                                                    @if ($reseller->reactivated_at && $reseller->reactivated_at->gte(now()->subDays(30)))
                                                        <div style="font-size:10px; color:#31708f; margin-top:3px;" title="Reactivated on {{ $reseller->reactivated_at->format('d M Y') }} (30d grace period)">
                                                            <i class="fa fa-shield"></i> Grace until {{ $reseller->reactivated_at->copy()->addDays(30)->format('d M') }}
                                                        </div>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.reseller.details', $reseller->id) }}">
                                                                <i class="fa fa-file-text-o"></i> Reseller Details
                                                            </a>
                                                        </li>
                                                        @can('resellers-edit')
                                                            @if ($reseller->status == 0)
                                                                <li>
                                                                    <a href="#" onclick="getResellerID({{ $reseller->id }})" data-toggle="modal" data-target="#activeModal">
                                                                        <i class="fa fa-refresh text-success"></i> Activate / Reactivate
                                                                    </a>
                                                                </li>
                                                            @else
                                                                <li>
                                                                    <a href="#" onclick="getResellerID({{ $reseller->id }})" data-toggle="modal" data-target="#deactiveModal">
                                                                        <i class="fa fa-ban text-danger"></i> Deactivate Reseller
                                                                    </a>
                                                                </li>
                                                            @endif
                                                            <li>
                                                                <a href=""
                                                                    onClick="editResellerModal({{ $reseller->id }})"
                                                                    data-toggle="modal" data-target="#modalResellerEditForm">
                                                                    <i class="fa fa-edit"></i>Edit Reseller
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @if($reseller->resellerStores)
                                                        <li>
                                                            <a href="#" data-toggle="modal" data-target="#modalAddAddress"
                                                                onclick="openAddAddressModal({{ $reseller->resellerStores?->id }})">
                                                                <i class="fa fa-map-marker"></i>Add Address 
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" data-toggle="modal" data-target="#modalShowAddress"
                                                                onclick="openShowAddressModal({{ $reseller->resellerStores?->id }})">
                                                                <i class="fa fa-map"></i>Show Address
                                                            </a>
                                                        </li>
                                                        @else
                                                        <li>
                                                            <a href="#" data-toggle="modal" data-target="#modalCreateStore"
                                                                onclick="openCreateStoreModal({{ $reseller->id }})">
                                                                <i class="fa fa-plus"></i>Create Store
                                                            </a>
                                                        </li>
                                                        @endif
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.reseller.create_invoice', $reseller->id) }}">
                                                                <i class="fa fa-download"></i>Create Invoice
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.reseller.invoice_list', $reseller->id) }}">
                                                                <i class="fa fa-download"></i>Invoice List
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.reseller.paymentout_list', $reseller->id) }}">
                                                                <i class="fa fa-save"></i>Payment Out List
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.reseller.paymentout_create', $reseller->id) }}">
                                                                <i class="fa fa-save"></i>Reseller Payment Out
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted" style="padding: 25px;">
                                                No resellers found matching the selected criteria.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $resellers->links() }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalResellerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Reseller</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form id="addResellerForm" action="{{ route('admin.resellers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #3c8dbc; font-weight: bold; margin-top: 0;">
                                    <i class="fa fa-user"></i> Personal Information 
                                </h5>
                                <div class="md-form mb-6">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control validate"
                                        placeholder="Name">
                                    <span class="text-danger error-text name_error"></span>
                                </div>

                                <div class="md-form mb-6">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control validate"
                                        placeholder="Email">
                                    <span class="text-danger error-text email_error" id="email_error"></span>
                                </div>
                                <div class="md-form mb-6">
                                    <label for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control validate"
                                        placeholder="01xxxxxxxxx" minlength="11" maxlength="11">
                                    <span class="text-danger error-text phone_error" id="phone_error"></span>
                                </div>
                                <div class="md-form mb-6">
                                    <label for="nid_no">NID No</label>
                                    <input type="text" name="nid_no" id="nid_no" class="form-control validate"
                                        placeholder="NID no">
                                    <span class="text-danger error-text nid_no_error" id="nid_no_error"></span>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="reseller_percentage">Reseller Percentage</label>
                                    <input type="number" name="reseller_percentage" id="reseller_percentage"
                                        class="form-control validate" placeholder="Reseller Percentage">
                                    <span class="text-danger error-text reseller_percentage_error"></span>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="packet_size_id">Packet Type</label>
                                    <select name="packet_size_id" id="packet_size_id" class="form-control">
                                        <option value="" data-price="">-- Select Packet Type --</option>
                                        @foreach ($packetSizes as $packet)
                                            <option value="{{ $packet->id }}" data-price="{{ $packet->price }}">
                                                {{ $packet->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger error-text packet_size_id_error"></span>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="packet_charge">Packet Charge</label>
                                    <input type="text" id="packet_charge" class="form-control" readonly
                                        value="" placeholder="Select a packet type">
                                </div>
                                <div class="md-form mb-6">
                                    <label for="password">Password</label>
                                    <input type="text" name="password" id="password" class="form-control validate"
                                        value="" placeholder="Password">
                                </div>
                            </div>
                             <div class="col-md-6">
                                <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #00a65a; font-weight: bold; margin-top: 10px;">
                                    <i class="fa fa-shopping-cart"></i> Store Information
                                </h5>
                                <div class="md-form mb-4">
                                    <label for="store_name">Store Name</label>
                                    <input type="text" name="store_name" id="store_name"
                                        Class="form-control validate" placeholder="Store Name">
                                    <span class="text-danger error-text store_name_error"></span>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="store_phone">Store Phone</label>
                                    <input type="text" name="store_phone" id="store_phone"
                                        Class="form-control validate" placeholder="Store Phone">
                                    <span class="text-danger error-text store_phone_error"></span>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="md-form mb-4">
                                            <label for="store_type">Store Type</label>
                                            <select class="form-control" name="store_type" id="store_type">
                                                <option value="">Select Type</option>
                                                <option value="Facebook">Facebook</option>
                                                <option value="Youtube">Youtube</option>
                                                <option value="Instagram">Instagram</option>
                                                <option value="Website">Website</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <span class="text-danger error-text store_type_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="md-form mb-4">
                                            <label for="store_url">Store Url</label>
                                            <input type="url" name="store_url" id="store_url" Class="form-control validate"
                                                placeholder="Store Url">
                                            <span class="text-danger error-text store_url_error"></span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #00a65a; font-weight: bold; margin-top: 10px;">
                                    <i class="fa fa-truck"></i> Store Shipping Charges Information
                                    <label for="shipping_charge_disable" style="font-weight: normal; float: right; font-size: 13px; margin-top: -5px;">
                                        <input type="checkbox" name="shipping_charge_disable" id="shipping_charge_disable" value="1"> Disable
                                    </label>
                                </h5>
                                <div class="md-form mb-4">
                                    <label for="dhaka_inside">Dhaka Inside</label>
                                    <input type="number" name="dhaka_inside" id="dhaka_inside"
                                        Class="form-control validate" placeholder="Dhaka Inside">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="dhaka_outside">Dhaka Outside</label>
                                    <input type="number" name="dhaka_outside" id="dhaka_outside"
                                        Class="form-control validate" placeholder="Dhaka Outside">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Add Reseller</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Add Address Modal --}}
    <div class="modal fade" id="modalAddAddress" tabindex="-1" role="dialog" aria-labelledby="addAddressModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold"><i class="fa fa-map-marker"></i> Add Address</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addAddressForm" action="{{ route('admin.resellers.store_address') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="reseller_store_id" id="address_reseller_store_id" value="">
                    <div class="modal-body">
                        <div id="addresses-container">
                            {{-- Address blocks will be added here dynamically --}}
                        </div>
                        <span class="text-danger error-text addresses_error"></span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="addAddressBtn"><i class="fa fa-plus"></i> Add More Address</button>
                        <button type="submit" class="btn btn-primary">Save Addresses</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Add Address Modal --}}

    {{-- Start Create Store Modal --}}
    <div class="modal fade" id="modalCreateStore" tabindex="-1" role="dialog" aria-labelledby="createStoreModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold"><i class="fa fa-store"></i> Create Store</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="createStoreForm" action="{{ route('admin.resellers.store_store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="reseller_id" id="create_store_reseller_id" value="">
                    <div class="modal-body">
                        <div class="md-form mb-4">
                            <label for="create_store_name">Store Name</label>
                            <input type="text" name="store_name" id="create_store_name" class="form-control validate" placeholder="Store Name">
                            <span class="text-danger error-text store_name_error"></span>
                        </div>
                        <div class="md-form mb-4">
                            <label for="create_store_phone">Store Phone</label>
                            <input type="text" name="store_phone" id="create_store_phone" class="form-control validate" placeholder="Store Phone">
                            <span class="text-danger error-text store_phone_error"></span>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="md-form mb-4">
                                    <label for="create_store_type">Store Type</label>
                                    <select class="form-control" name="store_type" id="create_store_type">
                                        <option value="">Select Type</option>
                                        <option value="1">Facebook</option>
                                        <option value="2">Youtube</option>
                                        <option value="3">Instagram</option>
                                        <option value="4">Website</option>
                                        <option value="5">Other</option>
                                    </select>
                                    <span class="text-danger error-text store_type_error"></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="md-form mb-4">
                                    <label for="create_store_url">Store Url</label>
                                    <input type="url" name="store_url" id="create_store_url" class="form-control validate" placeholder="Store Url">
                                    <span class="text-danger error-text store_url_error"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Create Store</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Create Store Modal --}}

    {{-- Start Show Address Modal --}}
    <div class="modal fade" id="modalShowAddress" tabindex="-1" role="dialog" aria-labelledby="showAddressModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold"><i class="fa fa-map-marker"></i> Address List</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="showAddressContent">
                    <p class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</p>
                </div>
            </div>
        </div>
    </div>
    {{-- End Show Address Modal --}}

    {{-- Start Edit Address Modal --}}
    <div class="modal fade" id="modalEditAddress" tabindex="-1" role="dialog" aria-labelledby="editAddressModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold"><i class="fa fa-edit"></i> Edit Address</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editAddressForm" action="{{ route('admin.resellers.update_address') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="address_id" id="edit_address_id" value="">
                    <input type="hidden" name="reseller_store_id" id="edit_address_reseller_store_id" value="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="edit_address_text">Address</label>
                                    <input type="text" name="address" id="edit_address_text" class="form-control" placeholder="Enter Address">
                                    <span class="text-danger error-text address_error"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="edit_address_type">Type</label>
                                    <select name="type" id="edit_address_type" class="form-control">
                                        <option value="primary">Primary</option>
                                        <option value="secondary">Secondary</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="edit_address_district_id">District</label>
                                    <select class="form-control select2" name="district_id" id="edit_address_district_id"
                                        onchange="getAreaEditAddress()">
                                        <option value="">Select District</option>
                                        @foreach ($districts as $item)
                                            <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger error-text district_id_error"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="edit_address_area_id">Area</label>
                                    <span id="edit_address_area_container">
                                        <select class="form-control" name="area_id" id="edit_address_area_id">
                                            <option value="">Select Area</option>
                                        </select>
                                    </span>
                                    <span class="text-danger error-text area_id_error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="md-form mb-4">
                            <label for="edit_address_zip">Postal Code</label>
                            <input type="text" name="zip_code" id="edit_address_zip" class="form-control" placeholder="Zip Code">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Edit Address Modal --}}


    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalResellerEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Reseller Information</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateResellerFormModal">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
    {{-- Start Show Modal --}}
    <div class="modal fade" id="resellerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <span id="reseller_details_content"></span>
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('.tip').tooltip();
                    });
                </script>
            </div>
        </div>
    </div>

    </div>
    <div class="modal fade" id="deactiveModal" tabindex="-1" role="dialog" aria-labelledby="deactiveModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Deactivate Reseller</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.reseller.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="reseller_id" id="deactive_reseller_id" value="">
                    <input type="hidden" name="status" value="0">
                    <div class="modal-body">
                        <p>Are you sure you want to deactivate this reseller?</p>
                        <div class="form-group">
                            <label for="deactivation_reason_input">Reason (Optional)</label>
                            <input type="text" name="reason" id="deactivation_reason_input" class="form-control"
                                placeholder="e.g. Requested by reseller / Policy violation">
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="affect_stores" value="0">
                            <label>
                                <input type="checkbox" name="affect_stores" value="1" checked>
                                Also deactivate all associated reseller stores
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <input type="submit" value="Deactivate" class="btn btn-danger">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="activeModal" tabindex="-1" role="dialog" aria-labelledby="activeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Activate / Reactivate Reseller</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.reseller.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="reseller_id" id="active_reseller_id" value="">
                    <input type="hidden" name="status" value="1">
                    <div class="modal-body">
                        <p>Are you sure you want to activate this reseller?</p>
                        <div class="form-group">
                            <input type="hidden" name="affect_stores" value="0">
                            <label>
                                <input type="checkbox" name="affect_stores" value="1" checked>
                                Also activate / reactivate associated reseller stores
                            </label>
                        </div>
                        <p class="text-muted" style="font-size: 12px; margin-bottom: 0;">
                            <i class="fa fa-shield"></i> Reactivated resellers and stores receive a <strong>30-day grace period</strong> before automatic inactivity checks apply again.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <input type="submit" value="Activate" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="storeStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold" id="storeStatusModalTitle">Update Store Status</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.resellers.store_status') }}" method="POST">
                    @csrf
                    <input type="hidden" name="store_id" id="modal_store_id" value="">
                    <input type="hidden" name="status" id="modal_store_status" value="1">
                    <div class="modal-body">
                        <p id="storeStatusModalMessage"></p>
                        <div class="form-group" id="storeDeactivateReasonGroup" style="display:none;">
                            <label for="store_status_reason">Reason (Optional)</label>
                            <input type="text" name="reason" id="store_status_reason" class="form-control"
                                placeholder="Enter reason for store deactivation">
                        </div>
                        <p id="storeGraceNote" class="text-muted" style="font-size:12px; margin-bottom:0;">
                            <i class="fa fa-info-circle"></i> If the owner reseller is currently deactivated, they will also be reactivated automatically with a 30-day grace period.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="storeStatusSubmitBtn">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @can('resellers-edit')
        <div class="modal fade" id="autoDeactivateModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Auto-Deactivate Inactive Resellers &amp; Stores</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.resellers.auto_deactivate_now') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <p>
                                Currently <strong>{{ $tabCounts['inactive_30d'] ?? 0 }}</strong> active reseller(s) (past the 30-day grace period) have placed no valid order in the last 30 days.
                            </p>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="inactivity_days_input">Inactivity Window (Days)</label>
                                        <input type="number" name="days" id="inactivity_days_input" class="form-control" value="30" min="1" max="365">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="grace_days_input">Grace Period (Days)</label>
                                        <input type="number" name="grace" id="grace_days_input" class="form-control" value="30" min="0" max="365">
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted" style="font-size:12px; margin-bottom:0;">
                                All deactivated resellers and stores are logged and can be reactivated anytime from the <strong>Deactivated Resellers</strong> / <strong>Deactivated Stores</strong> tabs.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fa fa-bolt"></i> Run Auto-Deactivation Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="noticeTemplatesModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">
                            <i class="fa fa-bell-o"></i> Reseller Status Dynamic Notice Templates
                        </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.resellers.notice_templates.update') }}" method="POST">
                        @csrf
                        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                            <div class="alert alert-info" style="margin-bottom: 15px; font-size: 12px;">
                                <strong>Available Dynamic Placeholders:</strong>
                                <code>{name}</code> (Reseller Name),
                                <code>{store_name}</code> (Store Name),
                                <code>{days}</code> (Inactivity Days, e.g. 30),
                                <code>{reason}</code> (Deactivation Reason).
                                <br>Templates are stored directly in the <code>notices</code> table.
                            </div>

                            @foreach (($noticeTemplates ?? []) as $tplType => $tplData)
                                <div style="border: 1px solid #e5e5e5; border-radius: 4px; padding: 12px; margin-bottom: 12px; background: #fafafa;">
                                    <h5 style="margin-top: 0; font-weight: bold; color: #3c8dbc;">
                                        {{ $tplData['label'] }} <small class="text-muted">({{ $tplType }})</small>
                                    </h5>
                                    <div class="form-group" style="margin-bottom: 8px;">
                                        <label>Notice Title *</label>
                                        <input type="text"
                                            name="templates[{{ $tplType }}][notice_title]"
                                            class="form-control"
                                            value="{{ $tplData['notice_title'] }}"
                                            required>
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Notice Details *</label>
                                        <textarea
                                            name="templates[{{ $tplType }}][notice_details]"
                                            class="form-control skip"
                                            rows="3"
                                            required>{{ $tplData['notice_details'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Save Templates
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
    {{-- End Show Modal --}}
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });

        $(document).on('ifChanged change', '#shipping_charge_disable', function() {
            syncShippingChargeDisable($(this).closest('.modal'));
        });

        function syncShippingChargeDisable($modal) {
            var $checkbox = $modal.find('#shipping_charge_disable');
            if ($checkbox.length === 0) {
                return;
            }
            var $inputs = $modal.find('#dhaka_inside, #dhaka_outside');
            if ($checkbox.is(':checked')) {
                $inputs.val('').prop('disabled', true);
            } else {
                $inputs.prop('disabled', false);
            }
        }

        function editResellerModal(resellerId) {
            // console.log(customerId);
            $.ajax({
                    url: '{{ URL::route('admin.resellers.edit', 'resellerId') }}',
                    type: 'GET',
                    data: {
                        id: resellerId
                    },

                })

                .done(function(data) {
                    $("#UpdateResellerFormModal").html(data.html);
                    $('#UpdateResellerFormModal .select2').select2();
                    syncShippingChargeDisable($('#UpdateResellerFormModal').closest('.modal'));
                    // console.log(data);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

        }

        function showResellerModal(resellerId) {
            $.ajax({
                    url: "{{ route('admin.resellers.show', ':id') }}".replace(':id', resellerId),
                    type: 'GET'
                })
                .done(function(data) {
                    if (data.error) {
                        alert(data.error);
                    } else {
                        const html = data && data.html ? data.html : data;
                        $("#reseller_details_content").html(html);
                        $('#resellerModalView').modal('show');
                    }
                })
                .fail(function() {
                    alert("server not responding....");
                });
        }

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });


        // --- Dynamic Address Management ---
        var addressIndex = 0;
        var districts = @json($districts);

        function getAddressBlockHtml(idx) {
            var districtOptions = '<option value="">Select District</option>';
            districts.forEach(function(d) {
                districtOptions += '<option value="' + d.id + '">' + d.district_name + '</option>';
            });

            return `
                <div class="address-block" data-index="${idx}" style="margin-bottom:15px; border-bottom:1px dashed #ccc; padding-bottom:10px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <h5 style="background: #e8f4fc; padding: 8px 10px; border-left: 5px solid #3c8dbc; font-weight: bold; margin-top: 0; font-size: 13px; margin-bottom:0; flex:1; margin-right:10px;">
                            <i class="fa fa-map-marker"></i> Address #${idx + 1}
                        </h5>
                        <label style="margin:0; font-size:13px; white-space:nowrap; margin-right:10px;">
                            <input type="checkbox" class="primary-checkbox" name="addresses[${idx}][is_primary]" value="1"
                                onchange="handlePrimaryCheckbox(this)">
                            Primary
                        </label>
                        <button type="button" class="btn btn-danger btn-xs remove-address-btn" onclick="removeAddressBlock(this)" title="Remove Address">
                            <i class="fa fa-times"></i> Remove
                        </button>
                    </div>
                    <div class="md-form mb-4">
                        <label for="addresses_${idx}_address">Address</label>
                        <input type="text" name="addresses[${idx}][address]" id="addresses_${idx}_address"
                            class="form-control validate" placeholder="Enter Address">
                        <span class="text-danger error-text addr_${idx}_address_error"></span>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="md-form mb-4">
                                <label for="addresses_${idx}_district_id">District</label>
                                <select class="form-control address-district-select" name="addresses[${idx}][district_id]"
                                    id="addresses_${idx}_district_id">
                                    ${districtOptions}
                                </select>
                                <span class="text-danger error-text addr_${idx}_district_id_error"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="md-form mb-4">
                                <label for="addresses_${idx}_area_id">Area</label>
                                <span class="address-area-container" id="address_area_${idx}">
                                    <select class="form-control" name="addresses[${idx}][area_id]"
                                        id="addresses_${idx}_area_id">
                                        <option value="">Select Area</option>
                                    </select>
                                </span>
                                <span class="text-danger error-text addr_${idx}_area_id_error"></span>
                            </div>
                        </div>
                    </div>
                    <div class="md-form mb-4">
                        <label for="addresses_${idx}_zip">Postal Code</label>
                        <input type="text" name="addresses[${idx}][zip]" id="addresses_${idx}_zip"
                            class="form-control validate" placeholder="Zip Code">
                    </div>
                </div>`;
        }

        function addAddressBlock() {
            var idx = addressIndex;
            var html = getAddressBlockHtml(idx);
            $('#addresses-container').append(html);
            var $block = $('#addresses-container').find('.address-block:last');
            $block.find('.address-district-select').select2();
            addressIndex++;
        }

        $(document).on('change', '.address-district-select', function() {
            var idx = $(this).closest('.address-block').data('index');
            var district_id = $(this).val();
            if (idx !== undefined) {
                getAreaDynamic(idx, district_id);
            }
        });

        function removeAddressBlock(btn) {
            var block = $(btn).closest('.address-block');
            if ($('.address-block').length <= 1) {
                alert('At least one address is required.');
                return;
            }
            block.remove();
            reindexAddresses();
        }

        function handlePrimaryCheckbox(checkbox) {
            if (checkbox.checked) {
                $('.primary-checkbox').not(checkbox).prop('checked', false);
            }
        }

        function reindexAddresses() {
            $('#addresses-container .address-block').each(function(newIdx) {
                var block = $(this);
                block.attr('data-index', newIdx);
                block.find('[name]').each(function() {
                    var name = $(this).attr('name');
                    if (name) {
                        var newName = name.replace(/addresses\[\d+\]/, 'addresses[' + newIdx + ']');
                        $(this).attr('name', newName);
                    }
                });
                block.find('.address-area-container').attr('id', 'address_area_' + newIdx);
                block.find('.remove-address-btn').attr('onclick', 'removeAddressBlock(this)');
                block.find('.primary-checkbox').attr('onchange', 'handlePrimaryCheckbox(this)');
            });
            addressIndex = $('.address-block').length;
        }

        function getAreaDynamic(idx, district_id) {
            var areaName = 'addresses[' + idx + '][area_id]';
            var containerId = 'address_area_' + idx;

            if (!district_id) {
                var ht = '<select class="form-control" name="' + areaName + '" id="addresses_' + idx + '_area_id">';
                ht += '<option value="">Select Area</option></select>';
                $('#' + containerId).html(ht);
                return;
            }

            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: { district_id: district_id },
                dataType: "json",
                success: function(response) {
                    var ht = '<select class="form-control" name="' + areaName + '" id="addresses_' + idx + '_area_id">';
                    ht += '<option value="">Select Area</option>';
                    if (response.area && response.area.length > 0) {
                        $.each(response.area, function(key, value) {
                            ht += '<option value="' + value.id + '">' + value.name + '</option>';
                        });
                    } else {
                        ht += '<option value="">No Area Found</option>';
                    }
                    ht += '</select>';
                    $('#' + containerId).html(ht);
                },
                error: function(xhr, status, error) {
                    console.log('Area AJAX Error:', status, error);
                }
            });
        }

        function resetAddressBlocks() {
            $('#addresses-container').empty();
            addressIndex = 0;
            addAddressBlock();
        }

        function openAddAddressModal(resellerStoreId) {
            $('#address_reseller_store_id').val(resellerStoreId);
            $('#addresses-container').empty();
            addressIndex = 0;
            addAddressBlock();
        }

        function openCreateStoreModal(resellerId) {
            $('#create_store_reseller_id').val(resellerId);
            $('#createStoreForm').find('input:not([type=hidden]), select').val('');
            $('.error-text').text('');
        }

        function openShowAddressModal(resellerStoreId) {
            $('#showAddressContent').html('<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</p>');
            $.ajax({
                type: 'GET',
                url: '{{ route("admin.resellers.show_addresses", ":id") }}'.replace(':id', resellerStoreId),
                dataType: 'json',
                success: function(response) {
                    if (response.addresses && response.addresses.length > 0) {
                        var storeId = response.reseller_store_id || resellerStoreId;
                        var html = '<div class="table-responsive"><table class="table table-bordered table-striped">';
                        html += '<thead><tr><th>#</th><th>Type</th><th>Address</th><th>District</th><th>Area</th><th>Zip</th><th>Action</th></tr></thead><tbody>';
                        $.each(response.addresses, function(key, addr) {
                            var typeBadge = addr.type === 'primary'
                                ? '<span class="label label-primary">Primary</span>'
                                : '<span class="label label-default">Secondary</span>';
                            html += '<tr>';
                            html += '<td>' + (key + 1) + '</td>';
                            html += '<td>' + typeBadge + '</td>';
                            html += '<td>' + (addr.address || '-') + '</td>';
                            html += '<td>' + (addr.district ? addr.district.district_name : '-') + '</td>';
                            html += '<td>' + (addr.area ? addr.area.name : '-') + '</td>';
                            html += '<td>' + (addr.zip_code || '-') + '</td>';
                            html += '<td><button type="button" class="btn btn-primary btn-xs" onclick="editAddressModal(' + addr.id + ', ' + storeId + ', ' + (addr.district_id || 'null') + ', ' + (addr.area_id || 'null') + ')"><i class="fa fa-edit"></i> Edit</button>';
                            if (addr.type === 'secondary') {
                                html += ' <button type="button" class="btn btn-danger btn-xs" onclick="deleteAddress(' + addr.id + ', ' + storeId + ')"><i class="fa fa-trash"></i> Delete</button>';
                            }
                            html += '</td>';
                            html += '</tr>';
                        });
                        html += '</tbody></table></div>';
                        $('#showAddressContent').html(html);
                    } else {
                        $('#showAddressContent').html('<p class="text-center text-muted"><i class="fa fa-info-circle"></i> No addresses found for this reseller.</p>');
                    }
                },
                error: function() {
                    $('#showAddressContent').html('<p class="text-center text-danger"><i class="fa fa-exclamation-triangle"></i> Failed to load addresses.</p>');
                }
            });
        }

        function editAddressModal(addressId, resellerStoreId, districtId, areaId) {
            districtId = (districtId === 'null' || districtId === null || districtId === undefined) ? null : districtId;
            areaId = (areaId === 'null' || areaId === null || areaId === undefined) ? null : areaId;
            $('#edit_address_id').val(addressId);
            $('#edit_address_reseller_store_id').val(resellerStoreId);
            $('#edit_address_text').val('');
            $('#edit_address_zip').val('');
            $('#edit_address_type').val('primary');
            $('#edit_address_district_id').val(districtId || '').trigger('change');
            if (districtId) {
                getAreaEditAddress(areaId);
            } else {
                $('#edit_address_area_container').html('<select class="form-control" name="area_id" id="edit_address_area_id"><option value="">Select Area</option></select>');
            }
            $('.error-text').text('');

            $.ajax({
                type: 'GET',
                url: '{{ route("admin.resellers.get_address", ":id") }}'.replace(':id', addressId),
                dataType: 'json',
                success: function(response) {
                    if (response.address) {
                        var addr = response.address;
                        $('#edit_address_text').val(addr.address || '');
                        $('#edit_address_zip').val(addr.zip_code || '');
                        $('#edit_address_type').val(addr.type || 'primary');
                        $('#edit_address_district_id').val(addr.district_id || '').trigger('change');
                        if (addr.district_id) {
                            getAreaEditAddress(addr.area_id);
                        } else {
                            $('#edit_address_area_container').html('<select class="form-control" name="area_id" id="edit_address_area_id"><option value="">Select Area</option></select>');
                        }
                    }
                }
            });

            $('#modalEditAddress').modal('show');
        }

        function getAreaEditAddress(selectedAreaId) {
            var district_id = $('#edit_address_district_id').val();
            if (!district_id) {
                $('#edit_address_area_container').html('<select class="form-control" name="area_id" id="edit_address_area_id"><option value="">Select Area</option></select>');
                return;
            }
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: { district_id: district_id },
                dataType: "json",
                success: function(response) {
                    var ht = '<select class="form-control select2" name="area_id" id="edit_address_area_id">';
                    ht += '<option value="">Select Area</option>';
                    if (response.area && response.area.length > 0) {
                        $.each(response.area, function(key, value) {
                            var selected = (selectedAreaId && value.id == selectedAreaId) ? ' selected' : '';
                            ht += '<option value="' + value.id + '"' + selected + '>' + value.name + '</option>';
                        });
                    }
                    ht += '</select>';
                    $('#edit_address_area_container').html(ht);
                    $('#edit_address_area_id').select2();
                }
            });
        }

        $('#editAddressForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var formData = new FormData(this);

            $('.error-text').text('');

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#modalEditAddress').modal('hide');
                        openShowAddressModal($('#edit_address_reseller_store_id').val());
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    } else {
                        alert("Something went wrong! Please try again.");
                    }
                }
            });
        });

        function deleteAddress(addressId, resellerId) {
            if (!confirm('Are you sure you want to delete this address?')) return;
            $.ajax({
                type: 'DELETE',
                url: '{{ route("admin.resellers.delete_address") }}',
                data: {
                    address_id: addressId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        openShowAddressModal(resellerId);
                    }
                },
                error: function() {
                    alert("Something went wrong! Please try again.");
                }
            });
        }

        $('#addAddressBtn').on('click', function() {
            addAddressBlock();
        });

        $('#addAddressForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var formData = new FormData(this);

            $('.error-text').text('');

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#modalAddAddress').modal('hide');
                        window.location.reload();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            var cleanKey = key.replace('addresses.', '').replace(/\./g, '_');
                            var errorClass = 'addr_' + cleanKey + '_error';
                            if ($('.' + errorClass).length) {
                                $('.' + errorClass).text(value[0]);
                            } else {
                                $('.' + cleanKey + '_error').text(value[0]);
                            }
                        });
                    } else {
                        alert("Something went wrong! Please try again.");
                    }
                }
            });
        });

        function getAreaEdit(type) {
            var prefix = type === 'secondary' ? 'edit_secondary_' : 'edit_';
            var district_id = $('#' + prefix + 'district_id').val();
            var areaId = type === 'secondary' ? 'edit_secondary_area_id' : 'edit_area_id';
            var areaName = type === 'secondary' ? 'secondary_area_id' : 'store_area_id';
            var containerId = type === 'secondary' ? 'edit_secondary_ar' : 'edit_ar';
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    let ht = `<select class="form-control select2" id="${areaId}" name="${areaName}">`;
                        ht += `<option value="">Select Area</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                    });
                    ht += '</select>';
                    $('#' + containerId).html(ht);
                    $('#' + containerId + ' .select2').select2();
                }
            });
        }

        $("#email").keyup(function() {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'email',
                    colum_value: email
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#email_error").html(' ');
                    } else {
                        $("#email_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        $("#phone").keyup(function() {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#phone_error").html(' ');
                    } else {
                        $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        function getResellerID(resellerID) {
            $('#deactive_reseller_id').val(resellerID);
            $('#active_reseller_id').val(resellerID);
        }

        function openStoreStatusModal(storeId, targetStatus, storeName) {
            $('#modal_store_id').val(storeId);
            $('#modal_store_status').val(targetStatus);
            $('#store_status_reason').val('');

            if (parseInt(targetStatus, 10) === 1) {
                $('#storeStatusModalTitle').text('Reactivate Reseller Store');
                $('#storeStatusModalMessage').html('Are you sure you want to reactivate store <strong>' + $('<div>').text(storeName || '').html() + '</strong>?');
                $('#storeDeactivateReasonGroup').hide();
                $('#storeGraceNote').show();
                $('#storeStatusSubmitBtn').removeClass('btn-danger').addClass('btn-success').text('Reactivate Store');
            } else {
                $('#storeStatusModalTitle').text('Deactivate Reseller Store');
                $('#storeStatusModalMessage').html('Are you sure you want to deactivate store <strong>' + $('<div>').text(storeName || '').html() + '</strong>?');
                $('#storeDeactivateReasonGroup').show();
                $('#storeGraceNote').hide();
                $('#storeStatusSubmitBtn').removeClass('btn-success').addClass('btn-danger').text('Deactivate Store');
            }

            $('#storeStatusModal').modal('show');
        }

        function syncBulkResellerSelection(skipHeaderSync) {
            var $all = $('.bulk-reseller-checkbox');
            var $checked = $all.filter(':checked');
            var $container = $('#bulkResellerHiddenInputs');
            $container.empty();
            $checked.each(function() {
                $container.append('<input type="hidden" name="ids[]" value="' + $(this).val() + '">');
            });
            $('#selectedResellersCount').text($checked.length);
            if (!skipHeaderSync) {
                $('#selectAllResellers').prop('checked', $all.length > 0 && $checked.length === $all.length);
            }
            if ($checked.length > 0) {
                $('#bulkReactivateResellersForm').show();
            } else {
                $('#bulkReactivateResellersForm').hide();
            }
        }

        function syncBulkStoreSelection(skipHeaderSync) {
            var $all = $('.bulk-store-checkbox');
            var $checked = $all.filter(':checked');
            var $container = $('#bulkStoreHiddenInputs');
            $container.empty();
            $checked.each(function() {
                $container.append('<input type="hidden" name="ids[]" value="' + $(this).val() + '">');
            });
            $('#selectedStoresCount').text($checked.length);
            if (!skipHeaderSync) {
                $('#selectAllStores').prop('checked', $all.length > 0 && $checked.length === $all.length);
            }
            if ($checked.length > 0) {
                $('#bulkReactivateStoresForm').show();
            } else {
                $('#bulkReactivateStoresForm').hide();
            }
        }

        $(document).on('change', '#selectAllResellers', function() {
            var checked = $(this).prop('checked');
            $('.bulk-reseller-checkbox').prop('checked', checked);
            syncBulkResellerSelection(true);
        });

        $(document).on('change', '.bulk-reseller-checkbox', function() {
            syncBulkResellerSelection(false);
        });

        $(document).on('change', '#selectAllStores', function() {
            var checked = $(this).prop('checked');
            $('.bulk-store-checkbox').prop('checked', checked);
            syncBulkStoreSelection(true);
        });

        $(document).on('change', '.bulk-store-checkbox', function() {
            syncBulkStoreSelection(false);
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            // $('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });

        $("#reseller_store_name").autocomplete({
            minLength: 2,
            autoFocus: true,
            delay: 300,
            source: function(request, response) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('admin.reseller.search_product_for_people') }}",
                    data: {
                        term: request.term,
                        tab: "{{ $currentTab }}",
                        field: 'store',
                        deactivation_filter: $('#deactivation_filter').val() || '',
                        activity_filter: $('#activity_filter').val() || ''
                    },
                    dataType: 'json',
                    success: function(data) {
                        response(data);
                    },
                    error: function() {
                        response([]);
                    }
                });
            },
            select: function(event, ui) {
                if (ui.item.data != 0) {
                    var storeNameVal = ui.item.store_name !== undefined ? ui.item.store_name : ui.item.value;
                    $("#reseller_store_name").val(storeNameVal);
                    $("#reseller_store_id").val(ui.item.store_id || '');
                    $("#reseller_name").val(ui.item.reseller_name || '');
                    $("#reseller_id").val(ui.item.data);
                    return false;
                } else {
                    $(this).val('');
                    return false;
                }
            }
        }).on('keyup', function() {
            if (!$(this).val()) {
                $("#reseller_store_id").val('');
            }
        });

        $("#reseller_name").autocomplete({
            minLength: 2,
            autoFocus: true,
            delay: 300,
            source: function(request, response) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('admin.reseller.search_product_for_people') }}",
                    data: {
                        term: request.term,
                        tab: "{{ $currentTab }}",
                        field: 'reseller',
                        deactivation_filter: $('#deactivation_filter').val() || '',
                        activity_filter: $('#activity_filter').val() || ''
                    },
                    dataType: 'json',
                    success: function(data) {
                        response($.map(data, function(item) {
                            if (item.data == 0) return item;
                            var storeLabel = item.store_name ? item.store_name : 'No Store';
                            return {
                                label: item.reseller_name + ' - ' + storeLabel,
                                value: item.reseller_name,
                                reseller_name: item.reseller_name,
                                store_name: item.store_name !== undefined ? item.store_name : '',
                                store_id: item.store_id || '',
                                data: item.data
                            };
                        }));
                    },
                    error: function() {
                        response([]);
                    }
                });
            },
            select: function(event, ui) {
                if (ui.item.data != 0) {
                    $("#reseller_name").val(ui.item.value);
                    $("#reseller_id").val(ui.item.data);
                    $("#reseller_store_name").val(ui.item.store_name || '');
                    $("#reseller_store_id").val(ui.item.store_id || '');
                    return false;
                } else {
                    $(this).val('');
                    return false;
                }
            }
        }).on('keyup', function() {
            if (!$(this).val()) {
                $("#reseller_id").val('');
            }
        });

        // AJAX Form Submission for Add Reseller Modal
        $('#addResellerForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var formData = new FormData(this);
            
            // Clear previous errors
            $('.error-text').text('');

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#modalResellerADD').modal('hide');
                        window.location.reload(); // Reload to show the new reseller and the success message
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    } else {
                        alert("Something went wrong! Please try again.");
                    }
                }
            });
        });

        // AJAX Form Submission for Edit Reseller Modal
        $(document).on('submit', '#editResellerForm', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var formData = new FormData(this);
            
            $('.error-text').text('');

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#modalResellerEditForm').modal('hide');
                        window.location.reload();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        console.log(errors); // Added for debugging
                        $.each(errors, function(key, value) {
                            $('.edit_' + key + '_error').text(value[0]);
                        });
                    } else {
                        alert("Something went wrong! Please try again.");
                    }
                }
            });
        });

        // AJAX Form Submission for Create Store Modal
        $('#createStoreForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var formData = new FormData(this);

            $('.error-text').text('');

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#modalCreateStore').modal('hide');
                        window.location.reload();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    } else {
                        alert("Something went wrong! Please try again.");
                    }
                }
            });
        });

        $('#packet_size_id').on('change', function () {
            $('#packet_charge').val($(this).find('option:selected').data('price') || '');
        });

    </script>
@endpush

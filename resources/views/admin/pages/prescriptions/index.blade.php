@extends('admin.layouts.master')
@section('title', 'Prescriptions List')

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="active">Prescriptions</li>
            </ul>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-sm-6 col-md-3">
            <div class="panel panel-default" style="border-left: 4px solid #3498db; margin-bottom: 10px;">
                <div class="panel-body" style="padding: 12px 15px;">
                    <div style="font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Total Uploaded</div>
                    <div style="font-size: 24px; font-weight: 700; color: #2c3e50;">{{ number_format($countTotal) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="panel panel-default" style="border-left: 4px solid #f39c12; margin-bottom: 10px;">
                <div class="panel-body" style="padding: 12px 15px;">
                    <div style="font-size: 12px; color: #f39c12; text-transform: uppercase; font-weight: 600;">Pending Review</div>
                    <div style="font-size: 24px; font-weight: 700; color: #f39c12;">{{ number_format($countPending) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="panel panel-default" style="border-left: 4px solid #2ecc71; margin-bottom: 10px;">
                <div class="panel-body" style="padding: 12px 15px;">
                    <div style="font-size: 12px; color: #2ecc71; text-transform: uppercase; font-weight: 600;">Approved</div>
                    <div style="font-size: 24px; font-weight: 700; color: #2ecc71;">{{ number_format($countApproved) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="panel panel-default" style="border-left: 4px solid #e74c3c; margin-bottom: 10px;">
                <div class="panel-body" style="padding: 12px 15px;">
                    <div style="font-size: 12px; color: #e74c3c; text-transform: uppercase; font-weight: 600;">Rejected</div>
                    <div style="font-size: 24px; font-weight: 700; color: #e74c3c;">{{ number_format($countRejected) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-file-text-o"></i> User Uploaded Prescriptions</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    @include('admin.alert_message')

                    <!-- Filter Bar -->
                    <form id="filter-form" action="{{ route('admin.prescriptions.index') }}" method="GET" style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" name="search" id="search" class="form-control" placeholder="Tracking #, Patient, Phone..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="all">All Statuses</option>
                                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="reviewing" {{ request('status') === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="web_id">Source</label>
                                    <select name="web_id" id="web_id" class="form-control">
                                        <option value="all">All Sources</option>
                                        <option value="1" {{ request('web_id') == '1' ? 'selected' : '' }}>Savers</option>
                                        <option value="2" {{ request('web_id') == '2' ? 'selected' : '' }}>Eurasia</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="start_date">From Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="end_date">To Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-1 col-sm-12" style="margin-top: 25px;">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                            </div>
                        </div>
                    </form>

                    <!-- Prescriptions Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr style="background: #eaeded;">
                                    <th style="width: 50px; text-align: center;">#</th>
                                    <th>Tracking #</th>
                                    <th>Patient Info</th>
                                    <th>Customer Account</th>
                                    <th>Attached Files</th>
                                    <th>Source</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th style="width: 120px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($prescriptions as $index => $prescription)
                                    <tr>
                                        <td style="text-align: center;">{{ $prescriptions->firstItem() + $index }}</td>
                                        <td>
                                            <a href="{{ route('admin.prescriptions.show', $prescription->id) }}" style="font-weight: 700; color: #2980b9;">
                                                {{ $prescription->prescription_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <strong>{{ $prescription->patient_name ?? 'N/A' }}</strong><br>
                                            <small><i class="fa fa-phone"></i> {{ $prescription->patient_phone ?? 'N/A' }}</small>
                                            @if($prescription->patient_email)
                                                <br><small><i class="fa fa-envelope"></i> {{ $prescription->patient_email }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($prescription->customer)
                                                <span class="text-primary">{{ $prescription->customer->name }}</span><br>
                                                <small class="text-muted"><i class="fa fa-phone"></i> {{ $prescription->customer->phone }}</small>
                                            @else
                                                <span class="text-muted">Guest</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-info" style="background: #34495e; color: #fff; padding: 3px 8px; border-radius: 3px;">
                                                <i class="fa fa-paperclip"></i> {{ $prescription->files->count() }} Files
                                            </span>
                                            <div style="margin-top: 5px; display: flex; gap: 4px;">
                                                @foreach($prescription->files->take(3) as $file)
                                                    @if($file->file_format === 'image' && $file->url)
                                                        <a href="{{ $file->url }}" target="_blank" title="{{ $file->file_name }}">
                                                            <img src="{{ $file->url }}" style="width: 32px; height: 32px; object-fit: cover; border-radius: 3px; border: 1px solid #ccc;">
                                                        </a>
                                                    @else
                                                        <a href="{{ $file->url }}" target="_blank" title="{{ $file->file_name }}" class="btn btn-xs btn-default">
                                                            <i class="fa fa-file-pdf-o text-danger"></i>
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            @if($prescription->web_id == 1)
                                                <span class="label label-success" style="background: #27ae60; color: #fff; padding: 2px 6px;">Savers</span>
                                            @else
                                                <span class="label label-primary" style="background: #2980b9; color: #fff; padding: 2px 6px;">Eurasia</span>
                                            @endif
                                        </td>
                                        <td>{!! $prescription->status_badge !!}</td>
                                        <td>
                                            <small>{{ $prescription->created_at?->format('d M, Y') }}</small><br>
                                            <small class="text-muted">{{ $prescription->created_at?->format('h:i A') }}</small>
                                        </td>
                                        <td style="text-align: center;">
                                            <a href="{{ route('admin.prescriptions.show', $prescription->id) }}" class="btn btn-xs btn-info" title="View & Manage">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                            <form action="{{ route('admin.prescriptions.destroy', $prescription->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this prescription?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center" style="padding: 30px;">
                                            <i class="fa fa-folder-open-o fa-3x text-muted" style="margin-bottom: 10px;"></i>
                                            <p class="text-muted">No prescriptions found.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            {{ $prescriptions->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

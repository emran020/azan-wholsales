@extends('admin.layouts.master')
@section('title', 'Prescription #' . $prescription->prescription_number)

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.prescriptions.index') }}">Prescriptions</a></li>
                <li class="active">{{ $prescription->prescription_number }}</li>
            </ul>
        </div>
    </div>

    @include('admin.alert_message')

    <div class="row">
        <!-- Left Column: Patient Info & Prescription Images -->
        <div class="col-md-8 col-sm-12">
            
            <!-- Patient & Contact Info Card -->
            <div class="panel panel-default">
                <div class="panel-heading" style="background: #f8f9fa; border-bottom: 1px solid #e9ecef;">
                    <h3 class="panel-title" style="font-weight: 700; color: #2c3e50;">
                        <i class="fa fa-user-md text-primary"></i> Patient & Submission Details
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <p><strong>Tracking Number:</strong> <span class="label label-info" style="font-size: 13px;">{{ $prescription->prescription_number }}</span></p>
                            <p><strong>Patient Name:</strong> {{ $prescription->patient_name ?? 'N/A' }}</p>
                            <p><strong>Patient Phone:</strong> <a href="tel:{{ $prescription->patient_phone }}">{{ $prescription->patient_phone ?? 'N/A' }}</a></p>
                            <p><strong>Patient Email:</strong> {{ $prescription->patient_email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p><strong>Submission Date:</strong> {{ $prescription->created_at?->format('d F Y, h:i A') }}</p>
                            <p><strong>Source Website:</strong> 
                                @if($prescription->web_id == 1)
                                    <span class="label label-success" style="background: #27ae60;">Savers</span>
                                @else
                                    <span class="label label-primary" style="background: #2980b9;">Eurasia</span>
                                @endif
                            </p>
                            <p><strong>Current Status:</strong> {!! $prescription->status_badge !!}</p>
                            @if($prescription->order_id)
                                <p><strong>Associated Order:</strong> <a href="{{ route('admin.orders.show', $prescription->order_id) }}" class="btn btn-xs btn-default">Order #{{ $prescription->order_id }}</a></p>
                            @endif
                        </div>
                    </div>

                    @if($prescription->delivery_address)
                        <hr style="margin: 10px 0;">
                        <p><strong>Delivery Address:</strong></p>
                        <div class="well well-sm" style="margin-bottom: 0; background: #fafafa;">
                            {{ $prescription->delivery_address }}
                        </div>
                    @endif

                    @if($prescription->notes)
                        <hr style="margin: 10px 0;">
                        <p><strong>Patient Notes / Instructions:</strong></p>
                        <div class="well well-sm" style="margin-bottom: 0; background: #fffdf5; border-left: 3px solid #f39c12;">
                            {{ $prescription->notes }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Uploaded Prescription Files Gallery -->
            <div class="panel panel-default">
                <div class="panel-heading" style="background: #f8f9fa; border-bottom: 1px solid #e9ecef;">
                    <h3 class="panel-title" style="font-weight: 700; color: #2c3e50;">
                        <i class="fa fa-paperclip text-info"></i> Uploaded Prescription Files ({{ $prescription->files->count() }})
                    </h3>
                </div>
                <div class="panel-body">
                    @if($prescription->files->isEmpty())
                        <p class="text-muted text-center" style="padding: 20px;">No files attached.</p>
                    @else
                        <div class="row">
                            @foreach($prescription->files as $index => $file)
                                <div class="col-md-6 col-sm-12" style="margin-bottom: 20px;">
                                    <div class="thumbnail" style="padding: 10px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                        @if($file->file_format === 'image' && $file->url)
                                            <a href="{{ $file->url }}" target="_blank" title="Click to view full image">
                                                <img src="{{ $file->url }}" alt="Prescription File" style="width: 100%; height: 260px; object-fit: contain; background: #f0f3f4; border-radius: 4px;">
                                            </a>
                                        @else
                                            <div style="height: 260px; background: #f8f9fa; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 4px;">
                                                <i class="fa fa-file-pdf-o fa-5x text-danger" style="margin-bottom: 15px;"></i>
                                                <span style="font-weight: 600; color: #34495e;">{{ $file->file_name }}</span>
                                                <small class="text-muted">{{ round($file->file_size / 1024, 1) }} KB</small>
                                            </div>
                                        @endif
                                        <div class="caption" style="padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                                            <div>
                                                <small class="text-muted">File #{{ $index + 1 }} &bull; {{ strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)) }} ({{ round($file->file_size / 1024, 1) }} KB)</small>
                                            </div>
                                            <div>
                                                @if($file->url)
                                                    <a href="{{ $file->url }}" target="_blank" class="btn btn-sm btn-primary" download>
                                                        <i class="fa fa-external-link"></i> View / Download
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Right Column: Status & Admin Management -->
        <div class="col-md-4 col-sm-12">
            
            <!-- Update Status & Admin Notes -->
            <div class="panel panel-default" style="border-top: 3px solid #2980b9;">
                <div class="panel-heading" style="background: #f8f9fa;">
                    <h3 class="panel-title" style="font-weight: 700; color: #2c3e50;">
                        <i class="fa fa-cogs"></i> Prescription Actions
                    </h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('admin.prescriptions.update-status', $prescription->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="status"><strong>Change Status <span class="text-danger">*</span></strong></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending" {{ $prescription->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="reviewing" {{ $prescription->status === 'reviewing' ? 'selected' : '' }}>Reviewing (Pharmacist)</option>
                                <option value="approved" {{ $prescription->status === 'approved' ? 'selected' : '' }}>Approved (Ready for Order)</option>
                                <option value="rejected" {{ $prescription->status === 'rejected' ? 'selected' : '' }}>Rejected (Invalid/Unclear)</option>
                                <option value="completed" {{ $prescription->status === 'completed' ? 'selected' : '' }}>Completed (Order Created)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="admin_notes"><strong>Admin Notes / Instructions for Customer</strong></label>
                            <textarea name="admin_notes" id="admin_notes" rows="4" class="form-control" placeholder="Add pharmacy notes or reason for rejection/approval...">{{ old('admin_notes', $prescription->admin_notes) }}</textarea>
                            <small class="text-muted">This note will be visible to the customer on their dashboard.</small>
                        </div>

                        <div class="form-group">
                            <label for="order_id"><strong>Linked Order ID (Optional)</strong></label>
                            <input type="number" name="order_id" id="order_id" class="form-control" value="{{ old('order_id', $prescription->order_id) }}" placeholder="e.g. 10425">
                        </div>

                        <button type="submit" class="btn btn-success btn-block" style="font-weight: 600;">
                            <i class="fa fa-check"></i> Save & Update Status
                        </button>
                    </form>
                </div>
            </div>

            <!-- Customer Account Summary -->
            <div class="panel panel-default">
                <div class="panel-heading" style="background: #f8f9fa;">
                    <h3 class="panel-title" style="font-weight: 700; color: #2c3e50;">
                        <i class="fa fa-user"></i> Registered Customer
                    </h3>
                </div>
                <div class="panel-body">
                    @if($prescription->customer)
                        <p><strong>Name:</strong> {{ $prescription->customer->name }}</p>
                        <p><strong>Phone:</strong> <a href="tel:{{ $prescription->customer->phone }}">{{ $prescription->customer->phone }}</a></p>
                        <p><strong>Email:</strong> {{ $prescription->customer->email ?? 'N/A' }}</p>
                        <p><strong>Customer ID:</strong> #{{ $prescription->customer->id }}</p>
                        <p><strong>Joined:</strong> {{ $prescription->customer->created_at?->format('d M, Y') }}</p>
                    @else
                        <p class="text-muted">Guest Submission (No account linked)</p>
                    @endif
                </div>
            </div>

            <!-- Back to List -->
            <div style="margin-top: 15px;">
                <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-default btn-block">
                    <i class="fa fa-arrow-left"></i> Back to Prescriptions List
                </a>
            </div>

        </div>
    </div>
@endsection

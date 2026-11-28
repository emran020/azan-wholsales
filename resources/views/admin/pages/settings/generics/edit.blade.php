@extends('admin.layouts.master')
@section('title') Edit Generic @endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.generics.index') }}">Generics</a></li>
            <li class="active">Edit Generic</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="padding:16px 20px; display:flex; align-items:center; gap:10px;">
        <div style="background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); border-radius:8px; padding:8px 12px;">
            <i class="fa fa-edit" style="color:#fff; font-size:16px;"></i>
        </div>
        <div>
            <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">Edit Generic</h2>
            <small style="color:#718096;">{{ $generic->name }}</small>
        </div>
    </div>

    <div class="box-content" style="padding:24px;">
        @include('admin.alert_message')

        <form action="{{ route('admin.generics.update', $generic->id) }}" method="POST">
            @csrf @method('PATCH')

            {{-- General Info --}}
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:20px; margin-bottom:20px;">
                <h6 style="font-weight:700; color:#4a5568; margin-bottom:16px; padding-bottom:10px; border-bottom:2px solid #e2e8f0;">
                    <i class="fa fa-info-circle" style="color:#667eea;"></i> General Information
                </h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Generic Name <span style="color:#e53e3e;">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $generic->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   style="border-radius:7px;">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Status</label>
                            <select name="status" class="form-control" style="border-radius:7px;">
                                <option value="inactive" {{ old('status', $generic->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="active" {{ old('status', $generic->status) === 'active' ? 'selected' : '' }}>Active</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Approval Status</label>
                            <select name="approval_status" class="form-control" style="border-radius:7px;">
                                @foreach(['new','approved','rejected'] as $s)
                                    <option value="{{ $s }}" {{ old('approval_status', $generic->approval_status) === $s ? 'selected' : '' }}>
                                        {{ ucfirst($s) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <div style="display:flex; gap:24px; margin-top:4px;">
                                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:13px; font-weight:600; color:#4a5568;">
                                    <input type="checkbox" name="is_controlled" value="1"
                                           {{ old('is_controlled', $generic->is_controlled) ? 'checked' : '' }}
                                           style="width:16px; height:16px; cursor:pointer;">
                                    <span><i class="fa fa-exclamation-triangle" style="color:#e53e3e;"></i> Controlled Substance</span>
                                </label>
                                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:13px; font-weight:600; color:#4a5568;">
                                    <input type="checkbox" name="is_antibiotics" value="1"
                                           {{ old('is_antibiotics', $generic->is_antibiotics) ? 'checked' : '' }}
                                           style="width:16px; height:16px; cursor:pointer;">
                                    <span><i class="fa fa-medkit" style="color:#d97706;"></i> Antibiotic</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Content Tabs --}}
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; margin-bottom:20px;">
                <ul class="nav nav-tabs" style="border-bottom:2px solid #e2e8f0; padding:0 12px; background:#f8fafc; margin:0;">
                    <li class="active">
                        <a data-toggle="tab" href="#tab-en" style="font-weight:600; font-size:13px; padding:12px 18px;">
                            🇬🇧 English Content
                        </a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#tab-bn" style="font-weight:600; font-size:13px; padding:12px 18px;">
                            🇧🇩 Bangla Content
                        </a>
                    </li>
                </ul>

                <div class="tab-content" style="padding:20px;">
                    {{-- English --}}
                    <div id="tab-en" class="tab-pane active">
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Brief Description</label>
                            <x-ai.generate-button subject="generic" field="brief_description" target="brief_description" :subject-id="$generic->id" />
                            <textarea name="brief_description" id="brief_description" rows="3" class="form-control" style="border-radius:7px;">{{ old('brief_description', $generic->brief_description) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Overview</label>
                            <textarea name="overview" rows="5" class="form-control" style="border-radius:7px;">{{ old('overview', $generic->overview) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Quick Tips</label>
                            <textarea name="quick_tips" rows="4" class="form-control" style="border-radius:7px;">{{ old('quick_tips', $generic->quick_tips) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Safety Advices</label>
                            <textarea name="safety_advices" rows="4" class="form-control" style="border-radius:7px;">{{ old('safety_advices', $generic->safety_advices) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Question & Answer</label>
                            <textarea name="question_answer" rows="5" class="form-control" style="border-radius:7px;">{{ old('question_answer', $generic->question_answer) }}</textarea>
                        </div>
                    </div>

                    {{-- Bangla --}}
                    <div id="tab-bn" class="tab-pane">
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Brief Description (বাংলা)</label>
                            <textarea name="brief_description_bn" rows="3" class="form-control" style="border-radius:7px;">{{ old('brief_description_bn', $generic->brief_description_bn) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Overview (বাংলা)</label>
                            <textarea name="overview_bn" rows="5" class="form-control" style="border-radius:7px;">{{ old('overview_bn', $generic->overview_bn) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Quick Tips (বাংলা)</label>
                            <textarea name="quick_tips_bn" rows="4" class="form-control" style="border-radius:7px;">{{ old('quick_tips_bn', $generic->quick_tips_bn) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Safety Advices (বাংলা)</label>
                            <textarea name="safety_advices_bn" rows="4" class="form-control" style="border-radius:7px;">{{ old('safety_advices_bn', $generic->safety_advices_bn) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-weight:600; color:#4a5568; font-size:13px;">Question & Answer (বাংলা)</label>
                            <textarea name="question_answer_bn" rows="5" class="form-control" style="border-radius:7px;">{{ old('question_answer_bn', $generic->question_answer_bn) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <a href="{{ route('admin.generics.index') }}" class="btn btn-default" style="border-radius:7px; padding:9px 22px; font-weight:600;">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
                <button type="submit" class="btn btn-primary" style="border-radius:7px; padding:9px 24px; font-weight:600; background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); border:none;">
                    <i class="fa fa-save"></i> Update Generic
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

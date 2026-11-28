@extends('admin.layouts.master')

@section('title')
    @if(isset($edit)) Update @else Add @endif Page
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">@if(isset($edit)) Update @else Add @endif Page</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>@if(isset($edit)) Update @else Add @endif Page</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    @if (isset($edit))
                        <form action="{{ route('admin.page.update', $edit->id) }}" enctype="multipart/form-data" method="post">
                            @csrf
                            @method('PUT')
                    @else
                            <form action="{{ route('admin.page.store') }}" enctype="multipart/form-data" method="post">
                                @csrf
                        @endif
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="web_id">Select Web *</label>
                                            <select name="web_id" id="web_id" class="form-control" required>
                                                <option value="" disabled {{ !isset($edit) ? 'selected' : '' }}>Select Web
                                                </option>
                                                <option value="1" {{ @$edit->web_id == 1 ? 'selected' : '' }}>EurasiaSupplies
                                                </option>
                                                <option value="2" {{ @$edit->web_id == 2 ? 'selected' : '' }}>SaversPharma
                                                </option>
                                                <option value="3" {{ @$edit->web_id == 3 ? 'selected' : '' }}>AzanWholesale
                                                </option>
                                            </select>
                                            @error('web_id')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="title">Title</label>
                                            <input type="text" name="title" value="{{ @$edit->title}}"
                                                class="form-control input-tip " id="title">
                                            @error('title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="attachment">Image</label>
                                            <span class="file-input file-input-new">
                                                <input type="file" name="image" data-browse-label="Browse ..."
                                                    data-show-upload="false" data-show-preview="false"
                                                    class="form-control file">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="meta_title">Meta Title</label>
                                            <input type="text" name="meta_title" value="{{ @$edit->meta_title}}"
                                                class="form-control input-tip " id="meta_title">
                                            @error('meta_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="meta_keyword">Meta Keyword</label>
                                            <input type="text" name="meta_keyword" value="{{ @$edit->meta_keyword}}"
                                                class="form-control input-tip" id="meta_keyword">
                                            @error('meta_keyword')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <div>
                                                <input type="text" name="meta_description"
                                                    value="{{ @$edit->meta_description }}" class="form-control"
                                                    id="ponote" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="row" id="bt">
                                        <div class="col-md-12">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <div>
                                                        <textarea name="description" cols="40" rows="10"
                                                            class="form-control" id="ponote" dir="ltr">
                                                        {{ @$edit->meta_description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="fprom-group"><input type="submit" value="Submit" id=""
                                                class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                            <a href="{{ route('admin.adjustment_details_session_forget') }}"
                                                class="btn btn-danger">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
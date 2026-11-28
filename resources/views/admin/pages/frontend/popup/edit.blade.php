@extends('admin.layouts.master')

@section('title')
    Update Pop Up
@endsection
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active"> Update Pop Up
                </li>
                <li class="right_log hidden-xs"> <span class="hidden-sm"></span>
                </li>
            </ul>
        </div>
    </div>


    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i> Update Pop Up
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    <form action="{{ route('admin.pop-up.update', $popup->id) }}" enctype="multipart/form-data"
                        method="post">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $popup->id }}">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" value="{{ old('title') ?? $popup->title }}"
                                            class="form-control input-tip " id="title" required>
                                        @error('title')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="web_id">Select Web</label>
                                        <select class="form-control" name="web_id" id="web_id" required>
                                            <option value="">Select Web</option>
                                            <option value="1"
                                                {{ (old('web_id') ?? $popup->web_id) == 1 ? 'selected' : '' }}>
                                                Saverspharma.com
                                            </option>
                                            <option value="2"
                                                {{ (old('web_id') ?? $popup->web_id) == 2 ? 'selected' : '' }}>
                                                EurasiaSupplies.com</option>
                                        </select>

                                        @error('web_id')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="url">Url</label>
                                        <input type="text" name="url" id="url"
                                            value="{{ old('url') ?? $popup->url }}" class="form-control input-tip "
                                            id="url" required>
                                        @error('url')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="page_url">Page Url</label>
                                        <input type="text" name="page_url" id="page_url"
                                            value="{{ old('page_url') ?? $popup->page_url }}"
                                            class="form-control input-tip">
                                        @error('page_url')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="popup_image">Image</label>
                                                <span class="file-input file-input-new">
                                                    <input type="file" name="popup_image" id="popup_image"
                                                        value="{{ old('popup_image') ?? $popup->popup_image }}"
                                                        data-browse-label="Browse ..." data-show-upload="false"
                                                        data-show-preview="false" class="form-control file">
                                                </span>
                                                @error('popup_image')
                                                    <span style="color:red;">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            @php
                                                // A migrated popup comes back from the model as a full signed
                                                // S3 URL; only a legacy local path needs the app origin.
                                                $popupImageUrl = str_starts_with((string) $popup->image, 'http')
                                                    ? $popup->image
                                                    : (@App::make('url')->to('/') . '/' . ltrim((string) $popup->image, '/'));
                                            @endphp
                                            <div id="view_image">
                                                <img src="{{ $popupImageUrl }}"
                                                    style="width: 100px; height: 100px;">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="start_date_time">Starting Date & Time</label>
                                                <div>
                                                    <input type="datetime-local" id="start_date_time" name="start_date_time"
                                                        placeholder="YYYY-MM-DD hh:mm AM"
                                                        value="{{ old('start_date_time') ?? $popup->start_date_time }}"
                                                        class="form-control">
                                                    @error('start_date_time')
                                                        <span style="color:red;">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="end_date_time">Ending Date & Time</label>
                                                <div>
                                                    <input name="end_date_time" id="end_date_time" type="datetime-local"
                                                        placeholder="YYYY-MM-DD hh:mm AM"
                                                        value="{{ old('end_date_time') ?? $popup->end_date_time }}"
                                                        class="form-control">
                                                    @error('end_date_time')
                                                        <span style="color:red;">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1"
                                                        {{ (old('status') ?? $popup->status) == 1 ? 'selected' : '' }}>
                                                        Active</option>
                                                    <option value="0"
                                                        {{ (old('status') ?? $popup->status) == 0 ? 'selected' : '' }}>
                                                        Inactive</option>
                                                </select>
                                                @error('status')
                                                    <span style="color:red;">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group"><input type="submit" value="Submit" id=""
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="" class="btn btn-danger">Reset</a>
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

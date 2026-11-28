@extends('admin.layouts.master')

@section('title')
    {{ isset($edit) ? 'Update' : 'Add' }} FAQ
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="{{ route('admin.faqs.index') }}">FAQ</a></li>
                <li class="active">{{ isset($edit) ? 'Update' : 'Add' }} FAQ</li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-{{ isset($edit) ? 'edit' : 'plus' }}"></i>
                {{ isset($edit) ? 'Update' : 'Add' }} FAQ
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    <form action="{{ isset($edit) ? route('admin.faqs.update', $edit->id) : route('admin.faqs.store') }}"
                        method="post">
                        @csrf
                        @isset($edit)
                            @method('PUT')
                        @endisset
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="web_id">Select Web *</label>
                                        <select class="form-control" name="web_id" id="web_id" required>
                                            <option value="">Select Web</option>
                                            @foreach ($storefronts as $id => $label)
                                                <option value="{{ $id }}"
                                                    {{ (int) old('web_id', $edit->web_id ?? request('web_id')) === $id ? 'selected' : '' }}>
                                                    {{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('web_id')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="position">Position</label>
                                        <input type="number" min="0" name="position" id="position"
                                            value="{{ old('position', $edit->position ?? 0) }}" class="form-control">
                                        @error('position')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status">Status *</label>
                                        <select name="status" id="status" class="form-control" required>
                                            <option value="1" {{ (string) old('status', $edit->status ?? 1) === '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ (string) old('status', $edit->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <span style="color:red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                {{-- Both languages side by side, so a translation is written
                                     against its original. The answer textareas get the global
                                     rich-text editor, which hides them, so they carry no HTML
                                     `required`: the browser would block the submit silently. --}}
                                @foreach (['' => 'English', '_bn' => 'বাংলা (Bangla)'] as $suffix => $language)
                                    <div class="col-md-6">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">{{ $language }}</legend>
                                            <div class="form-group">
                                                <label for="title{{ $suffix }}">Question *</label>
                                                <input type="text" name="title{{ $suffix }}" id="title{{ $suffix }}"
                                                    maxlength="255" class="form-control" required
                                                    value="{{ old('title' . $suffix, $edit->{'title' . $suffix} ?? '') }}">
                                                @error('title' . $suffix)
                                                    <span style="color:red;">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="descriptions{{ $suffix }}">Answer *</label>
                                                <textarea name="descriptions{{ $suffix }}" id="descriptions{{ $suffix }}" rows="6"
                                                    class="form-control">{{ old('descriptions' . $suffix, $edit->{'descriptions' . $suffix} ?? '') }}</textarea>
                                                @error('descriptions' . $suffix)
                                                    <span style="color:red;">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </fieldset>
                                    </div>
                                @endforeach
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" value="{{ isset($edit) ? 'Update' : 'Submit' }}"
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-danger">Cancel</a>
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

<form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="md-form mb-4">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ $slider->title }}" class="form-control validate" required>
    </div>
    <div class="md-form mb-4">
        <label for="web_id">Web</label>
        <select name="web_id" id="web_id" class="form-control validate" required>
            <option value="1" {{ $slider->web_id == 1 ? 'selected' : '' }}>Saverspharma</option>
            <option value="2" {{ $slider->web_id == 2 ? 'selected' : '' }}>Eurasia</option>
        </select>
    </div>

    @php
        // A migrated image comes back from the model as a full signed S3 URL;
        // only a legacy local path still needs the app origin in front of it.
        $previewUrl = fn ($value) => $value
            ? (str_starts_with((string) $value, 'http') ? $value : (@App::make('url')->to('/') . $value))
            : null;
    @endphp
    <div class="md-form mb-4">
        <label for="photo">Image</label>
        <input type="file" id="photo" name="photo" class="form-control">
        @if ($url = $previewUrl($slider->photo))
            <div class="mt-2">
                <img src="{{ $url }}" width="100" class="img-fluid img-thumbnail">
            </div>
        @endif
    </div>
    <div class="md-form mb-4">
        <label for="photo_mobile">App Image</label>
        <input type="file" id="photo_mobile" name="photo_mobile" class="form-control">
        @if ($url = $previewUrl($slider->photo_mobile))
            <div class="mt-2">
                <img src="{{ $url }}" width="100" class="img-fluid img-thumbnail">
            </div>
        @endif
    </div>
    <div class="md-form mb-4">
        <label for="url">Link</label>
        <input type="text" name="url" id="url" value="{{ $slider->url }}" class="form-control validate" required>
    </div>
    <div class="md-form mb-4">
        <label for="photo_alt">Caption</label>
        <input type="text" name="photo_alt" id="photo_alt" value="{{ $slider->photo_alt }}"
               class="form-control validate" required>
    </div>
    <div class="md-form mb-4">
        <label for="photo_description">Description</label>
        <input type="text" name="photo_description" value="{{ $slider->photo_description }}" id="photo_description1"
               class="form-control validate">
    </div>

    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Slider</button>
    </div>
</form>

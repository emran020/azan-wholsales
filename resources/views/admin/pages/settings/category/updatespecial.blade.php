@php
    $noImage = asset('admin/images/no_image.png');
    $specialImage = $special->special_category_image;
    $specialImageUrl = $specialImage
        ? (str_starts_with((string) $specialImage, 'http') ? $specialImage : (@App::make('url')->to('/') . '/' . ltrim((string) $specialImage, '/')))
        : $noImage;
@endphp
<form action="{{ route('admin.category.special_update', $special->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label for="edit_special_web_id">Website *</label>
            <select name="web_id" id="edit_special_web_id" class="form-control validate" required>
                <option value="">Select Website</option>
                <option value="1" {{ old('web_id', $special->web_id) == 1 ? 'selected' : '' }}>SaversPharma</option>
                <option value="2" {{ old('web_id', $special->web_id) == 2 ? 'selected' : '' }}>Eurasia</option>
            </select>
            @error('web_id')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name *</label>
            <input type="text" id="name" value="{{ old('name', $special->name) }}" name="name" class="form-control validate" required>
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="md-form mb-4">
            <label for="special_category_image">Special Photo</label>
            <input type="file" id="special_category_image" name="special_category_image" class="form-control">
            <div class="mt-2">
                <img src="{{ $specialImageUrl }}" width="100"
                    onerror="this.onerror=null;this.src='{{ $noImage }}';"
                    class="img-fluid img-thumbnail">
            </div>
            @error('special_category_image')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="special_status">Special Status</label>
            <select id="special_status" name="special_status" class="form-control">
                <option value="1" {{ old('special_status', $special->status) == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('special_status', $special->status) == 0 ? 'selected' : '' }}>Deactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>
</form>

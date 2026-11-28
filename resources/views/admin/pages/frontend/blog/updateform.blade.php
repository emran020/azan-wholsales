<form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="title">Title *</label>
            <input type="text" name="title" id="title" value="{{ $blog->title }}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control">
            <div class="mt-2">
                <img src="{{ str_starts_with((string) $blog->image, 'http') ? $blog->image : (@App::make('url')->to('/') . $blog->image) }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>
        <div class="md-form mb-4">
            <label for="url">Url *</label>
            <input type="text" name="url" id="url" value="{{ $blog->url }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="edit_status">Status</label>
            <select name="status" id="edit_status" class="form-control">
                <option value="1" {{ $blog->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $blog->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Blog</button>
    </div>
</form>

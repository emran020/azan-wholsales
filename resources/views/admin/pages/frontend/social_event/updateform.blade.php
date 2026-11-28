<form action="{{ route('admin.social_events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="web_id">Select Web *</label>
            <select name="web_id" id="web_id" class="form-control" required>
                <option value="" disabled>Select Web</option>
                <option value="1" {{ $event->web_id == 1 ? 'selected' : '' }}>EurasiaSupplies</option>
                <option value="2" {{ $event->web_id == 2 ? 'selected' : '' }}>SaversPharma</option>
                <option value="3" {{ $event->web_id == 3 ? 'selected' : '' }}>AzanWholesale</option>
            </select>
        </div>
        <div class="md-form mb-4">
            <label for="name">Name </label>
            <input type="text" name="name" id="name" value="{{ $event->name }}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/png, image/gif, image/jpeg">
            <div class="mt-2">
                <img src="{{ str_starts_with((string) $event->image, 'http') ? $event->image : (@App::make('url')->to('/') . $event->image) }}" width="100" class="img-fluid img-thumbnail">

            </div>
        </div>
        <div class="md-form mb-4">
            <label for="url">Link</label>
            <input type="text" name="url" id="url" value="{{ $event->url }}" class="form-control validate" required>
        </div>


    </div>

    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Event</button>
        </div>
    </div>
</form>

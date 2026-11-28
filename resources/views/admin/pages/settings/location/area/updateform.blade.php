<form action="{{ route('admin.areas.update', $area->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">

        <div class="md-form mb-4">
            <label for="district_id">District Name <span style="color: red">*</span> </label>
            <select name="district_id" id="district_id" class="form-control" required>
                @foreach ($district as $item)
                    <option value="{{ $item->id }}" {{ $area->district->id == $item->id ? 'selected' : '' }}>
                        {{ $item->district_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md-form mb-4">
            <label for="name">Area Name <span style="color: red">*</span> </label>
            <input type="text" name="name" id="name" value="{{ $area->name }}" class="form-control"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="bn_name">Bangla Name <span style="color: red">*</span> </label>
            <input type="text" name="bn_name" id="bn_name" value="{{ $area->bn_name }}" class="form-control"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="url">Url</label>
            <input type="text" name="url" id="url" value="{{ $area->url }}" class="form-control">
        </div>

    </div>

    <div class="modal-footer mx-3 d-flex justify-content-center">
        <button class="btn btn-primary">Update Area</button>
    </div>

</form>

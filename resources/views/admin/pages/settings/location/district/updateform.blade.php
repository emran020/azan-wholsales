<form action="{{ route('admin.districts.update', $district->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="division_id">Division Name <span style="color: red">*</span> </label>
            <select name="division_id" id="division_id" class="form-control tip" required>
                @foreach ($divisions as $item)
                    <option value="{{ $item->id }}" {{ $district->division->id == $item->id ? 'selected' : '' }}>
                        {{ $item->division_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md-form mb-4">
            <label for="district_name">District Name <span style="color: red">*</span> </label>
            <input type="text" name="district_name" value="{{ $district->district_name }}" id="district_name"
                class="form-control" required>
        </div>
        <div class="md-form mb-4">
            <label for="bn_name">Bangla Name <span style="color: red">*</span> </label>
            <input type="text" name="bn_name" id="bn_name" value="{{ $district->bn_name }}" class="form-control"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="url">Url</label>
            <input type="text" name="url" id="url" value="{{ $district->url }}" class="form-control">
        </div>

    </div>
    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Add District</button>
        </div>
    </div>

</form>

<form action="{{ route('admin.eutube.update', $eutube->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="embeded_code">Embeded Code</label>
            <input type="text" name="embeded_code" id="embeded_code" value="{{$eutube->embeded_code}}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="status">Status</label>
            <input type="text" name="status" id="status" value="{{$eutube->status}}" class="form-control validate" required>
        </div>

    </div>

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update EuTube</button>
        </div>
</form>

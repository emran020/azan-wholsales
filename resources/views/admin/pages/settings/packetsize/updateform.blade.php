<form action="{{ route('admin.packetsize.update', $packetsize->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ $packetsize->name }}" class="form-control validate"required>
        </div>
        <div class="md-form mb-4">
            <label for="price">Price</label>
            <input type="text" name="price" id="price" value="{{ $packetsize->price }}" class="form-control validate"required>
        </div>

    </div>

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Packet Size</button>
        </div>
</form>

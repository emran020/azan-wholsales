<form action="{{ route('admin.productsize.update', $product_size->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ $product_size->name }}" class="form-control validate"
                required>
        </div>

    </div>

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Product Size</button>
        </div>
</form>

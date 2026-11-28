<form action="{{ route('admin.productcolor.update', $product_color->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ $product_color->name }}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="color_image">Image</label>
            <input type="file" id="color_image" name="color_image" class="form-control">
            <div class="mt-2">
                <img src="{{ str_starts_with((string) $product_color->color_image, 'http') ? $product_color->color_image : (@App::make('url')->to('/') . $product_color->color_image) }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>

    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Product Color</button>
    </div>
</form>

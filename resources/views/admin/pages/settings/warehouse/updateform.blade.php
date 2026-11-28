<form action="{{ route('admin.warehouses.update', $warehouse->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

        <div class="modal-body mx-3">

            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="edit_warehouse_code">Code</label>
                <input type="text" id="edit_warehouse_code" name="code" class="form-control validate" value="{{ $warehouse->code }}">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="edit_warehouse_name">Name</label>
                <input type="text" name="name" id="edit_warehouse_name" class="form-control validate" value="{{ $warehouse->name }}">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="edit_warehouse_type">Price Group</label>
                <input readonly id="edit_warehouse_type" name="type" value="{{ $warehouse->type }}" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="edit_warehouse_phone">Phone</label>
                <input type="text" id="edit_warehouse_phone" name="phone" value="{{ $warehouse->phone }}" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="edit_warehouse_email">Email</label>
                <input type="text" id="edit_warehouse_email" name="email" value="{{ $warehouse->email }}" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="edit_warehouse_address">Address</label>
                <textarea name="address" id="edit_warehouse_address" class="form-control" cols="30" rows="10"
                    style="width: 100%; height:148px;">{{ $warehouse->address }}</textarea>
            </div>
            <div class="md-form mb-4">
                <label for="edit_warehouse_photo">Warehouse Image</label>
                <input type="file" id="edit_warehouse_photo" name="photo" class="form-control">
                <div class="mt-2">
                        <img src="{{ str_starts_with((string) $warehouse->photo, 'http') ? $warehouse->photo : (@App::make('url')->to('/') . $warehouse->photo) }}" width="100"
                            class="img-fluid img-thumbnail">

                    </div>
            </div>

        </div>
        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Warehouse</button>
        </div>
</form>
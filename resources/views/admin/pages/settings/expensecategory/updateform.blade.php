<form action="{{ route('admin.expense_categories.update', $expCat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="code">Category Code</label>
            <input type="text" id="code" name="code" value="{{$expCat->code}}" class="form-control validate">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Category Name</label>
            <input type="text" id="name" name="name" value="{{$expCat->name}}" class="form-control validate">
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>

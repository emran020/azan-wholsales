<form action="{{ route('admin.tax.update', $tax->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name</label>
            <input type="text" name="name" value="{{ $tax->name }}" id=""
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="code">Code</label>
            <input type="text" id="code" name="code" class="form-control validate" value="{{ $tax->code }}">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="rate">Rate</label>
            <input type="number" id="rate" name="rate" class="form-control validate" value="{{ $tax->rate }}">
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Tax Rate</button>
    </div>

</form>

<script>
</script>

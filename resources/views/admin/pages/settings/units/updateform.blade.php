<form action="{{ route('admin.units.update', $units->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="code">Unit Code</label>
            <input type="text" id="code" name="code" value="{{$units->code}}" class="form-control validate">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Unit Name</label>
            <input type="text" id="name" name="name" value="{{$units->name}}" class="form-control validate">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="base_unit">Base Unit</label>
            <input type="text" id="base_unit" name="base_unit" value="{{$units->base_unit}}" class="form-control validate">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="unit_value">Unit Value</label>
            <input type="text" id="unit_value" name="unit_value" value="{{$units->unit_value}}" class="form-control validate">
        </div>
        
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="operator">Operator</label>
            <input type="text" id="operator" name="operator" value="{{$units->operator}}" class="form-control validate">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="operation_value">Operation Value</label>
            <input type="text" id="operation_value" name="operation_value" value="{{$units->operation_value}}" class="form-control validate">
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>

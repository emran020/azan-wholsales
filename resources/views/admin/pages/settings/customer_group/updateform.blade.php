<form action="{{ route('admin.customer_groups.update', $customer_group->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label for="name">Group Name </label>
            <input type="text" id="name" name="name" value="{{$customer_group->name}}" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label for="percent">Group Percentage (without % sign)</label>
            <input type="text" id="percent" value="{{$customer_group->percent}}" name="percent" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <input type="checkbox" id="discount" name="discount">
            <label for="discount">Apply as product discount (only applicable with ve value)</label>
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Customer Group</button>
    </div>

</form>

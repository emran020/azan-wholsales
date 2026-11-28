<form action="{{ route('admin.chart_acounts.update', $chartAccount->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="md-form mb-4">
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="item_name">Account Name</label>
                        <input type="text" name="item_name" id="item_name" class="form-control validate"
                            value="{{ $chartAccount->item_name }}" required>
                    </div>

                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="item_for">Type</label>
                        <select name="item_for" id="item_for" class="form-control">
                            <option value="Revenue" {{ $chartAccount->item_for == 'Revenue' ? 'selected' : '' }}>
                                Revenue</option>
                            <option value="Expense" {{ $chartAccount->item_for == 'Expense' ? 'selected' : '' }}>
                                Expense</option>
                        </select>
                    </div>
                    <div class="md-form mb-4">
                        <br><br>
                    </div>
                </div>

            </div>


        </div>

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Account</button>
        </div>
</form>

<form action="{{ route('admin.product_forms.update', $productForm->id) }}" method="POST">
    @csrf @method('PATCH')
    <div class="modal-body" style="padding:24px;">
        <div class="form-group">
            <label style="font-weight:600; color:#4a5568; font-size:13px;">Form Name <span style="color:#e53e3e;">*</span></label>
            <input type="text" name="name" value="{{ $productForm->name }}" class="form-control" style="border-radius:7px;" required>
        </div>
        <div class="form-group">
            <label style="font-weight:600; color:#4a5568; font-size:13px;">Form Name (Bangla)</label>
            <input type="text" name="name_bn" value="{{ $productForm->name_bn }}" class="form-control" style="border-radius:7px;" placeholder="বাংলা নাম">
        </div>
        <div class="form-group">
            <label style="font-weight:600; color:#4a5568; font-size:13px;">Description</label>
            <textarea name="description" rows="3" class="form-control" style="border-radius:7px;">{{ $productForm->description }}</textarea>
        </div>
        <div class="form-group">
            <label style="font-weight:600; color:#4a5568; font-size:13px;">Description (Bangla)</label>
            <textarea name="description_bn" rows="3" class="form-control" style="border-radius:7px;" placeholder="বাংলা বিবরণ...">{{ $productForm->description_bn }}</textarea>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label style="font-weight:600; color:#4a5568; font-size:13px;">Status</label>
            <select name="status" class="form-control" style="border-radius:7px;">
                <option value="active" {{ $productForm->status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $productForm->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer" style="border-top:1px solid #e2e8f0; padding:16px 20px; justify-content:flex-end; gap:8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius:7px; font-weight:600;">Cancel</button>
        <button type="submit" class="btn btn-primary" style="border-radius:7px; font-weight:600; background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); border:none;">
            <i class="fa fa-save"></i> Update
        </button>
    </div>
</form>

<form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body">
        <div class="row">

            <div class="col-md-6">
                <!-- <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="company">Company</label>
                    <input type="text" id="company" name="company" value="{{ $supplier->company }}"
                        class="form-control">
                </div> -->
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">Name/Company</label>
                    <input type="text" name="name" id="name" value="{{ $supplier->name }}"
                        class="form-control validate">
                    @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ $supplier->email }}"
                        class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ $supplier->phone }}"
                        class="form-control validate">
                    @error('phone')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
                    <input type="text" name="vat" id="vat" value="{{ $supplier->vat }}"
                        class="form-control">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="gst">GST Number</label>
                    <input type="text" name="gst" id="gst" value="{{ $supplier->gst }}"
                        class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="address">Address</label>
                    <input type="text" name="address" id="address" value="{{ $supplier->address }}"
                        class="form-control">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="city">City</label>
                    <input type="text" name="city" id="city" value="{{ $supplier->city }}"
                        class="form-control">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="state">State</label>
                    <input type="text" name="state" id="state" value="{{ $supplier->state }}"
                        class="form-control">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
                    <input type="text" name="postal" id="postal" value="{{ $supplier->postal }}"
                        class="form-control">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="country">Country</label>
                    <input type="text" name="country" id="country" value="{{ $supplier->country }}"
                        class="form-control">
                </div>
            </div>
        </div>

    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>

<form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data" id="editCustomerForm">
    @csrf
    @method('PATCH')

    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="edit_name" value="{{ $customer->name }}"
                        class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label for="email_">Email</label>
                    <input type="email" name="email" id="edit_email" value="{{ $customer->email }}"
                        class="form-control validate" >
                    <span id="email_error"></span>
                </div>
                <div class="md-form mb-4">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="edit_phone" value="{{ $customer->phone }}"
                        class="form-control validate" minlength="11" maxlength="11" required>
                </div>
                <div class="md-form mb-4">
                    <label for="edit_password">Password</label>
                    <input type="password" name="password" id="edit_password" class="form-control validate"
                        value="" placeholder="Password">
                </div>

            </div>
            <div class="col-md-6">

                <div class="md-form mb-4">
                    <label for="address">Address</label>
                    <input type="text" name="address" id="edit_address"
                        value="{{ $customer->customer_address ? $customer->customer_address->address : '' }}"
                        Class="form-control" required>
                </div>

                <div class="md-form mb-4">
                    <label for="district">District</label>
                    <select class="form-control select2" name="district_id" id="edit_district_id"
                        onChange="getAreaEdit()">
                        {{-- <option
                            value="{{ $customer->customer_address ? $customer->customer_address->district_id : '' }}">
                            {{ $customer->customer_address ? $customer->customer_address->district->district_name : '' }}
                        </option> --}}
                        @php
                            if ($customer->customer_address) {
                                $district_id = $customer->customer_address->district_id;
                            } else {
                                $district_id = null;
                            }
                        @endphp
                        <option value="">Select District</option>
                        @foreach ($districts as $item)
                            <option value="{{ $item->id }}" {{ $district_id == $item->id ? 'selected' : '' }}>
                                {{ $item->district_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md-form mb-4">
                    <label for="state">Area</label>
                    <span id="ar_modal">
                        <select class="form-control select2" name="area_id">
                            @if ($customer->customer_address)
                                <option value="{{ $customer->customer_address->area_id }}">
                                    {{ $customer->customer_address->area ? $customer->customer_address->area->name : '' }}
                                </option>
                            @else
                                <option value="">
                                </option>
                            @endif

                        </select>
                    </span>
                    <span id="area_modal"></span>
                </div>

                <div class="md-form mb-4">
                    <label for="zip">Postal Code</label>
                    <input type="text" name="zip" class="form-control"
                        value="{{ $customer->customer_address ? $customer->customer_address->zip : '' }}">
                </div>
            </div>
        </div>


    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Customer</button>
    </div>
</form>

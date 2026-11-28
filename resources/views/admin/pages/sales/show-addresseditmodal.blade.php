<div class="modal-header">
    <h4 class="modal-title w-100 font-weight-bold">Edit Order Address</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body mx-6">
    <p>Please update the information below. The field labels marked with * are required input fields.</p>
</div>
<form action="{{ route('admin.sales.orderaddressupdate', $result->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="page" value="{{ $page }}">
    <input type="hidden" name="keyword" value="{{ $keyword }}">
    <input type="hidden" name="per_page_filter" value="{{ $per_page_filter }}">
    <input type="hidden" name="shop_filter" value="{{ $shop_filter }}">
    <input type="hidden" name="warehouse_id_filter" value="{{ $warehouse_id_filter }}">
    <input type="hidden" name="reseller_id_filter" value="{{ $reseller_id_filter }}">
    <div class="modal-body">

        <h4>#Shipping Address </h4>
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control validate" placeholder="Name"
                        value="{{ ucfirst($result->name) }}" required>

                </div>

                <div class="md-form mb-4">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control validate"
                        placeholder="email" value="{{ $result->email }}">
                    <span id="email_error"></span>

                </div>
                <div class="md-form mb-4">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control validate"
                        placeholder="Phone" value="{{ $result->phone }}" required>
                    <span id="phone_error"></span>

                </div>


            </div>
            <div class="col-md-6">

                <div class="md-form mb-4">
                    <label for="address">Address</label>
                    <textarea name="address" id="address" Class="form-control validate" placeholder="Address" required>{{ $result->address }}</textarea>

                </div>

                <div class="md-form mb-4">
                    <label for="district_id">District</label>
                    <select class="form-control shipping-district" name="district_id" id="shipping_district_id" required>
                        <option value="">Select District</option>
                        @foreach ($districts as $item)
                            <option {{ ($result->district && $result->district->id == $item->id) ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->district_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md-form mb-4">
                    <label for="state">Area</label>
                    <span id="shipping_area_wrap">
                        <select class="form-control" id="shipping_area_id" name="area_id" style="width:100%">
                            <option value="">Select Area</option>
                            @foreach ($shippingAreas as $area)
                                <option {{ ($result->area_id == $area->id) ? 'selected' : '' }} value="{{ $area->id }}">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </span>
                </div>


            </div>
        </div>
        <hr>
        <input type="checkbox" name="same_as" value="1" id="same" onchange="show()" checked>
        <label for="same">
            Shipping Address & Billing Address are same </label>

        <div id="billing-address" style="display: none">
            <h4>#Billing Address</h4>

            <div class="row">
                <div class="col-md-6">
                    <div class="md-form mb-4">
                        <label for="billing_name">Name</label>
                        <input type="text" name="billing_name" id="billing_name" class="form-control validate"
                            placeholder="Name" value="{{ ucfirst($result->billing_name) }}">

                    </div>

                    <div class="md-form mb-4">
                        <label for="billing_email">Email Address</label>
                        <input type="email" name="billing_email" id="billing_email" class="form-control validate"
                            placeholder="email" value="{{ $result->billing_email }}">
                        <span id="billing_email_error"></span>

                    </div>
                    <div class="md-form mb-4">
                        <label for="billing_phone">Phone</label>
                        <input type="text" name="billing_phone" id="billing_phone" class="form-control validate"
                            placeholder="Phone" value="{{ $result->billing_phone }}">
                        <span id="billing_phone_error"></span>

                    </div>


                </div>
                <div class="col-md-6">

                    <div class="md-form mb-4">
                        <label for="billing_address">Address</label>
                        <textarea name="billing_address" id="billing_address" Class="form-control validate" placeholder="Address">{{ $result->billing_address }}</textarea>

                    </div>

                    <div class="md-form mb-4">
                        <label for="billing_district_id">District</label>
                        <select class="form-control billing-district" name="billing_district_id" id="billing_district_id">
                            <option value="">Select District</option>
                            @foreach ($districts as $item)
                                <option {{ ($result->billing_district_id == $item->id) ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->district_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md-form mb-4">
                        <label for="billing_area_id">Area</label>
                        <span id="billing_area_wrap">
                            <select class="form-control" id="billing_area_id" name="billing_area_id" style="width:100%">
                                <option value="">Select Area</option>
                                @foreach ($billingAreas as $area)
                                    <option {{ ($result->billing_area_id == $area->id) ? 'selected' : '' }} value="{{ $area->id }}">{{ $area->name }}</option>
                                @endforeach
                            </select>
                        </span>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button class="btn btn-primary">Update Order Address</button>
    </div>
</form>


<form action="{{ route('admin.coupon.update', $coupon->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="web_id">Select Web*</label>
            <select name="web_id" id="web_id" class="form-control validate" required>
                <option value="" disabled>Select Web</option>
                <option value="1" {{ $coupon->web_id == 1 ? 'selected' : '' }}>Saverspharma.com</option>
                <option value="2" {{ $coupon->web_id == 2 ? 'selected' : '' }}>Eurasiasupplies.com</option>
                <option value="3" {{ $coupon->web_id == 3 ? 'selected' : '' }}>Azanwholesale.com</option>
            </select>
        </div>
        @php
            $selectedCustomerName = '';
            $selectedCustomerLabel = '';
            $selectedCustomerPhone = '';
            $selectedCustomerEmail = '';
            if ($coupon->customer) {
                $selectedCustomerName = trim((string) $coupon->customer->name) !== ''
                    ? $coupon->customer->name
                    : ('Customer #' . $coupon->customer->id);
                $selectedCustomerPhone = $coupon->customer->phone ?? '';
                $selectedCustomerEmail = $coupon->customer->email ?? '';
                $customerMeta = array_values(array_filter([$selectedCustomerPhone, $selectedCustomerEmail]));
                $selectedCustomerLabel = !empty($customerMeta)
                    ? $selectedCustomerName . ' (' . implode(' | ', $customerMeta) . ')'
                    : $selectedCustomerName;
            }
        @endphp
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="edit_coupon_customer">Customer</label>
            <input type="hidden" name="customer" id="edit_coupon_customer"
                value="{{ $coupon->customer ? $coupon->customer_id : '' }}"
                data-customer-text="{{ $selectedCustomerLabel }}"
                data-customer-name="{{ $selectedCustomerName }}"
                data-customer-phone="{{ $selectedCustomerPhone }}"
                data-customer-email="{{ $selectedCustomerEmail }}"
                class="coupon-customer-input"
                placeholder="Select Customer">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="cupon_number">Coupon Number</label>
            <input type="text" name="cupon_number" id="cupon_number" value="{{ $coupon->coupon_code }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" value="{{ $coupon->start_date }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="expired_date">Expired Date</label>
            <input type="date" name="expired_date" id="expired_date" value="{{ $coupon->expired_date }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="coupon_type">Coupon Type</label>
            <select name="coupon_type" id="" class="form-control validate">
				@if($coupon->coupon_type=='flate')
					<option value="flate" selected>Flate</option>
				@else
					<option value="flate">Flate</option>
				@endif
				@if($coupon->coupon_type=='percentage')
					<option value="percentage" selected>Percentage</option>
				@else
					<option value="percentage">Percentage</option>
				@endif
				
				@if($coupon->coupon_type=='freeshipping')
					<option value="freeshipping" selected>Free Shipping</option>
				@else
					<option value="freeshipping">Free Shipping</option>
				@endif
                
            </select>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="value">Value</label>
            <input type="text" name="value" id="value" value="{{ $coupon->value }}"
                class="form-control validate" required>
        </div>
		<div class="md-form mb-4">
			<label data-error="wrong" data-success="right" for="value">Maximum Amount for Use</label>
			<input type="number" min="0" name="max_amount_use" id="max_amount_use" value="{{ $coupon->max_amount_use }}" class="form-control validate">
		</div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="max_use">Max Use</label>
            <input type="text" name="max_use" id="max_use" value="{{ $coupon->max_use }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="number_of_time_used">Max of Time of Used</label>
            <input type="text" name="number_of_time_used" value="{{ $coupon->number_of_time_used }}"
                id="number_of_time_used" class="form-control validate" required>
        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>

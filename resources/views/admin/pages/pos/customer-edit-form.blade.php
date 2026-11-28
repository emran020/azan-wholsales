<div class="row">
    <!-- Name Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_name" class="glass-label">
            <i class="fa fa-user"></i> Full Name <span class="required-star">*</span>
        </label>
        <div class="glass-input-wrap">
            <input type="text" name="name" id="edit_name" value="{{ $customer->name }}"
                class="form-control glass-input" placeholder="e.g. John Doe" required autocomplete="off">
        </div>
    </div>

    <!-- Phone Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_phone" class="glass-label">
            <i class="fa fa-phone"></i> Phone Number <span class="required-star">*</span>
            <span class="phone-badge">11 Digits</span>
        </label>
        <div class="glass-input-wrap">
            <input type="text" name="phone" id="edit_phone" value="{{ $customer->phone }}" maxlength="11"
                minlength="11" pattern="[0-9]{11}" class="form-control glass-input" placeholder="01XXXXXXXXX"
                oninput="this.value = this.value.replace(/[^0-9]/g, '');" required autocomplete="off">
        </div>
        <span id="phone_error"></span>
    </div>

    <!-- Email Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_email" class="glass-label">
            <i class="fa fa-envelope"></i> Email Address <span class="optional-label">(Optional)</span>
        </label>
        <div class="glass-input-wrap">
            <input type="email" name="email" id="edit_email" value="{{ $customer->email }}"
                class="form-control glass-input" placeholder="customer@domain.com" autocomplete="off">
        </div>
        <span id="email_error"></span>
    </div>

    <!-- District Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_district_id" class="glass-label">
            <i class="fa fa-map-marker"></i> District <span class="required-star">*</span>
        </label>
        <div class="glass-select-wrap">
            @php
                $edit_district_id = $customer->customer_address ? $customer->customer_address->district_id : null;
            @endphp
            <select class="form-control glass-select select2" name="district_id" id="edit_district_id"
                onChange="getAreaEdit()">
                <option value="">Select District</option>
                @foreach ($districts as $item)
                    <option value="{{ $item->id }}" {{ $edit_district_id == $item->id ? 'selected' : '' }}>
                        {{ $item->district_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Area Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_area_id" class="glass-label">
            <i class="fa fa-compass"></i> Area <span class="optional-label">(Optional)</span>
        </label>
        <div class="glass-select-wrap">
            <span id="ar_modal">
                <select class="form-control glass-select select2" name="area_id" id="edit_area_id">
                    <option value="">Select Area</option>
                    @if (isset($areas) && count($areas) > 0)
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}"
                                {{ ($customer->customer_address && $customer->customer_address->area_id == $area->id) ? 'selected' : '' }}>
                                {{ $area->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </span>
            <span id="area_modal"></span>
        </div>
    </div>

    <!-- Address Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_address" class="glass-label">
            <i class="fa fa-home"></i> Street Address <span class="required-star">*</span>
        </label>
        <div class="glass-input-wrap">
            <input type="text" name="address" id="edit_address"
                value="{{ $customer->customer_address ? $customer->customer_address->address : '' }}"
                class="form-control glass-input" placeholder="House, Road, Block..." required autocomplete="off">
        </div>
    </div>

    <!-- Postal Code Field -->
    <div class="col-md-6 form-group-glass">
        <label for="edit_postal" class="glass-label">
            <i class="fa fa-envelope-o"></i> Postal Code <span class="optional-label">(Optional)</span>
        </label>
        <div class="glass-input-wrap">
            <input type="text" name="zip" id="edit_postal"
                value="{{ $customer->customer_address ? $customer->customer_address->zip : '' }}"
                class="form-control glass-input" placeholder="e.g. 1207" autocomplete="off">
        </div>
    </div>
</div>

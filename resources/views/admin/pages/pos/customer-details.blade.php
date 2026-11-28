<div class="pos-customer-card" id="posCustomerCard">
    <div class="pos-customer-header" id="posCustomerInfoHeader" onclick="toggleCustomerInfoCollapse();" title="Click to Collapse / Expand customer details">
        <div class="pos-customer-title">
            <span class="pos-customer-icon"><i class="fa fa-user"></i></span>
            <span class="pos-customer-label">Customer Info</span>
            <span class="pos-customer-pill" id="posCustomerPill" title="{{ $result->name }} @if(!empty($result->phone)) ({{ $result->phone }}) @endif">
                <span class="pill-name">{{ $result->name }}</span>
                @if(!empty($result->phone))
                    <span class="pill-divider">•</span>
                    <span class="pill-phone"><i class="fa fa-phone"></i> {{ $result->phone }}</span>
                @endif
            </span>
        </div>
        <button type="button" class="pos-customer-toggle-btn" id="posCustomerToggleBtn" onclick="event.stopPropagation(); toggleCustomerInfoCollapse();" title="Collapse / Expand customer details">
            <span class="toggle-text">Collapse</span>
            <i class="fa fa-chevron-up toggle-icon" id="posCustomerToggleIcon"></i>
        </button>
    </div>

    <div class="pos-customer-body" id="posCustomerBody">
        <div class="pos-customer-grid">
            <div class="pos-customer-row">
                <span class="pos-customer-field-label"><i class="fa fa-id-badge"></i> Name:</span>
                <span class="pos-customer-field-value" style="font-weight: 700; color: #0f172a;">{{ $result->name }}</span>
            </div>

            @if(!empty($result->phone))
                <div class="pos-customer-row">
                    <span class="pos-customer-field-label"><i class="fa fa-phone"></i> Phone:</span>
                    <span class="pos-customer-field-value" style="color: #334155; font-weight: 600;">{{ $result->phone }}</span>
                </div>
            @endif

            @if(!empty($result->email))
                <div class="pos-customer-row">
                    <span class="pos-customer-field-label"><i class="fa fa-envelope"></i> Email:</span>
                    <span class="pos-customer-field-value" style="color: #334155;">{{ $result->email }}</span>
                </div>
            @endif

            @if($result->customer_address)
                <div class="pos-customer-row">
                    <span class="pos-customer-field-label"><i class="fa fa-map-marker"></i> Address:</span>
                    <span class="pos-customer-field-value">
                        {{ $result->customer_address->address ?? '' }}
                        @php
                            $area = $result->customer_address->area ? $result->customer_address->area->name : '';
                            $district = $result->customer_address->district ? $result->customer_address->district->district_name : '';
                            $location = trim(($area ? $area : '') . ($area && $district ? ', ' : '') . ($district ? $district : ''));
                        @endphp
                        @if($location)
                            <div class="pos-customer-location-badge">
                                <i class="fa fa-compass"></i> {{ $location }}
                            </div>
                        @endif
                    </span>
                </div>
            @endif
        </div>
    </div>
</div>

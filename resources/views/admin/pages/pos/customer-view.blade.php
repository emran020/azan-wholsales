<div class="modal-header">
    <div class="modal-header-content">
        <div class="customer-modal-badge">
            <i class="fa fa-user"></i>
        </div>
        <div>
            <h4 class="modal-title" id="myModalLabel">{{ $result->name }}</h4>
            <p class="modal-subtitle">
                @if (!empty($result->phone))
                    <i class="fa fa-phone"></i> {{ $result->phone }}
                @else
                    Customer Details
                @endif
            </p>
        </div>
    </div>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body customer-modal-body">
    <div class="cust-view-grid">
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-id-badge"></i> Name</span>
            <span class="cust-view-value">{{ $result->name }}</span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-envelope"></i> Email</span>
            <span class="cust-view-value">{{ $result->email ?? 'N/A' }}</span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-phone"></i> Phone</span>
            <span class="cust-view-value">{{ $result->phone }}</span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-home"></i> Address</span>
            <span class="cust-view-value">{{ $result->customer_address ? $result->customer_address->address : 'N/A' }}</span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-map-marker"></i> District</span>
            <span class="cust-view-value">
                {{ $result->customer_address && $result->customer_address->district ? $result->customer_address->district->district_name : 'N/A' }}
            </span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-compass"></i> Area</span>
            <span class="cust-view-value">
                {{ $result->customer_address && $result->customer_address->area ? $result->customer_address->area->name : 'N/A' }}
            </span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-star"></i> Earned Points</span>
            <span class="cust-view-value">{{ $customer_point_earn ?: 0 }}</span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-star-half-o"></i> Used Points</span>
            <span class="cust-view-value">{{ $customer_point_use ?: 0 }}</span>
        </div>
        <div class="cust-view-row">
            <span class="cust-view-label"><i class="fa fa-gift"></i> Available Points</span>
            <span class="cust-view-value">{{ ($customer_point_earn ?: 0) - ($customer_point_use ?: 0) }}</span>
        </div>
    </div>
</div>

<div class="modal-footer customer-modal-footer">
    <button type="button" class="btn btn-customer-cancel" data-dismiss="modal">
        <i class="fa fa-times"></i> Close
    </button>
    <a href="{{ route('admin.customer.details', $result->id) }}" target="_blank" class="btn btn-customer-submit">
        <i class="fa fa-file-text-o"></i> Report
    </a>
</div>

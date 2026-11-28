<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title" id="myModalLabel">Reseller Profile: {{ $reseller->name }}</h4>
</div>

<div class="modal-body">
    <!-- Owner Section -->
    <div style="margin-bottom: 20px;">
        <h5
            style="background: #f4f4f4; padding: 10px; border-left: 5px solid #3c8dbc; font-weight: bold; margin-top: 0;">
            <i class="fa fa-user"></i> Personal Information <span
                style="font-size: 12px; color: #9f3b3bff; margin-left: 20px;">(Percentage :
                {{ $reseller->reseller_percentage }} %)</span>
        </h5>
        <div class="table-responsive">
            <table class="table table-bordered" style="margin-bottom:0;">
                <tbody>
                    <tr>
                        <td style="width:30%;"><strong>Full Name</strong></td>
                        <td>{{ $reseller->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Phone</strong></td>
                        <td>{{ $reseller->phone }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>{{ $reseller->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>NID No</strong></td>
                        <td>{{ $reseller->nid ?? 'Not Provided' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Account Status</strong></td>
                        <td>
                            @if($reseller->status == 1)
                                <span class="label label-success">Active</span>
                            @else
                                <span class="label label-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Store Section -->
    <div>
        <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #00a65a; font-weight: bold;">
            <i class="fa fa-shopping-cart"></i> Store Information
        </h5>
        @if($reseller->resellerStores)
            <div class="table-responsive">
                <table class="table table-bordered" style="margin-bottom:0;">
                    <tbody>
                        @if($reseller->resellerStores->logo)
                            <tr>
                                <td style="width:30%;"><strong>Store Logo</strong></td>
                                <td>
                                    <img src="{{ $reseller->resellerStores->logo }}" alt="Logo" style="max-height: 50px;">
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td style="width:30%;"><strong>Store Name</strong></td>
                            <td>{{ $reseller->resellerStores->store_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Store Phone</strong></td>
                            <td>{{ $reseller->resellerStores->store_phone }}</td>
                        </tr>
                        <tr>
                            <td><strong>Store URL</strong></td>
                            <td>
                                @if($reseller->resellerStores->store_url)
                                    <a href="{{ $reseller->resellerStores->store_url }}"
                                        target="_blank">{{ $reseller->resellerStores->store_url }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-bordered" style="margin-bottom:0;">
                    <tbody>
                        <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #00a65a; font-weight: bold;">
                            <i class="fa fa-truck"></i> Shipping Charge Information
                        </h5>
                        <tr>
                            <td style="width:30%;"><strong>Dhaka Inside</strong></td>
                            <td>{{ $reseller->resellerStores->dhaka_inside ?? null}}</td>
                        </tr>
                        <tr>
                            <td><strong>Dhaka Outside</strong></td>
                            <td>{{ $reseller->resellerStores->dhaka_outside ?? null}}</td>
                        </tr>
                        <tr>
                            <td><strong>Shipping Charges Disabled</strong></td>
                            <td>{{ ($reseller->resellerStores->shipping_charge_disable ?? false) ? 'Yes' : 'No' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-warning" style="margin-bottom: 0;">
                No store information found for this reseller.
            </div>
        @endif
    </div>
</div>

<div class="modal-footer no-print">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <a href="{{ route('admin.reseller.details', $reseller->id) }}" target="_blank" class="btn btn-primary">
        <i class="fa fa-line-chart"></i> View Full Report
    </a>
</div>
<div class="clearfix"></div>
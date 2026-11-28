<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title" id="myModalLabel">{{ $result->name }}</h4>
</div>
<div class="modal-body">
    <div class="table-responsive">
        <table class="table table-striped table-bordered" style="margin-bottom:0;">
            <tbody>
                <tr>
                    <td><strong>Name</strong></td>
                    <td>{{ $result->name }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td>{{ $result->email ?? 'N/A' }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Phone</strong></td>
                    <td>{{ $result->phone }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Address</strong></td>
                    <td>{{ $result->customer_address ? $result->customer_address->address : '' }}</strong></td>
                </tr>
                <tr>
                    <td><strong>District</strong></td>
                    <td>
                        @if ($result->customer_address)
                            {{ $result->customer_address->district ? $result->customer_address->district->district_name : '' }}
                        @endif
                        </strong>
                    </td>
                </tr>
                <tr>
                    <td><strong>Area</strong></td>
                    <td>
                        @if ($result->customer_address)
                            {{ $result->customer_address->area ? $result->customer_address->area->name : 'N/A' }}
                        @endif
                        </strong>
                    </td>
                </tr>
				<tr>
                    <td><strong>Earned Points</strong></td>
                    <td>
                        @if ($customer_point_earn!='')
                            {{ $customer_point_earn }}
						@else
							0
                        @endif
                        </strong>
                    </td>
                </tr>
				<tr>
                    <td><strong>Used Points</strong></td>
                    <td>
                        @if ($customer_point_use!='')
                            {{ $customer_point_use }}
						@else
							0
                        @endif
                        </strong>
                    </td>
                </tr>
				<tr>
                    <td><strong>Available Points</strong></td>
                    <td>
                        @if ($customer_point_earn!='' && $customer_point_use!='')
                            {{ $customer_point_earn-$customer_point_use }}
						@else
						{{ $customer_point_earn }}
                        @endif
                        </strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="modal-footer no-print">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        <a href="{{ route('admin.customer.details', $result->id) }}" target="_blank" class="btn btn-primary">Customers
            Report</a>
        @if (!isset($hide_edit) || !$hide_edit)
            <a href="javascript:void(0)" onclick="editCustomerModal({{ $result->id }})" data-toggle="modal"
                data-target="#modalCustomerEditForm" data-dismiss="modal" class="btn btn-primary">Edit Customer</a>
        @endif
    </div>
    <div class="clearfix"></div>
</div>

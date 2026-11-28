<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
        <i class="fa fa-2x">&times;</i>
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
                    <td>{{ $result->email }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Phone</strong></td>
                    <td>{{ $result->phone }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Address</strong></td>
                    <td>{{ $result->address ? $result->address : '' }} - {{ $result->city ? $result->city : '' }} -
                        {{ $result->state ? $result->state : '' }} - {{ $result->postal ? $result->postal : '' }} -
                        {{ $result->country ? $result->country : '' }} </strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="modal-footer no-print">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        <a href="{{ route('admin.supplier.details', $result->id) }}" target="_blank" class="btn btn-primary">Supplier
            Report</a>
        {{-- <a href="http://localhost/azanholesale/admin/customers/edit/33" data-toggle="modal" data-target="#myModal2" class="btn btn-primary">Edit Customer</a> --}}
    </div>
    <div class="clearfix"></div>
</div>

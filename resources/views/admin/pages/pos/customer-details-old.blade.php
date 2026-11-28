<div class="modal-body">
    <div class="table-responsive">
        <table class="table table-striped table-bordered" style="margin-bottom:0;">
            <tbody>
                <tr>
                    <td><strong>Name</strong></td>
                    <td>{{ $result->name }}</strong></td>
                </tr>
                
                <tr>
                    <td><strong>Phone</strong></td>
                    <td>{{ $result->phone }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Address</strong></td>
                    <td>{{ $result->customer_address ? $result->customer_address->address : '' }}<br/>{{ $result->customer_address ? $result->customer_address->area ? $result->customer_address->area->name : '' : '' }},{{ $result->customer_address ? $result->customer_address->district ? $result->customer_address->district->district_name : '' : '' }}</strong></td>
                </tr>
                
            </tbody>
        </table>
    </div>
   
    <div class="clearfix"></div>
</div>

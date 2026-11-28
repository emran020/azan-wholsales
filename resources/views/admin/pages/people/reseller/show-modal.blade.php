<div id="printableArea">
    <div class="col-md-4">
        <img src="{{ asset('admin/warehouses/azan-logo.png') }}" style="width:100px"/><br/>
		Phone:+8801823119955</br/>
        <h5>Date:{{ $invoice->created_at }} </h5>

    </div>
    <div class="col-md-4">

    </div>

    <div class="col-md-4">
        Reseller Name: {{ $invoice->reseller->name }}<br>
        {{-- Reseller Phone: {{$invoice->reseller->phone}}<br> --}}
        Store Name: {{ $invoice->resellerStore->store_name }}<br>
        Phone: {{ $invoice->resellerStore->store_phone }}<br>
        @php
            $primaryAddress = $invoice->reseller->resellerStoreAddresses->where('type', 'primary')->first();
        @endphp
        Address: {{ $primaryAddress->address ?? 'N/A' }}<br><br>

    </div>
    <table class="table table-bordered table-hover table-striped print-table order-table">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Order Id</th>
                <th>Product Name</th>
                <th>Sku</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_amount = 0;
                $total_qty = 0;
            @endphp
            @foreach ($orderDetails as $orderDetail_data)
                @php
                    $total_amount += $orderDetail_data['total_amount'];
                    $total_qty += $orderDetail_data['quantity'];
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $orderDetail_data['product_order_id'] }}</td>
                    <td>{{ $orderDetail_data['product_name'] }}</td>
                    <td>{{ $orderDetail_data['product_sku'] }}</td>
                    <td>{{ $orderDetail_data['price'] }}</td>
                    <td>{{ $orderDetail_data['quantity'] }}</td>
                    <td>{{ $orderDetail_data['total_amount'] }}</td>
                </tr>
            @endforeach

        </tbody>
        <tfoot>
            <tr>
                <td colspan="5"><strong>Total</strong></td>
                <td><strong>{{ $total_qty }}</strong></td>
                <td><strong>{{ number_format($total_amount, 2) }}</strong></td>
            </tr>
			<tr>
				<td colspan="4"></td>
				<td colspan="2"><strong>Delivery Amount:</strong></td>
				<td><strong>{{ number_format($invoice->delivery_amount,2) }}</strong></td>
			</tr>
			<tr>
				<td colspan="4"></td>
				<td colspan="2"><strong>Total:</strong></td>
				<td><strong>{{ number_format(($total_amount + $invoice->delivery_amount),2)}}</strong></td>
			</tr>
        </tfoot>
    </table>

</div>

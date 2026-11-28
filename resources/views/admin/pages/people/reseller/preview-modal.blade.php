<div class="col-md-4">
    Reseller Name: {{ $reseller->name ?? '' }}<br>
    Store Name: {{ $resellerStore->store_name ?? '' }}<br>
    Phone: {{ $resellerStore->store_phone ?? '' }}<br>
    Address: {{ $resellerStore->store_address ?? '' }}<br><br>
</div>
<table class="table table-bordered table-hover table-striped print-table order-table">
    <thead>
        <tr>
            <th>Sl</th>
            <th>Order Id</th>
            <th>Product Name</th>
            <th>Sku</th>
            <th>Last Purchase Price</th>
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
                <td>{{ $orderDetail_data['last_purchase_price'] }}</td>
                <td>{{ $orderDetail_data['price'] }}</td>
                <td>{{ $orderDetail_data['quantity'] }}</td>
                <td>{{ $orderDetail_data['total_amount'] }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6"><strong>Total</strong></td>
            <td><strong>{{ $total_qty }}</strong></td>
            <td><strong>{{ number_format($total_amount, 2) }}</strong></td>
        </tr>
    </tfoot>
</table>

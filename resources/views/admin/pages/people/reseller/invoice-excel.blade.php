<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    <table>
        <tr>
            <td colspan="6" style="text-align: center;">
                <strong>Reseller Invoice</strong>
            </td>
        </tr>
        <tr>
            <td colspan="6"></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Date:</strong> {{ $invoice->created_at }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="6"></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Reseller Name:</strong> {{ $invoice->reseller->name }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Store Name:</strong> {{ $invoice->resellerStore->store_name }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Phone:</strong> {{ $invoice->resellerStore->store_phone }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Address:</strong> {{ $invoice->resellerStore->store_address }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="6"></td>
        </tr>
        <tr style="background-color: #e0e0e0;">
            <th style="border: 1px solid #000;">Sl</th>
            <th style="border: 1px solid #000;">Order Id</th>
            <th style="border: 1px solid #000;">Product Name</th>
            <th style="border: 1px solid #000;">Sku</th>
            <th style="border: 1px solid #000;">Price</th>
            <th style="border: 1px solid #000;">Quantity</th>
            <th style="border: 1px solid #000;">Total</th>
        </tr>

        @php
            $total_amount = 0;
            $total_qty = 0;
        @endphp
        @foreach ($orderDetails as $key => $orderDetail_data)
            @php
                $total_amount += $orderDetail_data['total_amount'];
                $total_qty += $orderDetail_data['quantity'];
            @endphp
            <tr>
                <td style="border: 1px solid #000;">{{ $key + 1 }}</td>
                <td style="border: 1px solid #000;">{{ $orderDetail_data['product_order_id'] }}</td>
                <td style="border: 1px solid #000;">{{ $orderDetail_data['product_name'] }}</td>
                <td style="border: 1px solid #000;">{{ $orderDetail_data['product_sku'] }}</td>
                <td style="border: 1px solid #000;">{{ $orderDetail_data['price'] }}</td>
                <td style="border: 1px solid #000;">{{ $orderDetail_data['quantity'] }}</td>
                <td style="border: 1px solid #000;">{{ $orderDetail_data['total_amount'] }}</td>
            </tr>
        @endforeach

        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold;">Total</td>
            <td style="border: 1px solid #000; font-weight: bold;">{{ $total_qty }}</td>
            <td style="border: 1px solid #000; font-weight: bold;">{{ number_format($total_amount, 2) }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold;">Delivery Amount</td>
            <td colspan="2" style="border: 1px solid #000; font-weight: bold;">{{ number_format($invoice->delivery_amount, 2) }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold; background-color: #dff0d8;">Total</td>
            <td colspan="2" style="border: 1px solid #000; font-weight: bold; background-color: #dff0d8;">{{ number_format(($total_amount + $invoice->delivery_amount), 2) }}</td>
        </tr>
    </table>
</body>
</html>

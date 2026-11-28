<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Product Name</th>
            <th>Product Sku</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Warehouse</th>
            <th>Sales Status</th>
            <th>Payment Status</th>
            <th>Order Date</th>
            <th>Total Quantity</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->product_sku }}</td>
                <td>{{ $item->category_name }}</td>
                <td>{{ $item->brand_name }}</td>
                <td>{{ $item->warehouse_name }}</td>
                <td>
                    @if ($item->order_status == 1)
                        Pending
                    @elseif ($item->order_status == 2)
                        Confirm
                    @elseif ($item->order_status == 3)
                        Hold
                    @elseif ($item->order_status == 4)
                        Shipped
                    @elseif ($item->order_status == 5)
                        Delivered
                    @elseif ($item->order_status == 6)
                        Partial-Delivered
                    @else
                        Canceled
                    @endif
                </td>
                <td>
                    @if ($item->payment_status == 0)
                        Due
                    @elseif ($item->payment_status == 1)
                        Paid
                    @elseif ($item->payment_status == 2)
                        Partial
                    @endif
                </td>
                <td>{{ $item->order_date }}</td>
                <td>{{ $item->total_quantity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

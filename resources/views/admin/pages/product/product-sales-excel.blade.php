<table>
    <thead>
        <tr>
            <th colspan="10" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Sales Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Reference No</th>
            <th>Biller</th>
            <th>Customer</th>
            <th>Order ID</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total Amount</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ optional($item->order)->order_date }}</td>
                <td>{{ optional($item->order)->reference_no ?? '' }}</td>
                <td>{{ optional(optional($item->order)->user)->name ?? '' }}</td>
                <td>{{ optional(optional($item->order)->customer)->name ?? '' }}</td>
                <td>
                    @if ($item->order)
                        @php
                            $extrastr = strlen($item->order->id) < 6 ? substr('000000', 0, floor(6 - strlen($item->order->id))) : '';
                        @endphp
                        ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
                    @endif
                </td>
                <td>{{ (float) $item->quantity }}</td>
                <td>{{ (float) $item->price }}</td>
                <td>{{ (float) ($item->total_amount ?: ($item->quantity * $item->price)) }}</td>
                <td>
                    @if ($item->status == 0) Returned
                    @elseif($item->status == 1) Pending
                    @elseif($item->status == 2) Confirm
                    @elseif($item->status == 3) Hold
                    @elseif($item->status == 4) Shipped
                    @elseif($item->status == 5) Delivered
                    @elseif($item->status == 6) Partial Delivered
                    @else In Order
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10">No Sales Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>

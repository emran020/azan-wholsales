<table>
    <thead>
        <tr>
            <th colspan="8" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Sales Return Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Reference / Order</th>
            <th>Warehouse</th>
            <th>Customer</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ optional($item->product_return)->return_date ?? '' }}</td>
                <td>{{ optional($item->product_return)->reference_no ?? (optional($item->product_return)->order_id ? 'ORD-' . $item->product_return->order_id : '') }}</td>
                <td>{{ optional($item->warehouse)->name ?? '' }}</td>
                <td>{{ optional($item->customer)->name ?? '' }}</td>
                <td>{{ (float) $item->quantity }}</td>
                <td>{{ (float) $item->price }}</td>
                <td>{{ (float) ($item->total_amount ?: ($item->quantity * $item->price)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No Return Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>
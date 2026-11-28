<table>
    <thead>
        <tr>
            <th colspan="7" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Purchase Return Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Return Reference</th>
            <th>Warehouse</th>
            <th>Quantity</th>
            <th>Cost Price</th>
            <th>Total Cost</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ optional($item->purchase_return)->purchase_return_date ?? '' }}</td>
                <td>{{ optional($item->purchase_return)->reference_no ?? '' }}</td>
                <td>{{ optional($item->warehouse)->name ?? '' }}</td>
                <td>{{ (float) $item->quantity }}</td>
                <td>{{ (float) $item->purchase_cost }}</td>
                <td>{{ (float) ($item->total_cost ?: ($item->quantity * $item->purchase_cost)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No Purchase Return Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>
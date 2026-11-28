<table>
    <thead>
        <tr>
            <th colspan="7" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Quantity Adjustment / Damages Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Reference No</th>
            <th>Adjusted By</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ optional($item->quantity_adjustment)->date ?? '' }}</td>
                <td>{{ optional($item->quantity_adjustment)->reference_no ?? '' }}</td>
                <td>{{ optional(optional($item->quantity_adjustment)->user)->name ?? '' }}</td>
                <td>{{ ucfirst($item->type) }}</td>
                <td>{{ $item->type == 'addition' ? '+' : '-' }}{{ (float) $item->quantity }}</td>
                <td>{{ strip_tags(optional($item->quantity_adjustment)->note ?? '') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No Adjustment Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>
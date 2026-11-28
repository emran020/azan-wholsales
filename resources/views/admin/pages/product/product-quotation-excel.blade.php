<table>
    <thead>
        <tr>
            <th colspan="8" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Quotation Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Reference No</th>
            <th>Biller</th>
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
                <td>{{ optional($item->quotation)->quotation_date ?? '' }}</td>
                <td>{{ optional($item->quotation)->reference_no ?? '' }}</td>
                <td>{{ optional(optional($item->quotation)->biller)->name ?? '' }}</td>
                <td>{{ optional(optional($item->quotation)->customer)->name ?? '' }}</td>
                <td>{{ (float) $item->quantity }}</td>
                <td>{{ (float) $item->price }}</td>
                <td>{{ (float) ($item->total_amount ?: ($item->quantity * $item->price)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No Quotation Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>
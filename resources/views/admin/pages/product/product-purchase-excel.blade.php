<table>
    <thead>
        <tr>
            <th colspan="9" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Purchase Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Purchase Reference</th>
            <th>Supplier</th>
            <th>Warehouse</th>
            <th>Quantity</th>
            <th>Previous Cost</th>
            <th>Cost Price</th>
            <th>Total Cost</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->purchase_date ?? optional($item->purchase)->purchase_date ?? '' }}</td>
                <td>
                    @if ($item->purchase)
                        @php
                            $extrastr = strlen($item->purchase->id) < 6 ? substr('000000', 0, floor(6 - strlen($item->purchase->id))) : '';
                        @endphp
                        PRS-{{ date('Ymd', strtotime($item->purchase_date ?? $item->purchase->purchase_date)) . '-' . $extrastr . $item->purchase->id }}
                    @endif
                </td>
                <td>{{ optional(optional($item->purchase)->supplier)->name ?? (optional($item->supplier)->name ?? '') }}</td>
                <td>{{ optional($item->warehouse)->name ?? '' }}</td>
                <td>{{ (float) $item->quantity }}</td>
                <td>{{ (float) ($item->previous_average_cost ?: 0) }}</td>
                <td>{{ (float) $item->purchase_cost }}</td>
                <td>{{ (float) ($item->total_cost ?: ($item->quantity * $item->purchase_cost)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9">No Purchase Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>
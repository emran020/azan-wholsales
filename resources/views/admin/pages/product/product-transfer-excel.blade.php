<table>
    <thead>
        <tr>
            <th colspan="6" style="font-size: 14px; font-weight: bold; text-align: center;">
                Product Transfer Report - {{ $product->name ?? '' }} (SKU: {{ $product->sku ?? '' }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Transfer ID</th>
            <th>Warehouse (From)</th>
            <th>Warehouse (To)</th>
            <th>Quantity</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ optional($item->transfer)->date ?? '' }}</td>
                <td>
                    @if ($item->transfer)
                        @php
                            $extrastr = strlen($item->transfer->id) < 6 ? substr('000000', 0, floor(6 - strlen($item->transfer->id))) : '';
                        @endphp
                        TRF-{{ date('Ymd', strtotime($item->transfer->date)) . '-' . $extrastr . $item->transfer->id }}
                    @endif
                </td>
                <td>{{ optional(optional($item->transfer)->warehouse)->name ?? '' }}</td>
                <td>{{ optional(optional($item->transfer)->toWarehouse)->name ?? '' }}</td>
                <td>{{ (float) $item->unit_quantity }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No Transfer Records Found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<table>
    <thead>
        <tr>
            <th colspan="11" style="font-size: 14px; font-weight: bold; text-align: center;">
                Stock History Report - {{ $product->name }} (SKU: {{ $product->sku }})
            </th>
        </tr>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Reference ID</th>
            <th>Reference Type</th>
            <th>Action</th>
            <th>Customer / Supplier</th>
            <th>Biller</th>
            <th>Old Quantity</th>
            <th>Change Quantity</th>
            <th>Current Quantity</th>
            <th>Warehouse</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($histories as $index => $history)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $history->created_at ? $history->created_at->format('Y-m-d H:i') : '' }}</td>
                <td>{{ $history->reference_id }}</td>
                <td>{{ ucfirst($history->reference_type) }}</td>
                <td>{{ $history->action == 'store' ? 'Create' : ucfirst($history->action) }}</td>
                <td>
                    @if ($history->reference_type != 'purchase' && $history->reference_type != 'transfer' && !$history->purchase && $history->reference_type != 'adjustment')
                        {{ optional(optional($history->sale)->customer)->name ?? '' }}
                    @elseif($history->purchase && $history->purchase->supplier)
                        {{ $history->purchase->supplier->name ?? '' }}
                    @endif
                </td>
                <td>{{ $history->biller->name ?? '' }}</td>
                <td>{{ (float) $history->old_quantity }}</td>
                <td>
                    @php
                        $qtyDiff = $history->current_quantity - $history->old_quantity;
                    @endphp
                    @if ($qtyDiff > 0)+{{ (float) $history->change_quantity }}@elseif($qtyDiff < 0)-{{ (float) $history->change_quantity }}@else{{ (float) $history->change_quantity }}@endif
                </td>
                <td>{{ (float) $history->current_quantity }}</td>
                <td>{{ $history->warehouse->name ?? '' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="11">No Data Found</td>
            </tr>
        @endforelse
    </tbody>
</table>


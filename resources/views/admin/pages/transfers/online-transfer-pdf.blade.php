<!DOCTYPE html>
<html>
<head>
    <title>Online Transfer List</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .footer { margin-top: 20px; font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Online Transfer List</h2>
        <p>Report Period: {{ $start_date ?: 'N/A' }} to {{ $end_date ?: 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Transfer ID</th>
                <th>Reference No</th>
                <th>Product SKU</th>
                <th>Product Name</th>
                <th>From Warehouse</th>
                <th>To Warehouse</th>
                <th>Quantity</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($transfers as $transfer)
                @php
                    $firstItem = $transfer->transfer_items->first();
                    $product = $firstItem ? $firstItem->product : null;
                    $totalQty = $transfer->transfer_items->sum('unit_quantity');
                    $grandTotal += $totalQty;

                    $extrastr = $transfer->id;
                    if (strlen($transfer->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($transfer->id)));
                    }
                    $formattedId = 'TRF-' . $transfer->created_at->format('Ymd') . '-' . $extrastr . $transfer->id;

                    $status = 'Pending';
                    if ($transfer->online_transfer == 2) $status = 'Forward To Online';
                    elseif ($transfer->online_transfer == 3) $status = 'Received';
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transfer->created_at->format('Y-m-d h:i:s A') }}</td>
                    <td>{{ $formattedId }}</td>
                    <td>{{ $transfer->reference_no }}</td>
                    <td>{{ $product->sku ?? '' }}</td>
                    <td>{{ $product->name ?? '' }}</td>
                    <td>{{ $transfer->fromWarehouse->name ?? '' }}</td>
                    <td>{{ $transfer->toWarehouse->name ?? '' }}</td>
                    <td class="text-right">{{ $totalQty }}</td>
                    <td>{{ $status }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" class="text-right">Total =</td>
                <td class="text-right">{{ $grandTotal }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
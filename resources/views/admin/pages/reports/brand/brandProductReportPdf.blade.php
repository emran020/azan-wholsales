<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Products Wise Brand Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Product Name</th>
                <th>Brand Name</th>
                <th>Purchase Quantity</th>
                @if (!empty($showTransferColumn))
                    <th>Transfer In</th>
                    <th>Transfer Out</th>
                @endif
                <th>Sold Quantity</th>
                <th>Combo Sale</th>
                <th>Adj. Add Qty</th>
                <th>Adj. Sub Qty</th>
                <th>Remaining Quantity</th>
            </tr>
        </thead>
        @php
            $totalPurchaseQty = 0;
            $totalTransferInQty = 0;
            $totalTransferOutQty = 0;
            $totalSoldQty = 0;
            $totalComboSoldQty = 0;
            $totalAdjAddQty = 0;
            $totalAdjSubQty = 0;
            $totalRemainingQty = 0;
            $countedProductIds = [];
        @endphp
        <tbody>
            @foreach ($products as $item)
                @php
                    $purchaseQty = (float) ($item->purchase_qty ?? 0);
                    $transferInQty = (float) ($item->transfer_in_qty ?? 0);
                    $transferOutQty = (float) ($item->transfer_out_qty ?? 0);
                    $soldQty = (float) ($item->sold_qty ?? 0);
                    $comboSoldQty = (float) ($item->combo_sold_qty ?? 0);
                    $adjAddQty = (float) ($item->adj_add_qty ?? 0);
                    $adjSubQty = (float) ($item->adj_sub_qty ?? 0);
                    $remainingQty = (float) ($item->remaining_qty ?? 0);

                    if (!in_array($item->id, $countedProductIds, true)) {
                        $totalPurchaseQty += $purchaseQty;
                        $countedProductIds[] = $item->id;
                    }
                    $totalTransferInQty += $transferInQty;
                    $totalTransferOutQty += $transferOutQty;
                    $totalSoldQty += $soldQty;
                    $totalComboSoldQty += $comboSoldQty;
                    $totalAdjAddQty += $adjAddQty;
                    $totalAdjSubQty += $adjSubQty;
                    $totalRemainingQty += $remainingQty;
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        {{ $item->product_name }}
                        @if (!empty($item->warehouse_name))
                            ({{ ucfirst($item->warehouse_name) }})
                        @endif
                    </td>
                    <td>{{ $item->brand_name }}</td>
                    <td class="text-right">{{ (int) $purchaseQty == $purchaseQty ? (int) $purchaseQty : number_format($purchaseQty, 2) }}</td>
                    @if (!empty($showTransferColumn))
                        <td class="text-right">{{ (int) $transferInQty == $transferInQty ? (int) $transferInQty : number_format($transferInQty, 2) }}</td>
                        <td class="text-right">{{ (int) $transferOutQty == $transferOutQty ? (int) $transferOutQty : number_format($transferOutQty, 2) }}</td>
                    @endif
                    <td class="text-right">{{ (int) $soldQty == $soldQty ? (int) $soldQty : number_format($soldQty, 2) }}</td>
                    <td class="text-right">{{ (int) $comboSoldQty == $comboSoldQty ? (int) $comboSoldQty : number_format($comboSoldQty, 2) }}</td>
                    <td class="text-right">{{ (int) $adjAddQty == $adjAddQty ? (int) $adjAddQty : number_format($adjAddQty, 2) }}</td>
                    <td class="text-right">{{ (int) $adjSubQty == $adjSubQty ? (int) $adjSubQty : number_format($adjSubQty, 2) }}</td>
                    <td class="text-right">{{ (int) $remainingQty == $remainingQty ? (int) $remainingQty : number_format($remainingQty, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total</th>
                <th class="text-right">{{ (int) $totalPurchaseQty == $totalPurchaseQty ? (int) $totalPurchaseQty : number_format($totalPurchaseQty, 2) }}</th>
                @if (!empty($showTransferColumn))
                    <th class="text-right">{{ (int) $totalTransferInQty == $totalTransferInQty ? (int) $totalTransferInQty : number_format($totalTransferInQty, 2) }}</th>
                    <th class="text-right">{{ (int) $totalTransferOutQty == $totalTransferOutQty ? (int) $totalTransferOutQty : number_format($totalTransferOutQty, 2) }}</th>
                @endif
                <th class="text-right">{{ (int) $totalSoldQty == $totalSoldQty ? (int) $totalSoldQty : number_format($totalSoldQty, 2) }}</th>
                <th class="text-right">{{ (int) $totalComboSoldQty == $totalComboSoldQty ? (int) $totalComboSoldQty : number_format($totalComboSoldQty, 2) }}</th>
                <th class="text-right">{{ (int) $totalAdjAddQty == $totalAdjAddQty ? (int) $totalAdjAddQty : number_format($totalAdjAddQty, 2) }}</th>
                <th class="text-right">{{ (int) $totalAdjSubQty == $totalAdjSubQty ? (int) $totalAdjSubQty : number_format($totalAdjSubQty, 2) }}</th>
                <th class="text-right">{{ (int) $totalRemainingQty == $totalRemainingQty ? (int) $totalRemainingQty : number_format($totalRemainingQty, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

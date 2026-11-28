<h2 class="text-center">Purchase Report</h2>
<table class="table table-bordered table-hover table-striped reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Purchase ID</th>
            <th>Date</th>
            <th>Warehouse</th>
            <th>Purchased By</th>
            <th>Purchased To</th>
            <th>Payment Type</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php
            $quantity = 0;
            $total_amount = 0;
        @endphp
        @forelse ($data as $item)
            <tr>
                <td class="text-center" onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                    data-target="#modalDetails">{{ $loop->iteration }}</td>
                <td class="text-center" onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                    data-target="#modalDetails">
                    @php
                        $extrastr = $item->id;
                        if (strlen($item->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                    } @endphp
                    PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id }}
                </td>
                <td class="text-center" onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                    data-target="#modalDetails">{{ $item->purchase_date }}
                </td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td onClick="purchaseDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                    {{ $item->user ? ucfirst($item->user->name) : '' }}
                </td>
                <td onClick="purchaseDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                    {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                </td>
                <td class="text-center" onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                    data-target="#modalDetails">
                    @if ($item->payment_status == 2)
                        <span class="label label-warning">{{ 'Partial' }}</span>
                    @elseif($item->payment_status == 0)
                        <span class="label label-danger">{{ 'Due' }}</span>
                    @elseif($item->payment_status == 1)
                        <span class="label label-success">{{ 'Paid' }}</span>
                    @endif
                </td>
                <td class="text-right" onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                    data-target="#modalDetails">
                    {{ $item->total_qty }}
                    @php
                        $quantity += $item->total_qty;
                    @endphp
                </td>

                <td class="text-right" onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                    data-target="#modalDetails">
                    {{ number_format($item->total_amount, 2) }}
                    @php
                        $total_amount += $item->total_amount;
                    @endphp
                </td>
            </tr>
        @empty
            <tr>
                <th class="text-center" colspan="13">Data Not Found</th>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7">TOTAL</th>
            <th class="text-right">{{ $quantity }}</th>
            <th class="text-right">{{ number_format($total_amount, 2) }}</th>
        </tr>
    </tfoot>
</table>

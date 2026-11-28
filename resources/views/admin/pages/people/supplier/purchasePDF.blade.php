<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Supplier Purchase Report </h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Purchase ID</th>
                <th>Biller</th>
                <th>Quantity</th>
                <th>Grand Total</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_purchase_qty = 0;
                $total_purchase_amount = 0;
                $total_purchase_paid = 0;
                $total_purchase_due = 0;
            @endphp
            @forelse ($data['purchase'] as $item)
                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->purchase_date }}</td>
                    <td class="text-center">
                        @php
                            $prsId = '';
                            if ($item->id) {
                                $extrastr = $item->id;
                                if (strlen($item->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                }
                                $prsId = 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id;
                            }
                        @endphp
                        {{ $prsId }}
                    </td>
                    <td>
                        {{ $item->user ? $item->user->name : '' }}</td>
                    <td class="text-right">
                        @php
                            $total_purchase_qty += $item->total_qty;
                        @endphp
                        {{ $item->total_qty }}</td>
                    <td class="text-right">
                        @php
                            $total_purchase_amount += $item->total_amount;
                        @endphp
                        {{ $item->total_amount }}</td>
                    <td class="text-right">
                        @php
                            $total_purchase_paid += $item->paid;
                        @endphp
                        {{ $item->paid }}</td>
                    <td class="text-right">
                        @php
                            $total_purchase_due += $item->due;
                        @endphp
                        {{ $item->due }}</td>
                    <td>
                        <div class="text-center">

                            @if ($item->payment_status == 1)
                                <span>{{ 'Paid' }}</span>
                            @elseif($item->payment_status == 2)
                                <span>{{ 'Partial' }}</span>
                            @else
                                <span>{{ 'Due' }}</span>
                            @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center" colspan="9">No Data Found</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">Total :</th>
                <th class="text-right">{{ number_format($total_purchase_qty, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($total_purchase_amount, 2) }}</th>
                <th class="text-right">
                    {{ number_format($total_purchase_paid, 2) }}
                </th>
                <th class="text-right">{{ number_format($total_purchase_due, 2) }}
                </th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>

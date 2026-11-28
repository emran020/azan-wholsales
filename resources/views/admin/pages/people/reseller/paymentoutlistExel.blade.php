<h2> Reseller Paymentout Report </h2>
<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Invoice No</th>
            <th>Payment By</th>
            <th>Payment Info</th>
            <th>Amount</th>
            <th>Payment Status</th>
            <th>Adjusted</th>
        </tr>
    </thead>
    @php

        $total = 0;

    @endphp

    <tbody>
        @foreach ($data as $item)
            @php
                $hasAdjusted = $item->payments->contains('order.adjusted_at', '!=', null);
            @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item->date }}</td>
                <td class="text-center">{{ $item->payment_number }} </td>

                <td class="text-center"> {{ $item->payment_by }} </td>

                <td>
                    @php
                        $formattedPaymentInfo = str_replace('<br>', ",\n", $item->payment_info);
                    @endphp
                    <p >{!! nl2br(e($formattedPaymentInfo)) !!}</p>
                </td>
                <td class="text-center">
                    <strong>{{ $item->amount }}</strong>
                </td>

                <td class="text-center">
                    <div>

                        @if ($item->status == 2)
                            <span>
                                {{ 'Partial' }}</span>
                        @elseif($item->status == 0)
                            <span>
                                {{ 'Due' }}</span>
                        @elseif($item->status == 1)
                            <span>
                                {{ 'Paid' }}</span>
                        @endif

                    </div>
                </td>

                <td class="text-center">
                    <div>
                        @if ($hasAdjusted)
                            <span>Adjusted</span>
                        @else
                            <span>—</span>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5">Total :</th>

            <th>
                <div>{{ number_format($total, 2) }}</div>
            </th>

            <th></th>
            <th></th>
        </tr>
    </tfoot>
</table>

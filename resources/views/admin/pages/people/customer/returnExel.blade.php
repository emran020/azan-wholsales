
<table>
    <thead>
        <tr>
            <td colspan="7">
                <b>Customer Return Report 
                    @if($start_date && $end_date)
                        {{ $start_date }} - {{ $end_date }}
                    @else
                        {{ $start_date }}
                    @endif
                </b>
            </td>
        </tr>
        <tr>
            <th colspan="2">Name : </th>
            <td>{{ $customer->name }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $customer->phone }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $customer->email }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $customer->customer_address->address }}</td>
        </tr>
    </thead>
</table>

<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Order ID</th>
            <th>Warehouse</th>
            <th>Note</th>
            <th>Reason for cancellation</th>
            <th>Quantity</th>
            <th>Amount</th>
        </tr>
    </thead>
    @php
        $total_return_qty = 0;
        $total_return_amnt = 0;
    @endphp

    <tbody>
        @forelse ($data['return'] as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->return_date }}</td>
                <td>
                    @php
                        $ordId = $item->order 
                            ? 'ORD-' . date('Ymd', strtotime($item->order->order_date)) . '-' . sprintf('%06d', $item->order->id)
                            : 'ORDWOID-' . date('Ymd', strtotime($item->return_date)) . '-' . sprintf('%06d', $item->id);
                    @endphp
                    {{ $ordId }}
                </td>
                <td>{{ $item->warehouse?->name ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>{!! $item->return_note !!}</td>
                <td>{!! $item->reson_for_cancellation !!}</td>
                <td>
                    @php
                        $total_return_qty += $item->total_qty;
                    @endphp
                    <strong>{{ $item->total_qty }}</strong>
                </td>
                <td>
                    @php
                        $total_return_amnt += $item->total_amount;
                    @endphp
                    <strong>{{ number_format($item->total_amount, 2) }}</strong>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No data available in table</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6" style="text-align: right;">Total :</th>
            <th>{{ $total_return_qty }}</th>
            <th>{{ number_format($total_return_amnt, 2) }}</th>
        </tr>
    </tfoot>
</table>
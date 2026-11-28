<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Reference No</th>
                <th>Customer</th>
                <th>Collection Amount</th>
                <th>Delivery Charge</th>
                <th>RedX Delivery Charge</th>
            </tr>
        </thead>
        <tbody>
            @forelse($settlement->items as $item)
                @php
                    $order = $item->product_order;
                @endphp
                <tr>
                    <td>
                        @if($order)
                            @php
                                $extrastr = $order->id;
                                if (strlen($order->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($order->id)));
                                } else {
                                    $extrastr = substr('0000000', 0, floor(7 - strlen($order->id)));
                                }
                            @endphp
                            ORD-{{ date('Ymd', strtotime($order->order_date)) . '-' . $extrastr . $order->id }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $order ? $order->reference_no : 'N/A' }}</td>
                    <td>
                        @if($order)
                            {{ ucfirst($order->name) }} <br>
                            {{ $order->phone }} <br>
                            @if ($order->email)
                                {{ $order->email }},<br>
                            @endif
                            <p>
                                @if ($order->address)
                                    {{ $order->address }},
                                @endif
                                @if ($order->area)
                                    {{ $order->area->name }},
                                @endif
                                @if ($order->district)
                                    {{ $order->district->district_name }}
                                @endif
                            </p>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ number_format($item->amount, 2) }}</td>
                    <td>{{ number_format($item->delivery_charge, 2) }}</td>
                    <td>{{ number_format($item->redx_delivery_charge, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No items found.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Grand Total:</th>
                <th>{{ number_format($settlement->items->sum('amount'), 2) }}</th>
                <th>{{ number_format($settlement->items->sum('delivery_charge'), 2) }}</th>
                <th>{{ number_format($settlement->items->sum('redx_delivery_charge'), 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

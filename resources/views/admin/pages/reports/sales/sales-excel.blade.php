<!--link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet"-->

<div class="mr">
    @if($type == 'header')
        <tr>
            <th colspan="15"><h2 class="text-center">Sales Report List</h2></th>
        </tr>
    @endif
    <table class="table" border="1" style="border-collapse: collapse;">
        @if($type == 'header')
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Warehouse</th>
                    <th>Sold By</th>
                    <th>Sold To</th>
                    <th>Payment</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Shipping</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>Traffic Source</th>
                </tr>
            </thead>
        @elseif($type == 'rows')
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            @php
                                $extrastr = $item->id;
                                if (strlen($item->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                } else {
                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                }
                            @endphp
                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                        </td>
                        <td class="text-center">{{ $item->order_date }}</td>
                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                        <td>{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                        <td>{{ $item->customer ? ucfirst($item->customer->name) : '' }}</td>
                        <td class="text-center">
                            {{ $item->due > 0 ? 'Due' : 'Paid' }}
                        </td>
                        <td class="text-right">
                            {{ $item->total_qty }}
                        </td>
                        <td class="text-right">
                            @if($item->order_status==0)
                                0.00
                            @else
                                {{ number_format($item->sub_total, 2) }}
                            @endif
                        </td>
                        <td class="text-right">
                            {{ number_format($item->order_discount, 2) }}
                        </td>
                        <td class="text-right">
                            {{ number_format($item->shipping_charge, 2) }}
                        </td>
                        <td class="text-right">
                            {{ number_format(($item->grand_total - $item->shipping_charge), 2) }}
                        </td>
                        <td class="text-right">
                            {{ number_format($item->paid, 2) }}
                        </td>
                        <td class="text-right">
                            @if($item->order_status==0)
                                {{ number_format($item->due, 2) }}
                            @else
                                {{ number_format($item->grand_total - $item->paid, 2) }}
                            @endif
                        </td>
                        <td class="text-center">
                            {{ $item->pos == 1 ? 'POS Sales' : 'Web Sales' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="15">Sorry! No data found.</td>
                    </tr>
                @endforelse
            </tbody>
        @elseif($type == 'footer')
            <tfoot>
                <tr>
                    <td colspan="15"></td>
                </tr>
                <tr>
                    <td colspan="15"></td>
                </tr>
                <tr>
                    <th colspan="7"></th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Subtotal</th>
                    <th class="text-center">Discount</th>
                    <th class="text-center">Shipping</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Paid</th>
                    <th class="text-center">Due</th>
                    <th class="text-center">Advance</th>
                </tr>
                <tr>
                    <th colspan="7"></th>
                    <th class="text-right">{{ $totals['quantity'] }}</th>
                    <th class="text-right">{{ number_format($totals['sub_total'], 2) }}</th>
                    <th class="text-right">{{ number_format($totals['discount'], 2) }}</th>
                    <th class="text-right">{{ number_format($totals['total_shipping_charge'], 2) }}</th>
                    <th class="text-right">{{ number_format($totals['grand_total'], 2) }}</th>
                    <th class="text-right">{{ number_format($totals['paid'] ?? 0, 2) }}</th>
                    <th class="text-right">{{ number_format($totals['due'], 2) }}</th>
                    <th class="text-right">{{ number_format($totals['advance'] ?? 0, 2) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
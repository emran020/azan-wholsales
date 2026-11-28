<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Sales Report by Item</h2><br>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Order ID</th>
                <th>Product Name</th>
                <th>Customer</th>
                <th>Warehouse</th>
                <th>Status</th>
                <th>Unit Price</th>
                <th>Sale Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $quantity = null;
                $unit_price = null;
                $sale_price = null;
                $total_amount = null;
            @endphp
            @forelse ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>
                        @php
                            $extrastr = $item->order->id;
                            if (strlen($item->order->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                            }else{
                                $extrastr = substr('0000000', 0, floor(7 - strlen($item->order->id)));
                            }
                        @endphp
                        ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
                    </td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->order->name }}</td>
                    <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>

                    <td class="text-center">
                        @if ($item->status == 0)
                            <span>{{ 'Returned' }}</span>
                        @elseif ($item->status == 2)
                            <span>{{ 'Partial-Returned' }}</span>
                        @else
                            @if ($item->order->order_status == 0)
                                <span>{{ 'Canceled' }}</span>
                            @elseif ($item->order->order_status == 1)
                                <span>{{ 'Pending' }}</span>
                            @elseif ($item->order->order_status == 2)
                                <span>{{ 'Confirm' }}</span>
                            @elseif ($item->order->order_status == 3)
                                <span>{{ 'Hold' }}</span>
                            @elseif ($item->order->order_status == 4)
                                <span>{{ 'Shipped' }}</span>
                            @elseif ($item->order->order_status == 5)
                                <span>{{ 'Delivered' }}</span>
                            @elseif ($item->order->order_status == 6)
                                <span>{{ 'Partial-Delivered' }}</span>
                            @endif
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $item->unit_price }}
                        @php
                            $unit_price += $item->unit_price;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item->price }}
                        @php
                            $sale_price += $item->price;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item->quantity }}
                        @php
                            $quantity += $item->quantity;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ number_format($item->total_amount, 2) }}
                        @php
                            $total_amount += $item->total_amount;
                        @endphp
                    </td>
                </tr>
            @empty
                <tr>
                    <th class="text-center" colspan="11">Data Not Found</th>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="9">TOTAL</th>
                <th class="text-right">{{ $quantity }}</th>
                <th class="text-right">{{ number_format($total_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

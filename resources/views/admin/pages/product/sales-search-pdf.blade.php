<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Sales Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Sale Date</th>
                <th>Order Id</th>
                <th>Warehouse</th>
                <th>Quantity</th>
                <th>Cost Price</th>
                <th>Unit Price</th>
                <th>Discount</th>
                <th>Total Cost Price</th>
                <th>Total Sale Price</th>
            </tr>
        </thead>
        <tbody>
            @php
                $quantity = null;
                $cost_price = null;
                $unit_price = null;
                $discount = null;
                $grand_total_cost = null;
                $grand_total_sale = null;
            @endphp
            @foreach ($data['order_item'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->created_at }}</td>
                    <td class="text-center">
                        @if ($item->product_order_id)
                            @php
                                $extrastr = $item->product_order_id;
                                if (strlen($item->product_order_id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->product_order_id)));
                                }else{
                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->product_order_id)));
                                }
                            @endphp
                            ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->product_order_id }}
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($item->order)
                            {{ $item->order->warehouse ? ucfirst($item->order->warehouse->name) : '' }}
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $item->quantity }}
                        @php
                            $quantity += $item->quantity;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item->cost_price }}
                        @php
                            $cost_price += $item->cost_price;
                        @endphp
                    </td>

                    <td class="text-right">
                        {{ $item->unit_price }}
                        @php
                            $unit_price += $item->unit_price;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item->total_discount }}
                        @php
                            $discount += $item->total_discount;
                        @endphp
                    </td>
                    <td class="text-right">
                        @php
                            $total_cost_price = $item->quantity * $item->cost_price;
                            $grand_total_cost += $total_cost_price;
                        @endphp
                        {{ number_format($total_cost_price, 2) }}
                    </td>
                    <td class="text-right">
                        @php
                            $total_sale_price = ($item->unit_price - $item->total_discount) * $item->quantity;
                            $grand_total_sale += $total_sale_price;
                        @endphp
                        {{ number_format($total_sale_price, 2) }}
                    </td>

                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th class="text-center" colspan="4">TOTAL</th>
                <th class="text-right">{{ $quantity }}</th>
                <th class="text-right">{{ number_format($cost_price, 2) }}</th>
                <th class="text-right">{{ number_format($unit_price, 2) }}</th>
                <th class="text-right">{{ number_format($discount, 2) }}</th>
                <th class="text-right">{{ number_format($grand_total_cost, 2) }}</th>
                <th class="text-right">{{ number_format($grand_total_sale, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Sales Report</h2><br>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Order Id</th>
                <th>Date</th>
                <th>Warehouse</th>
                <th>Sold By</th>
                <th>Sold To</th>
                <th>Order Status</th>
                <th>Quantity</th>
                <th>Shipping</th>
                <th>Total Cost</th>
                <th>Total Sale</th>
                @if(auth()->user()->can('sale-profit'))
                    <th>Profit</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php
                $sub_total = null;
                $quantity = null;
                $discounts = null;
                $shipping_charge = null;
                $tax = null;
                $grand_total = null;
                $total_sale_cost = 0;
                $total_profit = 0;
                $total_shipping_charge = 0;
            @endphp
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
                        @if ($item->order_status == 0)
                            <span>{{ 'Canceled' }}</span>
                        @elseif ($item->order_status == 1)
                            <span>{{ 'Pending' }}</span>
                        @elseif ($item->order_status == 2)
                            <span>{{ 'Confirm' }}</span>
                        @elseif ($item->order_status == 3)
                            <span>{{ 'Hold' }}</span>
                        @elseif ($item->order_status == 4)
                            <span>{{ 'Shipped' }}</span>
                        @elseif ($item->order_status == 5)
                            <span>{{ 'Delivered' }}</span>
                        @elseif ($item->order_status == 6)
                            <span>{{ 'Partial-Delivered' }}</span>
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $item->total_qty }}
                        @php
                            $quantity += $item->total_qty;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item->shipping_charge }}
                        @php
                            $total_shipping_charge += $item->shipping_charge;
                        @endphp
                    </td>
                    @php
                        $total_cost = 0;
                    @endphp
                    @if (auth()->user()->can('sale-cost'))
                        <td class="text-right">

                            @foreach ($item->order_items as $sales_item)
                                @php
                                    if ($sales_item->product_type != 3) {
                                        if ($item->total_qty == 0) {
                                            $total_cost = 0;
                                        } else {
                                            $total_cost += $sales_item->quantity * $sales_item->product->cost_price;
                                        }
                                    } else {
                                        foreach ($sales_item?->product?->comboProducts as $item2) {
                                            $price = $item2->product->cost_price;
                                            $total_cost += $price;
                                        }
                                    }

                                @endphp
                            @endforeach
                            @php
                                $total_sale_cost += $total_cost;
                            @endphp

                            {{ $total_cost }}
                        </td>
                    @else
                        <td class="text-right">********</td>
                    @endif

                    <td class="text-right">
                        {{ number_format(($item->grand_total - $item->shipping_charge), 2) }}
                        @php
                            $grand_total += $item->grand_total - $item->shipping_charge;
                        @endphp
                    </td>
                    @if(auth()->user()->can('sale-profit'))
                        <td class="text-right">
                            @php
                                $profit = ($item->grand_total - $item->shipping_charge) - $total_cost;
                                $total_profit += $profit;
                            @endphp
                            {{ $profit }}
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <th class="text-center" colspan="12">Data Not Found</th>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
            <tr>
                <th colspan="7">TOTAL Per Page</th>
                <th class="text-right">{{ $quantity }}</th>
                <th class="text-right">{{ $total_shipping_charge }}</th>
                @if (auth()->user()->can('sale-cost'))
                    <th class="text-right">{{ $total_sale_cost }}</th>
                @else
                    <th class="text-right">********</th>
                @endif
                <th class="text-right">{{ number_format($grand_total, 2) }}</th>
                @if(auth()->user()->can('sale-profit'))
                    <th class="text-right">{{ number_format($total_profit, 2) }}</th>
                @endif
            </tr>
        </tfoot>
    </table>
</div>
<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Products Purchase Report</h2><br>
    <table>
        <thead>
            <tr>
                <th>SL</th>
                <th>Purchase ID</th>
                <th>Product</th>
                <th>Date</th>
                <th>Warehouse</th>
                <!--th>Purchase By</th-->
                <th>Supplier</th>
                <th>Payment</th>
                <th>Cost</th>
                <th>Prs Cost</th>
                <th>Qty</th>
                <th>Rtn Qty</th>
                <th>Recived</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $quantity = 0;
                $total_cost = 0;
                $purchase_cost = 0;
                $cost_price = 0;
                $quantity_received = 0;
                $return_quantity = 0;
            @endphp
            @forelse ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        @if ($item['purchase_date'])
                            @php
                                $extrastr = $item['id'];
                                if (strlen($item['id']) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item['id'])));
                                }
                            @endphp
                            PRS-{{ date('Ymd', strtotime($item['purchase_date'])) . '-' . $extrastr . $item['id'] }}
                        @endif
                    </td>
                    <td>{!! $item['product'] ? '<strong>' . $item['product']['sku'] . '</strong>' . '--' . ucfirst($item['product']['name']) : '' !!}</td>
                    <td>{{ $item['purchase_date'] ? $item['purchase_date'] : '' }}</td>
                    <td>{{ $item['warehouse'] ? ucfirst($item['warehouse']['name']) : '' }}</td>
                    <!--td>
                        {{ $item['user'] ? ucfirst($item['user']['name']) : '' }}
                    </td-->
                    <td>
                        {{ $item['supplier'] ? ucfirst($item['supplier']['name']) : '' }}
                    </td>
                    <td class="text-center">
                        @if ($item['purchase']['payment_status'] == 2)
                            <span class="">{{ 'Partial' }}</span>
                        @elseif($item['purchase']['payment_status'] == 0)
                            <span class="">{{ 'Due' }}</span>
                        @elseif($item['purchase']['payment_status'] == 1)
                            <span class="">{{ 'Paid' }}</span>
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $item['product'] ? $item['product']['cost_price'] : 0 }}
                        @php
                            $cost_price += $item['product'] ? $item['product']['cost_price'] : 0;
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item['purchase_cost'] }}
                        @php
                            $purchase_cost += $item['purchase_cost'];
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item['quantity_received'] }}
                        @php
                            $quantity_received += $item['quantity_received'];
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item['return_quantity'] }}
                        @php
                            $return_quantity += $item['return_quantity'];
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item['quantity'] }}
                        @php
                            $quantity += $item['quantity'];
                        @endphp
                    </td>

                    <td class="text-right">
                        {{ number_format($item['total_cost'], 2) }}
                        @php
                            $total_cost += $item['total_cost'];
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
                <th class="text-right">{{ $cost_price }}</th>
                <th class="text-right">{{ $purchase_cost }}</th>
                <th class="text-right">{{ $quantity_received }}</th>
                <th class="text-right">{{ $return_quantity }}</th>
                <th class="text-right">{{ $quantity }}</th>
                <th class="text-right">{{ number_format($total_cost, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

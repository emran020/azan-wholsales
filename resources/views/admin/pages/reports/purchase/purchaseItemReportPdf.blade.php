<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Purchase Item Report</h2><br>
    <table>
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Purchase ID</th>
                <th>Product</th>
                <th>Supplier</th>
                <th>Warehouse</th>
                <th>Type</th>
                {{-- <th>Quantity</th>
            <th>Return Qty</th> --}}
                <th>Recived Qty</th>
                <th>Purchase Cost</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $quantity_received = 0;
                $return_quantity = 0;
                $quantity = 0;
                $total_cost = 0;
            @endphp
            @foreach ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td class="text-center">{{ $item['purchase'] ? $item['purchase']['purchase_date'] : '' }}</td>
                    <td class="text-center">
                        @if ($item['purchase'])
                            @php
                                $extrastr = $item['purchase']['id'];
                                if (strlen($item['purchase']['id']) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item['purchase']['id'])));
                            } @endphp
                            PRS-{{ date('Ymd', strtotime($item['purchase']['purchase_date'])) . '-' . $extrastr . $item['purchase']['id'] }}
                        @endif
                    </td>
                    <td>{!! $item['product'] ? '<strong>' . $item['product']['sku'] . '</strong> - ' . $item['product']['name'] : '' !!}</td>
                    <td>{{ $item['supplier'] ? ucfirst($item['supplier']['name']) : '' }}</td>
                    <td>{{ $item['warehouse'] ? ucfirst($item['warehouse']['name']) : '' }}</td>
                    <td class="text-center">
                        @if ($item['status'] == 0)
                            <span>{{ 'Return' }}</span>
                        @elseif($item['status'] == 1)
                            <span>{{ 'Pending' }}</span>
                        @elseif($item['status'] == 2)
                            <span>{{ 'Partial' }}</span>
                        @elseif($item['status'] == 3)
                            <span>{{ 'Recived' }}</span>
                        @endif
                    </td>
                    {{-- <td class="text-right">
                    {{ $item->quantity_received }}
                    @php
                        $quantity_received += $item->quantity_received;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->return_quantity }}
                    @php
                        $return_quantity += $item->return_quantity;
                    @endphp
                </td> --}}
                    <td class="text-right">
                        {{ $item['quantity'] }}
                        @php
                            $quantity += $item['quantity'];
                        @endphp
                    </td>
                    <td class="text-right">
                        {{ $item['purchase_cost'] }}
                    </td>
                    <td class="text-right">
                        {{ number_format($item['total_cost'], 2) }}
                        @php
                            $total_cost += $item['total_cost'];
                        @endphp
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">TOTAL</th>
                <th></th>
                <th></th>
                <th class="text-right">{{ $quantity }}</th>
                <th></th>
                <th class="text-right">{{ number_format($total_cost, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

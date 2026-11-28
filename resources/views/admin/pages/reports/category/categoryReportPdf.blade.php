<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Category Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Category</th>
                <th>Purchased</th>
                <th>Sold</th>
                <th>Purchased Amount</th>
                <th>Sold Amount</th>
                <th>Profit and/or Loss</th>
            </tr>
        </thead>
        @php
            $total_sold_qty = 0;
            $total_sold_amount = 0;
            $total_purchased_qty = 0;
            $total_purchased_amount = 0;
        @endphp
        <tbody>
            @foreach ($data as $item)
                @if (isset($item['products']))
                    @forelse ($item['products'] as $product)
                        @if ($product['prs_item'])
                            <tr>
                                <td class="">{{ $item['name'] }}</td>
                                <td class="text-right">
                                    @php
                                        $purchased_qty = $product['prs_item'] ? $product['prs_item']['total_purchased'] : 0;
                                        $total_purchased_qty += $purchased_qty;
                                    @endphp
                                    {{ $purchased_qty }}
                                </td>
                                <td class="text-right">
                                    @php
                                        $sold_qty = $product['ord_item'] ? $product['ord_item']['total_sold'] : 0;
                                        $total_sold_qty += $sold_qty;
                                    @endphp
                                    {{ $sold_qty }}
                                </td>
                                <td class="text-right">
                                    @php
                                        $purchased_amount = $product['prs_item'] ? $product['prs_item']['total_purchased_amount'] : 0;
                                        $total_purchased_amount += $purchased_amount;
                                    @endphp
                                    {{ $purchased_amount }}
                                </td>
                                <td class="text-right">
                                    @php
                                        $sold_amount = $product['ord_item'] ? $product['ord_item']['total_sold_amount'] : 0;
                                        $total_sold_amount += $sold_amount;
                                    @endphp
                                    {{ $sold_amount }}
                                </td>
                                <td class="text-right">
                                    {{ number_format($sold_amount - $purchased_amount, 2) }}
                                </td>
                            </tr>
                        @endif
                    @empty
                    @endforelse
                @endif
            @endforeach

        </tbody>
        <tfoot>
            {{-- <tr>
            <th class="text-right"></th>
            <th class="text-right">
                {{ $total_purchased_qty }}
            </th>
            <th class="text-right">
                {{ $total_sold_qty }}
            </th>
            <th class="text-right">
                {{ number_format($total_purchased_amount, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($total_sold_amount, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($total_sold_amount - $total_purchased_amount, 2) }}
            </th>
        </tr> --}}
        </tfoot>
    </table>
</div>

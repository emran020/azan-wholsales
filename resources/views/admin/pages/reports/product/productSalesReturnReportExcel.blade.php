<h2 class="text-center">Product Report</h2>
<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Product Name</th>
            <th>Purchased</th>
            <th>Sold</th>
            <th>Profit and/or loss</th>
            <th>Stock(QTY) Amt</th>
        </tr>
    </thead>
    @php
        $total_purchases = 0;
        $total_purchase_amount = 0;
        $total_sales = 0;
        $total_sold_amount = 0;
        $p_or_l = 0;
        $totoal_stk_amount = 0;
        $total_stk_quantity = 0;
        $total_sold_qty = 0;
    @endphp
    <tbody>
        @foreach ($data as $item)
            @if (isset($item->prs_item->total_purchase))
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->sku }} {{ $item->name }}</td>
                    <td class="text-right">
                        @php
                            $total_purchases += $item->prs_item ? $item->prs_item->total_purchase : 0;
                        @endphp
                        ({{ $item->prs_item ? $item->prs_item->total_purchase : 0 }})
                        <strong>
                            @php
                                $total_purchase = $item->prs_item ? $item->prs_item->total_purchase_amount : 0;
                                $total_purchase_amount += $total_purchase;
                            @endphp
                            {{ $total_purchase }}
                        </strong>
                    </td>
                    <td class="text-right">
                        @php
                            $total_sold_qty = $item->ord_item ? $item->ord_item->total_sold_quantity : 0;
                            $total_sales += $total_sold_qty;
                        @endphp
                        ({{ $total_sold_qty }})
                        <strong>
                            @php
                                $total_sold = $item->ord_item ? $item->ord_item->total_sold_amount : 0;
                                $total_sold_amount += $total_sold;
                            @endphp
                            {{ $total_sold }}
                        </strong>
                    </td>
                    <td class="text-right">
                        <strong>
                            @php
                                $profit_or_loss = $total_purchase - $total_sold;
                                $p_or_l += $total_purchase - $total_sold;
                            @endphp
                            {{ $profit_or_loss }}
                        </strong>
                    </td>
                    <td class="text-right">
                        @php
                            $stk_quantity = $item->productPrice ? $item->productPrice->total_product_quantity : 0;
                            $total_stk_quantity += $stk_quantity;
                        @endphp
                        <strong>
                            @php
                                $stk_amount = $item->productPrice ? $item->productPrice->total_prooduct_price : 0;
                                $totoal_stk_amount += $stk_amount;
                            @endphp
                            ({{ $stk_quantity }}) {{ $stk_amount }}
                        </strong>

                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th class="text-right"></th>
            <th class="text-right"></th>
            <th class="text-right">({{ $total_purchases }})
                <strong>{{ $total_purchase_amount }}</strong>
            </th>
            <th class="text-right">({{ $total_sales }})
                <strong>{{ $total_sold_amount }}</strong>
            </th>
            <th class="text-right">{{ $p_or_l }}</th>
            <th class="text-right">({{ $total_stk_quantity }}) {{ $totoal_stk_amount }}</th>
        </tr>
    </tfoot>
</table>

<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Report</h2>

    <div style="margin-bottom:10px; font-size:12px;">
        <strong>Filters:</strong>
        Brand: {{ $filters['brand'] }} |
        Category: {{ $filters['category'] }} |
        Warehouse: {{ $filters['warehouse'] }} |
        Start Date: {{ $filters['start_date'] ?: 'N/A' }} |
        End Date: {{ $filters['end_date'] ?: 'N/A' }}
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Product Name</th>
                <th>Avg.Cost</th>
                <th>Last Purchase</th>
                <th>Purchased</th>
                <th>Sold</th>
                <th>Adj.Qty Add</th>
                <th>Adj.Qty Subs</th>
                <th>Adj.Qty Net</th>
                <th>Profit/loss</th>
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
            $total_adjustment = 0;
        @endphp
        <tbody>
            @foreach ($data as $item)
                @if (isset($item->prs_item->total_purchase) || isset($item->ord_item->total_sold) || isset($item->combo_ord_item->total_sold))
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->sku }}--{{ $item->name }}</td>
                        <td>{{ $item->cost_price }}</td>
                        <td>{{ $item->purchase_item()->latest('id')->value('purchase_cost') ?? 'N/A' }}</td>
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
                                $total_sold_qty = ($item->ord_item ? $item->ord_item->total_sold_quantity : 0) + ($item->combo_ord_item ? $item->combo_ord_item->total_sold : 0);
                                $total_sales += $total_sold_qty;
                            @endphp
                            ({{ $total_sold_qty }})
                            <strong>
                                @php
                                    $total_sold = ($item->ord_item ? $item->ord_item->total_sold_amount : 0) + ($item->combo_ord_item ? $item->combo_ord_item->total_sold_amount : 0);
                                    $total_sold_amount += $total_sold;
                                @endphp
                                {{ $total_sold }}
                            </strong>
                        </td>
                        @php
                            $quantityAdjustmentQuery = App\Models\QuantityAdjustmentItem::query();
                            if (request()->warehouse_id) {
                                $quantityAdjustmentQuery->where('warehouse_id', request()->warehouse_id);
                            }
                            $adjustments = (clone $quantityAdjustmentQuery)
                                ->where('product_id', $item->id)
                                ->select('type', DB::raw('SUM(quantity) as total_quantity'))
                                ->groupBy('type')
                                ->get();
                            $addition = $adjustments->where('type', 'addition')->first()->total_quantity ?? 0;
                            $subtraction = $adjustments->where('type', 'subtraction')->first()->total_quantity ?? 0;
                            $net_quantity = $addition - $subtraction;
                        @endphp
                        <td class="text-right">{{ $addition }}</td>
                        <td class="text-right">{{ $subtraction }}</td>
                        <td class="text-right">{{ $net_quantity }}</td>
                        <td class="text-right">
                            <strong>
                                @php
                                    $total_cost_price = $item->cost_price * (($item->ord_item ? $item->ord_item->total_sold : 0) + ($item->combo_ord_item ? $item->combo_ord_item->total_sold : 0));
                                    if ($total_sold > 0) {
                                        $profit_or_loss = $total_sold - $total_cost_price;
                                    } else {
                                        $profit_or_loss = 0;
                                    }
                                    $p_or_l += $profit_or_loss;
                                @endphp
                                {{ $profit_or_loss }}
                            </strong>
                        </td>
                        <td class="text-right">
                            @php
                                $stk_quantity = $item->productPrice ? $item->productPrice->total_product_quantity : 0;
                                $total_stk_quantity += $stk_quantity;
                                $stk_amount = $stk_quantity * ($item->cost_price ?? 0);
                                $totoal_stk_amount += $stk_amount;
                            @endphp
                            <strong>({{ $stk_quantity }}) {{ $stk_amount }}</strong>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th class="text-right"></th>
                <th class="text-right"></th>
                <th class="text-right"></th>
                <th class="text-right"></th>
                <th class="text-right">({{ $total_purchases }})
                    <strong>{{ $total_purchase_amount }}</strong>
                </th>
                <th class="text-right">({{ $total_sales }})
                    <strong>{{ $total_sold_amount }}</strong>
                </th>
                <th class="text-right">{{ $total_adjustment }}</th>
                <th class="text-right"></th>
                <th class="text-right"></th>
                <th class="text-right">{{ $p_or_l }}</th>
                <th class="text-right">({{ $total_stk_quantity }}) {{ $totoal_stk_amount }}</th>
            </tr>
        </tfoot>
    </table>
</div>

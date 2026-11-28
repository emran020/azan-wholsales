<table id="example" class="table table-striped table-bordered table-condensed table-hover reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Product SKU</th>
            <th>Product Name</th>
            <th>Brand</th>
            <th>Color</th>
            <th>Size</th>
            @if (!request()->group_by)
                <th>Warehouse</th>
            @endif
            <th>Sale Price</th>
            <th>Average Sale Price</th>
            <th>Last Sale Price</th>
            <th>Cost Price</th>
            <th>Last Purchase</th>
            <th>Wholesale Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
    </thead>
    @php
        $total_quantity = 0;
        $total_price = 0;
    @endphp
    <tbody>
        @foreach ($data as $item)
            @php
                if (request()->group_by) {
                    $display_price = $item->wholesale_price ?? 0;
                } else {
                    $display_price = $item->price;
                    if (request()->sub_warehouse_id == 1) {
                        if (!empty($item->offer_start_date) && !empty($item->offer_end_date) && date('Y-m-d') >= date('Y-m-d', strtotime($item->offer_start_date)) && date('Y-m-d') <= date('Y-m-d', strtotime($item->offer_end_date))) {
                            $display_price = $item->offer_price;
                        }
                    } elseif (request()->sub_warehouse_id == 2) {
                        $display_price = $item->price_2;
                        if (!empty($item->offer_start_date_2) && !empty($item->offer_end_date_2) && date('Y-m-d') >= date('Y-m-d', strtotime($item->offer_start_date_2)) && date('Y-m-d') <= date('Y-m-d', strtotime($item->offer_end_date_2))) {
                            $display_price = $item->offer_price_2;
                        }
                    }
                }
            @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->sku }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->brand_name }}</td>
                <td class="text-center">
                    {{ ucfirst($item->color_name) }}
                </td>
                <td class="text-center">
                    {{ ucfirst($item->size_name) }}
                </td>
                @if (!request()->group_by)
                    <td>{{ ucfirst($item->warehouse_name) }}</td>
                @endif
                <td class="text-right">{{ $display_price }}</td>
                <td class="text-right">{{ $item->avg_sale_price !== null ? number_format((float) $item->avg_sale_price, 2, '.', '') : 'N/A' }}</td>
                <td class="text-right">{{ $item->last_sale_price ?? 'N/A' }}</td>
                <td class="text-right">{{ $item->cost_price }}</td>
                <td class="text-right">{{ $item->last_purchase_cost ?? 'N/A' }}</td>
                <td class="text-right">{{ $item->wholesale_price }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">
                    {{ number_format($item->cost_price * $item->quantity, 2) }}
                </td>
            </tr>

            @php
                $total_quantity += $item->quantity;
                $total_price += $item->quantity * $item->cost_price;
            @endphp
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="{{ request()->group_by ? 12 : 13 }}" class="text-right">Total:</th>
            <th class="text-right">{{ $total_quantity }}</th>
            <th class="text-right">{{ number_format($total_price, 2) }}</th>
        </tr>
    </tfoot>
</table>
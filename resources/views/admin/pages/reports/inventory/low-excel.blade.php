
<table>
    <thead>
        <tr>
            <th colspan="2">
                @if ($data['warehouse'] != 'All')
                    Warehouse: {{ $data['warehouse']->name }}
                @else
                    Warehouse: All
                @endif
            </th>
            <th colspan="5" style="text-align: center">
                Low Inventory
            </th>
            <th colspan="4" style="text-align: right">
                Date: {{ date('Y-m-d H:m A') }}
            </th>
        </tr>
        <tr>
            <th style="text-align: center">SL</th>
            <th style="text-align: center">Product SKU</th>
            <th style="text-align: center">Product Name</th>
            <th style="text-align: center">Brand</th>
            <th style="text-align: center">Color</th>
            <th style="text-align: center">Size</th>
            <th style="text-align: center">Warehouse</th>
            <th style="text-align: center">Sale Price</th>
            <th style="text-align: center">Cost Price</th>
            <th style="text-align: center">Quantity</th>
            <th style="text-align: center">Total Cost</th>
        </tr>
    </thead>
    @php
        $total_quantity = 0;
        $total_price = 0;
    @endphp
    <tbody>
        @foreach ($data['products'] as $item)
            <tr>
                <td style="text-align: center">{{ $loop->iteration }}</td>
                <td>{{ $item->product->sku }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                <td>{{ $item->warehouse->name}}</td>
                <td style="text-align: right">{{ $item->product->price }}</td>
                <td style="text-align: right">{{ $item->product->cost_price }}</td>
                <td style="text-align: right">{{ $item->quantity }}</td>
                <td style="text-align: right">{{ $item->product->cost_price * $item->quantity }}</td>
            </tr>

            @php
                $total_quantity += $item->quantity;
                $total_price += $item->quantity * $item->product->cost_price;
            @endphp
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" style="text-align: right"><strong>Total: </strong></th>
            <th></th>
            <th></th>
            <th><strong>{{ $total_quantity }}</strong></th>
            <th><strong>{{ $total_price }}</strong></th>
        </tr>
    </tfoot>
</table>

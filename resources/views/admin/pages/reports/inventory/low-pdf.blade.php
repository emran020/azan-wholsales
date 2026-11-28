<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <table class="table">
        <thead>
            <tr>
                <th colspan="2">
                    @if ($data['warehouse'] != 'All')
                        Warehouse: {{ ucfirst($data['warehouse']->name) }}
                    @else
                        Warehouse: All
                    @endif
                </th>
                <th colspan="3">
                    Low Inventory
                </th>
                <th colspan="2">
                    Date: {{ date('Y-m-d H:m A') }}
                </th>
            </tr>

            <tr>
                <th>SL</th>
                <th> Name & SKU</th>
                <th>Brand</th>
                <th>Sale Price</th>
                <th>Cost Price</th>
                <th>Quantity</th>
                <th>Total Cost</th>
            </tr>
        </thead>
        @php
            $total_quantity = 0;
            $total_price = 0;
        @endphp
        <tbody>
            @foreach ($data['products'] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product->sku }}--{{ $item->product->name }} <br>
                        {{ $item->product->productColor ? $item->product->productColor->name : '' }} <br>
                        {{ $item->product->productSize ? $item->product->productSize->name : '' }}
                    </td>
                    <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                    <td style="text-align: right;">{{ $item->price }}</td>
                    <td style="text-align: right;">{{ $item->product->cost_price }}</td>
                    <td style="text-align: right;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">{{ $item->product->cost_price * $item->quantity }}</td>
                </tr>

                @php
                    $total_quantity += $item->quantity;
                    $total_price += $item->quantity * $item->product->cost_price;
                @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" style="text-align: right"><strong>Total: </strong></th>
                <th><strong>{{ $total_quantity }}</strong></th>
                <th><strong>{{ $total_price }}</strong></th>
            </tr>
        </tfoot>
    </table>
</div>

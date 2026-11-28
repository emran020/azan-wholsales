<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Sales Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Brand</th>
                <th>Color</th>
                <th>Size</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data['order_item'] as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                    <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                    <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                </tr>
            @empty
                <tr>
                    <th class="text-center" colspan="4">Product Not Found!</th>
                </tr>
            @endforelse

        </tbody>
    </table>

    <table>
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
            @forelse ($data['order_item'] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->id }}</td>
                    <td>
                        @if ($item->order)
                            {{ $item->order->warehouse ? ucfirst($item->order->warehouse->name) : '' }}
                        @endif
                    </td>
                    <td>
                        {{ $item->quantity }}
                        @php
                            $quantity += $item->quantity;
                        @endphp
                    </td>
                    <td>
                        {{ $item->cost_price }}
                        @php
                            $cost_price += $item->cost_price;
                        @endphp
                    </td>

                    <td>
                        {{ $item->unit_price }}
                        @php
                            $unit_price += $item->unit_price;
                        @endphp
                    </td>
                    <td>
                        {{ $item->total_discount }}
                        @php
                            $discount += $item->total_discount;
                        @endphp
                    </td>
                    <td>
                        @php
                            $total_cost_price = $item->quantity * $item->cost_price;
                            $grand_total_cost += $total_cost_price;
                        @endphp
                        {{ $total_cost_price }}
                    </td>
                    <td>
                        @php
                            $total_sale_price = ($item->unit_price - $item->total_discount) * $item->quantity;
                            $grand_total_sale += $total_sale_price;
                        @endphp
                        {{ $total_sale_price }}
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
                <th class="text-center" colspan="4">TOTAL</th>
                <th>{{ $quantity }}</th>
                <th>{{ $cost_price }}</th>
                <th>{{ $unit_price }}</th>
                <th>{{ $discount }}</th>
                <th>{{ $grand_total_cost }}</th>
                <th>{{ $grand_total_sale }}</th>
            </tr>
        </tfoot>
    </table>
</div>

<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Sales Report Product</h2><br>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Order Id</th>
                <th>Name & SKU</th>
                <th>Customer Name</th>
                <th>Warehouse</th>
                <th>Quantity</th>
                <th>Cost Price</th>
                <th>Total</th>
            </tr>
        </thead>
        @php
            $total_quantity = 0;
            $total_amount = 0;
        @endphp
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @php
                            $extrastr = $item['id'];
                            if (strlen($item['id']) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item['id'])));
                            }else{
                                $extrastr = substr('0000000', 0, floor(7 - strlen($item['id'])));
                            }
                        @endphp
                        ORD-{{ date('Ymd', strtotime($item['order']['order_date'])) . '-' . $extrastr . $item['id'] }}
                    </td>
                    <td>{{ $item['product_sku'] }}--{{ $item['product_name'] }}</td>
                    <td>{{ $item['order']['name'] }}</td>
                    <td>{{ $item['warehouse'] ? ucfirst($item['warehouse']['name']) : '' }}</td>
                    <td class="text-right">{{ $item['quantity'] }}</td>
                    <td class="text-right">{{ $item['product'] ? $item['product']['cost_price'] : 0 }}</td>
                    <td class="text-right">
                        {{ number_format($item['total_amount'], 2) }}
                        @php
                            $total_amount += $item['total_amount'];
                            $total_quantity += $item['quantity'];
                        @endphp
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total:</th>
                <th class="text-right">{{ number_format($total_quantity, 2) }}</th>
                <th class="text-right">{{ number_format($total_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

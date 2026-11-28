<h2>Product Quantity Alert Report</h2>
<table>
    <thead>
        <tr>
            <th>Sl</th>
            <th>Product Sku</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Alert Qty</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->sku }}</td>
                <td style="width: 30%">{{ $item->name }}</td>
                <td>
                    @forelse ($item->productPrices as $p)
                        @if ($p->warehouse)
                                {{ ucfirst($p->warehouse->name) }}:
                                <b>{{ $p->quantity }}</b>&nbsp;&nbsp;&nbsp;
                        @endif

                    @empty
                        <span>Data Not Found!</span>
                    @endforelse
                </td>
                <td class="text-center">
                    {{ $item->stock_aleart }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

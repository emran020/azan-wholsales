<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Adjustment Quantity Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Reference No</th>
                <th>Warehouse</th>
                <th>Created By</th>
                <th>Note</th>
                <th>Products</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['adjustment'] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y, h:i A', strtotime($item->date)) }}</td>
                    <td>{{ $item->reference_no }}</td>
                    <td>
                        {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                    <td>{{ $item->user ? $item->user->name : '' }}</td>
                    <td>{!! $item->note !!}</td>
                    <td>
                        @foreach ($item->adjustment_items as $p)
                            <span><strong>{{ $loop->iteration }}.</strong> {{ $p->product ? $p->product->name : '' }} (<strong>
                                    {{ $p->quantity }}</strong>) </span>
                            <strong>({{ $p->type }})</strong> <br>
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

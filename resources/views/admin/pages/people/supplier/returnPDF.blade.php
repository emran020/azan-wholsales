<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Supplier Return Report </h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Warehouse</th>
                <th>Resone for cancelation</th>
                <th>Note</th>
                <th>Quantity</th>
                <th>Amount</th>
            </tr>
        </thead>

        <tbody>
            @php
                $total_prs_qty = 0;
                $total_prs_amnt = 0;
            @endphp
            @forelse ($data['purchase_return'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->purchase_return_date }}</td>
                    <td>
                        {{ $item->warehouse->name }}</td>
                    <td>
                        {{ $item->reson_for_cancellation }}</td>
                    <td>
                        {{ $item->return_note }}</td>
                    <td class="text-right">
                        @php
                            $total_prs_qty += $item->total_qty;
                        @endphp
                        {{ $item->total_qty }}</td>
                    <td class="text-right">
                        @php
                            $total_prs_amnt += $item->total_amount;
                        @endphp
                        {{ number_format($item->total_amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td class="text-center" colspan="7">No data available in table</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">Total :</th>
                <th class="text-right">{{ number_format($total_prs_qty, 2) }}</th>
                <th class="text-right">{{ number_format($total_prs_amnt, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

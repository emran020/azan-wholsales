@if ($start_date || $end_date || $warehouse || $payment_status)
    <h2 class="text-center">All Customer Report</h2>
    @if ($start_date && $end_date && $warehouse && $payment_status)
        <h5 class="text-center">Period: {{ date('d-m-Y', strtotime($start_date)) }} to {{ date('d-m-Y', strtotime($end_date)) }}</h5>
        <h5 class="text-center">Warehouse: {{ $warehouse }}</h5>
        <h5 class="text-center">Payment Status: {{ ucfirst($payment_status) }}</h5>
    @elseif ($start_date && $end_date)
        <h5 class="text-center">Period: {{ date('d-m-Y', strtotime($start_date)) }} to {{ date('d-m-Y', strtotime($end_date)) }}</h5>
    @elseif ($warehouse)
        <h5 class="text-center">Warehouse: {{ $warehouse }}</h5>
    @elseif ($payment_status)
        <h5 class="text-center">Payment Status: {{ ucfirst($payment_status) }}</h5>
    @endif
@else
    <h2 class="text-center">All Customer Report</h2>
@endif
<table id="" class="table table-bordered table-condensed table-hover table-striped reports-table dataTable"
    aria-describedby="CusData_info">
    <thead>
        <tr class="primary" role="row">
            <th> SL</th>
            <th> Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Total Sales</th>
            <th>Total Amount</th>
            <th> Paid</th>
            <th> Due</th>
            <th> Advance</th>
        </tr>
    </thead>
    @php
        $total_sales = 0;
        $grand_total_amount = 0;
        $paid_total_amount = 0;
        $total_due = 0;
        $total_advance = 0;
    @endphp
    <tbody>
        @foreach ($data['customer_report'] as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="">
                    {{ ucfirst($item->name) }}</td>
                <td class="text-center">{{ $item->phone ? $item->phone : '' }}</td>
                <td>{{ $item->email ? $item->email : '' }}</td>
                <td class="text-right">
                    {{ $item->product_order ? number_format($item->product_order->total_sales, 2) : '0.00' }}
                    @php
                        $total_sales += $item->product_order ? $item->product_order->total_sales : 0;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->product_order ? number_format($item->product_order->grand_total_amount, 2) : '0.00' }}
                    @php
                        $grand_total_amount += $item->product_order ? $item->product_order->grand_total_amount : 0;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->product_order ? number_format($item->product_order->paid_total_amount, 2) : '0.00' }}
                    @php
                        $paid_total_amount += $item->product_order ? $item->product_order->paid_total_amount : 0;
                    @endphp
                </td>
                @php
                    $due = 0;
                    $advance = 0;
                    if ($item->product_order) {
                        $diff = $item->product_order->grand_total_amount - $item->product_order->paid_total_amount;
                        if ($diff > 0) {
                            $due = $diff;
                        } else {
                            $advance = abs($diff);
                        }
                    }
                    $total_due += $due;
                    $total_advance += $advance;
                @endphp
                <td class="text-right">
                    {{ number_format($due, 2) }}
                </td>
                <td class="text-right">
                    {{ number_format($advance, 2) }}
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th class="text-right" colspan="4">Total :</th>
            <th class="text-right"> {{ number_format($total_sales, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($grand_total_amount, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($paid_total_amount, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($total_due, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($total_advance, 2) }}
            </th>
        </tr>
    </tfoot>
</table>

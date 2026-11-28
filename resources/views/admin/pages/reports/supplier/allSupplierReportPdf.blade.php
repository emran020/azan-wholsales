<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

@if($start_date || $end_date || $search_text || $payment_status)
    <div class="row">
        <div class="col-xs-12" style="margin-bottom: 20px;">
            <div class="text-center">
                @if($start_date)
                    <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($start_date)->format('d-m-Y') }}</p>
                @endif
                @if($end_date)
                    <p><strong>End Date:</strong> {{ \Carbon\Carbon::parse($end_date)->format('d-m-Y') }}</p>
                @endif
                @if($search_text)
                    <p><strong>Search Text:</strong> {{ $search_text }}</p>
                @endif
                @if($payment_status)
                    <p><strong>Payment Status:</strong> {{ ucfirst($payment_status) }}</p>
                @endif
            </div>
        </div>
    </div>
@endif

<div class="mr">
    <h2 class="text-center">All Supplier Report</h2>
<table id=""
class="table">
<thead>
    <tr>
        <th>SL</th>
        <th> Name</th>
        <th>Phone</th>
        <th>Email Address</th>
        <th>Total Purchase</th>
        <th>Total Amount</th>
        <th> Paid</th>
        <th> Due Amount</th>
        <th> Advance Amount</th>
    </tr>
</thead>
@php
    $total_purchase = 0;
    $grand_total_amount = 0;
    $paid_total_amount = 0;
    $total_due = 0;
    $total_advance = 0;
@endphp
<tbody>
    @foreach ($data['supplier_report'] as $item)
        @php
            $net_amount = ($item->total_amount_sum ?? 0) - ($item->discount_amount_sum ?? 0) - ($item->total_return_sum ?? 0);
            $paid_amount = $item->total_paid_sum ?? 0;
            $balance_amount = $net_amount - $paid_amount;
        @endphp
        <tr>
            <td class="">{{ $loop->iteration }}</td>
            <td class="">
                {{ $item->name ? ucfirst($item->name) : '' }}</td>
            <td class="text-right">{{ $item->phone ? $item->phone : '' }}
            </td>
            <td class="text-right">{{ $item->email ? $item->email : '' }}
            </td>
            <td class="text-right">
                {{ $item->total_purchases ?? 0 }}
                @php
                    $total_purchase += ($item->total_purchases ?? 0);
                @endphp
            </td>
            <td class="text-right">
                {{ number_format($net_amount, 2) }}
                @php
                    $grand_total_amount += $net_amount;
                @endphp
            </td>
            <td class="text-right">
                {{ number_format($paid_amount, 2) }}
                @php
                    $paid_total_amount += $paid_amount;
                @endphp
            </td>
            <td class="text-right">
                @if ($balance_amount >= 0)
                    {{ number_format($balance_amount, 2) }}
                    @php $total_due += $balance_amount; @endphp
                @else
                    0.00
                @endif
            </td>
            <td class="text-right">
                @if ($balance_amount < 0)
                    {{ number_format(abs($balance_amount), 2) }}
                    @php $total_advance += abs($balance_amount); @endphp
                @else
                    0.00
                @endif
            </td>
        </tr>
    @endforeach
</tbody>
<tfoot>
    <tr>
        <th class="text-right" colspan="4">Total :</th>
        <th class="text-right"> {{ $total_purchase }}
        </th>
        <th class="text-right">
            {{ $grand_total_amount }}
        </th>
        <th class="text-right">
            {{ $paid_total_amount }}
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
</div>

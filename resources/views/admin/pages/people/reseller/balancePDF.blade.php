<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">
<style>
    table { font-size: 6.8px; }
    table td, table th { padding: 2.5px 1.5px; }
</style>

<div class="mr">
    <h2 class="text-center">Reseller Balance Report</h2>
    <table style="width:100%; margin-bottom:10px; font-size:11px;">
        <tr>
            <td style="width:50%; vertical-align:top;">
                <strong style="color:#428BCA;">{{ $data['reseller']->name ?? 'N/A' }}</strong><br>
                @if($data['reseller']->resellerStores)
                    Store: {{ $data['reseller']->resellerStores->store_name ?? 'N/A' }}<br>
                @endif
                Phone: {{ $data['reseller']->phone ?? 'N/A' }} |
                Email: {{ $data['reseller']->email ?? 'N/A' }}
            </td>
            <td style="width:50%; text-align:right; vertical-align:top;">
                @if(($data['start_date'] ?? null) || ($data['end_date'] ?? null))
                    <strong>Period:</strong>
                    {{ !empty($data['start_date']) ? date('d M, Y', strtotime($data['start_date'])) : 'Start' }}
                    -
                    {{ !empty($data['end_date']) ? date('d M, Y', strtotime($data['end_date'])) : 'End' }}
                @else
                    <strong>Period:</strong> All Time
                @endif
            </td>
        </tr>
    </table>
    <table class="table">
        <thead>
            <tr>
                <th colspan="5"></th>
                <th colspan="9" style="text-align:center; background-color:#dbeafe; color:#1e40af;">
                    <b>Reseller Data</b>
                </th>
                <th colspan="7" style="text-align:center; background-color:#dcfce7; color:#166534;">
                    <b>Customer Data</b>
                </th>
                <th colspan="3"></th>
            </tr>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Order ID</th>
                <th>Destination</th>
                <th>Quantity</th>

                <th>Sub.Total</th>
                <th>Delivery Charge</th>
                <th>Order Discount</th>
                <th>Grand Total</th>
                <th>Packet Price</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Azan Profit</th>
                <th>Payment Status</th>

                <th>Total</th>
                <th>Delivery Charge</th>
                <th>Order Discount</th>
                <th>Cus. Total</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Payment Status</th>

                <th>Reseller Profit</th>
                <th>Paid Amount</th>
                <th>Balance</th>
            </tr>
        </thead>
        @php
            $grand_qty = 0;
            $total_reseller_sub_total = 0;
            $total_packet_price = 0;
            $total_shipping_charge = 0;
            $total = 0;
            $total_order_discount = 0;
            $total_reseller_paid = 0;
            $total_due = 0;
            $total_customer_sub_total = 0;
            $total_customer_shipping_charge = 0;
            $total_customer_order_discount = 0;
            $total_customer_total = 0;
            $total_customer_paid = 0;
            $total_customer_due = 0;
            $total_azan_profit = 0;
            $total_profit = 0;
            $total_balance = 0;
            $total_reseller_payout = 0;
        @endphp
        <tbody>
            @if($data['opening_balance'])
                <tr style="background-color:#fff3cd; font-weight:bold;">
                    <td></td>
                    <td></td>
                    <td colspan="2">Outstanding Balance (Before {{ request('b_start_date', date('Y-m-d')) }})</td>
                    <td colspan="19"></td>
                    <td>{{ number_format($data['opening_balance'], 2) }}</td>
                </tr>
                @php
                    $total_balance = $data['opening_balance'];
                @endphp
            @endif
            @forelse ($data['customer_payment'] as $item)
                @if ($item->order_status != 0)
                    @php
                        $azan_profit = $item->computed_azan_profit ?? round(($item->total_amount ?? 0) - ($item->relationLoaded('order_items') ? $item->order_items->sum(fn($oi) => ($oi->cost_price ?? 0) * ($oi->quantity ?? 0)) : 0), 2);
                        $total_azan_profit += $azan_profit;
                        $profit = $item->computed_profit ?? (($item->customer_total_price ?? (($item->customer_sub_total ?? 0) + ($item->customer_shipping_charge ?? 0))) - (($item->total_amount ?? 0) + ($item->shipping_charge ?? 0)) - ($item->reseller_package_price ?? 0));
                        $total_profit += $profit;
                        $reseller_grand_total = ($item->total_amount ?? 0) + ($item->shipping_charge ?? 0);
                        $total += $reseller_grand_total;
                        $grand_qty += ($item->total_qty ?? 0);
                        $total_reseller_sub_total += ($item->total_amount ?? 0);
                        $total_shipping_charge += ($item->shipping_charge ?? 0);
                        $total_order_discount += ($item->order_discount ?? 0);
                        $total_packet_price += ($item->reseller_package_price ?? 0);
                        $total_reseller_paid += ($item->paid ?? 0);
                        $total_due += ($item->due ?? 0);
                        $total_customer_sub_total += ($item->customer_sub_total ?? 0);
                        $total_customer_shipping_charge += ($item->customer_shipping_charge ?? 0);
                        $total_customer_order_discount += ($item->reseller_discount ?? 0);
                        $total_customer_total += ($item->customer_total_price ?? 0);
                        $total_customer_paid += ($item->customer_paid ?? 0);
                        $total_customer_due += ($item->customer_due ?? 0);

                        $reseller_paid_amount = $item->reseller_payments->sum('amount');
                        $total_reseller_payout += $reseller_paid_amount;
                        $balance = $profit - $reseller_paid_amount;
                        $total_balance += $balance;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $item->order_date }}</td>
                        <td class="text-center">
                            @php
                                $extrastr = $item->id;
                                if (strlen($item->id) < 7) {
                                    $extrastr = substr('000000', 0, floor(7 - strlen($item->id)));
                                }
                            @endphp
                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                        </td>
                        <td class="text-center">
                            {{ ucfirst($item->delivary_method == 1 ? 'Customer' : 'Reseller') }}
                        </td>
                        <td class="text-right">
                            <strong>{{ $item->total_qty }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($item->total_amount ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($item->shipping_charge ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($item->order_discount ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($reseller_grand_total, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($item->reseller_package_price ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($item->paid ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong>{{ number_format($item->due ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0f7ff;">
                            <strong style="{{ $azan_profit < 0 ? 'color:red;' : '' }}">{{ number_format($azan_profit, 2) }}</strong>
                        </td>
                        <td class="text-center">
                            {{ $item->payment_status == 2 ? 'Partial' : ($item->payment_status == 1 ? 'Paid' : 'Due') }}{{ $item->adjusted_at ? ' (Adj)' : '' }}
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;">
                            <strong>{{ number_format($item->customer_sub_total ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;">
                            <strong>{{ number_format($item->customer_shipping_charge ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;">
                            <strong>{{ number_format($item->reseller_discount ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;">
                            <strong>{{ number_format($item->customer_total_price ?? 0, 2) }}</strong>
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;">
                            {{ number_format($item->customer_paid ?? 0, 2, '.', '') }}
                        </td>
                        <td class="text-right" style="background-color:#f0fdf4;">
                            {{ number_format($item->customer_due ?? 0, 2, '.', '') }}
                        </td>
                        <td class="text-center">
                            {{ $item->customer_payment_status == 2 ? 'Partial' : ($item->customer_payment_status == 1 ? 'Paid' : 'Due') }}{{ $item->adjusted_at ? ' (Adj)' : '' }}
                        </td>
                        <td class="text-right">
                            <strong style="{{ $profit < 0 ? 'color:red;' : '' }}">{{ number_format($profit, 2) }}</strong>
                        </td>
                        <td class="text-right">{{ number_format($reseller_paid_amount ?? 0, 2) }}</td>
                        <td class="text-right">
                            {{ number_format($total_balance, 2) }}
                        </td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="24" class="text-center">No Data Found</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="active">
                <th colspan="4" class="text-right">Total :</th>
                <th class="text-right">{{ $grand_qty }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_reseller_sub_total, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_shipping_charge, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_order_discount, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_packet_price, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_reseller_paid, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_due, 2) }}</th>
                <th class="text-right" style="background-color:#f0f7ff;">{{ number_format($total_azan_profit, 2) }}</th>
                <th></th>
                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_sub_total, 2) }}</th>
                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_shipping_charge, 2) }}</th>
                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_order_discount, 2) }}</th>
                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_total, 2) }}</th>
                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_paid, 2) }}</th>
                <th class="text-right" style="background-color:#f0fdf4;">{{ number_format($total_customer_due, 2) }}</th>
                <th></th>
                <th class="text-right">{{ number_format($total_profit, 2) }}</th>
                <th class="text-right">{{ number_format($total_reseller_payout, 2) }}</th>
                <th class="text-right">{{ number_format($total_balance, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

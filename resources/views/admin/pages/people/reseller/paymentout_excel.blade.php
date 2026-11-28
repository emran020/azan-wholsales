<table>
    <thead>
        <tr>
            <th colspan="9" style="font-size: 15px; font-weight: bold; text-align: center; height: 30px;">
                Reseller Payment Out Details
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f7f7f9;">Store Name:</th>
            <th colspan="3" style="text-align: left; background-color: #f7f7f9;">
                {{ $paymentout->reseller->resellerStores->store_name ?? 'Unknown Store' }}
            </th>
            <th colspan="2" style="font-weight: bold; text-align: right; background-color: #f7f7f9;">Invoice No:</th>
            <th colspan="2" style="text-align: left; background-color: #f7f7f9;">{{ $paymentout->payment_number }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f7f7f9;">Date:</th>
            <th colspan="3" style="text-align: left; background-color: #f7f7f9;">{{ $paymentout->date }}</th>
            <th colspan="2" style="font-weight: bold; text-align: right; background-color: #f7f7f9;">Payment By:</th>
            <th colspan="2" style="text-align: left; background-color: #f7f7f9;">{{ $paymentout->payment_by ?: 'N/A' }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f7f7f9;">Net Payment:</th>
            <th colspan="3" style="text-align: left; background-color: #f7f7f9;">{{ (float) $paymentout->amount }}</th>
            <th colspan="2" style="font-weight: bold; text-align: right; background-color: #f7f7f9;">Coverage Status:</th>
            <th colspan="2" style="text-align: left; background-color: #f7f7f9;">
                @php
                    $hasUncovered = $paymentout->payments->contains('row_type', 'uncovered');
                    $hasPartialAdjust = $paymentout->payments->contains('row_type', 'partial_adjustment');
                    $hasLegacyPartial = $paymentout->payments->whereNull('row_type')->contains('status', 2);
                @endphp
                @if ($hasUncovered)
                    Uncovered Orders
                @elseif ($hasPartialAdjust || $hasLegacyPartial)
                    Partial Adjustment
                @else
                    Fully Covered
                @endif
            </th>
        </tr>
        <tr>
            <td colspan="9" style="height: 10px;"></td>
        </tr>
        <tr style="background-color: #d9edf7;">
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">SL</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Order ID</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Date</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Destination</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Profit</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Due Cost</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Applied</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Type</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($paymentout->payments as $payment)
            @php
                $order = $payment->order;
                $orderNumber = 'Order #' . $payment->sales_id;
                if ($order) {
                    $orderId = (string) $order->id;
                    $padding = strlen($orderId) < 7 ? substr('000000', 0, 7 - strlen($orderId)) : '';
                    $orderNumber = 'ORD-' . date('Ymd', strtotime($order->order_date)) . '-' . $padding . $order->id;
                }

                $rowType = $payment->row_type;
                $profitAmount = $payment->profit_amount;
                $dueCost = $payment->due_cost;
                $adjustmentAmount = $payment->adjustment_amount;

                $typeText = match ($rowType) {
                    'full_profit' => 'Full Profit',
                    'full_adjustment' => 'Full Adj.',
                    'partial_adjustment' => 'Partial Adj.',
                    'uncovered' => 'Uncovered',
                    default => $payment->status == 2 ? 'Partial' : 'Paid',
                };

                $noteText = match ($rowType) {
                    'full_profit' => '—',
                    'full_adjustment' => 'Due fully covered',
                    'partial_adjustment' => 'Due partially covered',
                    'uncovered' => 'No funds to apply',
                    default => '—',
                };
                if ($order?->adjusted_at) {
                    $noteText = ($noteText !== '—' ? $noteText . ' | ' : '') . 'Adjusted';
                }
            @endphp
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td style="text-align: center;">{{ $orderNumber }}</td>
                <td style="text-align: center;">{{ $order?->order_date ?? $payment->date }}</td>
                <td style="text-align: center;">{{ ucfirst($order?->delivary_method == 1 ? 'Customer' : 'Reseller') }}</td>
                <td style="text-align: right;">
                    {{ !is_null($profitAmount) ? (float) $profitAmount : (float) $payment->amount }}
                </td>
                <td style="text-align: right;">
                    {{ !is_null($dueCost) ? (float) $dueCost : '—' }}
                </td>
                <td style="text-align: right;">
                    {{ !is_null($adjustmentAmount) ? (float) $adjustmentAmount : '—' }}
                </td>
                <td style="text-align: center;">{{ $typeText }}</td>
                <td style="text-align: center;">{{ $noteText }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center;">No selected orders found for this Payment Out.</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        @php
            $totalProfit = $paymentout->payments->whereNotNull('profit_amount')->isNotEmpty()
                ? $paymentout->payments->whereNotNull('profit_amount')->sum('profit_amount')
                : $paymentout->payments->sum('amount');
            $totalAdjustment = $paymentout->payments->whereNotNull('adjustment_amount')->sum('adjustment_amount');
        @endphp
        <tr>
            <th colspan="4" style="text-align: right; font-weight: bold; background-color: #f5f5f5;">Totals:</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) $totalProfit }}</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">—</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) $totalAdjustment }}</th>
            <th colspan="2" style="background-color: #f5f5f5;"></th>
        </tr>
        <tr>
            <th colspan="4" style="text-align: right; font-weight: bold; background-color: #f5f5f5;">Net Payment Out:</th>
            <th colspan="5" style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) $paymentout->amount }}</th>
        </tr>
    </tfoot>
</table>

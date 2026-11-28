<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reseller Payment Out {{ $paymentout->payment_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #222;
            margin: 0;
            padding: 10px;
        }
        h2 {
            margin: 0 0 10px;
            font-size: 16px;
            text-align: center;
            color: #1e3a8a;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .header-table td {
            padding: 6px 8px;
            border: 1px solid #d1d5db;
            font-size: 10px;
        }
        .header-label {
            font-weight: bold;
            background-color: #f3f4f6;
            width: 15%;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid #9ca3af;
            padding: 5px 6px;
            font-size: 9px;
            vertical-align: middle;
        }
        .data-table th {
            background-color: #e5e7eb;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-success { background-color: #dcfce7; color: #15803d; }
        .badge-primary { background-color: #dbeafe; color: #1e40af; }
        .badge-warning { background-color: #fef3c7; color: #b45309; }
        .badge-danger { background-color: #fee2e2; color: #b91c1c; }
        .badge-info { background-color: #e0f2fe; color: #0369a1; }
        .row-warning { background-color: #fffbeb; }
        .row-danger { background-color: #fef2f2; }
        .footer-row th {
            background-color: #f3f4f6;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        $reseller = $paymentout->reseller;
        $store = $reseller?->resellerStores;

        $hasUncovered = $paymentout->payments->contains('row_type', 'uncovered');
        $hasPartialAdjust = $paymentout->payments->contains('row_type', 'partial_adjustment');
        $hasLegacyPartial = $paymentout->payments->whereNull('row_type')->contains('status', 2);
    @endphp

    <h2>Reseller Payment Out Report</h2>

    <table class="header-table">
        <tr>
            <td class="header-label">Store Name:</td>
            <td><strong>{{ $store?->store_name ?? 'Unknown Store' }}</strong></td>
            <td class="header-label">Invoice No:</td>
            <td><strong>{{ $paymentout->payment_number }}</strong></td>
        </tr>
        <tr>
            <td class="header-label">Date:</td>
            <td>{{ $paymentout->date }}</td>
            <td class="header-label">Payment By:</td>
            <td>{{ $paymentout->payment_by ?: 'N/A' }}</td>
        </tr>
        <tr>
            <td class="header-label">Net Payment:</td>
            <td><strong>{{ number_format($paymentout->amount, 2) }}</strong></td>
            <td class="header-label">Coverage Status:</td>
            <td>
                @if ($hasUncovered)
                    <span class="badge badge-danger">Uncovered Orders</span>
                @elseif ($hasPartialAdjust || $hasLegacyPartial)
                    <span class="badge badge-warning">Partial Adjustment</span>
                @else
                    <span class="badge badge-success">Fully Covered</span>
                @endif
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">SL</th>
                <th style="width: 140px;">Order ID</th>
                <th style="width: 65px;" class="text-center">Date</th>
                <th style="width: 65px;" class="text-center">Destination</th>
                <th style="width: 65px;" class="text-right">Profit</th>
                <th style="width: 60px;" class="text-right">Due Cost</th>
                <th style="width: 60px;" class="text-right">Applied</th>
                <th style="width: 75px;" class="text-center">Type</th>
                <th style="width: 90px;" class="text-center">Status</th>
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

                    [$typeBadge, $rowClass] = match ($rowType) {
                        'full_profit' => ['<span class="badge badge-success">Full Profit</span>', ''],
                        'full_adjustment' => ['<span class="badge badge-primary">Full Adj.</span>', ''],
                        'partial_adjustment' => ['<span class="badge badge-warning">Partial Adj.</span>', 'row-warning'],
                        'uncovered' => ['<span class="badge badge-danger">Uncovered</span>', 'row-danger'],
                        default => [
                            $payment->status == 2
                                ? '<span class="badge badge-warning">Partial</span>'
                                : '<span class="badge badge-success">Paid</span>',
                            $payment->status == 2 ? 'row-warning' : '',
                        ],
                    };

                    $noteText = match ($rowType) {
                        'full_profit' => '—',
                        'full_adjustment' => 'Due fully covered',
                        'partial_adjustment' => 'Due partially covered',
                        'uncovered' => 'No funds to apply',
                        default => '—',
                    };
                @endphp
                <tr class="{{ $rowClass }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $orderNumber }}</td>
                    <td class="text-center">{{ $order?->order_date ?? $payment->date }}</td>
                    <td class="text-center">{{ ucfirst($order?->delivary_method == 1 ? 'Customer' : 'Reseller') }}</td>
                    <td class="text-right">
                        @if (!is_null($profitAmount))
                            <strong style="{{ $profitAmount < 0 ? 'color: #dc2626;' : '' }}">
                                {{ number_format($profitAmount, 2) }}
                            </strong>
                        @else
                            <strong>{{ number_format($payment->amount, 2) }}</strong>
                        @endif
                    </td>
                    <td class="text-right">
                        @if (!is_null($dueCost))
                            {{ number_format($dueCost, 2) }}
                        @else
                            <span style="color: #9ca3af;">—</span>
                        @endif
                    </td>
                    <td class="text-right">
                        @if (!is_null($adjustmentAmount))
                            <strong style="{{ $adjustmentAmount > 0 ? 'color: #2563eb;' : 'color: #9ca3af;' }}">
                                {{ number_format($adjustmentAmount, 2) }}
                            </strong>
                        @else
                            <span style="color: #9ca3af;">—</span>
                        @endif
                    </td>
                    <td class="text-center">{!! $typeBadge !!}</td>
                    <td class="text-center">
                        <span style="font-size: 8px; color: #4b5563;">{{ $noteText }}</span>
                        @if ($order?->adjusted_at)
                            <br><span class="badge badge-info" style="font-size: 7px;">Adjusted</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No selected orders found for this Payment Out.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($paymentout->payments->isNotEmpty())
            @php
                $totalProfit = $paymentout->payments->whereNotNull('profit_amount')->isNotEmpty()
                    ? $paymentout->payments->whereNotNull('profit_amount')->sum('profit_amount')
                    : $paymentout->payments->sum('amount');
                $totalAdjustment = $paymentout->payments->whereNotNull('adjustment_amount')->sum('adjustment_amount');
            @endphp
            <tfoot>
                <tr class="footer-row">
                    <th colspan="4" class="text-right">Totals:</th>
                    <th class="text-right">{{ number_format($totalProfit, 2) }}</th>
                    <th class="text-right">—</th>
                    <th class="text-right">{{ number_format($totalAdjustment, 2) }}</th>
                    <th colspan="2"></th>
                </tr>
                <tr class="footer-row">
                    <th colspan="4" class="text-right">Net Payment Out:</th>
                    <th colspan="5" class="text-right">
                        <span style="font-size: 11px;">{{ number_format($paymentout->amount, 2) }}</span>
                    </th>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>

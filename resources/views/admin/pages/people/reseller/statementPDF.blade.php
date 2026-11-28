<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reseller Statement Report</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #2b2b2b;
            margin: 12px;
        }
        .header-meta {
            margin-bottom: 10px;
        }
        .header-meta h3 {
            margin: 0 0 4px 0;
            font-size: 14px;
            color: #1f1f1f;
        }
        .header-meta p {
            margin: 2px 0;
            font-size: 10px;
            color: #444;
        }
        .balances {
            margin-bottom: 8px;
            font-size: 11px;
            line-height: 1.5;
        }
        .balances strong {
            font-weight: bold;
            color: #111;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e5e7eb;
        }
        thead tr {
            background-color: #2670b8;
            color: #ffffff;
        }
        thead th {
            background-color: #2670b8;
            color: #ffffff;
            font-weight: bold;
            padding: 7px 5px;
            border: 1px solid #488ac7;
            text-align: left;
            font-size: 9.5px;
            white-space: nowrap;
        }
        thead th:first-child {
            border-left-color: #2670b8;
        }
        thead th:last-child {
            border-right-color: #2670b8;
        }
        thead th.text-right {
            text-align: right;
        }
        tbody td {
            padding: 6px 5px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
            font-size: 9.5px;
            color: #333333;
        }
        tfoot td {
            border: 1px solid #cbd5e1;
        }
        tbody td.text-right {
            text-align: right;
            white-space: nowrap;
        }
        tbody td.nowrap {
            white-space: nowrap;
        }
        .adj-subtext {
            font-size: 8.5px;
            color: #475569;
            margin-top: 2px;
        }
        .balance-negative {
            color: #dc2626;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        $totalResellerAmount = 0.0;
        $totalAzanAmount = 0.0;
        $totalProfitAmount = 0.0;
        $totalDr = 0.0;
        $totalCr = 0.0;
        foreach ($statement_rows ?? [] as $r) {
            $totalResellerAmount += (float) ($r['reseller_amount'] ?? 0);
            $totalAzanAmount += (float) ($r['azan_amount'] ?? 0);
            $totalProfitAmount += (float) ($r['profit_amount'] ?? 0);
            $totalDr += (float) ($r['dr_amount'] ?? 0);
            $totalCr += (float) ($r['cr_amount'] ?? 0);
        }
    @endphp
    <div class="header-meta">
        <h3>Reseller Statement Report &mdash; {{ $reseller->name }}</h3>
        @if ($reseller->resellerStores?->store_name)
            <p>Store: <strong>{{ $reseller->resellerStores->store_name }}</strong> | Phone: {{ $reseller->phone }}</p>
        @else
            <p>Phone: {{ $reseller->phone }}</p>
        @endif
        <p>
            Branch: <strong>{{ $selected_warehouse ?? 'All Branches' }}</strong>
            @if (!empty($start_date) || !empty($end_date))
                | Period: {{ $start_date ?: 'Beginning' }} to {{ $end_date ?: date('Y-m-d') }}
            @else
                | Period: All Time
            @endif
        </p>
    </div>

    <div class="balances">
        <div>
            Opening Balance :
            <strong class="{{ ($statement_opening_balance ?? 0) < 0 ? 'balance-negative' : '' }}">
                {{ ($statement_opening_balance ?? 0) < 0 ? '-BDT' . number_format(abs($statement_opening_balance), 2) : 'BDT' . number_format($statement_opening_balance ?? 0, 2) }}
            </strong>
        </div>
        <div>
            Closing Balance :
            <strong class="{{ ($statement_closing_balance ?? 0) < 0 ? 'balance-negative' : '' }}">
                {{ ($statement_closing_balance ?? 0) < 0 ? '-BDT' . number_format(abs($statement_closing_balance), 2) : 'BDT' . number_format($statement_closing_balance ?? 0, 2) }}
            </strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Value Date</th>
                <th>Transaction Date</th>
                <th>Branch</th>
                <th>Destination</th>
                <th>Description</th>
                <th class="text-right">Reseller Amount</th>
                <th class="text-right">Azan Amount</th>
                <th class="text-right">Profit Amount</th>
                <th class="text-right">Dr</th>
                <th class="text-right">Cr</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($statement_rows ?? [] as $row)
                <tr>
                    <td class="nowrap">{{ $row['value_date'] }}</td>
                    <td class="nowrap">{{ $row['transaction_date'] }}</td>
                    <td>{{ $row['branch'] }}</td>
                    <td class="nowrap">{{ $row['destination'] ?? '-' }}</td>
                    <td>
                        <div>{{ $row['description'] }}</div>
                        @if (!empty($row['adjusted_orders']))
                            <div class="adj-subtext">
                                Adjusted: {{ collect($row['adjusted_orders'])->pluck('ref')->implode(', ') }}
                            </div>
                        @endif
                    </td>
                    <td class="text-right">
                        @if (!is_null($row['reseller_amount'] ?? null))
                            BDT{{ number_format($row['reseller_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if (!is_null($row['azan_amount'] ?? null))
                            BDT{{ number_format($row['azan_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right {{ !is_null($row['profit_amount'] ?? null) && $row['profit_amount'] < 0 ? 'balance-negative' : '' }}">
                        @if (!is_null($row['profit_amount'] ?? null))
                            {{ $row['profit_amount'] < 0 ? '-BDT' . number_format(abs($row['profit_amount']), 2) : 'BDT' . number_format($row['profit_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if (!is_null($row['dr_amount'] ?? null))
                            BDT{{ number_format($row['dr_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if (!is_null($row['cr_amount'] ?? null))
                            BDT{{ number_format($row['cr_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right {{ $row['balance'] < 0 ? 'balance-negative' : '' }}">
                        @if ($row['balance'] < 0)
                            -BDT{{ number_format(abs($row['balance']), 2) }}
                        @else
                            BDT{{ number_format($row['balance'], 2) }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 15px;">No transactions found.</td>
                </tr>
            @endforelse
        </tbody>
        @if (!empty($statement_rows))
            <tfoot>
                <tr style="background-color: #f1f5f9;">
                    <td colspan="5" style="text-align: right; font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        Total
                    </td>
                    <td class="text-right" style="font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        BDT{{ number_format($totalResellerAmount, 2) }}
                    </td>
                    <td class="text-right" style="font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        BDT{{ number_format($totalAzanAmount, 2) }}
                    </td>
                    <td class="text-right {{ $totalProfitAmount < 0 ? 'balance-negative' : '' }}" style="font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        {{ $totalProfitAmount < 0 ? '-BDT' . number_format(abs($totalProfitAmount), 2) : 'BDT' . number_format($totalProfitAmount, 2) }}
                    </td>
                    <td class="text-right" style="font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        BDT{{ number_format($totalDr, 2) }}
                    </td>
                    <td class="text-right" style="font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        BDT{{ number_format($totalCr, 2) }}
                    </td>
                    <td class="text-right {{ ($statement_closing_balance ?? 0) < 0 ? 'balance-negative' : '' }}"
                        style="font-weight: bold; border-top: 1px solid #cbd5e1; padding: 6px 5px;">
                        {{ ($statement_closing_balance ?? 0) < 0 ? '-BDT' . number_format(abs($statement_closing_balance), 2) : 'BDT' . number_format($statement_closing_balance ?? 0, 2) }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>

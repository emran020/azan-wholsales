<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    @php
        $openingBal = (float) ($statement_opening_balance ?? 0);
        $closingBal = (float) ($statement_closing_balance ?? 0);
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
    <table>
        <thead>
            <tr>
                <th colspan="11" style="font-size: 15px; font-weight: bold; text-align: center; height: 28px;">
                    Reseller Statement Report &mdash; {{ $reseller->name }}
                </th>
            </tr>
            <tr>
                <th colspan="2" style="font-weight: bold; background-color: #f8fafc;">Store Name:</th>
                <th colspan="4" style="text-align: left; background-color: #f8fafc;">
                    {{ $reseller->resellerStores?->store_name ?? 'N/A' }}
                </th>
                <th colspan="2" style="font-weight: bold; text-align: right; background-color: #f8fafc;">Phone:</th>
                <th colspan="3" style="text-align: left; background-color: #f8fafc;">
                    {{ $reseller->phone ?? 'N/A' }}
                </th>
            </tr>
            <tr>
                <th colspan="2" style="font-weight: bold; background-color: #f8fafc;">Branch:</th>
                <th colspan="4" style="text-align: left; background-color: #f8fafc;">
                    {{ $selected_warehouse ?? 'All Branches' }}
                </th>
                <th colspan="2" style="font-weight: bold; text-align: right; background-color: #f8fafc;">Period:</th>
                <th colspan="3" style="text-align: left; background-color: #f8fafc;">
                    @if (!empty($start_date) || !empty($end_date))
                        {{ $start_date ?: 'Beginning' }} to {{ $end_date ?: date('Y-m-d') }}
                    @else
                        All Time
                    @endif
                </th>
            </tr>
            <tr>
                <th colspan="2" style="font-weight: bold; background-color: #f8fafc;">Opening Balance:</th>
                <th colspan="4" style="text-align: left; background-color: #f8fafc; font-weight: bold; {{ $openingBal < 0 ? 'color: #dc2626;' : 'color: #111827;' }}">
                    {{ $openingBal < 0 ? '-BDT' . number_format(abs($openingBal), 2) : 'BDT' . number_format($openingBal, 2) }}
                </th>
                <th colspan="2" style="font-weight: bold; text-align: right; background-color: #f8fafc;">Closing Balance:</th>
                <th colspan="3" style="text-align: left; background-color: #f8fafc; font-weight: bold; {{ $closingBal < 0 ? 'color: #dc2626;' : 'color: #111827;' }}">
                    {{ $closingBal < 0 ? '-BDT' . number_format(abs($closingBal), 2) : 'BDT' . number_format($closingBal, 2) }}
                </th>
            </tr>
            <tr>
                <td colspan="11" style="height: 8px;"></td>
            </tr>
            <tr>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; border: 1px solid #1e5a96;">Value Date</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; border: 1px solid #1e5a96;">Transaction Date</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; border: 1px solid #1e5a96;">Branch</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; border: 1px solid #1e5a96;">Destination</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; border: 1px solid #1e5a96;">Description</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; text-align: right; border: 1px solid #1e5a96;">Reseller Amount</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; text-align: right; border: 1px solid #1e5a96;">Azan Amount</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; text-align: right; border: 1px solid #1e5a96;">Profit Amount</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; text-align: right; border: 1px solid #1e5a96;">Dr</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; text-align: right; border: 1px solid #1e5a96;">Cr</th>
                <th style="background-color: #2670b8; color: #ffffff; font-weight: bold; text-align: right; border: 1px solid #1e5a96;">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($statement_rows ?? [] as $row)
                <tr>
                    <td style="border: 1px solid #e2e8f0; vertical-align: top;">{{ $row['value_date'] }}</td>
                    <td style="border: 1px solid #e2e8f0; vertical-align: top;">{{ $row['transaction_date'] }}</td>
                    <td style="border: 1px solid #e2e8f0; vertical-align: top;">{{ $row['branch'] }}</td>
                    <td style="border: 1px solid #e2e8f0; vertical-align: top;">{{ $row['destination'] ?? '-' }}</td>
                    <td style="border: 1px solid #e2e8f0; vertical-align: top; {{ !empty($row['adjusted_orders']) ? 'word-wrap: break-word;' : '' }}">
                        @if (!empty($row['adjusted_orders']))
                            {{ $row['description'] }}<br>Adjusted: {{ collect($row['adjusted_orders'])->pluck('ref')->implode(', ') }}
                        @else
                            {{ $row['description'] }}
                        @endif
                    </td>
                    <td style="border: 1px solid #e2e8f0; text-align: right; vertical-align: top;">
                        @if (!is_null($row['reseller_amount'] ?? null))
                            {{ round((float) $row['reseller_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="border: 1px solid #e2e8f0; text-align: right; vertical-align: top;">
                        @if (!is_null($row['azan_amount'] ?? null))
                            {{ round((float) $row['azan_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="border: 1px solid #e2e8f0; text-align: right; vertical-align: top; {{ !is_null($row['profit_amount'] ?? null) && $row['profit_amount'] < 0 ? 'color: #dc2626; font-weight: bold;' : '' }}">
                        @if (!is_null($row['profit_amount'] ?? null))
                            {{ round((float) $row['profit_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="border: 1px solid #e2e8f0; text-align: right; vertical-align: top;">
                        @if (!is_null($row['dr_amount'] ?? null))
                            {{ round((float) $row['dr_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="border: 1px solid #e2e8f0; text-align: right; vertical-align: top;">
                        @if (!is_null($row['cr_amount'] ?? null))
                            {{ round((float) $row['cr_amount'], 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="border: 1px solid #e2e8f0; text-align: right; vertical-align: top; {{ $row['balance'] < 0 ? 'color: #dc2626; font-weight: bold;' : '' }}">
                        {{ round((float) $row['balance'], 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 12px; border: 1px solid #e2e8f0;">
                        No statement transactions found for the selected criteria.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if (!empty($statement_rows))
            <tfoot>
                <tr>
                    <td colspan="5" style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1;">
                        Total
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1;">
                        {{ round($totalResellerAmount, 2) }}
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1;">
                        {{ round($totalAzanAmount, 2) }}
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1; {{ $totalProfitAmount < 0 ? 'color: #dc2626;' : '' }}">
                        {{ round($totalProfitAmount, 2) }}
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1;">
                        {{ round($totalDr, 2) }}
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1;">
                        {{ round($totalCr, 2) }}
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #f1f5f9; border: 1px solid #cbd5e1; {{ $closingBal < 0 ? 'color: #dc2626;' : '' }}">
                        {{ round($closingBal, 2) }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>

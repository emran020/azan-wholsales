<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    <table>
        <tr>
            <th colspan="9" style="font-weight: bold; text-align: center; font-size: 16px;">
                Quotations List
            </th>
        </tr>
        <tr>
            <td colspan="9" style="text-align: center; font-size: 11px;">
                Exported on: {{ date('Y-m-d H:i:s') }}
            </td>
        </tr>
        <tr>
            <th colspan="9"></th>
        </tr>
        <tr style="background-color: #e8e8e8;">
            <th style="font-weight: bold; border: 1px solid #000; text-align: center;">No.</th>
            <th style="font-weight: bold; border: 1px solid #000;">Date</th>
            <th style="font-weight: bold; border: 1px solid #000;">Reference No</th>
            <th style="font-weight: bold; border: 1px solid #000;">Biller</th>
            <th style="font-weight: bold; border: 1px solid #000;">Customer</th>
            <th style="font-weight: bold; border: 1px solid #000;">Supplier</th>
            <th style="font-weight: bold; border: 1px solid #000;">Warehouse</th>
            <th style="font-weight: bold; border: 1px solid #000; text-align: right;">Total Amount (BDT)</th>
            <th style="font-weight: bold; border: 1px solid #000; text-align: center;">Status</th>
        </tr>
        @php $grandTotal = 0; @endphp
        @forelse ($quotes as $quote)
            @php $grandTotal += (float) $quote->total_amount; @endphp
            <tr>
                <td style="border: 1px solid #ddd; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #ddd;">{{ $quote->quotation_date }}</td>
                <td style="border: 1px solid #ddd;">{{ $quote->reference_no }}</td>
                <td style="border: 1px solid #ddd;">{{ $quote->biller ? ucfirst($quote->biller->name) : '' }}</td>
                <td style="border: 1px solid #ddd;">{{ $quote->customer ? ucfirst($quote->customer->name) : '' }}</td>
                <td style="border: 1px solid #ddd;">{{ $quote->supplier ? ucfirst($quote->supplier->name) : '' }}</td>
                <td style="border: 1px solid #ddd;">{{ $quote->warehouse ? ucfirst($quote->warehouse->name) : '' }}</td>
                <td style="border: 1px solid #ddd; text-align: right;">{{ number_format($quote->total_amount, 2) }}</td>
                <td style="border: 1px solid #ddd; text-align: center;">
                    @if ($quote->order_status == 1)
                        Pending
                    @elseif($quote->order_status == 2)
                        Sent
                    @else
                        {{ $quote->order_status }}
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; border: 1px solid #ddd;">No quotations found</td>
            </tr>
        @endforelse
        <tr style="font-weight: bold; background-color: #f2f2f2;">
            <td colspan="7" style="text-align: right; border: 1px solid #000; font-weight: bold;">Grand Total:</td>
            <td style="text-align: right; border: 1px solid #000; font-weight: bold;">{{ number_format($grandTotal, 2) }}</td>
            <td style="border: 1px solid #000;"></td>
        </tr>
    </table>
</body>
</html>


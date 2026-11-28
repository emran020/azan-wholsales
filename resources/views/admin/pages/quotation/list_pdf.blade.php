<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Quotations List</title>
    <style>
        @page {
            margin: 25px 20px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.2;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #222;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 5px 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 10px;
            color: #111;
        }
        tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .status-pending {
            color: #31708f;
            font-weight: bold;
        }
        .status-sent {
            color: #3c763d;
            font-weight: bold;
        }
        .footer-table {
            font-weight: bold;
            background-color: #eee !important;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Quotations List</h2>
        <p>Generated on: {{ date('d M Y, h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">No.</th>
                <th style="width: 70px;">Date</th>
                <th style="width: 100px;">Reference No</th>
                <th>Biller</th>
                <th>Customer</th>
                <th>Supplier</th>
                <th>Warehouse</th>
                <th style="width: 90px;" class="text-right">Total (BDT)</th>
                <th style="width: 55px;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse ($quotes as $quote)
                @php $grandTotal += (float) $quote->total_amount; @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $quote->quotation_date }}</td>
                    <td>{{ $quote->reference_no }}</td>
                    <td>{{ $quote->biller ? ucfirst($quote->biller->name) : '-' }}</td>
                    <td>{{ $quote->customer ? ucfirst($quote->customer->name) : '-' }}</td>
                    <td>{{ $quote->supplier ? ucfirst($quote->supplier->name) : '-' }}</td>
                    <td>{{ $quote->warehouse ? ucfirst($quote->warehouse->name) : '-' }}</td>
                    <td class="text-right">{{ number_format($quote->total_amount, 2) }}</td>
                    <td class="text-center">
                        @if ($quote->order_status == 1)
                            <span class="status-pending">Pending</span>
                        @elseif($quote->order_status == 2)
                            <span class="status-sent">Sent</span>
                        @else
                            {{ $quote->order_status }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No quotations found</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="footer-table">
                <td colspan="7" class="text-right"><strong>Grand Total:</strong></td>
                <td class="text-right"><strong>{{ number_format($grandTotal, 2) }}</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>


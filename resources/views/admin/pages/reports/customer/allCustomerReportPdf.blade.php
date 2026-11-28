<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Customer Report</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 5px;
            font-size: 11px;
            line-height: 1.4;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding-bottom: 5px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .header-table td {
            padding: 0;
            vertical-align: top;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #428BCA;
        }

        .company-info {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            margin: 0;
            color: #428BCA;
            font-size: 20px;
            font-weight: normal;
        }

        .invoice-meta {
            text-align: right;
            font-size: 10px;
            color: #555;
            margin-top: 3px;
        }

        .divider {
            border-bottom: 2px solid #428BCA;
            margin-bottom: 12px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        .invoice-table th {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            padding: 6px 8px;
            font-weight: bold;
            font-size: 10px;
            text-align: left;
            color: #333;
        }

        .invoice-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            font-size: 10px;
        }

        .invoice-table tr.total-row td {
            font-weight: bold;
            background-color: #f9f9f9;
            font-size: 11px;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <!-- Top Header -->
        <table class="header-table">
            <tr>
                <td>
                    @if((isset($start_date) && $start_date) || (isset($end_date) && $end_date) || (isset($warehouse) && $warehouse) || (isset($payment_status) && $payment_status))
                        <div style="margin-top: 15px;">
                            @if(isset($start_date) && $start_date)
                                <p style="margin: 2px 0;"><strong>Start Date:</strong>
                                    {{ \Carbon\Carbon::parse($start_date)->format('d-m-Y') }}
                                </p>
                            @endif
                            @if(isset($end_date) && $end_date)
                                <p style="margin: 2px 0;"><strong>End Date:</strong>
                                    {{ \Carbon\Carbon::parse($end_date)->format('d-m-Y') }}
                                </p>
                            @endif
                            @if(isset($warehouse) && $warehouse)
                                <p style="margin: 2px 0;"><strong>Warehouse:</strong> {{ $warehouse }}</p>
                            @endif
                            @if(isset($payment_status) && $payment_status)
                                <p style="margin: 2px 0;"><strong>Payment Status:</strong> {{ ucfirst($payment_status) }}</p>
                            @endif
                        </div>
                    @endif
                </td>
                <td class="invoice-title">
                    <h1>ALL CUSTOMER REPORT</h1>
                    <div class="invoice-meta">
                        <strong>Date:</strong> {{ date('d M, Y') }}
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        @php
            $total_sales = 0;
            $grand_total_amount = 0;
            $paid_total_amount = 0;
            $total_due = 0;
            $total_advance = 0;
        @endphp

        <!-- Report Table -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Phone & Email</th>
                    <th>Total Sales</th>
                    <th>Total Amount</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>Advance</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['customer_report'] as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ ucfirst($item->name) }}</td>
                        <td>{{ $item->phone ? $item->phone : '' }} <br />
                            {{ $item->email ? $item->email : '' }}
                        </td>
                        <td>
                            {{ $item->product_order ? number_format($item->product_order->total_sales, 2) : '0.00' }}
                            @php
                                $total_sales += $item->product_order ? $item->product_order->total_sales : 0;
                            @endphp
                        </td>
                        <td>
                            {{ $item->product_order ? number_format($item->product_order->grand_total_amount, 2) : '0.00' }}
                            @php
                                $grand_total_amount += $item->product_order ? $item->product_order->grand_total_amount : 0;
                            @endphp
                        </td>
                        <td>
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
                        <td>
                            {{ number_format($due, 2) }}
                        </td>
                        <td>
                            {{ number_format($advance, 2) }}
                        </td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="3">Total :</td>
                    <td>{{ number_format($total_sales, 2) }}</td>
                    <td>{{ number_format($grand_total_amount, 2) }}</td>
                    <td>{{ number_format($paid_total_amount, 2) }}</td>
                    <td>{{ number_format($total_due, 2) }}</td>
                    <td>{{ number_format($total_advance, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
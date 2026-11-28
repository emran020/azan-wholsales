<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Receipt #{{ $payment->reference_no ?? $payment->id ?? '' }}</title>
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

        .header-table,
        .details-table {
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

        .info-header {
            background-color: #428BCA;
            color: white;
            padding: 4px 8px;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }

        .details-table td {
            width: 50%;
            vertical-align: top;
            padding: 0 10px 0 0;
        }

        .details-table td.right-col {
            padding: 0 0 0 10px;
        }

        .info-box {
            border: 1px solid #ddd;
            min-height: 75px;
        }

        .info-content {
            padding: 6px 8px;
            font-size: 10px;
            line-height: 1.4;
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

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    @php
    $copies = ['Office Copy', 'Warehouse Copy'];
    @endphp

    @foreach ($copies as $copy)
    <div class="invoice-box">

        <!-- Copy Label -->
        <div style="text-align: left; margin-bottom: 10px; min-height: 28px;">
            @if ($copy !== 'Warehouse Copy')
                <strong style="font-size: 16px; border: 1px dashed #333; padding: 5px 15px;">
                    {{ $copy }}
                </strong>
            @endif
        </div>

        <!-- Top Header -->
        <table class="header-table">
            <tr>
                <td>
                    <div class="logo">{{ $payment->customer->name ?? 'N/A' }}</div>
                    <div class="company-info">
                        {{ $payment->customer->customer_address->address ?? 'N/A' }}<br>
                        {{ $payment->customer->customer_address->district->district_name ?? 'N/A' }}
                        ,
                        {{ $payment->customer->customer_address->area->name ?? 'N/A' }}<br>
                        Phone: {{ $payment->customer->phone ?? 'N/A' }} |
                        Email: {{ $payment->customer->email ?? 'N/A' }}
                    </div>
                </td>
                <td class="invoice-title">
                    <h1>RECEIPT</h1>
                    <div class="invoice-meta">
                        <strong>Received By:</strong> {{ $payment->user->name ?? 'N/A' }}<br>
                        <strong>Date:</strong> {{ date('d M, Y', strtotime($payment->date)) }}<br>
                        <strong>Status:</strong> PAID
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Details Grid -->
        <table class="details-table">
            <tr>
                <td>
                    <div class="info-header">Customer Details</div>
                    <div class="info-box">
                        <div class="info-content">
                            <strong>{{ $payment->customer->name ?? 'N/A' }}</strong><br>

                            @if(!empty($payment->customer->address))
                            {{ $payment->customer->address }}<br>
                            @endif

                            @if(!empty($payment->customer->phone))
                            Phone: {{ $payment->customer->phone }}<br>
                            @endif

                            @if(!empty($payment->customer->email))
                            Email: {{ $payment->customer->email }}
                            @endif
                        </div>
                    </div>
                </td>

                <td class="right-col">
                    <div class="info-header">Payment Summary</div>
                    <div class="info-box">
                        <div class="info-content">
                            <strong>Paid By:</strong> {{ $payment->paid_by ?? 'N/A' }}<br>
                            <strong>Amount Paid:</strong> {{ number_format($payment->amount, 2) }} BDT<br>
                            <strong>Reference:</strong> {{ $payment->reference_no ?? 'PAY-' . date('Ymd', strtotime($payment->date)) . '-' . strtoupper(substr($payment->id, -6)) }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Receipt Table -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="width: 10%;">SL</th>
                    <th style="width: 50%;">Description</th>
                    <th style="width: 20%; text-align: right;">Paid By</th>
                    <th style="width: 20%; text-align: right;">Paid Amount</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>

                    <td>
                        Customer Payment Receipt<br>

                        <small style="color: #666;">
                            Payment processed on
                            {{ date('d M, Y', strtotime($payment->date)) }}

                            @if($copy === 'Office Copy' && !empty($payment->note))
                            <br>Note: {{ $payment->note }}
                            @endif
                        </small>
                    </td>

                    <td style="text-align: right;">
                        {{ $payment->paid_by ?? 'N/A' }}
                    </td>

                    <td style="text-align: right;">
                        {{ number_format($payment->amount, 2) }} BDT
                    </td>
                </tr>

                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">
                        Total Amount Paid:
                    </td>

                    <td style="text-align: right;">
                        {{ number_format($payment->amount, 2) }} BDT
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Signature Section -->
        <table style="width: 100%; margin-top: 30px; border-collapse: collapse; border: none;">
            <tr>
                <td style="width: 45%; text-align: left; border: none; padding: 0;">
                    <div style="border-top: 1px solid #000; width: 180px; margin-bottom: 5px;"></div>
                    <span style="font-size: 13px; font-weight: bold; color: #555;">Customer Signature</span>
                </td>
                <td style="width: 10%; border: none; padding: 0;"></td>
                <td style="width: 45%; text-align: right; border: none; padding: 0;">
                    <div style="border-top: 1px solid #000; width: 180px; margin-bottom: 5px; margin-left: auto;"></div>
                    <span style="font-size: 13px; font-weight: bold; color: #555;">Authorized Signature</span>
                </td>
            </tr>
        </table>
    </div>

    @if (!$loop->last)
    <div style="margin-top: 20%;
            border-top: 1px dashed #999;
            margin: 15px 0;
        "></div>
    @endif
    @endforeach
</body>

</html>

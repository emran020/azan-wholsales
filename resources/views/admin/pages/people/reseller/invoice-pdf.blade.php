<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reseller Invoice</title>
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
    <div class="invoice-box">
        <!-- Top Header -->
        <table class="header-table">
            <tr>
                <td>
                    <div class="logo">
                        @php
                            $image_path = public_path('admin/warehouses/azan-logo.png');
                            $image_data = file_exists($image_path) ? base64_encode(file_get_contents($image_path)) : null;
                            $image_src = $image_data ? 'data:image/png;base64,' . $image_data : asset('admin/warehouses/azan-logo.png');
                        @endphp
                        <img src="{{ $image_src }}" style="width:100px" /><br />
                        <span style="font-size: 12px; font-weight: normal; color: #333; line-height: 1.2;">
                            Phone:+8801823119955<br />
                            Date:{{ $invoice->created_at }}
                        </span>
                    </div>
                    <div class="company-info">

                    </div>
                </td>
                <td class="invoice-title">
                    <h1>RESELLER INVOICE</h1>
                    <div class="invoice-meta">
                        <strong>Date:</strong> {{ date('d M, Y', strtotime($invoice->created_at)) }}
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Details Grid -->
        <table class="details-table">
            <tr>
                <td>
                    <div class="info-header">Reseller Details</div>
                    <div class="info-box">
                        <div class="info-content">
                            <strong>{{ $invoice->reseller->name ?? 'N/A' }}</strong><br>
                            @if(isset($invoice->resellerStore))
                                Store Name: {{ $invoice->resellerStore->store_name }}<br>
                                Phone: {{ $invoice->resellerStore->store_phone }}<br>
                                Address: {{ $invoice->resellerStore->store_address }}
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Receipt Table -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">SL</th>
                    <th style="width: 15%; text-align: center;">Order Id</th>
                    <th style="width: 30%;">Product Name</th>
                    <th style="width: 15%;">Sku</th>
                    <th style="width: 10%; text-align: right;">Price</th>
                    <th style="width: 10%; text-align: center;">Qty</th>
                    <th style="width: 15%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_amount = 0;
                    $total_qty = 0;
                @endphp
                @foreach ($orderDetails as $key => $orderDetail_data)
                    @php
                        $total_amount += $orderDetail_data['total_amount'];
                        $total_qty += $orderDetail_data['quantity'];
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $key + 1 }}</td>
                        <td style="text-align: center;">{{ $orderDetail_data['product_order_id'] }}</td>
                        <td>{{ $orderDetail_data['product_name'] }}</td>
                        <td>{{ $orderDetail_data['product_sku'] }}</td>
                        <td style="text-align: right;">{{ number_format((float) $orderDetail_data['price'], 2) }}</td>
                        <td style="text-align: center;">{{ $orderDetail_data['quantity'] }}</td>
                        <td style="text-align: right;">{{ number_format((float) $orderDetail_data['total_amount'], 2) }}
                        </td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="5" style="text-align: right;">Sub Total:</td>
                    <td style="text-align: center;">{{ $total_qty }}</td>
                    <td style="text-align: right;">{{ number_format($total_amount, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="6" style="text-align: right;">Delivery Amount:</td>
                    <td style="text-align: right;">{{ number_format($invoice->delivery_amount, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="6" style="text-align: right;">Grand Total:</td>
                    <td style="text-align: right;">{{ number_format(($total_amount + $invoice->delivery_amount), 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Signature Section -->
        <table style="width: 100%; margin-top: 30px; border-collapse: collapse; border: none;">
            <tr>
                <td style="width: 45%; text-align: left; border: none; padding: 0;">
                    <div style="border-top: 1px solid #000; width: 180px; margin-bottom: 5px;"></div>
                    <span style="font-size: 13px; font-weight: bold; color: #555;">Receiver Signature</span>
                </td>
                <td style="width: 10%; border: none; padding: 0;"></td>
                <td style="width: 45%; text-align: right; border: none; padding: 0;">
                    <div style="border-top: 1px solid #000; width: 180px; margin-bottom: 5px; margin-left: auto;"></div>
                    <span style="font-size: 13px; font-weight: bold; color: #555;">Authorized Signature</span>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
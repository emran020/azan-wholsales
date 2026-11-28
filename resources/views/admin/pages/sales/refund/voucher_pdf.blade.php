<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Refund Voucher - {{ $refund->refund_invoice }}</title>
<style>
    @page {
        margin: 10mm 12mm 10mm 12mm;
    }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 8.5pt;
        color: #1e293b;
        margin: 0;
        padding: 0;
    }
    .header-table {
        width: 100%;
        border-collapse: collapse;
        border-bottom: 2px solid #0f172a;
        padding-bottom: 6px;
        margin-bottom: 10px;
    }
    .header-table td {
        vertical-align: middle;
    }
    .brand-title {
        font-size: 15pt;
        font-weight: bold;
        color: #0f172a;
        text-transform: uppercase;
        margin: 0;
    }
    .brand-subtitle {
        font-size: 9pt;
        color: #2563eb;
        font-weight: 600;
    }
    .voucher-title-box {
        text-align: right;
    }
    .voucher-title {
        font-size: 13pt;
        font-weight: bold;
        color: #b91c1c;
        text-transform: uppercase;
    }
    .meta-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .meta-table td {
        padding: 5px 8px;
        vertical-align: top;
        font-size: 8pt;
    }
    .meta-table strong {
        color: #0f172a;
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }
    .data-table th {
        background-color: #1e293b;
        color: #ffffff;
        padding: 6px 8px;
        text-align: left;
        font-size: 8pt;
        border: 1px solid #0f172a;
    }
    .data-table td {
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        font-size: 8pt;
    }
    .amount-highlight {
        font-size: 12pt;
        font-weight: bold;
        color: #047857;
    }
    .signatures-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 35px;
    }
    .signatures-table td {
        width: 33.33%;
        text-align: center;
        vertical-align: bottom;
    }
    .sig-line {
        border-top: 1px dashed #64748b;
        width: 80%;
        margin: 0 auto;
        padding-top: 4px;
        font-size: 7.5pt;
        color: #475569;
        font-weight: 600;
    }
    .footer-note {
        margin-top: 15px;
        font-size: 7pt;
        color: #94a3b8;
        text-align: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 4px;
    }
</style>
</head>
<body>

<table class="header-table">
    <tr>
        <td style="width: 55%;">
            <div class="brand-title">Eurasia Supplies</div>
            <div class="brand-subtitle">Warehouse: {{ $refund->warehouse->name ?? 'Main Warehouse' }}</div>
        </td>
        <td class="voucher-title-box" style="width: 45%;">
            <div class="voucher-title">CUSTOMER {{ strtoupper($refund->fund_type ?? 'REFUND') }} VOUCHER</div>
            <div style="font-size: 9pt; font-weight: bold; color: #0f172a;">Voucher No: {{ $refund->refund_invoice }}</div>
            <div style="font-size: 8pt; color: #64748b;">Date: {{ \Carbon\Carbon::parse($refund->date)->format('d F, Y') }}</div>
        </td>
    </tr>
</table>

<table class="meta-table">
    <tr>
        <td style="width: 50%;">
            <strong>Order Reference:</strong> {{ $refund->order->reference_no ?? ('Order #' . $refund->order_id) }}<br>
            <strong>Customer Name:</strong> {{ $refund->customer->name ?? 'Retail Customer' }}<br>
            <strong>Customer Phone:</strong> {{ $refund->customer->phone ?? 'N/A' }}
        </td>
        <td style="width: 50%;">
            <strong>Sales Channel:</strong> {{ $refund->delivery_method == 1 ? 'Reseller Dropship' : 'Direct Retail' }}<br>
            @if($refund->delivery_method == 1 && $refund->reseller)
                <strong>Reseller:</strong> {{ $refund->reseller->name ?? 'N/A' }} ({{ $refund->reseller->phone ?? '' }})<br>
            @endif
            <strong>Disbursed By:</strong> {{ $refund->creator->name ?? 'System Admin' }}
        </td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 40%;">Description & Reason</th>
            <th style="width: 25%;">Payment Method</th>
            <th style="width: 20%;">Trx Reference / Details</th>
            <th style="width: 15%; text-align: right;">Amount (BDT)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <strong>Customer {{ ucfirst($refund->fund_type ?? 'Refund') }}</strong>
                @if($refund->refund_type)
                    [{{ strtoupper(str_replace('_', ' ', $refund->refund_type)) }}]
                @endif
                <br>
                <small style="color: #64748b;">Remarks: {{ $refund->reason ?: 'Customer ' . ($refund->fund_type ?? 'refund') . ' processed for order #' . $refund->order_id }}</small>
            </td>
            <td>
                {{ $refund->payment_method ? ucfirst($refund->payment_method) : 'N/A' }}
                @if($refund->bank_name)
                    <br><small style="color: #64748b;">Bank: {{ $refund->bank_name }}</small>
                @endif
                @if($refund->account_number)
                    <br><small style="color: #64748b;">A/C: {{ $refund->account_number }}</small>
                @endif
            </td>
            <td>
                {{ $refund->transaction_reference ?: 'N/A' }}
            </td>
            <td style="text-align: right;" class="amount-highlight">
                ৳{{ number_format($refund->customer_refund_amount, 2) }}
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold; background: #f8fafc;">
                Total Refund Disbursed:
            </td>
            <td style="text-align: right; font-weight: bold; background: #f8fafc;" class="amount-highlight">
                ৳{{ number_format($refund->customer_refund_amount, 2) }}
            </td>
        </tr>
    </tbody>
</table>

<table class="signatures-table">
    <tr>
        <td>
            <div class="sig-line">Prepared / Disbursed By</div>
        </td>
        <td>
            <div class="sig-line">Customer / Receiver Signature</div>
        </td>
        <td>
            <div class="sig-line">Manager / Authorized Signature</div>
        </td>
    </tr>
</table>

<div class="footer-note">
    This document serves as an official proof of cash/fund refund. Generated automatically by Eurasia Super Admin system on {{ date('d-M-Y H:i') }}.
</div>

</body>
</html>

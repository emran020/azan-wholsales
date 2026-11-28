<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Combo Sales Report - {{ $product->name }}</title>
    <link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header-section {
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 5px 0;
            color: #1a5276;
        }
        .meta-info {
            font-size: 10px;
            color: #555;
            margin-bottom: 5px;
        }
        .filters-info {
            font-size: 9px;
            background: #f8f9fa;
            padding: 6px 10px;
            border-radius: 4px;
            margin-top: 5px;
            border: 1px solid #eee;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9px;
        }
        table th {
            background-color: #f2f4f8;
            color: #333;
            font-weight: bold;
            text-align: center;
            padding: 6px 4px;
            border: 1px solid #ccc;
        }
        table td {
            padding: 5px 4px;
            border: 1px solid #ddd;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-info {
            display: inline-block;
            margin-right: 12px;
        }
    </style>
</head>
<body>
    <div class="header-section">
        <div class="header-title">Product Combo Sales Report</div>
        <div class="meta-info">
            <strong>Parent Product:</strong> {{ $product->name }} &nbsp;|&nbsp;
            <strong>SKU:</strong> {{ $product->sku }} &nbsp;|&nbsp;
            <strong>Generated On:</strong> {{ date('d-m-Y H:i A') }}
        </div>
        @php
            $hasFilters = !empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['warehouse_id']) || !empty($filters['status']);
        @endphp
        @if ($hasFilters)
            <div class="filters-info">
                <strong>Applied Filters:</strong> &nbsp;
                @if (!empty($filters['start_date']))
                    <span class="badge-info"><strong>From:</strong> {{ $filters['start_date'] }}</span>
                @endif
                @if (!empty($filters['end_date']))
                    <span class="badge-info"><strong>To:</strong> {{ $filters['end_date'] }}</span>
                @endif
                @if (!empty($filters['status']))
                    <span class="badge-info"><strong>Status:</strong> {{ $filters['status'] }}</span>
                @endif
            </div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 4%;">SL</th>
                <th style="width: 10%;">Date</th>
                <th style="width: 12%;">Reference No</th>
                <th style="width: 14%;">Customer</th>
                <th style="width: 14%;">Combo Product</th>
                <th style="width: 8%;">Combo Qty</th>
                <th style="width: 8%;">Offer Multiplier</th>
                <th style="width: 10%;">Net Qty</th>
                <th style="width: 10%;">Price</th>
                <th style="width: 10%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalNetQty = 0;
                $totalAmount = 0;
            @endphp
            @forelse ($data as $index => $item)
                @php
                    $multiplier = isset($comboProducts[$item->product_id]) ? ($comboProducts[$item->product_id]->offer_quantity ?? 1) : 1;
                    $netQty = $item->quantity * $multiplier;
                    $totalNetQty += $netQty;
                    $rowTotal = $item->total_amount ?: ($item->quantity * $item->price);
                    $totalAmount += $rowTotal;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ optional($item->order)->order_date }}</td>
                    <td>{{ optional($item->order)->reference_no ?? '-' }}</td>
                    <td>{{ optional(optional($item->order)->customer)->name ?? '-' }}</td>
                    <td>{{ $item->product_name ?? '-' }}</td>
                    <td class="text-center">{{ (float) $item->quantity }}</td>
                    <td class="text-center">&times; {{ $multiplier }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ (float) $netQty }}</td>
                    <td class="text-right">{{ number_format($item->price, 2) }}</td>
                    <td class="text-right">{{ number_format($rowTotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 20px;">No Combo Sales Records Found</td>
                </tr>
            @endforelse
        </tbody>
        @if (count($data) > 0)
            <tfoot>
                <tr style="font-weight: bold; background-color: #f2f4f8;">
                    <td colspan="7" class="text-right">Total Net Quantity</td>
                    <td class="text-center">{{ (float) $totalNetQty }}</td>
                    <td class="text-right">Total Amount:</td>
                    <td class="text-right">{{ number_format($totalAmount, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>


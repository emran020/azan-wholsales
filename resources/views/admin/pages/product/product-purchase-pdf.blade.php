<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Purchase Report - {{ $product->name }}</title>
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
        <div class="header-title">Product Purchase Report</div>
        <div class="meta-info">
            <strong>Product:</strong> {{ $product->name }} &nbsp;|&nbsp;
            <strong>SKU:</strong> {{ $product->sku }} &nbsp;|&nbsp;
            <strong>Generated On:</strong> {{ date('d-m-Y H:i A') }}
        </div>
        @php
            $hasFilters = !empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['warehouse_id']) || !empty($filters['supplier_id']);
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
            </div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 4%;">SL</th>
                <th style="width: 10%;">Date</th>
                <th style="width: 16%;">Purchase Reference</th>
                <th style="width: 16%;">Supplier</th>
                <th style="width: 12%;">Warehouse</th>
                <th style="width: 8%;">Quantity</th>
                <th style="width: 10%;">Previous Cost</th>
                <th style="width: 10%;">Cost Price</th>
                <th style="width: 14%;">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalQty = 0;
                $totalAmount = 0;
            @endphp
            @forelse ($data as $index => $item)
                @php
                    $totalQty += $item->quantity;
                    $totalAmount += $item->total_cost ?: ($item->quantity * $item->purchase_cost);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->purchase_date ?? optional($item->purchase)->purchase_date ?? '-' }}</td>
                    <td class="text-center">
                        @if ($item->purchase)
                            @php
                                $extrastr = strlen($item->purchase->id) < 6 ? substr('000000', 0, floor(6 - strlen($item->purchase->id))) : '';
                            @endphp
                            PRS-{{ date('Ymd', strtotime($item->purchase_date ?? $item->purchase->purchase_date)) . '-' . $extrastr . $item->purchase->id }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ optional(optional($item->purchase)->supplier)->name ?? (optional($item->supplier)->name ?? '-') }}</td>
                    <td>{{ optional($item->warehouse)->name ?? '-' }}</td>
                    <td class="text-center">{{ (float) $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->previous_average_cost ?: 0, 2) }}</td>
                    <td class="text-right">{{ number_format($item->purchase_cost, 2) }}</td>
                    <td class="text-right">{{ number_format($item->total_cost ?: ($item->quantity * $item->purchase_cost), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px;">No Purchase Records Found</td>
                </tr>
            @endforelse
        </tbody>
        @if (count($data) > 0)
            <tfoot>
                <tr style="font-weight: bold; background-color: #f2f4f8;">
                    <td colspan="5" class="text-right">Total</td>
                    <td class="text-center">{{ (float) $totalQty }}</td>
                    <td></td>
                    <td class="text-right">Total Cost:</td>
                    <td class="text-right">{{ number_format($totalAmount, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>

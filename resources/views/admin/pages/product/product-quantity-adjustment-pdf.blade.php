<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Quantity Adjustment Report - {{ $product->name }}</title>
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
        table td p {
            margin: 0;
            padding: 0;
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
        <div class="header-title">Product Quantity Adjustment / Damages Report</div>
        <div class="meta-info">
            <strong>Product:</strong> {{ $product->name }} &nbsp;|&nbsp;
            <strong>SKU:</strong> {{ $product->sku }} &nbsp;|&nbsp;
            <strong>Generated On:</strong> {{ date('d-m-Y H:i A') }}
        </div>
        @php
            $hasFilters = !empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['warehouse_id']) || !empty($filters['type']);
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
                @if (!empty($filters['type']))
                    <span class="badge-info"><strong>Type:</strong> {{ ucfirst($filters['type']) }}</span>
                @endif
            </div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 5%;">SL</th>
                <th style="width: 15%;">Date</th>
                <th style="width: 20%;">Reference No</th>
                <th style="width: 20%;">Adjusted By</th>
                <th style="width: 15%;">Type</th>
                <th style="width: 10%;">Quantity</th>
                <th style="width: 15%;">Note</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalAddition = 0;
                $totalSubtraction = 0;
            @endphp
            @forelse ($data as $index => $item)
                @php
                    if ($item->type == 'addition') {
                        $totalAddition += $item->quantity;
                    } else {
                        $totalSubtraction += $item->quantity;
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ optional($item->quantity_adjustment)->date ?? '-' }}</td>
                    <td class="text-center">{{ optional($item->quantity_adjustment)->reference_no ?? '-' }}</td>
                    <td>{{ optional(optional($item->quantity_adjustment)->user)->name ?? '-' }}</td>
                    <td class="text-center">
                        @if ($item->type == 'addition')
                            <span style="color: #27ae60; font-weight: bold;">Addition</span>
                        @else
                            <span style="color: #c0392b; font-weight: bold;">Subtraction</span>
                        @endif
                    </td>
                    <td class="text-center" style="font-weight: bold;">
                        {{ $item->type == 'addition' ? '+' : '-' }}{{ (float) $item->quantity }}
                    </td>
                    <td>{!! optional($item->quantity_adjustment)->note ?? '-' !!}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">No Adjustment Records Found</td>
                </tr>
            @endforelse
        </tbody>
        @if (count($data) > 0)
            <tfoot>
                <tr style="font-weight: bold; background-color: #f2f4f8;">
                    <td colspan="4" class="text-right">Total Addition: +{{ (float)$totalAddition }} &nbsp;|&nbsp; Total Subtraction: -{{ (float)$totalSubtraction }}</td>
                    <td class="text-right">Net Adjustment:</td>
                    <td class="text-center">{{ (float)($totalAddition - $totalSubtraction) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>

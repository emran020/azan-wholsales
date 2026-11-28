<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Stock History - {{ $product->name }}</title>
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
        <div class="header-title">Product Stock History Report</div>
        <div class="meta-info">
            <strong>Product:</strong> {{ $product->name }} &nbsp;|&nbsp;
            <strong>SKU:</strong> {{ $product->sku }} &nbsp;|&nbsp;
            <strong>Generated On:</strong> {{ date('d-m-Y H:i A') }}
        </div>
        @php
            $hasFilters = !empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['warehouse_id']) || !empty($filters['reference_type']) || !empty($filters['action']);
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
                @if (!empty($filters['reference_type']))
                    <span class="badge-info"><strong>Type:</strong> {{ ucfirst($filters['reference_type']) }}</span>
                @endif
                @if (!empty($filters['action']))
                    <span class="badge-info"><strong>Action:</strong> {{ ucfirst($filters['action']) }}</span>
                @endif
            </div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 4%;">SL</th>
                <th style="width: 11%;">Date</th>
                <th style="width: 9%;">Ref ID</th>
                <th style="width: 10%;">Ref Type</th>
                <th style="width: 8%;">Action</th>
                <th style="width: 13%;">Customer / Supplier</th>
                <th style="width: 10%;">Biller</th>
                <th style="width: 8%;">Old Qty</th>
                <th style="width: 9%;">Change Qty</th>
                <th style="width: 9%;">Current Qty</th>
                <th style="width: 9%;">Warehouse</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($histories as $index => $history)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $history->created_at ? $history->created_at->format('d-m-Y H:i') : '-' }}</td>
                    <td class="text-center">{{ $history->reference_id }}</td>
                    <td class="text-center">{{ ucfirst($history->reference_type) }}</td>
                    <td class="text-center">{{ $history->action == 'store' ? 'Create' : ucfirst($history->action) }}</td>
                    <td>
                        @if ($history->reference_type != 'purchase' && $history->reference_type != 'transfer' && !$history->purchase && $history->reference_type != 'adjustment')
                            {{ optional(optional($history->sale)->customer)->name ?? '-' }}
                        @elseif($history->purchase && $history->purchase->supplier)
                            {{ $history->purchase->supplier->name ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $history->biller->name ?? '-' }}</td>
                    <td class="text-center">{{ (float) $history->old_quantity }}</td>
                    <td class="text-center">
                        @php
                            $qtyDiff = $history->current_quantity - $history->old_quantity;
                        @endphp
                        @if ($qtyDiff > 0)
                            <span style="color: #27ae60; font-weight: bold;">+{{ (float) $history->change_quantity }}</span>
                        @elseif($qtyDiff < 0)
                            <span style="color: #c0392b; font-weight: bold;">-{{ (float) $history->change_quantity }}</span>
                        @else
                            <span>{{ (float) $history->change_quantity }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ (float) $history->current_quantity }}</td>
                    <td class="text-center">{{ $history->warehouse->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 20px;">No Stock History Records Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>


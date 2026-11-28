<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">
<style>
    @page {
        margin: 15px 12px;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
    }

    .mr {
        margin: 0;
    }

    .report-header {
        margin-bottom: 10px;
        border-bottom: 2px solid #428BCA;
        padding-bottom: 6px;
    }

    .report-title {
        font-size: 16px;
        font-weight: bold;
        color: #428BCA;
        margin: 0 0 6px 0;
        text-align: center;
    }

    .filter-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
        margin-bottom: 4px;
    }

    .filter-table td {
        border: 1px solid #ddd;
        padding: 4px 6px;
        background-color: #f9f9f9;
        color: #333;
    }

    .filter-label {
        font-weight: bold;
        color: #428BCA;
    }

    #example {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 9px;
    }

    #example th,
    #example td {
        padding: 3px 4px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        vertical-align: middle;
    }

    #example th {
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="mr">
    <div class="report-header">
        <div class="report-title">Inventory Report</div>
        @if (!empty($filterInfo))
            <table class="filter-table">
                <tr>
                    <td><span class="filter-label">Product:</span> {{ $filterInfo['product'] }}</td>
                    <td><span class="filter-label">Category:</span> {{ $filterInfo['category'] }}</td>
                    <td><span class="filter-label">Brand:</span> {{ $filterInfo['brand'] }}</td>
                    <td>
                        <span class="filter-label">Warehouse:</span> {{ $filterInfo['warehouse'] }}
                        @if (!empty($filterInfo['sub_warehouse']))
                            ({{ $filterInfo['sub_warehouse'] }})
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><span class="filter-label">View Mode:</span> {{ $filterInfo['view_mode'] }}</td>
                    <td><span class="filter-label">Quantity Sort:</span> {{ $filterInfo['quantity_sort'] }}</td>
                    <td colspan="2"><span class="filter-label">Generated At:</span> {{ $filterInfo['generated_at'] }}</td>
                </tr>
            </table>
        @endif
    </div>

    <table id="example" class="table table-striped table-bordered table-condensed table-hover reports-table">
        <thead>
            <tr>
                <th style="width: 3%;">SL</th>
                <th style="width: 8%;">Product SKU</th>
                <th style="width: {{ request()->group_by ? '23%' : '16%' }};">Product Name</th>
                <th style="width: 7%;">Brand</th>
                <th style="width: 5%;">Color</th>
                <th style="width: 4%;">Size</th>
                @if (!request()->group_by)
                    <th style="width: 7%;">Warehouse</th>
                @endif
                <th style="width: 6%;">Wholesale Price</th>
                <th style="width: 7%;">Average Sale Price</th>
                <th style="width: 6%;">Last Sale Price</th>
                <th style="width: 6%;">Sale Price</th>
                <th style="width: 6%;">Cost Price</th>
                <th style="width: 6%;">Last Purchase</th>
                <th style="width: 5%;">Quantity</th>
                <th style="width: 8%;">Total</th>
            </tr>
        </thead>
        @php
            $total_quantity = 0;
            $total_price = 0;
        @endphp
        <tbody>
            @foreach ($data as $item)
                @php
                    if (request()->group_by) {
                        $display_price = $item->wholesale_price ?? 0;
                    } else {
                        $display_price = $item->price;
                        if (request()->sub_warehouse_id == 1) {
                            if (!empty($item->offer_start_date) && !empty($item->offer_end_date) && date('Y-m-d') >= date('Y-m-d', strtotime($item->offer_start_date)) && date('Y-m-d') <= date('Y-m-d', strtotime($item->offer_end_date))) {
                                $display_price = $item->offer_price;
                            }
                        } elseif (request()->sub_warehouse_id == 2) {
                            $display_price = $item->price_2;
                            if (!empty($item->offer_start_date_2) && !empty($item->offer_end_date_2) && date('Y-m-d') >= date('Y-m-d', strtotime($item->offer_start_date_2)) && date('Y-m-d') <= date('Y-m-d', strtotime($item->offer_end_date_2))) {
                                $display_price = $item->offer_price_2;
                            }
                        }
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->brand_name }}</td>
                    <td class="text-center">
                        {{ ucfirst($item->color_name) }}
                    </td>
                    <td class="text-center">
                        {{ ucfirst($item->size_name) }}
                    </td>
                    @if (!request()->group_by)
                        <td>{{ ucfirst($item->warehouse_name) }}</td>
                    @endif
                    <td class="text-right">{{ $item->wholesale_price ?? 0 }}</td>
                    <td class="text-right">{{ $item->avg_sale_price !== null ? number_format((float) $item->avg_sale_price, 2, '.', '') : 'N/A' }}</td>
                    <td class="text-right">{{ $item->last_sale_price ?? 'N/A' }}</td>
                    <td class="text-right">{{ $display_price }}</td>
                    <td class="text-right">{{ $item->cost_price }}</td>
                    <td class="text-right">{{ $item->last_purchase_cost ?? 'N/A' }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">
                        {{ number_format($item->cost_price * $item->quantity, 2) }}
                    </td>
                </tr>

                @php
                    $total_quantity += $item->quantity;
                    $total_price += $item->quantity * $item->cost_price;
                @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="{{ request()->group_by ? 12 : 13 }}" class="text-right">Total:</th>
                <th class="text-right">{{ $total_quantity }}</th>
                <th class="text-right">{{ number_format($total_price, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

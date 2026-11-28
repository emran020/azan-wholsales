<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>POS Sale Invoice #{{ $result->id }}</title>
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/icon.png" />
    <style type="text/css" media="all">
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            color: #000;
            background: #f3f4f6;
            font-variant-numeric: tabular-nums;
        }

        #wrapper {
            max-width: 480px;
            width: 100%;
            min-width: 250px;
            margin: 12px auto;
            background: #fff;
            padding: 12px 14px 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-radius: 4px;
        }

        .receipt-header {
            text-align: center;
            padding-bottom: 6px;
            border-bottom: 1px dashed #000;
        }

        .receipt-header img {
            max-height: 46px;
            max-width: 180px;
            width: auto;
            height: auto;
            margin: 0 auto 4px;
            display: block;
            object-fit: contain;
        }

        .store-name {
            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }

        .store-meta {
            font-size: 13px;
            line-height: 1.35;
            color: #111;
        }

        .store-meta p {
            margin: 0;
            display: inline;
        }

        .meta-grid {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
            font-size: 13.5px;
        }

        .meta-grid td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .meta-grid td.right {
            text-align: right;
            white-space: nowrap;
        }

        .meta-label {
            font-weight: 700;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 13.5px;
        }

        .items-table thead th {
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 2px;
            text-align: left;
        }

        .items-table thead th.num,
        .items-table tbody td.num {
            text-align: right;
            white-space: nowrap;
        }

        .items-table tbody tr.item-name-row td {
            padding: 5px 2px 0;
            font-weight: 600;
            font-size: 13.5px;
            line-height: 1.25;
        }

        .items-table tbody tr.item-detail-row td {
            padding: 1px 2px 5px;
            font-size: 13px;
            border-bottom: 1px dotted #999;
            color: #111;
        }

        .mrp-strike {
            font-size: 11.5px;
            color: #444;
            text-decoration: line-through;
            margin-left: 4px;
        }

        .disc-val {
            font-weight: 600;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 13.5px;
        }

        .summary-table td {
            padding: 2.5px 2px;
        }

        .summary-table td.num {
            text-align: right;
            white-space: nowrap;
        }

        .summary-table tr.grand-total td {
            font-size: 16px;
            font-weight: 800;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 2px;
        }

        .payment-bar {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 13px;
            border-bottom: 1px dashed #000;
        }

        .payment-bar td {
            padding: 4px 2px 5px;
        }

        .payment-bar td.center {
            text-align: center;
        }

        .payment-bar td.right {
            text-align: right;
        }

        .saved-banner {
            margin-top: 6px;
            padding: 5px 6px;
            border: 1px dashed #000;
            text-align: center;
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: 0.2px;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 6px;
            font-size: 12.5px;
            color: #222;
        }

        /* Screen-only action controls */
        #buttons {
            margin-top: 12px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
        }

        .action-row {
            display: flex;
            gap: 6px;
            margin-bottom: 8px;
        }

        .action-btn {
            flex: 1;
            display: inline-block;
            text-align: center;
            padding: 7px 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .btn-print {
            background: #2563eb;
            color: #fff;
        }

        .btn-create {
            background: #16a34a;
            color: #fff;
        }

        .btn-list {
            background: #e5e7eb;
            color: #111827;
        }

        .print-tip {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 3px;
            padding: 6px 8px;
            font-size: 9.5px;
            color: #4b5563;
            line-height: 1.35;
        }

        @media print {
            body {
                background: #fff !important;
            }

            #wrapper {
                max-width: 480px;
                width: 100%;
                min-width: 250px;
                margin: 0 auto;
                padding: 0;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print();">
    @php
        $warehouse = $result->warehouse;
        $whAddress = trim((string) ($warehouse?->address ?? ''));
        $whPhone = trim((string) ($warehouse?->phone ?? ''));
        $whName = ucfirst((string) ($warehouse?->name ?? ''));
        $logoUrl = '';

        if ($result->web_id == 1 && $result->warehouse_id == 1) {
            $whName = 'Saverspharma';
            $logoUrl = $warehouse?->photo ? media_url($warehouse->photo) : asset('admin') . '/warehouses/saverspharma.png';
        } elseif ($result->web_id == 2 && $result->warehouse_id == 1) {
            $whName = 'Eurasia Supplies';
            $logoUrl = asset('admin') . '/warehouses/eurasia_logo.png';
        } elseif ($warehouse?->photo) {
            $logoUrl = media_url($warehouse->photo);
        }

        $totalItemDiscount = 0.0;
        $totalNormalAmount = 0.0;
        $preparedItems = [];

        foreach ($result->order_items as $item) {
            $qty = (float) ($item->sale_quantity ?? $item->quantity ?? 0);
            $normalUnitPrice = (float) ($item->unit_price ?? 0);
            $saleUnitPrice = (float) ($item->price ?? 0);
            $lineTotal = (float) ($item->total_amount ?? ($qty * $saleUnitPrice));
            $itemDiscount = $normalUnitPrice > $saleUnitPrice
                ? round(($normalUnitPrice - $saleUnitPrice) * $qty, 2)
                : 0.0;

            $totalItemDiscount += $itemDiscount;
            $totalNormalAmount += ($normalUnitPrice > $saleUnitPrice ? $normalUnitPrice : $saleUnitPrice) * $qty;

            $preparedItems[] = [
                'name' => $item->product_name,
                'qty' => $qty,
                'normal_price' => $normalUnitPrice,
                'sale_price' => $saleUnitPrice,
                'discount' => $itemDiscount,
                'total' => $lineTotal,
            ];
        }

        $orderDiscount = (float) ($result->discount ?? 0) + (float) ($result->order_discount ?? 0);
        $couponDiscount = (float) ($result->coupon_discount ?? 0);
        $totalSaved = round($totalItemDiscount + $orderDiscount + $couponDiscount, 2);
    @endphp

    <div id="wrapper">
        <div id="receiptData">
            <div id="receipt-data">
                <div class="receipt-header">
                    @if($logoUrl !== '')
                        @if ($result->warehouse_id == 1)
                            @if($result->web_id == 1)
                                <img src="{{ asset('admin/warehouses/saverspharma.png') }}" alt="{{ $whName }}"
                                    onerror="this.style.display='none';">
                            @elseif($result->web_id == 2)
                                <img src="{{ asset('admin/warehouses/eurasia_logo.png') }}" alt="{{ $whName }}"
                                    onerror="this.style.display='none';">
                            @else
                                <img src="{{ $logoUrl }}" alt="{{ $whName }}" onerror="this.style.display='none';">
                            @endif
                        @else
                            <img src="{{ $logoUrl }}" alt="{{ $whName }}" onerror="this.style.display='none';">
                        @endif
                    @endif
                    <div class="store-name">{{ $whName }}</div>
                    <div class="store-meta">
                        @if($whAddress !== '')
                            {!! strip_tags($whAddress, '<br>') !!}
                        @endif
                        @if($whPhone !== '')
                            @if($whAddress !== '') &bull; @endif
                            Tel: {{ $whPhone }}
                        @endif
                    </div>
                </div>

                <table class="meta-grid">
                    <tr>
                        <td><span class="meta-label">Sale #:</span> {{ $result->id }}</td>
                        <td class="right"><span class="meta-label">Date:</span> {{ $result->order_date }}</td>
                    </tr>
                    <tr>
                        <td><span class="meta-label">Customer:</span>
                            {{ ucfirst($result->customer->name ?? 'Walk-in') }}
                        </td>
                        <td class="right"><span class="meta-label">By:</span> {{ ucfirst($result->user->name ?? '') }}
                        </td>
                    </tr>
                    @if(!empty($result->reference_no))
                        <tr>
                            <td colspan="2"><span class="meta-label">Ref:</span> {{ $result->reference_no }}</td>
                        </tr>
                    @endif
                </table>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Item / Qty &times; Rate</th>
                            <th class="num">Disc</th>
                            <th class="num">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($preparedItems as $idx => $item)
                            <tr class="item-name-row">
                                <td colspan="3">{{ $idx + 1 }}. {{ $item['name'] }}</td>
                            </tr>
                            <tr class="item-detail-row">
                                <td>
                                    {{ rtrim(rtrim(number_format($item['qty'], 2, '.', ''), '0'), '.') }} &times;
                                    {{ number_format($item['sale_price'], 2) }}
                                    @if($item['discount'] > 0)
                                        <span class="mrp-strike">{{ number_format($item['normal_price'], 2) }}</span>
                                    @endif
                                </td>
                                <td class="num disc-val">
                                    {{ $item['discount'] > 0 ? '-' . number_format($item['discount'], 2) : '0.00' }}
                                </td>
                                <td class="num">
                                    <strong>{{ number_format($item['total'], 2) }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <table class="summary-table">
                    <tr>
                        <td>Subtotal</td>
                        <td class="num">{{ number_format($result->sub_total, 2) }}</td>
                    </tr>
                    @if($result->shipping_charge > 0)
                        <tr>
                            <td>Shipping</td>
                            <td class="num">{{ number_format($result->shipping_charge, 2) }}</td>
                        </tr>
                    @endif
                    @if($orderDiscount > 0)
                        <tr>
                            <td>Order Discount</td>
                            <td class="num">-{{ number_format($orderDiscount, 2) }}</td>
                        </tr>
                    @endif
                    @if($couponDiscount > 0)
                        <tr>
                            <td>Coupon Discount</td>
                            <td class="num">-{{ number_format($couponDiscount, 2) }}</td>
                        </tr>
                    @endif
                    <tr class="grand-total">
                        <td>Grand Total</td>
                        <td class="num">{{ number_format($result->grand_total, 2) }}</td>
                    </tr>
                </table>

                <table class="payment-bar">
                    <tr>
                        <td><strong>{{ ucfirst($result->payment_term ?? 'Cash') }}</strong></td>
                        <td class="center">Paid: <strong>{{ number_format($result->paid, 2) }}</strong></td>
                        <td class="right">{{ $result->due > 0 ? 'Due' : 'Change' }}:
                            <strong>{{ number_format(abs($result->due), 2) }}</strong>
                        </td>
                    </tr>
                </table>

                <div class="saved-banner">
                    Total Saved: {{ number_format($totalSaved, 2) }} &#2547;
                </div>

                <div class="receipt-footer">
                    Thank you for shopping with us!
                </div>
            </div>
        </div>

        <div id="buttons" class="no-print">
            <div class="action-row">
                <button onclick="window.print();" class="action-btn btn-print">Print</button>
                @if(auth()->user()?->warehouse_id == 1 && auth()->user()?->warehouse_id == '')
                    <a class="action-btn btn-create" href="{{ route('admin.pos.create') }}" id="email">Create</a>
                @else
                    <a class="action-btn btn-create" href="{{ route('admin.pos.old-create') }}" id="email">Create</a>
                @endif
                <a href="{{ route('admin.pos.index') }}" class="action-btn btn-list">POS List</a>
            </div>
            <div class="print-tip">
                <strong>Print tip:</strong> Disable Headers &amp; Footers and set Margins to None in browser print
                settings.
            </div>
        </div>
    </div>

    <script>
        try {
            localStorage.removeItem('pos_cart_items');
        } catch (e) { }
    </script>
</body>

</html>
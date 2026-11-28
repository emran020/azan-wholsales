<style type="text/css">
    .pos-modal-receipt {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 14px;
        line-height: 1.4;
        color: #000;
        font-variant-numeric: tabular-nums;
        max-width: 480px;
        margin: 0 auto;
    }

    .pos-modal-receipt .receipt-header {
        text-align: center;
        padding-bottom: 6px;
        border-bottom: 1px dashed #000;
    }

    .pos-modal-receipt .receipt-header img {
        max-height: 46px;
        max-width: 180px;
        width: auto;
        height: auto;
        margin: 0 auto 4px;
        display: block;
        object-fit: contain;
    }

    .pos-modal-receipt .store-name {
        font-size: 17px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 2px;
    }

    .pos-modal-receipt .store-meta {
        font-size: 13px;
        line-height: 1.35;
        color: #111;
    }

    .pos-modal-receipt .store-meta p {
        margin: 0;
        display: inline;
    }

    .pos-modal-receipt .meta-grid {
        width: 100%;
        border-collapse: collapse;
        margin: 6px 0;
        font-size: 13.5px;
    }

    .pos-modal-receipt .meta-grid td {
        padding: 1.5px 0;
        vertical-align: top;
    }

    .pos-modal-receipt .meta-grid td.right {
        text-align: right;
        white-space: nowrap;
    }

    .pos-modal-receipt .meta-label {
        font-weight: 700;
    }

    .pos-modal-receipt .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 4px;
        font-size: 13.5px;
    }

    .pos-modal-receipt .items-table thead th {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
        padding: 5px 2px;
        text-align: left;
    }

    .pos-modal-receipt .items-table thead th.num,
    .pos-modal-receipt .items-table tbody td.num {
        text-align: right;
        white-space: nowrap;
    }

    .pos-modal-receipt .items-table tbody tr.item-name-row td {
        padding: 5px 2px 0;
        font-weight: 600;
        font-size: 13.5px;
        line-height: 1.25;
    }

    .pos-modal-receipt .items-table tbody tr.item-detail-row td {
        padding: 1px 2px 5px;
        font-size: 13px;
        border-bottom: 1px dotted #999;
        color: #111;
    }

    .pos-modal-receipt .mrp-strike {
        font-size: 11.5px;
        color: #555;
        text-decoration: line-through;
        margin-left: 4px;
    }

    .pos-modal-receipt .disc-val {
        font-weight: 600;
    }

    .pos-modal-receipt .summary-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 4px;
        font-size: 13.5px;
    }

    .pos-modal-receipt .summary-table td {
        padding: 2.5px 2px;
    }

    .pos-modal-receipt .summary-table td.num {
        text-align: right;
        white-space: nowrap;
    }

    .pos-modal-receipt .summary-table tr.grand-total td {
        font-size: 16px;
        font-weight: 800;
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
        padding: 5px 2px;
    }

    .pos-modal-receipt .payment-bar {
        width: 100%;
        border-collapse: collapse;
        margin-top: 4px;
        font-size: 13px;
        border-bottom: 1px dashed #000;
    }

    .pos-modal-receipt .payment-bar td {
        padding: 4px 2px 5px;
    }

    .pos-modal-receipt .payment-bar td.center {
        text-align: center;
    }

    .pos-modal-receipt .payment-bar td.right {
        text-align: right;
    }

    .pos-modal-receipt .saved-banner {
        margin-top: 6px;
        padding: 5px 6px;
        border: 1px dashed #000;
        text-align: center;
        font-size: 14.5px;
        font-weight: 800;
        letter-spacing: 0.2px;
    }

    .pos-modal-receipt .barcode-row {
        margin-top: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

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

    $extrastr = $result->id;
    if (strlen($result->id) < 6) {
        $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
    }
    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
@endphp

<div class="modal-body">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">×</i></button>
    <div id="wrapper" class="pos-modal-receipt">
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
                            @elseif($result->web_id == 3)
                                <img src="{{ asset('admin/warehouses/azan-logo.png') }}" alt="{{ $whName }}"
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
                        <td class="num">{{ number_format($result->sub_total ?? $result->total_amount, 2) }}</td>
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
                        <td class="right">
                            @if($result->due > 0)
                                <b style="color:red">Due: {{ number_format($result->due, 2) }}</b>
                            @else
                                Change: <strong>{{ number_format(abs($result->due), 2) }}</strong>
                            @endif
                        </td>
                    </tr>
                </table>

                <div class="saved-banner">
                    Total Saved: {{ number_format($totalSaved, 2) }} &#2547;
                </div>
            </div>

            <div class="barcode-row">
                <div>
                    {!! $generator->getBarcode(
    'ORD-' . date('Ymd', strtotime($result->created_at)) . '-' . $extrastr . $result->id,
        $generator::TYPE_CODE_128,
    1,
    45,
) !!}
                </div>
                <div>
                    {!! QrCode::size(80)->generate(route('admin.sales.view', $result->id)) !!}
                </div>
            </div>
            <div style="clear:both;"></div>
        </div>

        <div id="buttons" style="padding-top:10px; text-transform:uppercase;" class="no-print">
            <hr style="margin: 8px 0;">
            <div class="btn-group btn-group-justified" role="group" aria-label="...">
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.pos.printReciept', $result->id) }}"
                        class="btn btn-block btn-primary">Print</a>
                </div>
                <div class="btn-group" role="group">
                    <a class="btn btn-block btn-success" href="#" id="email">Email</a>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
            <div style="clear:both;"></div>
        </div>
    </div>
</div>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    @php
        $warehouse_name = $quotation_details->warehouse ? $quotation_details->warehouse->name : 'Azan Wholesale';
        $warehouse_address = $quotation_details->warehouse ? $quotation_details->warehouse->address : '';
        $warehouse_phone = $quotation_details->warehouse ? $quotation_details->warehouse->phone : '';
        $warehouse_email = $quotation_details->warehouse ? $quotation_details->warehouse->email : '';
        $reference_no = $quotation_details->reference_no ?: ('QUO-' . $quotation_details->id);
        $quotation_date = $quotation_details->quotation_date ?: date('Y-m-d', strtotime($quotation_details->created_at));
    @endphp
    <table>
        <tr>
            <th colspan="5" style="font-weight: bold; text-align: center; font-size: 16px;">
                {{ $warehouse_name }}
            </th>
        </tr>
        <tr>
            <td colspan="5" style="text-align: center;">
                {{ $warehouse_address }}
                @if($warehouse_phone) | Tel: {{ $warehouse_phone }} @endif
                @if($warehouse_email) | Email: {{ $warehouse_email }} @endif
            </td>
        </tr>
        <tr>
            <th colspan="5" style="text-align: center; font-weight: bold; font-size: 14px;">
                QUOTATION
            </th>
        </tr>
        <tr>
            <th colspan="5"></th>
        </tr>
        <tr>
            <td colspan="2"><strong>Reference:</strong> {{ $reference_no }}</td>
            <td></td>
            <td colspan="2" style="text-align: right;"><strong>Date:</strong> {{ $quotation_date }}</td>
        </tr>
        <tr>
            <th colspan="5"></th>
        </tr>
        <tr style="background-color: #f2f2f2;">
            <th colspan="3" style="font-weight: bold; border: 1px solid #000;">Quotation To</th>
            <th colspan="2" style="font-weight: bold; border: 1px solid #000;">Issued By (Biller)</th>
        </tr>
        <tr>
            <td colspan="3" style="border: 1px solid #ddd; vertical-align: top;">
                @if ($quotation_details->customer_id)
                    <strong>{{ ucfirst($quotation_details->name) }}</strong><br>
                    @if($quotation_details->address){{ $quotation_details->address }}<br>@endif
                    @if($quotation_details->phone)Phone: {{ $quotation_details->phone }}<br>@endif
                    @if($quotation_details->email)Email: {{ $quotation_details->email }}@endif
                @else
                    <strong>{{ ucfirst($quotation_details->supplier->name ?? '') }}</strong><br>
                    @if($quotation_details->supplier && $quotation_details->supplier->address){{ $quotation_details->supplier->address }}, {{ $quotation_details->supplier->city }}<br>@endif
                    @if($quotation_details->supplier && $quotation_details->supplier->phone)Phone: {{ $quotation_details->supplier->phone }}<br>@endif
                    @if($quotation_details->supplier && $quotation_details->supplier->email)Email: {{ $quotation_details->supplier->email }}@endif
                @endif
            </td>
            <td colspan="2" style="border: 1px solid #ddd; vertical-align: top;">
                <strong>{{ ucfirst($quotation_details->biller->name ?? 'Admin') }}</strong><br>
                @if($quotation_details->biller && $quotation_details->biller->email)Email: {{ $quotation_details->biller->email }}<br>@endif
                Branch: {{ $warehouse_name }}
            </td>
        </tr>
        <tr>
            <th colspan="5"></th>
        </tr>
        <tr style="background-color: #e8e8e8;">
            <th style="font-weight: bold; border: 1px solid #000; text-align: center;">No.</th>
            <th style="font-weight: bold; border: 1px solid #000;">Description</th>
            <th style="font-weight: bold; border: 1px solid #000; text-align: right;">Quantity</th>
            <th style="font-weight: bold; border: 1px solid #000; text-align: right;">Unit Price</th>
            <th style="font-weight: bold; border: 1px solid #000; text-align: right;">Subtotal</th>
        </tr>
        @forelse ($quotation_details->quotation_items as $item)
            <tr>
                <td style="border: 1px solid #ddd; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #ddd;">{{ $item->product_sku }} - {{ $item->product->name ?? '' }}</td>
                <td style="border: 1px solid #ddd; text-align: right;">{{ $item->quantity }}</td>
                <td style="border: 1px solid #ddd; text-align: right;">{{ $item->unit_price }}</td>
                <td style="border: 1px solid #ddd; text-align: right;">{{ number_format($item->total_amount, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center; border: 1px solid #ddd;">No items found</td>
            </tr>
        @endforelse
        <tr>
            <td colspan="4" style="font-weight: bold; text-align: right; border: 1px solid #000;">Total Amount (BDT)</td>
            <td style="font-weight: bold; text-align: right; border: 1px solid #000;">{{ $quotation_details->total_amount }}</td>
        </tr>
        @if(!empty($quotation_details->note))
        <tr>
            <th colspan="5"></th>
        </tr>
        <tr>
            <td colspan="5" style="border: 1px solid #ddd;">
                <strong>Note:</strong> {!! strip_tags($quotation_details->note) !!}
            </td>
        </tr>
        @endif
    </table>
</body>
</html>

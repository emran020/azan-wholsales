<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    @php
        $extrastr = $data->id;
        if (strlen($data->id) < 6) {
            $extrastr = str_pad($data->id, 6, '0', STR_PAD_LEFT);
        } else {
            $extrastr = str_pad($data->id, 7, '0', STR_PAD_LEFT);
        }
        // Correct padding as per printInvoice.blade
        $id_padded = str_pad($data->id, 6, '0', STR_PAD_LEFT);
        if (strlen($data->id) >= 6) {
            $id_padded = str_pad($data->id, 7, '0', STR_PAD_LEFT);
        }
        $orderId = 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $id_padded;

        $warehouse_name = $data->warehouse ? $data->warehouse->name : 'Azan Wholesale';
        $warehouse_address = $data->warehouse ? $data->warehouse->address : '';
        $warehouse_phone = $data->warehouse ? $data->warehouse->phone : '';
        $warehouse_email = $data->warehouse ? $data->warehouse->email : '';

        if ($data->warehouse_id == 1) {
            if ($data->web_id == 2) {
                $warehouse_name = "Eurasia Supplies";
                $warehouse_phone = "01889841414";
            } else {
                $warehouse_phone = "01300535353";
            }
        }
    @endphp
    <table>
        <tr>
            <th colspan="6" style="font-weight: bold; text-align: center; font-size: 16px;">
                {{ $warehouse_name }}
            </th>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;">
                {{ $warehouse_address }} | {{ $warehouse_phone }} | {{ $warehouse_email }}
            </td>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center; font-weight: bold;">
                Order ID: {{ $orderId }}
            </th>
        </tr>
        <tr>
            <th colspan="6"></th>
        </tr>
        <tr>
            <th colspan="3" style="font-weight: bold;">Billing Address</th>
            <th colspan="3" style="font-weight: bold;">Shipping Address</th>
        </tr>
        <tr>
            <td colspan="3">{{ $data->billing_name }}</td>
            <td colspan="3">{{ $data->name }}</td>
        </tr>
        <tr>
            <td colspan="3">{{ $data->billing_phone }}</td>
            <td colspan="3">{{ $data->phone }}</td>
        </tr>
        <tr>
            <td colspan="3">{{ $data->billing_address }}</td>
            <td colspan="3">{{ $data->address }}</td>
        </tr>
        <tr>
            <th colspan="6"></th>
        </tr>
        <tr style="background-color: #e0e0e0;">
            <th style="font-weight: bold; border: 1px solid #000;">SKU</th>
            <th style="font-weight: bold; border: 1px solid #000;">Item</th>
            <th style="font-weight: bold; border: 1px solid #000;">Unit Price</th>
            <th style="font-weight: bold; border: 1px solid #000;">Sell Price</th>
            <th style="font-weight: bold; border: 1px solid #000;">Quantity</th>
            <th style="font-weight: bold; border: 1px solid #000;">Total Price</th>
        </tr>
        @php
            $sub_total = 0;
            $save_total = 0;
        @endphp
        @foreach ($data->order_items as $item)
            @if ($item->quantity > 0)
                @php
                    $sub_total += $item->total_amount;
                    $save_total += ($item->unit_price * $item->quantity) - $item->total_amount;
                @endphp
                <tr>
                    <td style="border: 1px solid #000;">
                        {{ $item->product_sku }}
                        &nbsp; 
                        @if ($item->code)
                            <small> <b> Code: {{ $item->code }} </b> </small>
                        @endif
                    </td>
                    <td style="border: 1px solid #000;">{{ $item->product_name }}</td>
                    <td style="border: 1px solid #000;">{{ $item->unit_price }}</td>
                    <td style="border: 1px solid #000;">{{ $item->price }}</td>
                    <td style="border: 1px solid #000;">{{ $item->quantity }}</td>
                    <td style="border: 1px solid #000;">{{ $item->total_amount }}</td>
                </tr>
            @endif
        @endforeach

        @if ($sales_return->isNotEmpty())
            @php $total_return = 0; @endphp
            <tr>
                <th colspan="6" style="font-weight: bold;">Returned Items</th>
            </tr>
            @foreach ($sales_return as $return_item)
                @foreach ($return_item->product_return_item as $item)
                    @php $total_return += $item->total_amount; @endphp
                    <tr>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">
                            {{ $item->product_sku }}
                            &nbsp; 
                            @if ($item->code)
                                <small> <b> Code: {{ $item->code }} </b> </small>
                            @endif
                        </td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->product_name }}</td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->unit_price }}</td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->price }}</td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->quantity }}</td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">-{{ $item->total_amount }}</td>
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <th colspan="5" style="text-align: right; font-weight: bold;">Total Return (BDT)</th>
                <td style="border: 1px solid #000; font-weight: bold;">-{{ number_format($total_return, 2) }}</td>
            </tr>
        @endif

        <tr>
            <th colspan="6"></th>
        </tr>
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Sub Total</th>
            <td style="border: 1px solid #000;">{{ $data->total_amount }}</td>
        </tr>
        
        @if($data->order_discount > 0 || ($data->coupon_discount ?? 0) > 0)
        <tr>
            <td colspan="4"></td>
            @if($data->order_discount > 0)
                <th style="text-align: right; font-weight: bold;">Order Discount</th>
                <td style="border: 1px solid #000;">{{ $data->order_discount }}</td>
            @else
                <th style="text-align: right; font-weight: bold;">Coupon Discount</th>
                <td style="border: 1px solid #000;">{{ $data->coupon_discount }}</td>
            @endif
        </tr>
        @endif

        @if(($data->shipping_charge ?? 0) > 0)
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Shipping &amp; Handling</th>
            <td style="border: 1px solid #000;">{{ $data->shipping_charge }}</td>
        </tr>
        @endif

        @if(($data->taxes_value ?? 0) > 0)
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Tax</th>
            <td style="border: 1px solid #000;">{{ $data->taxes_value }}</td>
        </tr>
        @endif

        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold; background-color: #dff0d8;">ORDER TOTAL</th>
            <td style="font-weight: bold; border: 1px solid #000; background-color: #dff0d8;">{{ $data->grand_total }}</td>
        </tr>

        @if($data->paid > 0)
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Paid (BDT)</th>
            <td style="border: 1px solid #000; font-weight: bold;">{{ $data->paid }}</td>
        </tr>
        @endif

        @if($data->due > 0)
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Due Balance (BDT)</th>
            <td style="border: 1px solid #000; font-weight: bold;">{{ $data->due }}</td>
        </tr>
        @endif

        @if($save_total > 0)
        <tr>
            <th colspan="6"></th>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center; color: red; font-weight: bold;">
                You saved {{ $save_total - ($data->coupon_discount ?? 0) }} ৳ with this order!
            </th>
        </tr>
        @endif
    </table>
</body>
</html>

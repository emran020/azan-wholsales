<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    @php
        $reseller = App\Models\Reseller::where('id', $data->reseller_id)->first();
        $resellerstore = App\Models\ResellerStore::where('reseller_id', $data->reseller_id)->first();
        $primaryAddress = $resellerstore ? App\Models\ResellerStoreAddress::where('reseller_store_id', $resellerstore->id)->where('type', 'primary')->first() : null;

        $id_padded = str_pad($data->id, 6, '0', STR_PAD_LEFT);
        if (strlen($data->id) >= 6) {
            $id_padded = str_pad($data->id, 7, '0', STR_PAD_LEFT);
        }
        $orderId = 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $id_padded;

        // Logic Fork Based on reseller_id
        $isLogicPrintInvoice = ($data->reseller_id == 1);

        if ($isLogicPrintInvoice) {
            // Logic 1: Follow printInvoice.blade
            if ($data->warehouse_id == 1 && ($data->web_id ?? 0) == 2) {
                $header_name = "Eurasia Supplies";
                $header_address = "Sector 10, Uttara, Dhaka"; 
                $header_phone = "01889841414";
                $header_email = "eurasiasupplies@gmail.com";
            } else {
                $header_name = "AZAN Wholesale";
                $header_address = "48, North Dhanmondi, Dhaka 1205";
                $header_phone = "01300535353";
                $header_email = "Support@azanwholesale.com";
            }
            // Overwrite if reseller info exists (as per printInvoice.blade)
            if ($reseller) {
                $header_name = $reseller->name;
                $header_address = $reseller->address;
                $header_phone = $reseller->phone;
                $header_email = $reseller->email;
            }
        } else {
            // Logic 2: Follow print-reseller-invoice.blade
            $systemSetting = App\Models\SystemSetting::where('id', 3)->first();
            if ($systemSetting) {
                $header_name = $systemSetting->site_name ?? 'Azan WholeSales';
                $header_address = $systemSetting->address ?? '';
                $header_phone = $systemSetting->phone ?? '';
                $header_email = $systemSetting->email ?? '';
            } else {
                $header_name = "Azan WholeSales Ltd";
                $header_address = "48, North Dhanmondi, Dhaka 1205";
                $header_phone = "01823119955";
                $header_email = "Support@azanwholesale.com";
            }
        }
    @endphp

    <table>
        <tr>
            <th colspan="6" style="font-weight: bold; text-align: center; font-size: 16px;">{{ $header_name }}</th>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;">{{ $header_address }} | {{ $header_phone }} | {{ $header_email }}</td>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center; font-weight: bold;">Order ID: {{ $orderId }}</th>
        </tr>
        <tr>
            <th colspan="6"></th>
        </tr>

        @if(!$isLogicPrintInvoice)
        <tr>
            <th colspan="3" style="font-weight: bold;">Reseller Address</th>
            <th colspan="3"></th>
        </tr>
        <tr>
            <td colspan="3">{{ $resellerstore?->store_name ?? $reseller?->name ?? '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3">{{ $primaryAddress?->address ?? $reseller?->address ?? '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3">{{ $resellerstore?->store_phone ?? $reseller?->phone ?? '' }}</td>
            <td colspan="3"></td>
        </tr>
        @else
        <tr>
            <th colspan="3" style="font-weight: bold;">Billing Address</th>
            <th colspan="3" style="font-weight: bold;">Shipping Address</th>
        </tr>
        <tr>
            <td colspan="3">{{ $data->billing_name ?? $data->name }}</td>
            <td colspan="3">{{ $data->name }}</td>
        </tr>
        <tr>
            <td colspan="3">{{ $data->billing_phone ?? $data->phone }}</td>
            <td colspan="3">{{ $data->phone }}</td>
        </tr>
        <tr>
            <td colspan="3">{{ $data->billing_address ?? $data->address }}</td>
            <td colspan="3">{{ $data->address }}</td>
        </tr>
        @endif

        <tr>
            <th colspan="6"></th>
        </tr>

        <tr style="background-color: #e0e0e0;">
            <th style="font-weight: bold; border: 1px solid #000;">SKU</th>
            <th style="font-weight: bold; border: 1px solid #000;">Item</th>
            @if($isLogicPrintInvoice)
            <th style="font-weight: bold; border: 1px solid #000;">Unit Price</th>
            <th style="font-weight: bold; border: 1px solid #000;">Sell Price</th>
            @else
            <th style="font-weight: bold; border: 1px solid #000;">Who/Tre. Price</th>
            <th style="font-weight: bold; border: 1px solid #000;">Cus.Sale Price</th>
            @endif
            <th style="font-weight: bold; border: 1px solid #000;">Quantity</th>
            <th style="font-weight: bold; border: 1px solid #000;">Total Price</th>
        </tr>

        @php
            $sub_total = 0;
            $cus_sub_total = 0;
        @endphp
        @foreach ($data->order_items as $item)
            @if ($item->quantity > 0)
                @php
                    $item_wholesale_total = round($item->total_amount ?? 0);
                    $item_customer_total = round($item->customer_total_amount ?? 0) > 0 ? round($item->customer_total_amount ?? 0) : round(($item->customer_price ?? 0) * $item->quantity);
                    $sub_total += $item_wholesale_total;
                    $cus_sub_total += $item_customer_total;
                @endphp
                <tr>
                    <td style="border: 1px solid #000;">{{ $item->product_sku }}</td>
                    <td style="border: 1px solid #000;">{{ $item->product_name }}</td>
                    @if($isLogicPrintInvoice)
                        <td style="border: 1px solid #000;">{{ $item->unit_price }}</td>
                        <td style="border: 1px solid #000;">{{ $item->price }}</td>
                    @else
                        <td style="border: 1px solid #000;">{{ $item->price }}</td>
                        <td style="border: 1px solid #000;">{{ $item->customer_price }}</td>
                    @endif
                    <td style="border: 1px solid #000;">{{ $item->quantity }}</td>
                    <td style="border: 1px solid #000;">{{ $item_wholesale_total }}</td>
                </tr>
            @endif
        @endforeach

        @if ($sales_return->isNotEmpty())
            @php 
                $total_return_who = 0; 
                $total_return_cus = 0; 
            @endphp
            <tr>
                <th colspan="6" style="font-weight: bold;">Returned Items</th>
            </tr>
            @foreach ($sales_return as $return_item)
                @foreach ($return_item->product_return_item as $item)
                    @php 
                        $item_return_who = $item->total_amount;
                        $item_return_cus = $item->customer_total_amount > 0 ? $item->customer_total_amount : ($item->customer_price * $item->quantity);
                        $total_return_who += $item_return_who; 
                        $total_return_cus += $item_return_cus; 
                    @endphp
                    <tr>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->product_sku }}</td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->product_name }}</td>
                        @if($isLogicPrintInvoice)
                            <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->unit_price }}</td>
                            <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->price }}</td>
                        @else
                            <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->price }}</td>
                            <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->customer_price }}</td>
                        @endif
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">{{ $item->quantity }}</td>
                        <td style="border: 1px solid #000; background-color: #f0ad4e;">-{{ $item_return_who }}</td>
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <th colspan="5" style="text-align: right; font-weight: bold;">Total Return (BDT)</th>
                <td style="border: 1px solid #000; font-weight: bold;">-{{ number_format($total_return_who, 2) }}</td>
            </tr>
        @endif

        <tr>
            <th colspan="6"></th>
        </tr>
        
        @if(!$isLogicPrintInvoice)
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Customer Sales Total</th>
            <td style="border: 1px solid #000;">{{ $cus_sub_total }}</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">T.P Sub Total</th>
            <td style="border: 1px solid #000;">{{ $sub_total }}</td>
        </tr>
        @else
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Sub Total</th>
            <td style="border: 1px solid #000;">{{ $sub_total }}</td>
        </tr>
        @endif
        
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

        @if($data->reseller_package_price > 0)
        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold;">Package Price</th>
            <td style="border: 1px solid #000;">{{ $data->reseller_package_price }}</td>
        </tr>
        @endif

        <tr>
            <td colspan="4"></td>
            <th style="text-align: right; font-weight: bold; background-color: #dff0d8;">ORDER TOTAL</th>
            <td style="font-weight: bold; border: 1px solid #000; background-color: #dff0d8;">{{ ($data->grand_total ?? 0) + ($data->reseller_package_price ?? 0) }}</td>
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

        <tr>
            <th colspan="6"></th>
        </tr>
        <tr>
            @if($isLogicPrintInvoice)
                @php
                    $save_amount = 0;
                    foreach($data->order_items as $save_item) {
                        $save_amount += ($save_item->unit_price - $save_item->price) * $save_item->quantity;
                    }
                    $save_amount += ($data->coupon_discount ?? 0);
                @endphp
                <th colspan="6" style="text-align: center; color: red; font-weight: bold;">
                    You saved {{ $save_amount }} ৳ with this order!
                </th>
            @else
                @php
                    $reseller_profit = ($cus_sub_total - $sub_total) - round($data->reseller_package_price ?? 0);
                @endphp
                <th colspan="6" style="text-align: center; color: red; font-weight: bold;">
                    Your Profit: {{ $reseller_profit }} BDT with this order!
                </th>
            @endif
        </tr>
    </table>
</body>
</html>

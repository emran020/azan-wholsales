<style type="text/css">
    .discount_div {

        background: url("{{ asset('admin') }}/images/pdf/discount-background.png");

        width: 421px;

        height: 95px;

        text-align: center;

    }

    .note_div {

        box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;

    }
</style>
<?php

?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ 'Print Sales Invoice' }}</title>
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/pdf/favicon.ico" />
    <style type="text/css">
        .addressHead {
            text-align: right !important;
        }

        .branch-invoice-contact,
        .store-invoice-contact {
            flex: 1 1 auto;
            text-align: right;
            font-family: Tahoma, Geneva, sans-serif;
            color: #334155;
            font-size: 13px;
            line-height: 1.6;
            text-transform: none;
        }

        .branch-invoice-contact .warehouse-title,
        .store-invoice-contact .warehouse-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px 0;
            line-height: 1.3;
        }

        .branch-invoice-contact .contact-line,
        .branch-invoice-contact .contact-address p,
        .store-invoice-contact .contact-line,
        .store-invoice-contact .contact-address p {
            margin: 0;
            word-break: break-word;
        }

        .branch-invoice-contact .contact-label,
        .store-invoice-contact .contact-label {
            font-weight: 600;
            color: #475569;
        }
    </style>
</head>

<body onload="window.print();">
    @if ($data->warehouse)
        @if ($data->warehouse_id == 1)
            @if ($data->web_id == 2)
                <link href="{{ asset('admin') }}/styles/pdf/invoice.css" rel="stylesheet" type="text/css" />
                <table class="borderLt borderRb" width="950" align="center" border="0" cellspacing="0" cellpadding="5">
                    <tr>
                        <td align="center">
                            <table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
                                <tr style="background:#CBCBCB;">
                                    <td align="left">
                                        <h1 style="margin-top: 10px;margin-left: 20px;">
                                            <a href="" class="ComName">
                                                @if ($data->warehouse)
                                                    @if ($data->warehouse_id == 1)
                                                        @if ($data->web_id == 1)
                                                            <img src="{{ asset('admin') . '/warehouses/saverspharma.png' }}"
                                                                style="width:200px;height:auto" alt="Savers Pharma">
                                                        @elseif($data->web_id == 2)
                                                            <img src="{{ asset('admin') . '/warehouses/eurasia_logo.png' }}"
                                                                style="width:200px;height:auto" alt="Eurasia Supplies">
                                                        @elseif($data->web_id == 3)
                                                            <img src="{{ asset('admin') . '/warehouses/azan-logo.png' }}"
                                                                style="width:200px;height:auto" alt="Azan Wholesale">
                                                        @endif
                                                    @else
                                                        <img src="{{ media_url($data->warehouse->photo) }}"
                                                            alt="{{ $data->warehouse->name }}">
                                                    @endif
                                                @endif
                                            </a>
                                        </h1>
                                    </td>
                                    <td align="right" style="padding-right:10px">
                                        <h3 class="addressHead"><b style="font-size:18px;font-weight:800;">
                                                @if ($data->warehouse)
                                                    @if ($data->warehouse_id == 1)
                                                        @if ($data->web_id == 2)
                                                            Eurasia Supplies
                                                        @elseif($data->web_id == 1)
                                                            Savers Pharma
                                                        @elseif($data->web_id == 3)
                                                            Azan Wholesale
                                                        @else
                                                            {{ $data->warehouse ? $data->warehouse->name : '' }}
                                                        @endif
                                                    @else
                                                        {{ $data->warehouse ? $data->warehouse->name : '' }}
                                                    @endif
                                                @endif
                                            </b><br />
                                        </h3>
                                        @if ($data->warehouse)
                                            @if ($data->warehouse_id == 1)
                                                @if ($data->web_id == 2)
                                                    <h3 class="addressHead" style="line-height:16px;">
                                                        <br />{{ $data->warehouse ? $data->warehouse->address : '' }}<br />01889841414
                                                        <br />{{ $data->warehouse ? $data->warehouse->email : '' }}
                                                    </h3>
                                                @else
                                                    <h3 class="addressHead" style="line-height:16px;">
                                                        <br />{{ $data->warehouse ? $data->warehouse->address : '' }}<br />01300535353
                                                        <br />{{ $data->warehouse ? $data->warehouse->email : '' }}
                                                    </h3>
                                                @endif
                                            @else
                                                <h3 class="addressHead" style="line-height:16px;">
                                                    <br />{{ $data->warehouse ? $data->warehouse->address : '' }}<br />{{ $data->warehouse ? $data->warehouse->phone : '' }}
                                                    <br />{{ $data->warehouse ? $data->warehouse->email : '' }}
                                                </h3>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"><br /><br /></td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" width="50%">
                                        <table width="95%" border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td class="borderLt borderR padding15x10 tableHead">Billing Address</td>
                                            </tr>
                                            <tr>
                                                <!--td class="borderLt borderRb padding15x10"><br />
                                                                                                                                                                                                                            {{ ucfirst($data->billing_name) ? $data->name : '' }} <br />
                                                                                                                                                                                                                            {{ $data->billing_address ? $data->address : '' }}<br />
                                                                                                                                                                                                                            {{ $data->area ? ucfirst($data->billing_area->name) : '' }}<br />
                                                                                                                                                                                                                            {{ $data->district ? ucfirst($data->billing_district->district_name) : '' }}
                                                                                                                                                                                                                            <br /> <br />
                                                                                                                                                                                                                            {{ $data->billing_phone ? $data->phone : ''}}
                                                                                                                                                                                                                                                </td-->
                                                <td class="borderLt borderRb padding15x10"><br />
                                                    {{ ucfirst($data->name) }} <br />
                                                    {{ $data->address }}<br />
                                                    @if ($data->area)
                                                        {{ $data->area->name }},
                                                    @endif<br />
                                                    @if ($data->district)
                                                        {{ $data->district->district_name }}
                                                    @endif
                                                    <br /> <br />
                                                    {{ $data->phone }}
                                                </td>

                                            </tr>
                                        </table>
                                    </td>

                                    <td align="right" valign="top" width="50%">
                                        <table width="95%" border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td class="borderLt borderR padding15x10 tableHead">Shipping Address:
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="borderLt borderRb padding15x10"><br />
                                                    {{ ucfirst($data->name) }} <br />
                                                    Address: @if ($data->address)
                                                        {{ $data->address }},
                                                    @endif
                                                    @if ($data->area)
                                                        {{ $data->area->name }},
                                                    @endif
                                                    <br />
                                                    @if ($data->district)
                                                        {{ $data->district->district_name }}
                                                    @endif
                                                    <br />
                                                    Phone:{{ $data->phone }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="left" valign="top" width="50%">
                                        <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-top:20px;">
                                            <tr>
                                                <td colspan="2" class="borderLt borderRb padding15x10"><b>Order ID:
                                                        @php
                                                            $extrastr = $data->id;
                                                            if (strlen($data->id) < 6) {
                                                                $extrastr = substr(
                                                                    '000000',
                                                                    0,
                                                                    floor(6 - strlen($data->id)),
                                                                );
                                                            } else {
                                                                $extrastr = substr(
                                                                    '0000000',
                                                                    0,
                                                                    floor(7 - strlen($data->id)),
                                                                );
                                                            }
                                                        @endphp
                                                        {{ 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
                                                    </b></td>
                                            </tr>
                                            <tr>
                                                <td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
                                                    <table>
                                                        <tr>
                                                            <td>Order Date:</td>
                                                            <td>{{ $data->order_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Expected Delivery:</td>
                                                            <?php
                        $date = $data->order_date;
                                                                                                                                                                                                                                                            ?>
                                                            <td>
                                                                {{ date('Y-m-d', strtotime($date . ' + 3 days')) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            {{-- <td>Shipping Carrier:</td> --}}
                                                            <td>
                                                            </td>
                                                        </tr>
                                                    </table>

                                                </td>

                                                <td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
                                                    <table>
                                                        <tr>
                                                            {{-- <td>Shipping Service:</td> --}}
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Payment By:</td>
                                                            <td>{{ $data->payment_term }} </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Payment Info:</td>
                                                            <td>
                                                                @if ($data->payment_status == 0)
                                                                    <b>
                                                                        {{ 'Due' }}
                                                                    </b>
                                                                @elseif($data->payment_status == 1 || $data->due == 0)
                                                                    <b>
                                                                        {{ 'Paid' }}
                                                                        <style>
                                                                            #list_table {
                                                                                background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat;
                                                                            }

                                                                            @media print {
                                                                                #list_table {
                                                                                    background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat !important;
                                                                                    -webkit-print-color-adjust: exact;
                                                                                    /* For webkit browsers */
                                                                                    print-color-adjust: exact;
                                                                                    /* For other browsers */
                                                                                }
                                                                            }
                                                                        </style>
                                                                    </b>
                                                                @else
                                                                    <b>
                                                                        {{ 'Partial' }}
                                                                    </b>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">&nbsp;</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <table width="100%" border="0" class="table table table-bordered" cellpadding="0"
                                            cellspacing="0" id="list_table">
                                            <thead>
                                                <tr>
                                                    <td width="8%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">SKU</td>
                                                    <td width="35%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Item</td>
                                                    {{-- <td width="10%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt padding15x10 tableText">Packaging</td> --}}
                                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Unit Price</td>
                                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Sell Price
                                                    </td>
                                                    <td width="8%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Quantity</td>
                                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb borderR padding15x10 tableText">Total
                                                        Price
                                                    </td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $sub_total = 0;
                                                    $profit = 0;
                                                @endphp
                                                @forelse ($data->order_items as $item)
                                                    @if ($item->quantity > 0)
                                                        @php
                                                            $regularPrice =
                                                                round($item->unit_price) * round($item->quantity);
                                                            $salePrice = round($item->price) * round($item->quantity);
                                                            $profit += $regularPrice - $salePrice;
                                                        @endphp
                                                        <tr>
                                                            <td style='text-align:center;' width="10%"
                                                                class="borderLt borderRb padding15x10">
                                                                {{ $item->product_sku }}
                                                                &nbsp;
                                                                @if ($item->code)
                                                                    <small> <b> Code: {{ $item->code }} <b /> </small>
                                                                @endif
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10">
                                                                <span style="float:left;">{{ $item->product_name }}</span>
                                                            </td>
                                                            {{-- <td style='text-align:center;' class="borderLt padding15x10">{{
                                                                $item->product_sku }}</td> --}}
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->unit_price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->quantity }}
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb borderR padding15x10">
                                                                {{ $item->total_amount }}৳
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class=red18bold>There are currently no
                                                            Product
                                                            Order found
                                                        </td>
                                                    </tr>
                                                @endforelse

                                                @if ($sales_return->isNotEmpty())
                                                    <tr>

                                                        <th colspan="" style="padding: 5px 0"><strong> Returned
                                                                Items</strong></th>
                                                    </tr>
                                                @endif

                                                @php $return_total = 0; @endphp

                                                @foreach ($sales_return as $return_item)
                                                    @foreach ($return_item->product_return_item as $item)
                                                        {{-- {{ $return_item->purchase_return_item }} --}}

                                                        <tr style="background: #f0ad4e30">
                                                            <td style='text-align:center;' width="10%"
                                                                class="borderLt borderRb padding15x10">
                                                                {{ $item->product_sku }}
                                                                &nbsp;
                                                                @if ($item->code)
                                                                    <small> <b> Code: {{ $item->code }} <b /> </small>
                                                                @endif
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10">
                                                                <span style="float:left;">{{ $item->product_name }}</span>
                                                            </td>
                                                            {{-- <td style='text-align:center;' class="borderLt padding15x10">{{
                                                                $item->product_sku }}</td> --}}
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->unit_price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->quantity }}
                                                            </td>

                                                            <td style='text-align:center;' class="borderLt borderRb borderR padding15x10"
                                                                valign="middle">
                                                                -{{ number_format($item->total_amount, 2) }}
                                                            </td>
                                                        </tr>

                                                        @php $return_total += $item->total_amount;  @endphp
                                                    @endforeach
                                                @endforeach

                                                @if ($sales_return->isNotEmpty())
                                                    <tr>
                                                        <td colspan="5" class="borderLt borderRb "
                                                            style="text-align:right; padding-right:10px;">Total Return
                                                            (BDT)
                                                        </td>
                                                        <td class="borderL borderR" style="text-align:center; padding-right:10px;">
                                                            {{ number_format($return_total, 2) }}
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td colspan="4" class="borderLt  padding15x10" style="border-left:none;">
                                                        &nbsp;</td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">Sub
                                                        Total
                                                    </td>
                                                    @php
                                                        $sub_total += $data->total_amount;
                                                    @endphp
                                                    <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                                        {{ $sub_total }} ৳
                                                    </td>
                                                </tr>

                                                @if ($data->order_discount > 0)
                                                    <tr>
                                                        <td colspan="4" class="borderLt  padding15x10" style="border-left:none;">
                                                            &nbsp;</td>
                                                        <td colspan="1" class="borderLt padding15x10 tableText">Order
                                                            Discount</td>

                                                        <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                                            {{ $data->order_discount ? $data->order_discount : 0 }}৳
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td colspan="4" style="border-left:none;">
                                                        &nbsp;</td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">Coupon
                                                        Discount</td>

                                                    <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                                        {{ $data->coupon_discount ? $data->coupon_discount : 0 }}৳
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                        This order is PROUDLY processed by
                                                    </td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">
                                                        Shipping &
                                                        Handling
                                                    </td>
                                                    <td class="borderLt borderR padding15x10" style="text-align:center;">
                                                        {{ $data->shipping_charge ? $data->shipping_charge : 0 }} ৳
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"> </td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">Tax
                                                    </td>
                                                    <td class="borderLt borderR padding15x10" style="text-align:center;">
                                                        {{ $data->taxes_value ? $data->taxes_value : 0 }} ৳
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                        <b>-----------------------------------</b>
                                                    </td>
                                                    <td colspan="1" class="borderLt borderB padding15x10 tableText"><b
                                                            style="text-size:16px;">ORDER TOTAL</b></td>
                                                    <td class="borderLt borderRb padding15x10" style="text-align:center;">
                                                        <b style="text-size:16px;">{{ $data->grand_total }} ৳</b>
                                                    </td>
                                                </tr>
                                                @if($data->due > 0)
                                                    <tr>
                                                        <td colspan="4">
                                                        </td>
                                                        <td colspan="1" class="borderLt borderB padding15x10 tableText"><b
                                                                style="text-size:16px;">DUE</b></td>
                                                        <td class="borderLt borderRb padding15x10" style="text-align:center;">
                                                            <b style="text-size:16px;">{{ $data->due }} ৳</b>
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td colspan="7"></td>
                                                </tr>

                                                <tr style="text-align:center;">
                                                    <td align="left" valign="middle" colspan="3">
                                                        <label for="">Note:</label>
                                                        <div class="note_div">
                                                            <b style="font-size:12px;position:relative;">{!! $data->sale_note !!}
                                                            </b>
                                                        </div>
                                                    </td>
                                                    <td align="right" valign="middle" colspan="4">
                                                        <div class="discount_div">
                                                            @php
                                                                $profit = $profit - ($data->coupon_discount ?? 0);
                                                            @endphp
                                                            <b style="font-size:12px;position:relative;top:40px; color: red">You
                                                                saved
                                                                {{ $profit }} ৳ with this order!; </b>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                @if ($data->warehouse)
                                    @if ($data->warehouse_id == 1)
                                        @if ($data->web_id == 2)
                                            <tr>
                                                <td colspan="2">
                                                    <b>Do you want to return your item?</b><br />
                                                    Please read our return policy.<a href="https://eurasiasupplies.com/termsAndCondition">
                                                        <b>https://eurasiasupplies.com/termsAndCondition</b>
                                                    </a>
                                                    <br />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4>Thank you for buying from <a href="https://eurasiasupplies.com">EurasiaSupplies</a>.
                                                    </h4> <br />
                                                </td>
                                                <td> </td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="2">
                                                    <b>Do you want to return your item?</b><br />
                                                    Please read our return policy.<a href="https://www.saverspharma.com/terms-conditions">
                                                        <b>https://www.saverspharma.com/terms-conditions</b>
                                                    </a>
                                                    <br />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4>Thank you for buying from <a href="https://www.saverspharma.com">SaversPharma</a>.
                                                    </h4> <br />
                                                </td>
                                                <td> </td>
                                            </tr>
                                        @endif
                                    @else
                                        <tr>
                                            <td>
                                                <h4>Thank you for buying from
                                                    {{ $data->warehouse ? $data->warehouse->name : '' }}.
                                                </h4> <br />
                                            </td>
                                            <td> </td>
                                        </tr>

                                    @endif
                                @endif

                            </table>
                        </td>
                    </tr>
                </table>
            @elseif($data->reseller_id != '')
                @php
                    $reseller = App\Models\Reseller::where('id', $data->reseller_id)->first();
                @endphp
                <link href="{{ asset('admin') }}/styles/pdf/invoice.css" rel="stylesheet" type="text/css" />
                <table class="borderLt borderRb" width="950" align="center" border="0" cellspacing="0" cellpadding="5">
                    <tr>
                        <td align="center">
                            <table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
                                <tr style="background:#CBCBCB;">
                                    <td align="left">
                                        <h1 style="margin-top: 10px;margin-left: 20px;">
                                            <a href="" class="ComName">
                                                @if ($data->warehouse)
                                                    @if ($data->reseller_id != null)
                                                        <img src="{{ @App::make('url')->to('/') . $reseller->logo }}"
                                                            style="width:200px;height:95px" alt="{{ $reseller->name }}">
                                                    @else
                                                        @if ($data->warehouse_id == 1)
                                                            @if ($data->web_id == 2)
                                                                <img src="{{ asset('admin') . '/warehouses/eurasia_logo.png' }}"
                                                                    style="width:200px;" alt="Eurasia Supplies">
                                                            @else
                                                                <img src="{{ media_url($data->warehouse->photo) }}" style="width:200px;"
                                                                    alt="{{ $data->warehouse->name }}">
                                                            @endif
                                                        @else
                                                            <img src="{{ media_url($data->warehouse->photo) }}"
                                                                alt="{{ $data->warehouse->name }}">
                                                        @endif
                                                    @endif
                                                @endif
                                            </a>
                                        </h1>
                                    </td>
                                    <td align="right" style="padding-right:10px">
                                        <h3 class="addressHead"><b style="font-size:18px;font-weight:800;">
                                                @if ($data->warehouse)
                                                    @if ($data->reseller_id != null)
                                                        {{ $reseller->name }}
                                                    @else
                                                        @if ($data->warehouse_id == 1)
                                                            @if ($data->web_id == 2)
                                                                Eurasia Supplies
                                                            @else
                                                                {{ $data->warehouse ? $data->warehouse->name : '' }}
                                                            @endif
                                                        @else
                                                            {{ $data->warehouse ? $data->warehouse->name : '' }}
                                                        @endif
                                                    @endif
                                                @endif
                                            </b><br />
                                        </h3>
                                        @if ($data->warehouse)
                                            @if ($data->warehouse_id == 1)
                                                @if ($data->reseller_id != null)
                                                    <h3 class="addressHead" style="line-height:16px;">
                                                        <br />{{ $reseller ? $reseller->address : '' }}<br />{{ $reseller ? $reseller->phone : '' }}
                                                        <br />{{ $reseller ? $reseller->email : '' }}
                                                    </h3>
                                                @else
                                                    @if ($data->web_id == 2)
                                                        <h3 class="addressHead" style="line-height:16px;">
                                                            <br />{{ $data->warehouse ? $data->warehouse->address : '' }}<br />01889841414
                                                            <br />{{ $data->warehouse ? $data->warehouse->email : '' }}
                                                        </h3>
                                                    @else
                                                        <h3 class="addressHead" style="line-height:16px;">
                                                            <br />{{ $data->warehouse ? $data->warehouse->address : '' }}<br />01300535353
                                                            <br />{{ $data->warehouse ? $data->warehouse->email : '' }}
                                                        </h3>
                                                    @endif
                                                @endif
                                            @else
                                                <h3 class="addressHead" style="line-height:16px;">
                                                    <br />{{ $data->warehouse ? $data->warehouse->address : '' }}<br />{{ $data->warehouse ? $data->warehouse->phone : '' }}
                                                    <br />{{ $data->warehouse ? $data->warehouse->email : '' }}
                                                </h3>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"><br /><br /></td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" width="50%">
                                        <table width="95%" border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td class="borderLt borderR padding15x10 tableHead">Billing Address
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="borderLt borderRb padding15x10"><br />
                                                    {{ ucfirst($data->billing_name) }} <br />
                                                    {{ $data->billing_address }}<br />
                                                    {{ $data->area ? ucfirst($data->billing_area->name) : '' }}<br />
                                                    {{ $data->district ? ucfirst($data->billing_district->district_name) : '' }}
                                                    <br /> <br />
                                                    {{ $data->billing_phone }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>

                                    <td align="right" valign="top" width="50%">
                                        <table width="95%" border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td class="borderLt borderR padding15x10 tableHead">Shipping Address:
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="borderLt borderRb padding15x10"><br />
                                                    {{ ucfirst($data->name) }} <br />
                                                    Address: @if ($data->address)
                                                        {{ $data->address }},
                                                    @endif
                                                    @if ($data->area)
                                                        {{ $data->area->name }},
                                                    @endif
                                                    <br />
                                                    @if ($data->district)
                                                        {{ $data->district->district_name }}
                                                    @endif
                                                    <br />
                                                    Phone:{{ $data->phone }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="left" valign="top" width="50%">
                                        <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-top:20px;">
                                            <tr>
                                                <td colspan="2" class="borderLt borderRb padding15x10"><b>Order ID:
                                                        @php
                                                            $extrastr = $data->id;
                                                            if (strlen($data->id) < 6) {
                                                                $extrastr = substr(
                                                                    '000000',
                                                                    0,
                                                                    floor(6 - strlen($data->id)),
                                                                );
                                                            } else {
                                                                $extrastr = substr(
                                                                    '0000000',
                                                                    0,
                                                                    floor(7 - strlen($data->id)),
                                                                );
                                                            }
                                                        @endphp
                                                        {{ 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
                                                    </b></td>
                                            </tr>
                                            <tr>
                                                <td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
                                                    <table>
                                                        <tr>
                                                            <td>Order Date:</td>
                                                            <td>{{ $data->order_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Expected Delivery:</td>
                                                            <?php
                        $date = $data->order_date;
                                                                                                                                                                                                                                                            ?>
                                                            <td>
                                                                {{ date('Y-m-d', strtotime($date . ' + 3 days')) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            {{-- <td>Shipping Carrier:</td> --}}
                                                            <td>
                                                            </td>
                                                        </tr>
                                                    </table>

                                                </td>

                                                <td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
                                                    <table>
                                                        <tr>
                                                            {{-- <td>Shipping Service:</td> --}}
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Payment By:</td>
                                                            <td>{{ $data->payment_term }} </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Payment Info:</td>
                                                            <td>
                                                                @if ($data->payment_status == 0)
                                                                    <b>
                                                                        {{ 'Due' }}
                                                                    </b>
                                                                @elseif($data->payment_status == 1 || $data->due == 0)
                                                                    <b>
                                                                        {{ 'Paid' }}
                                                                        <style>
                                                                            #list_table {
                                                                                background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat;
                                                                                background-position-y: center;
                                                                                backgorund-size: contain;
                                                                                background-color: transparent;
                                                                            }

                                                                            @media print {
                                                                                #list_table {
                                                                                    background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat !important;
                                                                                    -webkit-print-color-adjust: exact;
                                                                                    /* For webkit browsers */
                                                                                    print-color-adjust: exact;
                                                                                    /* For other browsers */
                                                                                }
                                                                            }
                                                                        </style>
                                                                    </b>
                                                                @else
                                                                    <b>
                                                                        {{ 'Partial' }}
                                                                    </b>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">&nbsp;</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <table width="100%" border="0" class="table table table-bordered" cellpadding="0"
                                            cellspacing="0" id="list_table">
                                            <thead>
                                                <tr>
                                                    <td width="8%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">SKU</td>
                                                    <td width="35%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Item</td>
                                                    {{-- <td width="10%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt padding15x10 tableText">Packaging</td> --}}
                                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Unit Price
                                                    </td>
                                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Sell Price
                                                    </td>
                                                    <td width="8%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb padding15x10 tableText">Quantity</td>
                                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                                        class="borderLt borderRb borderR padding15x10 tableText">Total
                                                        Price
                                                    </td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $sub_total = 0;
                                                @endphp


                                                @forelse ($data->order_items as $item)
                                                    @if ($item->quantity > 0)
                                                        <tr>
                                                            <td style='text-align:center;' width="10%"
                                                                class="borderLt borderRb padding15x10">
                                                                {{ $item->product_sku }}
                                                                &nbsp;
                                                                @if ($item->code)
                                                                    <small> <b> Code: {{ $item->code }} <b /> </small>
                                                                @endif
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10">
                                                                <span style="float:left;">{{ $item->product_name }}</span>
                                                            </td>
                                                            {{-- <td style='text-align:center;' class="borderLt padding15x10">{{
                                                                $item->product_sku }}</td> --}}
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->unit_price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->quantity }}
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb borderR padding15x10">
                                                                {{ $item->total_amount }}৳
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class=red18bold>There are currently no
                                                            Product
                                                            Order found
                                                        </td>
                                                    </tr>
                                                @endforelse

                                                @if ($sales_return->isNotEmpty())
                                                    <tr>

                                                        <th colspan="" style="padding: 5px 0"><strong> Returned
                                                                Items</strong></th>
                                                    </tr>
                                                @endif

                                                @php $return_total = 0; @endphp

                                                @foreach ($sales_return as $return_item)
                                                    @foreach ($return_item->product_return_item as $item)
                                                        {{-- {{ $return_item->purchase_return_item }} --}}

                                                        <tr style="background: #f0ad4e30">
                                                            <td style='text-align:center;' width="10%"
                                                                class="borderLt borderRb padding15x10">
                                                                {{ $item->product_sku }}
                                                                &nbsp;
                                                                @if ($item->code)
                                                                    <small> <b> Code: {{ $item->code }} <b /> </small>
                                                                @endif
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10">
                                                                <span style="float:left;">{{ $item->product_name }}</span>
                                                            </td>
                                                            {{-- <td style='text-align:center;' class="borderLt padding15x10">{{
                                                                $item->product_sku }}</td> --}}
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->unit_price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->price }}৳
                                                            </td>
                                                            <td style='text-align:center;' class="borderLt borderRb padding15x10"
                                                                valign="middle">
                                                                {{ $item->quantity }}
                                                            </td>

                                                            <td style='text-align:center;' class="borderLt borderRb borderR padding15x10"
                                                                valign="middle">
                                                                -{{ number_format($item->total_amount, 2) }}
                                                            </td>
                                                        </tr>

                                                        @php $return_total += $item->total_amount;  @endphp
                                                    @endforeach
                                                @endforeach

                                                @if ($sales_return->isNotEmpty())
                                                    <tr>
                                                        <td colspan="5" class="borderLt borderRb "
                                                            style="text-align:right; padding-right:10px;">Total Return
                                                            (BDT)
                                                        </td>
                                                        <td class="borderL borderR" style="text-align:center; padding-right:10px;">
                                                            {{ number_format($return_total, 2) }}
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td colspan="4" class="borderLt  padding15x10" style="border-left:none;">
                                                        &nbsp;</td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">Sub
                                                        Total
                                                    </td>
                                                    @php
                                                        $sub_total += $data->total_amount;
                                                    @endphp
                                                    <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                                        {{ $sub_total }} ৳
                                                    </td>
                                                </tr>

                                                @if ($data->order_discount > 0)
                                                    <tr>
                                                        <td colspan="4" class="borderLt  padding15x10" style="border-left:none;">
                                                            &nbsp;</td>
                                                        <td colspan="1" class="borderLt padding15x10 tableText">Order
                                                            Discount</td>

                                                        <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                                            {{ $data->order_discount ? $data->order_discount : 0 }}৳
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td colspan="4" style="border-left:none;">
                                                        &nbsp;</td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">Coupon
                                                        Discount</td>

                                                    <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                                        {{ $data->coupon_discount ? $data->coupon_discount : 0 }}৳
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                        This order is PROUDLY processed by
                                                    </td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">
                                                        Shipping &
                                                        Handling
                                                    </td>
                                                    <td class="borderLt borderR padding15x10" style="text-align:center;">
                                                        {{ $data->shipping_charge ? $data->shipping_charge : 0 }} ৳
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"> </td>
                                                    <td colspan="1" class="borderLt padding15x10 tableText">Tax
                                                    </td>
                                                    <td class="borderLt borderR padding15x10" style="text-align:center;">
                                                        {{ $data->taxes_value ? $data->taxes_value : 0 }} ৳
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                        <b>-----------------------------------</b>
                                                    </td>
                                                    <td colspan="1" class="borderLt borderB padding15x10 tableText"><b
                                                            style="text-size:16px;">ORDER TOTAL</b></td>
                                                    <td class="borderLt borderRb padding15x10" style="text-align:center;">
                                                        <b style="text-size:16px;">{{ $data->grand_total }} ৳</b>
                                                    </td>
                                                </tr>
                                                @if($data->due > 0)
                                                    <tr>
                                                        <td colspan="4">
                                                        </td>
                                                        <td colspan="1" class="borderLt borderB padding15x10 tableText"><b
                                                                style="text-size:16px;">DUE</b></td>
                                                        <td class="borderLt borderRb padding15x10" style="text-align:center;">
                                                            <b style="text-size:16px;">{{ $data->due }} ৳</b>
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td colspan="7"></td>
                                                </tr>

                                                <tr style="text-align:center;">
                                                    <td align="left" valign="middle" colspan="3">
                                                        <label for="">Note:</label>
                                                        <div class="note_div">
                                                            <b style="font-size:12px;position:relative;">{!! $data->sale_note !!}
                                                            </b>
                                                        </div>
                                                    </td>
                                                    <td align="right" valign="middle" colspan="4">
                                                        <div class="discount_div">
                                                            @php
                                                                $save_amout =
                                                                    $item->unit_price * $item->quantity -
                                                                    $item->total_amount +
                                                                    $data->coupon_discount;
                                                            @endphp
                                                            <b style="font-size:12px;position:relative;top:40px; color: red">You
                                                                saved
                                                                {{ $save_amout }} ৳ with this order!; </b>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                @if ($data->warehouse)
                                    <tr>
                                        <td>
                                            <h4>Thank you for buying from
                                                {{ $reseller ? $reseller->name : '' }}.
                                            </h4> <br />
                                        </td>
                                        <td> </td>
                                    </tr>
                                @endif

                            </table>
                        </td>
                    </tr>
                </table>
            @else
                <link href="{{ asset('admin') }}/styles/style.css" rel="stylesheet" type="text/css" />
                <link href="{{ asset('admin') }}/styles/pdf/savershall-invoice.css" rel="stylesheet" type="text/css" />
                <link href="{{ asset('admin') }}/styles/pdf/invoice.css" rel="stylesheet" type="text/css" />
                @php
                    $wh = $data->warehouse;
                    $whPhoto = trim((string) ($wh?->photo ?? ''));
                    $whName = trim((string) ($wh?->name ?? ''));
                    if ($data->warehouse_id == 1) {
                        if ($data->web_id == 1) {
                            $whName = 'Savers Pharma';
                            $whPhoto = asset('admin') . '/warehouses/saverspharma.png';
                        } elseif ($data->web_id == 2) {
                            $whName = 'Eurasia Supplies';
                            $whPhoto = asset('admin') . '/warehouses/eurasia_logo.png';
                        } elseif ($data->web_id == 3) {
                            $whName = 'Azan Wholesale';
                            $whPhoto = asset('admin') . '/warehouses/azan-logo.png';
                        }
                    }
                    $whPhone = trim((string) ($wh?->phone ?? ''));
                    if ($whPhone === '' && $data->warehouse_id == 1) {
                        $whPhone = $data->web_id == 2 ? '01889841414' : '01300535353';
                    }
                    $whAddress = trim((string) ($wh?->address ?? ''));
                    $whEmail = trim((string) ($wh?->email ?? ''));
                @endphp
                <div class="modal-body" style="width:950px;margin:0 auto">
                    <div class="text-center" style="margin-bottom:20px;">
                        @if ($data->warehouse)
                            @if ($data->warehouse_id == 1)
                                @if ($data->web_id == 1)
                                    <img src="{{ asset('admin') . '/warehouses/saverspharma.png' }}" style="width:200px;height:auto"
                                        alt="Savers Pharma">
                                @elseif($data->web_id == 2)
                                    <img src="{{ asset('admin') . '/warehouses/eurasia_logo.png' }}" style="width:200px;height:auto"
                                        alt="Eurasia Supplies">
                                @elseif($data->web_id == 3)
                                    <img src="{{ asset('admin') . '/warehouses/azan-logo.png' }}" style="width:200px;height:auto"
                                        alt="Azan Wholesale">
                                @else
                                    <img src="{{ media_url($data->warehouse->photo) }}" style="width:200px;height:auto"
                                        alt="{{ $data->warehouse->name }}">
                                @endif
                            @else
                                <img src="{{ media_url($data->warehouse->photo) }}" style="width:200px;height:auto"
                                    alt="{{ $data->warehouse->name }}">
                            @endif
                        @endif
                    </div>
                    <div class="well well-sm">
                        <div class="row bold">
                            <div class="col-xs-6">
                                <p class="bold">
                                    <b>Order ID:
                                        @php
                                            $extrastr = $data->id;
                                            if (strlen($data->id) < 6) {
                                                $extrastr = substr('000000', 0, floor(6 - strlen($data->id)));
                                            } else {
                                                $extrastr = substr('0000000', 0, floor(7 - strlen($data->id)));
                                            }
                                        @endphp
                                        {{ 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
                                    </b><br>
                                    Date: {{ $data->order_date }}<br>
                                    Reference: {{ $data->reference_no }}<br>
                                    Sale Status:
                                    @if ($data->order_status == 0)
                                        <span class="row_status label label-danger">{{ 'Canceled' }}</span>
                                    @elseif ($data->order_status == 1)
                                        <span class="row_status label label-info">{{ 'Pending' }}</span>
                                    @elseif ($data->order_status == 2)
                                        <span class="row_status label label-info">{{ 'Confirm' }}</span>
                                    @elseif ($data->order_status == 3)
                                        <span class="row_status label label-info">{{ 'Hold' }}</span>
                                    @elseif ($data->order_status == 4)
                                        <span class="row_status label label-info">{{ 'Shipped' }}</span>
                                    @elseif ($data->order_status == 5)
                                        <span class="row_status label label-success">{{ 'Delivered' }}</span>
                                    @elseif ($data->order_status == 6)
                                        <span class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-xs-6">
                                <p class="bold">Payment Status:
                                    @if ($data->payment_status == 2 && $data->due != 0)
                                        <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                    @elseif($data->payment_status == 0)
                                        <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                    @elseif($data->payment_status == 1 || $data->due == 0)
                                        <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                        <style>
                                            #paid_image {
                                                background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat;
                                                background-position-y: center;
                                                backgorund-size: contain;
                                                background-color: transparent;
                                            }

                                            @media print {
                                                #paid_image {
                                                    background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat !important;
                                                    -webkit-print-color-adjust: exact;
                                                    backgorund-size: contain;
                                                    /* For webkit browsers */
                                                    print-color-adjust: exact;
                                                    /* For other browsers */
                                                    background-color: transparent;
                                                }
                                            }
                                        </style>
                                    @endif
                                    <br>
                                    Due Date: {{ $data->due_date }}
                                </p>
                            </div>

                            <div class="clearfix"></div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="row" style="margin-bottom:15px;padding-left:10px;padding-right:10px;">
                        <div class="col-xs-6" style="margin-bottom:15px">
                            <b>Shipping Address:</b><br>
                            {{ ucfirst($data->name) }} <br />
                            Address: @if ($data->address)
                                {{ $data->address }},
                            @endif
                            @if ($data->area)
                                {{ $data->area->name }},
                            @endif
                            <br />
                            @if ($data->district)
                                {{ $data->district->district_name }}
                            @endif
                            <br />
                            Phone:{{ $data->phone }}

                        </div>

                        <div class="col-xs-6" style="text-align:right">
                            <div class="store-invoice-contact">
                                @if ($whName !== '' && $whPhoto !== '')
                                    <div class="warehouse-title">{{ $whName }}</div>
                                @endif
                                @if ($whPhone !== '')
                                    <p class="contact-line"><span class="contact-label">Mobile:</span> {{ $whPhone }}</p>
                                @endif
                                @if ($whAddress !== '')
                                    <div class="contact-line contact-address">{!! $whAddress !!}</div>
                                @endif
                                @if ($whEmail !== '')
                                    <p class="contact-line"><span class="contact-label">Email:</span> {{ $whEmail }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 table-responsive">
                        <table width="100%" border="0" class="table table table-bordered" cellpadding="0" cellspacing="0"
                            id="paid_image">

                            <thead>

                                <tr>
                                    <th>No.</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Sale Price</th>
                                    <th>Subtotal</th>
                                </tr>

                            </thead>


                            <tbody>
                                @php
                                    $grand_total = 0;
                                    $sale_grand_total = 0;
                                    $save_amout = 0;
                                @endphp
                                @forelse ($data->order_items as $item)
                                    @if ($item->quantity > 0)
                                        <tr>
                                            <td style="text-align:center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                                {{ $item->product?->name ?? $item->product_name }}
                                                <br>
                                                <small> SKU: {{ $item->product_sku }} </small>
                                                &nbsp;
                                                @if ($item->code)
                                                    <small> <b> Code: {{ $item->code }} <b /> </small>
                                                @endif
                                                @if ($item->serial_no)
                                                    <br>
                                                    <small> Serial: {{ $item->serial_no }} </small>
                                                @endif

                                            </td>
                                            <td style="text-align:center">
                                                {{ $item->quantity }}
                                            </td>
                                            <td style="text-align:center">{{ $item->unit_price }}</td>
                                            <td style="text-align:center">{{ $item->price }}</td>
                                            <td style="text-align:right">
                                                @php
                                                    $sub_total = $item->quantity * $item->price;
                                                    $grand_total += $sub_total;

                                                    $sub_sale_total = $item->quantity * $item->price;
                                                    $sale_grand_total += $sub_sale_total;
                                                @endphp
                                                {{ number_format($sub_total, 2) }}
                                            </td>
                                        </tr>
                                        @php
                                            $save_amout = $item->unit_price * $item->quantity - $item->total_amount;
                                        @endphp
                                    @endif
                                @empty
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endforelse

                                @if ($sales_return->isNotEmpty())
                                    <tr style="background: #f0ad4e30">
                                        <td></td>
                                        <td colspan="5"><strong> Returned Items</strong></td>
                                    </tr>
                                @endif

                                @php $return_total = 0; @endphp

                                @foreach ($sales_return as $return_item)
                                    @foreach ($return_item->product_return_item as $item)
                                        {{-- {{ $return_item->purchase_return_item }} --}}

                                        <tr>
                                            <td style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td style="vertical-align:middle;background: #f0ad4e30">
                                                {{ $item->product->name }}<br>
                                                <small> SKU: {{ $item->product->sku }} </small>

                                            </td>
                                            <td class="text-right">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="text-right">
                                                {{ $item->price }}
                                            </td>
                                            <td class="text-right">

                                                -{{ number_format($item->total_amount, 2) }}
                                            </td>
                                        </tr>

                                        @php $return_total += $item->total_amount;  @endphp
                                    @endforeach
                                @endforeach


                                @if ($sales_return->isNotEmpty())
                                    <tr>
                                        <td colspan="5" style="text-align:right; padding-right:10px;">Total Return
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ number_format($return_total, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">
                                        {{ number_format($grand_total, 2) }}
                                    </td>
                                </tr>

                                @php
                                    $order_discount = $data->order_discount ? $data->order_discount : 0;
                                @endphp
                                @if ($order_discount > 0)
                                    <tr>
                                        <td colspan="5" style="text-align:right; padding-right:10px;;">Order
                                            Discount (BDT)</td>
                                        <td style="text-align:right; padding-right:10px;">
                                            @php
                                                $total_discount = $grand_total - $sale_grand_total;
                                            @endphp
                                            {{ number_format($order_discount, 2) }}

                                        </td>
                                    </tr>
                                @endif
                                @if ($data->point_complete == 1)
                                    <tr>
                                        <td colspan="5" style="text-align:right; padding-right:10px;">Reduce Amount
                                            by Point (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ number_format($data->point_value, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                @php
                                    $tax = $data->taxes_value ? $data->taxes_value : 0;
                                @endphp
                                @if ($tax > 0)
                                    <tr>
                                        <td colspan="5" style="text-align:right; padding-right:10px;">Order Tax
                                            (BDT)</td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ $tax }}
                                        </td>
                                    </tr>
                                @endif

                                @if ($data->order_discount > 0)
                                    <tr>
                                        <td colspan="4" class="borderLt  padding15x10" style="border-left:none;">
                                            &nbsp;</td>
                                        <td colspan="1" class="borderLt padding15x10 tableText">Order
                                            Discount</td>

                                        <td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
                                            {{ $data->order_discount ? $data->order_discount : 0 }}৳
                                        </td>
                                    </tr>
                                @endif

                                @if ($data->coupon_discount > 0)
                                    <tr>
                                        <td colspan="5" style="text-align:right; padding-right:10px;">Coupon
                                            Discount</td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ $data->coupon_discount }}
                                        </td>
                                    </tr>
                                @endif

                                @php
                                    $shipping = $data->shipping_charge;
                                    $save_amout = $save_amout + $data->coupon_discount;
                                @endphp
                                @if ($shipping > 0)
                                    <tr>
                                        <td colspan="5" style="text-align:right; padding-right:10px;;">Shipping
                                            (BDT)</td>
                                        <td style="text-align:right; padding-right:10px;">

                                            {{ number_format($shipping, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                        @php
                                            $total =
                                                $sale_grand_total +
                                                $shipping +
                                                $tax -
                                                ($data->order_discount ? $data->order_discount : 0) -
                                                $data->point_value -
                                                $data->coupon_discount;
                                        @endphp
                                        {{ number_format($total, 2) }}

                                    </td>
                                </tr>

                                @if ($data->paid > 0)
                                    <tr>
                                        <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">

                                            {{ number_format($data->paid, 2) }}
                                        </td>
                                    </tr>
                                @endif

                                @if ($data->due > 0)
                                    <tr>
                                        <td colspan="5" style="text-align:right; font-weight:bold;"> Due Balance
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">
                                            {{ number_format($data->due, 2) }}
                                        </td>
                                    </tr>
                                @endif

                                <tr style="text-align:center;">
                                    <td align="left" valign="middle" colspan="2">
                                        <label for="">Note:</label>
                                        <div class="note_div">
                                            <b style="font-size:12px;position:relative;">{!! $data->sale_note !!} </b>
                                        </div>
                                    </td>
                                    @if ($save_amout > 0)
                                        <td colspan="2" style="text-align:right; font-weight:bold;color:red"> You
                                            saved (BDT)
                                        </td>
                                        <td colspan="2" style="text-align:right; font-weight:bold;color:red">
                                            {{ $save_amout }} with this order!
                                        </td>
                                    @endif
                                </tr>




                            </tbody>

                        </table>

                        <table width="100%" border="0" cellpadding="0" cellspacing="0" id="list_table">
                            @if ($data->warehouse)
                                @if ($data->warehouse_id == 1)
                                    @if ($data->web_id == 1)
                                        <tr>
                                            <td colspan="2">
                                                <b>Do you want to return your item?</b><br />
                                                Please read our return policy.<a target="_blank"
                                                    href="https://www.saverspharma.com/terms-and-conditions">
                                                    <b>Terms and Conditions</b>
                                                </a>
                                                <br />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h4>Thank you for buying from <a target="_blank"
                                                        href="https://www.saverspharma.com">SaversPharma</a>.
                                                </h4> <br />
                                            </td>
                                            <td> </td>
                                        </tr>
                                    @elseif ($data->web_id == 3)
                                        <tr>
                                            <td colspan="2">
                                                <b>Do you want to return your item?</b><br />
                                                Please read our return policy.<a target="_blank"
                                                    href="https://www.azanwholesale.com/terms-and-conditions">
                                                    <b>Terms and Conditions</b>
                                                </a>
                                                <br />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h4>Thank you for buying from <a target="_blank" href="https://www.azanwholesale.com">Azan
                                                        Wholesale</a>.
                                                </h4> <br />
                                            </td>
                                            <td> </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="2">
                                                <b>Do you want to return your item?</b><br />
                                                Please read our return policy.<a target="_blank" href="#">
                                                    <b>#Online Sale</b>
                                                </a>
                                                <br />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h4>Thank you for buying from <a target="_blank" href="https://www.azanwholesale.com">Azan
                                                        Wholesale</a>.
                                                </h4> <br />
                                            </td>
                                            <td> </td>
                                        </tr>
                                    @endif
                                @else
                                    <tr>
                                        <td>
                                            <h4>Thank you for buying from
                                                {{ $data->warehouse ? $data->warehouse->name : '' }}.
                                            </h4> <br />
                                        </td>
                                        <td> </td>
                                    </tr>

                                @endif
                            @endif

                        </table>
                    </div>
                </div>
            @endif
        @else
            <link href="{{ asset('admin') }}/styles/style.css" rel="stylesheet" type="text/css" />
            <link href="{{ asset('admin') }}/styles/helpers/bootstrap.min.css" rel="stylesheet" type="text/css" />
            <link href="{{ asset('admin') }}/styles/pdf/invoice.css" rel="stylesheet" type="text/css" />
            <style type="text/css">
                .branch-invoice-wrap {
                    max-width: 950px;
                    width: 100%;
                    margin: 0 auto;
                    padding: 20px 24px;
                    background: #ffffff;
                    box-sizing: border-box;
                }

                .branch-invoice-header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 24px;
                    padding-bottom: 14px;
                    margin-bottom: 16px;
                    border-bottom: 2px solid #e2e8f0;
                }

                .branch-invoice-brand {
                    flex: 0 0 auto;
                    max-width: 42%;
                }

                .branch-invoice-brand img {
                    max-width: 210px;
                    max-height: 76px;
                    width: auto;
                    height: auto;
                    object-fit: contain;
                    display: block;
                }

                .branch-invoice-fallback-name {
                    font-family: Tahoma, Geneva, sans-serif;
                    font-size: 22px;
                    font-weight: 700;
                    color: #1e293b;
                    letter-spacing: -0.2px;
                    margin: 0;
                }

                .branch-invoice-contact {
                    flex: 1 1 auto;
                    text-align: right;
                    font-family: Tahoma, Geneva, sans-serif;
                    color: #334155;
                    font-size: 13px;
                    line-height: 1.6;
                    text-transform: none;
                }

                .branch-invoice-contact .warehouse-title {
                    font-size: 17px;
                    font-weight: 700;
                    color: #0f172a;
                    margin: 0 0 4px 0;
                    line-height: 1.3;
                }

                .branch-invoice-contact .contact-line,
                .branch-invoice-contact .contact-address p {
                    margin: 0;
                    word-break: break-word;
                }

                .branch-invoice-contact .contact-label {
                    font-weight: 600;
                    color: #475569;
                }

                @media print {
                    @page {
                        margin: 10mm;
                    }

                    body {
                        margin: 0 !important;
                        padding: 0 !important;
                        background: #ffffff !important;
                    }

                    .branch-invoice-wrap {
                        width: 100% !important;
                        max-width: 100% !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    .branch-invoice-header {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        justify-content: space-between !important;
                        page-break-inside: avoid;
                        border-bottom: 1.5px solid #cbd5e1 !important;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }

                    .branch-invoice-brand img {
                        max-width: 185px !important;
                        max-height: 68px !important;
                    }
                }
            </style>
            @php
                $wh = $data->warehouse;
                $whPhoto = trim((string) ($wh?->photo ?? ''));
                $whName = trim((string) ($wh?->name ?? ''));
                $whPhone = trim((string) ($wh?->phone ?? ''));
                $whAddress = trim((string) ($wh?->address ?? ''));
                $whEmail = trim((string) ($wh?->email ?? ''));
            @endphp
            <div class="modal-body branch-invoice-wrap">
                <div class="branch-invoice-header">
                    <div class="branch-invoice-brand">
                        @if ($wh && $whPhoto !== '')
                            <img src="{{ media_url($whPhoto) }}" alt="{{ $whName }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <h2 class="branch-invoice-fallback-name" style="display: none;">{{ $whName }}</h2>
                        @elseif ($whName !== '')
                            <h2 class="branch-invoice-fallback-name">{{ $whName }}</h2>
                        @endif
                    </div>
                    @if ($wh)
                        <div class="branch-invoice-contact">
                            @if ($whName !== '' && $whPhoto !== '')
                                <div class="warehouse-title">{{ $whName }}</div>
                            @endif
                            @if ($whPhone !== '')
                                <p class="contact-line"><span class="contact-label">Mobile:</span> {{ $whPhone }}</p>
                            @endif
                            @if ($whAddress !== '')
                                <div class="contact-line contact-address">{!! $whAddress !!}</div>
                            @endif
                            @if ($whEmail !== '')
                                <p class="contact-line"><span class="contact-label">Email:</span> {{ $whEmail }}</p>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="well well-sm">
                    <div class="row bold">
                        <div class="col-xs-6">
                            <p class="bold">
                                <b>Order ID:
                                    @php
                                        $extrastr = $data->id;
                                        if (strlen($data->id) < 6) {
                                            $extrastr = substr('000000', 0, floor(6 - strlen($data->id)));
                                        } else {
                                            $extrastr = substr('0000000', 0, floor(7 - strlen($data->id)));
                                        }
                                    @endphp
                                    {{ 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
                                </b><br>
                                Date: {{ $data->order_date }}<br>
                                Reference: {{ $data->reference_no }}<br>
                                Sale Status:
                                @if ($data->order_status == 0)
                                    <span class="row_status label label-danger">{{ 'Canceled' }}</span>
                                @elseif ($data->order_status == 1)
                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                @elseif ($data->order_status == 2)
                                    <span class="row_status label label-info">{{ 'Confirm' }}</span>
                                @elseif ($data->order_status == 3)
                                    <span class="row_status label label-info">{{ 'Hold' }}</span>
                                @elseif ($data->order_status == 4)
                                    <span class="row_status label label-info">{{ 'Shipped' }}</span>
                                @elseif ($data->order_status == 5)
                                    <span class="row_status label label-success">{{ 'Delivered' }}</span>
                                @elseif ($data->order_status == 6)
                                    <span class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-xs-6">
                            <p class="bold">Payment Status:
                                @if ($data->payment_status == 2)
                                    <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                @elseif($data->payment_status == 0)
                                    <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                @elseif($data->payment_status == 1)
                                    <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                    <style>
                                        #paid_image {
                                            background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat;
                                            background-position-y: center;
                                            backgorund-size: contain;
                                            background-color: transparent;
                                        }

                                        @media print {
                                            #paid_image {
                                                background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat !important;
                                                -webkit-print-color-adjust: exact;
                                                backgorund-size: contain;
                                                /* For webkit browsers */
                                                print-color-adjust: exact;
                                                /* For other browsers */
                                                background-color: transparent;
                                            }
                                        }
                                    </style>
                                @endif
                                <br>
                                Due Date: {{ $data->due_date }}
                            </p>
                        </div>

                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="row" style="margin-bottom:15px;padding-left:10px;padding-right:10px;">
                    <div class="col-xs-6">
                        <b>Shipping Address:</b><br>
                        {{ ucfirst($data->name) }} <br />
                        Address: @if ($data->address)
                            {{ $data->address }},
                        @endif
                        @if ($data->area)
                            {{ $data->area->name }},
                        @endif
                        <br />
                        @if ($data->district)
                            {{ $data->district->district_name }}
                        @endif
                        <br />
                        Phone:{{ $data->phone }}

                    </div>

                    <!-- <div class="col-xs-6" style="text-align:right">
                                                                                                                                                        <b>From:</b>
                                                                                                                                                        @if ($data->warehouse)
                                                                                                                                                            @if ($data->warehouse_id == 1)
                                                                                                                                                                @if ($data->web_id == 2)
                                                                                                                                                                    <h2 style="margin-top:10px;">Eurasia Supplies </h2>
                                                                                                                                                                @else
                                                                                                                                                                    <h2 style="margin-top:10px;">{{ ucfirst($data->warehouse->name) }}</h2>
                                                                                                                                                                @endif
                                                                                                                                                            @else
                                                                                                                                                                <h2 style="margin-top:10px;">{{ ucfirst($data->warehouse->name) }}</h2>
                                                                                                                                                            @endif
                                                                                                                                                            Email: {{ $data->warehouse->email }}
                                                                                                                                                            <br>
                                                                                                                                                            Tel: @if ($data->warehouse)
                                                                                                                                                                @if ($data->warehouse_id == 1)
                                                                                                                                                                    @if ($data->web_id == 2)
                                                                                                                                                                        01889841414
                                                                                                                                                                    @else
                                                                                                                                                                        01300535353
                                                                                                                                                                    @endif
                                                                                                                                                                @else
                                                                                                                                                                    {{ $data->warehouse->phone }}
                                                                                                                                                                @endif
                                                                                                                                                            @endif
                                                                                                                                                            <br>
                                                                                                                                                            Address: {{ $data->warehouse->address }}
                                                                                                                                                        @endif
                                                                                                                                                    </div> -->

                </div>
                <div class="table-responsive">
                    <table width="100%" border="0" class="table table table-bordered" cellpadding="0" cellspacing="0"
                        id="paid_image">

                        <thead>

                            <tr>
                                <th>No.</th>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Sale Price</th>
                                <th>Subtotal</th>
                            </tr>

                        </thead>


                        <tbody>
                            @php
                                $grand_total = 0;
                                $sale_grand_total = 0;
                                $save_amout = 0;
                            @endphp
                            @forelse ($data->order_items as $item)
                                @if ($item->quantity > 0)
                                    <tr>
                                        <td style="text-align:center">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>
                                            {{ $item->product?->name ?? $item->product_name }}
                                            <br>
                                            <small> SKU: {{ $item->product_sku }} </small>
                                            &nbsp;
                                            @if ($item->code)
                                                <small> <b> Code: {{ $item->code }} <b /> </small>
                                            @endif
                                            @if ($item->serial_no)
                                                <br>
                                                <small> Serial: {{ $item->serial_no }} </small>
                                            @endif

                                        </td>
                                        <td style="text-align:center">
                                            {{ $item->quantity }}
                                        </td>
                                        <td style="text-align:center">{{ $item->unit_price }}</td>
                                        <td style="text-align:center">{{ $item->price }}</td>
                                        <td style="text-align:right">
                                            @php
                                                $sub_total = $item->quantity * $item->price;
                                                $grand_total += $sub_total;

                                                $sub_sale_total = $item->quantity * $item->price;
                                                $sale_grand_total += $sub_sale_total;
                                            @endphp
                                            {{ number_format($sub_total, 2) }}
                                        </td>
                                    </tr>
                                    @php
                                        $save_amout = $item->unit_price * $item->quantity - $item->total_amount;
                                    @endphp
                                @endif
                            @empty
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @endforelse

                            @if ($sales_return->isNotEmpty())
                                <tr style="background: #f0ad4e30">
                                    <td></td>
                                    <td colspan="5"><strong> Returned Items</strong></td>
                                </tr>
                            @endif

                            @php $return_total = 0; @endphp

                            @foreach ($sales_return as $return_item)
                                @foreach ($return_item->product_return_item as $item)
                                    {{-- {{ $return_item->purchase_return_item }} --}}

                                    <tr>
                                        <td style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td style="vertical-align:middle;background: #f0ad4e30">
                                            {{ $item->product->name }}<br>
                                            <small> SKU: {{ $item->product->sku }} </small>

                                        </td>
                                        <td class="text-right">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="text-right">
                                            {{ $item->price }}
                                        </td>
                                        <td class="text-right">

                                            -{{ number_format($item->total_amount, 2) }}
                                        </td>
                                    </tr>

                                    @php $return_total += $item->total_amount;  @endphp
                                @endforeach
                            @endforeach


                            @if ($sales_return->isNotEmpty())
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Total Return
                                        (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">
                                        {{ number_format($return_total, 2) }}
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="5" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                                </td>
                                <td style="text-align:right; padding-right:10px;">
                                    {{ number_format($grand_total, 2) }}
                                </td>
                            </tr>
                            @php
                                $order_discount = $data->order_discount ? $data->order_discount : 0;
                            @endphp
                            @if ($order_discount > 0)
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;;">Order Discount
                                        (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;">
                                        @php
                                            $total_discount = $grand_total - $sale_grand_total;
                                        @endphp
                                        {{ number_format($order_discount, 2) }}

                                    </td>
                                </tr>
                            @endif
                            @php
                                $tax = $data->taxes_value ? $data->taxes_value : 0;
                            @endphp
                            @if ($tax > 0)
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Order Tax (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">
                                        {{ $tax }}
                                    </td>
                                </tr>
                            @endif
                            @php
                                $shipping = $data->shipping_charge;
                            @endphp
                            @if ($shipping > 0)
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;;">Shipping (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">

                                        {{ number_format($shipping, 2) }}
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                </td>
                                <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                    @php
                                        $total =
                                            $sale_grand_total +
                                            $shipping +
                                            $tax -
                                            ($data->order_discount ? $data->order_discount : 0);
                                    @endphp
                                    {{ number_format($total, 2) }}

                                </td>
                            </tr>

                            @if ($data->paid > 0)
                                <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">

                                        {{ number_format($data->paid, 2) }}
                                    </td>
                                </tr>
                            @endif

                            @if ($data->due > 0)
                                <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;"> Due Balance (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">
                                        {{ number_format($data->due, 2) }}
                                    </td>
                                </tr>
                            @endif


                            @if ($save_amout > 0)
                                <tr>
                                    <td colspan="3" style="text-align:right; font-weight:bold;color:red"> You saved
                                        (BDT)
                                    </td>
                                    <td colspan="3" style="text-align:right; font-weight:bold;color:red">
                                        {{ $save_amout }} with this order!
                                    </td>
                                </tr>
                            @endif


                        </tbody>

                    </table>

                    <table width="100%" border="0" cellpadding="0" cellspacing="0" id="list_table">
                        @if ($data->warehouse)
                            @if ($data->warehouse_id == 1)
                                @if ($data->web_id == 2)
                                    <tr>
                                        <td colspan="2">
                                            <b>Do you want to return your item?</b><br />
                                            Please read our return policy.<a
                                                href="https://eurasiasupplies.com/page/pages%2F4-terms-condition">
                                                <b>https://eurasiasupplies.com/page/pages%2F4-terms-condition</b>
                                            </a>
                                            <br />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4>Thank you for buying from <a href="https://eurasiasupplies.com">EurasiaSupplies</a>.
                                            </h4> <br />
                                        </td>
                                        <td> </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="2">
                                            <b>Do you want to return your item?</b><br />
                                            Please read our return policy.<a
                                                href="https://www.saverspharma.com/pages%2Fterms-and-conditions">
                                                <b>Terms and Conditions</b>
                                            </a>
                                            <br />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4>Thank you for buying from <a href="https://www.saverspharma.com">SaversPharma</a>.
                                            </h4> <br />
                                        </td>
                                        <td> </td>
                                    </tr>
                                @endif
                            @else
                                <tr>
                                    <td>
                                        <h4>Thank you for buying from
                                            {{ $data->warehouse ? $data->warehouse->name : '' }}.
                                        </h4> <br />
                                    </td>
                                    <td> </td>
                                </tr>

                            @endif
                        @endif

                    </table>
                </div>
            </div>
        @endif
    @endif

</body>

</html>
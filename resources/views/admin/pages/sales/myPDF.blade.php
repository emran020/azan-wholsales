<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/invoice.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<style>
    /* Add any PDF-specific overrides here if needed */
    .table td {
        padding: 4px;
    }

    .bodyTable {
        width: 100% !important;
    }

    .pad-cell {
        padding: 6px 8px !important;
    }

    /* Allow tables (especially the items table) to break across pages and
       keep individual rows intact so nothing is clipped for large orders. */
    table {
        page-break-inside: auto;
    }

    tr {
        page-break-inside: avoid;
    }

    /* Smaller font for the items/totals table so it fits more per page */
    .table-bordered td,
    .table-bordered th {
        font-size: 12px;
    }

    .pdf-frame {
        border-left: 1px solid #7f7f7f;
        border-right: 1px solid #7f7f7f;
        border-top: 1px solid #7f7f7f;
        border-bottom: 1px solid #7f7f7f;
    }
</style>

<div class="pdf-frame">
    <table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
        <tr style="background:#CBCBCB;">
            <td align="left" valign="top" style="padding: 10px;">
                <h1 style="margin-top: 5px; margin-left: 10px;">
                    @if ($order_detail->warehouse->id == 1)
                        @if ($order_detail->web_id == 2)
                            <img src="{{ @App::make('url')->to('/') . '/storage/images//warehouse/0178349b40.png' }}"
                                style="width:200px;" alt="Eurasia Supplies">
                        @elseif ($order_detail->web_id == 3)
                            <img src="{{ @App::make('url')->to('/') . '/storage/images//warehouse/azan-wholesale.jpg' }}"
                                style="width:200px;" alt="Azan Wholesale">
                        @else
                            <img src="{{ media_url($order_detail->warehouse->photo) }}" style="width:200px;"
                                alt="{{ $order_detail->warehouse->name }}">
                        @endif
                    @else
                        <img src="{{ media_url($order_detail->warehouse->photo) }}" style="width:200px;"
                            alt="{{ $order_detail->warehouse->name }}">
                    @endif
                </h1>
            </td>
            <td align="right" style="padding: 10px;">
                <h3 class="addressHead"><b style="font-size:18px;font-weight:800;">
                        {{ ucfirst($order_detail->warehouse->name) }}
                    </b><br />
                </h3>
                <h3 class="addressHead" style="line-height:18px;">
                    {{ $order_detail->warehouse->address }}
                    <br />{{ $order_detail->warehouse->phone ?? '' }}
                    <br />{{ $order_detail->warehouse->email ?? '' }}
                </h3>
            </td>
        </tr>
        <tr>
            <td colspan="2"><br /></td>
        </tr>
        <tr>
            <td align="left" valign="top" width="50%" style="padding-right: 10px;">
                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="borderLt borderR pad-cell tableHead">To (Customer)</td>
                    </tr>
                    <tr>
                        <td class="borderLt borderRb pad-cell"><br />
                            <h2>{{ ucfirst($order_detail->name) }}</h2>
                            <div>
                                @if ($order_detail->area)
                                    {{ $order_detail->area->name }},
                                @endif
                                @if ($order_detail->district)
                                    {{ $order_detail->district->district_name }}
                                @endif
                                <br>
                                Phone: {{ $order_detail->phone }}<br>
                                Email: {{ $order_detail->email }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>

            <td align="right" valign="top" width="50%" style="padding-left: 15px;">
                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="borderLt borderR pad-cell tableHead">Invoice Details</td>
                    </tr>
                    <tr>
                        <td class="borderLt borderRb pad-cell"><br />
                            <div style="line-height: 1.8;">
                                <b>Invoice #:</b>
                                @php
                                    $extrastr = $order_detail->id;
                                    if (strlen($order_detail->id) < 6) {
                                        $extrastr = substr('000000', 0, floor(6 - strlen($order_detail->id)));
                                    } else {
                                        $extrastr = substr('0000000', 0, floor(7 - strlen($order_detail->id)));
                                    }
                                @endphp
                                ORD-{{ date('Ymd', strtotime($order_detail->order_date)) . '-' . $extrastr . $order_detail->id }}
                                @if (isset($locks[$order_detail->id]) && $locks[$order_detail->id]->user_id !== auth()->id())
                                    <i class="fa fa-lock text-danger"
                                        title="Locked by {{ $locks[$order_detail->id]->user_name }}"></i>
                                @endif
                                @if ($order_detail->reseller_order_id)
                                    <br>
                                    <b>Reseller Order Id:</b> {{ $order_detail->reseller_order_id }}
                                @endif
                                <br>
                                <b>Sale Status:</b>
                                @if ($order_detail->order_status == 0)
                                    {{ 'Canceled' }}
                                @elseif ($order_detail->order_status == 1)
                                    {{ 'Pending' }}
                                @elseif ($order_detail->order_status == 2)
                                    {{ 'Confirm' }}
                                @elseif ($order_detail->order_status == 3)
                                    {{ 'Hold' }}
                                @elseif ($order_detail->order_status == 4)
                                    {{ 'Shipped' }}
                                @elseif ($order_detail->order_status == 5)
                                    {{ 'Delivered' }}
                                @elseif ($order_detail->order_status == 6)
                                    {{ 'Partial-Delivered' }}
                                @endif
                                <br>
                                <b>Payment Status:</b>
                                @if ($order_detail->payment_status == 2)
                                    {{ 'Partial' }}
                                @elseif($order_detail->payment_status == 0)
                                    {{ 'Due' }}
                                @elseif($order_detail->payment_status == 1)
                                    {{ 'Paid' }}
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

    </table>

    <table width="100%" border="0" class="table table-bordered" cellpadding="0" cellspacing="0"
        style="margin-top: 30px;">
        <thead>
            <tr style="background-color: #f0f0f0;"> <!-- Added background color -->
                <td class="borderLt borderRb pad-cell tableText" style="text-align:center; font-weight:bold;">No.</td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:center; font-weight:bold;">Name</td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:center; font-weight:bold;">Quantity
                </td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:center; font-weight:bold;">Unit Price
                </td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:center; font-weight:bold;">Sale Price
                </td>
                <td class="borderLt borderRb borderR pad-cell tableText" style="text-align:center; font-weight:bold;">
                    Subtotal</td>
            </tr>
        </thead>
        <tbody>
            @php
                $grand_total = null;
            @endphp
            @foreach ($order_detail->order_items as $details)
                <tr>
                    <td class="borderLt borderRb pad-cell" style="text-align:center; vertical-align:middle;">
                        {{ $loop->iteration }}
                    </td>
                    <td class="borderLt borderRb pad-cell" style="vertical-align:middle;">
                        {{ $details->product->name }}
                        <br>
                        <small> SKU: {{ $details->product->sku }} </small>
                         &nbsp;
                        @if ($details->code)
                            <small> <b> Code: {{ $details->code }} <b/> </small>
                        @endif
                    </td>
                    <td class="borderLt borderRb pad-cell" style="text-align:center; vertical-align:middle;">
                        {{ $details->quantity }}
                    </td>
                    <td class="borderLt borderRb pad-cell" style="text-align:right; vertical-align:middle;">
                        {{ $details->unit_price }}
                    </td>
                    <td class="borderLt borderRb pad-cell" style="text-align:right; vertical-align:middle;">
                        {{ $details->price }}
                    </td>
                    <td class="borderLt borderRb borderR pad-cell" style="text-align:right; vertical-align:middle;">
                        @php
                            $sub_total = $details->total_amount;
                            $grand_total += $sub_total;
                        @endphp
                        {{ $sub_total }}
                    </td>
                </tr>
            @endforeach

            <!-- Totals -->
            <tr>
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt pad-cell tableText" style="text-align:right; white-space:nowrap;">Total (BDT)</td>
                <td class="borderLt borderR pad-cell tableText" style="text-align:right;">
                    {{ $grand_total }}
                </td>
            </tr>
            <tr>
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt pad-cell tableText" style="text-align:right; white-space:nowrap;">Order Discount
                </td>
                <td class="borderLt borderR pad-cell tableText" style="text-align:right;">
                    @php $discount = $order_detail->order_discount; @endphp
                    {{ $discount }}
                </td>
            </tr>
            <tr>
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt pad-cell tableText" style="text-align:right; white-space:nowrap;">
                    Order Tax <small>({{ $order_detail->tax_rate ? $order_detail->tax_rate->rate : 0 }})</small>
                </td>
                <td class="borderLt borderR pad-cell tableText" style="text-align:right;">
                    @php $tax = $order_detail->taxes_value; @endphp
                    {{ $tax }}
                </td>
            </tr>
            <tr>
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt pad-cell tableText" style="text-align:right; white-space:nowrap;">Shipping</td>
                <td class="borderLt borderR pad-cell tableText" style="text-align:right;">
                    @php $shipping = $order_detail->shipping_charge; @endphp
                    {{ $shipping }}
                </td>
            </tr>
            <tr style="background-color: #f0f0f0;"> <!-- Added background color -->
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt borderB pad-cell tableText"
                    style="text-align:right; font-weight:bold; white-space:nowrap;">Total Amount</td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:right; font-weight:bold;">
                    @php $total = $grand_total + $shipping + $tax - $discount; @endphp
                    {{ $total }}
                </td>
            </tr>
            <tr>
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt borderB pad-cell tableText" style="text-align:right; font-weight:bold;">Paid</td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:right; font-weight:bold;">
                    @php $paid = $order_detail->paid; @endphp
                    {{ $paid }}
                </td>
            </tr>
            <tr>
                <td colspan="4" class="borderLt pad-cell" style="border-left:none;">&nbsp;
                </td>
                <td class="borderLt borderB pad-cell tableText" style="text-align:right; font-weight:bold;">Balance</td>
                <td class="borderLt borderRb pad-cell tableText" style="text-align:right; font-weight:bold;">
                    {{ $total - $paid }}
                </td>
            </tr>

        </tbody>
    </table>

    <table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
        <!-- Notes -->
        <tr>
            <td colspan="2" style="padding-top: 20px;">
                @if ($order_detail->sale_note)
                    <div class="well well-sm">
                        <p class="bold" style="font-weight:bold; margin-bottom: 5px;">Sale Note:</p>
                        <div>{!! $order_detail->sale_note !!}</div>
                    </div>
                @endif
                @if ($order_detail->staff_note)
                    <div class="well well-sm" style="margin-top:15px;">
                        <p class="bold" style="font-weight:bold; margin-bottom: 5px;">Staff Note:</p>
                        <div>{!! $order_detail->staff_note !!}</div>
                    </div>
                @endif
            </td>
        </tr>
    </table>
</div>
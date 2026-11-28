@extends('admin.layouts.master')
@section('title')
    View Sale Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Sales</li>
                <li>View</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-file"></i>
                @if ($order_detail)
                    @php
                        $extrastr = $order_detail->id;
                        if (strlen($order_detail->id) < 6) {
							$extrastr = substr('000000', 0, floor(6 - strlen($order_detail->id)));
						}else{
							$extrastr = substr('0000000', 0, floor(7 - strlen($order_detail->id)));
						}
                    @endphp
                    ORD-{{ date('Ymd', strtotime($order_detail->order_date)) . '-' . $extrastr . $order_detail->id }}
                @endif

            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="" class="sledit">
                                    <i class="fa fa-edit"></i> Edit Sale </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-money"></i> View Payments </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-dollar"></i> Add Payment </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-envelope-o"></i> Send Email </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-truck"></i> Add Delivery </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-angle-double-left"></i> Return Sale </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="print-only col-xs-12">
                        <img src="" alt="Rasel Mahmud- ES">
                    </div>
                    <div class="well well-sm">

                        <div class="col-xs-4 border-right">

                            <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i></div>
                            <div class="col-xs-10">

                                <h2 class="">
                                    {{ ucfirst($order_detail->name) }}
                                </h2>
                                Tel:{{ $order_detail->phone }}
                                <br>
                                Email:{{ $order_detail->email }}
                                <br>
                                Address:
                                @if ($order_detail->address)
                                    {{ $order_detail->address }},
                                @endif
                                @if ($order_detail->area)
                                    {{ $order_detail->area->name }},
                                @endif
                                @if ($order_detail->district)
                                    {{ $order_detail->district->district_name }}
                                @endif
                            </div>
                            <div class="clearfix"></div>
                        </div>

                        <div class="col-xs-4 border-right">

                            <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">{{ $order_detail->user ? $order_detail->user->name : '' }}</h2>
                                {{-- {{ $order_detail->user ? $order_detail->user->address : ''   }}<br> --}}
                                {{-- <p></p>Tel: {{ $order_detail->user ? $order_detail->user->phone }}<br> --}}
                                Email: {{ $order_detail->user ? $order_detail->user->email : '' }}
                            </div>
                            <div class="clearfix"></div>

                        </div>

                        <div class="col-xs-4">
                            <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                            @if ($order_detail->web_id == 1)
                                <div class="col-xs-10">
                                    <h2 class="">Saverspharma</h2>
                                    @if ($order_detail->warehouse)
                                        Tel: {{ $order_detail->warehouse->phone }} <br>
                                        Email: {{ $order_detail->warehouse->email }}<br>
                                        Address: {!! $order_detail->warehouse->address !!}
                                    @endif
                                    <br>
                                </div>
                            @elseif($order_detail->web_id == 2)
                                <div class="col-xs-10">
                                    <h2 class="">Eurasia Supplies</h2>
                                    @if ($order_detail->warehouse)
                                        Tel: @if ($order_detail->warehouse)
                                            @if ($order_detail->warehouse_id == 1)
                                                @if ($order_detail->web_id == 2)
                                                    01889841414
                                                @else
                                                    01300535353
                                                @endif
                                            @else
                                                {{ $order_detail->warehouse->phone }}
                                            @endif
                                        @endif <br>
                                        Email: {{ $order_detail->warehouse->email }}<br>
                                        Address: {!! $order_detail->warehouse->address !!}
                                    @endif
                                    <br>
                                </div>
                            @else
                                @if ($order_detail->warehouse)
                                    <div class="col-xs-10">
                                        <h2 class="">{{ ucfirst($order_detail->warehouse->name) }}</h2>
                                        Tel: {{ $order_detail->warehouse->phone }} <br>
                                        Email: {{ $order_detail->warehouse->email }}<br>
                                        Address: {!! $order_detail->warehouse->address !!}
                                        <br>
                                    </div>
                                @endif
                            @endif
                            <div class="clearfix"></div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                    <div class="col-xs-7 pull-right">
                        <div class="col-xs-12 text-right order_barcodes">
                            @php
                                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                            @endphp

                            {!! $generator->getBarcode(
                                'ORD-' . date('Ymd', strtotime($order_detail->created_at)) . '-' . $order_detail->id,
                                $generator::TYPE_CODE_128,
                                1,
                                50,
                            ) !!}
                            {!! QrCode::size(100)->generate(route('admin.sales.view', $order_detail->id)) !!}
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="col-xs-5">
                        <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i></div>
                        <div class="col-xs-10">
                            <h2 class="">Reference:{{ $order_detail->reference_no }}</h2>

                            <p style="font-weight:bold;">Date: {{ $order_detail->order_date }}</p>

                            <p style="font-weight:bold;">Sale Status:
                                @if ($order_detail->order_status == 0)
                                    <span class="row_status label label-danger">{{ 'Canceled' }}</span>
                                @elseif ($order_detail->order_status == 1)
                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                @elseif ($order_detail->order_status == 2)
                                    <span class="row_status label label-info">{{ 'Confirm' }}</span>
                                @elseif ($order_detail->order_status == 3)
                                    <span class="row_status label label-info">{{ 'Hold' }}</span>
                                @elseif ($order_detail->order_status == 4)
                                    <span class="row_status label label-info">{{ 'Shipped' }}</span>
                                @elseif ($order_detail->order_status == 5)
                                    <span class="row_status label label-success">{{ 'Delivered' }}</span>
                                @elseif ($order_detail->order_status == 6)
                                    <span class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                                @endif
                            </p>

                            <p style="font-weight:bold;">
                                Payment Status :

                                @if ($order_detail->payment_status == 2)
                                    <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                @elseif($order_detail->payment_status == 0)
                                    <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                @elseif($order_detail->payment_status == 1)
                                    <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                @endif
                                @if (isset($total_refunded) && $total_refunded > 0)
                                    <span class="label label-danger" style="margin-left: 5px;">
                                        <i class="fa fa-undo"></i> Refunded: ৳{{ number_format($total_refunded, 2) }}
                                    </span>
                                @endif

                            </p>
                            @if (!empty($order_detail->attachment_url))
                                <p style="font-weight:bold;">
                                    Attachment:
                                    <a href="{{ $order_detail->attachment_url }}" target="_blank" title="View Attachment" class="tip btn btn-xs btn-info" data-original-title="Attachment">
                                        <i class="fa fa-chain"></i> View Attachment
                                    </a>
                                    @php
                                        $ext = strtolower(pathinfo(parse_url($order_detail->attachment_url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
                                    @endphp
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                                        <div style="margin-top: 5px;">
                                            <a href="{{ $order_detail->attachment_url }}" target="_blank">
                                                <img src="{{ $order_detail->attachment_url }}" alt="Attachment" style="max-height: 100px; max-width: 150px; border-radius: 4px; border: 1px solid #ddd; object-fit: contain;">
                                            </a>
                                        </div>
                                    @endif
                                </p>
                            @endif
                            <p>Due Date: 10/12/2021</p>
                            <p>&nbsp;</p>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped print-table order-table">

                            <thead>

                                <tr>
                                    <th style="text-align:center">No.</th>
                                    <th style="text-align:center">Name</th>
                                    <th style="text-align:center">Quantity</th>
                                    {{-- <th style="text-align:center">Unit Price</th> --}}
                                    <th style="text-align:center">Sale Price</th>
                                    <th style="text-align:center">Subtotal</th>
                                </tr>

                            </thead>

                            <tbody>
                                @php
                                    $grand_total = 0;
                                    $sale_grand_total = 0;
                                @endphp
                                @forelse ($order_detail->order_items as $details)
                                    @if ($details->quantity > 0)
                                        <tr>
                                            <td style="text-align:center">
                                                {{ $loop->iteration }}</td>
                                            <td>
                                                {{ $details->product->name }}
                                                <br>
                                                <small> SKU: {{ $details->product->sku }} </small>
                                                         &nbsp; &nbsp;
                                                    @if ($details->code)
                                                        <small> <b> Code: {{ $details->code }} <b/> </small>
                                                    @endif
                                                @if ($details->serial_no)
                                                    <br>
                                                    <small> Serial: {{ $details->serial_no }} </small>
                                                @endif

                                            </td>
                                            <td style="text-align:center">
                                                {{ $details->quantity }}</td>
                                            {{-- <td style="text-align:center">{{ $details->unit_price }}</td> --}}
                                            <td style="text-align:right; width:120px; padding-right:10px;">
                                                {{ $details->price }} </td>
                                            <td style="text-align:right">
                                                @php
                                                    $sub_total = $details->quantity * $details->price;
                                                    $grand_total += $sub_total;

                                                    $sub_sale_total = $details->quantity * $details->price;
                                                    $sale_grand_total += $sub_sale_total;
                                                @endphp
                                                {{ number_format($sub_total, 2) }}
                                            </td>
                                        </tr>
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
                                        <td colspan="4"><strong> Returned Items</strong></td>
                                    </tr>
                                @endif

                                @php $return_total = 0; @endphp

                                @foreach ($sales_return as $return_item)
                                    @foreach ($return_item->product_return_item as $item)
                                        {{-- {{ $return_item->purchase_return_item }} --}}

                                        <tr>
                                            <td
                                                style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                                {{ $loop->iteration }}</td>
                                            <td style="vertical-align:middle;background: #f0ad4e30">
                                                {{ $item->product->name }} <br>
                                                <small> SKU: {{ $item->product->sku }} </small>

                                            </td>
                                            <td
                                                style="width: 120px; text-align:center; vertical-align:middle;background: #f0ad4e30">
                                                {{ $item->quantity }}
                                            </td>
                                            <td
                                                style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">
                                                {{ $item->price }} </td>
                                            <td
                                                style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">

                                                -{{ number_format($item->total_amount, 2) }}
                                            </td>
                                        </tr>

                                        @php $return_total += $item->total_amount;  @endphp
                                    @endforeach
                                @endforeach
                            </tbody>
                            <tfoot>
                                @if ($sales_return->isNotEmpty())
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;">Total Return
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ number_format($return_total, 2) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="4" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">
                                        {{ number_format($grand_total, 2) }}
                                    </td>
                                </tr>
                                @php
                                    $order_discount = $order_detail->order_discount ? $order_detail->order_discount : 0;
                                @endphp
                                @if ($order_discount > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;;">Order Discount
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            @php
                                                $total_discount = $grand_total - $sale_grand_total;
                                            @endphp
                                            {{ number_format($order_discount, 2) }}

                                        </td>
                                    </tr>
                                @endif
                                @if ($order_detail->point_complete == 1)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;">Reduce Amount by
                                            Point (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ number_format($order_detail->point_value, 2) }}</td>
                                    </tr>
                                @endif
                                @php
                                    $tax = $order_detail->taxes_value ? $order_detail->taxes_value : 0;
                                @endphp
                                @if ($tax > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;">Order Tax (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">

                                            {{ number_format($tax, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                @php
                                    $shipping = $order_detail->shipping_charge ? $order_detail->shipping_charge : 0;
                                @endphp
                                @if ($shipping > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;;">Shipping (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">

                                            {{ number_format($shipping, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                        @php
                                            $total =
                                                $sale_grand_total +
                                                $shipping +
                                                $tax -
                                                ($order_detail->order_discount ? $order_detail->order_discount : 0) -
                                                $order_detail->point_value;
                                        @endphp
                                        {{ number_format($total, 2) }}

                                    </td>
                                </tr>
                                @if (isset($total_refunded) && $total_refunded > 0)
                                    <tr style="color: #b91c1c; background-color: #fef2f2;">
                                        <td colspan="4" style="text-align:right; font-weight:bold;">
                                            <i class="fa fa-undo"></i> Total Refunded (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                            -{{ number_format($total_refunded, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                @if ($order_detail->paid > 0 || (isset($total_refunded) && $total_refunded > 0))
                                    <tr>
                                        <td colspan="4" style="text-align:right; font-weight:bold;">Net Paid (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">

                                            {{ number_format($order_detail->paid, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                @if ($order_detail->due > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; font-weight:bold;"> Due Balance
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">
                                            {{ number_format($order_detail->due, 2) }}
                                        </td>
                                    </tr>
                                @endif


                            </tfoot>
                        </table>
                    </div>

                    @if(isset($customer_refunds) && $customer_refunds->isNotEmpty())
                        <div style="margin-top: 15px; margin-bottom: 20px;">
                            <div class="panel panel-default" style="border-left: 4px solid #d9534f; border-radius: 4px;">
                                <div class="panel-heading" style="background-color: #fdf7f7; font-weight: bold; color: #b91c1c; padding: 10px 15px;">
                                    <i class="fa fa-undo"></i> Customer Refund Disbursements ({{ $customer_refunds->count() }})
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" style="margin-bottom: 0;">
                                        <thead>
                                            <tr style="background-color: #f8fafc;">
                                                <th style="width: 40px; text-align: center;">#</th>
                                                <th>Voucher Invoice</th>
                                                <th>Date</th>
                                                <th>Return Ref</th>
                                                <th>Fund Type</th>
                                                <th>Method</th>
                                                <th>Trx / Ref</th>
                                                <th style="text-align: right;">Amount (BDT)</th>
                                                <th>Disbursed By</th>
                                                <th style="width: 80px; text-align: center;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($customer_refunds as $ref)
                                                <tr>
                                                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.sales.customer_refunds.voucher_pdf', $ref->id) }}" target="_blank" class="text-primary" style="font-weight: 600;">
                                                            {{ $ref->refund_invoice }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $ref->date ? \Carbon\Carbon::parse($ref->date)->format('d-m-Y') : $ref->created_at->format('d-m-Y') }}</td>
                                                    <td>
                                                        @if($ref->return)
                                                            <span class="label label-warning">{{ $ref->return->reference_no ?? ('RET #' . $ref->return_id) }}</span>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="label {{ $ref->fund_type === 'adjustment' ? 'label-info' : 'label-default' }}">
                                                            {{ ucfirst($ref->fund_type ?? 'refund') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge" style="background-color: #475569; text-transform: capitalize;">
                                                            {{ $ref->payment_method ?? 'Cash' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $ref->transaction_reference ?: '-' }}</td>
                                                    <td style="text-align: right; font-weight: bold; color: #b91c1c;">
                                                        ৳{{ number_format($ref->customer_refund_amount, 2) }}
                                                    </td>
                                                    <td>{{ $ref->creator->name ?? 'System' }}</td>
                                                    <td style="text-align: center;">
                                                        <a href="{{ route('admin.sales.customer_refunds.voucher_pdf', $ref->id) }}" 
                                                           target="_blank" 
                                                           class="btn btn-xs btn-primary" 
                                                           title="Print Refund Voucher">
                                                            <i class="fa fa-print"></i> PDF
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-xs-4">
                            @if ($order_detail->sale_note)
                                <div class="well well-sm">
                                    <p><strong> Sale Note: </strong></p>
                                    <p>{!! $order_detail->sale_note !!}</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-xs-4">
                            @if ($order_detail->staff_note)
                                <div class="well well-sm">
                                    <p><strong> Staff Note: </strong></p>
                                    <p>{!! $order_detail->staff_note !!}</p>
                                </div>
                            @endif
                        </div>

                        <div class="col-xs-4">
                            <div class="well well-sm">
                                <p>Created by: {{ $order_detail->user ? ucfirst($order_detail->user->name) : '' }} </p>
                                <br>
                                <p>Date: {{ $order_detail->created_at }}</p>
                            </div>
                        </div>
                    </div>

                    <div id="payment_buttons" class="row text-center padding10 no-print">

                        <div class="col-xs-6 text-center">
                            {{-- <form action="" method="post">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Paypal</button>
                            </form> --}}
                        </div>


                        <div class="col-xs-6 text-center">
                            {{-- <form action="" method="post">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Skrill</button>
                            </form> --}}
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <div class="buttons">
                <div class="btn-group btn-group-justified">
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                            title="" data-original-title="View Payments">
                            <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View Payments</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                            title="" data-original-title="Add Payment">
                            <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                            title="" data-original-title="Email">
                            <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('admin.sales.generatePDF', $order_detail->id) }}" class="tip btn btn-primary"
                            title="" data-original-title="Download as PDF">
                            <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                            title="" data-original-title="Add Delivery">
                            <i class="fa fa-truck"></i> <span class="hidden-sm hidden-xs">Add Delivery</span>
                        </a>
                    </div>
                        @if ($order_detail->payment_status == 1)
                           @else 
                    @can('sales-edit')
                        <div class="btn-group">
                            <a href="{{ route('admin.sales.edit', $order_detail->id) }}"
                                class="tip btn btn-warning tip sledit" title="" data-original-title="Edit">
                                <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                            </a>
                        </div>
                    @endcan
                        @endif
                    @can('sales-delete')
                        <div class="btn-group">
                            <a href="#" class="tip btn btn-danger bpo" title=""
                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $order_detail->id }}').submit(); }"
                                data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>">
                                <i class="fa fa-trash-o"></i>
                                <span class="hidden-sm hidden-xs">Delete</span>
                            </a>
                            <form method="POST" id="delete-form-{{ $order_detail->id }}"
                                action="{{ route('admin.sales.destroy', [$order_detail->id]) }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="_method" value="DELETE">
                            </form>
                        </div>
                    @endcan
                    <!--<div class="btn-group"><a href="http://localhost/azanholesale/admin/sales/excel/6457" class="tip btn btn-primary"  title="Download as Excel"><i class="fa fa-download"></i> Excel</a></div>-->
                </div>
            </div>
        </div>
    </div>
@endsection

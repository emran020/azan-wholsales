<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <a href="{{ route('admin.sales.printInvoice', $result->id) }}" class="btn btn-xs btn-default no-print pull-right"
        style="margin-right:15px;">
        <i class="fa fa-print"></i> Print </a>
    <h4 class="modal-title" id="myModalLabel">
        @if ($result)
            @php
                $extrastr = $result->id;
                if (strlen($result->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                } else {
                    $extrastr = substr('0000000', 0, floor(7 - strlen($result->id)));
                }
            @endphp
            ORD-{{ date('Ymd', strtotime($result->order_date)) . '-' . $extrastr . $result->id }}
        @endif
    </h4>
</div>
<div class="modal-body">


    <div class="text-center" style="margin-bottom:20px;">
        @if ($result->warehouse)
            @if ($result->warehouse_id == 1)
                @if ($result->reseller_id != null)
                    @php
                        $reseller = App\Models\Reseller::where('id', $result->reseller_id)->first();

                    @endphp
                    <img src="{{ @App::make('url')->to('/') . $reseller->logo }}" style="width:200px;height:95px"
                        alt="{{ $reseller->name }}">
                @else
                    @if ($result->web_id == 1)
                        <img src="{{ asset('admin') . '/warehouses/saverspharma.png' }}" style="width:200px;height:auto"
                            alt="Savers Pharma">
                    @elseif($result->web_id == 2)
                        <img src="{{ asset('admin') . '/warehouses/eurasia_logo.png' }}" style="width:200px;height:auto"
                            alt="Eurasia Supplies">
                    @elseif($result->web_id == 3)
                        <img src="{{ asset('admin') . '/warehouses/azan-logo.png' }}" style="width:200px;height:auto"
                            alt="Azan Wholesale">
                    @else
                        <img src="{{ media_url($result->warehouse->photo) }}" style="width:200px;height:auto"
                            alt="{{ $result->warehouse->name }}">
                    @endif
                @endif
            @else
                <img src="{{ media_url($result->warehouse->photo) }}" alt="{{ $result->warehouse->name }}">
            @endif
        @else
            @if ($result->reseller_id != null)
                @php
                    $reseller = App\Models\Reseller::where('id', $result->reseller_id)->first();

                @endphp
                <img src="{{ @App::make('url')->to('/') . $reseller->name }}" style="width:200px;height:auto"
                    alt="{{ $reseller->name }}">
                <h2 style="margin-top:10px;text-transform: capitalize;">{{ $reseller->name }}</h2>
            @else
                <p>Out of warehouse sale</p>
            @endif
        @endif
    </div>
    <div class="well well-sm">
        <div class="row bold">
            <div class="col-xs-5">
                <p class="bold">
                    Date: {{ $result->order_date }}<br>
                    Reference: {{ $result->reference_no }}<br>
                    @if($result->reseller_id != null)
                        Reseller Order Id: {{ $result->reseller_order_id ?? 'N/A' }}<br>
                    @endif
                    Sale Status:
                    @if ($result->order_status == 0)
                        <span class="row_status label label-danger">{{ 'Canceled' }}</span>
                    @elseif ($result->order_status == 1)
                        <span class="row_status label label-info">{{ 'Pending' }}</span>
                    @elseif ($result->order_status == 2)
                        <span class="row_status label label-info">{{ 'Confirm' }}</span>
                    @elseif ($result->order_status == 3)
                        <span class="row_status label label-info">{{ 'Hold' }}</span>
                    @elseif ($result->order_status == 4)
                        <span class="row_status label label-info">{{ 'Shipped' }}</span>
                    @elseif ($result->order_status == 5)
                        <span class="row_status label label-success">{{ 'Delivered' }}</span>
                    @elseif ($result->order_status == 6)
                        <span class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                    @endif
                    <br>
                    Payment Status:
                    @if ($result->payment_status == 2 && $result->due != 0)
                        <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                    @elseif($result->payment_status == 0)
                        <span class="payment_status label label-danger">{{ 'Due' }}</span>
                    @elseif($result->payment_status == 1 || $result->due == 0)
                        <span class="payment_status label label-success">{{ 'Paid' }}</span>
                    @endif
                    @if (isset($total_refunded) && $total_refunded > 0)
                        <span class="label label-danger" style="margin-left: 5px;">
                            <i class="fa fa-undo"></i> Refunded: ৳{{ number_format($total_refunded, 2) }}
                        </span>
                    @endif
                    <br>
                    Due Date: {{ $result->due_date }}
                    @if (!empty($result->attachment_url))
                        <br>
                        <strong>Attachment:</strong>
                        <a href="{{ $result->attachment_url }}" target="_blank" class="btn btn-xs btn-info" style="margin-top: 3px;">
                            <i class="fa fa-chain"></i> View Attachment
                        </a>
                        @php
                            $ext = strtolower(pathinfo(parse_url($result->attachment_url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
                        @endphp
                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                            <div style="margin-top: 5px;">
                                <a href="{{ $result->attachment_url }}" target="_blank">
                                    <img src="{{ $result->attachment_url }}" alt="Attachment" style="max-height: 80px; max-width: 120px; border-radius: 4px; border: 1px solid #ddd; object-fit: contain;">
                                </a>
                            </div>
                        @endif
                    @endif
                </p>
            </div>
            <div class="col-xs-7">
                @php

                    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                @endphp
                <div class="row" style="display: flex; align-items: center;">
                    <div class="col-xs-5">
                        {!! $generator->getBarcode(
    'ORD-' . date('Ymd', strtotime($result->created_at)) . '-' . $extrastr . $result->id,
        $generator::TYPE_CODE_128,
    1,
    50,
) !!}
                    </div>
                    <div class="col-xs-5">
                        {!! QrCode::size(100)->generate(route('admin.sales.view', $result->id)) !!}
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="row" style="margin-bottom:15px;">


        <div class="col-xs-6">
            To:<br>
            @if($result->store_address_id)
                {{-- {{$result->resellerStoreAddress}} --}}
                <h2 style="margin-top:10px;">{{ ucfirst($result->resellerStoreAddress->resellerStore->store_name ?? '') }}
                </h2>

                Tel: {{ $result->resellerStoreAddress->resellerStore->store_phone ?? ''}}
                <br>
                Address: @if ($result->resellerStoreAddress->address)
                    {{ $result->resellerStoreAddress->address ?? '' }},
                @endif
                @if ($result->resellerStoreAddress->area)
                    {{ $result->resellerStoreAddress->area->name }},
                @endif
                @if ($result->resellerStoreAddress->district)
                    {{ $result->resellerStoreAddress->district->district_name }}
                @endif
            @else
                <h2 style="margin-top:10px;">{{ ucfirst($result->name) }}
                </h2>

                Tel: {{ $result->phone }}
                <br>
                Email: {{ $result->email }}
                <br>
                Address: @if ($result->address)
                    {{ $result->address }},
                @endif
                @if ($result->area)
                    {{ $result->area->name }},
                @endif
                @if ($result->district)
                    {{ $result->district->district_name }}
                @endif
            @endif


        </div>

        <div class="col-xs-6">
            @if ($result->web_id != 3)
                @if ($result->warehouse)
                    @if ($result->warehouse_id == 1)
                        @if ($result->reseller_id != null)
                            From:
                            @if($result->store_address_id)
                                <h2 style="margin-top:10px;text-transform: capitalize;">{{ $result->warehouse->name ?? ''}}</h2>
                                Address: {{ $result->warehouse->address ?? '' }}
                            @else
                                @if($result->reseller_store_id != null)
                                    <h2 style="margin-top:10px;text-transform: capitalize;">{{ $result->resellerStore->store_name ?? ''}}</h2>
                                    Tel: {{ $result->resellerStore->store_phone ?? ''}}
                                    <br>
                                    Address: {{ $result->resellerStore->primaryAddress->address ?? '' }},
                                    {{ $result->resellerStore->primaryAddress->area->name ?? '' }},
                                    {{ $result->resellerStore->primaryAddress->district->district_name ?? '' }}
                                @else
                                    <h2 style="margin-top:10px;text-transform: capitalize;">
                                        {{ $result->reseller->resellerStores->store_name ?? ''}}
                                    </h2>
                                    Tel: {{ $result->reseller->resellerStores->store_phone ?? ''}}
                                    <br>
                                    Address: {{ $result->reseller->resellerStores->primaryAddress->address ?? '' }},
                                    {{ $result->reseller->resellerStores->primaryAddress->area->name ?? '' }},
                                    {{ $result->reseller->resellerStores->primaryAddress->district->district_name ?? '' }}
                                @endif
                            @endif
                        @else
                            @if ($result->web_id == 2)
                                <h2 style="margin-top:10px;">Eurasia Supplies</h2>
                            @else
                                <h2 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h2>
                            @endif
                            Email: {{ $result->warehouse->email }}
                            <br>
                            Tel: @if ($result->warehouse)
                                @if ($result->warehouse_id == 1)
                                    @if ($result->web_id == 2)
                                        01889841414
                                    @else
                                        01300535353
                                    @endif
                                @else
                                    {{ $result->warehouse->phone }}
                                @endif
                            @endif
                            <br>
                            Address: {{ $result->warehouse->address }}
                        @endif
                    @else
                        <!-- <h2 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h2>

                            Email: {{ $result->warehouse->email }}
                            <br>
                            Tel: @if ($result->warehouse)
                                @if ($result->warehouse_id == 1)
                                    @if ($result->web_id == 2)
                                        01889841414
                                    @else
                                        01300535353
                                    @endif
                                @else
                                    {{ $result->warehouse->phone }}
                                @endif
                            @endif
                            <br>
                            Address: {{ $result->warehouse->address }} -->
                    @endif
                @else
                    @if ($result->reseller_id != null)
                        @php
                            $reseller = App\Models\Reseller::where('id', $result->reseller_id)->first();

                        @endphp

                        <h2 style="margin-top:10px;text-transform: capitalize;">{{ $reseller->name }}</h2>
                        Email: {{ $reseller->email }}
                        <br>
                        Tel: {{ $reseller->phone }}
                        <br>
                        Address: {{ $reseller->address }}
                    @else
                        <h2 style="margin-top:10px;">No data found</h2>
                    @endif

                @endif
            @endif
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped print-table order-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Description</th>
                    <th>Order Quantity</th>
                    <th>Quantity</th>
                    <th>Sale Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grand_total = 0;
                    $sale_grand_total = 0;
                @endphp
                @forelse ($result->order_items as $details)
                    @if ($details->quantity > 0)
                        <tr>
                            <td style="text-align:center">
                                {{ $loop->iteration }}
                            </td>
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
                                @php echo (int) $details->sale_quantity @endphp
                            </td>
                            <td style="text-align:center">
                                {{ $details->quantity }}
                            </td>
                            <td style="text-align:center">{{ $details->price }}</td>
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
                        <td colspan="5"><strong> Returned Items</strong></td>
                    </tr>
                @endif

                @php
                    $return_total = 0;
                    $order_qty_map = [];
                    foreach ($result->order_items as $oi) {
                        $order_qty_map[$oi->product_id] = (int) ($oi->sale_quantity ?? $oi->quantity);
                    }
                @endphp

                @foreach ($sales_return as $return_item)
                    @foreach ($return_item->product_return_item as $item)
                        @php $orig_order_qty = $order_qty_map[$item->product_id] ?? 0; @endphp

                        <tr>
                            <td style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                {{ $loop->iteration }}
                            </td>
                            <td style="vertical-align:middle;background: #f0ad4e30">
                                {{ $item->product->name }}<br>
                                <small> SKU: {{ $item->product->sku }} </small>

                            </td>
                            <td style="text-align:center; vertical-align:middle;background: #f0ad4e30">
                                {{ $orig_order_qty }}
                            </td>
                            <td style="text-align:center; vertical-align:middle;background: #f0ad4e30">
                                @php echo (int) $item->quantity @endphp
                            </td>
                            <td style="text-align:right; vertical-align:middle;background: #f0ad4e30">
                                {{ $item->price }}
                            </td>
                            <td style="text-align:right; vertical-align:middle;background: #f0ad4e30">

                                -{{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>

                        @php $return_total += $item->total_amount;  @endphp
                    @endforeach
                @endforeach

                @foreach ($deletedProduct->order_items as $i => $details)
                    @if($deletedProduct->online_transfer == 1)
                        <tr class="danger">
                            <td style="text-align:center">
                                {{ $i + 1 }}
                            </td>
                            <td>
                                {{ $details->product->name }}
                                <br>
                                <small> SKU: {{ $details->product->sku }} </small>

                                @if ($details->serial_no)
                                    <br>
                                    <small> Serial: {{ $details->serial_no }} </small>
                                @endif

                            </td>
                            <td style="text-align:center">
                                @php echo (int) $details->sale_quantity @endphp
                            </td>
                            <td style="text-align:center">
                                {{ $details->quantity }}
                            </td>
                            <td style="text-align:center">{{ $details->price }}</td>
                            <td style="text-align:right">
                                @php
                                    $sub_total = $details->quantity * $details->price;
                                    $sub_sale_total = $details->quantity * $details->price;
                                @endphp
                                {{ number_format($sub_total, 2) }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
            <tfoot>
                @if ($sales_return->isNotEmpty())
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;">Total Return (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">{{ number_format($return_total, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="5" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px;">{{ number_format($grand_total, 2) }}</td>
                </tr>
                @php
                    $order_discount = $result->order_discount ? $result->order_discount : 0;
                @endphp
                @if ($order_discount > 0)
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">
                            @php
                                $total_discount = $grand_total - $sale_grand_total;
                            @endphp
                            {{ number_format($order_discount, 2) }}

                        </td>
                    </tr>
                @endif
                @if ($result->point_complete == 1)
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;">Reduce Amount by Point (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">{{ number_format($result->point_value, 2) }}
                        </td>
                    </tr>
                @endif
                @php
                    $tax = $result->taxes_value ? $result->taxes_value : 0;
                @endphp
                @if ($tax > 0)
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $tax }}
                        </td>
                    </tr>
                @endif

                @if ($result->coupon_code != '')
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;">Coupon Code</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $result->coupon_code }}
                        </td>
                    </tr>
                @endif
                @if ($result->coupon_discount > 0)
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;">Discount Amount</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $result->coupon_discount }}
                        </td>
                    </tr>
                @endif
                @php
                    $shipping = $result->shipping_charge;
                @endphp
                @if ($shipping > 0)
                    <tr>
                        <td colspan="5" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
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
                                ($result->order_discount ? $result->order_discount : 0) -
                                $result->point_value -
                                $result->coupon_discount;
                        @endphp
                        {{ number_format($total, 2) }}

                    </td>
                </tr>
                @if ($result->reseller_package_price > 0)
                    <tr>
                        <td colspan="5" style="text-align:right; font-weight:bold;">Packet
                        </td>
                        <td style="text-align:right; font-weight:bold;">
                            {{ $result->reseller_package_price ? $result->reseller_package_price : 0 }}
                        </td>
                    </tr>
                @endif

                @if (isset($total_refunded) && $total_refunded > 0)
                    <tr style="color: #b91c1c; background-color: #fef2f2;">
                        <td colspan="5" style="text-align:right; font-weight:bold;">
                            <i class="fa fa-undo"></i> Total Refunded (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px; font-weight:bold;">
                            -{{ number_format($total_refunded, 2) }}
                        </td>
                    </tr>
                @endif

                @if ($result->paid > 0 || (isset($total_refunded) && $total_refunded > 0))
                    <tr>
                        <td colspan="5" style="text-align:right; font-weight:bold;">Net Paid (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">

                            {{ number_format($result->paid, 2) }}
                        </td>
                    </tr>
                @endif

                @if ($result->due > 0)
                    <tr>
                        <td colspan="5" style="text-align:right; font-weight:bold;"> Due Balance (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">{{ number_format($result->due, 2) }}</td>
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
        <div class="col-xs-12 pull-left">
        </div>

        <div class="col-xs-4 pull-left">
            @if ($result->sale_note)
                <div class="well well-sm">
                    <p> <strong>Sale Note:</strong> </p>
                    <p>{!! $result->sale_note !!}</p>
                </div>
            @endif
        </div>
        <div class="col-xs-4 pull-left">
            @if ($result->staff_note)
                <div class="well well-sm">
                    <p> <strong>Staff Note:</strong> </p>
                    <p>{!! $result->staff_note !!}</p>
                </div>
            @endif
        </div>
        <div class="col-xs-4 pull-right">
            <div class="well well-sm">
                <p>Created by: {{ $result->user ? ucfirst($result->user->name) : '' }} </p> <br>
                <p>Date: {{ $result->created_at->format('d-m-Y h:i A') }}</p>
            </div>
        </div>
    </div>
    <div class="buttons">
        <div class="btn-group btn-group-justified">
            <div class="btn-group">
                <a href="" class="tip btn btn-primary" title="" data-toggle="modal" data-target="#myModal2"
                    data-original-title="Add Payment">
                    <i class="fa fa-dollar"></i>
                    <span class="hidden-sm hidden-xs">Payment</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" class="tip btn btn-primary" title="" data-toggle="modal" data-target="#myModal2"
                    data-original-title="Add Delivery">
                    <i class="fa fa-truck"></i>
                    <span class="hidden-sm hidden-xs">Delivery</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                    data-original-title="Email">
                    <i class="fa fa-envelope-o"></i>
                    <span class="hidden-sm hidden-xs">Email</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.sales.generatePDF', $result->id) }}" class="tip btn btn-primary" title=""
                    data-original-title="Download as PDF">
                    <i class="fa fa-download"></i>
                    <span class="hidden-sm hidden-xs">PDF</span>
                </a>
            </div>
            <div class="btn-group">
                @if($result->reseller_id == null)
                    <a href="{{ route('admin.sales.customer.invoice.excel', $result->id) }}" class="tip btn btn-primary"
                        title="" data-original-title="Invoice Excel">
                        <i class="fa fa-file-excel-o"></i>
                        <span class="hidden-sm hidden-xs">Excel</span>
                    </a>
                @else
                    <a href="{{ route('admin.sales.reseller.invoice.excel', $result->id) }}" class="tip btn btn-primary"
                        title="" data-original-title="Invoice Excel">
                        <i class="fa fa-file-excel-o"></i>
                        <span class="hidden-sm hidden-xs">Excel</span>
                    </a>
                @endif
            </div>
            <div class="btn-group">
                @if($result->reseller_id != null)
                    <a href="{{route('admin.reseller.details', $result->reseller_id)}}" class="tip btn btn-primary" title=""
                        data-original-title="Go To Reseller">
                        <i class="fa fa-info-circle"></i>
                        <span class="hidden-sm hidden-xs">Go To</span>
                    </a>
                @else
                    <a href="{{route('admin.customer.details', $result->customer_id)}}" class="tip btn btn-primary" title=""
                        data-original-title="Go To Customer">
                        <i class="fa fa-info-circle"></i>
                        <span class="hidden-sm hidden-xs">Go To</span>
                    </a>
                @endif
            </div>

            @if (
                    $result->order_status == 0 ||
                    $result->order_status == 4 ||
                    $result->order_status == 5 ||
                    $result->order_status == 6 || $result->payment_status == 1
                )
            @else
                @can('sales-edit')
                    @if(($result->online_transfer == 1 && $result->transfer_status == 'completed') || ($result->online_transfer == 0 && $result->transfer_status != 'completed'))
                        <div class="btn-group">
                            <a href="{{ route('admin.sales.edit', [$result->id, 'page' => request()->page, 'keyword' => request()->keyword, 'per_page_filter' => request()->per_page, 'shop_filter' => request()->shop_filter, 'warehouse_id_filter' => request()->warehouse_id_filter, 'reseller_id_filter' => request()->reseller_id_filter]) }}"
                                class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                                <i class="fa fa-edit"></i>
                                <span class="hidden-sm hidden-xs">Edit</span>
                            </a>
                        </div>
                    @endif
                @endcan
            @endif

            @if (
                    $result->payment_status == 1 ||
                    $result->payment_status == 2 ||
                    $result->order_status == 4 ||
                    $result->order_status == 5 ||
                    $result->order_status == 6
                )
            @else
                @can('sales-delete')
                    <div class="btn-group">
                        <a href="#" class="tip btn btn-danger bpo" title=""
                            onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $result->id }}').submit(); }"
                            data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>">
                            <i class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a>
                        <form method="POST" id="delete-form-{{ $result->id }}"
                            action="{{ route('admin.sales.destroy', [$result->id]) }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="_method" value="DELETE">
                        </form>
                    </div>
                @endcan
            @endif
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function () {
            $('.tip').tooltip();
        });
    </script>
</div>
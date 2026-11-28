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
				}else{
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
                @if ($result->web_id == 2)

                    <img src="{{ asset('admin') }} . '/warehouses/eurasia_logo.png' }}"
                        style="width:200px;height:95px" alt="Eurasia Supplies">
                @else
                    <img src="{{ @App::make('url')->to('/') . $result->warehouse->photo }}"
                        style="width:200px;height:95px" alt="{{ $result->warehouse->name }}">
                @endif
            @else
                <img src="{{ @App::make('url')->to('/') . $result->warehouse->photo }}"
                    alt="{{ $result->warehouse->name }}">
            @endif
        @endif
    </div>
    <div class="well well-sm">
        <div class="row bold">
            <div class="col-xs-5">
                <p class="bold">
                    Date: {{ $result->order_date }}<br>
                    Reference: {{ $result->reference_no }}<br>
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
                    <br>
                    Due Date: {{ $result->due_date }}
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

        </div>

        <div class="col-xs-6">
            From:
            @if ($result->warehouse)
                @if ($result->warehouse_id == 1)
                    @if ($result->web_id == 2)
                        <h2 style="margin-top:10px;">Eurasia Supplies</h2>
                    @else
                        <h2 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h2>
                    @endif
                @else
                    <h2 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h2>
                @endif
                Email: {{ $result->warehouse->email }}
                <br>
                Tel: {{ $result->warehouse->phone }}
                <br>
                Address: {{ $result->warehouse->address }}
            @endif
        </div>

    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped print-table order-table">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Description</th>
                    <th>Quantity</th>


                     {{-- new cost_price for temp--}}
                    <th>Cost Price</th>
                    <th>Cost subTotal</th>

                    <th>Sale Price</th>
                    <th>Subtotal</th>
                </tr>

            </thead>


            <tbody>
                @php
                    $grand_total = 0;
                    $sale_grand_total = 0;
                    $grand_cost_total=0;
                @endphp
                @forelse ($result->order_items as $details)
                    @if ($details->quantity > 0)
                        <tr>
                            <td style="text-align:center">
                                {{ $loop->iteration }}</td>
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
                                {{ $details->quantity }}</td>




                                {{-- new cost_price for temp--}}
                            <td style="text-align:center">{{ $details->cost_price }}</td>
                            @php
                                $cost_total = $details->quantity * $details->cost_price;
                                $grand_cost_total += $cost_total;
                            @endphp
                            <td style="text-align:center">{{ $cost_total }}</td>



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

                @php $return_total = 0; @endphp

                @foreach ($sales_return as $return_item)
                    @foreach ($return_item->product_return_item as $item)
                        {{-- {{ $return_item->purchase_return_item }} --}}

                        <tr>
                            <td style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                {{ $loop->iteration }}</td>
                            <td style="vertical-align:middle;background: #f0ad4e30">
                                {{ $item->product->name }}<br>
                                <small> SKU: {{ $item->product->sku }} </small>

                            </td>
                            <td class="text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="text-right">
                                {{ $item->price }} </td>
                            <td class="text-right">

                                -{{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>

                        @php $return_total += $item->total_amount;  @endphp
                    @endforeach
                @endforeach

            </tbody>

            {{-- new footer for temp--}}
            <tfoot>
                @if ($sales_return->isNotEmpty())
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Total Return (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">{{ number_format($return_total, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align:right; padding-right:10px;">Cost Total (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px;">{{ $grand_cost_total }}</td>
                    <td>Unit Total (BDT)</td>
                    <td style="text-align:right; padding-right:10px;">{{ number_format($grand_total, 2) }}</td>
                </tr>
                @php
                    $order_discount = $result->order_discount ? $result->order_discount : 0;
                @endphp
                @if ($order_discount > 0)
                    <tr>
                        <td colspan="6" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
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
                        <td colspan="6" style="text-align:right; padding-right:10px;">Reduce Amount by Point (BDT)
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
                        <td colspan="6" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $tax }}
                        </td>
                    </tr>
                @endif

                @if ($result->coupon_code != '')
                    <tr>
                        <td colspan="6" style="text-align:right; padding-right:10px;">Coupon Code</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $result->coupon_code }}
                        </td>
                    </tr>
                @endif
                @if ($result->coupon_discount > 0)
                    <tr>
                        <td colspan="6" style="text-align:right; padding-right:10px;">Discount Amount</td>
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
                        <td colspan="6" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">

                            {{ number_format($shipping, 2) }}
                        </td>
                    </tr>
                @endif
                <tr>
                    <td colspan="6" style="text-align:right; font-weight:bold;">Total Amount (BDT)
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

                @if ($result->paid > 0)
                    <tr>
                        <td colspan="6" style="text-align:right; font-weight:bold;">Paid (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">

                            {{ number_format($result->paid, 2) }}
                        </td>
                    </tr>
                @endif

                @if ($result->due > 0)
                    <tr>
                        <td colspan="6" style="text-align:right; font-weight:bold;"> Due Balance (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">{{ number_format($result->due, 2) }}</td>
                    </tr>
                @endif


            </tfoot>

            {{-- old --}}
            {{-- <tfoot>
                @if ($sales_return->isNotEmpty())
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Total Return (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">{{ number_format($return_total, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px;">{{ number_format($grand_total, 2) }}</td>
                </tr>
                @php
                    $order_discount = $result->order_discount ? $result->order_discount : 0;
                @endphp
                @if ($order_discount > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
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
                        <td colspan="4" style="text-align:right; padding-right:10px;">Reduce Amount by Point  (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">{{ number_format($result->point_value, 2) }}</td>
                    </tr>
                @endif
                @php
                    $tax = $result->taxes_value ? $result->taxes_value : 0;
                @endphp
                @if ($tax > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $tax }}
                        </td>
                    </tr>
                @endif

				@if ($result->coupon_code != '')
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Coupon Code</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $result->coupon_code }}
                        </td>
                    </tr>
                @endif
				@if ($result->coupon_discount > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Discount Amount</td>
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
                        <td colspan="4" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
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
                            $total = $sale_grand_total + $shipping + $tax - ($result->order_discount ? $result->order_discount : 0)-$result->point_value-$result->coupon_discount;
                        @endphp
                        {{ number_format($total, 2) }}

                    </td>
                </tr>

                @if ($result->paid > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">

                            {{ number_format($result->paid, 2) }}
                        </td>
                    </tr>
                @endif

                @if ($result->due > 0)

					<tr>
						<td colspan="4" style="text-align:right; font-weight:bold;"> Due Balance (BDT)
						</td>
						<td style="text-align:right; font-weight:bold;">{{ number_format($result->due, 2) }}</td>
					</tr>

                @endif


            </tfoot> --}}
        </table>
    </div>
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
                <p>Date: {{ $result->created_at }}</p>
            </div>
        </div>
    </div>
    <div class="buttons">
        <div class="btn-group btn-group-justified">
            <div class="btn-group">
                <a href="" class="tip btn btn-primary" title="" data-toggle="modal"
                    data-target="#myModal2" data-original-title="Add Payment">
                    <i class="fa fa-dollar"></i>
                    <span class="hidden-sm hidden-xs">Payment</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" class="tip btn btn-primary" title="" data-toggle="modal"
                    data-target="#myModal2" data-original-title="Add Delivery">
                    <i class="fa fa-truck"></i>
                    <span class="hidden-sm hidden-xs">Delivery</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary"
                    title="" data-original-title="Email">
                    <i class="fa fa-envelope-o"></i>
                    <span class="hidden-sm hidden-xs">Email</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.sales.generatePDF', $result->id) }}" class="tip btn btn-primary"
                    title="" data-original-title="Download as PDF">
                    <i class="fa fa-download"></i>
                    <span class="hidden-sm hidden-xs">PDF</span>
                </a>
            </div>
            @if (
                $result->order_status == 0 ||
                    $result->order_status == 4 ||
                    $result->order_status == 5 ||
                    $result->order_status == 6)
            @else
                <div class="btn-group">
                    <a href="{{ route('admin.sales.edit', $result->id) }}" class="tip btn btn-warning sledit"
                        title="" data-original-title="Edit">
                        <i class="fa fa-edit"></i>
                        <span class="hidden-sm hidden-xs">Edit</span>
                    </a>
                </div>
            @endif

            @if (
                $result->payment_status == 1 ||
                    $result->payment_status == 2 ||
                    $result->order_status == 4 ||
                    $result->order_status == 5 ||
                    $result->order_status == 6)
            @else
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
            @endif
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.tip').tooltip();
        });
    </script>
</div>

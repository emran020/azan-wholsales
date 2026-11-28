<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<div>
    <div class="row">
        <div class="col-lg-12">
            <div class="text-center">
                <img src="{{ media_url($purchase_details->warehouse->photo) }}"
                    alt="{{ $purchase_details->warehouse->name }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    <div class="col-xs-4">
                        <p>
                        <h2 class="">Reference: {{ $purchase_details->reference_no }}
                        </h2>
                        <p>Date:
                            {{ $purchase_details->purchase_date }}</p>
                        <p>Purchase Status:
                            @if ($purchase_details->status == 0)
                                <span class="">{{ 'Returned' }}</span>
                            @elseif($purchase_details->status == 1)
                                <span class="">{{ 'Pending' }}</span>
                            @elseif($purchase_details->status == 2)
                                <span class="">
                                    {{ 'Partial Returned' }}</span>
                            @elseif($purchase_details->status == 3)
                                <span class="">{{ 'Received' }}</span>
                            @else
                            @endif
                        </p>
                        <p>Payment Status:
                            @if ($purchase_details->payment_status == 1)
                                <span class="">{{ 'Paid' }}</span>
                            @elseif($purchase_details->payment_status == 2)
                                <span class="">{{ 'Partial' }}</span>
                            @else
                                <span class="">{{ 'Due' }}</span>
                            @endif
                        </p>
                        </p>
                    </div>
                    <div class="col-xs-6 pull-right text-right order_barcodes">
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                            <table>
                                <tr>
                                    <td>{!! $generator->getBarcode(
                                        'ORD-' . date('Ymd', strtotime($purchase_details->created_at)) . '-' . $purchase_details->id,
                                        $generator::TYPE_CODE_128,
                                        1,
                                        50,
                                    ) !!}</td>
                                    <td>
                                        <div style="text-align: right; margin-left: 10px">
                                        <img src="data:image/png;base64, {!! base64_encode(QrCode::size(100)->generate(route('admin.purchase.show', $purchase_details->id))) !!} ">
                                    </div>
                                    </td>
                                </tr>
                            </table>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
            <div class="col-xs-5">
                <h2 class="">{{ $purchase_details->supplier->name }}</h2>
                Attn: {{ ucfirst($purchase_details->supplier->name) }}<br>
                <p></p>Tel:{{ $purchase_details->supplier->phone }}
                <br>Email:{{ $purchase_details->supplier->email }}
                <div class="clearfix"></div>
            </div>

            <div class="col-xs-5">
                <h2 class="">{{ ucfirst($purchase_details->warehouse->name) }}</h2>
                {{ $purchase_details->supplier->company }}
                <p>{{ $purchase_details->supplier->address }},
                    {{ $purchase_details->supplier->city }},
                    {{ $purchase_details->supplier->state }},{{ $purchase_details->supplier->postal }}
                </p><br>
                <div class="clearfix"></div>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Cost</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $grand_total = null;
                        @endphp
                        @foreach ($purchase_details->purchase_items as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->product->name }} </td>
                                <td class="text-right">
                                    {{ $item->quantity }}
                                </td>
                                <td class="text-right">
                                    {{ $item->product->cost_price }} </td>
                                <td class="text-right">
                                    @php
                                        $sub_total = $item->quantity * $item->product->cost_price;
                                        $grand_total += $sub_total;
                                    @endphp
                                    {{ $sub_total }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">Total
                                Amount
                                (BDT)
                            </td>
                            <td>
                                {{ $grand_total }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">Paid
                                (BDT)
                            </td>
                            <td>
                                @php
                                    $paid = $purchase_details->paid;
                                @endphp
                                {{ $paid }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                Balance (BDT)
                            </td>
                            <td>
                                @php
                                    $balance = $grand_total - $paid;
                                @endphp
                                {{ $balance }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-xs-7 pull-left">
                <div class="well well-sm">
                    <p class="bold">Note:</p>

                    <div>{!! $purchase_details->note !!}</div>
                </div>

            </div>
            <div class="col-xs-4 pull-right">
                <p>Created by : {{ $purchase_details->user ? $purchase_details->user->name : '' }} </p>

                <p>Date: {{ $purchase_details->purchase_date }} </p>

                <p>&nbsp;</p>

                <p>&nbsp;</p>
                <hr>
                <p>Stamp & Signature </p>
            </div>
        </div>


    </div>
</div>
</div>

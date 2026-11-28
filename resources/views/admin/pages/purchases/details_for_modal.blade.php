<div class="row">
    <div class="col-lg-12">
        <div class="alerts-con"></div>
        <div class="box">
            <div class="box-header">
                <h2 class="">
                    @php
                        $extrastr = $purchase_details->id;
                        if (strlen($purchase_details->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($purchase_details->id)));
                        }
                    @endphp
                    PRS-{{ date('Ymd', strtotime($purchase_details->purchase_date)) . '-' . $extrastr . $purchase_details->id }}
                </h2>
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="clearfix"></div>
                        <div class="print-only col-xs-12">
                            <img src="" alt="Azan Wholesale">
                        </div>
                        <div class="well well-sm">
                            <div class="row">
                                <div class="col-xs-4 border-right">
                                    <div class="col-xs-3"><i class="fa fa-building-o fa-3x text-muted"></i></div>
                                    <div class="col-xs-9">
                                        <h4 style="margin-top:0; font-weight:bold; color:#428bca;">{{ $purchase_details->supplier->company }}</h4>
                                        <strong>Attn:</strong> {{ $purchase_details->supplier->name }}
                                        <div style="margin-top:10px;">
                                            <p style="margin-bottom:2px;"><strong>Tel:</strong> {{ $purchase_details->supplier->phone }}</p>
                                            <p style="margin-bottom:2px;"><strong>Email:</strong> {{ $purchase_details->supplier->email }}</p>
                                            <p style="margin-bottom:2px;"><strong>Address:</strong> {{ $purchase_details->supplier->address }}</p>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="col-xs-3"><i class="fa fa-truck fa-3x text-muted"></i></div>
                                    <div class="col-xs-9">
                                        <h4 style="margin-top:0; font-weight:bold;">{{ $purchase_details->warehouse->name }}</h4>
                                        <p style="margin-bottom:2px;">{{ $purchase_details->supplier->company }}</p>
                                        <p style="margin-bottom:2px;">
                                            {{ $purchase_details->supplier->address }},
                                            {{ $purchase_details->supplier->city }},
                                            {{ $purchase_details->supplier->state }}, {{ $purchase_details->supplier->postal }}
                                        </p>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>

                                <div class="col-xs-4 border-left">
                                    <div class="col-xs-3"><i class="fa fa-file-text-o fa-3x text-muted"></i></div>
                                    <div class="col-xs-9">
                                        <h4 style="margin-top:0; font-weight:bold;">Reference: {{ $purchase_details->reference_no }}</h4>
                                        <p style="margin-bottom:2px;"><strong>Date:</strong> {{ $purchase_details->purchase_date }}</p>
                                        <p style="margin-bottom:2px;"><strong>Payment Status:</strong>
                                            @if ($purchase_details->payment_status == 1)
                                                <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                            @elseif($purchase_details->payment_status == 2)
                                                <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                            @else
                                                <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                            @endif

                                        </p>
                                        <p style="margin-bottom:5px;"><strong>Gateway:</strong>
                                            {{ ucfirst($purchase_details->payment_gateway) }}
                                        </p>
                                    </div>
                                    <div class="clearfix"></div>
                                    
                                    <div style="margin-top:15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 0 5px;">
                                        @php
                                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                        @endphp
                                        <div style="flex: 1; min-width: 120px; overflow: hidden;">
                                            <div style="width: 100%; overflow: hidden;">
                                                {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($purchase_details->created_at)) . '-' . $purchase_details->id, $generator::TYPE_CODE_128, 1, 40) !!}
                                            </div>
                                            <small class="text-muted" style="display: block; margin-top: 5px;">ORD-{{ date('Ymd', strtotime($purchase_details->created_at)) }}-{{ $purchase_details->id }}</small>
                                        </div>
                                        <div style="flex-shrink: 0;">
                                            {!! QrCode::size(60)->generate(route('admin.purchase.show', $purchase_details->id)) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped print-table order-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Product Name</th>
                                        <th>Brand Name</th>
                                        <th>Quantity</th>
                                        <th style="padding-right:20px;">Purchase Cost</th>
                                        <th style="padding-right:20px;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $grand_total = null;
                                    @endphp
                                    @foreach ($purchase_details->purchase_items as $item)
                                        @if ($item->status != 0)
                                            <tr>
                                                <td style="text-align:center; width:40px; vertical-align:middle;">
                                                    {{ $loop->iteration }}</td>
                                                <td style="vertical-align:middle;">
                                                    {{ $item->product->name }}<br>
                                                    <small> SKU: {{ $item->product->sku }} </small>
                                                </td>
                                                <td>{{ $item->product->brand->brand_name }}</td>
                                                <td style="width: 120px; text-align:center; vertical-align:middle;">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td style="text-align:right; width:120px; padding-right:10px;">
                                                    {{ $item->purchase_cost }} </td>
                                                <td style="text-align:right; width:120px; padding-right:10px;">
                                                    @php
                                                        $grand_total += $item->total_cost;
                                                    @endphp
                                                    {{ number_format($item->quantity_received * $item->purchase_cost, 2) }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    @if ($purchase_return->isNotEmpty())
                                        <tr style="background: #f0ad4e30">
                                            <td></td>
                                            <td colspan="5"><strong> Returned Items</strong></td>
                                        </tr>
                                    @endif
                                    @php $return_total = 0; @endphp
                                    @foreach ($purchase_return as $return_item)
                                        @foreach ($return_item->purchase_return_item as $item)
                                            {{-- {{ $return_item->purchase_return_item }} --}}

                                            <tr>
                                                <td
                                                    style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                                    {{ $loop->iteration }}</td>
                                                <td style="vertical-align:middle;background: #f0ad4e30">
                                                    {{ $item->product->name }}<br>
                                                    <small> SKU: {{ $item->product->sku }} </small>

                                                </td>
                                                <td style="background: #f0ad4e30">
                                                    {{ $item->product->brand ? $item->product->brand->brand_name : '' }}
                                                </td>
                                                <td
                                                    style="width: 120px; text-align:center; vertical-align:middle;background: #f0ad4e30">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td
                                                    style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">
                                                    {{ $item->purchase_cost }} </td>
                                                <td
                                                    style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">

                                                    -{{ number_format($item->total_cost, 2) }}
                                                </td>
                                            </tr>
                                            @php $return_total += $item->total_cost;  @endphp
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    @if ($purchase_return->isNotEmpty())
                                        <tr>
                                            <td colspan="5" style="text-align:right;">Total Return Amount
                                                (BDT)
                                            </td>
                                            <td style="text-align:right; padding-right:10px;">
                                                -{{ number_format($return_total, 0) }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                            {{ number_format($grand_total, 0) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">
                                            @php
                                                $paid = $purchase_details->paid;
                                            @endphp
                                            {{ number_format($paid, 0) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align:right; font-weight:bold;">Due (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">
                                            @php
                                                $balance = $grand_total - $paid;
                                            @endphp
                                            {{ number_format($balance, 0) }}
                                        </td>
                                    </tr>

                                </tfoot>
                            </table>

                        </div>

                        <div class="row">
                            <div class="col-xs-7">
                            </div>

                            <div class="col-xs-4 col-xs-offset-1">
                                <div class="well well-sm">
                                    <p>Created by : {{ $purchase_details->user ? $purchase_details->user->name : '' }} </p>

                                    <p>Date: {{ $purchase_details->created_at }} </p>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>


                <div class="buttons">
                    <div class="btn-group btn-group-justified">
                        <div class="btn-group">
                            <a href="" data-toggle="modal" data-target="#myModal"
                                class="tip btn btn-primary tip" title="" data-original-title="View Payments">
                                <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View
                                    Payments</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            <a href="" class="tip btn btn-primary tip" title="" data-target="#myModal"
                                data-toggle="modal" data-original-title="Add Payment">
                                <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            <a href="" data-toggle="modal" data-target="#myModal"
                                class="tip btn btn-primary tip" title="" data-original-title="Email">
                                <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            <a href="" class="tip btn btn-primary" title=""
                                data-original-title="Download as PDF">
                                <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                            </a>
                        </div>
                        @if ($purchase_details->payment_status == 1 || $purchase_details->status == 0 || $purchase_details->status == 2)
                        @else
                            <div class="btn-group">
                                <a href="{{ route('admin.purchase.edit', $purchase_details->id) }}"
                                    class="tip btn btn-warning tip" title="" data-original-title="Edit">
                                    <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                                </a>
                            </div>
                        @endif
                        @if ($purchase_details->payment_status == 1 || $purchase_details->payment_status == 2 || $purchase_details->status == 0 || $purchase_details->status == 2)
                        @else
                            <div class="btn-group">
                                <a href="#" class="tip btn btn-danger bpo" title="Delete Purchase"
                                    rel="popover"
                                    onclick="var result = confirm('Are you sure you want to delete this record?');if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $purchase_details->id }}').submit(); }">
                                    <i class="fa fa-trash-o"></i>
                                    <span class="hidden-sm hidden-xs">Delete</span>
                                </a>
                                <form method="POST" id="delete-form-{{ $purchase_details->id }}"
                                    action="{{ route('admin.purchase.destroy', [$purchase_details->id]) }}">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="_method" value="DELETE">
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

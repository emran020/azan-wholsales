@extends('admin.layouts.master')
@section('title')
    Purchase details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Purchases</a></li>
                <li class="active">View</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-file"></i>
                        @php
                            $extrastr = $purchase_details->id;
                            if (strlen($purchase_details->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($purchase_details->id)));
                            }
                        @endphp
                        PRS-{{ date('Ymd', strtotime($purchase_details->purchase_date)) . '-' . $extrastr . $purchase_details->id }}
                    </h2>

                    <div class="box-icon">
                        <ul class="btn-tasks">
                            <li class="dropdown">
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                        data-original-title="Actions"></i>
                                </a>
                                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                    <li>
                                        <a href="" data-target="#myModal" data-toggle="modal">
                                            <i class="fa fa-money"></i> View Payments </a>
                                    </li>
                                    <li>
                                        <a href="" data-target="#myModal" data-toggle="modal">
                                            <i class="fa fa-money"></i> Add Payment </a>
                                    </li>
                                    <li>
                                        <a href="">
                                            <i class="fa fa-edit"></i> Edit Purchase </a>
                                    </li>
                                    <li>
                                        <a href="">
                                            <i class="fa fa-envelope-o"></i> Send Email </a>
                                    </li>
                                    <li>
                                        <a href="">
                                            <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="clearfix"></div>
                            <div class="print-only col-xs-12">
                                <img src="" alt="Azan Wholesale">
                            </div>
                            <div class="well well-sm">

                                <div class="col-xs-4 border-right">
                                    <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        <h2 class="">{{ ucfirst($purchase_details->supplier->company) }}</h2>
                                        Attn: {{ ucfirst($purchase_details->supplier->name) }}
                                        <p></p>Tel: {{ $purchase_details->supplier->phone }}
                                        <br>Email: {{ $purchase_details->supplier->email }}
                                        <br>Address: {{ $purchase_details->supplier->address }}
                                    </div>
                                    <div class="clearfix"></div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="col-xs-2"><i class="fa fa-3x fa-truck padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        <h2 class="">{{ ucfirst($purchase_details->warehouse->name) }}</h2>
                                        <p> Email: {{ $purchase_details->warehouse->email }}, <br>
                                            Tel: {{ $purchase_details->warehouse->phone }}, <br>
                                            Address: {{ $purchase_details->warehouse->address }}
                                        </p><br>
                                    </div>
                                    <div class="clearfix"></div>

                                </div>

                                <div class="col-xs-4 border-left">

                                    <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        <h2 class="">Reference: {{ $purchase_details->reference_no }}</h2>
                                        <p style="font-weight:bold;">Date: {{ $purchase_details->purchase_date }}</p>
                                        <p style="font-weight:bold;">Payment Status:
                                            @if ($purchase_details->payment_status == 1)
                                                Pending
                                            @elseif($purchase_details->payment_status == 2)
                                                Due
                                            @else
                                                Paid
                                            @endif
                                        </p>
                                        <p style="font-weight:bold;">Payment Gateway:
                                            @if ($purchase_details->payment_gateway == 'cash')
                                                Cash
                                            @elseif($purchase_details->payment_gateway == 'check')
                                                Check
                                                {{-- {{ $purchase_details->transaction_id }} --}}
                                            @elseif($purchase_details->payment_gateway == 'bkash')
                                                Bkash
                                            @elseif($purchase_details->payment_gateway == 'Nagad')
                                                Nagad
                                            @elseif($purchase_details->payment_gateway == 'Rocket')
                                                Rocket
                                            @endif
                                        </p>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                @php
                                    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                @endphp
                                <div class="col-xs-4 border-left"></div>
                                <div class="col-xs-4 border-left" style="display: flex; align-items: center;">
                                    {!! $generator->getBarcode(
                                        'ORD-' . date('Ymd', strtotime($purchase_details->created_at)) . '-' . $purchase_details->id,
                                        $generator::TYPE_CODE_128,
                                        1,
                                        50,
                                    ) !!}
                                </div>
                                <div class="col-xs-4 border-left" style="display: flex; align-items: center;">
                                    {!! QrCode::size(100)->generate(route('admin.purchase.show', $purchase_details->id)) !!}
                                </div>

                                <div class="clearfix"></div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped print-table order-table">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Product Name & sku</th>
                                            <th>Brand Name</th>
                                            <th>Quantity</th>
                                            <th>Purchase Cost</th>
                                            <th>LineTotal</th>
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
                                                    <td style="vertical-align:middle;"
                                                        onClick="productDetails({{ $item->product_id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ $item->product->name }}<br>
                                                        <small> SKU: {{ $item->product->sku }} </small>

                                                    </td>
                                                    <td>{{ $item->product->brand->brand_name }}</td>
                                                    <td class="text-right">
                                                        {{ $item->quantity }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ $item->purchase_cost }} </td>
                                                    <td class="text-right">
                                                        @php
                                                            $grand_total += $item->total_cost;
                                                        @endphp
                                                        {{ number_format($item->quantity * $item->purchase_cost, 2) }}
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
                                                        {{ $item->product->brand->brand_name }}</td>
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
                                                    -{{ number_format($return_total, 2) }}
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount
                                                (BDT)
                                            </td>
                                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                                {{ number_format($grand_total, 2) }}
                                            </td>
                                        </tr>

                                        @if ($purchase_details->discount_amount > 0)
                                            <tr>
                                                <td colspan="5" style="text-align:right; font-weight:bold;">Discount
                                                    Amount
                                                    (BDT)
                                                </td>
                                                <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                                    {{ number_format($purchase_details->discount_amount, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" style="text-align:right; font-weight:bold;">Grand Total
                                                    Amount
                                                </td>
                                                <td style="text-align:right; font-weight:bold;">
                                                    @php
                                                        $grandTotalAmount = $grand_total - $purchase_details->discount_amount;
                                                    @endphp
                                                    {{ number_format($grandTotalAmount, 2) }}
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                            </td>
                                            <td style="text-align:right; font-weight:bold;">
                                                @php
                                                    $paid = $purchase_details->paid;
                                                @endphp
                                                {{ number_format($paid, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5" style="text-align:right; font-weight:bold;">Due (BDT)
                                            </td>
                                            <td style="text-align:right; font-weight:bold;">
                                                @php
                                                $balance = $purchase_details->discount_amount ?  ($grand_total -$purchase_details->discount_amount) - $paid : $grand_total  - $paid;
                                            @endphp
                                            {{ number_format($balance, 2) }}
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
                                        <p>Created by : {{ $purchase_details->user ? $purchase_details->user->name : '' }}
                                        </p>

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
                                <a href="{{ route('admin.purchase.generatePDF', $purchase_details->id) }}"
                                    class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                                    <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                                </a>
                            </div>
                            @if ($purchase_details->payment_status == 1 || $purchase_details->status == 2 || $purchase_details->status == 0)
                            @else
                            @can('purchase-edit')
                            <div class="btn-group">
                                <a href="{{ route('admin.purchase.edit', $purchase_details->id) }}"
                                    class="tip btn btn-warning tip" title="" data-original-title="Edit">
                                    <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                                </a>
                            </div>
                            @endcan
                            @endif
                            @if (
                                $purchase_details->payment_status == 1 ||
                                    $purchase_details->payment_status == 2 ||
                                    $purchase_details->status == 0 ||
                                    $purchase_details->status == 2)
                            @else
                            @can('purchase-delete')
                                <div class="btn-group">
                                    <a href="#" class="tip btn btn-danger bpo" title="Delete Purchase"
                                        rel="popover"
                                        onclick="
                                                var result = confirm('Are you sure you want to delete this record?');
                                                if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $purchase_details->id }}').submit(); }
                                                ">
                                        <i class="fa fa-trash-o"></i>
                                        <span class="hidden-sm hidden-xs">Delete</span>
                                    </a>
                                    <form method="POST" id="delete-form-{{ $purchase_details->id }}"
                                        action="{{ route('admin.purchase.destroy', [$purchase_details->id]) }}">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="_method" value="DELETE">
                                    </form>
                                </div>
                                @endcan
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal')
@endsection

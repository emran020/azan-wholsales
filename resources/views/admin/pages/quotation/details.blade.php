@extends('admin.layouts.master')
@section('title')
    View Quotations Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Quotations</a></li>
                <li class="active">View</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 21/06/2022 17:47 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-file"></i>Quotation No:
                        @if ($quotation_details)
                            @php
                                $extrastr = $quotation_details->id;
                                if (strlen($quotation_details->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($quotation_details->id)));
                                }
                            @endphp
                            QTN-{{ date('Ymd', strtotime($quotation_details->quotation_date)) . '-' . $extrastr . $quotation_details->id }}
                        @endif
                    </h2>

                    <div class="box-icon">
                        <ul class="btn-tasks">
                            <li class="dropdown">
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                        class="icon fa fa-tasks tip" data-placement="left" title=""
                                        data-original-title="Actions"></i></a>
                                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                    @can('quotations-edit')
                                    <li>
                                        <a href="{{ route('admin.quotations.edit', $quotation_details->id) }}">
                                            <i class="fa fa-edit"></i> Edit Quotation </a>
                                    </li>
                                    @endcan
                                    @if ($quotation_details->customer_id)
                                        <li>
                                            <a href="{{ route('admin.add_sale_by_quotation', $quotation_details->id) }}">
                                                <i class="fa fa-plus-circle"></i> Create Sale </a>
                                        </li>
                                    @endif
                                    @if ($quotation_details->supplier_id)
                                        <li>
                                            <a
                                                href="{{ route('admin.add_purchase_by_quotation', $quotation_details->id) }}">
                                                <i class="fa fa-plus-circle"></i> Create Sale </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="" data-target="#myModal" data-toggle="modal">
                                            <i class="fa fa-envelope-o"></i> Send Email </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.quotation.generatePDF', $quotation_details->id) }}">
                                            <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.quotation.generateExcel', $quotation_details->id) }}">
                                            <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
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
                                <img src="" alt="Customer-image">
                            </div>
                            <div class="well well-sm">
                                <div class="col-xs-6 border-right">

                                    <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        @if ($quotation_details->customer_id)
                                            <h2>
                                                {{ ucfirst($quotation_details->name) }}
                                            </h2>
                                            <p>Tel:
                                                {{ $quotation_details->phone }}
                                            </p>
                                            <p> Email:{{ $quotation_details->email }}
                                            </p>
                                            <p> Address:
                                                @if ($quotation_details->address)
                                                    {{ $quotation_details->address }}
                                                @endif
                                                @if ($quotation_details->area)
                                                , {{ $quotation_details->area->name }}
                                                @endif
                                                @if ($quotation_details->district)
                                                , {{ $quotation_details->district->district_name }}
                                                @endif
                                            </p>
                                        @else
                                            <h2>
                                                {{ ucfirst($quotation_details->supplier->name) }}
                                            </h2>
                                            <p>Tel:
                                                {{ $quotation_details->supplier->phone }}
                                            </p>
                                            <p> Email:{{ $quotation_details->supplier->email }}
                                            </p>
                                            <p> Address:{{ $quotation_details->supplier ? $quotation_details->supplier->address : '' }},
                                                {{ $quotation_details->supplier->state }},
                                                {{ $quotation_details->supplier->city }},
                                                {{ $quotation_details->supplier->country }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="clearfix"></div>

                                </div>
                                <div class="col-xs-6">

                                    <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        @if ($quotation_details->warehouse)
                                        <h2 class="">{{ ucfirst($quotation_details->warehouse->name) }}</h2>
                                        {{ $quotation_details->warehouse->address }}<br>
                                        <p></p>Tel: {{ $quotation_details->warehouse->phone }}<br>Email:
                                        {{ $quotation_details->warehouse->email }} 
                                        @endif
                                    </div>
                                    <div class="clearfix"></div>

                                </div>

                                <div class="clearfix"></div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-xs-6 pull-right">
                                <div class="col-xs-6 text-right order_barcodes">
                                    @php
                                        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                    @endphp

                                    {!! $generator->getBarcode(
                                        'ORD-' . date('Ymd', strtotime($quotation_details->created_at)) . '-' . $quotation_details->id,
                                        $generator::TYPE_CODE_128,
                                        1,
                                        50,
                                    ) !!}

                                </div>
                                <div class="col-xs-6 text-right order_barcodes">

                                    {!! QrCode::size(100)->generate(route('admin.quotations.show', $quotation_details->id)) !!}
                                </div>
                                <div class="clearfix"></div>
                            </div>

                            <div class="col-xs-4">
                                <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i>
                                </div>
                                <div class="col-xs-10">
                                    <h2 class="">Reference: {{ $quotation_details->reference_no }}</h2>

                                    <p style="font-weight:bold;">Date :
                                        {{ date('F jS, Y', strtotime($quotation_details->quotation_date)) }}
                                        {{-- {{ date("F jS, Y h:i A", strtotime($quotation_details->created_at)) }} --}}
                                    </p>

                                    <p style="font-weight:bold;">Status:
                                        @if ($quotation_details->order_status == 1)
                                            {{ 'Pending' }}
                                        @endif
                                        @if ($quotation_details->order_status == 2)
                                            {{ 'Sent' }}
                                        @endif
                                        @if ($quotation_details->order_status == 0)
                                            {{ 'Cancel' }}
                                        @endif
                                    </p>

                                    <p>&nbsp;</p>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="clearfix"></div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped print-table order-table">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                            <th>Unit Price</th>
                                            <th style="padding-right:20px;">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($quotation_details->quotation_items as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $item->product_sku }} - {{ $item->product->name }}
                                                </td>
                                                <td class="text-right">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td class="text-right">
                                                    {{ $item->unit_price }}
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->total_amount, 2) }}
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse


                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right; padding-right:10px;">Total
                                                (BDT)
                                            </td>
                                            <td style="text-align:right; padding-right:10px;">
                                                {{ $quotation_details->total_amount }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4"
                                                style="text-align:right; padding-right:10px; font-weight:bold;">
                                                Total Amount (BDT)
                                            </td>
                                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                                {{ $quotation_details->total_amount }}</td>
                                        </tr>

                                    </tfoot>
                                </table>
                            </div>


                            <div class="row">
                                <div class="col-xs-7">
                                </div>

                                <div class="col-xs-4 col-xs-offset-1">
                                    <div class="well well-sm">
                                        <p>Created by : {{ $quotation_details->biller->name }} </p>

                                        <p>Date: {{ date('F jS, Y h:i A', strtotime($quotation_details->created_at)) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="buttons">
                        <div class="btn-group btn-group-justified">
                            <div class="btn-group">
                                @if ($quotation_details->customer_id)
                                    <a href="{{ route('admin.add_sale_by_quotation', $quotation_details->id) }}"
                                        class="tip btn btn-primary" title="" data-original-title="Create Sale">
                                        <i class="fa fa-plus-circle"></i> <span class="hidden-sm hidden-xs">Create
                                            Sale</span>
                                    </a>
                                @endif

                                @if ($quotation_details->supplier_id)
                                    <a href="{{ route('admin.add_purchase_by_quotation', $quotation_details->id) }}"
                                        class="tip btn btn-primary" title="" data-original-title="Create Purchase">
                                        <i class="fa fa-plus-circle"></i> <span class="hidden-sm hidden-xs">Create
                                            Purchase</span>
                                    </a>
                                @endif

                            </div>
                            <div class="btn-group">
                                <a href="{{ route('admin.quotation.generatePDF',$quotation_details->id) }}" class="tip btn btn-info" title=""
                                    data-original-title="Download as PDF">
                                    <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('admin.quotation.generateExcel',$quotation_details->id) }}" class="tip btn btn-success" title=""
                                    data-original-title="Download as Excel">
                                    <i class="fa fa-file-excel-o"></i> <span class="hidden-sm hidden-xs">Excel</span>
                                </a>
                            </div>
                            {{-- <div class="btn-group">
                                <a href="" data-toggle="modal"
                                    data-target="#myModal" class="tip btn btn-primary tip" title=""
                                    data-original-title="Email">
                                    <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                                </a>
                            </div> --}}
                            @can('quotations-edit')
                            <div class="btn-group">
                                <a href="{{ route('admin.quotations.edit', $quotation_details->id) }}"
                                    class="tip btn btn-warning tip" title="" data-original-title="Edit">
                                    <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                                </a>
                            </div>
                            @endcan
                            @can('quotations-delete')
                            <div class="btn-group">
                                <a href="#" class="tip btn btn-danger" title="" data-html="true"
                                    data-placement="top" data-original-title="<b>Delete Quotation</b>"
                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $quotation_details->id }}').submit(); }">
                                    <i class="fa fa-trash-o"></i> <span class="hidden-sm hidden-xs">Delete</span>
                                </a>
                                <form method="POST" id="delete-form-{{ $quotation_details->id }}"
                                    action="{{ route('admin.quotations.destroy', [$quotation_details->id]) }}">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="_method" value="DELETE">
                                </form>
                            </div>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection

@extends('admin.layouts.master')
@section('title')
    Transfer Details
@endsection
@push('styles')
<style type="text/css" media="print">
    #header, #sidebar-left, .breadcrumb, .no-print, .buttons, .global-site-notice {
        display: none !important;
    }
    #content-wrapper {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }
    #main-con {
        display: block !important;
        background: white !important;
    }
    .box {
        border: none !important;
        box-shadow: none !important;
    }
    body {
        background: white !important;
    }
</style>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Transfers</a></li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                onclick="window.print();">
                <i class="fa fa-print"></i> Print </button>
            <div class="text-center" style="margin-bottom:20px;">
                <img src="{{ media_url($transfer_details->warehouse->photo) }}"
                    alt="{{ $transfer_details->warehouse->name . 'Photo' }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    @php
                        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        $extrastr = $transfer_details->id;
                        if (strlen($transfer_details->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($transfer_details->id)));
                        }
                        $tId = 'TRF-' . date('Ymd', strtotime($transfer_details->date)) . '-' . $extrastr . $transfer_details->id;
                    @endphp
                    <div class="col-xs-4">Date: {{ $transfer_details->date }} <br>Reference:
                        {{ $transfer_details->reference_no }} <br/>Transfer Id: {{ $tId }} </div>
                    <div class="col-xs-6 pull-right text-right order_barcodes">
                        <div class="row">

                            <div class="col-xs-5">{!! $generator->getBarcode($tId, $generator::TYPE_CODE_128,1,50) !!}</div>
                            <div class="col-xs-2"><span>&nbsp;&nbsp;&nbsp;</span></div>
                            <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.transfer.show', $transfer_details->id)) !!}</div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    From:<br>
                    <h3 style="margin-top:10px;">{{ ucfirst($transfer_details->warehouse->name) }}</h3>
                    <p>Email: {{ $transfer_details->warehouse->email }}</p>
                    <p>Tel: {{ $transfer_details->warehouse->phone }}</p>
                    <p>Address: {{ $transfer_details->warehouse->address }} &nbsp;</p>
                </div>
                <div class="col-xs-6">
                    To:
                    <h3 style="margin-top:10px;">{{ ucfirst($transfer_details->toWarehouse->name) }}</h3>
                    <p>Email: {{ $transfer_details->toWarehouse->email }}</p>
                    <p>Tel: {{ $transfer_details->toWarehouse->phone }}</p>
                    <p>Address: {{ $transfer_details->toWarehouse->address }}</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped order-table print-table">
                    <thead>
                        <tr>
                            <th style="text-align:center; vertical-align:middle;">Serial No.</th>
                            <th style="vertical-align:middle;">Description</th>
                            <th style="text-align:center; vertical-align:middle;">Quantity(PCS)</th>
                            @if ($transfer_details->online_transfer == 1)
                                <th style="text-align:center; vertical-align:middle;">Send Quantity</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_quantity=0;
                        @endphp
                        @forelse ($transfer_details->transfer_items as $item)
                            <tr>
                                <td style="text-align:center; width:25px;">{{ $loop->iteration }}</td>
                                <td style="text-align:left;">

                                    {{ $item->product->sku }} - {{ $item->product->name }}
                                </td>
                                <td style="text-align:right; width:80px; ">{{ $item->unit_quantity }}</td>
                                @if ($transfer_details->online_transfer == 1)
                                    <td style="text-align:right; vertical-align:middle;">{{ $transfer_details->send_quantity }}</td>
                                @endif
                            </tr>
                            @php
                            $total_quantity +=$item->unit_quantity;
                        @endphp
                        @empty
                            <tr>
                                <td>No Data!!!</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            @if ($transfer_details->online_transfer == 1)
                                <td colspan="2"></td>
                                <td style="text-align:right; font-weight:bold;">Total  {{ $total_quantity }}</td>
                                <td style="text-align:right; font-weight:bold;">{{ $transfer_details->send_quantity }}</td>
                            @else
                                <td colspan="2" style="text-align:right; font-weight:bold;">Total </td>
                                <td style="text-align:right; font-weight:bold;">{{ $total_quantity }}</td>
                            @endif
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="row">
                <div class="col-xs-12">
                </div>
                <div class="col-xs-4 pull-left">
                    <p>Created by: {{ ucfirst($transfer_details->biller->name) }}</p>
					@if($transfer_details->updateuser)
						<p>Updated by: {{ $transfer_details->updateuser ? ucfirst($transfer_details->updateuser->name) : '' }}</p>
					@endif
                    <p>&nbsp;</p>
                    <hr>
                    <p>Stamp &amp; Signature</p>
                </div>
                <div class="col-xs-4 col-xs-offset-1 pull-right">
                    <p>Received by: </p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <hr>
                    <p>Stamp &amp; Signature</p>
                </div>
            </div>
            <div class="buttons">
                <div class="btn-group btn-group-justified">
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary"
                            title="" data-original-title="Email">
                            <i class="fa fa-envelope-o"></i>
                            <span class="hidden-sm hidden-xs">Email</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('admin.transfer.generatePDF', $transfer_details->id) }}" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                            <i class="fa fa-download"></i>
                            <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    @if ($transfer_details->transfer_status == 1)
                        <div class="btn-group">
                            <a href="{{ route('admin.transfer.edit', $transfer_details->id) }}"
                                class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                                <i class="fa fa-edit"></i>
                                <span class="hidden-sm hidden-xs">Edit</span>
                            </a>
                        </div>
                    @endif
                    @if ($transfer_details->transfer_status == 1)
                        <div class="btn-group">
                            <a href="#" class="tip btn btn-danger bpo" title=""
                                data-original-title="Delete Transfer"
                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $transfer_details->id }}').submit(); }">
                                <i class="fa fa-trash-o"></i>Delete Transfer
                            </a>
                            <form method="POST" id="delete-form-{{ $transfer_details->id }}"
                                action="{{ route('admin.transfer.destroy', [$transfer_details->id]) }}">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                            </form>
                            {{-- <a href="#" class="tip btn btn-danger bpo" title=""
                            data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                            data-html="true" data-placement="top" data-original-title="<b>Delete</b>">
                            <i class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                            </a> --}}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

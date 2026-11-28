<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<div>
    <div class="row">
        <div class="col-lg-12">

            <div class="text-center" style="margin-bottom:20px;">
                <img src="{{ media_url($transfer_details->warehouse->photo) }}"
                    alt="{{ $transfer_details->warehouse->name }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    <div class="col-xs-4"Date: {{ $transfer_details->date }} <br>
                        @php
                            $extrastr = $transfer_details->id;
                            if (strlen($transfer_details->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($transfer_details->id)));
                            }
                        @endphp
                        TRF-{{ date('Ymd', strtotime($transfer_details->date)) . '-' . $extrastr . $transfer_details->id }}
                    </div>
                    <div class="col-xs-6 pull-right text-right order_barcodes">
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                        @php
                            $extrastr = $transfer_details->id;
                            if (strlen($transfer_details->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($transfer_details->id)));
                            }
                            $tId = 'TRF-' . date('Ymd', strtotime($transfer_details->date)) . '-' . $extrastr . $transfer_details->id;
                        @endphp
                        {!! $generator->getBarcode($tId, $generator::TYPE_CODE_128, 1, 50) !!}
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="row">
        <div class="col-xs-5">
            <p>To:</p>
            <h3>{{ ucfirst($transfer_details->toWarehouse->name) }}</h3>
            {{ $transfer_details->toWarehouse->address }}<br>{{ $transfer_details->toWarehouse->phone }}<br>{{ $transfer_details->toWarehouse->email }}
            </p>
        </div>
        <div class="col-xs-5">
            <p>From:</p>
            <h3>{{ ucfirst($transfer_details->warehouse->name) }}</h3>
            {{ $transfer_details->warehouse->address }}<br>{{ $transfer_details->warehouse->phone }}<br>{{ $transfer_details->warehouse->email }}
            </p>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="text-align:center; vertical-align:middle;">No.</th>
                            <th style="vertical-align:middle;">Description</th>
                            <th style="text-align:center; vertical-align:middle;">Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transfer_details->transfer_items as $item)
                            <tr>
                                <td style="text-align:center; width:25px;">{{ $loop->iteration }}</td>
                                <td style="text-align:left;">

                                    {{ $item->product->sku }} - {{ $item->product->name }}
                                </td>
                                <td style="text-align:right; width:80px; ">{{ $item->unit_quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td>No Data!!!</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" style="text-align:right; font-weight:bold;">Total Quantity
                            </td>
                            <td style="text-align:right; font-weight:bold;">{{ $transfer_details->quantity }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="well well-sm">
                <p class="bold">Note:</p>

                <div>{!! $transfer_details->note !!}</div>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-xs-4 pull-left">
            <p>Created_by: {{ ucfirst($transfer_details->biller->name) }} </p>

            <p>&nbsp;</p>

            <p>&nbsp;</p>
            <hr>
            <p>Stamp & Sign</p>
        </div>
        <div class="col-xs-4 pull-right">
            <p>Received_by: </p>

            <p>&nbsp;</p>

            <p>&nbsp;</p>
            <hr>
            <p>Stamp & Sign</p>
        </div>
    </div>
</div>

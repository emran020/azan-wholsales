<div id="printableArea">
    <div class="text-center" style="margin-bottom:20px;">
        <img src="{{ media_url($result->warehouse->photo) }}"
            alt="{{ $result->warehouse->name . ' Photo' }}">
    </div>
    <div class="well well-sm">
        <div class="row bold">
            @php
                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();

                $extrastr = $result->id;
                if (strlen($result->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                }
                $tId = 'TRF-' . date('Ymd', strtotime($result->date)) . '-' . $extrastr . $result->id;
            @endphp
            <div class="col-xs-4">Date: {{ $result->date }} <br>Reference: {{ $result->reference_no }}<br />Transfer Id:
                {{ $tId }}
            </div>
            <div class="col-xs-8 pull-right text-right order_barcodes">


                <div class="row" style="display: flex; align-items: center;">

                    <div class="col-xs-5">{!! $generator->getBarcode($tId, $generator::TYPE_CODE_128, 1, 50) !!}</div>
                    <div class="col-xs-2"><span>&nbsp;&nbsp;&nbsp;</span></div>
                    <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.transfer.show', $result->id)) !!}
                    </div>
                </div>


            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="row">
        <div class="col-xs-6">
            <b>From:</b><br>
            <h3 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h3>
            <p>Email: {{ $result->warehouse->email }}</p>
            <p>Tel: {{ $result->warehouse->phone }}</p>
            <p>Address: {{ $result->warehouse->address }}&nbsp;</p>
        </div>
        <div class="col-xs-6">
            <b>To:</b>
            <h3 style="margin-top:10px;">{{ ucfirst($result->toWarehouse->name) }}</h3>
            <p>Email: {{ $result->toWarehouse->email }}</p>
            <p>Tel: {{ $result->toWarehouse->phone }}</p>
            <p>Address: {{ $result->toWarehouse->address }}</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped order-table print-table">
            <thead>
                <tr>
                    <th style="text-align:center; vertical-align:middle;">Serial No.</th>
                    <th style="vertical-align:middle;">Description</th>
                    <th style="text-align:center; vertical-align:middle;">Quantity(PCS)</th>
                    @if ($result->online_transfer == 1)
                        <th style="text-align:center; vertical-align:middle;">Send Quantity</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php
                    $total_quantity = 0;
                @endphp
                @forelse ($result->transfer_items as $item)
                    <tr>
                        <td style="text-align:center;">{{ $loop->iteration }}</td>
                        <td style="text-align:left;">
                            {{ $item->product->sku }} - {{ $item->product->name }}
                        </td>
                        <td class="text-right">{{ $item->unit_quantity }}</td>
                        @if ($result->online_transfer == 1)
                            <td style="text-align:right; vertical-align:middle;">{{$result->send_quantity}}</td>
                        @endif
                    </tr>

                    @php
                        $total_quantity += $item->unit_quantity;
                    @endphp
                @empty
                @endforelse
                <tr>
                    @if ($result->online_transfer == 1)
                        <td colspan="2"></td>
                    @else
                        <td colspan="1"></td>
                        <td class="text-right"> <strong>Total Quantity</strong></td>
                        <td class="text-right"><strong>{{ $total_quantity }}</strong></td>
                    @endif
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    @if ($result->online_transfer == 1)
                        <td colspan="2"></td>
                    @else
                        <td colspan="1"></td>
                    @endif
                    <td class="text-right"> <strong>{{ $tId }}</strong>
                    </td>
                    <td class="text-right"><strong>{{ $result->created_at->format('d-m-Y h:i A') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    @if($result->online_transfer)
        <div class="row">
            <div class="col-md-12">
                <h2>Quantity Mismatch Issue</h2>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 60px">#</th>
                            <th class="text-center" style="width: 120px;">Reason Type</th>
                            <th class="text-right" style="width: 80px">Quantity</th>
                            <th class="text-right" style="width: 120px">Total Adjustment</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($result->stockMismatches as $index => $mismatch)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge
                                                                            @if($mismatch->reason_type == 'lost') bg-danger
                                                                            @elseif($mismatch->reason_type == 'damage') bg-warning
                                                                            @elseif($mismatch->reason_type == 'expired') bg-secondary
                                                                            @endif">
                                        {{ ucfirst($mismatch->reason_type) }}
                                    </span>
                                </td>
                                <td>{{ $mismatch->quantity }}</td>
                                <td>{{ $mismatch->total_adjustment_quantity }}</td>
                                <td>{{ $mismatch->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No mismatches found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    <div class="row">
        <div class="col-xs-12">
        </div>
        <div class="col-xs-5 pull-left">
            @php
                $note = $result->note ? trim(strip_tags($result->note)) : null;
            @endphp
            <p style="margin-bottom: 20px"><b>Note:</b> {{ $note }}</p>
            <p>Created by: {{ $result->biller?->name }} </p>
            @if ($result->completedBy)
                <p>Completed by: {{ $result->completedBy?->name }} </p>
            @else
                <p>&nbsp;</p>
            @endif
            <p>&nbsp;</p>
            <hr>
            <p>Stamp &amp; Signature</p>
        </div>
        <div class="col-xs-6 col-xs-offset-1 pull-right">
            @if($result->adjustmentRequestBy)
                <p style="font-weight: bold"><span style="font-size: 16px;">Adjustment Request By:</span>
                    {{ $result->adjustmentRequestBy?->name ?? ''}}
            </p>@endif
            @if($result->adjustmentCompletedBy)
                <p style="font-weight: bold"><span style="font-size: 16px;">Adjustment Completed By:</span>
                    {{ $result->adjustmentCompletedBy?->name ?? ''}}
            </p>@endif
            @if($result->forwardBy)
                <p style="font-weight: bold"><span style="font-size: 16px;">Forward By:</span>
                    {{ $result->forwardBy?->name ?? ''}}
            </p>@endif
            @if($result->receivedBy)
                <p style="font-weight: bold"><span style="font-size: 16px;">Received By:</span>
                    {{ $result->receivedBy?->name ?? ''}}
            </p>@endif
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <hr>
            <p>Stamp &amp; Signature</p>
        </div>
    </div>
    <div class="buttons">
        <div class="btn-group btn-group-justified">
            <div class="btn-group">
                <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                    data-original-title="Email">
                    <i class="fa fa-envelope-o"></i>
                    <span class="hidden-sm hidden-xs">Email</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.transfer.generatePDF', $result->id) }}" class="tip btn btn-primary" title=""
                    data-original-title="Download as PDF">
                    <i class="fa fa-download"></i>
                    <span class="hidden-sm hidden-xs">PDF</span>
                </a>
            </div>
            @if ($result->action == 'pending')
                <div class="btn-group">
                    <a href="{{ route('admin.transfer.edit', $result->id) }}" class="tip btn btn-warning sledit" title=""
                        data-original-title="Edit">
                        <i class="fa fa-edit"></i>
                        <span class="hidden-sm hidden-xs">Edit</span>
                    </a>
                </div>
            @endif
            @if ($result->action == 'pending')
                <div class="btn-group">
                    <a href="#" class="tip btn btn-danger bpo" title="" data-original-title="Delete Transfer" onclick="
                                                        var rslt = confirm('Are you sure you want to delete this record?');
                                                        if(rslt){
                                                        event.preventDefault();
                                                        document.getElementById('delete-form-{{ $result->id }}').submit();
                                                        }">
                        <i class="fa fa-trash-o"></i>Delete Transfer
                    </a>
                    <form method="POST" id="delete-form-{{ $result->id }}"
                        action="{{ route('admin.transfer.destroy', [$result->id]) }}">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </div>
            @endif
        </div>
    </div>
    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;

            var iframe = document.createElement('iframe');
            iframe.name = "print_frame";
            iframe.style.position = "absolute";
            iframe.style.width = "0px";
            iframe.style.height = "0px";
            iframe.style.border = "none";
            document.body.appendChild(iframe);

            var frameDoc = iframe.contentWindow ? iframe.contentWindow : iframe.contentDocument.document ? iframe.contentDocument.document : iframe.contentDocument;
            frameDoc.document.open();
            frameDoc.document.write('<html><head><title>Print Transfer Details</title>');

            // Copy styles to iframe
            var stylesheets = document.querySelectorAll('link[rel="stylesheet"]');
            for (var i = 0; i < stylesheets.length; i++) {
                frameDoc.document.write('<link rel="stylesheet" href="' + stylesheets[i].href + '" type="text/css" />');
            }

            frameDoc.document.write('<style>');
            frameDoc.document.write('body { font-family: sans-serif; padding: 20px; background: #fff; }');
            frameDoc.document.write('.no-print { display: none !important; }');
            frameDoc.document.write('</style>');

            frameDoc.document.write('</head><body>');
            frameDoc.document.write(printContents);
            frameDoc.document.write('</body></html>');
            frameDoc.document.close();

            // Wait for styles to load before printing
            setTimeout(function () {
                window.frames["print_frame"].focus();
                window.frames["print_frame"].print();
                document.body.removeChild(iframe);
            }, 500);
        }
    </script>
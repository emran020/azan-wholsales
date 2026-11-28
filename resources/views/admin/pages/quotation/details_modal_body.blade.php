@php
    $extrastr = $quotation_details->id;
    if (strlen($quotation_details->id) < 6) {
        $extrastr = substr('000000', 0, floor(6 - strlen($quotation_details->id)));
    }
    $quotationNo = 'QTN-' . date('Ymd', strtotime($quotation_details->quotation_date ?? $quotation_details->created_at)) . '-' . $extrastr . $quotation_details->id;
@endphp

<div id="printableArea">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
        onclick="printQuotationModal('printableArea');">
        <i class="fa fa-print"></i> Print </button>
    <h3 class="modal-title blue" id="myModalLabel" style="font-weight: bold; margin: 0;">
        <i class="fa-fw fa fa-file-text-o"></i> Quotation: {{ $quotationNo }}
    </h3>
</div>
<div class="modal-body">
    <div class="text-center" style="margin-bottom:20px;">
        @if ($quotation_details->warehouse && $quotation_details->warehouse->photo)
            <img src="{{ media_url($quotation_details->warehouse->photo) }}" style="max-height: 80px; width: auto;"
                alt="{{ $quotation_details->warehouse->name }}">
        @endif
    </div>

    {{-- Quotation Summary (Date, Reference, Status, Barcode & QR Code) --}}
    <div class="well well-sm">
        <div class="row">
            <div class="col-xs-6">
                <p style="margin-bottom: 5px;">
                    <strong>Date:</strong> {{ date('F jS, Y', strtotime($quotation_details->quotation_date)) }}
                </p>
                <p style="margin-bottom: 5px;">
                    <strong>Reference:</strong> {{ $quotation_details->reference_no ?? 'N/A' }}
                </p>
                <p style="margin-bottom: 5px;">
                    <strong>Quotation No:</strong> {{ $quotationNo }}
                </p>
                <p style="margin-bottom: 0;">
                    <strong>Status:</strong>
                    @if ($quotation_details->order_status == 1)
                        <span class="label label-info">Pending</span>
                    @elseif ($quotation_details->order_status == 2)
                        <span class="label label-success">Sent</span>
                    @elseif ($quotation_details->order_status == 0)
                        <span class="label label-danger">Cancel</span>
                    @endif
                </p>
            </div>
            <div class="col-xs-6 text-right">
                @php
                    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                @endphp
                <div class="row" style="display: flex; align-items: center; justify-content: flex-end;">
                    <div class="col-xs-7 text-right" style="padding-right: 15px;">
                        <div style="display: inline-flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                            <div style="display: inline-block; margin: 0 auto;">
                                {!! $generator->getBarcode($quotationNo, $generator::TYPE_CODE_128, 1, 45) !!}
                            </div>
                            <span style="font-size: 11px; letter-spacing: 1px; display: block; margin-top: 3px; text-align: center; width: 100%;">{{ $quotationNo }}</span>
                        </div>
                    </div>
                    <div class="col-xs-5 text-right">
                        {!! QrCode::size(80)->generate(route('admin.quotations.show', $quotation_details->id)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Address Section: To (Customer / Supplier) and From (Warehouse) --}}
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-xs-6">
            <h4 style="margin-top: 0; font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 5px; color: #555;">
                <i class="fa fa-user text-muted"></i> To:
            </h4>
            @if ($quotation_details->customer_id)
                <h3 style="margin-top: 8px; margin-bottom: 8px; font-weight: bold; color: #333;">
                    {{ ucfirst($quotation_details->name) }}
                </h3>
                @if ($quotation_details->company)
                    <p style="margin-bottom: 4px;"><strong>Company:</strong> {{ $quotation_details->company }}</p>
                @endif
                <p style="margin-bottom: 4px;"><strong>Tel:</strong> {{ $quotation_details->phone }}</p>
                <p style="margin-bottom: 4px;"><strong>Email:</strong> {{ $quotation_details->email }}</p>
                <p style="margin-bottom: 4px;"><strong>Address:</strong>
                    {{ $quotation_details->address }}
                    @if ($quotation_details->area), {{ $quotation_details->area->name }} @endif
                    @if ($quotation_details->district), {{ $quotation_details->district->district_name }} @endif
                </p>
            @else
                <h3 style="margin-top: 8px; margin-bottom: 8px; font-weight: bold; color: #333;">
                    {{ ucfirst($quotation_details->supplier->name ?? 'N/A') }}
                </h3>
                <p style="margin-bottom: 4px;"><strong>Tel:</strong> {{ $quotation_details->supplier->phone ?? 'N/A' }}</p>
                <p style="margin-bottom: 4px;"><strong>Email:</strong> {{ $quotation_details->supplier->email ?? 'N/A' }}</p>
                <p style="margin-bottom: 4px;"><strong>Address:</strong>
                    {{ $quotation_details->supplier ? $quotation_details->supplier->address : '' }}
                    @if (!empty($quotation_details->supplier->state)), {{ $quotation_details->supplier->state }} @endif
                    @if (!empty($quotation_details->supplier->city)), {{ $quotation_details->supplier->city }} @endif
                    @if (!empty($quotation_details->supplier->country)), {{ $quotation_details->supplier->country }} @endif
                </p>
            @endif
        </div>

        <div class="col-xs-6">
            <h4 style="margin-top: 0; font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 5px; color: #555;">
                <i class="fa fa-building text-muted"></i> From:
            </h4>
            @if ($quotation_details->warehouse)
                <h3 style="margin-top: 8px; margin-bottom: 8px; font-weight: bold; color: #333;">
                    {{ ucfirst($quotation_details->warehouse->name) }}
                </h3>
                <p style="margin-bottom: 4px;"><strong>Tel:</strong> {{ $quotation_details->warehouse->phone }}</p>
                <p style="margin-bottom: 4px;"><strong>Email:</strong> {{ $quotation_details->warehouse->email }}</p>
                <p style="margin-bottom: 4px;"><strong>Address:</strong> {{ $quotation_details->warehouse->address }}</p>
            @endif
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped print-table order-table">
            <thead>
                <tr>
                    <th style="width: 50px;" class="text-center">No.</th>
                    <th>Description</th>
                    <th class="text-right" style="width: 90px;">Quantity</th>
                    <th class="text-right" style="width: 100px;">Unit Price</th>
                    <th class="text-right" style="width: 100px;">Qut Price</th>
                    <th class="text-right" style="width: 120px; padding-right:15px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quotation_details->quotation_items as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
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
                            {{ $item->price }}
                        </td>
                        <td class="text-right" style="padding-right:15px;">
                            {{ number_format($item->total_amount, 2) }}
                        </td>
                    </tr>
                @empty
                @endforelse


            </tbody>
            <tfoot style="display: table-row-group; page-break-inside: avoid;">
                <tr>
                    <td colspan="5" style="text-align:right; padding-right:15px;">Total
                        (BDT)
                    </td>
                    <td style="text-align:right; padding-right:15px;">
                        {{ number_format($quotation_details->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="5" style="text-align:right; padding-right:15px; font-weight:bold;">
                        Total Amount (BDT)
                    </td>
                    <td style="text-align:right; padding-right:15px; font-weight:bold;">
                        {{ number_format($quotation_details->total_amount, 2) }}</td>
                </tr>

            </tfoot>
        </table>
    </div>

    <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
        <div class="col-xs-6">
            @if (!empty($quotation_details->note))
                <div class="well well-sm">
                    <p style="margin-bottom: 3px;"><strong>Note:</strong></p>
                    <p style="margin-bottom: 0;">{{ $quotation_details->note }}</p>
                </div>
            @endif
        </div>

        <div class="col-xs-6 text-right">
            <div class="well well-sm text-left pull-right" style="display: inline-block; min-width: 250px; margin-bottom: 0;">
                <p style="margin-bottom: 4px;"><strong>Created by:</strong> {{ $quotation_details->biller->name ?? 'N/A' }}</p>
                <p style="margin-bottom: 0;"><strong>Date:</strong> {{ date('F jS, Y h:i A', strtotime($quotation_details->created_at)) }}</p>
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
                <a href="{{ route('admin.quotation.generatePDF',$quotation_details->id) }}" class="tip btn btn-info" title="" data-original-title="Download as PDF">
                    <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.quotation.generateExcel',$quotation_details->id) }}" class="tip btn btn-success" title="" data-original-title="Download as Excel">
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
                <a href="{{ route('admin.quotations.edit', $quotation_details->id) }}" class="tip btn btn-warning tip"
                    title="" data-original-title="Edit">
                    <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                </a>
            </div>
            @endcan
            @can('quotations-delete')
            <div class="btn-group">
                <a href="#" class="tip btn btn-danger" title="" data-html="true" data-placement="top"
                    data-original-title="<b>Delete Quotation</b>"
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

<script type="text/javascript">
    function printQuotationModal(divName) {
        divName = divName || 'printableArea';
        var printContents = document.getElementById(divName);
        if (!printContents) {
            printContents = document.getElementById('quotation_details_content');
        }
        if (!printContents) {
            window.print();
            return;
        }

        var existingFrame = document.getElementById('print_quotation_iframe');
        if (existingFrame && existingFrame.parentNode) {
            existingFrame.parentNode.removeChild(existingFrame);
        }

        var iframe = document.createElement('iframe');
        iframe.id = 'print_quotation_iframe';
        iframe.name = 'print_quotation_iframe';
        iframe.style.position = 'absolute';
        iframe.style.top = '-10000px';
        iframe.style.left = '-10000px';
        iframe.style.width = '1024px';
        iframe.style.height = '768px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);

        var frameDoc = iframe.contentWindow || (iframe.contentDocument.document ? iframe.contentDocument.document : iframe.contentDocument);
        if (frameDoc.document) {
            frameDoc = frameDoc.document;
        }

        frameDoc.open();
        frameDoc.write('<!DOCTYPE html>');
        frameDoc.write('<html><head><title>Print Quotation</title>');
        frameDoc.write('<base href="' + window.location.origin + '">');
        frameDoc.write('<meta charset="utf-8">');

        // Copy font stylesheets if any (for FontAwesome)
        var stylesheets = document.querySelectorAll('link[rel="stylesheet"]');
        for (var i = 0; i < stylesheets.length; i++) {
            var href = stylesheets[i].getAttribute('href');
            if (href && (href.indexOf('font-awesome') !== -1 || href.indexOf('fonts.googleapis') !== -1)) {
                frameDoc.write(stylesheets[i].outerHTML);
            }
        }

        frameDoc.write('<style>');
        frameDoc.write('@page { size: A4 portrait; margin: 10mm 15mm; }');
        frameDoc.write('* { box-sizing: border-box !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; color-adjust: exact !important; }');
        frameDoc.write('html, body { background: #fff !important; color: #222 !important; font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important; font-size: 12px !important; line-height: 1.45 !important; margin: 0 !important; padding: 10px 15px !important; width: 100% !important; }');
        frameDoc.write('.no-print, .buttons, .close, .modal-header button, .btn { display: none !important; }');
        frameDoc.write('.modal-header { padding: 0 0 10px 0 !important; border-bottom: 2px solid #222 !important; margin-bottom: 15px !important; }');
        frameDoc.write('.modal-header h2, .modal-header h3, .modal-title { margin: 0 !important; font-size: 20px !important; color: #111 !important; font-weight: bold !important; display: block !important; }');
        frameDoc.write('.modal-body { padding: 0 !important; }');

        // Full 12-column grid system for print
        frameDoc.write('.row { margin-left: -10px !important; margin-right: -10px !important; }');
        frameDoc.write('.row:before, .row:after { content: " " !important; display: table !important; }');
        frameDoc.write('.row:after { clear: both !important; }');
        frameDoc.write('.col-xs-1, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9, .col-xs-10, .col-xs-11, .col-xs-12 { float: left !important; padding-left: 10px !important; padding-right: 10px !important; position: relative !important; min-height: 1px !important; }');
        frameDoc.write('.col-xs-12 { width: 100% !important; }');
        frameDoc.write('.col-xs-11 { width: 91.66666667% !important; }');
        frameDoc.write('.col-xs-10 { width: 83.33333333% !important; }');
        frameDoc.write('.col-xs-9  { width: 75% !important; }');
        frameDoc.write('.col-xs-8  { width: 66.66666667% !important; }');
        frameDoc.write('.col-xs-7  { width: 58.33333333% !important; }');
        frameDoc.write('.col-xs-6  { width: 50% !important; }');
        frameDoc.write('.col-xs-5  { width: 41.66666667% !important; }');
        frameDoc.write('.col-xs-4  { width: 33.33333333% !important; }');
        frameDoc.write('.col-xs-3  { width: 25% !important; }');
        frameDoc.write('.col-xs-2  { width: 16.66666667% !important; }');
        frameDoc.write('.col-xs-1  { width: 8.33333333% !important; }');
        frameDoc.write('.col-xs-offset-1 { margin-left: 8.33333333% !important; }');
        frameDoc.write('.col-xs-offset-2 { margin-left: 16.66666667% !important; }');
        frameDoc.write('.text-left { text-align: left !important; }');
        frameDoc.write('.text-right { text-align: right !important; }');
        frameDoc.write('.text-center { text-align: center !important; }');
        frameDoc.write('.pull-left { float: left !important; }');
        frameDoc.write('.pull-right { float: right !important; }');
        frameDoc.write('.clearfix:before, .clearfix:after { content: " " !important; display: table !important; }');
        frameDoc.write('.clearfix:after { clear: both !important; }');

        // Typography & Panels
        frameDoc.write('h2, h3, h4 { color: #111 !important; margin-top: 5px !important; margin-bottom: 5px !important; }');
        frameDoc.write('p { margin: 0 0 5px 0 !important; }');
        frameDoc.write('.text-muted { color: #666 !important; }');
        frameDoc.write('.well { min-height: 20px !important; padding: 10px 12px !important; margin-bottom: 15px !important; background-color: #f7f7f7 !important; border: 1px solid #ddd !important; border-radius: 4px !important; page-break-inside: avoid !important; }');
        frameDoc.write('.well-sm { padding: 8px 10px !important; border-radius: 3px !important; }');

        // Badges / Labels
        frameDoc.write('.label { display: inline-block !important; padding: 2px 6px !important; font-size: 11px !important; font-weight: bold !important; color: #fff !important; border-radius: 3px !important; }');
        frameDoc.write('.label-info { background-color: #31b0d5 !important; }');
        frameDoc.write('.label-success { background-color: #449d44 !important; }');
        frameDoc.write('.label-danger { background-color: #c9302c !important; }');

        // Tables
        frameDoc.write('.table-responsive { overflow: visible !important; width: 100% !important; }');
        frameDoc.write('.table { width: 100% !important; max-width: 100% !important; margin-bottom: 15px !important; border-collapse: collapse !important; border-spacing: 0 !important; page-break-inside: auto !important; }');
        frameDoc.write('.table > thead { display: table-header-group !important; }');
        frameDoc.write('.table > tfoot, .order-table tfoot, tfoot { display: table-row-group !important; page-break-inside: avoid !important; }');
        frameDoc.write('.table > tfoot > tr, .order-table tfoot tr { page-break-inside: avoid !important; }');
        frameDoc.write('.table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td { padding: 6px 8px !important; line-height: 1.4 !important; vertical-align: top !important; border: 1px solid #ddd !important; display: table-cell !important; }');
        frameDoc.write('.table > thead > tr > th { background-color: #eee !important; font-weight: bold !important; border-bottom: 2px solid #ccc !important; }');
        frameDoc.write('.table > tfoot > tr > td { background-color: #f9f9f9 !important; }');
        frameDoc.write('.table-striped > tbody > tr:nth-of-type(odd) { background-color: #fdfdfd !important; }');
        frameDoc.write('tr { page-break-inside: avoid !important; page-break-after: auto !important; }');
        frameDoc.write('img { max-width: 100% !important; page-break-inside: avoid !important; }');
        frameDoc.write('</style>');

        frameDoc.write('</head><body>');
        frameDoc.write(printContents.innerHTML);
        frameDoc.write('</body></html>');
        frameDoc.close();

        var printed = false;
        var printTimer = null;

        var doPrint = function() {
            if (printed) return;
            printed = true;
            if (printTimer) {
                clearTimeout(printTimer);
                printTimer = null;
            }
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch (e) {
                console.error('Print preview failed:', e);
            }
        };

        // Ensure images and fonts are loaded before launching print preview
        var images = frameDoc.images;
        var totalImages = images ? images.length : 0;
        var loadedImages = 0;

        if (totalImages === 0) {
            printTimer = setTimeout(doPrint, 150);
        } else {
            var checkAllLoaded = function() {
                loadedImages++;
                if (loadedImages >= totalImages) {
                    if (printTimer) clearTimeout(printTimer);
                    printTimer = setTimeout(doPrint, 150);
                }
            };

            // Fallback timeout only if images take too long to load
            printTimer = setTimeout(doPrint, 1000);

            for (var j = 0; j < totalImages; j++) {
                if (images[j].complete) {
                    checkAllLoaded();
                } else {
                    images[j].onload = checkAllLoaded;
                    images[j].onerror = checkAllLoaded;
                }
            }
        }

        if (iframe.contentWindow) {
            iframe.contentWindow.onafterprint = function() {
                setTimeout(function() {
                    if (iframe && iframe.parentNode) {
                        iframe.parentNode.removeChild(iframe);
                    }
                }, 500);
            };
        }
    }
</script>

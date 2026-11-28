<div id="wholesale_print_area">
    <div class="modal-header" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 15px; border-bottom: 1px solid #e5e5e5;">
        <h4 class="modal-title font-weight-bold" style="margin: 0; font-size: 16px; color: #333;">
            <i class="fa fa-list-alt text-primary" style="margin-right: 6px; color: #337ab7;"></i> Sales Split by Payment
        </h4>
        <div class="no-print" style="display: flex; align-items: center;">
            <button type="button" class="btn btn-sm btn-primary no-print" onclick="printWholesaleSalesDetails()"
                style="margin-right: 12px; padding: 4px 14px; font-size: 12px; font-weight: 600; border-radius: 3px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                <i class="fa fa-print" style="margin-right: 4px;"></i> Print
            </button>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"
                style="font-size: 22px; opacity: 0.6; line-height: 1; margin: 0; padding: 0 2px;">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    <div class="modal-body">
        @php
            $paymentsList = isset($resellerPayments) ? $resellerPayments : collect([$resellerPayment]);
        @endphp

        @forelse ($paymentsList as $resellerPayment)
            <div class="payment-split-section" style="{{ !$loop->last ? 'margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px dashed #ccc;' : '' }}">
                <div class="meta-info-container" style="display: flex; justify-content: space-between; margin-bottom: 15px; width: 100%;">
                    <div style="width: 50%; float: left;">
                        <p style="margin: 3px 0;">Reseller: <strong>{{ $resellerPayment->reseller->name ?? 'N/A' }}</strong></p>
                        <p style="margin: 3px 0;">Reference: <strong>{{ $resellerPayment->reference_no ?? 'N/A' }}</strong></p>
                    </div>
                    <div style="width: 50%; float: right; text-align: right;">
                        <p style="margin: 3px 0;">Date: <strong>{{ $resellerPayment->date }}</strong></p>
                        <p style="margin: 3px 0;">Total Amount: <strong>{{ number_format($resellerPayment->amount, 2) }}</strong></p>
                    </div>
                    <div style="clear: both;"></div>
                </div>

                <div class="table-responsive" style="width: 100%;">
                    <table class="table table-bordered table-striped table-condensed print-table order-table" style="width: 100%; table-layout: fixed; border-collapse: collapse; border: 1px solid #ddd;">
                        <colgroup>
                            <col style="width: 8%;">
                            <col style="width: 26%;">
                            <col style="width: 16%;">
                            <col style="width: 20%;">
                            <col style="width: 16%;">
                            <col style="width: 14%;">
                        </colgroup>
                        <thead>
                            <tr style="border-bottom: 2px solid #ccc;">
                                <th class="text-center" style="width: 8%; border: 1px solid #ddd; background-color: #f5f5f5;">SL</th>
                                <th class="text-center" style="width: 26%; border: 1px solid #ddd; background-color: #f5f5f5;">Order ID</th>
                                <th class="text-center" style="width: 16%; border: 1px solid #ddd; background-color: #f5f5f5;">Date</th>
                                <th class="text-center" style="width: 20%; border: 1px solid #ddd; background-color: #f5f5f5;">Warehouse</th>
                                <th class="text-right" style="width: 16%; border: 1px solid #ddd; background-color: #f5f5f5;">Amount</th>
                                <th class="text-center" style="width: 14%; border: 1px solid #ddd; background-color: #f5f5f5;">Paid By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($resellerPayment->customerPayments ?? [] as $index => $cp)
                                <tr style="border-bottom: 1px solid #ddd;">
                                    <td class="text-center" style="border: 1px solid #ddd; vertical-align: middle;">{{ $index + 1 }}</td>
                                    <td class="text-center" style="border: 1px solid #ddd; vertical-align: middle;">
                                        @if ($cp->order)
                                            ORD-{{ date('Ymd', strtotime($cp->order->order_date)) . '-' . sprintf('%07d', $cp->order->id) }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="text-center" style="border: 1px solid #ddd; vertical-align: middle;">{{ $cp->date }}</td>
                                    <td class="text-center" style="border: 1px solid #ddd; vertical-align: middle;">
                                        {{ $cp->order?->warehouse?->name ? ucfirst($cp->order->warehouse->name) : 'N/A' }}
                                    </td>
                                    <td class="text-right" style="border: 1px solid #ddd; vertical-align: middle;">{{ number_format($cp->amount, 2) }}</td>
                                    <td class="text-center" style="border: 1px solid #ddd; vertical-align: middle;">{{ ucfirst($cp->paid_by ?? 'N/A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center" style="border: 1px solid #ddd; vertical-align: middle;">No sales found</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="active" style="border-top: 2px solid #ccc; border-bottom: 1px solid #ddd;">
                                <th colspan="4" class="text-right" style="border: 1px solid #ddd; background-color: #f5f5f5;">Total Amount:</th>
                                <th class="text-right" style="border: 1px solid #ddd; background-color: #f5f5f5;">
                                    {{ number_format(($resellerPayment->customerPayments ?? collect())->sum('amount'), 2) }}
                                </th>
                                <th class="text-center" style="border: 1px solid #ddd; background-color: #f5f5f5;">—</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @empty
            <p class="text-center">No payments found.</p>
        @endforelse
    </div>
</div>

<style>
    /* Table styles for on-screen modal */
    #wholesale_print_area .table {
        border-collapse: collapse !important;
        border: 1px solid #ddd !important;
        width: 100% !important;
    }
    #wholesale_print_area .table-bordered {
        border: 1px solid #ddd !important;
    }
    #wholesale_print_area .table > thead > tr > th,
    #wholesale_print_area .table > tbody > tr > th,
    #wholesale_print_area .table > tfoot > tr > th,
    #wholesale_print_area .table > thead > tr > td,
    #wholesale_print_area .table > tbody > tr > td,
    #wholesale_print_area .table > tfoot > tr > td {
        border: 1px solid #ddd !important;
    }
    #wholesale_print_area .table > tbody > tr {
        border-bottom: 1px solid #ddd !important;
    }
    #wholesale_print_area .table > thead > tr {
        border-bottom: 2px solid #ccc !important;
    }
    #wholesale_print_area .table > tfoot > tr {
        border-top: 2px solid #ccc !important;
        border-bottom: 1px solid #ddd !important;
    }

    @media print {
        .no-print {
            display: none !important;
        }
        #wholesale_print_area,
        .modal-body {
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .meta-info-container {
            display: block !important;
            width: 100% !important;
        }
        .table-responsive {
            overflow: visible !important;
            display: block !important;
            width: 100% !important;
            border: none !important;
        }
        .table {
            display: table !important;
            width: 100% !important;
            min-width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
            border: 1px solid #ccc !important;
        }
        .table-responsive .table th:first-child,
        .table-responsive .table td:first-child,
        .table th:first-child,
        .table td:first-child {
            display: table-cell !important;
        }
        .table-responsive .table tfoot,
        .table tfoot {
            display: table-row-group !important;
        }
        .table-bordered,
        .table-bordered th,
        .table-bordered td,
        .table-responsive .table th,
        .table-responsive .table td,
        .table th,
        .table td {
            border: 1px solid #ccc !important;
        }
        .table tbody tr {
            border-bottom: 1px solid #ccc !important;
        }
        .table thead tr {
            border-bottom: 2px solid #bbb !important;
        }
        .table tfoot tr {
            border-top: 2px solid #bbb !important;
            border-bottom: 1px solid #ccc !important;
        }
        .table th,
        .table td {
            display: table-cell !important;
            padding: 6px 8px !important;
            word-wrap: break-word !important;
        }
        .table thead th {
            background-color: #f5f5f5 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        tfoot tr.active th {
            background-color: #f5f5f5 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<script>
    function printWholesaleSalesDetails() {
        var printContents = document.getElementById('wholesale_print_area').innerHTML;

        var iframe = document.createElement('iframe');
        iframe.name = "wholesale_print_frame";
        iframe.style.position = "fixed";
        iframe.style.top = "-9999px";
        iframe.style.left = "-9999px";
        iframe.style.width = "1024px";
        iframe.style.height = "768px";
        iframe.style.border = "none";
        document.body.appendChild(iframe);

        var frameDoc = iframe.contentWindow || iframe.contentDocument.document || iframe.contentDocument;
        var doc = frameDoc.document || frameDoc;
        doc.open();
        doc.write('<!DOCTYPE html><html><head><title>Sales Split by Payment</title>');

        // Copy stylesheets
        var stylesheets = document.querySelectorAll('link[rel="stylesheet"]');
        for (var i = 0; i < stylesheets.length; i++) {
            doc.write('<link rel="stylesheet" href="' + stylesheets[i].href + '" type="text/css" />');
        }

        doc.write('<style>' +
            '@page { size: auto; margin: 15mm 12mm; }' +
            'html, body { width: 100% !important; margin: 0 !important; padding: 0 !important; background: #fff !important; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; color: #333; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }' +
            '.no-print { display: none !important; }' +
            '.modal-header { border-bottom: 2px solid #333; margin-bottom: 15px; padding-bottom: 8px; width: 100% !important; }' +
            '.modal-title { font-size: 18px; font-weight: bold; margin: 0; }' +
            '.modal-body { width: 100% !important; padding: 0 !important; margin: 0 !important; }' +
            '.meta-info-container { width: 100% !important; margin-bottom: 15px; }' +
            '.table-responsive { width: 100% !important; overflow: visible !important; display: block !important; border: none !important; padding: 0 !important; margin: 0 !important; }' +
            '.table { width: 100% !important; min-width: 100% !important; max-width: 100% !important; display: table !important; table-layout: fixed !important; border-collapse: collapse !important; margin-top: 10px !important; margin-bottom: 20px !important; font-size: 13px !important; border: 1px solid #ccc !important; }' +
            '.table-bordered, .table-bordered th, .table-bordered td, .table-responsive .table th, .table-responsive .table td, .table th, .table td { border: 1px solid #ccc !important; }' +
            '.table tbody tr { border-bottom: 1px solid #ccc !important; }' +
            '.table thead tr { border-bottom: 2px solid #bbb !important; }' +
            '.table tfoot tr { border-top: 2px solid #bbb !important; border-bottom: 1px solid #ccc !important; }' +
            '.table th, .table td { padding: 8px 10px !important; line-height: 1.42857143 !important; vertical-align: middle !important; display: table-cell !important; word-wrap: break-word !important; }' +
            '.table-responsive .table th:first-child, .table-responsive .table td:first-child { display: table-cell !important; }' +
            '.table-responsive .table tfoot, .table tfoot { display: table-row-group !important; }' +
            '.table thead th { background-color: #f5f5f5 !important; font-weight: bold !important; border-bottom: 2px solid #bbb !important; }' +
            '.table-striped tbody tr:nth-of-type(odd) { background-color: #f9f9f9 !important; }' +
            'tfoot tr.active th { background-color: #f5f5f5 !important; font-weight: bold !important; }' +
            '.text-center { text-align: center !important; }' +
            '.text-right { text-align: right !important; }' +
            '.text-left { text-align: left !important; }' +
            '</style>');

        doc.write('</head><body>');
        doc.write(printContents);
        doc.write('</body></html>');
        doc.close();

        setTimeout(function () {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
            setTimeout(function () {
                document.body.removeChild(iframe);
            }, 1000);
        }, 500);
    }
</script>
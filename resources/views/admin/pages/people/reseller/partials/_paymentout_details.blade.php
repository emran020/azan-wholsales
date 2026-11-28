@php
    $paymentoutsList = isset($paymentouts)
        ? $paymentouts
        : collect(isset($paymentout) ? [$paymentout] : []);
    $isSingleView = $paymentoutsList->count() === 1 && isset($paymentout);
    $singlePaymentout = $isSingleView ? $paymentout : null;
    $firstPaymentout = $paymentoutsList->first();
    $storeName = $firstPaymentout?->reseller?->resellerStores?->store_name ?? 'Unknown Store';
@endphp

<div id="paymentout_print_area">
    <div class="modal-header" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 15px; border-bottom: 1px solid #e5e5e5;">
        <div>
            <h4 class="modal-title font-weight-bold" style="margin: 0; font-size: 16px; color: #333;">
                <i class="fa fa-list-alt text-primary" style="margin-right: 6px; color: #337ab7;"></i>
                Payment Out Details
                @if ($paymentoutsList->count() > 1)
                    <small style="color: #666; font-weight: 600;">({{ $paymentoutsList->count() }} Invoices)</small>
                @endif
            </h4>
            <div style="font-size: 13px; margin-top: 3px; color: #555;">
                Store Name: <strong style="color: blue;">{{ $storeName }}</strong>
            </div>
        </div>
        <div class="no-print" style="display: flex; align-items: center; gap: 8px;">
            @if ($isSingleView && $singlePaymentout)
                <a href="{{ route('admin.reseller_report_xlxs.resellerXLXS', $singlePaymentout->id) }}"
                    class="btn btn-sm btn-success no-print">
                    <i class="fa fa-file-excel-o"></i> Excel
                </a>
                <a href="{{ route('admin.resellers_report_pdf.resellerPDF', $singlePaymentout->id) }}"
                    class="btn btn-sm btn-danger no-print" target="_blank">
                    <i class="fa fa-file-pdf-o"></i> PDF
                </a>
            @endif
            <button type="button" class="btn btn-sm btn-primary no-print" onclick="printPaymentOutDetails()"
                style="padding: 4px 14px; font-size: 12px; font-weight: 600; border-radius: 3px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                <i class="fa fa-print" style="margin-right: 4px;"></i> Print
            </button>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"
                style="font-size: 22px; opacity: 0.6; line-height: 1; margin: 0 0 0 4px; padding: 0 2px;">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>

    <div class="modal-body">
        @forelse ($paymentoutsList as $paymentoutItem)
            @php
                $hasUncovered = $paymentoutItem->payments->contains('row_type', 'uncovered');
                $hasPartialAdjust = $paymentoutItem->payments->contains('row_type', 'partial_adjustment');
                $hasLegacyPartial = $paymentoutItem->payments->whereNull('row_type')->contains('status', 2);
            @endphp

            <div class="paymentout-section" style="{{ !$loop->last ? 'margin-bottom: 25px; padding-bottom: 18px; border-bottom: 2px dashed #ccc;' : '' }}">
                <div class="meta-info-container" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; width: 100%;">
                    <div>
                        <p style="margin: 2px 0;">Invoice No: <strong>{{ $paymentoutItem->payment_number }}</strong></p>
                        <p style="margin: 2px 0;">Date: <strong>{{ $paymentoutItem->date }}</strong> &nbsp;|&nbsp; Payment By: <strong>{{ $paymentoutItem->payment_by ?: 'N/A' }}</strong></p>
                    </div>
                    <div style="text-align: right;">
                        <p style="margin: 2px 0;">Net Payment: <strong>{{ number_format((float) $paymentoutItem->amount, 2) }}</strong></p>
                        <p style="margin: 2px 0;">
                            @if ($hasUncovered)
                                <span class="label label-danger">Uncovered Orders</span>
                            @elseif ($hasPartialAdjust || $hasLegacyPartial)
                                <span class="label label-warning">Partial Adjustment</span>
                            @else
                                <span class="label label-success">Fully Covered</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr style="background:#e9ecef;">
                                <th style="width: 40px;" class="text-center">SL</th>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Destination</th>
                                <th class="text-right">Total Reseller Purchase</th>
                                <th class="text-right">Packet Charge</th>
                                <th class="text-right">Total Customer Price</th>
                                <th class="text-right">Profit</th>
                                <th class="text-right">Due Cost</th>
                                <th class="text-right">Applied</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($paymentoutItem->payments as $payment)
                                @php
                                    $order = $payment->order;
                                    $orderNumber = 'Order #' . $payment->sales_id;

                                    if ($order) {
                                        $orderId = (string) $order->id;
                                        $padding = strlen($orderId) < 7 ? substr('000000', 0, 7 - strlen($orderId)) : '';
                                        $orderNumber = 'ORD-'
                                            . date('Ymd', strtotime($order->order_date))
                                            . '-' . $padding . $order->id;
                                    }

                                    $rowType = $payment->row_type;
                                    $profitAmount = $payment->profit_amount;
                                    $adjustmentAmount = $payment->adjustment_amount;
                                    $dueCost = $payment->due_cost;

                                    [$typeBadge, $typeClass] = match ($rowType) {
                                        'full_profit' => ['<span class="label label-success">✔ Full Profit</span>', 'success'],
                                        'full_adjustment' => ['<span class="label label-primary">✔ Full Adj.</span>', ''],
                                        'partial_adjustment' => ['<span class="label label-warning">⚡ Partial Adj.</span>', 'warning'],
                                        'uncovered' => ['<span class="label label-danger">✘ Uncovered</span>', 'danger'],
                                        default => [
                                            $payment->status == 2
                                                ? '<span class="label label-warning">⚡ Partial</span>'
                                                : '<span class="label label-success">✔ Paid</span>',
                                            $payment->status == 2 ? 'warning' : '',
                                        ],
                                    };

                                    $noteText = match ($rowType) {
                                        'full_profit' => '—',
                                        'full_adjustment' => 'Due fully covered',
                                        'partial_adjustment' => 'Due partially covered',
                                        'uncovered' => 'No funds to apply',
                                        default => '—',
                                    };
                                @endphp
                                <tr class="{{ $typeClass }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $orderNumber }}</td>
                                    <td>{{ $order?->order_date ?? $payment->date }}</td>
                                    <td>{{ ucfirst(($order?->delivary_method ?? 0) == 1 ? 'Customer' : 'Reseller') }}</td>
                                    <td class="text-right">{{ number_format((float) ($order?->grand_total ?? 0), 2) }}</td>
                                    <td class="text-right">{{ number_format((float) ($order?->packet_charge ?? 0), 2) }}</td>
                                    <td class="text-right">{{ number_format((float) ($order?->customer_total_amount ?? 0), 2) }}</td>

                                    <td class="text-right">
                                        @if (!is_null($profitAmount))
                                            <strong class="{{ $profitAmount < 0 ? 'text-danger' : '' }}">
                                                {{ number_format((float) $profitAmount, 2) }}
                                            </strong>
                                        @else
                                            <strong>{{ number_format((float) $payment->amount, 2) }}</strong>
                                            <small class="text-muted">(legacy)</small>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        @if (!is_null($dueCost))
                                            {{ number_format((float) $dueCost, 2) }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        @if (!is_null($adjustmentAmount))
                                            <strong class="{{ $adjustmentAmount > 0 ? 'text-primary' : 'text-muted' }}">
                                                {{ number_format((float) $adjustmentAmount, 2) }}
                                            </strong>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td class="text-center">{!! $typeBadge !!}</td>

                                    <td class="text-center">
                                        <span class="text-muted" style="font-size:11px;">{{ $noteText }}</span>
                                        @if ($order?->adjusted_at)
                                            <br><span class="label label-info"
                                                title="Adjusted on {{ $order->adjusted_at }}">Adjusted</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">No selected orders found for this Payment Out.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($paymentoutItem->payments->isNotEmpty())
                            @php
                                $totalProfit = $paymentoutItem->payments->whereNotNull('profit_amount')->sum('profit_amount');
                                $totalAdjustment = $paymentoutItem->payments->whereNotNull('adjustment_amount')->sum('adjustment_amount');
                                $hasNewColumns = $paymentoutItem->payments->whereNotNull('row_type')->isNotEmpty();
                            @endphp
                            <tfoot>
                                <tr class="active">
                                    <th colspan="4" class="text-right">Totals:</th>
                                    <th colspan="3" class="text-right"></th>
                                    @if ($hasNewColumns)
                                        <th class="text-right">{{ number_format((float) $totalProfit, 2) }}</th>
                                        <th class="text-right">—</th>
                                        <th class="text-right">{{ number_format((float) $totalAdjustment, 2) }}</th>
                                        <th colspan="2"></th>
                                    @else
                                        <th class="text-right">{{ number_format((float) $paymentoutItem->payments->sum('amount'), 2) }}</th>
                                        <th colspan="4"></th>
                                    @endif
                                </tr>
                                @if ($hasNewColumns)
                                    <tr class="active">
                                        <th colspan="4" class="text-right">Net Payment Out:</th>
                                        <th colspan="3" class="text-right"></th>
                                        <th class="text-right" colspan="5">
                                            <strong>{{ number_format((float) $paymentoutItem->amount, 2) }}</strong>
                                        </th>
                                    </tr>
                                @endif
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        @empty
            <p class="text-center">No payment out records found.</p>
        @endforelse

        @if ($paymentoutsList->count() > 1)
            <div style="margin-top: 15px; padding: 10px 14px; background: #f5f5f5; border: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
                <strong>Grand Total ({{ $paymentoutsList->count() }} Payment Out Invoices):</strong>
                <strong style="font-size: 15px;">{{ number_format((float) $paymentoutsList->sum('amount'), 2) }}</strong>
            </div>
        @endif
    </div>
</div>

<div class="modal-footer no-print">
    @if ($isSingleView && $singlePaymentout)
        <a href="{{ route('admin.reseller_report_xlxs.resellerXLXS', $singlePaymentout->id) }}" class="btn btn-success">
            <i class="fa fa-file-excel-o"></i> Excel
        </a>
        <a href="{{ route('admin.resellers_report_pdf.resellerPDF', $singlePaymentout->id) }}" class="btn btn-danger"
            target="_blank">
            <i class="fa fa-file-pdf-o"></i> PDF
        </a>
    @endif
    <button type="button" class="btn btn-primary" onclick="printPaymentOutDetails()">
        <i class="fa fa-print"></i> Print
    </button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
</div>

<style>
    #paymentout_print_area .table {
        border-collapse: collapse !important;
        border: 1px solid #ddd !important;
        width: 100% !important;
    }
    #paymentout_print_area .table > thead > tr > th,
    #paymentout_print_area .table > tbody > tr > td,
    #paymentout_print_area .table > tfoot > tr > th {
        border: 1px solid #ddd !important;
    }

    @media print {
        .no-print {
            display: none !important;
        }
        .table-responsive {
            overflow: visible !important;
        }
    }
</style>

<script>
    function printPaymentOutDetails() {
        var printElement = document.getElementById('paymentout_print_area');
        if (!printElement) return;

        var iframe = document.createElement('iframe');
        iframe.name = 'paymentout_print_frame';
        iframe.style.position = 'fixed';
        iframe.style.top = '-9999px';
        iframe.style.left = '-9999px';
        iframe.style.width = '1200px';
        iframe.style.height = '800px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);

        var frameDoc = iframe.contentWindow || iframe.contentDocument.document || iframe.contentDocument;
        var doc = frameDoc.document || frameDoc;
        doc.open();
        doc.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Payment Out Details</title>');

        var stylesheets = document.querySelectorAll('link[rel="stylesheet"]');
        for (var i = 0; i < stylesheets.length; i++) {
            doc.write('<link rel="stylesheet" href="' + stylesheets[i].href + '" type="text/css" />');
        }

        doc.write('<style>' +
            '@page { size: A4 portrait; margin: 8mm 6mm; }' +
            'html, body { width: 100% !important; height: auto !important; overflow: visible !important; background: #fff !important; margin: 0 !important; padding: 4px !important; font-size: 9px !important; color: #333; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }' +
            '.no-print { display: none !important; }' +
            '.modal-header, .modal-body { padding: 6px 4px !important; }' +
            'h4.modal-title { font-size: 14px !important; margin: 2px 0 !important; }' +
            '.meta-info-container { display: flex !important; justify-content: space-between !important; width: 100% !important; margin-bottom: 8px !important; font-size: 9.5px !important; }' +
            '.table-responsive { overflow: visible !important; border: none !important; width: 100% !important; display: block !important; }' +
            'table, .table, .table-bordered, .table-responsive .table, .table-responsive .table-bordered { width: 100% !important; table-layout: fixed !important; border-collapse: collapse !important; border: 1px solid #000 !important; page-break-inside: auto; }' +
            'tr, .table > thead > tr, .table > tbody > tr, .table > tfoot > tr { border: 1px solid #000 !important; page-break-inside: avoid; page-break-after: auto; }' +
            'thead, .table-responsive .table thead { display: table-header-group !important; }' +
            'thead tr { background-color: #e9ecef !important; }' +
            'tfoot, .table-responsive .table tfoot { display: table-row-group !important; }' +
            'tfoot tr { background-color: #f5f5f5 !important; }' +
            'th, td, .table th, .table td, .table-responsive .table th, .table-responsive .table td, .table-responsive .table th:first-child, .table-responsive .table td:first-child { display: table-cell !important; border: 1px solid #000 !important; padding: 3px 3px !important; font-size: 8.5px !important; line-height: 1.25 !important; word-wrap: break-word !important; overflow-wrap: break-word !important; white-space: normal !important; }' +
            'th:nth-child(1), td:nth-child(1) { width: 4%; }' +
            'th:nth-child(2), td:nth-child(2) { width: 13%; }' +
            'th:nth-child(3), td:nth-child(3) { width: 8%; }' +
            'th:nth-child(4), td:nth-child(4) { width: 7%; }' +
            'th:nth-child(5), td:nth-child(5) { width: 9%; }' +
            'th:nth-child(6), td:nth-child(6) { width: 7%; }' +
            'th:nth-child(7), td:nth-child(7) { width: 9%; }' +
            'th:nth-child(8), td:nth-child(8) { width: 8%; }' +
            'th:nth-child(9), td:nth-child(9) { width: 8%; }' +
            'th:nth-child(10), td:nth-child(10) { width: 8%; }' +
            'th:nth-child(11), td:nth-child(11) { width: 9%; }' +
            'th:nth-child(12), td:nth-child(12) { width: 10%; }' +
            '.label { font-size: 7.5px !important; padding: 1px 3px !important; display: inline-block; white-space: normal !important; }' +
            '.text-center { text-align: center !important; }' +
            '.text-right { text-align: right !important; }' +
            '</style></head><body>');
        doc.write(printElement.innerHTML);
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

@php
    $isPrint = $isPrint ?? false;
    $items = $purchase->purchase_items;
    $payments = $purchase->supplierPayments;
    $paymentLabels = [0 => ['Due', 'is-bad'], 1 => ['Paid', 'is-good'], 2 => ['Partial', 'is-warn']];
    $statusLabels = [0 => 'Returned', 1 => 'Pending', 2 => 'Partial', 3 => 'Completed'];
    $payment = $paymentLabels[$purchase->payment_status] ?? $paymentLabels[0];
    $freeQty = (int) $items->sum('free_qty');
    $rDiscount = (float) $items->sum('r_discount');
    $fDiscount = (float) $items->sum('f_discount_amount');
    $grandTotal = round((float) $purchase->net_total_amount);
    $mpoLabel = $purchase->mpo_discount_type === 'percent'
        ? rtrim(rtrim(number_format($purchase->mpo_discount_value, 2), '0'), '.') . '% of net TP'
        : 'Flat';
    $money = fn ($value) => number_format((float) $value, 2);
    $qtyNum = fn ($value) => rtrim(rtrim(number_format((float) $value, 3), '0'), '.');
    $pct = fn ($value) => rtrim(rtrim(number_format((float) $value, 2), '0'), '.') . '%';
    $totalBoxQty = $items->sum(fn ($item) => $item->medicinePackaging()['box_qty'] ?? 0);
    $date = fn ($value, $format = 'd M Y') => $value ? \Carbon\Carbon::parse($value)->format($format) : '—';
    $text = fn ($value) => nl2br(e(html_to_plain_text($value)));
    $note = html_to_plain_text($purchase->note);
    $supplier = $purchase->supplier;
    $logo = $isPrint
        ? asset('admin/uploads/logos/saverspharma-logo-pdf.png')
        : public_path('admin/uploads/logos/saverspharma-logo-pdf.png');
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Challan {{ $purchase->invoice_no }}</title>
    <style>
        @page { margin: 10mm 8mm 14mm; }
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { margin: 0; font-size: 8px; color: #1f2d3a; line-height: 1.35; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; }
        .right { text-align: right; }
        .center { text-align: center; }
        .muted { color: #6b7a88; }
        .nowrap { white-space: nowrap; }

        .footer { position: fixed; bottom: -10mm; left: 0; right: 0; height: 6mm; font-size: 7.5px; color: #8593a0; border-top: 1px solid #dfe5ea; padding-top: 4px; }
        .footer .pagenum:before { content: counter(page); }

        .head td { vertical-align: middle; }
        .head .logo { height: 30px; }
        .head .doc-title { font-size: 15px; font-weight: bold; color: #0b2e59; letter-spacing: 1px; }
        .head .doc-no { font-size: 10.5px; font-weight: bold; margin-top: 2px; }
        .rule { height: 3px; background: #56b528; margin: 8px 0 10px; }

        .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 7.5px; font-weight: bold; color: #fff; background: #6b7a88; }
        .badge.is-good { background: #27ae60; }
        .badge.is-warn { background: #e08e0b; }
        .badge.is-bad { background: #d9534f; }

        .info { border: 1px solid #dfe5ea; margin-bottom: 10px; }
        .info > tbody > tr > td { width: 33.33%; padding: 7px 9px; border-right: 1px solid #edf0f3; }
        .info > tbody > tr > td:last-child { border-right: 0; }
        .info h4 { margin: 0 0 4px; font-size: 7.5px; text-transform: uppercase; letter-spacing: .5px; color: #6b7a88; }
        .info .kv td { padding: 1px 0; }
        .info .kv td.k { width: 62px; color: #6b7a88; }

        .grid th { background: #e9eef3; color: #1f2d3a; font-size: 6.8px; text-transform: uppercase; font-weight: bold; padding: 4px 3px; border: 1px solid #cfd8e0; white-space: nowrap; text-align: left; }
        .grid th.right { text-align: right; }
        .grid th.center { text-align: center; }
        .grid td { padding: 3.5px 3px; border: 1px solid #dfe5ea; vertical-align: middle; font-size: 7.5px; }
        .grid thead { display: table-header-group; }
        .grid tr { page-break-inside: avoid; }
        .grid tfoot td { font-weight: bold; background: #f4f7f9; }
        .grid .num { text-align: right; white-space: nowrap; }
        .grid .med { font-weight: bold; }
        .grid .sub { display: block; font-size: 6.5px; color: #6b7a88; font-weight: normal; }

        .section-title { font-size: 9px; font-weight: bold; color: #0b2e59; text-transform: uppercase; letter-spacing: .5px; margin: 12px 0 5px; }

        .totals td { padding: 3px 6px; border-bottom: 1px dashed #e3e8ec; }
        .totals td:last-child { text-align: right; white-space: nowrap; }
        .totals .strong td { font-weight: bold; background: #f4f7f9; }
        .totals .grand td { font-size: 10.5px; font-weight: bold; color: #fff; background: #0b2e59; border: 0; }
        .totals .due td { font-weight: bold; }

        .words { border: 1px solid #dfe5ea; background: #f8fafb; padding: 6px 8px; margin-bottom: 8px; }
        .note-box { border: 1px solid #dfe5ea; padding: 6px 8px; }

        .signatures { margin-top: 42px; page-break-inside: avoid; }
        .signatures td { width: 33.33%; padding: 0 14px; text-align: center; }
        .signatures .line { border-top: 1px solid #1f2d3a; padding-top: 4px; font-weight: bold; }

        .print-toolbar { display: flex; justify-content: flex-end; gap: 8px; margin-bottom: 10px; }
        .print-toolbar button { padding: 6px 14px; border: 1px solid #0b2e59; border-radius: 3px; background: #0b2e59; color: #fff; font-size: 12px; cursor: pointer; }
        .print-toolbar button.secondary { background: #fff; color: #0b2e59; }

        @media screen {
            /* @page margin is 8mm left/right, so the page inner width is 210mm - 16mm = 194mm. */
            body { position: relative; box-sizing: border-box; width: 194mm; min-height: 297mm; margin: 0 auto; padding: 10mm 8mm 14mm; background: #fff; box-shadow: 0 0 14px rgba(0, 0, 0, .12); }
            .footer { position: absolute; bottom: 0; left: 0; right: 0; padding: 6px 8mm; background: #fff; }
        }

        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    @if ($isPrint)
        <div class="print-toolbar no-print">
            <button type="button" onclick="window.print()">Print</button>
            <button type="button" class="secondary" onclick="window.close()">Close</button>
        </div>
    @endif

    <div class="footer">
        <table>
            <tr>
                <td>{{ $purchase->invoice_no }} &middot; Generated {{ now()->format('d M Y, h:i A') }}{{ auth()->user() ? ' by ' . auth()->user()->name : '' }}</td>
                <td class="right">Page <span class="pagenum"></span></td>
            </tr>
        </table>
    </div>

    <table class="head">
        <tr>
            <td><img class="logo" src="{{ $logo }}" alt="Savers Pharma"></td>
            <td class="right">
                <div class="doc-title">PURCHASE CHALLAN</div>
                <div class="doc-no">{{ $purchase->invoice_no }}</div>
                <div class="muted">Date: {{ $date($purchase->purchase_date) }}</div>
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <table class="info">
        <tr>
            <td>
                <h4>Supplier</h4>
                <table class="kv">
                    <tr><td class="k">Name</td><td><strong>{{ $supplier->name ?? '—' }}</strong></td></tr>
                    @if ($supplier?->company)<tr><td class="k">Company</td><td>{{ $supplier->company }}</td></tr>@endif
                    @if ($supplier?->phone)<tr><td class="k">Phone</td><td>{{ $supplier->phone }}</td></tr>@endif
                    @if ($supplier?->address)<tr><td class="k">Address</td><td>{{ $supplier->address }}</td></tr>@endif
                </table>
            </td>
            <td>
                <h4>Purchase</h4>
                <table class="kv">
                    <tr><td class="k">Reference</td><td>{{ $purchase->reference_no ?: '—' }}</td></tr>
                    <tr><td class="k">Warehouse</td><td>{{ $purchase->warehouse->name ?? '—' }}</td></tr>
                    <tr><td class="k">Biller</td><td>{{ $purchase->biller->name ?? '—' }}</td></tr>
                    <tr><td class="k">Status</td><td>{{ $statusLabels[$purchase->status] ?? '—' }}</td></tr>
                </table>
            </td>
            <td>
                <h4>Payment</h4>
                <table class="kv">
                    <tr><td class="k">Status</td><td><span class="badge {{ $payment[1] }}">{{ $payment[0] }}</span></td></tr>
                    <tr><td class="k">Method</td><td>{{ $purchase->payment_gateway ? ucfirst($purchase->payment_gateway) : '—' }}</td></tr>
                    @if ($purchase->transaction_id)<tr><td class="k">Txn / Cheque</td><td>{{ $purchase->transaction_id }}</td></tr>@endif
                    <tr><td class="k">Term</td><td>{{ $purchase->payment_term ?: '—' }}</td></tr>
                    <tr><td class="k">Due date</td><td>{{ $date($purchase->due_date) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th class="center" style="width: 14px;">#</th>
                <th>Medicine</th>
                <th class="right">Box Qty</th>
                <th class="right">Qty</th>
                <th class="right">Free</th>
                <th class="right">Box TP</th>
                <th class="right">TP Amount</th>
                <th class="right">R.Disc</th>
                <th class="right">F.Disc</th>
                <th class="right">VAT</th>
                <th class="right">Net Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                @php
                    $product = $item->product;
                    $paidQty = max(0, (int) $item->quantity - (int) $item->free_qty);
                    $packaging = $item->medicinePackaging();
                    $boxSize = (int) ($packaging['box_size'] ?? 0);
                    $boxQty = $packaging['box_qty'];
                    $boxTp = $packaging['box_tp'];
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>
                        <span class="med">{{ $product->name ?? 'Deleted product #' . $item->product_id }}</span>
                        <span class="sub">{{ collect([$product?->sku, trim(($product?->generic?->name ?? '') . ' ' . ($product?->strength ?? '')), $product?->brand?->brand_name])->filter()->implode(' · ') }}</span>
                    </td>
                    <td class="num">
                        @if ($boxQty !== null)
                            {{ $qtyNum($boxQty) }}<span class="sub">1×{{ $boxSize }} {{ $packaging['unit'] }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td class="num">{{ number_format($paidQty) }}<span class="sub">{{ $packaging['unit'] }}</span></td>
                    <td class="num">{{ $item->free_qty ? number_format($item->free_qty) : '—' }}</td>
                    <td class="num">{{ $boxTp !== null ? $money($boxTp) : '—' }}</td>
                    <td class="num">{{ $money($item->tp * $paidQty) }}</td>
                    <td class="num">{{ $item->r_discount > 0 ? $money($item->r_discount) : '—' }}</td>
                    <td class="num">
                        @if ($item->f_discount_amount > 0)
                            {{ $money($item->f_discount_amount) }}<span class="sub">{{ $pct($item->f_discount_percent) }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td class="num">
                        @if ($item->vat_amount > 0)
                            {{ $money($item->vat_amount) }}<span class="sub">{{ $pct($item->vat_percent) }}{{ $item->vat_on_free && $item->free_qty ? ' · incl. free' : '' }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td class="num"><strong>{{ $money($item->total_cost) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="right">Total</td>
                <td class="num">{{ $totalBoxQty > 0 ? $qtyNum($totalBoxQty) : '—' }}</td>
                <td class="num">{{ number_format($purchase->total_qty - $freeQty) }}</td>
                <td class="num">{{ number_format($freeQty) }}</td>
                <td></td>
                <td class="num">{{ $money($purchase->total_tp_amount) }}</td>
                <td class="num">{{ $money($rDiscount) }}</td>
                <td class="num">{{ $money($fDiscount) }}</td>
                <td class="num">{{ $money($purchase->total_vat_amount) }}</td>
                <td class="num">{{ $money($purchase->total_amount) }}</td>
            </tr>
        </tfoot>
    </table>

    <table style="margin-top: 10px; page-break-inside: avoid;">
        <tr>
            <td style="width: 55%; padding-right: 14px;">
                <div class="words">
                    <span class="muted">In words:</span>
                    <strong>{{ numberToWords($grandTotal) }}</strong>
                </div>
                @if ($note !== '')
                    <div class="note-box">
                        <span class="muted">Note:</span><br>
                        {!! $text($purchase->note) !!}
                    </div>
                @endif
            </td>
            <td style="width: 45%;">
                <table class="totals">
                    <tr><td>Total TP</td><td>{{ $money($purchase->total_tp_amount) }}</td></tr>
                    <tr><td>R.Disc</td><td>− {{ $money($rDiscount) }}</td></tr>
                    <tr><td>F.Disc</td><td>− {{ $money($fDiscount) }}</td></tr>
                    <tr><td>VAT</td><td>+ {{ $money($purchase->total_vat_amount) }}</td></tr>
                    <tr class="strong"><td>Sub Total</td><td>{{ $money($purchase->total_amount) }}</td></tr>
                    <tr><td>MPO Discount <span class="muted">({{ $mpoLabel }})</span></td><td>− {{ $money($purchase->discount_amount) }}</td></tr>
                    <tr class="grand"><td>Grand Total</td><td>Tk {{ $money($grandTotal) }}</td></tr>
                    <tr><td>Paid</td><td>{{ $money($purchase->paid) }}</td></tr>
                    <tr class="due"><td>Due</td><td style="{{ $purchase->due > 0 ? 'color:#d9534f;' : '' }}">{{ $money($purchase->due) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-title">Payment History</div>
    <table class="grid">
        <thead>
            <tr>
                <th class="center" style="width: 16px;">#</th>
                <th style="width: 70px;">Date</th>
                <th style="width: 70px;">Method</th>
                <th style="width: 110px;">Reference</th>
                <th>Note</th>
                <th class="right" style="width: 80px;">Amount (Tk)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $supplierPayment)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="nowrap">{{ $date($supplierPayment->date) }}</td>
                    <td>{{ ucfirst($supplierPayment->paid_by ?? '—') }}</td>
                    <td>{{ $supplierPayment->cheque_no ?: ($supplierPayment->mobile_banking ?: ($supplierPayment->reference_no ?: '—')) }}</td>
                    <td>{!! $text($supplierPayment->note) !!}</td>
                    <td class="num">{{ $money($supplierPayment->amount) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center muted" style="padding: 10px;">No payment recorded yet.</td></tr>
            @endforelse
        </tbody>
        @if ($payments->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" class="right">Total Paid</td>
                    <td class="num">{{ $money($payments->sum('amount')) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <table class="signatures">
        <tr>
            <td><div class="line">Prepared By</div><div class="muted">{{ $purchase->biller->name ?? '' }}</div></td>
            <td><div class="line">Received By</div></td>
            <td><div class="line">Authorized Signature</div></td>
        </tr>
    </table>

    @if ($isPrint)
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 250);
            });
        </script>
    @endif
</body>
</html>

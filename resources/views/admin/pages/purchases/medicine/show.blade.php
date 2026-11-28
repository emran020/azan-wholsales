@extends('admin.layouts.master')
@section('title', 'Medicine Purchase ' . $purchase->invoice_no)

@php
    $items = $purchase->purchase_items;
    $paymentLabels = [0 => ['Due', 'label-danger'], 1 => ['Paid', 'label-success'], 2 => ['Partial', 'label-warning']];
    $statusLabels = [0 => ['Returned', 'label-default'], 1 => ['Pending', 'label-warning'], 2 => ['Partial', 'label-info'], 3 => ['Completed', 'label-success']];
    $payment = $paymentLabels[$purchase->payment_status] ?? $paymentLabels[0];
    $status = $statusLabels[$purchase->status] ?? null;
    $freeQty = (int) $items->sum('free_qty');
    $rDiscount = (float) $items->sum('r_discount');
    $fDiscount = (float) $items->sum('f_discount_amount');
    $subTotal = (float) $purchase->total_amount;
    $grandTotal = round((float) $purchase->net_total_amount);
    $mpoLabel = $purchase->mpo_discount_type === 'percent'
        ? rtrim(rtrim(number_format($purchase->mpo_discount_value, 2), '0'), '.') . '% of net TP'
        : 'Flat';
    $money = fn ($value) => number_format((float) $value, 2);
    $qtyNum = fn ($value) => rtrim(rtrim(number_format((float) $value, 3), '0'), '.');
    $pct = fn ($value) => rtrim(rtrim(number_format((float) $value, 2), '0'), '.') . '%';
    $totalBoxQty = $items->sum(fn ($item) => $item->medicinePackaging()['box_qty'] ?? 0);
    $totalStripQty = $items->sum(fn ($item) => $item->medicinePackaging()['strip_qty'] ?? 0);
    // Notes may hold editor HTML from before the note fields became plain textareas.
    $text = fn ($value) => nl2br(e(html_to_plain_text($value)));
    $note = html_to_plain_text($purchase->note);
@endphp

@push('styles')
    <style>
        .mpi .mpi-card { background: #fff; border: 1px solid #e3e7eb; border-radius: 4px; margin-bottom: 16px; }
        .mpi .mpi-head { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px; padding: 18px 20px; border-bottom: 1px solid #e3e7eb; }
        .mpi .mpi-title { font-size: 12px; text-transform: uppercase; letter-spacing: .5px; color: #7b8a97; font-weight: 600; }
        .mpi .mpi-invoice { font-size: 22px; font-weight: 700; color: #2c3e50; }
        .mpi .mpi-grand { text-align: right; }
        .mpi .mpi-grand b { display: block; font-size: 26px; color: #2f80c0; font-variant-numeric: tabular-nums; }
        .mpi .mpi-info { display: flex; flex-wrap: wrap; border-bottom: 1px solid #e3e7eb; }
        .mpi .mpi-info > div { flex: 1 1 220px; padding: 14px 20px; border-right: 1px solid #f0f2f4; }
        .mpi .mpi-info > div:last-child { border-right: 0; }
        .mpi .mpi-info h5 { margin: 0 0 6px; font-size: 11px; text-transform: uppercase; color: #7b8a97; font-weight: 700; letter-spacing: .4px; }
        .mpi .mpi-info dl { margin: 0; font-size: 13px; }
        .mpi .mpi-info dt { float: left; width: 95px; color: #7b8a97; font-weight: 500; }
        .mpi .mpi-info dd { margin-left: 100px; color: #2c3e50; }
        .mpi .mpi-items { margin: 0; }
        .mpi .mpi-items > thead > tr > th { background: #34495e; color: #fff; font-size: 11px; text-transform: uppercase; letter-spacing: .3px; font-weight: 600; white-space: nowrap; border-color: #2c3e50; vertical-align: middle; }
        .mpi .mpi-items td { vertical-align: middle !important; }
        .mpi .mpi-num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
        .mpi .mpi-sub { display: block; font-size: 10px; color: #7b8a97; }
        .mpi .mpi-med { font-weight: 600; color: #2c3e50; }
        .mpi .mpi-items tfoot td { font-weight: 700; background: #f7f9fb; }
        .mpi .mpi-summary { width: 100%; }
        .mpi .mpi-summary td { padding: 7px 15px; border-bottom: 1px dashed #edf0f3; }
        .mpi .mpi-summary td:last-child { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .mpi .mpi-summary .mpi-minus td:last-child { color: #d9534f; }
        .mpi .mpi-summary .mpi-plus td:last-child { color: #27ae60; }
        .mpi .mpi-summary .mpi-strong td { font-weight: 700; background: #f7f9fb; }
        .mpi .mpi-summary .mpi-total td { font-size: 17px; font-weight: 700; color: #fff; background: #34495e; border: 0; }
        .mpi .mpi-section-title { padding: 10px 15px; border-bottom: 1px solid #e3e7eb; background: #f7f9fb; font-weight: 600; color: #34495e; }
        .mpi .mpi-toolbar { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }

        @media print {
            #sidebar-left, header, .navbar, .breadcrumb, .no-print, footer { display: none !important; }
            #content-wrapper, #content, #container { width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .mpi .mpi-card { border: 0; }
            .mpi .mpi-items > thead > tr > th, .mpi .mpi-summary .mpi-total td { background: #eee !important; color: #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            a[href]:after { content: none !important; }
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.medicine-purchase.index') }}">Medicine Purchases</a></li>
                <li class="active">{{ $purchase->invoice_no }}</li>
            </ul>
        </div>
    </div>

    <div class="mpi">
        <div class="no-print">@include('admin.alert_message')</div>

        <div class="mpi-toolbar no-print">
            <a href="{{ route('admin.medicine-purchase.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to list</a>
            <div>
                @can('medicine-purchase-create')
                    @if ($purchase->status != 0 && $purchase->status != 2)
                        <a href="{{ route('admin.medicine-purchase.edit', $purchase->id) }}" class="btn btn-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                    @endif
                    @if ($purchase->due > 0)
                        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#mpiPaymentModal">
                            <i class="fa fa-money"></i> Add Payment
                        </button>
                    @endif
                    <a href="{{ route('admin.medicine-purchase.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> New Purchase</a>
                @endcan
                <a href="{{ route('admin.medicine-purchase.pdf', $purchase->id) }}" class="btn btn-info" target="_blank" rel="noopener"><i class="fa fa-file-pdf-o"></i> Challan PDF</a>
                <a href="{{ route('admin.medicine-purchase.print', $purchase->id) }}" class="btn btn-primary" target="_blank" rel="noopener"><i class="fa fa-print"></i> Print</a>
            </div>
        </div>

        <div class="mpi-card">
            <div class="mpi-head">
                <div>
                    <div class="mpi-title"><i class="fa fa-medkit"></i> Medicine Purchase Invoice</div>
                    <div class="mpi-invoice">{{ $purchase->invoice_no }}</div>
                    <div class="text-muted">{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}</div>
                </div>
                <div class="mpi-grand">
                    <span class="label {{ $payment[1] }}">{{ $payment[0] }}</span>
                    @if ($status)<span class="label {{ $status[1] }}">{{ $status[0] }}</span>@endif
                    <b>৳ {{ $money($grandTotal) }}</b>
                    <span class="text-muted">Grand total</span>
                </div>
            </div>

            <div class="mpi-info">
                <div>
                    <h5>Supplier</h5>
                    <dl>
                        <dt>Name</dt><dd>{{ $purchase->supplier->name ?? '—' }}</dd>
                        @if ($purchase->supplier?->company)<dt>Company</dt><dd>{{ $purchase->supplier->company }}</dd>@endif
                        @if ($purchase->supplier?->phone)<dt>Phone</dt><dd>{{ $purchase->supplier->phone }}</dd>@endif
                        @if ($purchase->supplier?->address)<dt>Address</dt><dd>{{ $purchase->supplier->address }}</dd>@endif
                    </dl>
                </div>
                <div>
                    <h5>Purchase</h5>
                    <dl>
                        <dt>Reference</dt><dd>{{ $purchase->reference_no ?: '—' }}</dd>
                        <dt>Warehouse</dt><dd>{{ $purchase->warehouse->name ?? '—' }}</dd>
                        <dt>Biller</dt><dd>{{ $purchase->biller->name ?? '—' }}</dd>
                        <dt>Created</dt><dd>{{ $purchase->created_at?->format('d M Y, h:i A') }}</dd>
                    </dl>
                </div>
                <div>
                    <h5>Payment</h5>
                    <dl>
                        <dt>Method</dt><dd>{{ $purchase->payment_gateway ? ucfirst($purchase->payment_gateway) : '—' }}</dd>
                        @if ($purchase->transaction_id)<dt>Txn / Cheque</dt><dd>{{ $purchase->transaction_id }}</dd>@endif
                        <dt>Term</dt><dd>{{ $purchase->payment_term ?: '—' }}</dd>
                        <dt>Due date</dt><dd>{{ $purchase->due_date ? \Carbon\Carbon::parse($purchase->due_date)->format('d M Y') : '—' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-condensed mpi-items">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:36px;">#</th>
                            <th>Medicine</th>
                            <th>Batch</th>
                            <th>Expiry</th>
                            <th class="text-right">Box Qty</th>
                            <th class="text-right">Strip Qty</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Free</th>
                            <th class="text-right">Box TP</th>
                            <th class="text-right">Strip TP</th>
                            <th class="text-right">TP</th>
                            <th class="text-right">TP Amount</th>
                            <th class="text-right">R.Disc</th>
                            <th class="text-right">F.Disc</th>
                            <th class="text-right">VAT</th>
                            <th class="text-right">Unit Cost</th>
                            <th class="text-right">Box Cost</th>
                            <th class="text-right">Net Price</th>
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
                                $unitCost = (float) ($item->purchase_cost ?: ($item->quantity > 0 ? ($item->total_cost / $item->quantity) : 0));
                                $boxCost = $boxSize > 0 ? ($unitCost * $boxSize) : null;
                            @endphp
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="mpi-med">{{ $product->name ?? 'Deleted product #' . $item->product_id }}</span>
                                    <span class="mpi-sub">
                                        {{ collect([$product?->sku, trim(($product?->generic?->name ?? '') . ' ' . ($product?->strength ?? '')), $product?->productForm?->name, $product?->brand?->brand_name])->filter()->implode(' · ') }}
                                    </span>
                                </td>
                                <td>{{ $item->batch_no ?: '—' }}</td>
                                <td style="white-space:nowrap;">{{ $item->expire_date ? \Carbon\Carbon::parse($item->expire_date)->format('M Y') : '—' }}</td>
                                <td class="mpi-num">
                                    @if ($boxQty !== null)
                                        {{ $qtyNum($boxQty) }}<span class="mpi-sub">1×{{ $boxSize }} {{ $packaging['unit'] }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="mpi-num">
                                    @if ($packaging['strip_qty'] !== null)
                                        {{ $qtyNum($packaging['strip_qty']) }}<span class="mpi-sub">1×{{ $packaging['pack_size'] }} {{ $packaging['unit'] }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="mpi-num">{{ number_format($paidQty) }}<span class="mpi-sub">{{ $packaging['unit'] }}</span></td>
                                <td class="mpi-num">{{ $item->free_qty ? number_format($item->free_qty) : '—' }}</td>
                                <td class="mpi-num">{{ $boxTp !== null ? $money($boxTp) : '—' }}</td>
                                <td class="mpi-num">{{ $packaging['strip_tp'] !== null ? $money($packaging['strip_tp']) : '—' }}</td>
                                <td class="mpi-num">{{ $money($item->tp) }}</td>
                                <td class="mpi-num">{{ $money($item->tp * $paidQty) }}</td>
                                <td class="mpi-num">{{ $item->r_discount > 0 ? $money($item->r_discount) : '—' }}</td>
                                <td class="mpi-num">
                                    @if ($item->f_discount_amount > 0)
                                        {{ $money($item->f_discount_amount) }}<span class="mpi-sub">{{ $pct($item->f_discount_percent) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="mpi-num">
                                    @if ($item->vat_amount > 0)
                                        {{ $money($item->vat_amount) }}<span class="mpi-sub">{{ $pct($item->vat_percent) }}{{ $item->vat_on_free && $item->free_qty ? ' · incl. free' : '' }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="mpi-num">{{ $money($unitCost) }}</td>
                                <td class="mpi-num">{{ $boxCost !== null ? $money($boxCost) : '—' }}</td>
                                <td class="mpi-num"><strong>{{ $money($item->total_cost) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-right">Total</td>
                            <td class="mpi-num">{{ $totalBoxQty > 0 ? $qtyNum($totalBoxQty) : '—' }}</td>
                            <td class="mpi-num">{{ $totalStripQty > 0 ? $qtyNum($totalStripQty) : '—' }}</td>
                            <td class="mpi-num">{{ number_format($purchase->total_qty - $freeQty) }}</td>
                            <td class="mpi-num">{{ number_format($freeQty) }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="mpi-num">{{ $money($purchase->total_tp_amount) }}</td>
                            <td class="mpi-num">{{ $money($rDiscount) }}</td>
                            <td class="mpi-num">{{ $money($fDiscount) }}</td>
                            <td class="mpi-num">{{ $money($purchase->total_vat_amount) }}</td>
                            <td></td>
                            <td></td>
                            <td class="mpi-num">{{ $money($subTotal) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7">
                <div class="mpi-card">
                    <div class="mpi-section-title"><i class="fa fa-history"></i> Payment History</div>
                    <table class="table table-condensed" style="margin:0;">
                        <thead>
                            <tr><th>Date</th><th>Method</th><th>Reference</th><th>Note</th><th class="text-right">Amount</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($purchase->supplierPayments as $supplierPayment)
                                <tr>
                                    <td style="white-space:nowrap;">{{ $supplierPayment->date ? \Carbon\Carbon::parse($supplierPayment->date)->format('d M Y') : '—' }}</td>
                                    <td>{{ ucfirst($supplierPayment->paid_by ?? '—') }}</td>
                                    <td>{{ $supplierPayment->cheque_no ?: ($supplierPayment->mobile_banking ?: ($supplierPayment->reference_no ?: '—')) }}</td>
                                    <td class="text-muted">{!! $text($supplierPayment->note) !!}</td>
                                    <td class="mpi-num">{{ $money($supplierPayment->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted" style="padding:18px;">No payment recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($note !== '')
                    <div class="mpi-card">
                        <div class="mpi-section-title"><i class="fa fa-sticky-note-o"></i> Note</div>
                        <div style="padding:12px 15px;">{!! $text($purchase->note) !!}</div>
                    </div>
                @endif
            </div>

            <div class="col-md-5">
                <div class="mpi-card">
                    <div class="mpi-section-title"><i class="fa fa-calculator"></i> Summary</div>
                    <table class="mpi-summary">
                        <tr><td>Total TP</td><td>{{ $money($purchase->total_tp_amount) }}</td></tr>
                        <tr class="mpi-minus"><td>R.Disc</td><td>− {{ $money($rDiscount) }}</td></tr>
                        <tr class="mpi-minus"><td>F.Disc</td><td>− {{ $money($fDiscount) }}</td></tr>
                        <tr class="mpi-plus"><td>VAT</td><td>+ {{ $money($purchase->total_vat_amount) }}</td></tr>
                        <tr class="mpi-strong"><td>Sub Total</td><td>{{ $money($subTotal) }}</td></tr>
                        <tr class="mpi-minus"><td>MPO Discount <span class="text-muted">({{ $mpoLabel }})</span></td><td>− {{ $money($purchase->discount_amount) }}</td></tr>
                        <tr class="mpi-total"><td>Grand Total</td><td>৳ {{ $money($grandTotal) }}</td></tr>
                        <tr><td>Paid</td><td>{{ $money($purchase->paid) }}</td></tr>
                        <tr class="mpi-strong"><td>Due</td><td style="{{ $purchase->due > 0 ? 'color:#d9534f;' : '' }}">{{ $money($purchase->due) }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @can('medicine-purchase-create')
        @if ($purchase->due > 0)
            <div class="modal fade" id="mpiPaymentModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <form class="modal-content" method="POST" action="{{ route('admin.purchase.payment') }}" id="mpiPaymentForm">
                        @csrf
                        <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                        <input type="hidden" name="supplier_id" value="{{ $purchase->supplier_id }}">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title"><i class="fa fa-money"></i> Add Payment — {{ $purchase->invoice_no }}</h4>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted">Due amount: <strong style="color:#d9534f;">৳ {{ $money($purchase->due) }}</strong></p>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="mpi_amount">Amount *</label>
                                        <input type="number" name="amount" id="mpi_amount" class="form-control" min="1" step="0.01"
                                            max="{{ $purchase->due }}" value="{{ $purchase->due }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="mpi_date">Date *</label>
                                        <input type="date" name="date" id="mpi_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="mpi_paid_by">Paying by *</label>
                                        <select name="paid_by" id="mpi_paid_by" class="form-control">
                                            <option value="cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Bkash">bKash</option>
                                            <option value="Nagad">Nagad</option>
                                            <option value="Rocket">Rocket</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6" id="mpi_ref_wrap" style="display:none;">
                                    <div class="form-group">
                                        <label for="mpi_ref" id="mpi_ref_label">Transaction ID</label>
                                        <input type="text" id="mpi_ref" class="form-control" maxlength="191">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="mpi_note">Note</label>
                                        <textarea name="note" id="mpi_note" rows="2" class="form-control skip"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="mpi_pay_submit"><i class="fa fa-check"></i> Save Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endcan
@endsection

@push('scripts')
    <script>
        (function ($) {
            $('#mpi_paid_by').on('change', function () {
                var method = $(this).val();
                var isCheque = method === 'Cheque';
                $('#mpi_ref_wrap').toggle(method !== 'cash');
                $('#mpi_ref_label').text(isCheque ? 'Cheque No' : 'Transaction ID');
                $('#mpi_ref').attr('name', isCheque ? 'cheque_no' : 'mobile_banking');
            });
            $('#mpiPaymentForm').on('submit', function () {
                $('#mpi_pay_submit').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving…');
            });
        })(jQuery);
    </script>
@endpush

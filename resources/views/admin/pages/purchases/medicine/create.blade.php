@extends('admin.layouts.master')
@section('title', isset($purchase) ? 'Edit Medicine Purchase' : 'Medicine Purchase')

@php
    $isEdit = isset($purchase);
    $h = fn (string $key, $default = null) => $header[$key] ?? $default;
    $mpoType = $h('mpo_discount_type', 'percent') === 'flat' ? 'flat' : 'percent';
    $gateway = $h('payment_gateway');
@endphp

@push('styles')
    <style>
        .mp, .ui-autocomplete.mp-ac { --mp-border: #e3e7eb; --mp-muted: #7b8a97; --mp-soft: #f7f9fb; --mp-accent: #2f80c0; --mp-good: #27ae60; --mp-bad: #d9534f; --mp-warn: #e8a33d; }
        .mp .mp-card { background: #fff; border: 1px solid var(--mp-border); border-radius: 4px; margin-bottom: 16px; }
        .mp .mp-card-head { padding: 10px 15px; border-bottom: 1px solid var(--mp-border); background: var(--mp-soft); font-weight: 600; color: #34495e; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .mp .mp-card-head .fa { color: var(--mp-accent); margin-right: 6px; }
        .mp .mp-card-body { padding: 15px 15px 5px; }
        .mp .mp-card-body.mp-flush { padding: 0; }
        .mp label { font-weight: 600; color: #4a5866; font-size: 12px; }
        .mp .mp-req { color: var(--mp-bad); }

        .mp .mp-draft { font-size: 12px; font-weight: 500; color: var(--mp-muted); }
        .mp .mp-draft.is-saving { color: var(--mp-accent); }
        .mp .mp-draft.is-error { color: var(--mp-bad); }

        .mp .mp-supplier-group { display: flex; width: 100%; min-width: 0; }
        .mp .mp-supplier-group #supplier_section, .mp .mp-supplier-group #replace_supplier_section { flex: 1 1 0; min-width: 0; }
        .mp .mp-supplier-group #supplier_section:empty, .mp .mp-supplier-group #replace_supplier_section:empty { display: none; }
        .mp .mp-supplier-group .select2-container { width: 100% !important; min-width: 0; }
        .mp .mp-supplier-group .select2-chosen, .mp .mp-supplier-group .select2-selection__rendered { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .mp .mp-supplier-group .input-group-addon { display: flex; align-items: center; flex: 0 0 auto; width: auto; }

        /* Search */
        .mp .mp-search { position: relative; }
        .mp .mp-search .form-control { height: 46px; font-size: 16px; padding-left: 46px; border-radius: 4px; border: 2px solid #cfd8e0; box-shadow: none; }
        .mp .mp-search .form-control:focus { border-color: var(--mp-accent); }
        .mp .mp-search .mp-search-icon { position: absolute; left: 16px; top: 13px; font-size: 18px; color: var(--mp-muted); }
        .mp .mp-search.is-loading .mp-search-icon:before { content: "\f110"; }
        .mp .mp-search.is-loading .mp-search-icon { animation: mp-spin 1s linear infinite; }
        .mp .mp-search-hint { position: absolute; right: 14px; top: 14px; font-size: 11px; color: var(--mp-muted); }
        .mp .mp-search-hint kbd { background: #eef1f4; color: #4a5866; box-shadow: none; }
        @keyframes mp-spin { to { transform: rotate(360deg); } }

        .ui-autocomplete.mp-ac { max-height: 360px; overflow-y: auto; overflow-x: hidden; padding: 4px 0; border-radius: 4px; box-shadow: 0 6px 18px rgba(0,0,0,.12); z-index: 1050 !important; }
        .ui-autocomplete.mp-ac .ui-menu-item, .ui-autocomplete.mp-ac .ui-menu-item.ui-state-focus, .ui-autocomplete.mp-ac .ui-menu-item.ui-state-active { list-style: none; margin: 0; padding: 0; border: 0; border-bottom: 1px solid #f1f3f5; background: #fff; color: #000; font-weight: 400; }
        .ui-autocomplete.mp-ac .mp-ac-item { padding: 8px 12px; display: flex; justify-content: space-between; gap: 12px; cursor: pointer; color: #000; }
        .ui-autocomplete.mp-ac .ui-state-focus .mp-ac-item, .ui-autocomplete.mp-ac .ui-state-active .mp-ac-item { background: #eaf3fb; color: #000; }
        .ui-autocomplete.mp-ac .mp-ac-name { font-weight: 600; color: #000; }
        .ui-autocomplete.mp-ac .mp-ac-meta { font-size: 12px; color: #000; font-weight: 400; }
        .ui-autocomplete.mp-ac .mp-ac-side { text-align: right; font-size: 12px; color: #000; font-weight: 400; white-space: nowrap; }
        .ui-autocomplete.mp-ac .mp-ac-empty { padding: 10px 12px; color: #000; font-weight: 400; }

        /* Bulk apply */
        .mp .mp-bulk { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; padding: 12px 15px; background: #f3f8fc; border-bottom: 1px solid var(--mp-border); }
        .mp .mp-bulk .mp-bulk-title { font-weight: 600; color: var(--mp-accent); align-self: center; margin-right: 4px; }
        .mp .mp-bulk .mp-bulk-field label { display: block; margin-bottom: 3px; font-size: 11px; text-transform: uppercase; letter-spacing: .3px; }
        .mp .mp-bulk .mp-bulk-field .form-control { width: 110px; }
        .mp .mp-bulk .mp-bulk-field select.form-control { width: 130px; }
        .mp .mp-bulk .mp-bulk-note { flex-basis: 100%; font-size: 11px; color: var(--mp-muted); margin-top: -4px; }
        .mp .mp-bulk .mp-bulk-done { font-size: 12px; color: var(--mp-good); align-self: center; display: none; }

        /* Items table */
        .mp .mp-table-wrap { overflow-x: auto; }
        .mp .mp-items { margin: 0; min-width: 1625px; }
        .mp .mp-items > thead > tr > th { background: #34495e; color: #fff; font-size: 11px; text-transform: uppercase; letter-spacing: .3px; font-weight: 600; vertical-align: middle; border-color: #2c3e50; white-space: nowrap; padding: 8px 6px; }
        .mp .mp-items > thead > tr > th small { display: block; font-size: 10px; text-transform: none; opacity: .75; font-weight: 400; }
        .mp .mp-items > tbody > tr > td { vertical-align: middle; padding: 6px; }
        .mp .mp-items > tbody > tr.mp-flash > td { animation: mp-flash 1.2s ease; }
        @keyframes mp-flash { 0% { background: #fff3c4; } 100% { background: transparent; } }
        .mp .mp-items .form-control { height: 30px; padding: 4px 6px; font-size: 13px; }
        .mp .mp-items input[type=number] { text-align: right; -moz-appearance: textfield; }
        .mp .mp-items input[type=number]::-webkit-outer-spin-button, .mp .mp-items input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        .mp .mp-items .has-error .form-control { border-color: var(--mp-bad); background: #fdf3f3; }
        .mp .mp-items .has-warning .form-control { border-color: var(--mp-warn); background: #fffaf0; }
        .mp .mp-sl { width: 36px; text-align: center; color: var(--mp-muted); }
        .mp .mp-medicine-cell { cursor: pointer; }
        .mp .mp-med-name { font-weight: 600; color: #2c3e50; line-height: 1.3; }
        .mp .mp-med-meta { font-size: 11px; color: var(--mp-muted); margin-top: 2px; }
        .mp .mp-amount { text-align: right; white-space: nowrap; min-width: 120px; }
        .mp .mp-amount strong { font-size: 14px; color: #2c3e50; }
        .mp .mp-amount-meta { font-size: 10px; color: var(--mp-muted); }
        .mp .mp-unit { display: block; margin-top: 2px; font-size: 10px; line-height: 1.2; color: var(--mp-muted); text-align: right; white-space: nowrap; }
        .mp .mp-remove { color: #b0bac3; padding: 2px 6px; }
        .mp .mp-remove:hover { color: var(--mp-bad); }
        .mp .mp-empty td { text-align: center; padding: 40px 10px !important; color: var(--mp-muted); }
        .mp .mp-empty .fa { font-size: 34px; color: #cdd6de; display: block; margin-bottom: 8px; }

        /* Switch */
        .mp .mp-switch { position: relative; display: inline-block; width: 36px; height: 20px; margin: 0; vertical-align: middle; }
        .mp .mp-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
        .mp .mp-switch span { position: absolute; inset: 0; background: #ccd5dd; border-radius: 20px; transition: .2s; cursor: pointer; }
        .mp .mp-switch span:before { content: ""; position: absolute; width: 14px; height: 14px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; box-shadow: 0 1px 2px rgba(0,0,0,.2); }
        .mp .mp-switch input:checked + span { background: var(--mp-good); }
        .mp .mp-switch input:checked + span:before { transform: translateX(16px); }
        .mp .mp-switch input:focus + span { box-shadow: 0 0 0 3px rgba(47,128,192,.25); }

        /* Summary */
        .mp .mp-summary { width: 100%; }
        .mp .mp-summary td { padding: 7px 15px; border-bottom: 1px dashed #edf0f3; font-size: 13px; }
        .mp .mp-summary td:last-child { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .mp .mp-summary .mp-minus td:last-child { color: var(--mp-bad); }
        .mp .mp-summary .mp-plus td:last-child { color: var(--mp-good); }
        .mp .mp-summary .mp-sub td { font-weight: 700; background: var(--mp-soft); border-bottom: 1px solid var(--mp-border); }
        .mp .mp-summary .mp-grand td { font-size: 18px; font-weight: 700; color: #fff; background: #34495e; border: 0; }
        .mp .mp-summary .mp-due td { font-weight: 700; }
        .mp .mp-mpo { display: flex; align-items: center; gap: 8px; }
        .mp .mp-seg { display: inline-flex; border: 1px solid #cfd8e0; border-radius: 3px; overflow: hidden; }
        .mp .mp-seg input { display: none; }
        .mp .mp-seg label { margin: 0; padding: 4px 10px; font-size: 12px; cursor: pointer; background: #fff; color: #4a5866; }
        .mp .mp-seg input:checked + label { background: var(--mp-accent); color: #fff; }
        .mp .mp-mpo .form-control { width: 100px; height: 28px; padding: 3px 6px; text-align: right; }
        .mp .has-error .form-control { border-color: var(--mp-bad); }

        /* Sticky action bar */
        .mp .mp-actionbar { position: sticky; bottom: 0; z-index: 20; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 10px 15px; margin: 5px -15px -15px; background: #fff; border-top: 1px solid var(--mp-border); box-shadow: 0 -4px 12px rgba(0,0,0,.05); }
        .mp .mp-actionbar .mp-stat { display: inline-block; margin-right: 22px; font-size: 12px; color: var(--mp-muted); }
        .mp .mp-actionbar .mp-stat b { display: block; font-size: 16px; color: #2c3e50; }
        .mp .mp-actionbar .mp-stat.mp-stat-grand b { font-size: 20px; color: var(--mp-accent); }
        .mp .mp-actionbar .btn { min-width: 120px; }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                @can('medicine-purchase-list')
                    <li><a href="{{ route('admin.medicine-purchase.index') }}">Medicine Purchases</a></li>
                @endcan
                <li class="active">{{ $isEdit ? 'Edit ' . $purchase->invoice_no : 'New Medicine Purchase' }}</li>
            </ul>
        </div>
    </div>

    <div class="box mp">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-medkit"></i>{{ $isEdit ? 'Edit Medicine Purchase' : 'Medicine Purchase' }}</h2>
            <div class="box-icon" style="padding: 10px 15px;">
                <span class="mp-draft" id="mpDraftStatus">
                    @if ($draftSavedAt)
                        <i class="fa fa-cloud"></i> Draft restored &middot; saved {{ \Carbon\Carbon::parse($draftSavedAt)->format('d M, h:i A') }}
                    @endif
                </span>
            </div>
        </div>

        <div class="box-content">
            <p class="introtext">Search and add medicines, then enter box, strip or quantity, free quantity, TP, discounts and VAT
                for each line. Quantity and free quantity are in the medicine's base unit; entering boxes fills the
                quantity using packs per box × units per pack. Strip quantity and strip TP use units per pack; box TP uses units per box. Fields marked with <span class="mp-req">*</span> are required.
                @unless ($isEdit)
                    Your work is saved as a draft automatically.
                @endunless
            </p>

            @include('admin.alert_message')
            <div class="alert alert-danger" id="mpClientErrors" style="display:none;"></div>

            <form id="medicinePurchaseForm" action="{{ $isEdit ? route('admin.medicine-purchase.update', $purchase->id) : route('admin.medicine-purchase.store') }}" method="POST" novalidate autocomplete="off">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                {{-- Invoice information --}}
                <div class="mp-card">
                    <div class="mp-card-head"><span><i class="fa fa-file-text-o"></i>Invoice Information</span></div>
                    <div class="mp-card-body">
                        <div class="row">
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="purchase_date">Date <span class="mp-req">*</span></label>
                                    <input type="date" name="purchase_date" id="purchase_date" class="form-control js-header"
                                        value="{{ $h('purchase_date', date('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="reference_no">Invoice / Reference No</label>
                                    <input type="text" name="reference_no" id="reference_no" class="form-control js-header"
                                        value="{{ $h('reference_no') }}" maxlength="191" placeholder="e.g. INV-2045">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label for="warehouse_id">Warehouse <span class="mp-req">*</span></label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control js-header" required>
                                        @foreach ($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}" @selected((int) $h('warehouse_id', 2) === $warehouse->id)>
                                                {{ $warehouse->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="supplier_id">Supplier / Company <span class="mp-req">*</span></label>
                                    <div class="input-group mp-supplier-group">
                                        <span id="replace_supplier_section"></span>
                                        <span id="supplier_section">
                                            <select name="supplier_id" id="supplier_id" class="form-control js-header" required>
                                                <option value="">Select supplier</option>
                                                @foreach ($suppliers as $supplier)
                                                    <option value="{{ $supplier->id }}" @selected((int) $h('supplier_id') === $supplier->id)>
                                                        {{ $supplier->name }}{{ $supplier->company ? ' — ' . $supplier->company : '' }}{{ $supplier->phone ? ' (' . $supplier->phone . ')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </span>
                                        <input type="hidden" id="getSupplierId" value="{{ $h('supplier_id') }}">
                                        <div class="input-group-addon no-print" style="padding: 2px 8px; border-left: 0;">
                                            <a href="#addSupllierModalForm" data-toggle="modal" title="Add supplier" aria-label="Add supplier">
                                                <i class="fa fa-plus-circle" style="font-size: 1.2em;"></i>
                                            </a>
                                        </div>
                                        <div class="input-group-addon no-print" style="padding: 2px 8px; border-left: 0;">
                                            <a href="javascript:void(0)" id="edit-supplier-btn" class="external" data-toggle="modal" data-target="#modalSupplierEdit" tabindex="-1">
                                                <i class="fa fa-pencil" id="addIcon" style="font-size: 1.2em;"></i>
                                            </a>
                                        </div>
                                        <div class="input-group-addon no-print" style="padding: 2px 7px; border-left: 0;">
                                            <a href="javascript:void(0)" id="view-supplier-btn" class="external" data-toggle="modal" data-target="#supplierModalView" tabindex="-1">
                                                <i class="fa fa-eye" id="addIcon" style="font-size: 1.2em;"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group">
                                    <label>Biller</label>
                                    <input type="text" class="form-control" value="{{ $biller->name }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Search --}}
                <div class="mp-search" id="mpSearchWrap" style="margin-bottom: 16px;">
                    <i class="fa fa-search mp-search-icon"></i>
                    <input type="text" id="mp_search" class="form-control"
                        placeholder="Search medicine by name, SKU or generic and press Enter to add">
                    <span class="mp-search-hint hidden-xs"><kbd>F2</kbd> to focus</span>
                </div>

                {{-- Items --}}
                <div class="mp-card">
                    <div class="mp-card-head">
                        <span><i class="fa fa-list-ul"></i>Medicine Items <span class="badge" id="mpItemCount">0</span></span>
                    </div>

                    <div class="mp-bulk">
                        <span class="mp-bulk-title"><i class="fa fa-magic"></i> Bulk apply</span>
                        <div class="mp-bulk-field">
                            <label for="bulk_vat_percent">VAT %</label>
                            <input type="number" id="bulk_vat_percent" class="form-control input-sm js-header" min="0" max="100" step="0.01"
                                value="{{ $h('bulk_vat_percent') }}" placeholder="e.g. 17.4">
                        </div>
                        <div class="mp-bulk-field">
                            <label for="bulk_f_discount_percent">F.Disc %</label>
                            <input type="number" id="bulk_f_discount_percent" class="form-control input-sm js-header" min="0" max="100" step="0.01"
                                value="{{ $h('bulk_f_discount_percent') }}" placeholder="e.g. 5">
                        </div>
                        <div class="mp-bulk-field">
                            <label for="bulk_vat_on_free">VAT on free qty</label>
                            <select id="bulk_vat_on_free" class="form-control input-sm js-header">
                                <option value="">Keep as is</option>
                                <option value="1" @selected($h('bulk_vat_on_free') === '1')>Yes</option>
                                <option value="0" @selected($h('bulk_vat_on_free') === '0')>No</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" id="mpBulkApply">
                            <i class="fa fa-check"></i> Apply to all items
                        </button>
                        <span class="mp-bulk-done" id="mpBulkDone"></span>
                        <div class="mp-bulk-note">Blank fields are left unchanged, and the fields clear after applying. Values entered here also prefill medicines you add next.</div>
                    </div>

                    <div class="mp-card-body mp-flush mp-table-wrap">
                        <table class="table table-bordered table-condensed mp-items" id="mpItems">
                            <thead>
                                <tr>
                                    <th class="mp-sl">#</th>
                                    <th style="min-width: 230px;">Medicine</th>
                                    <th style="width: 110px;">Batch No</th>
                                    <th style="width: 140px;">Expiry</th>
                                    <th style="width: 95px;" class="text-right">Box<small>fills qty</small></th>
                                    <th style="width: 95px;" class="text-right">Strip<small>fills qty</small></th>
                                    <th style="width: 85px;" class="text-right">Qty <span class="mp-req">*</span><small>base unit</small></th>
                                    <th style="width: 85px;" class="text-right">Free Qty<small>base unit</small></th>
                                    <th style="width: 95px;" class="text-right">Box TP<small>per box (৳)</small></th>
                                    <th style="width: 95px;" class="text-right">Strip TP<small>per strip (৳)</small></th>
                                    <th style="width: 95px;" class="text-right">TP <span class="mp-req">*</span><small>per base unit (৳)</small></th>
                                    <th style="width: 90px;" class="text-right">R.Disc<small>flat (৳)</small></th>
                                    <th style="width: 80px;" class="text-right">F.Disc<small>% of TP</small></th>
                                    <th style="width: 80px;" class="text-right">VAT<small>% of TP</small></th>
                                    <th style="width: 75px;" class="text-center">VAT on<small>free qty</small></th>
                                    <th class="text-right">Amount<small>(৳)</small></th>
                                    <th style="width: 36px;"></th>
                                </tr>
                            </thead>
                            <tbody id="mpItemsBody">
                                <tr class="mp-empty">
                                    <td colspan="17"><i class="fa fa-medkit"></i>No medicine added yet. Use the search box above to add items.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    {{-- Payment & notes --}}
                    <div class="col-md-7">
                        <div class="mp-card">
                            <div class="mp-card-head"><span><i class="fa fa-credit-card"></i>Payment &amp; Notes</span></div>
                            <div class="mp-card-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="status">Purchase Status <span class="mp-req">*</span></label>
                                            <select name="status" id="status" class="form-control js-header">
                                                <option value="3" @selected((string) $h('status', '3') === '3')>Completed</option>
                                                <option value="1" @selected((string) $h('status') === '1')>Pending</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="paid">Paid Amount (৳)</label>
                                            <input type="number" name="paid" id="paid" class="form-control js-header" min="0" step="0.01"
                                                value="{{ $h('paid', 0) }}">
                                            <span class="help-block" id="paidHelp" style="display:none; margin-bottom:0;"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="due_date">Due Date</label>
                                            <input type="date" name="due_date" id="due_date" class="form-control js-header" value="{{ $h('due_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="payment_gateway">Payment Method <span class="mp-req" id="gatewayReq" style="display:none;">*</span></label>
                                            <select name="payment_gateway" id="payment_gateway" class="form-control js-header">
                                                <option value="">Select method</option>
                                                @foreach (['cash' => 'Cash', 'check' => 'Cheque', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket'] as $value => $label)
                                                    <option value="{{ $value }}" @selected($gateway === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4" id="transactionWrap" style="{{ $gateway && $gateway !== 'cash' ? '' : 'display:none;' }}">
                                        <div class="form-group">
                                            <label for="transaction_id" id="transactionLabel">{{ $gateway === 'check' ? 'Cheque No' : 'Transaction ID' }}</label>
                                            <input type="text" name="transaction_id" id="transaction_id" class="form-control js-header" maxlength="191"
                                                value="{{ $h('transaction_id') }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="payment_term">Payment Term</label>
                                            <input type="text" name="payment_term" id="payment_term" class="form-control js-header" maxlength="191"
                                                value="{{ $h('payment_term') }}" placeholder="e.g. 30 days credit">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="note">Purchase Note</label>
                                            <textarea name="note" id="note" rows="3" maxlength="255" class="form-control js-header skip"
                                                placeholder="Anything worth remembering about this invoice">{{ html_to_plain_text($h('note')) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Summary --}}
                    <div class="col-md-5">
                        <div class="mp-card">
                            <div class="mp-card-head"><span><i class="fa fa-calculator"></i>Invoice Summary</span></div>
                            <div class="mp-card-body mp-flush">
                                <table class="mp-summary">
                                    <tr>
                                        <td>Quantity <small class="text-muted">(paid + free)</small></td>
                                        <td><span id="sumQty">0</span> + <span id="sumFree">0</span> = <b id="sumReceived">0</b></td>
                                    </tr>
                                    <tr><td>Total TP</td><td id="sumTp">0.00</td></tr>
                                    <tr class="mp-minus"><td>R.Disc</td><td id="sumRDisc">0.00</td></tr>
                                    <tr class="mp-minus"><td>F.Disc</td><td id="sumFDisc">0.00</td></tr>
                                    <tr class="mp-plus"><td>VAT</td><td id="sumVat">0.00</td></tr>
                                    <tr class="mp-sub"><td>Sub Total</td><td id="sumSubTotal">0.00</td></tr>
                                    <tr class="mp-minus">
                                        <td>
                                            <div class="mp-mpo" id="mpoWrap">
                                                <span>MPO Discount</span>
                                                <span class="mp-seg">
                                                    <input type="radio" name="mpo_discount_type" id="mpo_percent" value="percent" class="js-header skip" @checked($mpoType === 'percent')>
                                                    <label for="mpo_percent">%</label>
                                                    <input type="radio" name="mpo_discount_type" id="mpo_flat" value="flat" class="js-header skip" @checked($mpoType === 'flat')>
                                                    <label for="mpo_flat">৳</label>
                                                </span>
                                                <input type="number" name="mpo_discount_value" id="mpo_discount_value" class="form-control js-header"
                                                    min="0" step="0.01" value="{{ $h('mpo_discount_value', 0) }}">
                                            </div>
                                            <small class="text-muted">Taken from net TP (after item discounts, before VAT)</small>
                                        </td>
                                        <td id="sumMpo">0.00</td>
                                    </tr>
                                    <tr class="mp-grand"><td>Grand Total</td><td>৳ <span id="sumGrand">0.00</span></td></tr>
                                    <tr><td>Paid</td><td id="sumPaid">0.00</td></tr>
                                    <tr class="mp-due">
                                        <td>Due <span class="label label-danger" id="sumPaymentStatus">Due</span></td>
                                        <td id="sumDue">0.00</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mp-actionbar">
                    <div>
                        <span class="mp-stat">Items<b id="barItems">0</b></span>
                        <span class="mp-stat">Total Qty<b id="barQty">0</b></span>
                        <span class="mp-stat mp-stat-grand">Grand Total<b>৳ <span id="barGrand">0.00</span></b></span>
                    </div>
                    <div>
                        @if ($isEdit)
                            <a href="{{ route('admin.medicine-purchase.show', $purchase->id) }}" class="btn btn-default">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                        @else
                            <button type="submit" form="mpResetForm" class="btn btn-default" id="mpReset">
                                <i class="fa fa-refresh"></i> Reset
                            </button>
                        @endif
                        <button type="submit" class="btn btn-primary" id="mpSubmit">
                            <i class="fa fa-check-circle"></i> {{ $isEdit ? 'Update Purchase' : 'Save Purchase' }}
                        </button>
                    </div>
                </div>
            </form>

            <form id="mpResetForm" action="{{ route('admin.medicine-purchase.draft.clear') }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="mpSupplierAddTitle">
        <div class="modal-dialog modal-lg" role="document">
            <form id="mpSupplierCreateForm" class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                    <h4 class="modal-title" id="mpSupplierAddTitle">Add Supplier</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        @foreach (['company' => 'Company', 'name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'address' => 'Address', 'vat' => 'VAT Number', 'gst' => 'GST Number', 'city' => 'City', 'state' => 'State', 'postal' => 'Postal Code', 'country' => 'Country'] as $field => $label)
                            <div class="col-sm-6 form-group">
                                <label for="mp_supplier_{{ $field }}">{{ $label }}{{ in_array($field, ['name', 'email', 'phone', 'address']) ? ' *' : '' }}</label>
                                <input type="{{ $field === 'email' ? 'email' : 'text' }}" name="{{ $field }}" id="mp_supplier_{{ $field }}"
                                    class="form-control" @required(in_array($field, ['name', 'email', 'phone', 'address']))>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="mpSaveSupplier">Add Supplier</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Start Supplier Edit Modal --}}
    <div class="modal fade" id="modalSupplierEdit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title font-weight-bold">Update Supplier Information</h4>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                    <div id="UpdateSupplierFormModal"></div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-primary" onclick="updateSupplier()">Update</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End Supplier Edit Modal --}}

    {{-- Start Supplier Show Modal --}}
    <div class="modal fade" id="supplierModalView" tabindex="-1" role="dialog" aria-labelledby="supplierModalViewLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title font-weight-bold">Supplier Details</h4>
                </div>
                <div class="modal-body">
                    <span id="supplier_details_content"></span>
                </div>
            </div>
        </div>
    </div>
    {{-- End Supplier Show Modal --}}

    @include('admin.pages.product.product_details_modal')
@endsection

@push('scripts')
    <script>
        (function ($) {
            'use strict';

            var config = {
                searchUrl: @json(route('admin.medicine-purchase.medicines.search')),
                draftUrl: @json(route('admin.medicine-purchase.draft.save')),
                csrf: $('meta[name="_token"]').attr('content'),
                isEdit: @json($isEdit),
                rows: @json($rows),
                errors: @json($errors->getMessages())
            };

            var $form = $('#medicinePurchaseForm');
            var $body = $('#mpItemsBody');
            var rows = [];
            var latestTotals = null;

            // ---- Number helpers (mirror App\Services\MedicinePurchase\MedicinePurchaseCalculator) ----
            function num(v) { var n = parseFloat(v); return isFinite(n) ? n : 0; }
            function int(v) { var n = parseInt(v, 10); return isFinite(n) ? n : 0; }
            function round2(v) { return Math.round((v + Number.EPSILON) * 100) / 100; }
            function round6(v) { return Math.round((v + Number.EPSILON) * 1000000) / 1000000; }
            function fixed2(v) { return round2(Math.max(0, num(v))).toFixed(2); }
            function pct(v) { return round2(Math.min(100, Math.max(0, num(v)))); }
            function money(v) { return num(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
            function blank(v) { return v === undefined || v === null || v === ''; }

            // Box, strip and their TP values are entry aids: quantity and TP (in the base unit) are what get saved.
            function boxToQty(box, size) { return blank(box) ? '' : Math.max(0, Math.round(num(box) * size)); }
            function qtyToBox(qty, size) { return blank(qty) || !size ? '' : parseFloat((Math.max(0, num(qty)) / size).toFixed(3)); }
            function boxTpToTp(boxTp, size) { return blank(boxTp) || !size ? '' : round6(Math.max(0, num(boxTp)) / size); }
            function tpToBoxTp(tp, size) { return blank(tp) || !size ? '' : fixed2(num(tp) * size); }
            function effectiveStripSize(medicine) {
                var unit = String(medicine.unit || '').trim().toLowerCase();
                var size = num(medicine.pack_size);
                return unit === 'strip' || unit === 'strips' || size <= 1 ? 0 : size;
            }
            function productBoxSize(medicine) {
                return num(medicine.box_size) * (effectiveStripSize(medicine) || 1);
            }
            function effectiveBoxSize(r) {
                if (r.medicine && r.medicine.box_size) return productBoxSize(r.medicine);
                var b = num(r.box), q = num(r.quantity);
                return b > 0 && q >= b ? Math.max(1, Math.round(q / b)) : 0;
            }

            function calcLine(r) {
                var qty = Math.max(0, int(r.quantity));
                var free = Math.max(0, int(r.free_qty));
                var tp = Math.max(0, num(r.tp));
                var fPct = pct(r.f_discount_percent);
                var vatPct = pct(r.vat_percent);

                var tpAmount = round2(tp * qty);
                var fDisc = round2(tpAmount * fPct / 100);
                var rDiscRaw = round2(Math.max(0, num(r.r_discount)));
                var rDiscCap = round2(tpAmount - fDisc);
                var rDisc = Math.min(rDiscRaw, rDiscCap);
                var vat = round2(tp * (qty + (r.vat_on_free ? free : 0)) * vatPct / 100);

                return {
                    qty: qty, free: free, tpAmount: tpAmount, fDisc: fDisc, rDisc: rDisc, vat: vat,
                    amount: round2(tpAmount - rDisc - fDisc + vat),
                    rDiscExceeded: rDiscRaw > rDiscCap + 0.001
                };
            }

            function calcTotals() {
                var t = { items: rows.length, qty: 0, free: 0, tp: 0, rDisc: 0, fDisc: 0, vat: 0, sub: 0 };
                rows.forEach(function (r) {
                    var l = calcLine(r);
                    t.qty += l.qty; t.free += l.free; t.tp += l.tpAmount;
                    t.rDisc += l.rDisc; t.fDisc += l.fDisc; t.vat += l.vat; t.sub += l.amount;
                });
                ['tp', 'rDisc', 'fDisc', 'vat', 'sub'].forEach(function (k) { t[k] = round2(t[k]); });

                var base = round2(t.tp - t.rDisc - t.fDisc);
                var type = $('input[name="mpo_discount_type"]:checked').val() === 'flat' ? 'flat' : 'percent';
                var value = Math.max(0, num($('#mpo_discount_value').val()));
                var mpo = type === 'percent' ? round2(base * pct(value) / 100) : round2(value);
                t.mpoBase = base;
                t.mpoExceeded = type === 'flat' && value > base + 0.001;
                t.mpo = Math.min(mpo, Math.max(0, base));
                t.grand = Math.round(t.sub - t.mpo);
                return t;
            }

            // ---- Rendering ----
            function metaLine(m) {
                // Packaging format (pack label) leads; SKU, generic, form and brand follow.
                return [m.pack, m.sku, [m.generic, m.strength].filter(Boolean).join(' '), m.form, m.brand]
                    .filter(Boolean).join(' · ');
            }

            function cell(field, attrs, withCaption) {
                return '<td class="mp-f-' + field + '"><input class="form-control" data-field="' + field + '" ' + attrs + '>' +
                    (withCaption ? '<span class="mp-unit"></span>' : '') + '</td>';
            }

            function buildRow(r) {
                var id = r.product_id;
                var name = function (f) { return 'name="items[' + id + '][' + f + ']"'; };
                var $tr = $(
                    '<tr data-id="' + id + '">' +
                        '<td class="mp-sl"></td>' +
                        '<td class="mp-medicine-cell" title="View product details"><input type="hidden" ' + name('product_id') + ' value="' + id + '">' +
                            '<button type="button" class="btn btn-link mp-med-name" style="padding:0;text-align:left;white-space:normal;" title="View product details"></button><div class="mp-med-meta"></div></td>' +
                        cell('batch_no', 'type="text" maxlength="100" placeholder="Batch" ' + name('batch_no')) +
                        cell('exp_date', 'type="date" ' + name('exp_date')) +
                        cell('box', 'type="number" min="0" step="any" placeholder="0" ' + name('box'), true) +
                        cell('strip', 'type="number" min="0" step="any" placeholder="0"', true) +
                        cell('quantity', 'type="number" min="1" step="1" ' + name('quantity'), true) +
                        cell('free_qty', 'type="number" min="0" step="1" placeholder="0" ' + name('free_qty'), true) +
                        cell('box_tp', 'type="number" min="0" step="0.01" placeholder="0.00"') +
                        cell('strip_tp', 'type="number" min="0" step="0.01" placeholder="0.00"') +
                        cell('tp', 'type="number" min="0" step="any" placeholder="0.00" ' + name('tp')) +
                        cell('r_discount', 'type="number" min="0" step="0.01" placeholder="0.00" ' + name('r_discount')) +
                        cell('f_discount_percent', 'type="number" min="0" max="100" step="0.01" placeholder="0" ' + name('f_discount_percent')) +
                        cell('vat_percent', 'type="number" min="0" max="100" step="0.01" placeholder="0" ' + name('vat_percent')) +
                        '<td class="text-center mp-f-vat_on_free">' +
                            '<input type="hidden" ' + name('vat_on_free') + ' value="0">' +
                            '<label class="mp-switch" title="Charge VAT on free quantity">' +
                                '<input type="checkbox" value="1" class="skip" data-field="vat_on_free" ' + name('vat_on_free') + '><span></span>' +
                            '</label>' +
                        '</td>' +
                        '<td class="mp-amount"><strong class="js-amount">0.00</strong><div class="mp-amount-meta js-amount-meta"></div></td>' +
                        '<td class="text-center"><button type="button" class="btn btn-link mp-remove" title="Remove item" tabindex="-1"><i class="fa fa-trash-o fa-lg"></i></button></td>' +
                    '</tr>'
                );

                $tr.find('.mp-med-name').text(r.medicine.name);
                $tr.find('.mp-med-meta').text(metaLine(r.medicine));
                $tr.find('[data-field]').each(function () {
                    var field = $(this).data('field');
                    if (this.type === 'checkbox') {
                        this.checked = !!r[field];
                    } else {
                        $(this).val(blank(r[field]) ? '' : r[field]);
                    }
                });

                var m = r.medicine;
                $tr.find('.mp-f-quantity .mp-unit, .mp-f-free_qty .mp-unit').text(m.unit ? '(' + m.unit + ')' : '');
                syncPackaging($tr, r);
                return $tr;
            }

            $body.on('click', '.mp-medicine-cell', function () {
                productDetails($(this).closest('tr').data('id'));
            });

            // Box comes first when the medicine has a box size, otherwise quantity.
            function focusEntry($tr) {
                $tr.find('[data-field="box"]:not(:disabled), [data-field="quantity"]').first().focus().select();
            }

            function syncPackaging($tr, r, editingField) {
                var packSize = effectiveStripSize(r.medicine);
                var boxSize = effectiveBoxSize(r);
                var keepFields = [].concat(editingField || []);
                function fill(field, value) {
                    if (keepFields.indexOf(field) === -1) $tr.find('[data-field="' + field + '"]').val(value);
                }
                if (r.medicine.box_size) {
                    r.box = qtyToBox(r.quantity, boxSize);
                    fill('box', r.box);
                }
                fill('strip', qtyToBox(r.quantity, packSize));
                if (boxSize) fill('box_tp', tpToBoxTp(r.tp, boxSize));
                fill('strip_tp', tpToBoxTp(r.tp, packSize));
                $tr.find('[data-field="strip"], [data-field="strip_tp"]').prop('disabled', !packSize);
                $tr.find('.mp-f-strip .mp-unit').text(packSize ? '1 strip = ' + packSize + ' ' + (r.medicine.unit || 'units') : 'Not applicable');
                $tr.find('.mp-f-box .mp-unit').text(boxSize
                    ? '1 box = ' + (packSize ? qtyToBox(boxSize, packSize) + ' strips' : boxSize + ' ' + (r.medicine.unit || 'units'))
                    : 'Enter box & qty');
            }

            function refreshRow(r, editingField) {
                var $tr = $body.find('tr[data-id="' + r.product_id + '"]');
                var l = calcLine(r);
                var meta = [];
                if (l.rDisc + l.fDisc > 0) meta.push('Disc −' + money(l.rDisc + l.fDisc));
                if (l.vat > 0) meta.push('VAT +' + money(l.vat));

                syncPackaging($tr, r, editingField);
                $tr.find('.js-amount').text(money(l.amount));
                $tr.find('.js-amount-meta').text(meta.join(' · '));
                $tr.find('.mp-f-r_discount').toggleClass('has-error', l.rDiscExceeded)
                    .attr('title', l.rDiscExceeded ? 'R.Disc cannot be more than the TP amount after F.Disc' : '');
                markExpiry($tr, r.exp_date);
            }

            function markExpiry($tr, date) {
                var $td = $tr.find('.mp-f-exp_date').removeClass('has-error has-warning').attr('title', '');
                if (!date) return;
                var days = (new Date(date) - new Date()) / 86400000;
                if (days < 0) {
                    $td.addClass('has-error').attr('title', 'Already expired');
                } else if (days < 180) {
                    $td.addClass('has-warning').attr('title', 'Expires within 6 months');
                }
            }

            function renumber() {
                $body.find('tr[data-id]').each(function (i) { $(this).find('.mp-sl').text(i + 1); });
                $body.find('.mp-empty').toggle(rows.length === 0);
            }

            function refreshTotals() {
                var t = latestTotals = calcTotals();
                var paid = Math.max(0, num($('#paid').val()));
                var due = round2(t.grand - paid);
                var paidTooMuch = paid > t.grand + 0.001;

                $('#mpItemCount, #barItems').text(t.items);
                $('#sumQty').text(t.qty);
                $('#sumFree').text(t.free);
                $('#sumReceived, #barQty').text(t.qty + t.free);
                $('#sumTp').text(money(t.tp));
                $('#sumRDisc').text('− ' + money(t.rDisc));
                $('#sumFDisc').text('− ' + money(t.fDisc));
                $('#sumVat').text('+ ' + money(t.vat));
                $('#sumSubTotal').text(money(t.sub));
                $('#sumMpo').text('− ' + money(t.mpo));
                $('#sumGrand, #barGrand').text(money(t.grand));
                $('#sumPaid').text(money(paid));
                $('#sumDue').text(money(Math.max(0, due)));

                $('#mpoWrap').toggleClass('has-error', t.mpoExceeded)
                    .attr('title', t.mpoExceeded ? 'MPO discount cannot be more than the net TP amount' : '');
                $('#paid').closest('.form-group').toggleClass('has-error', paidTooMuch);
                $('#paidHelp').text(paidTooMuch ? 'Paid amount cannot be more than the grand total.' : '').toggle(paidTooMuch);
                $('#gatewayReq').toggle(paid > 0);

                var status = due <= 0 && t.grand > 0 ? ['Paid', 'label-success']
                    : paid > 0 ? ['Partial', 'label-warning'] : ['Due', 'label-danger'];
                $('#sumPaymentStatus').text(status[0]).attr('class', 'label ' + status[1]);
            }

            function findRow(id) {
                for (var i = 0; i < rows.length; i++) {
                    if (+rows[i].product_id === +id) return rows[i];
                }
                return null;
            }

            function addMedicine(m) {
                var existing = findRow(m.id);
                if (existing) {
                    var $tr = $body.find('tr[data-id="' + m.id + '"]');
                    flash($tr);
                    focusEntry($tr);
                    return;
                }

                var bulkVat = $('#bulk_vat_percent').val();
                var bulkDisc = $('#bulk_f_discount_percent').val();
                var r = {
                    product_id: m.id,
                    medicine: m,
                    batch_no: '',
                    exp_date: '',
                    box: m.box_size ? qtyToBox(1, productBoxSize(m)) : '',
                    quantity: 1,
                    free_qty: '',
                    tp: blank(m.last_tp) ? '' : m.last_tp,
                    r_discount: '',
                    f_discount_percent: blank(bulkDisc) ? '' : bulkDisc,
                    vat_percent: !blank(bulkVat) ? bulkVat : (blank(m.last_vat_percent) ? '' : m.last_vat_percent),
                    vat_on_free: $('#bulk_vat_on_free').val() === '1'
                };
                rows.push(r);

                var $row = buildRow(r);
                $body.append($row);
                refreshRow(r);
                renumber();
                refreshTotals();
                scheduleDraft(true);

                flash($row);
                $row[0].scrollIntoView({ block: 'nearest' });
                focusEntry($row);
            }

            function flash($tr) {
                $tr.removeClass('mp-flash');
                setTimeout(function () { $tr.addClass('mp-flash'); }, 10);
            }

            // ---- Row events ----
            $body.on('input change', '[data-field]', function (e) {
                var $tr = $(this).closest('tr');
                var r = findRow($tr.data('id'));
                if (!r) return;
                var field = $(this).data('field');
                var keepFields = field;
                var fixedBoxSize = productBoxSize(r.medicine);
                var packSize = effectiveStripSize(r.medicine);
                if ((field === 'strip' || field === 'strip_tp') && !packSize) return;

                // Money inputs accept two decimals; settle them to two on commit.
                if (e.type === 'change' && !blank(this.value)) {
                    if (field === 'box_tp' || field === 'strip_tp' || field === 'tp' || field === 'r_discount') {
                        this.value = fixed2(this.value);
                    } else if (field === 'f_discount_percent' || field === 'vat_percent') {
                        this.value = String(pct(this.value));
                    }
                }

                if (field === 'box' || field === 'strip') {
                    var size = field === 'box' ? fixedBoxSize : packSize;
                    if (field === 'box') r.box = this.value;
                    if (size) {
                        r.quantity = boxToQty(this.value, size);
                        $tr.find('[data-field="quantity"]').val(r.quantity)
                            .closest('td').removeClass('has-error').removeAttr('title');
                    }
                } else if (field === 'box_tp' || field === 'strip_tp') {
                    // Keep the entered box/strip price as typed; it derives the per-unit TP.
                    var priceSize = field === 'box_tp' ? effectiveBoxSize(r) : packSize;
                    if (priceSize) {
                        r.tp = boxTpToTp(this.value, priceSize);
                        $tr.find('[data-field="tp"]').val(r.tp)
                            .closest('td').removeClass('has-error').removeAttr('title');
                    }
                } else {
                    r[field] = this.type === 'checkbox' ? this.checked : $(this).val();
                }
                // Medicines without a saved box size retain the box/quantity entry fallback.
                if (!fixedBoxSize && (field === 'box' || field === 'quantity' || field === 'strip') && blank(r.tp)) {
                    var inferredSize = effectiveBoxSize(r);
                    var enteredBoxTp = $tr.find('[data-field="box_tp"]').val();
                    if (inferredSize && !blank(enteredBoxTp)) {
                        r.tp = boxTpToTp(enteredBoxTp, inferredSize);
                        $tr.find('[data-field="tp"]').val(r.tp);
                        keepFields = [field, 'box_tp'];
                    }
                }
                $(this).closest('td').removeClass('has-error').removeAttr('title');
                // Never rewrite the field the user is editing/committing (keeps their 2-decimal entry intact).
                refreshRow(r, keepFields);
                refreshTotals();
                scheduleDraft();
            });

            $body.on('click', '.mp-remove', function () {
                var $tr = $(this).closest('tr');
                var id = $tr.data('id');
                rows = rows.filter(function (r) { return +r.product_id !== +id; });
                $tr.remove();
                renumber();
                refreshTotals();
                scheduleDraft(true);
                $('#mp_search').focus();
            });

            // Enter moves to the next field in the row, and back to search from the last one.
            $form.on('keydown', 'input, select', function (e) {
                if (e.which !== 13) return;
                e.preventDefault(); // never submit the form from a field; the autocomplete handles its own Enter
                if (this.id === 'mp_search') return;
                var $tr = $(this).closest('#mpItemsBody tr');
                if (!$tr.length) return;
                var $inputs = $tr.find('input:not([type=hidden]):not([type=checkbox]):not(:disabled)');
                var idx = $inputs.index(this);
                if (idx > -1 && idx < $inputs.length - 1) {
                    $inputs.eq(idx + 1).focus().select();
                } else {
                    $('#mp_search').focus();
                }
            });

            // ---- Bulk apply ----
            $('#mpBulkApply').on('click', function () {
                var vat = $('#bulk_vat_percent').val();
                var disc = $('#bulk_f_discount_percent').val();
                var onFree = $('#bulk_vat_on_free').val();

                if (blank(vat) && blank(disc) && blank(onFree)) {
                    showBulkMessage('Enter VAT %, F.Disc % or choose VAT on free qty first.', true);
                    return;
                }
                if (!rows.length) {
                    showBulkMessage('Add medicines first, the values will be used for new items.', true);
                    return;
                }

                rows.forEach(function (r) {
                    if (!blank(vat)) r.vat_percent = pct(vat);
                    if (!blank(disc)) r.f_discount_percent = pct(disc);
                    if (!blank(onFree)) r.vat_on_free = onFree === '1';
                    var $tr = $body.find('tr[data-id="' + r.product_id + '"]');
                    $tr.find('[data-field="vat_percent"]').val(r.vat_percent);
                    $tr.find('[data-field="f_discount_percent"]').val(r.f_discount_percent);
                    $tr.find('[data-field="vat_on_free"]').prop('checked', !!r.vat_on_free);
                    refreshRow(r);
                    flash($tr);
                });
                $('#bulk_vat_percent, #bulk_f_discount_percent, #bulk_vat_on_free').val('');
                refreshTotals();
                scheduleDraft(true);
                showBulkMessage('Applied to ' + rows.length + ' item' + (rows.length > 1 ? 's' : '') + '.');
            });

            function showBulkMessage(text, isError) {
                $('#mpBulkDone').stop(true, true).text(text)
                    .css('color', isError ? 'var(--mp-bad)' : 'var(--mp-good)').fadeIn(150).delay(2500).fadeOut(400);
            }

            // ---- Header events ----
            $form.on('input change', '.js-header', function (e) {
                // Amount / percentage inputs settle to two decimals on commit.
                if (e.type === 'change' && !blank(this.value)) {
                    if (this.id === 'mpo_discount_value' || this.id === 'paid') {
                        this.value = fixed2(this.value);
                    } else if (this.id === 'bulk_vat_percent' || this.id === 'bulk_f_discount_percent') {
                        this.value = String(pct(this.value));
                    }
                }
                refreshTotals();
                scheduleDraft();
            });

            $('#payment_gateway').on('change', function () {
                var v = $(this).val();
                $('#transactionWrap').toggle(!!v && v !== 'cash');
                $('#transactionLabel').text(v === 'check' ? 'Cheque No' : 'Transaction ID');
            });

            // ---- Search ----
            var $search = $('#mp_search');
            $search.autocomplete({
                minLength: 2,
                delay: 250,
                autoFocus: true,
                source: function (request, response) {
                    $.getJSON(config.searchUrl, { term: request.term, warehouse_id: $('#warehouse_id').val() })
                        .done(function (data) {
                            response(data.length ? data.map(function (m) {
                                return $.extend({ label: m.name, value: m.name }, m);
                            }) : [{ empty: true, label: 'No medicine found for “' + request.term + '”', value: '' }]);
                        })
                        .fail(function () { response([]); });
                },
                search: function () { $('#mpSearchWrap').addClass('is-loading'); },
                response: function () { $('#mpSearchWrap').removeClass('is-loading'); },
                focus: function (e) { e.preventDefault(); },
                select: function (e, ui) {
                    e.preventDefault();
                    if (!ui.item.empty) {
                        addMedicine(ui.item);
                        $search.val('');
                    }
                }
            });
            $search.autocomplete('widget').addClass('mp-ac');
            $search.autocomplete('instance')._renderItem = function (ul, item) {
                if (item.empty) {
                    return $('<li class="ui-state-disabled">').append($('<div class="mp-ac-empty">').text(item.label)).appendTo(ul);
                }
                var $side = $('<div class="mp-ac-side">')
                    .append($('<div>').text('Stock: ' + item.stock))
                    .append($('<div>').text(blank(item.last_tp) ? 'No TP history' : 'Last TP: ' + money(item.last_tp)));
                var $main = $('<div>')
                    .append($('<div class="mp-ac-name">').text(item.name))
                    .append($('<div class="mp-ac-meta">').text(metaLine(item)));
                return $('<li>').append($('<div class="mp-ac-item">').append($main, $side)).appendTo(ul);
            };

            $(document).on('keydown', function (e) {
                if (e.which === 113) { // F2
                    e.preventDefault();
                    $search.focus().select();
                }
            });

            // ---- Draft autosave ----
            var draftTimer = null;
            var draftXhr = null;

            function scheduleDraft(soon) {
                if (config.isEdit) return;
                clearTimeout(draftTimer);
                draftTimer = setTimeout(saveDraft, soon ? 150 : 900);
            }

            function draftPayload() {
                var header = {};
                $form.find('.js-header').each(function () {
                    if (this.type === 'radio' && !this.checked) return;
                    header[this.name || this.id] = $(this).val();
                });
                return {
                    header: header,
                    items: rows.map(function (r) {
                        return {
                            product_id: r.product_id, batch_no: r.batch_no, exp_date: r.exp_date,
                            box: r.box, quantity: r.quantity, free_qty: r.free_qty, tp: r.tp, r_discount: r.r_discount,
                            f_discount_percent: r.f_discount_percent, vat_percent: r.vat_percent,
                            vat_on_free: r.vat_on_free ? 1 : 0
                        };
                    })
                };
            }

            function saveDraft() {
                if (config.isEdit) return;
                if (draftXhr) draftXhr.abort();
                setDraftStatus('<i class="fa fa-refresh fa-spin"></i> Saving draft…', 'is-saving');
                draftXhr = $.ajax({
                    url: config.draftUrl,
                    type: 'PUT',
                    contentType: 'application/json',
                    data: JSON.stringify(draftPayload()),
                    headers: { 'X-CSRF-TOKEN': config.csrf, 'Accept': 'application/json' }
                }).done(function () {
                    var now = new Date();
                    setDraftStatus('<i class="fa fa-cloud"></i> Draft saved · ' +
                        now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }), '');
                }).fail(function (xhr, status) {
                    if (status !== 'abort') {
                        setDraftStatus('<i class="fa fa-exclamation-triangle"></i> Draft not saved', 'is-error');
                    }
                });
            }

            function setDraftStatus(html, cls) {
                $('#mpDraftStatus').attr('class', 'mp-draft ' + cls).html(html);
            }

            // ---- Submit ----
            $form.on('submit', function (e) {
                var problems = [];
                var $firstBad = null;

                function flag($el, message) {
                    $el.closest('td, .form-group, .mp-mpo').addClass('has-error');
                    if (!$firstBad) $firstBad = $el;
                    if (problems.indexOf(message) === -1) problems.push(message);
                }

                if (!$('#supplier_id').val()) flag($('#supplier_id'), 'Please select a supplier.');
                if (!$('#purchase_date').val()) flag($('#purchase_date'), 'Please select the purchase date.');
                if (!rows.length) {
                    problems.push('Please add at least one medicine.');
                    $firstBad = $firstBad || $search;
                }

                rows.forEach(function (r) {
                    var $tr = $body.find('tr[data-id="' + r.product_id + '"]');
                    var l = calcLine(r);
                    if (!r.medicine.box_size && num(r.box) <= 0) {
                        flag($tr.find('[data-field="box"]'), 'Box is required when box size is not set on the medicine.');
                    } else if (!r.medicine.box_size && l.qty < num(r.box)) {
                        flag($tr.find('[data-field="quantity"]'), 'Base unit quantity must be at least the box quantity.');
                    }
                    if (l.qty < 1 || int(r.quantity) !== num(r.quantity)) flag($tr.find('[data-field="quantity"]'), 'Quantity must be at least 1 for every item.');
                    if (num(r.free_qty) < 0 || int(r.free_qty) !== num(r.free_qty)) flag($tr.find('[data-field="free_qty"]'), 'Free qty must be a whole number.');
                    if (num(r.tp) <= 0) flag($tr.find('[data-field="tp"]'), 'TP is required for every item.');
                    if (l.rDiscExceeded) flag($tr.find('[data-field="r_discount"]'), 'R.Disc cannot be more than the TP amount after F.Disc.');
                });

                var t = calcTotals();
                if (t.mpoExceeded) flag($('#mpo_discount_value'), 'MPO discount cannot be more than the net TP amount.');
                var paid = num($('#paid').val());
                if (paid > t.grand + 0.001) flag($('#paid'), 'Paid amount cannot be more than the grand total.');
                if (paid > 0 && !$('#payment_gateway').val()) flag($('#payment_gateway'), 'Select a payment method for the paid amount.');

                if (problems.length) {
                    e.preventDefault();
                    $('#mpClientErrors').html('<strong>Please fix the following:</strong><ul style="margin:5px 0 0;"></ul>').show()
                        .find('ul').append(problems.map(function (p) { return $('<li>').text(p); }));
                    $('html, body').animate({ scrollTop: $('#mpClientErrors').offset().top - 80 }, 200);
                    if ($firstBad) setTimeout(function () { $firstBad.focus(); }, 250);
                    return;
                }

                clearTimeout(draftTimer);
                $('#mpClientErrors').hide();
                $('#mpSubmit').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving…');
            });

            $('#mpReset').on('click', function (e) {
                if (rows.length && !confirm('Clear all items and start a new medicine purchase?')) {
                    e.preventDefault();
                }
            });

            // ---- Boot ----
            $('#supplier_id').select2({ width: '100%', placeholder: 'Select supplier' });

            $('#mpSupplierCreateForm').on('submit', function (event) {
                event.preventDefault();
                var $button = $('#mpSaveSupplier');
                var $modal = $('#addSupllierModalForm');
                var data = {};
                $modal.find('input[name]').each(function () { data[this.name] = this.value; });
                $button.prop('disabled', true);
                $.ajax({
                    url: @json(route('admin.supplier.store_from_purchase')),
                    type: 'GET',
                    dataType: 'json',
                    headers: { Accept: 'application/json' },
                    data: data
                }).done(function (response) {
                    $('#supplier_section').empty();
                    $('#replace_supplier_section').html(response.html);
                    $('#supplier_id').addClass('js-header').prop('required', true)
                        .select2({ width: '100%', placeholder: 'Select supplier' });
                    $modal.modal('hide');
                    $modal.find('input').val('');
                    window.getSupplier();
                    scheduleDraft();
                }).fail(function (xhr) {
                    var messages = [];
                    $.each((xhr.responseJSON || {}).errors || {}, function (key, errors) {
                        messages.push(errors.join(' '));
                    });
                    alert(messages.join('\n') || 'Failed to add supplier. Please try again.');
                }).always(function () { $button.prop('disabled', false); });
            });

            window.getSupplier = function () {
                var supplierId = $("#supplier_id").val();
                if (!supplierId) {
                    return;
                }
                $("#getSupplierId").val(supplierId);

                $.ajax({
                    url: '{{ URL::route('admin.purchase.edit_store_from_purchase', 'supplierId') }}',
                    type: 'GET',
                    data: { id: supplierId }
                }).done(function(data) {
                    $("#UpdateSupplierFormModal").html(data.html);
                }).fail(function() {
                    console.error("server not responding....");
                });

                $.ajax({
                    url: '{{ URL::route('admin.suppliers.show', 'supplierId') }}',
                    type: 'GET',
                    data: { id: supplierId }
                }).done(function(data) {
                    $("#supplier_details_content").html(data.html);
                }).fail(function() {
                    console.error("server not responding....");
                });
            };

            window.updateSupplier = function () {
                var supplier_id = $('#getSupplierId').val() || $('#supplier_id').val();
                if (!supplier_id) return;
                var data = {
                    id: supplier_id,
                    company: $('#edit_company').val(),
                    name: $('#edit_name').val(),
                    vat: $('#edit_vat').val(),
                    gst: $('#edit_gst').val(),
                    email: $('#edit_email').val(),
                    phone: $('#edit_phone').val(),
                    address: $('#edit_address').val(),
                    city: $('#edit_city').val(),
                    state: $('#edit_state').val(),
                    postal: $('#edit_postal').val(),
                    country: $('#edit_country').val(),
                };
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.purchase.update_store_from_purchase') }}",
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(response) {
                        $('#modalSupplierEdit').modal('hide');
                        $('#supplier_section').html('');
                        $('#replace_supplier_section').html(response.html);
                        $('#replace_supplier_section select').addClass('js-header select');
                        $('#replace_supplier_section #supplier_id').select2({ width: '100%', placeholder: 'Select supplier' });
                        window.getSupplier();
                        scheduleDraft();
                    },
                    error: function(xhr) {
                        var msg = 'Failed to update supplier.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = [];
                            $.each(xhr.responseJSON.errors, function(k, v) {
                                errors.push(v.join(' '));
                            });
                            msg = errors.join("\n");
                        }
                        alert(msg);
                    }
                });
            };

            $(document).on('change', '#supplier_id', function () {
                window.getSupplier();
            });

            $('#modalSupplierEdit, #supplierModalView').on('show.bs.modal', function (e) {
                var supplierId = $('#supplier_id').val();
                if (!supplierId) {
                    alert('Please select a supplier first.');
                    e.preventDefault();
                    return false;
                }
                window.getSupplier();
            });

            if ($('#supplier_id').val()) {
                window.getSupplier();
            }

            config.rows.forEach(function (row) {
                var input = row.input;
                var m = row.medicine;
                var r = $.extend({}, input, {
                    product_id: +input.product_id,
                    medicine: m,
                    box: m.box_size ? qtyToBox(input.quantity, productBoxSize(m)) : (blank(input.box) ? '' : input.box),
                    vat_on_free: input.vat_on_free === true || input.vat_on_free === 1 || input.vat_on_free === '1'
                });
                rows.push(r);
                $body.append(buildRow(r));
                refreshRow(r);
            });

            // Highlight server-side validation errors on their inputs.
            $.each(config.errors, function (key, messages) {
                var m = key.match(/^items\.(\d+)\.(\w+)$/);
                var $el = m
                    ? $body.find('tr[data-id="' + m[1] + '"] [data-field="' + m[2] + '"]')
                    : $form.find('[name="' + key + '"]');
                $el.closest('td, .form-group, .mp-mpo').addClass('has-error').attr('title', messages[0]);
            });

            renumber();
            refreshTotals();
            $search.focus();
        })(jQuery);
    </script>
@endpush

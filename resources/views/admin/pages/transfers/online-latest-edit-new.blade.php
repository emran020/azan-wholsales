@extends('admin.layouts.master') @section('title')
    Edit Transfer
    @php
        //dd($item, $transfer)
    @endphp
    @endsection @section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a>
                </li>
                <li class="active">Edit Transfer</li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Edit Transfer</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')

                    <form action="{{ route('admin.online-transfer.update', $transfer->id) }}" enctype="multipart/form-data"
                        method="post">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="per_page" value="{{ request()->per_page }}">
                        <input type="hidden" name="warehouse_id" value="{{ request()->warehouse_id }}">
                        <input type="hidden" name="to_warehouse_id" value="{{ request()->to_warehouse_id }}">
                        <input type="hidden" name="status" value="{{ request()->status }}">
                        <input type="hidden" name="start_date" value="{{ request()->start_date }}">
                        <input type="hidden" name="end_date" value="{{ request()->end_date }}">
                        <input type="hidden" name="keyword" value="{{ request()->keyword }}">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="{{ $transfer->date }}"
                                            class="form-control input-tip " id="order_date" data-bv-field="order_date">
                                        @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no"
                                            value="{{ $transfer->reference_no }}" class="form-control input-tip"
                                            id="reference_no">
                                        @error('reference_no')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="transfer_status">Status</label>
                                        <select name="transfer_status" id="transfer_status" class="form-control select" disabled>
                                            <option value="1"
                                                {{ $transfer->ajustment_status == "pending" ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="2"
                                                {{ $transfer->ajustment_status == "processing" ? 'selected' : '' }}>Processing
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">From Warehouse</label>
                                                    <select name="warehouse_id" id="warehouse_id"
                                                            class="form-control select" required disabled>
                                                        <option value="{{ $transfer->warehouse_id }}">
                                                            {{ ucfirst($transfer->fromWarehouse->name) }}</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="to_warehouse_id">To Warehouse <span>*</span></label>
                                                    <select id="to_warehouse_id" class="form-control select" name="to_warehouse_id" disabled>
                                                        <option value="{{ $transfer->to_warehouse_id }}">
                                                            {{ ucfirst($transfer->toWarehouse->name) }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="to_warehouse_id">Quantity Reason <span>*</span></label>
                                                    <select class="form-control select" name="quantity_reason" id="quantity_reason">
                                                        <option value="lost" {{ $transfer->quantity_reason == 'lost' ? 'selected' : '' }}>
                                                            Lost
                                                        </option>
                                                        <option value="expired" {{ $transfer->quantity_reason == 'expired' ? 'selected' : '' }}>
                                                            Expired
                                                        </option>
                                                        <option value="damage" {{ $transfer->quantity_reason == 'damage' ? 'selected' : '' }}>
                                                            Damage
                                                        </option>
                                                        <option value="both" {{ $transfer->quantity_reason == 'both' ? 'selected' : '' }}>
                                                            Lost & Expired & Damage
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="control-group table-group">
                                        <label class="table-label">Quantity Issue Details</label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                   class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                <tr>
                                                    <th style="font-weight: bold">SL</th>
                                                    <th style="width:120px">Reason</th>
                                                    <th>Quantity</th>
                                                    <th>Reason</th>
                                                </tr>
                                                </thead>
                                                <tbody class="ui-sortable" id="product-table">
                                                    <tr id="row-lost">
                                                        <td class="text-center bold">1</td>
                                                        <td class="text-center bold">Lost</td>
                                                        <td>
                                                            <input type="number"
                                                                   class="form-control qty"
                                                                   name="quantity_issue[lost]"
                                                                   value="{{ old('quantity_issue.lost', $stockMismatches['lost']->quantity ?? '') }}">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                   class="form-control"
                                                                   name="issue_note[lost]"
                                                                   value="{{ old('issue_note.lost', $stockMismatches['lost']->note ?? '') }}">
                                                        </td>
                                                    </tr>

                                                    <tr id="row-expired">
                                                        <td class="text-center bold">2</td>
                                                        <td class="text-center bold">Expired</td>

                                                        <td>
                                                            <input type="number"
                                                                   class="form-control qty"
                                                                   name="quantity_issue[expired]"
                                                                   value="{{ old('quantity_issue.expired', $stockMismatches['expired']->quantity ?? '') }}">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                   class="form-control"
                                                                   name="issue_note[expired]"
                                                                   value="{{ old('issue_note.expired', $stockMismatches['expired']->note ?? '') }}">
                                                        </td>
                                                    </tr>

                                                    <tr id="row-damage">
                                                        <td class="text-center bold">3</td>
                                                        <td class="text-center bold">Damage</td>

                                                        <td>
                                                            <input type="number"
                                                                   class="form-control qty"
                                                                   name="quantity_issue[damage]"
                                                                   value="{{ old('quantity_issue.damage', $stockMismatches['damage']->quantity ?? '') }}">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                   class="form-control"
                                                                   name="issue_note[damage]"
                                                                   value="{{ old('issue_note.damage', $stockMismatches['damage']->note ?? '') }}">
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items</label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th style="width:50%">Product Name & SKU</th>
                                                        <th>Available Qty</th>
                                                        <th>Quantity</th>
                                                        <th>Send Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        $cart_quantity = 1;
                                                        $totalItem = 0;
                                                        $sl = 0;
                                                    @endphp
                                                    <tr id="rowId_{{ $item['product_id'] }}">
                                                        <th class="text-center">1</th>
                                                        <th>
                                                            <a onClick="productDetails({{ $item['product_id'] }})"
                                                            data-toggle="modal" data-target="#modalDetails">
                                                                {{$product->name}} </a> -- {{$product->sku}}
                                                        </th>
                                                        <th class="text-center">
                                                            {{$product->warehouse_quantity}}
                                                        </th>
                                                        <th class="text-center">
                                                            <input type="number" name="unit_quantity[]"
                                                                   value="{{ $transfer->quantity }}" min="0"
                                                                   class="form-control" style="width:80px; display: inline-block" disabled>
                                                        </th>
                                                        <th class="text-center">
                                                            <input type="number" name="send_quantity"
                                                                   value="{{ $transfer->send_quantity }}" min="0"
                                                                   id="adjustment_quantity_{{ $item['product_id'] }}"
                                                                   class="form-control adjustment_quantity_" style="width:80px; display: inline-block"
                                                            >
                                                        </th>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="3" class="text-right">
                                                            <strong> Total Quantity : </strong>
                                                        </th>
                                                        <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_transfer_qty">{{$item['unit_quantity'] ?? 0 }}</strong>
                                                            <input type="hidden" name="total_transfer_quantity"
                                                                id="total_transfer_quantity" value="{{$item['unit_quantity'] ?? 0 }}">
                                                        </th>
                                                        <th class="text-center">
                                                            <input type="hidden" id="cart_quantity"
                                                                value="" name="cart_quantity">
                                                        </th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <input type="hidden" name="total_items" value="" id="total_items"
                                    required="required" data-bv-field="total_items">
                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="note">Note</label>
                                                <div>
                                                    <textarea name="note" cols="5" rows="5" class="form-control" id="note" dir="ltr"> {{ $transfer->note }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id=""
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal');

@endsection
@push('scripts')
    <script>
        $(document).ready(function () {
            function resetAll() {
                // ✅ DO NOT clear values
                $('#product-table tr input').prop('disabled', true);
            }

            function enableRow(rowId) {
                $(rowId).find('input').prop('disabled', false);
            }

            function handleReason(reason) {

                resetAll();

                if (reason === 'lost') {
                    enableRow('#row-lost');
                }
                else if (reason === 'expired') {
                    enableRow('#row-expired');
                }
                else if (reason === 'damage') {
                    enableRow('#row-damage');
                }
                else if (reason === 'both') {
                    enableRow('#row-lost');
                    enableRow('#row-expired');
                    enableRow('#row-damage');
                }
            }

            $('#quantity_reason').on('change', function () {
                handleReason($(this).val());
            });

            // initial load (values will NOT disappear now)
            handleReason($('#quantity_reason').val());
        });

        $('form').on('submit', function (e) {
            let reason = $('select[name="quantity_reason"]').val();

            let filled = 0;

            $('#product-table tr').each(function () {
                let qty = $(this).find('.qty').val();

                if (qty && qty > 0) {
                    filled++;
                }
            });

            if (reason === 'both' && filled < 2) {
                e.preventDefault();
                alert('Please enter at least 2 rows for BOTH.');
            }

            if (reason !== 'both' && filled < 1) {
                e.preventDefault();
                alert('Please enter at least 1 row.');
            }

        });
    </script>
@endpush

@push('scripts')
    <script>

    </script>
@endpush

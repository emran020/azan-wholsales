@php
    $orderRef = $order->id;
    if (strlen($order->id) < 6) {
        $extrastr = substr('000000', 0, floor(6 - strlen($order->id)));
    } else {
        $extrastr = substr('0000000', 0, floor(7 - strlen($order->id)));
    }
    $orderCode = 'ORD-' . date('Ymd', strtotime($order->order_date ?? $order->created_at)) . '-' . $extrastr . $order->id;
@endphp

<div class="extra-delivery-charge-container">
    {{-- Order Summary Header --}}
    <div class="well well-sm" style="background-color: #fcfcfc; border: 1px solid #e3e3e3; margin-bottom: 15px; border-radius: 4px;">
        <div class="row">
            <div class="col-sm-6">
                <p style="margin: 0 0 5px 0;"><strong>Order ID:</strong> <span class="text-primary font-weight-bold">{{ $orderCode }}</span></p>
                <p style="margin: 0 0 5px 0;"><strong>Order Date:</strong> {{ date('d M, Y', strtotime($order->order_date ?? $order->created_at)) }}</p>
                <p style="margin: 0;"><strong>Order Total:</strong> ৳ {{ number_format($order->grand_total ?? 0, 2) }}</p>
            </div>
            <div class="col-sm-6 text-right">
                @if($order->reseller)
                    <p style="margin: 0 0 5px 0;"><strong>Reseller:</strong> {{ $order->reseller->name ?? 'N/A' }}</p>
                @endif
                @if($order->resellerStore)
                    <p style="margin: 0 0 5px 0;"><strong>Store:</strong> {{ $order->resellerStore->store_name ?? 'N/A' }}</p>
                @endif
                <p style="margin: 0;"><strong>Customer:</strong> {{ $order->customer->name ?? $order->name ?? 'N/A' }} ({{ $order->customer->phone ?? $order->phone ?? 'N/A' }})</p>
            </div>
        </div>
    </div>

    {{-- Form Section --}}
    <form id="formExtraDeliveryCharge" action="{{ route('admin.sales.extra-delivery-charge.store') }}" method="POST">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <input type="hidden" name="reseller_id" value="{{ $order->reseller_id }}">
        <input type="hidden" name="reseller_store_id" value="{{ $order->reseller_store_id }}">
        <input type="hidden" id="old_shipping_charge" name="old_shipping_charge" value="{{ $previousShippingCharge }}">
        <input type="hidden" id="total_shipping_charge" name="total_shipping_charge" value="{{ $previousShippingCharge }}">

        <div id="extra_charge_alert" style="display: none;" class="alert"></div>

        <div class="row">
            {{-- Previous Shipping Charge Display --}}
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="display_previous_charge">
                        <i class="fa fa-history text-muted"></i> Previous Shipping Charge (৳)
                    </label>
                    <div class="input-group">
                        <span class="input-group-addon" style="font-weight: bold; background: #eee;">৳</span>
                        <input type="text" 
                               id="display_previous_charge" 
                               class="form-control" 
                               value="{{ number_format($previousShippingCharge, 2, '.', '') }}" 
                               readonly 
                               style="background-color: #f7f7f7; font-weight: bold; cursor: not-allowed; color: #333;">
                    </div>
                    <small class="text-muted">Existing shipping charge from order.</small>
                </div>
            </div>

            {{-- Extra Shipping Charge Input --}}
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="extra_shipping_charge">
                        <i class="fa fa-plus-circle text-primary"></i> Extra Shipping Charge (৳) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-addon" style="font-weight: bold; background: #e8f4fc; color: #31708f;">+ ৳</span>
                        <input type="number" 
                               step="0.01" 
                               min="0.01" 
                               name="extra_shipping_charge" 
                               id="extra_shipping_charge" 
                               class="form-control" 
                               placeholder="0.00" 
                               required 
                               autofocus
                               style="font-size: 15px; font-weight: bold;">
                    </div>
                    <small class="text-muted">Enter additional delivery fee to be charged.</small>
                </div>
            </div>
        </div>

        {{-- Total Shipping Charge Section --}}
        <div class="panel panel-default" style="border: 1px solid #dcdcdc; border-left: 5px solid #00a65a; margin-top: 5px; margin-bottom: 15px; background: #fafafa;">
            <div class="panel-body" style="padding: 12px 15px;">
                <div class="row" style="display: flex; align-items: center;">
                    <div class="col-xs-7">
                        <h4 style="margin: 0 0 5px 0; font-size: 15px; font-weight: bold; color: #222;">
                            <i class="fa fa-calculator text-success"></i> Total Shipping Charge Section
                        </h4>
                        <div style="font-size: 12px; color: #555;">
                            Previous: <strong>৳ <span id="summary_old_charge">{{ number_format($previousShippingCharge, 2) }}</span></strong>
                            <span style="margin: 0 6px; color: #999;">+</span>
                            Extra: <strong class="text-primary">৳ <span id="summary_extra_charge">0.00</span></strong>
                        </div>
                    </div>
                    <div class="col-xs-5 text-right">
                        <div style="font-size: 11px; text-transform: uppercase; color: #777; font-weight: bold; letter-spacing: 0.5px;">New Total Shipping</div>
                        <div style="font-size: 26px; font-weight: bold; color: #00a65a; line-height: 1.2;" id="summary_total_charge">
                            ৳ {{ number_format($previousShippingCharge, 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reason / Remarks --}}
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="reason">
                <i class="fa fa-comment-o text-muted"></i> Reason / Note <small class="text-muted">(Optional)</small>
            </label>
            <textarea name="reason" 
                      id="reason" 
                      class="form-control" 
                      rows="2" 
                      placeholder="e.g. Overweight parcel / Out of coverage area / Customer requested urgent delivery"></textarea>
        </div>

        {{-- Action Buttons --}}
        <div class="modal-footer" style="padding: 15px 0 0 0; border-top: 1px solid #e5e5e5; margin-top: 15px;">
            <button type="button" class="btn btn-default" data-dismiss="modal">
                <i class="fa fa-times"></i> Close
            </button>
            <button type="submit" class="btn btn-primary" id="btnSubmitExtraCharge">
                <i class="fa fa-save"></i> Save Extra Delivery Charge
            </button>
        </div>
    </form>

    {{-- Previous History Section (if any exists) --}}
    @if(isset($history) && $history->isNotEmpty())
        <div style="margin-top: 25px; border-top: 2px dashed #ddd; padding-top: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <h5 style="font-weight: bold; margin: 0; color: #333;">
                    <i class="fa fa-list-alt text-muted"></i> Previous Extra Delivery Charge History
                </h5>
                <span class="badge" style="background-color: #337ab7;">{{ $history->count() }} Record(s)</span>
            </div>

            {{-- Edit Extra Delivery Charge Panel (hidden by default) --}}
            <div id="extra_charge_edit_panel" class="panel panel-info" style="display: none; border-left: 5px solid #337ab7; margin-bottom: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                <div class="panel-heading" style="background: #eaf4fb; color: #245269; font-weight: bold; padding: 10px 15px;">
                    <span style="font-size: 13px;"><i class="fa fa-pencil-square-o"></i> Edit Extra Delivery Charge (<span id="edit_panel_id_badge">#</span>)</span>
                    <button type="button" class="close text-danger" id="btn_cancel_edit_panel" style="font-size: 18px; margin-top: -2px;">&times;</button>
                </div>
                <div class="panel-body" style="padding: 15px; background: #fafcff;">
                    <form id="formEditExtraDeliveryCharge">
                        <input type="hidden" id="edit_charge_id" name="id">
                        <input type="hidden" id="edit_old_shipping_charge_val" name="old_shipping_charge">

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 12px;"><i class="fa fa-history text-muted"></i> Old Shipping Charge</label>
                                    <div class="input-group">
                                        <span class="input-group-addon" style="font-weight: bold;">৳</span>
                                        <input type="text" id="edit_display_old_charge" class="form-control input-sm" readonly style="background: #f7f7f7; font-weight: bold; color: #555;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 12px;"><i class="fa fa-plus-circle text-primary"></i> Extra Charge (৳) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-addon" style="font-weight: bold; background: #e8f4fc; color: #31708f;">+ ৳</span>
                                        <input type="number" step="0.01" min="0.01" id="edit_extra_shipping_charge_input" name="extra_shipping_charge" class="form-control input-sm" required style="font-weight: bold; font-size: 14px;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 12px;"><i class="fa fa-calculator text-success"></i> New Total Charge</label>
                                    <div class="input-group">
                                        <span class="input-group-addon" style="font-weight: bold;">৳</span>
                                        <input type="text" id="edit_display_total_charge" class="form-control input-sm text-success" readonly style="background: #f7f7f7; font-weight: bold; font-size: 14px; color: #00a65a;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 5px; margin-bottom: 12px;">
                            <label for="edit_reason_input" style="font-size: 12px;"><i class="fa fa-comment-o text-muted"></i> Reason / Note <small class="text-muted">(Optional)</small></label>
                            <textarea id="edit_reason_input" name="reason" class="form-control input-sm" rows="2" placeholder="e.g. Overweight parcel / Coverage update"></textarea>
                        </div>

                        <div class="text-right">
                            <button type="button" class="btn btn-default btn-sm" id="btn_cancel_edit_bottom">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm" id="btn_submit_update_charge">
                                <i class="fa fa-save"></i> Update Extra Delivery Charge
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-condensed" style="font-size: 12px; margin-bottom: 0;">
                    <thead style="background-color: #f5f5f5;">
                        <tr>
                            <th style="width: 4%; text-align: center;">#</th>
                            <th style="width: 17%;">Date &amp; Time</th>
                            <th style="width: 13%; text-align: right;">Old Charge</th>
                            <th style="width: 13%; text-align: right;">Extra Charge</th>
                            <th style="width: 13%; text-align: right;">Total Charge</th>
                            <th style="width: 18%;">Reason</th>
                            <th style="width: 11%;">Added By</th>
                            <th style="width: 11%; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $item)
                            <tr id="extra_charge_row_{{ $item->id }}" data-id="{{ $item->id }}">
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('d M, Y h:i A') : 'N/A' }}</td>
                                <td style="text-align: right;">৳ {{ number_format($item->old_shipping_charge, 2) }}</td>
                                <td style="text-align: right; font-weight: bold; color: #31708f;">+ ৳ {{ number_format($item->extra_shipping_charge, 2) }}</td>
                                <td style="text-align: right; font-weight: bold; color: #00a65a;">৳ {{ number_format($item->total_shipping_charge, 2) }}</td>
                                <td>{{ $item->reason ?: '—' }}</td>
                                <td>{{ $item->creator->name ?? 'System' }}</td>
                                <td style="text-align: center; white-space: nowrap;">
                                    @can('extra-delivery-charge')
                                        <button type="button" 
                                                class="btn btn-xs btn-primary btn-edit-extra-charge" 
                                                data-id="{{ $item->id }}"
                                                data-old="{{ $item->old_shipping_charge }}"
                                                data-extra="{{ $item->extra_shipping_charge }}"
                                                data-total="{{ $item->total_shipping_charge }}"
                                                data-reason="{{ e($item->reason ?? '') }}"
                                                title="Edit Extra Delivery Charge">
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-xs btn-danger btn-delete-extra-charge" 
                                                data-id="{{ $item->id }}"
                                                title="Delete Extra Delivery Charge">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script type="text/javascript">
    (function ($) {
        var alertBox = $('#extra_charge_alert');
        var targetOrderId = '{{ $order->id }}';

        function redirectAfterSuccess() {
            setTimeout(function () {
                $('#extraDeliveryChargeModal').modal('hide');
                try {
                    var currentUrl = new URL(window.location.href);
                    if (targetOrderId) {
                        currentUrl.searchParams.set('updated_id', targetOrderId);
                    }
                    window.location.href = currentUrl.toString();
                } catch (e) {
                    window.location.reload();
                }
            }, 800);
        }

        // Real-time calculation of total shipping charge in Add Form
        function updateTotalShippingCharge() {
            var oldCharge = parseFloat($('#old_shipping_charge').val()) || 0;
            var extraCharge = parseFloat($('#extra_shipping_charge').val()) || 0;
            var total = oldCharge + extraCharge;

            $('#summary_extra_charge').text(extraCharge.toFixed(2));
            $('#summary_total_charge').text('৳ ' + total.toFixed(2));
            $('#total_shipping_charge').val(total.toFixed(2));
        }

        $('#extra_shipping_charge').on('input keyup change', function () {
            updateTotalShippingCharge();
        });

        // Handle AJAX add form submission
        $('#formExtraDeliveryCharge').on('submit', function (e) {
            e.preventDefault();

            var form = $(this);
            var btn = $('#btnSubmitExtraCharge');
            var extraChargeVal = parseFloat($('#extra_shipping_charge').val()) || 0;

            if (extraChargeVal <= 0) {
                alertBox.removeClass('alert-success').addClass('alert-danger')
                    .html('<i class="fa fa-exclamation-triangle"></i> Please enter an extra shipping charge greater than 0.')
                    .show();
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
            alertBox.hide();

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function (response) {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save Extra Delivery Charge');
                    if (response.status) {
                        alertBox.removeClass('alert-danger').addClass('alert-success')
                            .html('<i class="fa fa-check-circle"></i> ' + (response.message || 'Extra delivery charge saved successfully.'))
                            .show();

                        redirectAfterSuccess();
                    } else {
                        alertBox.removeClass('alert-success').addClass('alert-danger')
                            .html('<i class="fa fa-exclamation-triangle"></i> ' + (response.message || 'Something went wrong.'))
                            .show();
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save Extra Delivery Charge');
                    var errorMsg = 'Failed to save extra delivery charge.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = [];
                        $.each(xhr.responseJSON.errors, function (key, val) {
                            errors.push(val.join(' '));
                        });
                        errorMsg = errors.join('<br>');
                    }
                    alertBox.removeClass('alert-success').addClass('alert-danger')
                        .html('<i class="fa fa-exclamation-triangle"></i> ' + errorMsg)
                        .show();
                }
            });
        });

        // Edit charge button click: populate and open edit panel
        $(document).on('click', '.btn-edit-extra-charge', function () {
            var btn = $(this);
            var id = btn.data('id');
            var oldCharge = parseFloat(btn.data('old')) || 0;
            var extraCharge = parseFloat(btn.data('extra')) || 0;
            var reason = btn.data('reason') || '';

            $('#edit_panel_id_badge').text('#' + id);
            $('#edit_charge_id').val(id);
            $('#edit_old_shipping_charge_val').val(oldCharge);
            $('#edit_display_old_charge').val(oldCharge.toFixed(2));
            $('#edit_extra_shipping_charge_input').val(extraCharge.toFixed(2));
            $('#edit_display_total_charge').val((oldCharge + extraCharge).toFixed(2));
            $('#edit_reason_input').val(reason);

            $('tr[id^="extra_charge_row_"]').css('background-color', '');
            $('#extra_charge_row_' + id).css('background-color', '#eaf4fb');

            $('#extra_charge_edit_panel').slideDown(250, function () {
                $('#edit_extra_shipping_charge_input').focus();
            });
        });

        // Live calculation for edit panel
        $('#edit_extra_shipping_charge_input').on('input keyup change', function () {
            var oldCharge = parseFloat($('#edit_old_shipping_charge_val').val()) || 0;
            var extraCharge = parseFloat($(this).val()) || 0;
            var total = oldCharge + extraCharge;
            $('#edit_display_total_charge').val(total.toFixed(2));
        });

        // Cancel edit panel
        $('#btn_cancel_edit_panel, #btn_cancel_edit_bottom').on('click', function () {
            $('#extra_charge_edit_panel').slideUp(200);
            $('tr[id^="extra_charge_row_"]').css('background-color', '');
        });

        // Submit edit form via PUT
        $('#formEditExtraDeliveryCharge').on('submit', function (e) {
            e.preventDefault();

            var chargeId = $('#edit_charge_id').val();
            var extraChargeVal = parseFloat($('#edit_extra_shipping_charge_input').val()) || 0;
            var reasonVal = $('#edit_reason_input').val();
            var btn = $('#btn_submit_update_charge');

            if (extraChargeVal <= 0) {
                alertBox.removeClass('alert-success').addClass('alert-danger')
                    .html('<i class="fa fa-exclamation-triangle"></i> Please enter an extra shipping charge greater than 0.')
                    .show();
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');
            alertBox.hide();

            var updateUrl = '{{ route('admin.sales.extra-delivery-charge.update', ':id') }}'.replace(':id', chargeId);

            $.ajax({
                url: updateUrl,
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    extra_shipping_charge: extraChargeVal,
                    reason: reasonVal
                },
                dataType: 'json',
                success: function (response) {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Update Extra Delivery Charge');
                    if (response.status) {
                        $('#extra_charge_edit_panel').slideUp(200);
                        alertBox.removeClass('alert-danger').addClass('alert-success')
                            .html('<i class="fa fa-check-circle"></i> ' + (response.message || 'Extra delivery charge updated successfully.'))
                            .show();

                        redirectAfterSuccess();
                    } else {
                        alertBox.removeClass('alert-success').addClass('alert-danger')
                            .html('<i class="fa fa-exclamation-triangle"></i> ' + (response.message || 'Failed to update.'))
                            .show();
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Update Extra Delivery Charge');
                    var errorMsg = 'Failed to update extra delivery charge.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = [];
                        $.each(xhr.responseJSON.errors, function (key, val) {
                            errors.push(val.join(' '));
                        });
                        errorMsg = errors.join('<br>');
                    }
                    alertBox.removeClass('alert-success').addClass('alert-danger')
                        .html('<i class="fa fa-exclamation-triangle"></i> ' + errorMsg)
                        .show();
                }
            });
        });

        // Delete charge with confirmation via DELETE
        $(document).on('click', '.btn-delete-extra-charge', function () {
            var btn = $(this);
            var chargeId = btn.data('id');

            if (!confirm('Are you sure you want to delete this extra delivery charge? The order shipping charge, grand total, and due will be automatically recalculated.')) {
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
            alertBox.hide();

            var deleteUrl = '{{ route('admin.sales.extra-delivery-charge.destroy', ':id') }}'.replace(':id', chargeId);

            $.ajax({
                url: deleteUrl,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function (response) {
                    if (response.status) {
                        alertBox.removeClass('alert-danger').addClass('alert-success')
                            .html('<i class="fa fa-check-circle"></i> ' + (response.message || 'Extra delivery charge deleted successfully.'))
                            .show();

                        redirectAfterSuccess();
                    } else {
                        btn.prop('disabled', false).html('<i class="fa fa-trash"></i>');
                        alertBox.removeClass('alert-success').addClass('alert-danger')
                            .html('<i class="fa fa-exclamation-triangle"></i> ' + (response.message || 'Failed to delete.'))
                            .show();
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa fa-trash"></i>');
                    var errorMsg = 'Failed to delete extra delivery charge.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    alertBox.removeClass('alert-success').addClass('alert-danger')
                        .html('<i class="fa fa-exclamation-triangle"></i> ' + errorMsg)
                        .show();
                }
            });
        });
    })(jQuery);
</script>


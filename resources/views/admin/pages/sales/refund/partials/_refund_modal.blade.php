<!-- Issue Customer Refund Modal -->
<div class="modal fade" id="issueRefundModal" tabindex="-1" role="dialog" aria-labelledby="issueRefundModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white" style="background-color: #337ab7; color: white;">
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title font-weight-bold" id="issueRefundModalLabel">
                    <i class="fa fa-undo"></i> Issue Customer Refund
                </h4>
            </div>

            <form id="issueRefundForm" action="{{ route('admin.sales.customer_refunds.store') }}" method="POST">
                @csrf
                <input type="hidden" name="order_id" id="refund_order_id" value="">
                <input type="hidden" name="return_id" id="refund_return_id" value="">
                <input type="hidden" name="return_url" id="refund_return_url" value="">

                <div class="modal-body">
                    <!-- Order Live Financial Breakdown Card -->
                    <div id="refund_order_loading" class="text-center" style="display: none; padding: 20px;">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                        <p>Loading order calculation details...</p>
                    </div>

                    <div id="refund_calculation_box" class="well" style="background-color: #f8fafc; border-left: 4px solid #337ab7; margin-bottom: 15px; padding: 12px;">
                        <h5 style="margin-top: 0; font-weight: bold; color: #1e293b;">
                            <i class="fa fa-file-text-o"></i> Order Financial Summary: <span id="summary_order_ref" class="text-primary">-</span>
                        </h5>
                        <div class="row">
                            <div class="col-xs-6 col-md-3">
                                <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Customer</label>
                                <div id="summary_customer" style="font-weight: 600;">-</div>
                            </div>
                            <div class="col-xs-6 col-md-3">
                                <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Channel</label>
                                <div><span id="summary_channel" class="label label-default">-</span></div>
                            </div>
                            <div class="col-xs-6 col-md-3">
                                <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Order Status</label>
                                <div><span id="summary_status" class="label label-info">-</span></div>
                            </div>
                            <div class="col-xs-6 col-md-3">
                                <label style="font-size: 11px; color: #64748b; margin-bottom: 2px;">Reseller Margin</label>
                                <div id="summary_reseller_profit" style="font-weight: 600; color: #2e7d32;">৳0.00</div>
                            </div>
                        </div>

                        <hr style="margin: 8px 0; border-top: 1px dashed #cbd5e1;">

                        <div class="row text-center">
                            <div class="col-xs-4">
                                <div style="background: #eef2ff; padding: 6px; border-radius: 4px;">
                                    <small style="color: #475569; display: block;">Target Total</small>
                                    <strong style="font-size: 14px; color: #1e293b;" id="summary_target_price">৳0.00</strong>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div style="background: #f0fdf4; padding: 6px; border-radius: 4px;">
                                    <small style="color: #166534; display: block;">Customer Paid</small>
                                    <strong style="font-size: 14px; color: #15803d;" id="summary_customer_paid">৳0.00</strong>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div style="background: #fff1f2; padding: 6px; border-radius: 4px;">
                                    <small style="color: #991b1b; display: block;">Outstanding Due</small>
                                    <strong style="font-size: 14px; color: #b91c1c;" id="summary_customer_due">৳0.00</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 10px;">
                            <div class="col-xs-12">
                                <div style="background: #fffbeb; border: 1px solid #fde68a; padding: 8px 12px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <i class="fa fa-info-circle text-warning"></i>
                                        <strong>Max Refundable Cash:</strong>
                                        <span id="summary_max_refundable" style="font-size: 15px; font-weight: bold; color: #b45309; margin-left: 5px;">৳0.00</span>
                                        <span id="summary_already_refunded" style="font-size: 11px; color: #64748b; margin-left: 8px;">(Already refunded: ৳0.00)</span>
                                    </div>
                                    <button type="button" id="btn_apply_max_refund" class="btn btn-xs btn-warning pull-right" style="display: none;">
                                        Fill Max Amount
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="wrapper_with_delivery_charge" class="row" style="margin-top: 10px; display: none;">
                            <div class="col-xs-12">
                                <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 4px; padding: 8px 12px; display: flex; align-items: center; justify-content: space-between;">
                                    <label for="with_delivery_charge" style="font-weight: 600; cursor: pointer; color: #1e293b; margin: 0; display: inline-flex; align-items: center; gap: 8px;">
                                        <input type="checkbox" name="with_delivery_charge" id="with_delivery_charge" class="skip" value="1" style="margin: 0; width: 18px; height: 18px; cursor: pointer;">
                                        <span>With Delevery Chearge</span>
                                    </label>
                                    <span class="badge" style="background-color: #3b82f6; font-size: 12px; font-weight: 600;" id="badge_delivery_charge">+৳0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Refund Form Inputs -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_refund_amount"><span id="lbl_refund_amount">Refund Amount</span> (BDT) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon">৳</span>
                                    <input type="number" step="0.01" min="0.01" name="customer_refund_amount" id="customer_refund_amount" class="form-control" required readonly placeholder="0.00" style="background-color: #f1f5f9; font-weight: 600; cursor: not-allowed;">
                                </div>
                                <span id="amount_validation_msg" class="text-danger" style="font-size: 11px; display: none;"></span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="refund_date"><span id="lbl_refund_date">Refund Date</span> <span class="text-danger">*</span></label>
                                <input type="date" name="date" id="refund_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4" id="fund_type_col">
                            <div class="form-group">
                                <label for="fund_type">Fund Type <span class="text-danger">*</span></label>
                                <select name="fund_type" id="fund_type" class="form-control" required onchange="toggleFundType(this.value)">
                                    <option value="refund" selected>Refund</option>
                                    <option value="adjustment">Adjustment</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 refund-only-field" id="payment_method_col">
                            <div class="form-group">
                                <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-control" required onchange="toggleRefundPaymentMethod(this.value)">
                                    <option value="cash">Cash Drawer</option>
                                    <option value="bkash">bKash</option>
                                    <option value="nagad">Nagad</option>
                                    <option value="rocket">Rocket</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="other">Other / Store Credit</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 refund-only-field" id="refund_type_col">
                            <div class="form-group">
                                <label for="refund_type">Reason Category</label>
                                <select name="refund_type" id="refund_type" class="form-control">
                                    <option value="order_return">Return of Product</option>
                                    <option value="cancellation">Order Cancellation</option>
                                    <option value="excess_payment">Customer Overpayment / Balance</option>
                                    <option value="adjustment">Price Adjustment / Goodwill</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="bank_details_fields" class="row refund-only-field" style="display: none;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank_name">Bank Name</label>
                                <input type="text" name="bank_name" id="bank_name" class="form-control" placeholder="e.g. City Bank / Brac Bank">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="account_number">Bank Account Number</label>
                                <input type="text" name="account_number" id="account_number" class="form-control" placeholder="Account No">
                            </div>
                        </div>
                    </div>

                    <div class="row refund-only-field" id="ref_reason_row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="transaction_reference">Transaction Reference / TrxID / Cheque No</label>
                                <input type="text" name="transaction_reference" id="transaction_reference" class="form-control" placeholder="e.g. TRX12345678">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="refund_reason">Remarks / Reason Note</label>
                                <textarea name="reason" id="refund_reason" class="form-control" rows="2" placeholder="Optional audit explanation..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="background-color: #f8fafc;">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" id="btn_submit_refund" class="btn btn-primary" style="background-color: #337ab7;">
                        <i class="fa fa-check"></i> Disburse Refund
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentMaxRefundable = 0;
    let maxRefundableWithoutShipping = 0;
    let maxRefundableWithShipping = 0;
    let currentDeliveryCharge = 0;
    let hasOrderReturns = false;

    function openIssueRefundModal(orderId, returnId = null) {
        $('#refund_order_id').val(orderId);
        $('#refund_return_id').val(returnId ? returnId : '');
        $('#refund_return_url').val(window.location.href);
        $('#customer_refund_amount').val('');
        $('#transaction_reference').val('');
        $('#refund_reason').val('');
        $('#bank_name').val('');
        $('#account_number').val('');
        $('#payment_method').val('cash');
        $('#fund_type').val('refund');
        $('#fund_type option[value="adjustment"]').prop('disabled', true).hide();
        toggleFundType('refund');
        $('#amount_validation_msg').hide();
        $('#btn_submit_refund').prop('disabled', false);

        $('#with_delivery_charge').prop('checked', false);
        if ($.fn.iCheck) {
            try {
                $('#with_delivery_charge').iCheck('uncheck');
                $('#with_delivery_charge').iCheck('update');
            } catch(e) {}
        }
        $('#wrapper_with_delivery_charge').hide();

        $('#refund_calculation_box').hide();
        $('#refund_order_loading').show();
        $('#issueRefundModal').modal('show');

        // Fetch live order financial details via AJAX
        $.ajax({
            url: '{{ url("admin/sales/customer-refunds") }}/' + orderId + '/details?_=' + new Date().getTime(),
            type: 'GET',
            cache: false,
            dataType: 'json',
            success: function(response) {
                $('#refund_order_loading').hide();
                if (response.status && response.data) {
                    let d = response.data;
                    hasOrderReturns = !!d.has_returns;
                    currentDeliveryCharge = parseFloat(d.delivery_charge) || 0;
                    let baseAmount = parseFloat(d.max_refundable_without_shipping) || parseFloat(d.total_return_amount) || parseFloat(d.max_refundable) || 0;
                    maxRefundableWithoutShipping = baseAmount;
                    maxRefundableWithShipping = (parseFloat(d.max_refundable_with_shipping) > baseAmount)
                        ? parseFloat(d.max_refundable_with_shipping)
                        : (baseAmount + currentDeliveryCharge);

                    if (hasOrderReturns && currentDeliveryCharge > 0) {
                        $('#wrapper_with_delivery_charge').show();
                        $('#badge_delivery_charge').text('+৳' + currentDeliveryCharge.toFixed(2));
                        $('#refund_type').val('order_return');
                        if (!$('#refund_return_id').val() && d.return_id) {
                            $('#refund_return_id').val(d.return_id);
                        }

                        let shouldCheckShipping = !!d.is_with_delivery_charge;
                        $('#with_delivery_charge').prop('checked', shouldCheckShipping);
                        if ($.fn.iCheck) {
                            try {
                                $('#with_delivery_charge').iCheck(shouldCheckShipping ? 'check' : 'uncheck');
                                $('#with_delivery_charge').iCheck('update');
                            } catch(e) {}
                        }
                        currentMaxRefundable = shouldCheckShipping ? maxRefundableWithShipping : maxRefundableWithoutShipping;
                    } else if (hasOrderReturns) {
                        $('#wrapper_with_delivery_charge').hide();
                        $('#with_delivery_charge').prop('checked', false);
                        if ($.fn.iCheck) {
                            try {
                                $('#with_delivery_charge').iCheck('uncheck');
                                $('#with_delivery_charge').iCheck('update');
                            } catch(e) {}
                        }
                        $('#refund_type').val('order_return');
                        if (!$('#refund_return_id').val() && d.return_id) {
                            $('#refund_return_id').val(d.return_id);
                        }
                        currentMaxRefundable = maxRefundableWithoutShipping;
                    } else {
                        $('#wrapper_with_delivery_charge').hide();
                        $('#with_delivery_charge').prop('checked', false);
                        if ($.fn.iCheck) {
                            try {
                                $('#with_delivery_charge').iCheck('uncheck');
                                $('#with_delivery_charge').iCheck('update');
                            } catch(e) {}
                        }
                        currentMaxRefundable = parseFloat(d.max_refundable) || 0;
                    }

                    let isResellerDirect = (Boolean(d.reseller_id) && parseInt(d.delivery_method) === 0);

                    if (isResellerDirect) {
                        $('#fund_type option[value="adjustment"]').prop('disabled', false).show();
                    } else {
                        $('#fund_type').val('refund');
                        $('#fund_type option[value="adjustment"]').prop('disabled', true).hide();
                        toggleFundType('refund');
                    }

                    $('#summary_order_ref').text(d.reference_no ? '#' + d.reference_no : '#' + d.order_id);
                    $('#summary_customer').text(d.customer_name + ' (' + d.customer_phone + ')');

                    if (d.is_dropship) {
                        $('#summary_channel').removeClass('label-default').addClass('label-primary').text('Dropship (Method 1)');
                        $('#summary_target_price').text('৳' + parseFloat(d.customer_total_price).toFixed(2));
                        $('#summary_customer_paid').text('৳' + parseFloat(d.customer_paid).toFixed(2));
                        $('#summary_customer_due').text('৳' + parseFloat(d.customer_due).toFixed(2));
                        $('#summary_reseller_profit').text('৳' + parseFloat(d.reseller_profit).toFixed(2));
                    } else {
                        $('#summary_channel').removeClass('label-primary').addClass('label-default').text('Direct Retail');
                        $('#summary_target_price').text('৳' + parseFloat(d.grand_total).toFixed(2));
                        $('#summary_customer_paid').text('৳' + parseFloat(d.order_paid).toFixed(2));
                        $('#summary_customer_due').text('৳' + parseFloat(d.order_due).toFixed(2));
                        $('#summary_reseller_profit').text('N/A');
                    }

                    if (d.is_cancelled) {
                        $('#summary_status').removeClass('label-info').addClass('label-danger').text('Cancelled');
                    } else {
                        $('#summary_status').removeClass('label-danger').addClass('label-success').text('Active');
                    }

                    $('#summary_max_refundable').text('৳' + currentMaxRefundable.toFixed(2));
                    $('#summary_already_refunded').text('(Already refunded: ৳' + parseFloat(d.already_refunded).toFixed(2) + ')');

                    // Automatically set refund amount (read-only)
                    if (currentMaxRefundable > 0) {
                        $('#customer_refund_amount').val(currentMaxRefundable.toFixed(2));
                    } else {
                        $('#customer_refund_amount').val('0.00');
                    }

                    // If max refundable is 0, alert user
                    if (currentMaxRefundable <= 0) {
                        if (hasOrderReturns && !d.is_paid) {
                            $('#amount_validation_msg').text('Notice: Order payment status is not paid. Cannot refund return.').show();
                        } else {
                            $('#amount_validation_msg').text('Notice: No refundable amount found on this order.').show();
                        }
                        $('#btn_submit_refund').prop('disabled', true);
                    } else {
                        $('#amount_validation_msg').hide();
                        $('#btn_submit_refund').prop('disabled', false);
                    }

                    $('#refund_calculation_box').slideDown();
                } else {
                    alert('Error loading calculation details.');
                }
            },
            error: function(xhr) {
                $('#refund_order_loading').hide();
                alert('Could not retrieve order details: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.statusText));
            }
        });
    }

    function toggleFundType(val) {
        if (val === 'adjustment') {
            $('.refund-only-field').hide();
            $('.refund-only-field input, .refund-only-field select, .refund-only-field textarea').prop('disabled', true);
            $('#payment_method').prop('required', false);
            $('#bank_details_fields').hide();
            $('#fund_type_col').removeClass('col-md-4').addClass('col-md-12');

            $('#lbl_refund_amount').text('Adjustment Amount');
            $('#lbl_refund_date').text('Adjustment Date');
            $('#issueRefundModalLabel').html('<i class="fa fa-sliders"></i> Issue Customer Adjustment');
            $('#btn_submit_refund').html('<i class="fa fa-check"></i> Submit Adjustment');
        } else {
            $('#fund_type_col').removeClass('col-md-12').addClass('col-md-4');
            $('.refund-only-field').not('#bank_details_fields').show();
            $('.refund-only-field input, .refund-only-field select, .refund-only-field textarea').prop('disabled', false);
            $('#payment_method').prop('required', true);

            if ($('#payment_method').val() === 'bank') {
                $('#bank_details_fields').show();
            } else {
                $('#bank_details_fields').hide();
            }

            $('#lbl_refund_amount').text('Refund Amount');
            $('#lbl_refund_date').text('Refund Date');
            $('#issueRefundModalLabel').html('<i class="fa fa-undo"></i> Issue Customer Refund');
            $('#btn_submit_refund').html('<i class="fa fa-check"></i> Disburse Refund');
        }
    }

    function toggleRefundPaymentMethod(val) {
        if ($('#fund_type').val() === 'refund' && val === 'bank') {
            $('#bank_details_fields').slideDown();
        } else {
            $('#bank_details_fields').slideUp();
        }
    }

    function updateRefundAmountFromDeliveryCharge() {
        let isChecked = $('#with_delivery_charge').is(':checked');
        currentMaxRefundable = isChecked ? maxRefundableWithShipping : maxRefundableWithoutShipping;
        $('#summary_max_refundable').text('৳' + currentMaxRefundable.toFixed(2));

        // Automatically update refund amount when With Delevery Chearge is toggled
        if (currentMaxRefundable > 0) {
            $('#customer_refund_amount').val(currentMaxRefundable.toFixed(2));
        } else {
            $('#customer_refund_amount').val('0.00');
        }
        $('#customer_refund_amount').trigger('input');
    }

    $(document).ready(function() {
        // Support native change, click, and iCheck events
        $(document).on('change ifChanged ifChecked ifUnchecked click', '#with_delivery_charge', function() {
            setTimeout(updateRefundAmountFromDeliveryCharge, 0);
        });

        $('#btn_apply_max_refund').on('click', function() {
            if (currentMaxRefundable > 0) {
                $('#customer_refund_amount').val(currentMaxRefundable.toFixed(2)).trigger('input');
            }
        });

        $('#customer_refund_amount').on('input', function() {
            let val = parseFloat($(this).val()) || 0;
            let isAdjustment = ($('#fund_type').val() === 'adjustment');
            let term = isAdjustment ? 'Adjustment' : 'Refund';

            if (val <= 0) {
                $('#amount_validation_msg').text(term + ' amount must be greater than zero.').show();
                $('#btn_submit_refund').prop('disabled', true);
            } else if (val > currentMaxRefundable) {
                $('#amount_validation_msg').text('Warning: Amount exceeds maximum allowable limit (৳' + currentMaxRefundable.toFixed(2) + ').').show();
                $('#btn_submit_refund').prop('disabled', true);
            } else {
                $('#amount_validation_msg').hide();
                $('#btn_submit_refund').prop('disabled', false);
            }
        });

        $('#issueRefundForm').on('submit', function(e) {
            let isAdjustment = ($('#fund_type').val() === 'adjustment');
            let amt = parseFloat($('#customer_refund_amount').val()) || 0;
            let actionWord = isAdjustment ? 'an adjustment' : 'a refund';

            if (amt <= 0) {
                e.preventDefault();
                alert('Please enter a valid ' + (isAdjustment ? 'adjustment' : 'refund') + ' amount.');
                return false;
            }
            if (amt > currentMaxRefundable) {
                e.preventDefault();
                alert((isAdjustment ? 'Adjustment' : 'Refund') + ' amount cannot exceed ৳' + currentMaxRefundable.toFixed(2));
                return false;
            }

            if (!confirm('Are you sure you want to process ' + actionWord + ' of ৳' + amt.toFixed(2) + ' for this order?')) {
                e.preventDefault();
                return false;
            }

            $('#btn_submit_refund').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + (isAdjustment ? 'Submitting...' : 'Disbursing...'));
        });
    });
</script>

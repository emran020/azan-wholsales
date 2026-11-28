<script type="text/javascript">
    $(document).ready(function() {
        if (!$('#pform').is(':visible')) {
            $('#pform').hide();
        }
        $('.ptoggle_down').click(function() {
            $("#pform").slideDown();
            return false;
        });
        $('.ptoggle_up').click(function() {
            $("#pform").slideUp();
            return false;
        });
    });
</script>

<div class="box payments-history-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-credit-card nb"></i>Reseller Payments History</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="ptoggle_up tip" title="" data-original-title="Hide Form">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="ptoggle_down tip" title="" data-original-title="Show Form">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="javascript:void(0)" onClick="resellerAllPaymentSales({{ $reseller->id }})"
                        data-toggle="modal" data-target="#resellerPaymentSalesModal"
                        class="tip" title="" data-original-title="Print All Payments">
                        <i class="icon fa fa-print"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="javascript:void(0)" onClick="resellerAllPaymentSales({{ $reseller->id }})"
                                data-toggle="modal" data-target="#resellerPaymentSalesModal">
                                <i class="fa fa-print"></i> Print All Payments
                            </a>
                        </li>
                        <li>
                            <a href="#" data-toggle="modal" data-target="#addSupllierModalFormPayments"
                                onclick="$('#payment_reseller').val('{{ $reseller->id }}');">
                                <i class="fa fa-plus"></i> Add Payment
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.create_invoice', $reseller->id) }}">
                                <i class="fa fa-download"></i>Create Invoice
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.invoice_list', $reseller->id) }}">
                                <i class="fa fa-download"></i>Invoice List
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.paymentout_list', $reseller->id) }}">
                                <i class="fa fa-save"></i>Payment Out List
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reseller.paymentout_create', $reseller->id) }}">
                                <i class="fa fa-save"></i>Reseller Payment Out
                            </a>
                        </li>
                        <li class="divider"></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">Please customize the report below</p>

                <div id="pform" style="display: {{ request('p_start_date') || request('p_end_date') ? 'block' : 'none' }};">
                    <form action="{{ route('admin.reseller.details', $reseller->id) }}" method="get">
                        <input type="hidden" name="active_tab" value="payments">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="p_start_date">Start Date</label>
                                    <input type="date" name="p_start_date" value="{{ request('p_start_date') }}"
                                        class="form-control" id="p_start_date">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="p_end_date">End Date</label>
                                    <input type="date" name="p_end_date"
                                        value="{{ request('p_end_date', date('Y-m-d')) }}" class="form-control" id="p_end_date">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">&nbsp;</label>
                                    <div class="controls row" style="margin: 0; padding: 0;">
                                        <div class="col-xs-6" style="padding-left: 0; padding-right: 5px;">
                                            <button type="submit" class="btn btn-primary btn-block input-xs"><i class="fa fa-filter"></i> Filter</button>
                                        </div>
                                        <div class="col-xs-6" style="padding-right: 0; padding-left: 5px;">
                                            <a href="{{ route('admin.reseller.details', $reseller->id) }}" class="btn btn-danger btn-block input-xs"><i class="fa fa-refresh"></i> Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="clearfix"></div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped table-condensed reports-table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 40px;">
                                    <input type="checkbox" id="select_all_payments" title="Select All">
                                </th>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Reference No</th>
                                <th>Amount</th>
                                <th>Paid By</th>
                                <th>Note</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        @php
                            $total_amount = 0;
                        @endphp
                        <tbody>
                            @forelse ($payments as $item)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" class="payment-row-checkbox" value="{{ $item->id }}">
                                    </td>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $item->date }}</td>
                                    <td class="text-center">{{ $item->reference_no }}</td>
                                    <td class="text-right">
                                        @php
                                            $total_amount += $item->amount;
                                        @endphp
                                        <a href="javascript:void(0)" onClick="resellerPaymentSales({{ $item->id }})" data-toggle="modal" data-target="#resellerPaymentSalesModal" style="color:blue; cursor:pointer;">
                                            <strong>{{ number_format($item->amount, 2) }}</strong>
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $item->paid_by }}</td>
                                    <td>{{ $item->note }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.reseller.payment.invoice', $item->id) }}">
                                            <i class="fa fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No Data Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right">Total :</th>
                                <th class="text-right">
                                    <a href="javascript:void(0)" onClick="resellerAllPaymentSales({{ $reseller->id }})"
                                        data-toggle="modal" data-target="#resellerPaymentSalesModal"
                                        style="color:blue; cursor:pointer;">
                                        <strong>{{ number_format($total_amount, 2) }}</strong>
                                    </a>
                                </th>
                                <th colspan="2"></th>
                                <th class="text-center">
                                    @if ($payments->count() > 0)
                                        <a href="javascript:void(0)" onClick="resellerAllPaymentSales({{ $reseller->id }})"
                                            data-toggle="modal" data-target="#resellerPaymentSalesModal"
                                            title="Print Selected / All Payments">
                                            <i class="fa fa-print"></i>
                                        </a>
                                    @endif
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Reseller Payment Sales Modal --}}
<div class="modal fade" id="resellerPaymentSalesModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <span id="reseller_payment_sales_content"></span>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).on('change', '#select_all_payments', function() {
        $('.payment-row-checkbox').prop('checked', $(this).is(':checked'));
    });

    $(document).on('change', '.payment-row-checkbox', function() {
        var totalCheckboxes = $('.payment-row-checkbox').length;
        var checkedCheckboxes = $('.payment-row-checkbox:checked').length;
        $('#select_all_payments').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
    });

    function resellerPaymentSales(id) {
        $.ajax({
                url: '{{ URL::route("admin.reseller-payment.wholesale_sales", "replacement_id") }}'.replace('replacement_id', id),
                type: 'GET',
            })
            .done(function(data) {
                $("#reseller_payment_sales_content").html(data.html);
            })
            .fail(function(jqXHR, ajaxOptions, thrownError) {
                alert("server not responding....");
            })
    }

    function resellerAllPaymentSales(resellerId) {
        var selectedPaymentIds = $('.payment-row-checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        $.ajax({
                url: '{{ URL::route("admin.reseller-payment.wholesale_sales", "replacement_id") }}'.replace('replacement_id', resellerId),
                type: 'GET',
                data: {
                    all: 1,
                    payment_ids: selectedPaymentIds,
                    p_start_date: $('#p_start_date').val() || '{{ request("p_start_date") }}',
                    p_end_date: $('#p_end_date').val() || '{{ request("p_end_date") }}'
                }
            })
            .done(function(data) {
                $("#reseller_payment_sales_content").html(data.html);
            })
            .fail(function(jqXHR, ajaxOptions, thrownError) {
                alert("server not responding....");
            })
    }

    $(document).on('show.bs.modal', '#addSupllierModalFormPayments', function() {
        var resellerId = $('#payment_reseller').val();
        fetchDueOrders(resellerId, 'payment_');
    });
</script>

{{-- Start Add Reseller Payment Modal --}}
<div class="modal fade" id="addSupllierModalFormPayments" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100 font-weight-bold">Add Reseller Payment</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mx-6">
                <p>Please update the information below. The field labels marked with * are required input fields.</p>
            </div>
            <form action="{{ route('admin.resellers-payment.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="md-form mb-4">
                                <label for="payment_reseller">Reseller Store Name</label>
                                <input type="hidden" name="reseller" id="payment_reseller" class="form-control" style="width: 100%;">
                            </div>
                            <div class="md-form mb-4" id="payment_due_orders_container" style="display:none;">
                                <label>Select Orders to Pay (Leave unchecked to pay oldest first)</label>
                                <div id="payment_due_orders_list" style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 0;">
                                    <div style="padding: 8px; background: #f5f5f5; border-bottom: 1px solid #ddd; display: flex; gap: 8px; flex-wrap: wrap;">
                                        <input type="date" id="payment_due_start_date" class="form-control input-sm" style="width: 150px;">
                                        <input type="date" id="payment_due_end_date" class="form-control input-sm" style="width: 150px;">
                                        <input type="text" id="payment_due_orders_search" class="form-control input-sm" placeholder="Search orders..." style="width: 200px;">
                                    </div>
                                    <table class="table table-bordered table-striped" style="margin-bottom:0;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;"><input type="checkbox" id="payment_select_all_orders"> All</th>
                                                <th>Order Ref</th>
                                                <th>Date</th>
                                                <th>Due Amount (Reseller)</th>
                                                <th>Due Amount (Customer)</th>
                                                <th>Shipping Charge</th>
                                                <th>Packet Charge</th>
                                            </tr>
                                        </thead>
                                        <tbody id="payment_due_orders_tbody"></tbody>
                                    </table>
                                </div>
                                <div style="margin-top: 10px; font-weight: bold;">
                                    Total Due: <span id="payment_total_due_amount">0.00</span>
                                </div>
                            </div>
                            <div class="md-form mb-4">
                                <label for="payment_amount">Amount</label>
                                <input type="number" name="amount" id="payment_amount" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="payment_date">Payment Date</label>
                                <input type="date" name="date" id="payment_date" class="form-control validate" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="md-form mb-4">
                                <label for="payment_paid_by">Payment Type</label>
                                <select name="paid_by" id="payment_paid_by" class="form-control">
                                    <option value="cash">Cash</option>
                                    <option value="Online">Online Payment</option>
                                    <option value="Bkash">Bkash</option>
                                    <option value="Nagad">Nagad</option>
                                    <option value="Rocket">Rocket</option>
                                    <option value="gift_card">Gift Card</option>
                                    <option value="CC">Credit Card</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <span id="payment_credit_card"></span>
                            <div class="md-form mb-4">
                                <label for="payment_comment">Comment</label>
                                <input type="text" name="comment" id="payment_comment" class="form-control validate">
                            </div>
                            <div class="modal-footer">
                                <input type="submit" name="add_payment" value="Add Payment" class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Add Reseller Payment Modal --}}

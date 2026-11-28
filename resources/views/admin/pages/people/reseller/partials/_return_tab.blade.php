<script type="text/javascript">
    $(document).ready(function() {
        if (!$('#return').is(':visible')) {
            $('#return').hide();
        }
        $('.toggle_down').click(function() {
            $("#return").slideDown();
            return false;
        });
        $('.toggle_up').click(function() {
            $("#return").slideUp();
            return false;
        });
    });
</script>
<div class="box return-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Return Report </h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title=""
                        data-original-title="Hide Form">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="toggle_down tip" title=""
                        data-original-title="Show Form">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="{{ route('admin.reseller_return_report_pdf.returnPDF', [$reseller->id] + request()->all()) }}"
                        class="tip" title="" data-original-title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.reseller_return_report_xlxs.returnXLXS', [$reseller->id] + request()->all()) }}"
                        class="tip" title="" data-original-title="Download as XLS">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" id="image1" class="tip" title=""
                        data-original-title="Save as Image">
                        <i class="icon fa fa-file-picture-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="#" data-toggle="modal" data-target="#addSupllierModalFormReturn"
                                onclick="$('#return_reseller').val('{{ $reseller->id }}');">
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

                <div id="return" style="display: {{ request('r_start_date') ? 'block' : 'none' }};">

                    <form action="{{ route('admin.reseller.return_report') }}" method="get">
                        <input type="hidden" name="reseller_id" value="{{ $reseller->id }}">
                        <input type="hidden" name="active_tab" value="return">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="r_start_date">Start Date</label>
                                    <input type="date" name="r_start_date" class="form-control"
                                        value="{{ request('r_start_date') }}" id="r_start_date">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="r_end_date">End Date</label>
                                    <input type="date" name="r_end_date" class="form-control"
                                        value="{{ request('r_end_date', date('Y-m-d')) }}" id="r_end_date">
                                </div>
                            </div>
                            <div class="col-sm-4">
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
                    </form>
                </div>
                <div class="clearfix"></div>
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed table-hover table-striped">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Order ID</th>
                                <th>Warehouse</th>
                                <th>Note</th>
                                <th>Resone for cancelation</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $total_return_qty = 0;
                                $total_return_amnt = 0;
                            @endphp
                            @forelse ($returns as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $item->return_date }}</td>
                                    <td class="text-center">
                                        @php
                                            $ordId = '';
                                            if ($item->order) {
                                                $extrastr = $item->order->id;
                                                if (strlen(string: $item->order->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                                                }else{
                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->order->id)));
                                                }
                                                $ordId =
                                                    'ORD-' .
                                                    date('Ymd', strtotime($item->order->order_date)) .
                                                    '-' .
                                                    $extrastr .$item->order->id;
                                            }
                                        @endphp
                                        {{ $ordId }}
                                    </td>
                                    <td class="text-center">{{ ucfirst($item->warehouse->name) }}</td>
                                    <td>{!! $item->return_note !!}</td>
                                    <td>{!! $item->reson_for_cancellation !!}</td>
                                    <td class="text-right">
                                        @php
                                            $total_return_qty += $item->total_qty;
                                        @endphp
                                        <strong>{{ $item->total_qty }}</strong>
                                    </td>
                                    <td class="text-right">
                                        @php
                                            $total_return_amnt += $item->total_amount;
                                        @endphp
                                        <strong>{{ number_format($item->total_amount, 2) }}</strong>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">No data available in table</td>
                                </tr>
                            @endforelse

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-right">Total :</th>
                                <th class="text-right">{{ $total_return_qty }}</th>
                                <th class="text-right">{{ number_format($total_return_amnt, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    {{ $returns->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#image1').off('click').on('click', function() {
            html2canvas($('.return-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                        "image/octet-stream");
                    a.download = 'return-report.jpg';
                    a.click();
                }
            });
        });
    });

    $(document).on('show.bs.modal', '#addSupllierModalFormReturn', function() {
        var resellerId = $('#return_reseller').val();
        fetchDueOrders(resellerId, 'return_');
    });
</script>

{{-- Start Add Reseller Payment Modal --}}
<div class="modal fade" id="addSupllierModalFormReturn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                                <label for="return_reseller">Reseller Store Name</label>
                                <input type="hidden" name="reseller" id="return_reseller" class="form-control" style="width: 100%;">
                            </div>
                            <div class="md-form mb-4" id="return_due_orders_container" style="display:none;">
                                <label>Select Orders to Pay (Leave unchecked to pay oldest first)</label>
                                <div id="return_due_orders_list" style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 0;">
                                    <div style="padding: 8px; background: #f5f5f5; border-bottom: 1px solid #ddd; display: flex; gap: 8px; flex-wrap: wrap;">
                                        <input type="date" id="return_due_start_date" class="form-control input-sm" style="width: 150px;">
                                        <input type="date" id="return_due_end_date" class="form-control input-sm" style="width: 150px;">
                                        <input type="text" id="return_due_orders_search" class="form-control input-sm" placeholder="Search orders..." style="width: 200px;">
                                    </div>
                                    <table class="table table-bordered table-striped" style="margin-bottom:0;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;"><input type="checkbox" id="return_select_all_orders"> All</th>
                                                <th>Order Ref</th>
                                                <th>Date</th>
                                                <th>Due Amount (Reseller)</th>
                                                <th>Due Amount (Customer)</th>
                                                <th>Shipping Charge</th>
                                                <th>Packet Charge</th>
                                            </tr>
                                        </thead>
                                        <tbody id="return_due_orders_tbody"></tbody>
                                    </table>
                                </div>
                                <div style="margin-top: 10px; font-weight: bold;">
                                    Total Due: <span id="return_total_due_amount">0.00</span>
                                </div>
                            </div>
                            <div class="md-form mb-4">
                                <label for="return_amount">Amount</label>
                                <input type="number" name="amount" id="return_amount" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="return_date">Payment Date</label>
                                <input type="date" name="date" id="return_date" class="form-control validate" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="md-form mb-4">
                                <label for="return_paid_by">Payment Type</label>
                                <select name="paid_by" id="return_paid_by" class="form-control">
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
                            <span id="return_credit_card"></span>
                            <div class="md-form mb-4">
                                <label for="return_comment">Comment</label>
                                <input type="text" name="comment" id="return_comment" class="form-control validate">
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

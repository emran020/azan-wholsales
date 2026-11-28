@extends('admin.layouts.master')
@section('title')
    Reseller Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Reseller Payment</a></li>
                <li class="active">Reseller Payment List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Reseller Payment
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#addSupllierModalForm" onclick="$('#reseller').select2('data', {id: '', text: ''}); $('#reseller').trigger('change');">
                                    <i class="fa fa-plus"></i>Add Reseller Payment </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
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
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <form method="GET" action="{{ route('admin.resellers-payment.index') }}" class="form-inline" style="margin-bottom: 15px;">
                        <div class="input-group">
                            <input type="text" name="search" id="search-reseller" class="form-control" placeholder="Search by store name, reseller name or phone..." value="{{ request('search') }}" style="width: 400px;" autocomplete="off">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                                @if(request('search'))
                                    <a href="{{ route('admin.resellers-payment.index') }}" class="btn btn-danger">Clear</a>
                                @endif
                            </span>
                        </div>
                    </form>
                    <div class="">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Reseller Store Name</th>
                                    <th>Total Sales</th>
                                    <th>Total Paid</th>
                                    <th style="width:120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['resellers'] as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $item->resellerStores->store_name ?? $item->name }}
                                                @if($item->resellerStores && $item->resellerStores->store_name)
                                                    <br><small>({{ $item->name }})</small>
                                                @endif
                                            </td>
                                            <td>{{ number_format($item->total_sales, 2) }}</td>
                                             <td style="text-decoration: none; cursor: pointer;">
                                                  @php $totalPaid = $item->customer_total_paid_without_bulk + $item->reseller_bulk_total_paid; @endphp
                                                  @if($totalPaid > 0)
                                                       <a href="javascript:void(0)"  class="text-success font-weight-bold"
                                                          onclick="viewHistory({{ $item->id }})">
                                                          {{ number_format($totalPaid, 2) }}
                                                      </a>
                                                  @else
                                                      <span class="text-muted">{{ number_format(0, 2) }}</span>
                                                  @endif
                                             </td>
                                            <td>
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.reseller.details', $item->id) }}">
                                                                <i class="fa fa-file-text-o"></i>Reseller Details
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" data-toggle="modal" data-target="#addSupllierModalForm"
                                                               onclick="$('#reseller').select2('data', {id: {{ $item->id }}, text: '{{ addslashes($item->resellerStores->store_name ?? $item->name) }}'}); $('#reseller').trigger('change');">
                                                                <i class="fa fa-plus"></i> Add Payment
                                                            </a>
                                                        </li>
                                                        <li> 
                                                            <a href="{{ route('admin.reseller.create_invoice', $item->id) }}"> <i class="fa fa-download"></i>Create Invoice </a> 
                                                        </li> 
                                                        <li> 
                                                            <a href="{{ route('admin.reseller.invoice_list', $item->id) }}"> <i class="fa fa-download"></i>Invoice List </a> 
                                                        </li> 
                                                        <li> 
                                                            <a href="{{ route('admin.reseller.paymentout_list', $item->id) }}"> <i class="fa fa-save"></i>Payment Out List </a> 
                                                        </li> 
                                                        <li> 
                                                            <a href="{{ route('admin.reseller.paymentout_create', $item->id) }}"> <i class="fa fa-save"></i>Reseller Payment Out </a> 
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['resellers']->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- Start Paid Orders Modal --}}
    <div class="modal fade" id="modalPaymentHistory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Payment Details</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="paymentHistoryBody">
                    <div class="text-center">
                        <i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End Paid Orders Modal --}}
    
    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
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
                                    <label data-error="wrong" data-success="right" for="reseller">Reseller Store Name</label>
                                    <input type="hidden" name="reseller" id="reseller" class="form-control select2" style="width: 100%;">
                                </div>
                                <div class="md-form mb-4" id="due_orders_container" style="display:none;">
                                    <label>Select Orders to Pay (Leave unchecked to pay oldest first)</label>
                                    <div id="due_orders_list" style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 0;">
                                        <div style="padding: 8px; background: #f5f5f5; border-bottom: 1px solid #ddd; display: flex; gap: 8px; flex-wrap: wrap;">
                                            <input type="date" id="due_start_date" class="form-control input-sm" style="width: 150px;">
                                            <input type="date" id="due_end_date" class="form-control input-sm" style="width: 150px;">
                                            <input type="text" id="due_orders_search" class="form-control input-sm" placeholder="Search orders..." style="width: 200px;">
                                        </div>
                                        <table class="table table-bordered table-striped" style="margin-bottom:0;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;"><input type="checkbox" id="select_all_orders"> All</th>
                                                    <th>Order Ref</th>
                                                    <th>Date</th>
                                                    <th>Due Amount (Reseller)</th>
                                                    <th>Due Amount (Customer)</th>
                                                    <th>Shipping Charge</th>
                                                    <th>Packet Charge</th>
                                                </tr>
                                            </thead>
                                            <tbody id="due_orders_tbody">
                                                <!-- Rows populated via AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div style="margin-top: 10px; font-weight: bold;">
                                        Total Due: <span id="total_due_amount">0.00</span>
                                    </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                                    <input type="number" name="amount" id="amount" class="form-control validate"
                                        required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                                    <input type="date" name="date" id="date" class="form-control validate" value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="payment_type">Payment
                                        Type</label>
                                    <select name="paid_by" id="paid_by" class="form-control" onchange="payingBy()">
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
                                <span id="credit_card"></span>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                                    <input type="text" name="comment" id="comment" class="form-control validate">
                                </div>


                                <div class="modal-footer">
                                     <input type="submit" name="add_payment" value="Add Payment"
                                        class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    
@endsection
@push('scripts')
    <script>
        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">

                            <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">

                            <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
                        </div>
                    </div>
                </div>`;
                $("#payment_method").hide();
                $("#credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket' || paid_by == 'bank_transfer') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else {
                ht = '';
                $("#credit_card").html(ht);
            }
        }

        function editPayingBy() {
            var paid_by = document.getElementById('edit_paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = ` <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" value="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" value="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" value="" required>
                            </div>
                        </div>
                        </div>`;

                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" value="" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" value="" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            } else {
                ht = '';
                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            }
        }

        function fetchDueOrders(resellerId) {
            if (!resellerId) {
                $('#due_orders_container').hide();
                $('#due_orders_tbody').html('');
                $('#total_due_amount').text('0.00');
                return;
            }

            var startDate = $('#due_start_date').val();
            var endDate = $('#due_end_date').val();

            $.ajax({
                url: '/admin/people/resellers-payment/due-orders/' + resellerId,
                type: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function(data) {
                    var html = '';
                    var totalDue = 0;
                    if (data.length > 0) {
                        data.forEach(function(order) {
                            var packetCharge = order.packet_charge ? parseFloat(order.packet_charge).toFixed(2) : '0.00';
                            var customerDue = order.customer_due ? parseFloat(order.customer_due).toFixed(2) : '0.00';
                            var shippingCharge = order.shipping_charge ? parseFloat(order.shipping_charge).toFixed(2) : '0.00';
                            var resellerOrderHtml = order.reseller_order_id ? '<br><small>Reseller Order Id: ' + order.reseller_order_id + '</small>' : '';
                            html += '<tr>';
                            html += '<td class="text-center"><input type="checkbox" name="selected_orders[]" value="'+order.id+'" class="order-checkbox" data-due="'+order.due+'" data-packet="'+packetCharge+'"></td>';
                            html += '<td>' + order.reference_formatted + resellerOrderHtml + '</td>';
                            html += '<td>' + order.created_at_formatted + '</td>';
                            html += '<td>' + parseFloat(order.due).toFixed(2) + '</td>';
                            html += '<td>' + customerDue + '</td>';
                            html += '<td>' + shippingCharge + '</td>';
                            html += '<td>' + packetCharge + '</td>';
                            html += '</tr>';
                            totalDue += parseFloat(order.due) + parseFloat(packetCharge);
                        });
                        $('#due_orders_tbody').html(html);
                        $('#total_due_amount').text(totalDue.toFixed(2));
                        $('#due_orders_container').show();
                        $('#select_all_orders').iCheck('uncheck');

                        // Initialize iCheck on order checkboxes
                        $('#due_orders_tbody .order-checkbox').iCheck({
                            checkboxClass: 'icheckbox_square-blue',
                            increaseArea: '20%'
                        });

                        // Select All
                        var updatingSelectAll = false;
                        $('#select_all_orders').off('ifChanged').on('ifChanged', function() {
                            if (updatingSelectAll) return;
                            var isChecked = $(this).prop('checked');
                            $('#due_orders_tbody .order-checkbox').each(function() {
                                $(this).iCheck(isChecked ? 'check' : 'uncheck');
                            });
                            calcAmount();
                        });

                        // Individual checkbox (delegated)
                        $('#due_orders_tbody').off('ifChanged', '.order-checkbox').on('ifChanged', '.order-checkbox', function() {
                            var $checkboxes = $('#due_orders_tbody .order-checkbox');
                            var total = $checkboxes.length;
                            var checked = $checkboxes.filter(':checked').length;
                            updatingSelectAll = true;
                            if (total > 0 && total === checked) {
                                $('#select_all_orders').iCheck('check');
                            } else if (checked === 0) {
                                $('#select_all_orders').iCheck('uncheck');
                            }
                            updatingSelectAll = false;
                            calcAmount();
                        });

                        function calcAmount() {
                            var total = 0;
                            var $checked = $('#due_orders_tbody .order-checkbox:checked');
                            $checked.each(function() {
                                total += parseFloat($(this).data('due')) + parseFloat($(this).data('packet'));
                            });
                            if ($checked.length > 0) {
                                $('#amount').val(total.toFixed(2)).prop('readonly', true);
                            } else {
                                $('#amount').val('').removeAttr('readonly');
                            }
                        }
                        // Search filter for due orders table
                        $('#due_orders_search').off('keyup').on('keyup', function() {
                            var query = $(this).val().toLowerCase();
                            $('#due_orders_tbody tr').each(function() {
                                var rowText = $(this).text().toLowerCase();
                                $(this).toggle(rowText.indexOf(query) > -1);
                            });
                        });

                        // Re-fetch on date change
                        $('#due_start_date, #due_end_date').off('change').on('change', function() {
                            fetchDueOrders(resellerId);
                        });
                    } else {
                        $('#due_orders_tbody').html('<tr><td colspan="7" class="text-center">No due orders found.</td></tr>');
                        $('#total_due_amount').text('0.00');
                        $('#due_orders_container').show();
                    }
                },
                error: function() {
                    alert("Error fetching due orders.");
                }
            });
        }

        function viewHistory(resellerId) {
            $('#paymentHistoryBody').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i></div>');
            $('#modalPaymentHistory').modal('show');

            $.ajax({
                url: '{{ route('admin.resellers-payment.history', 'RESELLER_ID') }}'.replace('RESELLER_ID', resellerId),
                type: 'GET',
                success: function(data) {
                    console.log(data);
                    $('#paymentHistoryBody').html(data.html);
                },
                error: function() {
                    $('#paymentHistoryBody').html('<div class="alert alert-danger">Failed to load payment history.</div>');
                }
            });
        }

        $(document).ready(function() {
            try {
                if ($.fn.select2) {
                    $('#reseller').select2({
                        placeholder: 'Select Reseller',
                        allowClear: true,
                        minimumInputLength: 0,
                        ajax: {
                            url: '{{ route('admin.resellers-payment.resellers') }}',
                            dataType: 'json',
                            quietMillis: 300,
                            data: function (term, page) {
                                return { q: term };
                            },
                            results: function (data, page) {
                                return { results: data.results };
                            },
                            cache: true
                        }
                    }).on('change', function() {
                        fetchDueOrders($(this).val());
                    });
                }
            } catch(e) {}

            $('#search-reseller').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: '{{ route('admin.resellers-payment.resellers') }}',
                        dataType: 'json',
                        data: { q: request.term },
                        success: function(data) {
                            response($.map(data.results, function(item) {
                                return { label: item.text, value: item.reseller_name };
                            }));
                        }
                    });
                },
                minLength: 1,
                select: function(event, ui) {
                    $(this).val(ui.item.value);
                    $(this).closest('form').submit();
                }
            });
        });
    </script>
@endpush

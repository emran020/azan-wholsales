@extends('admin.layouts.master')
@section('title')
    Customer Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Customer Payment</a></li>
                <li class="active">Customer Payment List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Customer Payment
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('customers-payment-create')
                                <li>
                                    <a href="#" onclick="resetPaymentModal()" data-toggle="modal" data-target="#addSupllierModalForm">
                                        <i class="fa fa-plus"></i>Add Customer Payment </a>
                                </li>
                            @endcan
                            <li>
                                <a href="{{ route('admin.customers.payment.export', request()->all()) }}">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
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
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ route('admin.customers-payment.index') }}" method="GET" class="form-inline mb-4" style="margin-bottom: 20px;">
                                <div class="form-group mb-2">
                                    <label for="search_text" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search_text" name="search_text" placeholder="Search by Name, Phone or Email" value="{{ request('search_text') }}" style="width: 250px;" tooltip="Search by Name, Phone or Email">
                                </div>
                                <div class="form-group mb-2">
                                    <label for="warehouse" class="sr-only">Warehouse</label>
                                    <select name="warehouse" id="warehouse" class="form-control" style="width: 200px;">
                                        <option value="">Select Warehouse</option>
                                        @foreach ($data['warehouse'] as $item)
                                            <option value="{{ $item->id }}" {{ request('warehouse') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="start_date" class="sr-only">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" placeholder="Start Date" value="{{ request('start_date') }}" style="width: 200px;" tooltip="Start Date">
                                </div>
                                <div class="form-group mb-2">
                                    <label for="end_date" class="sr-only">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" placeholder="End Date" value="{{ request('end_date') }}" style="width: 200px;" tooltip="End Date">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm mb-2" style="margin-left: 10px;" tooltip="Search"><i class="fa fa-filter"></i> Search</button>
                                <a href="{{ route('admin.customers-payment.index') }}" class="btn btn-danger btn-sm mb-2" style="margin-left: 5px;" tooltip="Clear"><i class="fa fa-refresh"></i> Clear</a>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Customer Name</th>
                                    <th>Phone & Email</th>
                                    <th>Total Payments</th>
                                    <th>Total Amount</th>
                                    <th style="width:150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['customers_with_payments'] as $customer)
                                    <tr>
                                        <td>{{ $data['customers_with_payments']->firstItem() + $loop->index }}</td>
                                        <td>{{ ucfirst($customer->name) }}</td>
                                        <td>
                                            @if($customer->phone) <i class="fa fa-phone"></i> {{ $customer->phone }} <br> @endif
                                            @if($customer->email) <i class="fa fa-envelope"></i> {{ $customer->email }} @endif
                                        </td>
                                        <td class="text-center" style="cursor: pointer;" onclick="viewHistory({{ $customer->id }})" data-toggle="modal" data-target="#modalPaymentHistory">{{ $customer->customer_payment->count() }}</td>
                                        <td class="text-right" style="cursor: pointer;" onclick="viewHistory({{ $customer->id }})" data-toggle="modal" data-target="#modalPaymentHistory">{{ number_format($customer->customer_payment->sum('amount'), 2) }}</td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown">
                                                    Actions <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="#" onclick="viewHistory({{ $customer->id }})" data-toggle="modal" data-target="#modalPaymentHistory">
                                                            <i class="fa fa-list"></i> View Payments
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.customer.details', $customer->id) }}">
                                                            <i class="fa fa-user"></i> Customer Details
                                                        </a>
                                                    </li>
                                                    <!-- @if($customer->customer_payment->contains(function ($payment) { return $payment->order && in_array($payment->order->warehouse_id, [2, 3]); })) -->
                                                          <li>
                                                        <a href="#" onclick="addPayment({{ $customer->id }}, '{{ addslashes($customer->name) }}')" data-toggle="modal" data-target="#addSupllierModalForm">
                                                            <i class="fa fa-plus"></i> Add Payment
                                                        </a>
                                                    </li>
                                                    <!-- @endif -->
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="info">
                                    <th class="text-right" colspan="3">Total:</th>
                                    <th class="text-center">{{ $data['customers_with_payments']->sum(fn($c) => $c->customer_payment->count()) }}</th>
                                    <th class="text-right">{{ number_format($data['customers_with_payments']->sum(fn($c) => $c->customer_payment->sum('amount')), 2) }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['customers_with_payments']->appends(request()->all())->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
        @hasanyrole('SuperAdmin')
                <div class="row">
                    <div class="col-sm-4">
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr class="info">
                                    <th>#</th>
                                    <th class="text-center">Total Payment Count</th>
                                    <th class="text-center">Total Payment Amount (TK)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>GRAND TOTAL</th>
                                    <th class="text-center">{{ $grand_total_payment_count }}</th>
                                    <th class="text-center">{{ number_format($grand_total_payment, 2) }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endhasanyrole
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Customer Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.customers-payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-form mb-4" id="warehouse_dropdown_container">
                                    <label data-error="wrong" data-success="right" for="warehouse">Warehouse Name</label>
                                    <select name="warehouse" id="warehouse_id" class="form-control">
                                        <option value="">Select Warehouse</option>
                                        @foreach ($data['warehouse_for_customers'] as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="customer">Customer Name</label>
                                    <input type="text" name="customer" id="customer_id" class="form-control customer-select" placeholder="Select Customer">
                                </div>
                                
                                <div id="due_orders_container" style="display:none; margin-bottom: 15px;">
                                    <label>Due Orders</label>
                                    <style>
                                        #due_orders_table thead th { position: sticky; top: 0; background-color: #428bca; z-index: 2; box-shadow: 0 1px 1px -1px rgba(0,0,0,0.4); }
                                        #due_orders_table tfoot th { position: sticky; bottom: 0; background-color: #428bca; z-index: 2; box-shadow: 0 -1px 1px -1px rgba(0,0,0,0.4); }
                                    </style>
                                    <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                                        <table class="table table-bordered table-hover table-striped" id="due_orders_table" style="margin-bottom: 0; border-collapse: separate; border-spacing: 0;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 40px;"><input type="checkbox" id="select_all_due_orders"></th>
                                                    <th>Order #</th>
                                                    <th>Date</th>
                                                    <th>Total</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="5">Total Due</th>
                                                    <th id="total_due_amount">0.00</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <span id="no_due_orders" style="display:none;" class="text-muted">No due orders found.</span>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                                    <input type="number" name="amount" id="amount" class="form-control validate"
                                        required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                                    <input type="date" name="date" id="date" class="form-control validate" value="{{ date('Y-m-d') }}" >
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
                                        <option value="bank_transfer">Bank Transfer</option>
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
                                    <input onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()" type="submit" name="add_supplier" value="Add Customer Payment"
                                        class="btn btn-primary">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}


    {{-- Start Payment History Modal --}}
    <div class="modal fade" id="modalPaymentHistory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                 <h4 class="modal-title w-100 font-weight-bold" id="historyTitle">  Payment History ({{ $customer->name ?? ''}})</h4>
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
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End Payment History Modal --}}

    {{-- Start Edit Supplier Modal --}}
    <div class="modal fade" id="modalEditPayment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Customer Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdatePaymentFormModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Payment Modal --}}
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $("#search_text").autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: "{{ route('admin.customer.search_product_for_people') }}",
                        dataType: "json",
                        data: {
                            term: request.term
                        },
                        success: function (data) {
                            response($.map(data, function (item) {
                                return {
                                    label: item.label ? item.label : item.value,
                                    value: item.value,
                                    id: item.data
                                };
                            }));
                        }
                    });
                },
                minLength: 2,
                select: function (event, ui) {
                    if(ui.item.id === 0) {
                        return false;
                    }
                }
            });
        });

        function viewHistory(customerId) {
            $('#paymentHistoryBody').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i></div>');
            
            $.ajax({
                url: "{{ route('admin.customers-payment.history', ':id') }}".replace(':id', customerId),
                type: 'GET',
                data: {
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val(),
                    warehouse: $('#warehouse').val()
                },
                success: function(data) {
                    $('#paymentHistoryBody').html(data.html);
                },
                error: function() {
                    $('#paymentHistoryBody').html('<div class="alert alert-danger">Failed to load payment history.</div>');
                }
            });
        }

        function resetPaymentModal() {
            $('#addSupllierModalForm form')[0].reset();
            $('#due_orders_container').hide();
            $('#customer_id').attr('data-is-readonly', 'false');
            initCustomerSelect2();
            if ($('#customer_id').data('select2')) {
                $('#customer_id').select2('data', null);
                $('#customer_id').select2('readonly', false);
            }
            $('#warehouse_dropdown_container').show();
            $('#warehouse_id').val('');
        }

        function addPayment(customerId, customerName) {
            $('#addSupllierModalForm form')[0].reset();
            $('#customer_id').attr('data-is-readonly', 'true');
            
            initCustomerSelect2();
            $('#customer_id').select2('data', {id: customerId, text: customerName});
            $('#customer_id').select2('readonly', true);

            $('#warehouse_dropdown_container').hide();
            loadDueOrders(customerId);
        }

        //Edit Supplier
        function editPayment(cuspId) {
            // console.log(cuspId);
            $.ajax({
                    url: '{{ URL::route('admin.customers-payment.edit', 'cuspId') }}',
                    type: 'GET',
                    data: {
                        id: cuspId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdatePaymentFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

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
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket' || paid_by == 'bank_transfer') {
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

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });
        });

        //load due orders for selected customer
        let dueOrdersUrl = "{{ route('admin.customers-payment.due_orders', ':id') }}";

        function loadDueOrders(customerId) {
            if (!customerId) {
                $('#due_orders_container').hide();
                return;
            }
            $.ajax({
                url: dueOrdersUrl.replace(':id', customerId),
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    $('#due_orders_container').show();
                    $('#due_orders_table tbody').html('<tr><td colspan="6" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');
                    $('#no_due_orders').hide();
                },
                success: function(orders) {
                    if (orders.length === 0) {
                        $('#due_orders_table tbody').html('');
                        $('#total_due_amount').text('0.00');
                        $('#no_due_orders').show();
                        return;
                    }
                    $('#no_due_orders').hide();
                    let html = '';
                    let totalDueAmount = 0;
                    $.each(orders, function(i, order) {
                        totalDueAmount += parseFloat(order.due);
                        html += '<tr>' +
                            '<td><input type="checkbox" class="due-order-checkbox" name="selected_orders[]" value="' + order.id + '" data-due="' + order.due + '"></td>' +
                            '<td>' + order.reference_formatted + '</td>' +
                            '<td>' + order.created_at_formatted + '</td>' +
                            '<td>' + parseFloat(order.grand_total).toFixed(2) + '</td>' +
                            '<td>' + parseFloat(order.paid).toFixed(2) + '</td>' +
                            '<td>' + parseFloat(order.due).toFixed(2) + '</td>' +
                            '</tr>';
                    });
                    $('#due_orders_table tbody').html(html);
                    $('#total_due_amount').text(totalDueAmount.toFixed(2));
                    $('#due_orders_table tbody .due-order-checkbox').iCheck({
                        checkboxClass: 'icheckbox_square-blue',
                        increaseArea: '20%'
                    });
                },
                error: function() {
                    $('#due_orders_table tbody').html('<tr><td colspan="6" class="text-center text-danger">Failed to load due orders.</td></tr>');
                }
            });
        }

        function updateAmountFromSelected() {
            let $checked = $('#due_orders_table tbody .due-order-checkbox:checked');
            let count = $checked.length;
            if (count === 0) {
                $('#amount').val('').removeAttr('readonly');
                return;
            }
            let totalDue = 0;
            $checked.each(function() {
                totalDue += parseFloat($(this).data('due') || 0);
            });
            $('#amount').val(totalDue.toFixed(2)).prop('readonly', true);
        }

        let updatingSelectAll = false;

        $('#select_all_due_orders').on('ifChanged', function() {
            if (updatingSelectAll) return;
            let isChecked = $(this).prop('checked');
            $('#due_orders_table tbody .due-order-checkbox').each(function() {
                $(this).iCheck(isChecked ? 'check' : 'uncheck');
            });
            updateAmountFromSelected();
        });

        $('#due_orders_table').on('ifChanged', '.due-order-checkbox', function() {
            let $checkboxes = $('#due_orders_table tbody .due-order-checkbox');
            let total = $checkboxes.length;
            let checked = $checkboxes.filter(':checked').length;
            updatingSelectAll = true;
            if (total > 0 && total === checked) {
                $('#select_all_due_orders').iCheck('check');
            } else if (checked === 0) {
                $('#select_all_due_orders').iCheck('uncheck');
            }
            updatingSelectAll = false;
            updateAmountFromSelected();
        });

        //get customer by warehouse with select2 v3 ajax
        let selectedWarehouseId = null;
        let baseCustomerUrl = "{{ route('admin.people.customer.get_customers_by_warehouse', ':id') }}";

        function initCustomerSelect2() {
            var existingData = null;
            var isReadonly = $('#customer_id').attr('data-is-readonly') === 'true';

            if ($('#customer_id').data('select2')) {
                if (isReadonly) {
                    existingData = $('#customer_id').select2('data');
                }
                $('#customer_id').select2('destroy');
            }
            
            if (!isReadonly) {
                $('#customer_id').val('');
            }

            $('#customer_id').select2({
                placeholder: "Search for a customer",
                allowClear: true,
                minimumInputLength: 0,
                query: function(query) {
                    $.ajax({
                        url: baseCustomerUrl.replace(':id', selectedWarehouseId),
                        type: "GET",
                        data: { q: query.term },
                        dataType: 'json',
                        success: function(data) {
                            query.callback({ results: data });
                        }
                    });
                }
            });

            if (isReadonly && existingData) {
                $('#customer_id').select2('data', existingData);
                $('#customer_id').select2('readonly', true);
            }
        }

        $('#warehouse_id').on('change', function() {
            selectedWarehouseId = $(this).val();
            if (selectedWarehouseId) {
                initCustomerSelect2();
            }
        });

        $('#customer_id').on('change', function() {
            var val = $(this).val();
            loadDueOrders(val || '');
        });
    </script>
@endpush

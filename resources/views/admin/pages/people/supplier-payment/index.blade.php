@extends('admin.layouts.master')
@section('title')
    Supplier Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Supplier Payment</a></li>
                <li class="active">Supplier Payment List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Supplier Payment
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('supplier-payment-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addSupllierModalForm">
                                        <i class="fa fa-plus"></i>Add Supplier Payment </a>
                                </li>
                            @endcan
                            <li>
                                <a href="{{ route('admin.supplier-payment.export', request()->all()) }}">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <!-- <li>
                                <a href="javascript:void(0);"
                                    onclick="printPdf('{{ route('admin.supplier-payment.pdf') }}')">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
                            </li> -->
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
                            <form action="{{ route('admin.supplier-payment.index') }}" method="GET" class="form-inline mb-4" style="margin-bottom: 20px;">
                                <div class="form-group mb-2">
                                    <label for="search_text" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search_text" name="search_text" placeholder="Search by Name, Company, Phone" value="{{ request('search_text') }}" style="width: 250px;" tooltip="Search by Name, Company, Phone">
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
                                <a href="{{ route('admin.supplier-payment.index') }}" class="btn btn-danger btn-sm mb-2" style="margin-left: 5px;" tooltip="Clear"><i class="fa fa-refresh"></i> Clear</a>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table  class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Supplier Name</th>
                                    <th>Company</th>
                                    <th>Phone & Email</th>
                                    <th>Total Payments</th>
                                    <th>Total Amount</th>
                                    <th style="width:150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['suppliers_with_payments'] as $supplier)
                                    <tr>
                                        <td>{{ $data['suppliers_with_payments']->firstItem() + $loop->index }}</td>
                                        <td>{{ ucfirst($supplier->name) }}</td>
                                        <td>{{ $supplier->company }}</td>
                                        <td>
                                            @if($supplier->phone) <i class="fa fa-phone"></i> {{ $supplier->phone }} <br> @endif
                                            @if($supplier->email) <i class="fa fa-envelope"></i> {{ $supplier->email }} @endif
                                        </td>
                                        <td class="text-center" onclick="viewHistory({{ $supplier->id }})" data-toggle="modal" data-target="#modalPaymentHistory" style="cursor: pointer;">
                                            <span class="">{{ $supplier->supplier_payment->count() }}</span>
                                        </td>
                                        <td class="text-right" onclick="viewHistory({{ $supplier->id }})" data-toggle="modal" data-target="#modalPaymentHistory" style="cursor: pointer;">
                                            <strong>{{ number_format($supplier->supplier_payment->sum('amount'), 2) }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown">
                                                    Actions <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="#" onclick="viewHistory({{ $supplier->id }})" data-toggle="modal" data-target="#modalPaymentHistory">
                                                            <i class="fa fa-list"></i> View Payments
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.supplier.details', $supplier->id) }}">
                                                            <i class="fa fa-user"></i> Supplier Details
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="info">
                                    <th class="text-right" colspan="4">Total:</th>
                                    <th class="text-center">{{ $data['suppliers_with_payments']->sum(fn($s) => $s->supplier_payment->count()) }}</th>
                                    <th class="text-right">{{ number_format($data['suppliers_with_payments']->sum(fn($s) => $s->supplier_payment->sum('amount')), 2) }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['suppliers_with_payments']->appends(request()->all())->links() }}</div>
                    </div>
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
                                    <th class="text-center">Total Payments Count</th>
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
    <div class="modal fade" id="addSupllierModalForm" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Supplier Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.supplier-payment.store') }}" method="POST" enctype="multipart/form-data" id="addSupplierPaymentForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="payment_supplier">Supplier Name</label>
                                    <select name="supplier" id="payment_supplier" class="form-control select2">
                                        <option value="">Select Supplier</option>
                                        @foreach ($data['supplier'] as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                             <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control">
                                    <option value="">Select Warehouse</option>
                                    @foreach ($data['warehouse'] as $item)
                                        <option value="{{ $item->id }}" {{ $item->id == 2 ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                                    <input type="number" name="amount" id="amount" class="form-control validate"
                                        >
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                                    <input type="date" name="date" id="date" value="{{ date('Y-m-d') }}" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="payment_type">Payment
                                        Type</label>
                                    <select name="paid_by" id="paid_by" class="form-control" onchange="payingBy()">
                                        <option value="cash">Cash</option>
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
                                <div id="credit_card_wrapper">
                                    <span id="credit_card"></span>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                                    <input type="text" name="comment" id="comment" class="form-control validate">
                                </div>

                                <div class="modal-footer">
                                    <input type="submit" name="add_supplier" value="Add Supplier Payment"
                                        class="btn btn-primary" id="btnSubmitPayment">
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
                    <h4 class="modal-title w-100 font-weight-bold" id="historyTitle">Payment History</h4>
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
    <div class="modal fade" id="modalEditSupplier" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateSupplierFormModal">

                </div>

            </div>
        </div>
    </div>
    {{-- End Edit Supplier Modal --}}
@endsection
@push('scripts')
    <script>
        function viewHistory(supplierId) {
            $('#paymentHistoryBody').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i></div>');
            
            $.ajax({
                url: "{{ route('admin.supplier-payment.history', ':id') }}".replace(':id', supplierId),
                type: 'GET',
                data: {
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val()
                },
                success: function(data) {
                    $('#paymentHistoryBody').html(data.html);
                },
                error: function() {
                    $('#paymentHistoryBody').html('<div class="alert alert-danger">Failed to load payment history.</div>');
                }
            });
        }

        //Edit Supplier
        function editSupplier(suppId) {
            var url = "{{ route('admin.supplier-payment.edit', ':id') }}";
            url = url.replace(':id', suppId);
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    id: suppId
                },
            })
            .done(function(data) {
                $("#UpdateSupplierFormModal").html(data.html);
                $('#edit_supplier').select2({
                    width: '100%'
                });
            })
            .fail(function(jqXHR, ajaxOptions, thrownError) {
                alert("server not responding....");
            });
        }

        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row" style="margin-top: 20px;">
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
            var ht = '';
            $("#edit_payment_method").html('');
            if (paid_by == 'CC') {
                ht = ` <div class="row" style="margin-top: 20px;">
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
                $("#edit_credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>   
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" value="" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#edit_credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket' || paid_by == 'bank_transfer') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>   
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" value="" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#edit_credit_card").html(ht);
            } else {
                ht = '';
                $("#edit_credit_card").html(ht);
            }
        }

        $(document).ready(function() {
            $('#payment_supplier').select2({
                width: '100%'
            });

            $("#search_text").autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: "{{ route('admin.supplier.search_people_for_supplier') }}",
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

            $('#addSupplierPaymentForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var url = form.attr('action');
                var method = form.attr('method');
                var formData = new FormData(this);
                var btn = $('#btnSubmitPayment');
                
                // Clear previous errors
                form.find('.text-danger.error-text').remove();
                btn.prop('disabled', true).val('Processing...');

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#addSupllierModalForm').modal('hide');
                            location.reload(); // Reload to see the new data
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).val('Add Supplier Payment');
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                var input = form.find('[name="'+key+'"]');
                                if (input.length && key !== 'pcc_no' && key !== 'pcc_holder' && key !== 'phone' && key !== 'cheque_no' && key !== 'mobile_banking') {
                                    // For standard inputs, append error directly after
                                    if(input.hasClass('select2-hidden-accessible')){
                                        input.next('.select2-container').after('<span class="text-danger error-text">'+value[0]+'</span>');
                                    } else {
                                        input.after('<span class="text-danger error-text">'+value[0]+'</span>');
                                    }
                                } else {
                                    // For dynamic inputs generated in credit_card area
                                    var dynamicInput = form.find('[name="'+key+'"]');
                                    if(dynamicInput.length) {
                                        dynamicInput.after('<span class="text-danger error-text">'+value[0]+'</span>');
                                    } else {
                                        $('#credit_card_wrapper').append('<div class="text-danger error-text" style="margin-bottom: 10px;">'+value[0]+'</div>');
                                    }
                                }
                            });
                        } else {
                            alert('Something went wrong, please try again.');
                        }
                    }
                });
            });
        });

        function printPdf(url) {
            var iframe = document.getElementById('print_iframe');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'print_iframe';
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
            }
            iframe.src = url;
        }
    </script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Expense List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Expense</a></li>
                <li class="active">Add Expense </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Expense
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('expense-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAccountADD">
                                    <i class="fa fa-plus"></i> Add Expense </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Expense by CSV </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                              @can('expense-delete')
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Expense </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <form action="{{ route('admin.expense.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <p class="introtext">Please use the table below to navigate
                            or filter the results. You can download the table as
                            excel and pdf.
                        </p>
                        @include('admin.alert_message')
                        <div class="row">
                            <div class="col-md-3">
                                <label data-error="wrong" data-success="right" for="expense_date">Transaction
                                    Date</label>
                                <input type="date" name="expense_date" id="expense_date" class="form-control validate" value="{{ date('Y-m-d') }}"
                                    required>
                            </div>
                            <div class="col-md-3">
                                <label data-error="wrong" data-success="right" for="income_date">Warehouse *</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control" onchange="show_online_option();">
                                    <option value="">Select One</option>
                                    @forelse ($warehouses as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}
                                        </option>
                                    @empty
                                        Data Not Found!
                                    @endforelse
                                </select>
                                <br>
                            </div>
                            <div class="col-md-3" id="show_web_option">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Party Name</th>
                                            <th>Account Head</th>
                                            <th>Transaction Type</th>
                                            <th style="width:400px;">Description</th>
                                            <th style="width:200px;">Amount in BDT</th>
                                            <th style="width:10px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                        <tr id="tr_1">
                                            <td>
                                                <select name="expense_source[]"
                                                    onChange="getCategoryList('expense_source_1', 'expense_source_id_1',1)"
                                                    id="expense_source_1" class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="customers">Customer</option>
                                                    <option value="users">Employee</option>
                                                    <option value="suppliers">Supplier</option>
                                                    <option value="others">Others</option>
                                                </select>

                                            </td>
                                            <td>
                                                <input type="text" name="expense_source_id[]" id="expense_source_id_1"
                                                    class="form-control party_name_select">
                                                <input style="display: none" class="form-control" type="text"
                                                    name="expense_source_name[]" id="expense_source_name_1">

                                                <input type="hidden" name="expense_source_nameByid[]" id="expense_source_nameByid_1" value="">
                                            </td>
                                            <td>
                                                <select name="expense_name_id[]" id="expense_name_id_1"
                                                    onChange="getExpenseName('expense_name_id_1',1)" class="form-control">
                                                    <option value="">Select One</option>
                                                    @forelse ($expenseItems as $item)
                                                        <option value="{{ $item->id }}">{{ $item->item_name }}
                                                        </option>
                                                    @empty
                                                        Data Not Found!
                                                    @endforelse
                                                </select>
                                                <input type="hidden" id="expense_nameByid_1" name="expense_name" value="">
                                            </td>
                                            <td>
                                                <select name="transection_type[]" id="transection_type_1"
                                                    onChange="getCheckNumber(1)" class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="Cash">Cash</option>
													<option value="Bkash">Bkash</option>
													<option value="Nagad">Nagad</option>
													<option value="Rocket">Rocket</option>
													<option value="gift_card">Gift Card</option>
													<option value="Bank">Bank</option>
													<option value="Cheque">Cheque</option>
													<option value="CC">Credit Card</option>
													<option value="DC">Debit Card</option>
                                                </select>
                                                <input style="display: none; margin-top:5px" type="text"
                                                    class="form-control" name="check_number[]" id="check_number_1"
                                                    placeholder="Enter Check Number">
                                            </td>
                                            <td style="width:400px;">
                                                <input type="text" name="expense_des[]" id="expense_des_1"
                                                    class="form-control">
                                            </td>
                                            <td style="width:200px;">
                                                <input type="number" min="1" name="expense_amount[]" id="expense_amount_1"
                                                    class="form-control" required>
                                                <input type="hidden" id="countRow" value="1">
                                            </td>
                                            <td></td>

                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td><a onclick="addRow()" class="btn btn-info btn-block">Add
                                                    Transaction</a></td>
                                            <td><a id="previewBtn" href="javascript:void(0)" onClick="getPreviewData()"
                                                    class="btn btn-success btn-block disabled" disabled>Preview</a></td>
                                            <td><a href="{{ route('admin.expense.index') }}"
                                                    class="btn btn-danger btn-block">Reset</a></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal fade" id="modalExpensePreview" tabindex="-1" role="dialog"
                    aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title w-100 font-weight-bold">Preview Data</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            {{-- <form action="" method="POST" enctype="multipart/form-data">
                                @csrf --}}

                            <div class="modal-body p-0">
                                <div class="row m-0">
                                    <div class="col-lg-12 p-4">
                                        <p class="text-muted mb-4">Please verify the transaction details before saving.</p>
                                        <div class="table-responsive shadow-sm rounded border">
                                            <table class="table table-hover mb-0">
                                                <thead style="background-color: #f8f9fa;">
                                                    <tr>
                                                        <th class="border-0">Category</th>
                                                        <th class="border-0">Party Name</th>
                                                        <th class="border-0">Account Head</th>
                                                        <th class="border-0">Type</th>
                                                        <th class="border-0">Description</th>
                                                        <th class="border-0 text-right">Amount (BDT)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="preview" class="bg-white">
                                                </tbody>
                                                <tfoot style="background-color: #f8f9fa; font-weight: 700;">
                                                    <tr>
                                                        <th class="text-right border-0" colspan="5">Total Amount:</th>
                                                        <th class="text-right border-0" id="total_amount" style="color: #2c3e50; font-size: 1.1em;"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-3" style="background-color: #f1f3f5;">
                                <button data-dismiss="modal" class="btn btn-link text-muted mr-auto">Close</button>
                                <input type="submit" class="btn btn-primary px-5 shadow-sm" value="Confirm & Save" style="border-radius: 30px; font-weight: 600;">
                            </div>
                            {{-- </form> --}}
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>




@endsection
@push('scripts')
    <script>
        function show_online_option() {
            var warehouse_id = $('#warehouse_id').val();
            var we_option_html = `<label for="warehouse_id">Sub-Warehouse </label> <select name="web_id" id="web_id" 
               class="form-control">
               <option value="">Select Warehouse</option>
               <option value="1">Savers Hall</option>
               <option value="2">Eurasia Supplies</option>
               <option value="3">Azan Wholesale (API)</option>
               </select>`;
            if (warehouse_id == 1) {
                $('#show_web_option').html(we_option_html);
            } else {
                $('#show_web_option').html('');
            }
        }
        var i = 1;

        function addRow() {
            ++i;
            $("#tbody").append(`
           
                <tr id="tr_${i}">
                    <td>
                        <select name="expense_source[]" id="expense_source_${i}" onChange="getCategoryList('expense_source_${i}', 'expense_source_id_${i}',${i})"
                            class="form-control expense_source">
                            
                            <option value="">Select One</option>
                            <option value="customers">Customer</option>
                            <option value="users">Employee</option>
                            <option value="suppliers">Supplier</option>
                            <option value="others">Others</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="expense_source_id[]" id="expense_source_id_${i}"
                            class="form-control party_name_select">
                        <input style="display: none" class="form-control" type="text" name="expense_source_name[]" id="expense_source_name_${i}">
                        
                         <input type="hidden" id="expense_source_nameByid_${i}" name="expense_source_nameByid[]" value="">
                    </td>
                    <td>
                        <select name="expense_name_id[]" id="expense_name_id_${i}" onChange="getExpenseName('expense_name_id_${i}',${i})" class="form-control">
                            <option value="">Select One</option>
                            @forelse ($expenseItems as $item)
                                <option value="{{ $item->id }}">{{ $item->item_name }}
                                </option>
                            @empty
                                Data Not Found!
                            @endforelse
                        </select>
                        <input type="hidden" name="expense_source_nameByid[]" id="expense_nameByid_${i}" name="expense_name" value="">
                    </td>
                    <td>
                        <select name="transection_type[]" id="transection_type_${i}" onChange="getCheckNumber(${i})"
                            class="form-control">
                            <option value="">Select One</option>
							<option value="Cash">Cash</option>
							<option value="Bkash">Bkash</option>
							<option value="Nagad">Nagad</option>
							<option value="Rocket">Rocket</option>
							<option value="gift_card">Gift Card</option>
							<option value="Bank">Bank</option>
							<option value="Cheque">Cheque</option>
							<option value="CC">Credit Card</option>
							<option value="DC">Debit Card</option>
                        </select>
                        <input style="display: none; margin-top:5px" type="text" class="form-control" name="check_number[]" id="check_number_${i}" placeholder="Enter Check Number">
                    </td>
                    <td style="width:400px;">
                        <input type="text" name="expense_des[]" id="expense_des_${i}" class="form-control">
                    </td>
                    <td style="width:200px;">
                        <input type="number" min="1" name="expense_amount[]" id="expense_amount_${i}" class="form-control" required>

                    </td>
                    <td><a style="color:red;" onClick="removeRow(${i})" class="btn btn-link">X</a></td>

                </tr>
            `);
             $('#countRow').val(i);
            initializePartySelect(i);
            validatePreview();
        }

        function initializePartySelect(inc) {
            $('#expense_source_id_' + inc).select2({
                placeholder: "Select Category First",
                width: '100%',
                data: []
            });
        }

        $(document).ready(function() {
            initializePartySelect(1);
        });

        function removeRow(inc) {
            $('#tr_' + inc).remove();
            validatePreview();
        }

        function getCategoryList(categoryId, listId, inc) {
            var expense_source = $('#' + categoryId).val();
            var listElement = $('#' + listId);

            if (expense_source == 'others') {
                $('#expense_source_name_' + inc).show();
                if (listElement.data('select2')) {
                    listElement.select2('destroy');
                }
                listElement.hide();
            } else {
                $('#expense_source_name_' + inc).hide();
                listElement.show();

                // Destroy existing Select2 if any to reset it
                if (listElement.data('select2')) {
                    listElement.select2('destroy');
                }

                // Initialize Select2 with AJAX for better performance with large data
                // In Select2 v3.5, AJAX works on <input> elements, not <select>
                listElement.select2({
                    placeholder: "Select One",
                    allowClear: true,
                    width: '100%',
                    minimumInputLength: 0,
                    ajax: {
                        url: "{{ route('admin.expense.getData') }}",
                        dataType: 'json',
                        quietMillis: 250,
                        data: function(term, page) {
                            return {
                                term: term,
                                expense_source: expense_source
                            };
                        },
                        results: function(data, page) {
                            var myResults = [];
                            $.each(data.result, function(index, item) {
                                myResults.push({
                                    id: item.id,
                                    text: item.name
                                });
                            });
                            return {
                                results: myResults
                            };
                        }
                    }
                }).on('change', function(e) {
                    // Update the hidden name field when selection changes
                    if (e.added) {
                        $('#expense_source_nameByid_' + inc).val(e.added.text);
                    } else {
                        $('#expense_source_nameByid_' + inc).val('');
                    }
                });
            }
        }

        function getPreviewData() {
            var warehouse = $('#warehouse_id').val();
            if (!warehouse) {
                alert('Please Select Warehouse First!');
                $('#warehouse_id').focus();
                return false;
            }

            $('#preview').html('');
            var total_amount = 0;
            
            // Iterate over each existing row in the table body to avoid 'undefined' errors
            $('#tbody tr').each(function() {
                var row = $(this);
                var rowId = row.attr('id');
                if (!rowId) return; // Skip if row doesn't have an ID
                
                var index = rowId.split('_')[1];

                var expense_source = $('#expense_source_' + index).val() || '-';
                var expense_source_name = '';
                
                if (expense_source === 'others') {
                    expense_source_name = $('#expense_source_name_' + index).val() || '-';
                } else {
                    expense_source_name = $('#expense_source_nameByid_' + index).val();
                    // Fallback to select2 display text if hidden field is empty/zero
                    if (!expense_source_name || expense_source_name === '0') {
                        var s2Data = $('#expense_source_id_' + index).select2('data');
                        expense_source_name = (s2Data && s2Data.text) ? s2Data.text : '-';
                    }
                }

                var expense_name = $('#expense_name_id_' + index + ' option:selected').text();
                if (expense_name === 'Select One' || !expense_name || expense_name === '') {
                    // Try hidden field fallback
                    expense_name = $('#expense_nameByid_' + index).val() || '-';
                }
                
                var transection_type = $('#transection_type_' + index).val() || '-';
                var expense_des = $('#expense_des_' + index).val() || '-';
                var amtVal = $('#expense_amount_' + index).val();
                var expense_amount = amtVal ? parseFloat(amtVal) : 0;

                total_amount += expense_amount;

                $('#preview').append(`
                <tr style="transition: all 0.2s;">
                    <td class="text-capitalize">${expense_source}</td>
                    <td><strong>${expense_source_name}</strong></td>
                    <td>${expense_name}</td>
                    <td><span class="badge badge-info">${transection_type}</span></td>
                    <td class="text-muted small">${expense_des}</td>
                    <td class="text-right font-weight-bold">৳ ${expense_amount.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                </tr>
                `);
            });

            $('#total_amount').html('৳ ' + total_amount.toLocaleString(undefined, {minimumFractionDigits: 2}));
            $('#modalExpensePreview').modal('show');
        }

        function getSourceName(source, inc) {
            var expense_source = $('#' + source + '').val();
            var expense_source_id = $('#expense_source_id_' + inc + '').val();

            // alert(expense_source + '--' +expense_source_id);

            $.ajax({
                type: "get",
                url: "{{ route('admin.expense.getDataById') }}",
                data: {
                    expense_source,
                    expense_source_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.name);

                    $('#expense_source_nameByid_' + inc + '').attr('value', response.name);

                }
            });

        }

        function getExpenseName(expenseId, inc) {
            var expense_name_id = $('#' + expenseId + '').val();

            // alert(expense_source + '--' +expense_source_id);

            $.ajax({
                type: "get",
                url: "{{ route('admin.expense.getExpenseNameById') }}",
                data: {
                    expense_name_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.name);

                    $('#expense_nameByid_' + inc + '').attr('value', response.item_name);

                }
            });

        }

        function getCheckNumber(inc) {
            var transection_type = $('#transection_type_' + inc + '').val();
            if (transection_type == 'Cheque') {
                $('#check_number_' + inc + '').show();
            } else {
                $('#check_number_' + inc + '').hide();
            }
        }

        function validatePreview() {
            var isValid = true;
            $('#tbody tr').each(function() {
                var row = $(this);
                var index = row.attr('id').split('_')[1];
                
                var source = $('#expense_source_' + index).val();
                var sourceId = $('#expense_source_id_' + index).val();
                var sourceName = $('#expense_source_name_' + index).val();
                var head = $('#expense_name_id_' + index).val();
                var type = $('#transection_type_' + index).val();
                var des = $('#expense_des_' + index).val();
                var amt = $('#expense_amount_' + index).val();

                // Check basic fields (Description is now optional)
                if (!source || !head || !type || !amt || amt <= 0) {
                    isValid = false;
                    return false;
                }

                // Check party name/source id
                if (source === 'others') {
                    if (!sourceName) { isValid = false; return false; }
                } else {
                    if (!sourceId) { isValid = false; return false; }
                }
            });

            if (isValid) {
                $('#previewBtn').removeClass('disabled').removeAttr('disabled');
            } else {
                $('#previewBtn').addClass('disabled').attr('disabled', 'disabled');
            }
        }

        $(document).on('change keyup', '#tbody input, #tbody select', function() {
            validatePreview();
        });

        $(document).ready(function() {
            validatePreview();
        });
    </script>

@endpush

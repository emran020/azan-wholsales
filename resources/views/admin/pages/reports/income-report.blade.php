@extends('admin.layouts.master')
@section('title')
    Income Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Income Report</a></li>
                <li class="active">Add Income Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Income Report
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Income Report by CSV </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.income.excel') }}" class="" title="" data-original-title="Export to
                                    Excel file ">
									<i class="fa fa-file-excel-o"> Export to Excel file</i>
								</a>
                            </li>
                            <li>
								<a href="{{ route('admin.report.income.pdf') }}" class="" title="" data-original-title="Export to
                                    PDF file">
									<i class="fa fa-file-pdf-o"> Export to PDF file</i>
								</a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Income Report </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')

                    
                        <div class="row align-items-end">
                            <div class="col-md-2">
                                <div class="md-form mb-0">
                                    <label for="start_date">From Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="md-form mb-0">
                                    <label for="end_date">To Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-0">
                                    <label for="warehouse_id">Main Warehouse</label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control" required onchange="show_online_option()">
                                        <option value="">Select One</option>
                                        @forelse ($warehouses as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @empty
                                            <option value="">Data Not Found!</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" id="show_web_option">
                            </div>
                            <div class="col-md-2">
                                <div class="md-form mb-0">
                                    <label>&nbsp;</label>
                                    <button onClick="getReport()" class="btn btn-info btn-block shadow-sm" style="height: 38px;">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">


                                <table class="table table-bordered">

                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Party Name</th>
                                            <th>Account Head</th>
                                            <th>Transaction Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select name="income_source" id="income_source" class="form-control"
                                                    onchange="getCategoryList('income_source', 'income_source_id')">
                                                    <option value="">Select One</option>
                                                    <option value="customers">Customer</option>
                                                    <option value="users">Employee</option>
                                                    <option value="suppliers">Supplier</option>
                                                    <option value="others">Others</option>
                                                    <option value="all">All</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="income_source_id" id="income_source_id"
                                                    class="form-control">
                                                    <option value="">Select One</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="income_name_id" id="income_name_id" class="form-control">
                                                    <option value="">Select One</option>
                                                    @forelse ($incomeItems as $item)
                                                        <option value="{{ $item->id }}">{{ $item->item_name }}
                                                        </option>
                                                    @empty
                                                        Data Not Found!
                                                    @endforelse
                                                    <option value="all">All</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="transection_type" id="transection_type"
                                                    class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="Check">Check</option>
                                                    <option value="Cash">Cash</option>
                                                </select>
                                            </td>


                                        </tr>
                                    </tbody>
                                    <tfoot>

                                    </tfoot>
                                </table>
                            </div>
                            <div class="col-md-12" id="report_table" style="display: none">
                                <table class="table table-bordered table-hover table-striped reports-table">

                                    <thead>
                                        <tr>
                                            <th>Sl</th>
                                            <th>Date</th>
                                            <th>Category</th>
                                            <th>Party Name</th>
                                            <th>Account Head</th>
                                            <th>Transaction Type</th>
                                            <th>Description</th>
                                            <th>Amount (BDT)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="report_list">

                                    </tbody>
                                    <tfoot>

                                    </tfoot>
                                </table>
                            </div>
                        </div>

                </div>
            </div>
        </div>
    </div>




@endsection
@push('scripts')
    <script>
    function show_online_option() {
        var warehouse_id = $('#warehouse_id').val();
        var we_option_html = `
            <div class="md-form mb-0">
                <label for="web_id">Sub-Warehouse</label>
                <select name="web_id" id="web_id" class="form-control">
                    <option value="">Select Sub-Warehouse</option>
                    <option value="1">Savers Hall</option>
                    <option value="2">Eurasia Supplies</option>
                    <option value="3">Azan Wholesale (API)</option>
                    <option value="4">Savers + Eurasia</option>
                </select>
            </div>`;
        if (warehouse_id == 1) {
            $('#show_web_option').html(we_option_html);
        } else {
            $('#show_web_option').html('');
        }
    }
        function getCategoryList(categoryId, listId) {
            var income_source = $('#' + categoryId + '').val();
            // alert(income_source);
            // console.log(income_source);

            $.ajax({
                type: "get",
                url: "{{ route('admin.income.getData') }}",
                data: {
                    income_source
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    var ht = `<option value="">Selecet One</option>`;
                    $.each(response.result, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });

                    $('#' + listId + '').html(ht);

                }
            });

        }

        function getReport() {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var warehouse_id = $('#warehouse_id').val();
            var web_id = $('#web_id').val();
            var income_source = $('#income_source').val();
            var income_source_id = $('#income_source_id').val();
            var income_name_id = $('#income_name_id').val();
            var transection_type = $('#transection_type').val();

            // console.log(start_date);

            $.ajax({
                type: "get",
                url: "{{ route('admin.report.get_income') }}",
                data: {
                    start_date,
                    end_date,
                    warehouse_id,
                    web_id,
                    income_source,
                    income_source_id,
                    income_name_id,
                    transection_type
                },
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    $('#report_table').show();
                    $('#report_list').html(response.html);

                }
            });

        }
    </script>
@endpush

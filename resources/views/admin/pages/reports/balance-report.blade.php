@extends('admin.layouts.master')
@section('title')
Balance Report
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li><a href="#">Balance Report</a></li>
            <li class="active">Balance Report </li>
            <li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
        </ul>
    </div>
</div>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Balance Report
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
                                <i class="fa fa-plus"></i> Add/Update Expense Report by CSV </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.report.balanceExcel', request()->query()) }}" class="" title="" data-original-title="Export to
                                    Excel file ">
                                <i class="fa fa-file-excel-o"> Export to Excel file</i>
                            </a>

                        </li>
                        <!-- <li>
                            <a href="{{ route('admin.report.balancePdf', request()->query()) }}" class="" title="" data-original-title="Export to
                                    PDF file">
                                <i class="fa fa-file-pdf-o"> Export to PDF file</i>
                            </a>
                        </li> -->
                        <li class="divider"></li>
                        <li>
                            <a href="#" id="delete" data-action="delete">
                                <i class="fa fa-trash-o"></i> Delete
                                Expense Report </a>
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

                <div class="row">
                    <form action="{{ route('admin.report.balance') }}">
                        <input type="hidden" name="search" value="1">
                        <div class="col-md-3">
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="start_date">Form </label>
                                <input type="date" name="start_date" id="start_date" class="form-control validate"
                                    value="{{ request()->start_date ? request()->start_date : date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="end_date">To </label>
                                <input type="date" name="end_date"
                                    value="{{ request()->end_date ? request()->end_date : date('Y-m-d') }}"
                                    id="end_date" class="form-control validate" value="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control" onchange="show_online_option();">
                                    <option value="">Select One</option>
                                    @forelse ($warehouses as $item)
                                    <option value="{{ $item->id }}"
                                        {{ request()->warehouse_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                    @empty
                                    Data Not Found!
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3" id="show_web_option">
                            @php
                                $warehouse_id = request()->warehouse_id;
                                $web_id = request()->web_id;
                            @endphp
                            @if ($warehouse_id == 1)
                                <label for="warehouse_id">Sub-Warehouse </label>

                                <select name="web_id" id="web_id"
                                    class="form-control pos-input-tip">
                                    <option value="" {{ $web_id == '' ? 'selected' : '' }}>All Warehouse</option>
                                    <option value="1" {{ $web_id == 1 ? 'selected' : '' }}>Savers Hall</option>
                                    <option value="2" {{ $web_id == 2 ? 'selected' : '' }}>Eurasia Supplies</option>
                                    <option value="3" {{ $web_id == 3 ? 'selected' : '' }}>Azan Wholesale (API)</option>
                                    <option value="4" {{ $web_id == 4 ? 'selected' : '' }}>Savers + Eurasia</option>
                                </select>
                            @else
                                <label for="warehouse_id">Sub-Warehouse</label> <select name="web_id" id="web_id"
                                    class="form-control pos-input-tip">
                                    <option value="">Sub-Warehouse</option>
                                </select>
                            @endif
                        </div>
                        <!-- Sale Type (Hidden) -->
                        <div class="col-sm-3 hidden">
                            <div class="form-group ">
                                <label data-error="wrong" data-success="right" for="order_status">Sale Type </label>
                                <select name="order_status" id="order_status" class="form-control">
                                    <option value="" {{ (request()->search && request()->order_status == '') ? 'selected' : '' }}>All</option>
                                    <option value="1" {{ request()->order_status == '1' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="2" {{ request()->order_status == '2' ? 'selected' : '' }}>
                                        Confirm</option>
                                    <option value="3" {{ request()->order_status == '3' ? 'selected' : '' }}>
                                        Hold</option>
                                    <option value="4" {{ request()->order_status == '4' ? 'selected' : '' }}>
                                        Shipped</option>
                                    <option value="5" {{ (request()->order_status == '5' || (!request()->search)) ? 'selected' : '' }}>
                                        Delivered</option>
                                    <option value="6" {{ request()->order_status == '6' ? 'selected' : '' }}>
                                        Partial Delivered</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="">&nbsp;&nbsp;&nbsp;
                                </label>
                                <button onClick="getReport()" type="submit" class="btn btn-info btn-block">Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <br>
                <div class="row">

                    <div class="col-md-12" id="report_table" style="display: {{ $data ? 'block' : 'none' }}">

                        <table class="table table-bordered table-hover table-striped reports-table">

                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Date</th>
                                    <th>Head</th>
                                    <th>Income</th>
                                    <th>Expense</th>
                                    <th>Total Sales</th>
                                    <th>Product Cost</th>
                                    <th>Sale Profit</th>

                                </tr>
                            </thead>
                            <tbody id="report_list">
                                @php
                                $total_expense = 0;
                                $totalIncome = 0;
                                $totalproductcost = 0;
                                $totalProductIncome = 0;
                                $totalProfit = 0;
                                $totalquantity = 0;
                                @endphp
                                @if(!empty($data['report_data']))
                                @forelse ($data['report_data'] as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item['head'] == 'sale' ? $item['sale_date'] : $item->expense_date ?? $item->income_date }}
                                    </td>
                                    <td>{{ $item['head'] ? $item['head'] : $item->sourceName->item_name }}</td>
                                    <td>{{ $item->income_amount ?? '' }}</td>
                                    <td>{{ $item->expense_amount ?? '' }}</td>
                                    <td>{{ $item['grand_total'] ?? '' }}</td>
                                    <td>{{ $item['total_cost'] ?? '' }}</td>
                                    <td>{{ $item['profit'] ?? '' }}</td>
                                </tr>
                                @php
                                $total_expense = $total_expense + ($item->expense_amount ?? 0);
                                $totalIncome = $totalIncome + ($item->income_amount ?? 0);
                                $totalproductcost = $totalproductcost + ($item['total_cost'] ?? 0);
                                $totalProductIncome = $totalProductIncome + ($item['grand_total'] ?? 0);
                                $totalProfit = $totalProfit + ($item['profit'] ?? 0);
                                $totalquantity = $totalquantity + ($item['total_quantity'] ?? 0);
                                @endphp
                                @empty
                                <tr>
                                    <th colspan="8" class="text-center">
                                        <span class="text-danger"><strong>Data Not Match!</strong></span>
                                    </th>

                                </tr>
                                @endforelse
                                @else
                                <tr>
                                    <th colspan="8" class="text-center">
                                        <span class="text-danger"><strong>Data Not Match!</strong></span>
                                    </th>
                                </tr>
                                @endif
                                <tr>
                                    <th colspan="3" class="text-right">Total :</td>
                                    <th class="text-left">
                                        <span class="text-danger"><strong><b>{{ $totalIncome }}</b></strong></span>
                                    </th>
                                    <th class="text-left">
                                        <span class="text-danger"><strong><b>{{ $total_expense }}</b></strong></span>
                                    </th>
                                    <th class="text-left">
                                        <span class="text-danger"><strong><b>{{ $totalProductIncome }}</b></strong></span>
                                    </th>
                                    <th class="text-left">
                                        <span class="text-danger"><strong><b>{{ $totalproductcost }}</b></strong></span>
                                    </th>
                                    <th class="text-left">
                                        <span class="text-danger"><strong><b>{{ $totalProfit }}</b></strong></span>
                                    </th>

                                </tr>
                            </tbody>
                            <tfoot>

                            </tfoot>
                        </table>


                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>Total Quantity</th>
                                    <th>Total Income</th>
                                    <th>Total Expense</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td>{{ $totalquantity }}</td>
                                    <td>{{ $totalIncome + $totalProfit }}</td>
                                    <td>{{ $total_expense }}</td>
                                    <td>{{ $totalIncome + $totalProfit - $total_expense }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center" style="display: {{ $data ? 'none' : 'block' }}">


                        <span class="text-danger"
                            style="display: {{ request()->search ? 'block' : 'none' }}"><strong>Data Not
                                Match!</strong></span>



                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    function getCategoryList(categoryId, listId) {
        var expense_source = $('#' + categoryId + '').val();
        // alert(expense_source);
        // console.log(expense_source);

        $.ajax({
            type: "get",
            url: "{{ route('admin.expense.getData') }}",
            data: {
                expense_source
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
        var order_status = $('#order_status').val();

        $.ajax({
            type: "get",
            url: "{{ route('admin.report.get_balance') }}",
            data: {
                start_date,
                end_date,
                warehouse_id,
                web_id,
                order_status
            },
            dataType: "json",
            success: function(response) {
                console.log(response);
                $('#report_table').show();
                $('#report_list').html(response.html);

            }
        });

    }

    function show_online_option() {
        var warehouse_id = $('#warehouse_id').val();
        var we_option_html = `<label for="warehouse_id">Sub-Warehouse </label> <select name="web_id" id="web_id" 
													class="form-control pos-input-tip">
														<option value="">Select Warehouse</option>
														<option value="1">Savers Hall</option>
														<option value="2">Eurasia Supplies</option>
														<option value="3">Azan Wholesale (API)</option>
														<option value="4">Savers + Eurasia</option>
												</select>`; 
        var we_option_html_2 = `<label for="warehouse_id">Sub-Warehouse</label> <select name="web_id" id="web_id"
													class="form-control pos-input-tip">
														<option value="">No Sub Warehouse</option>
														
												</select>`;
        if (warehouse_id == 1) {
            $('#show_web_option').html(we_option_html);
        } else {
            $('#show_web_option').html(we_option_html_2);
        }
    }
</script>
@endpush
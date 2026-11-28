@extends('admin.layouts.master')
@section('title')
    Customer Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Customer Report</a></li>
                <li class="active">Customer Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box customer-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-users"></i>Customers</h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_customer_report_excel', ['start_date' => request('start_date'), 'end_date' => request('end_date'), 'search_text' => request('search_text'), 'warehouse' => request('warehouse'), 'payment_status' => request('payment_status')]) }}"
                            class="tip" title="" data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    @if (request('start_date') || request('end_date') || request('search_text') || request('warehouse') || request('payment_status'))
                        <li class="dropdown">
                            <a href="{{ route('admin.report.all_customer_report_pdf', ['start_date' => request('start_date'), 'end_date' => request('end_date'), 'search_text' => request('search_text'), 'warehouse' => request('warehouse'), 'payment_status' => request('payment_status')]) }}"
                                class="tip" title="" data-original-title="Download as PDF">
                                <i class="icon fa fa-file-pdf-o"></i>
                            </a>
                        </li>
                    @endif
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please click view report to check the customer report.</p>

                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ route('admin.report.customer_report') }}" method="GET" class="form-inline mb-4"
                                style="margin-bottom: 20px;">
                                <div class="form-group mb-2">
                                    <label for="search_text" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search_text" name="search_text"
                                        placeholder="Search by Name, Phone or Email" value="{{ request('search_text') }}"
                                        style="width: 300px;" tooltip="Search by Name, Phone or Email">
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
                                    <label for="payment_status" class="sr-only">Status</label>
                                    <select name="payment_status" id="payment_status" class="form-control"
                                        style="width: 150px; margin-left: 10px;">
                                        <option value="">All Status</option>
                                        <option value="due" {{ request('payment_status') == 'due' ? 'selected' : '' }}>Due
                                        </option>
                                        <option value="advance" {{ request('payment_status') == 'advance' ? 'selected' : '' }}>Advance</option>
                                    </select>
                                </div>

                                <div class="form-group mb-2">
                                    <label for="start_date" class="sr-only">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date"
                                        placeholder="Start Date" value="{{ request('start_date') }}" style="width: 300px;"
                                        tooltip="Start Date">
                                </div>
                                <div class="form-group mb-2">
                                    <label for="end_date" class="sr-only">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date"
                                        placeholder="End Date" value="{{ request('end_date') ?? date('Y-m-d') }}"
                                        style="width: 300px;" tooltip="End Date">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm mb-2" style="margin-left: 10px;"
                                    tooltip="Search"><i class="fa fa-filter"></i> Search</button>
                                <a href="{{ route('admin.report.customer_report') }}" class="btn btn-danger btn-sm mb-2"
                                    style="margin-left: 5px;" tooltip="Clear"><i class="fa fa-refresh"></i> Clear</a>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <div id="CusData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                            <table
                                class="table table-bordered table-condensed table-hover table-striped reports-table dataTable"
                                aria-describedby="CusData_info">
                                <thead>
                                    <tr class="primary" role="row">
                                        <th> SL</th>
                                        <th> Name</th>
                                        <th>Warehouse</th>
                                        <th>Phone & Email</th>
                                        <th>Total Sales</th>
                                        <th>Total Amount</th>
                                        <th>Return</th>
                                        <th> Paid</th>
                                        <th> Due</th>
                                        <th> Advance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                @php
                                    $total_sales = 0;
                                    $grand_total_amount = 0;
                                    $return_total_amount = 0;
                                    $paid_total_amount = 0;
                                    $total_due = 0;
                                    $total_advance = 0;
                                @endphp
                                <tbody>
                                    @foreach ($data['customer_report'] as $item)
                                        <tr>
                                            <td>{{ $data['customer_report']->firstItem() + $loop->index }}</td>
                                            <td class="">{{ ucfirst($item->name) }}</td>
                                            @php
                                                $bal = $data['balances'][$item->id] ?? null;
                                                $row_qty = $bal['qty'] ?? 0;
                                                $row_sales = $bal['sales'] ?? 0;
                                                $row_return = $bal['returns'] ?? 0;
                                                $row_paid = $bal['payments'] ?? 0;
                                                $due = $bal['due'] ?? 0;
                                                $advance = $bal['advance'] ?? 0;
                                                $total_sales += $row_qty;
                                                $grand_total_amount += $row_sales;
                                                $return_total_amount += $row_return;
                                                $paid_total_amount += $row_paid;
                                                $total_due += $due;
                                                $total_advance += $advance;
                                            @endphp
                                            <td class="">{{ $bal['warehouse_names'] ?? 'N/A' }}</td>
                                            <td class="text-center"> <i class="fa fa-phone"></i>
                                                {{ $item->phone ? $item->phone : 'N/A' }} <br>
                                                <i class="fa fa-envelope"></i> {{ $item->email ? $item->email : 'N/A' }}
                                            </td>
                                            <td class="text-right">{{ number_format($row_qty, 2) }}</td>
                                            <td class="text-right">{{ number_format($row_sales, 2) }}</td>
                                            <td class="text-right">{{ number_format($row_return, 2) }}</td>
                                            <td class="text-right">{{ number_format($row_paid, 2) }}</td>
                                            <td class="text-right">{{ number_format($due, 2) }}</td>
                                            <td class="text-right">{{ number_format($advance, 2) }}</td>
                                            <td class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">
                                                        Actions <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.customer.details', $item->id) }}">
                                                                <i class="fa fa-file-text-o"></i> View Report
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.customer.sale_products_report', $item->id) }}">
                                                                <i class="fa fa-list"></i> Sales Products List
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="4">Total :</th>
                                        <th class="text-right">{{ number_format($total_sales, 2) }}</th>
                                        <th class="text-right">{{ number_format($grand_total_amount, 2) }}</th>
                                        <th class="text-right">{{ number_format($return_total_amount, 2) }}</th>
                                        <th class="text-right">{{ number_format($paid_total_amount, 2) }}</th>
                                        <th class="text-right">{{ number_format($total_due, 2) }}</th>
                                        <th class="text-right">{{ number_format($total_advance, 2) }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['customer_report']->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
        @hasanyrole('SuperAdmin')
        <div class="row">
            <div class="col-sm-12">
                <table class="table table-bordered table-hover table-striped reports-table">
                    <thead>
                        <tr class="info">
                            <th class="text-center">#</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Sales Total (TK)</th>
                            <th class="text-center">Return (TK)</th>
                            <th class="text-center">Paid Amount (TK)</th>
                            <th class="text-center">Due (TK)</th>
                            <th class="text-center">Advance (TK)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-center">TOTAL</th>
                            <th class="text-center">{{ number_format($total_sales_qty, 2) }}</th>
                            <th class="text-center">{{ number_format($grand_total_sales, 2) }}</th>
                            <th class="text-center">{{ number_format($grand_total_return, 2) }}</th>
                            <th class="text-center">{{ number_format($grand_total_payment, 2) }}</th>
                            <th class="text-center">{{ number_format($grand_total_due, 2) }}</th>
                            <th class="text-center">{{ number_format($grand_total_advance, 2) }}</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @endhasanyrole
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.customer-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function () {
            html2canvas($('.customer-table'), {
                onrendered: function (canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'customer-report.jpg';
                    a.click();
                }
            });
        });
        $(document).ready(function () {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
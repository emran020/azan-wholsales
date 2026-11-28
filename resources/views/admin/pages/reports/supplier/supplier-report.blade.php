@extends('admin.layouts.master')
@section('title')
    Supplier Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Supplier Report</a></li>
                <li class="active">Supplier Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box supplier-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-users"></i>Suppliers ({{ $data['supplier_report']->total() }})</h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_supplier_report_pdf', request()->all()) }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_supplier_report_excel', request()->all()) }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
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
                            <form action="{{ route('admin.report.supplier_report') }}" method="GET" class="form-inline mb-4" style="margin-bottom: 20px;">
                                <div class="form-group mb-2">
                                    <label for="search_text" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search_text" name="search_text" placeholder="Search by Name, Phone or Email" value="{{ request('search_text') }}" style="width: 300px;" tooltip="Search by Name, Phone or Email">
                                </div>
                                <div class="form-group mb-2">
                                    <label for="payment_status" class="sr-only">Payment Status</label>
                                    <select name="payment_status" id="payment_status" class="form-control" style="width: 250px;" tooltip="Payment Status">
                                        <option value="">All</option>
                                        <option value="due" {{ request('payment_status') == 'due' ? 'selected' : '' }}>Due</option>
                                        <option value="advance" {{ request('payment_status') == 'advance' ? 'selected' : '' }}>Advance</option>
                                    </select>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="start_date" class="sr-only">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" placeholder="Start Date" value="{{ request('start_date') }}" style="width: 300px;" tooltip="Start Date">
                                </div>
                                <div class="form-group mb-2">
                                    <label for="end_date" class="sr-only">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" placeholder="End Date" value="{{ request('end_date') ?? date('Y-m-d') }}" style="width: 300px;" tooltip="End Date">
                                </div>
                                <button type="submit" class="btn btn-primary mb-2" style="margin-left: 10px;" tooltip="Search">Search</button>
                                <a href="{{ route('admin.report.supplier_report') }}" class="btn btn-default mb-2" style="margin-left: 5px;" tooltip="Clear">Clear</a>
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
                                        <th>Phone</th>
                                        <th>Email Address</th>
                                        <th>Total Purchase</th>
                                        <th>Total Qty</th>
                                        <th>Total Amount</th>
                                        <th> Paid</th>
                                        <th> Due Amount</th>
                                        <th> Advance Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                @php
                                    $total_purchase = 0;
                                    $total_purchase_qty = 0;
                                    $grand_total_amount = 0;
                                    $paid_total_amount = 0;
                                    $total_due = 0;
                                    $total_advance = 0;
                                @endphp
                                <tbody>
                                    @foreach ($data['supplier_report'] as $item)
                                        @php
                                            $net_amount = ($item->total_amount_sum ?? 0) - ($item->discount_amount_sum ?? 0) - ($item->total_return_sum ?? 0);
                                            $paid_amount = $item->total_paid_sum ?? 0;
                                            $balance_amount = $net_amount - $paid_amount;
                                        @endphp
                                        <tr>
                                            <td class="">
                                                {{ $data['supplier_report']->firstItem() + $loop->index }}</td>
                                            <td class="">
                                                {{ $item->name ? ucfirst($item->name) : '' }}</td>
                                            <td class="text-right">{{ $item->phone ? $item->phone : '' }}
                                            </td>
                                            <td class="text-right">{{ $item->email ? $item->email : '' }}
                                            </td>
                                            <td class="text-right">
                                                {{ $item->total_purchases ?? 0 }}
                                                @php
                                                    $total_purchase += ($item->total_purchases ?? 0);
                                                @endphp
                                            </td>
                                            <td class="text-right">
                                                @php
                                                    $net_qty = ($item->total_purchase_qty ?? 0) - ($item->total_purchase_return_qty ?? 0);
                                                @endphp
                                                {{ $net_qty }}
                                                @php
                                                    $total_purchase_qty += $net_qty;
                                                @endphp
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($net_amount, 2) }}
                                                @php
                                                    $grand_total_amount += $net_amount;
                                                @endphp
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($paid_amount, 2) }}
                                                @php
                                                    $paid_total_amount += $paid_amount;
                                                @endphp
                                            </td>
                                            <td class="text-right {{ $balance_amount >= 0 ? 'text-success' : '' }}">
                                                @if ($balance_amount >= 0)
                                                    {{ number_format($balance_amount, 2) }}
                                                    @php $total_due += $balance_amount; @endphp
                                                @else
                                                    0.00
                                                @endif
                                            </td>
                                            <td class="text-right {{ $balance_amount < 0 ? 'text-danger' : '' }}">
                                                @if ($balance_amount < 0)
                                                    {{ number_format(abs($balance_amount), 2) }}
                                                    @php $total_advance += abs($balance_amount); @endphp
                                                @else
                                                    0.00
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a class="tip" title=""
                                                    href="{{ route('admin.supplier.details', $item->id) }}"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View
                                                        Report</span></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="4">Total :</th>
                                        <th class="text-right"> {{ $total_purchase }}
                                        </th>
                                        <th class="text-right"> {{ $total_purchase_qty }}
                                        </th>
                                        <th class="text-right">
                                            {{ $grand_total_amount }}
                                        </th>
                                        <th class="text-right">
                                            {{ $paid_total_amount }}
                                        </th>
                                        <th class="text-right">
                                            {{ number_format($total_due, 2) }}
                                        </th>
                                        <th class="text-right">
                                            {{ number_format($total_advance, 2) }}
                                        </th>
                                        <th class="text-right"></th>
                                    </tr>
                                </tfoot>
                            </table>
                           <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['supplier_report']->links() }}</div>
                    </div>
                        </div>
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
                                    <th class="text-center">Purchase Count</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Purchase Total (TK)</th>
                                    <th class="text-center">Paid Amount (TK)</th>
                                    <th class="text-center">Due Amount (TK)</th>
                                    <th class="text-center">Advance Amount (TK)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th class="text-center">TOTAL</th>
                                    <th class="text-center">{{ number_format($grand_total_purchase_count, 2) }}</th>
                                    <th class="text-center">{{ number_format($grand_total_purchase_qty, 2) }}</th>
                                    <th class="text-center">{{ number_format($grand_total_purchase, 2) }}</th>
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
        //         html2canvas($('.supplier-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.supplier-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'supplier-report.jpg';
                    a.click();
                }
            });
        });
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush

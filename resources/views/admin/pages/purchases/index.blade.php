@extends('admin.layouts.master')
@section('title')
    Purchase List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchases</a></li>
                <li class="active">Purchase List</li>
                <li class="right_log hidden-xs">

                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-star">
                </i>Purchases (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                                data-placement="left" title="" data-original-title="Actions"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('purchase-create')
                            <li><a href="{{ route('admin.purchase.create') }}"><i class="fa fa-plus"></i>Add
                                    Purchase</a>
                            </li>
                            @endcan
                            <li><a href="#"><i class="fa fa-file-excel-o"></i> Export
                                    to Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                        </ul>
                    </li>
                    {{-- <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.purchase.index') }}">
                                    <i class="fa fa-building-o">
                                    </i> All Warehouses
                                </a>
                            </li>
                            <li class="divider">
                            </li>
                            @foreach ($warehouses as $item)
                                <li>
                                    <a href="{{ route('admin.purchase.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building">
                                        </i>{{ ucfirst($item->name) }}
                                    </a>
                                </li>
                            @endforeach

                        </ul>
                    </li> --}}
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="mobile-responsive-table">
                        <form id="filter-form" action="{{ route('admin.purchase.index') }}" method="GET">
                            <table class="table">
                                <th style="width: 15%; min-width: 100px">
                                    <select name="per_page" id="per_page" class="form-control">
                                        <option value="">Select One</option>
                                        <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </th>
                                <th> </th>
                                <th style="width: 15%; min-width: 150px">
                                    <select name="warehouse_id" id="warehouse_id" class="form-control">
                                        <option value="">Select Warehouse</option>
                                        @forelse ($warehouses as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $warehouse_id ? 'selected' : '' }}>
                                                {{ ucfirst($item->name) }}
                                            </option>
                                        @empty
                                            <option value="">Data not Found!</option>
                                        @endforelse
                                        </option>
                                    </select>
                                </th>
                                <th style="width: 15%;  min-width: 150px">
                                    <select name="supplier_id" id="supplier_id" class="form-control">
                                        <option value="">Select Supplier</option>
                                        @forelse ($suppliers as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $supplier_id ? 'selected' : '' }}> {{ $item->name }}
                                            </option>
                                        @empty
                                            <option value="">Data not Found!</option>
                                        @endforelse
                                    </select>
                                </th>

                                <th style="width: 20%">
                                    <input type="date" name="start_date" id="start_date" class="form-control validate"
                                        value="{{ request()->start_date != null ? request()->start_date : '' }}">
                                </th>

                                <th>
                                    To
                                </th>
                                <th style="width: 20%">
                                    <input type="date" name="end_date" id="end_date" class="form-control"
                                        value="{{ request()->end_date != null ? request()->end_date : date('Y-m-d') }}">
                                </th>
                                <th style="width: 20%; min-width: 150px">
                                    <input type="text" id="keyword" name="keyword" class="form-control"
                                        placeholder="Search" value="{{ request()->keyword }}">
                                </th>
                            </table>
                        </form>

                        <table id="examplee"
                            class="table table-bordered table-hover table-striped reports-table table-condensed">
                            <thead>
                                <tr class="active" role="row">
                                    <th>SL</th>
                                    <th> Date </th>
                                    <th> ID </th>
                                    <th> Reference No </th>
                                    <th> Warehouse </th>
                                    <th> Supplier </th>
                                    <th> Purchase Status </th>
                                    <th>Quantity</th>
                                    <th> Sub Total </th>
                                    <th> Discount </th>
                                    <th> Grand Total </th>
                                    <!-- <th> Paid </th>
                                    <th> Due </th>
                                    <th> Payment Status </th> -->
                                    <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1"
                                        colspan="1" aria-label="Actions">Actions
                                    </th>
                                </tr>
                            </thead>

                            @php
                                $total_quantity = 0;
                                $total_purchase = 0;
                                $total_paid = 0;
                                $total_discount = 0;
                                $total_grand_purchase = 0;
                            @endphp
                            <tbody role="alert" aria-live="polite" aria-relevant="all">

                                @foreach ($purchases as $purchase)
                                    <tr>
                                        <td>
                                            {{-- @php
                                                $i = $purchases->perPage() * ($purchases->currentPage() - 1);
                                            @endphp
                                            {{ $i }}
                                            {{ $loop->iteration + $i }} --}}

                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $purchase->purchase_date }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $extrastr = $purchase->id;
                                                if (strlen($purchase->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($purchase->id)));
                                                }
                                            @endphp
                                            PRS-{{ date('Ymd', strtotime($purchase->purchase_date)) . '-' . $extrastr . $purchase->id }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $purchase->reference_no }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ ucfirst($purchase->warehouse->name) }} </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>Company: </strong> {{ $purchase->supplier->company }} <br>
                                            <strong>Phone: </strong> {{ $purchase->supplier->phone }} <br>
                                            <strong>Address: </strong> {{ $purchase->supplier->address }}
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-center">
                                                @if ($purchase->status == 0)
                                                    <span class="row_status label label-danger">{{ 'Returned' }}</span>
                                                @elseif($purchase->status == 1)
                                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                                @elseif($purchase->status == 2)
                                                    <span class="row_status label label-warning">
                                                        {{ 'Partial Returned' }}</span>
                                                @elseif($purchase->status == 3)
                                                    <span
                                                        class="row_status label label-success">{{ 'Received' }}</span>
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_qty }}</strong>
                                            </div>
                                            @php
                                                $total_quantity += $purchase->total_qty;
                                                $total_purchase += $purchase->total_amount;
                                                $total_paid += $purchase->paid;
                                                $total_discount += $purchase->discount_amount;
                                                $total_grand_purchase +=
                                                    $purchase->total_amount - $purchase->discount_amount;
                                            @endphp
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->discount_amount }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount - $purchase->discount_amount }}</strong>
                                            </div>
                                        </td>
                                        <!-- <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right"> <strong>{{ $purchase->paid }}</strong>
                                            </div>
                                        </td> -->
                                        <!-- <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount - $purchase->discount_amount - $purchase->paid }}</strong>
                                            </div>
                                        </td> -->
                                        <!-- <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-center">

                                                @if ($purchase->payment_status == 1)
                                                    <span
                                                        class="payment_status label label-success">{{ 'Paid' }}</span>
                                                @elseif($purchase->payment_status == 2)
                                                    <span
                                                        class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                @else
                                                    <span
                                                        class="payment_status label label-danger">{{ 'Due' }}</span>
                                                @endif

                                            </div>
                                        </td> -->
                                        <td class="">
                                            <div class="text-center">
                                                @include('admin.pages.purchases.partials.actions')
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="7" class="text-right">Total=</td>
                                    <td class="text-right">{{ $total_quantity }}</td>
                                    <td class="text-right">{{ $total_purchase }}</td>
                                    <td class="text-right">{{ $total_discount }}</td>
                                    <td class="text-right">{{ $total_grand_purchase }}</td>
                                    <!-- <td class="text-right">{{ $total_paid }}</td>
                                    <td class="text-right">{{ $total_purchase - $total_discount - $total_paid }}</td> -->
                                </tr>
                            </tfoot>
                        </table>


                        @hasanyrole('SuperAdmin')
                            <div>
                                <table class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Sub Total (TK)</th>
                                            <th class="text-center">Discount Total (TK)</th>
                                            <th class="text-center">Grand Total (TK)</th>
                                            <!-- <th class="text-center">Paid (TK)</th>
                                            <th class="text-center">Due (TK)</th> -->
                                        </tr>
                                    </thead>
                                    @php
                                        $report_quantity = 0;
                                        $report_total_amount = 0;
                                        $report_total_paid = 0;
                                        $report_total_discount_amount = 0;
                                        $report_total_net_amount = 0;
                                        $report_total_due = 0;
                                    @endphp
                                    @foreach ($total_data as $report_data)
                                        @php
                                            $report_quantity += $report_data->total_qty;
                                            $report_total_amount += $report_data->total_amount;
                                            $report_total_paid += $report_data->paid;
                                            $report_total_discount_amount += $report_data->discount_amount;
                                            $report_total_net_amount =
                                                $report_total_amount - $report_total_discount_amount;
                                            $report_total_due =
                                                $report_total_amount -
                                                $report_total_discount_amount -
                                                $report_total_paid;

                                        @endphp
                                    @endforeach
                                    <tbody>
                                        <tr>
                                            <th>TOTAL</th>
                                            <th class="text-center">{{ $report_quantity }}</th>
                                            <th class="text-center">{{ number_format($report_total_amount, 2) }}</th>
                                            <th class="text-center">{{ number_format($report_total_discount_amount, 2) }}</th>
                                            <th class="text-center">{{ number_format($report_total_net_amount, 2) }}</th>
                                            <!-- <th class="text-center">{{ number_format($report_total_paid, 2) }}</th>
                                            <th class="text-center"> {{ number_format($report_total_due, 2) }}</th> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endhasanyrole

                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $purchases->links() }}</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.purchases.partials.action-modals')

@endsection
@push('scripts')
    @include('admin.pages.purchases.partials.action-scripts')
    <script>
        $(document).ready(function() {
            $('#filter-form select, #filter-form input[type="date"]').on('keydown', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $('#filter-form').submit();
                }
            });
        });

        function getProductsByFilter() { $('#filter-form').submit(); }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush

@extends('admin.layouts.master')
@section('title')
    Sales Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Report</a></li>
                <li class="active">Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Report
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
                                    <i class="fa fa-plus"></i> Add/Update Sales Report by CSV </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.excel') }}" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Download to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.pdf') }}" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o
                                    "></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Sales Report </a>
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
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Order Id</th>
                                    <th>Date</th>
                                    <th>Warehouse</th>
                                    <th>Sold By</th>
                                    <th>Sold To</th>
                                    <th>Payment Type</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Discount</th>
                                    <th>Shipping Charge</th>
                                    <th>Tax</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sub_total = null;
                                    $quantity = null;
                                    $discounts = null;
                                    $shipping_charge = null;
                                    $tax = null;
                                    $grand_total = null;
                                @endphp
                                @forelse ($data as $item)
                                    <tr>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $loop->iteration }}</td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                }else{
                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                }
                                            @endphp
                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->order_date }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->user ? ucfirst($item->user->name) : '' }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->customer ? ucfirst($item->customer->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->payment_status == 2)
                                                <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1)
                                                <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->total_qty }}
                                            @php
                                                $quantity += $item->total_qty;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ number_format($item->sub_total, 2) }}
                                            @php
                                                $sub_total += $item->sub_total;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->order_discount }}
                                            @php
                                                $discounts += $item->order_discount;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->shipping_charge }}
                                            @php
                                                $shipping_charge += $item->shipping_charge;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->taxes_value }}
                                            @php
                                                $tax += $item->taxes_value;
                                            @endphp
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ number_format($item->grand_total, 2) }}
                                            @php
                                                $grand_total += $item->grand_total;
                                            @endphp
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <th class="text-center" colspan="13">Data Not Found</th>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($sub_total, 2) }}</th>
                                    <th class="text-right">{{ $discounts }}</th>
                                    <th class="text-right">{{ $shipping_charge }}</th>
                                    <th class="text-right">{{ $tax }}</th>
                                    <th class="text-right">{{ number_format($grand_total, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <span id="details_content"></span>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            function saleDetails(saletId) {
                // console.log(saletId);
                $.ajax({
                        url: '{{ route('admin.sales.modal', ':ID') }}'.replace(':ID', saletId),
                        type: 'GET',
                        data: {
                            id: saletId
                        },

                    })

                    .done(function(data) {

                        $("#details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }
        </script>
    @endpush
@endsection

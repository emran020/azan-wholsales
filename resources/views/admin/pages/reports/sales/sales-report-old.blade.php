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
    <div class="box sale-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Report
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.salesExcel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.salesPdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')
                    <div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

                        <form action="{{ route('admin.report.sale_report') }}" method="GET">
                            <input type="hidden" name="search" value="1">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse </label>
                                        <select name="warehouse_id" id="warehouse_id" class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="form-control validate" value="{{ request()->start_date }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" id="end_date" class="form-control"
                                            value="{{ request()->end_date ?? date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="order_status">Sale Type </label>
                                        <select name="order_status" id="order_status" class="form-control">
                                            <option value="">All</option>
                                            <option value="0" {{request()->order_status == '0' ? 'selected' : '' }}>Cancel</option>
                                            <option value="1" {{request()->order_status == '1' ? 'selected' : '' }}>Pending</option>
                                            <option value="2" {{request()->order_status == '2' ? 'selected' : '' }}>Confirm</option>
                                            <option value="3" {{request()->order_status == '3' ? 'selected' : '' }}>Hold</option>
                                            <option value="4" {{request()->order_status == '4' ? 'selected' : '' }} >Shipped</option>
                                            <option value="5" {{request()->order_status == '5' ? 'selected' : '' }}>Delivered</option>
                                            <option value="6" {{request()->order_status == '6' ? 'selected' : '' }}>Partial Delivered</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Warehouse</th>
                                    <th>Sold By</th>
                                    <th>Sold To</th>
                                    <th>Order</th>
                                    <th>Payment</th>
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
                                            } @endphp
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
                                            @if ($item->order_status == 0)
                                                <span class="label label-danger">{{ 'Canceled' }}</span>
                                            @elseif ($item->order_status == 1)
                                                <span class="label label-info">{{ 'Pending' }}</span>
                                            @elseif ($item->order_status == 2)
                                                <span class="label label-info">{{ 'Confirm' }}</span>
                                            @elseif ($item->order_status == 3)
                                                <span class="label label-info">{{ 'Hold' }}</span>
                                            @elseif ($item->order_status == 4)
                                                <span class="label label-info">{{ 'Shipped' }}</span>
                                            @elseif ($item->order_status == 5)
                                                <span class="label label-success">{{ 'Delivered' }}</span>
                                            @elseif ($item->order_status == 6)
                                                <span class="label label-warning">{{ 'Partial-Delivered' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->payment_status == 2)
                                                <span class="label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1)
                                                <span class="label label-success">{{ 'Paid' }}</span>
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
                                    <th colspan="8">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($sub_total, 2) }}</th>
                                    <th class="text-right">{{ $discounts }}</th>
                                    <th class="text-right">{{ $shipping_charge }}</th>
                                    <th class="text-right">{{ $tax }}</th>
                                    <th class="text-right">{{ number_format($grand_total, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
                        </div>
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
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                // $('#form').hide();
                $('.toggle_down').click(function() {
                    $("#form").slideDown();
                    return false;
                });
                $('.toggle_up').click(function() {
                    $("#form").slideUp();
                    return false;
                });
            });
            // $(document).ready(function() {
            //     $('#image').click(function(event) {
            //         event.preventDefault();
            //         html2canvas($('.sale-table'), {
            //             onrendered: function(canvas) {
            //                 openImg(canvas.toDataURL());
            //             }
            //         });
            //         return false;
            //     });
            // });
            $('#image').click(function() {
                html2canvas($('.sale-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'sale-report.jpg';
                        a.click();
                    }
                });
            });

            // $(document).ready(function() {
            // var table = $('#example').DataTable({
            // responsive: true
            // });


            // });
        </script>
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
@push('scripts')
@endpush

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
                <li class="active">Item Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box sale-item-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i> Item Sales Report xxx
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
                                <a href="{{ route('admin.report.item_excel') }}" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Download to Excel file </a>

                            </li>
                            <li>
                                <a href="{{ route('admin.report.item_pdf') }}" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o
                                    "></i> Download to Pdf
                                    file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete Sales Item Report </a>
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
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Order Item</th>
                                    <th>Date</th>
                                    <th>Product Name</th>
                                    <th>Customer</th>
                                    <th>Brand</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Discount</th>
                                    <th>Tax</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = null;
                                    $unit_price = null;
                                    $total_discount = null;
                                    $tax = null;
                                    $total_amount = null;
                                @endphp
                                @forelse ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @php
                                                $extrastr = $item->order->id;
                                                if (strlen($item->order->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                                                }else{
                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->order->id)));
                                                }
                                            @endphp
                                            ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
                                        </td>
                                        <td>{{ $item->created_at }}</td>
                                        <td>{{ $item->product_name }}</td>
                                        <td>
                                            @if ($item->product)
                                                {{ $item->product->brand ? $item->product->brand->brand_name : '' }}
                                            @endif
                                        </td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td>{{ $item->order->name }}</td>
                                        <td class="text-right">
                                            {{ $item->quantity }}
                                            @php
                                                $quantity += $item->quantity;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->unit_price }}
                                            @php
                                                $unit_price += $item->unit_price;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->unit_price }}
                                            @php
                                                $total_discount += $item->unit_price;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->taxes_value }}
                                            @php
                                                $tax += $item->taxes_value;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ number_format($item->total_amount, 2) }}
                                            @php
                                                $total_amount += $item->total_amount;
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
                                    <th class="text-right">{{ number_format($unit_price, 2) }}</th>
                                    <th class="text-right">{{ number_format($total_discount, 2) }}</th>
                                    <th class="text-right">{{ number_format($tax, 2) }}</th>
                                    <th class="text-right">{{ number_format($total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#form').hide();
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
            //         html2canvas($('.sale-item-table'), {
            //             onrendered: function(canvas) {
            //                 openImg(canvas.toDataURL());
            //             }
            //         });
            //         return false;
            //     });
            // });
            $('#image').click(function() {
                html2canvas($('.sale-item-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'sale-item-report.jpg';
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
@endsection

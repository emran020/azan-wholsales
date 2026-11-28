@extends('admin.layouts.master')
@section('title')
    Inventory Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Inventory Report</a></li>
                <li class="active">Add Inventory Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Inventory Report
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
                                    <i class="fa fa-plus"></i> Add/Update Inventory Report by CSV </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.inventory.export', $warehouseId) }}">
                                    <i class="fa fa-file-excel-o"></i> Download to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.inventory.pdf', $warehouseId) }}">
                                    <i class="fa fa-file-pdf-o
                                        "></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Inventory Report </a>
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
                        <div class="col-lg-4">
                            @if ($warehouse != 'All')
                                <strong>Warehouse: {{ ucfirst($warehouse->name) }}</strong>
                            @else
                                <strong>Warehouse: All</strong>
                            @endif

                        </div>
                        <div class="col-lg-4 text-center"><strong>Inventory Summery</strong></div>
                        <div class="col-lg-4 text-right"><strong>Date: {{ date('Y-m-d H:m A') }}</strong></div>
                    </div>
                    <hr>
                    <div class="row">

                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Product SKU</th>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Color</th>
                                    <th>Size</th>
                                    <th>Warehouse</th>
                                    <th>Sale Price</th>
                                    <th>Cost Price</th>
                                    <th>Wholesale Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            @php
                                $total_quantity = 0;
                                $total_price = 0;
                            @endphp
                            <tbody>
                                @foreach ($products as $item)

                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->product->sku }}</td>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                                        <td class="text-center">
                                            {{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                                        <td class="text-center">
                                            {{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                                        <td>{{ ucfirst($item->warehouse->name) }}</td>
                                        <td class="text-right">{{ $item->price }}</td>
                                        <td class="text-right">{{ $item->product->cost_price }}</td>
                                        <td class="text-right">{{ $item->product->wholesale_price }}</td>
                                        <td class="text-right">{{ $item->quantity }}</td>
                                        <td class="text-right">
                                            {{ number_format($item->product->cost_price * $item->quantity, 2) }}</td>
                                    </tr>

                                    @php
                                        $total_quantity += $item->quantity;
                                        $total_price += $item->quantity * $item->product->cost_price;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="8" class="text-right">Total:</th>
                                    <th></th>
                                    <th class="text-right">{{ $total_quantity }}</th>
                                    <th class="text-right">{{ number_format($total_price, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- {{ $products->links()}} --}}
                    </div>
                    <br>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function () {
                var table = $('#example').DataTable({
                    responsive: true,
                    buttons: [
                        'copy', 'excel', 'pdf'
                    ]
                });


            });
        </script>
    @endpush
@endsection
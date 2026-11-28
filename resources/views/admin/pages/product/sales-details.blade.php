@extends('admin.layouts.master')
@section('title')
    Sales Details Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Details Report</a></li>
                <li class="active">Add Sales Details Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>{{ $data['product']->name }}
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
                                    <i class="fa fa-plus"></i> Add/Update Sales Details Report by CSV </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.sales.sales_excel') }}" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Download to Excel file </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.sales.sales_pdf') }}" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o"></i> Download to Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete Sales Details Report </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-xs-12">
            <div class="row">
                <div class="col-xs-4 col-xs-offset-1">
                    @if ($data['product'])
                        @php
                            $salesFeatureImage = $data['product']->resolveFeatureImage();
                        @endphp
                        @if ($salesFeatureImage)
                            <img src="{{ $salesFeatureImage['url'] }}"
                                alt="" style="width:300px; height:300px;">
                        @else
                            <img src="{{ asset('admin/images') }}/product-img.jpg" alt=""
                                style="width:300px; height:300px;">
                        @endif
                    @else
                        <img src="" alt="No Images Found">
                    @endif

                    <div class="padding10">
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="col-xs-6">

                    <h3 class="bold">Product</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-condensed dfTable three-columns">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Color</th>
                                    <th>Size</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @forelse ($data['order_item'] as $item)
                                    @if ($i == 1)
                                        <tr>
                                            <td>{{ $item->product_name }}</td>
                                            <td class="text-center">
                                                @if ($item->product)
                                                {{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                                                @endif
                                            <td class="text-center">
                                                @if ($item->product)
                                                {{ $item->product->productColor ? $item->product->productColor->name : '' }}
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($item->product)
                                                {{ $item->product->productSize ? $item->product->productSize->name : '' }}
                                                @endif
                                            </td>
                                        </tr>
                                        @php
                                            $i = 2;
                                        @endphp
                                    @endif

                                @empty
                                    <tr>
                                        <th class="text-center" colspan="4">Product Not Found!</th>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')


                    <div class="row">
                        {{-- {{ $data }} --}}
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Sale Date</th>
                                    <th>Order Id</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th>
                                    <th>Cost Price</th>
                                    <th>Unit Price</th>
                                    <th>Discount</th>
                                    <th>Total Cost Price</th>
                                    <th>Total Sale Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = null;
                                    $cost_price = null;
                                    $unit_price = null;
                                    $discount = null;
                                    $grand_total_cost = null;
                                    $grand_total_sale = null;
                                @endphp
                                @forelse ($data['order_item'] as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $item->created_at }}</td>
                                        <td class="text-center">
                                            @if ($item->product_order_id)
                                                @php
                                                    $extrastr = $item->product_order_id;
                                                    if (strlen($item->product_order_id) < 6) {
                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->product_order_id)));
                                                    }
                                                @endphp
                                                ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->product_order_id }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->order)
                                                {{ $item->order->warehouse ? ucfirst($item->order->warehouse->name) : '' }}
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            {{ $item->quantity }}
                                            @php
                                                $quantity += $item->quantity;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->cost_price }}
                                            @php
                                                $cost_price += $item->cost_price;
                                            @endphp
                                        </td>

                                        <td class="text-right">
                                            {{ $item->unit_price }}
                                            @php
                                                $unit_price += $item->unit_price;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $item->total_discount }}
                                            @php
                                                $discount += $item->total_discount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            @php
                                                $total_cost_price = $item->quantity * $item->cost_price;
                                                $grand_total_cost += $total_cost_price;
                                            @endphp
                                            {{ number_format($total_cost_price, 2) }}
                                        </td>
                                        <td class="text-right">
                                            @php
                                                $total_sale_price = ($item->unit_price - $item->total_discount) * $item->quantity;
                                                $grand_total_sale += $total_sale_price;
                                            @endphp
                                            {{ number_format($total_sale_price, 2) }}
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
                                    <th class="text-center" colspan="4">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($cost_price, 2) }}</th>
                                    <th class="text-right">{{ number_format($unit_price, 2) }}</th>
                                    <th class="text-right">{{ number_format($discount, 2) }}</th>
                                    <th class="text-right">{{ number_format($grand_total_cost, 2) }}</th>
                                    <th class="text-right">{{ number_format($grand_total_sale, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- {{  $products->links()}} --}}
                    </div>
                    <br>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            //         if ( window.history.replaceState ) {
            //     window.history.replaceState( null, null, window.location.href );
            // }
        </script>
    @endpush
@endsection

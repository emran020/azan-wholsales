@extends('admin.layouts.master')
@section('title')
    Group Product List
@endsection
@push('styles')
    <style>
        .breadcrumb {
            height: auto !important;
            min-height: 40px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }

        .breadcrumb li.active {
            word-break: break-word;
            white-space: normal;
        }

        .breadcrumb li.right_log {
            margin-left: auto;
        }

        .box .box-header {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            height: auto !important;
            min-height: 40px;
        }

        .box .box-header h2.blue {
            float: none !important;
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            margin: 0 !important;
            padding: 8px 15px 8px 0 !important;
            line-height: 1.35;
            word-break: break-word;
            white-space: normal;
        }

        .box .box-header h2.blue i {
            margin: -8px 15px -8px 0 !important;
            height: auto !important;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .box .box-header .box-icon {
            float: none !important;
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }

        .dfTable {
            table-layout: fixed;
            width: 100%;
        }

        .dfTable td:first-child {
            width: 30%;
            word-break: break-word;
            white-space: normal !important;
        }

        .dfTable td:last-child {
            width: 70%;
            word-break: break-word;
            white-space: normal !important;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Products</a></li>
                <li class="active" title="{{ $data['product_details']->name }}">{{ $data['product_details']->name }}</li>
                <li class="right_log hidden-xs">Your IP Address ::1 <span class="hidden-sm">( Last login at:
                        17/03/2022 18:09 )</span></li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <ul id="myTab" class="nav nav-tabs">
                <li class=""><a href="#details" class="tab-grey">Product Details</a></li>
                <li class="active"><a href="#sales" class="tab-grey">Sales</a></li>
                <li class=""><a href="#return" class="tab-grey">Return</a></li>
            </ul>

            <div class="tab-content">
                <div id="details" class="tab-pane" style="">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue" title="{{ $data['product_details']->name }}"><i class="fa-fw fa fa-folder-open"></i>
                                <b>{{ $data['product_details']->name ? $data['product_details']->name : '' }}</b>
                            </h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                                        </a>
                                        <ul class="dropdown-menu pull-right tasks-menus" role="menu"
                                            aria-labelledby="dLabel">
                                            @can('combo-products-create')
                                                <li>
                                                    <a href="{{ route('admin.products.create') }}">
                                                        <i class="fa fa-plus"></i> Add Combo Product </a>
                                                </li>
                                            @endcan
                                            <li>
                                                <a href="admin/system_settings/import_categories" data-toggle="modal"
                                                    data-target="#myModal">
                                                    <i class="fa fa-plus"></i> Import Product
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" id="excel" data-action="export_excel">
                                                    <i class="fa fa-file-excel-o"></i> Export to
                                                    Excel file </a>
                                            </li>
                                            <li class="divider"></li>
                                            @can('combo-products-delete')
                                                <li>
                                                    <a href="#" id="delete" data-action="delete">
                                                        <i class="fa fa-trash-o"></i> Delete
                                                        Products </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="row">
                                    <div class="col-xs-5">
                                        @php
                                            $detailFeatureImage = $data['product_details']->resolveFeatureImage();
                                            $detailGalleryImages = $data['product_details']->resolveGalleryImages();
                                        @endphp
                                        @if ($detailFeatureImage)
                                            <img id="pr-image"
                                                src="{{ $detailFeatureImage['url'] }}"
                                                alt="Product-Image" class="img-responsive img-thumbnail">
                                        @endif
                                        <div id="multiimages" class="padding10">
                                            @forelse ($detailGalleryImages as $item)
                                                <a href="{{ $item['url'] }}"
                                                    data-toggle="lightbox">
                                                    <img src="{{ $item['url'] }}"
                                                        alt="" style="width:50px; height:50px;">
                                                </a>
                                            @empty
                                            @endforelse

                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                    <div class="col-xs-7">
                                        <div class="table-responsive">
                                            <table class="table table-borderless table-striped dfTable table-right-left">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="2" style="background-color:#FFF;"></td>
                                                    </tr>
                                                    <tr>
                                                        @php
                                                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                                        @endphp
                                                        <td style="width:30%;">Barcode &amp; QRcode
                                                            {!! $generator->getBarcode($data['product_details']->sku, $generator::TYPE_CODE_128) !!} </td>
                                                        <td style="width:70%;">
                                                            {!! QrCode::size(100)->generate(route('admin.group-products.show', $data['product_details']->id)) !!}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Type</td>
                                                        <td>Combo</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Name</td>
                                                        <td>{{ $data['product_details']->name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>SKU</td>
                                                        <td>{{ $data['product_details']->sku }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Brand</td>
                                                        <td>{{ $data['product_details']->brand ? $data['product_details']->brand->brand_name : 'Brand Not Found!' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Categories</td>
                                                        <td>
                                                            @forelse ($data['product_details']->categories as $item)
                                                                @if ($item->parent)
                                                                    {{ $item->parent->name }},
                                                                @endif
                                                            @empty
                                                                Category Not Found!
                                                            @endforelse
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td> Sub Categories</td>
                                                        <td>
                                                            @forelse ($data['product_details']->categories as $item)
                                                                {{ $item->name }},
                                                            @empty
                                                                Category Not Found!
                                                            @endforelse

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>Savers Hall Price</td>
                                                        <td>
                                                            <strong>
                                                                {{ $data['product_details']->productPrice->price ?? 0 }}
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Savers Hall Offer Price</td>
                                                        <td>
                                                            <strong>
                                                                {{ $data['product_details']->productPrice->offer_price ?? 0 }}
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Eurasiasupplies Price</td>
                                                        <td>
                                                            <strong>
                                                                {{ $data['product_details']->productPrice->price_2 ?? 0 }}
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Eurasiasupplies Offer Price</td>
                                                        <td>
                                                            <strong>
                                                                {{ $data['product_details']->productPrice->offer_price_2 ?? 0 }}
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                    {{-- <tr>
                                                        <td>Warehouse Quantity</td>
                                                        <td>
                                                            @forelse ($data['product_details']->productPrices as $priceItem)
                                                                @if ($priceItem->warehouse)
                                                                    <span>{{ ucfirst($priceItem->warehouse->name) }}: <strong>{{ $priceItem->quantity ?? 0 }}</strong></span><br>
                                                                @endif
                                                            @empty
                                                                <strong>0</strong>
                                                            @endforelse
                                                        </td>
                                                    </tr> --}}


                                                    {{-- <tr>
                                                        <td>Price</td>
                                                        <td><strong> {{ $data['min_price'] }}</strong> -
                                                            <strong>{{ $data['max_price'] }} </strong>
                                                        </td>
                                                    </tr> --}}
                                                    @php
                                                        $cost_price = 0;

                                                        foreach ($data['product_details']['comboProducts'] as $item) {
                                                            $price = $item->product->cost_price;
                                                            $cost_price += $price;
                                                        }

                                                    @endphp


                                                    <tr>
                                                        <td>Cost Price</td>
                                                        <td><strong> {{ $cost_price }}</strong>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="col-xs-12">
                                        <div class="row">
                                            <div class="col-xs-12">

                                                <h3 class="bold">Under Combo Product list</h3>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped table-condensed">
                                                        <thead>
                                                            <tr>
                                                                <th>SL</th>
                                                                <th>Product Name</th>
                                                                <th>SKU</th>
                                                                <th>Brand</th>
                                                                <th>SH Price</th>
                                                                <th>EU Price</th>
                                                                <th>Stock Quantity</th>
                                                                <th>Offer Quantity</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                                $total_sh_price = 0;
                                                                $total_eu_price = 0;
                                                                $total_offer_qty = 0;
                                                            @endphp
                                                            @forelse ($data['product_details']->comboProducts as $item)
                                                                @php
                                                                    $item_sh_price = $item->product->productPrice->price ?? 0;
                                                                    $item_eu_price = $item->product->productPrice->price_2 ?? 0;
                                                                    $item_offer_qty = $item->offer_quantity ?? 1;
                                                                    $total_sh_price += $item_sh_price * $item_offer_qty;
                                                                    $total_eu_price += $item_eu_price * $item_offer_qty;
                                                                    $total_offer_qty += $item_offer_qty;
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td onclick="productDetails({{ $item->product->id }})"
                                                                        data-toggle="modal" data-target="#modalDetails"
                                                                        data-original-title="Details Product">
                                                                        {{ $item->product->name }}</td>
                                                                    <td onclick="productDetails({{ $item->product->id }})"
                                                                        data-toggle="modal" data-target="#modalDetails"
                                                                        data-original-title="Details Product">
                                                                        {{ $item->product->sku }}
                                                                    </td>
                                                                    <td onclick="productDetails({{ $item->product->id }})"
                                                                        data-toggle="modal" data-target="#modalDetails"
                                                                        data-original-title="Details Product">
                                                                        {{ $item->product->brand ? $item->product->brand->brand_name : 'No Brand Found!' }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $item_sh_price }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $item_eu_price }}
                                                                    </td>
                                                                    <td>
                                                                        @php
                                                                            $total_stock_qty = 0;
                                                                        @endphp
                                                                        @forelse ($item->product->productPrices as $priceItem)
                                                                            @if ($priceItem->warehouse)
                                                                                @php
                                                                                    $total_stock_qty += $priceItem->quantity ?? 0;
                                                                                @endphp
                                                                                <span>{{ ucfirst($priceItem->warehouse->name) }}: <b>{{ $priceItem->quantity ?? 0 }}</b></span><br>
                                                                            @endif
                                                                        @empty
                                                                            @php
                                                                                $total_stock_qty = $item->product->productPrice->quantity ?? 0;
                                                                            @endphp
                                                                        @endforelse
                                                                        <span style="border-top: 1px solid #ddd; display: block; width: 100%; margin-top: 4px; padding-top: 3px;">Total: <b>{{ $total_stock_qty }}</b></span>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $item->offer_quantity ?? 0 }}
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                Product Price Not Found!
                                                            @endforelse

                                                        </tbody>
                                                        <tfoot>
                                                            <tr style="background-color: #f9f9f9; font-weight: bold;">
                                                                <td colspan="4" class="text-right">Total:</td>
                                                                <td class="text-center">{{ $total_sh_price }}</td>
                                                                <td class="text-center">{{ $total_eu_price }}</td>
                                                                <td></td>
                                                                <td class="text-center">{{ $total_offer_qty }}</td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-xs-7">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xs-12"></div>
                                </div>

                                <div class="buttons">
                                    <div class="btn-group btn-group-justified">
                                        <div class="btn-group">
                                            <a href="#" class="tip btn btn-primary" title=""
                                                data-original-title="Print Barcode/Label">
                                                <i class="fa fa-print"></i>
                                                <span class="hidden-sm hidden-xs">Print Barcode/Label</span>
                                            </a>
                                        </div>
                                        <div class="btn-group">
                                            <a href="#" class="tip btn btn-primary" title=""
                                                data-original-title="PDF">
                                                <i class="fa fa-download"></i>
                                                <span class="hidden-sm hidden-xs">PDF</span>
                                            </a>
                                        </div>
                                        @can('combo-products-edit')
                                            <div class="btn-group">
                                                <a href="{{ $data['product_details']->edit_route }}"
                                                    class="tip btn btn-warning tip" title=""
                                                    data-original-title="Edit Product">
                                                    <i class="fa fa-edit"></i>
                                                    <span class="hidden-sm hidden-xs">Edit</span>
                                                </a>
                                            </div>
                                        @endcan
                                        @can('combo-products-delete')
                                            <div class="btn-group">
                                                <a href="#" class="tip btn btn-danger"
                                                    data-original-title="Delete Product"
                                                    onclick="
                                    var cnfrm = confirm('Are you sure you want to delete this record?');
                                    if(cnfrm){
                                    event.preventDefault();
                                    document.getElementById('delete-form-{{ $data['product_details']->id }}').submit();
                                    }">
                                                    <i class="fa fa-trash-o"></i>
                                                    <span class="hidden-sm hidden-xs">Delete</span>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $data['product_details']->id }}"
                                                    action="{{ route('admin.products.destroy', [$data['product_details']->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
                                            </div>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $(".tip").tooltip();
                        });
                    </script>
                </div>

                <div id="sales" class="tab-pane active">
                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue" title="{{ $data['product_details']->name }}"><i class="fa-fw fa fa-heart nb"></i>
                                {{ $data['product_details']->name }}</h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip image" title=""
                                            data-original-title="Save Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please use the table below to navigate or filter the
                                        results. You can download the table as excel and pdf.</p>

                                    <div class="table-responsive">
                                        <div id="SlRData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                                            <table id=""
                                                class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                aria-describedby="SlRData_info">
                                                <thead>
                                                    <tr role="row">
                                                        <th> SL</th>
                                                        <th> Date </th>
                                                        <th> Reference No </th>
                                                        <th> Biller </th>
                                                        <th> Customer </th>
                                                        <th> Order Id </th>
                                                        <th> Quantity </th>
                                                        <th> Price </th>
                                                        <th> Grand Total </th>
                                                        <th> Status</th>
                                                    </tr>
                                                </thead>

                                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                    @forelse ($data['sales'] as $item)
                                                        <tr class="" id="">
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->order->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order->order_date }}</td>
                                                            <td onClick="saleDetails({{ $item->order->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order->reference_no }}</td>
                                                            <td onClick="saleDetails({{ $item->order->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order->user ? ucfirst($item->order->user->name) : '' }}
                                                            </td>
                                                            <td onClick="saleDetails({{ $item->order->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order->customer ? ucfirst($item->order->customer->name) : '' }}
                                                            </td>
                                                            <td class="text-center">
                                                                @php
                                                                    $extrastr = $item->order->id;
                                                                    if (strlen($item->order->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->order->id)),
                                                                        );
                                                                    } else {
                                                                        $extrastr = substr(
                                                                            '0000000',
                                                                            0,
                                                                            floor(7 - strlen($item->order->id)),
                                                                        );
                                                                    }
                                                                @endphp
                                                                <a
                                                                    href="{{ route('admin.sales.view', $item->order->id) }}">
                                                                    ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
                                                                </a>
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ (float) $item->quantity, 5, '.', '' }}</td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->price }}</td>
                                                            <td class="" onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-right">
                                                                    {{ $item->order->grand_total }}</div>
                                                            </td>
                                                            <td>
                                                                @if ($item->status == 0)
                                                                    <div class="text-center"><span
                                                                            class=" label label-danger">Returned</span>
                                                                    </div>
                                                                @elseif($item->status == 2)
                                                                    <div class="text-center"><span
                                                                            class=" label label-warning">Partial-Returned</span>
                                                                    </div>
                                                                @else
                                                                    <div class="text-center"><span
                                                                            class=" label label-success">In Order</span>
                                                                    </div>
                                                                @endif
                                                            </td>
                                                        </tr>

                                                    @empty
                                                        <tr>
                                                            <td>No Date found</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="return" class="tab-pane">
                    <div class="box return-table">
                        <div class="box-header">
                            <h2 class="blue" title="{{ $data['product_details']->name }}"><i class="fa-fw fa fa-star nb"></i>{{ $data['product_details']->name }}
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="" id="xls2"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip image" title=""
                                            data-original-title="Save Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please use the table below to navigate or filter the
                                        results. You can download the table as excel and pdf.</p>

                                    <div class="table-responsive">
                                        <div id="PoRData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                                            <table id=""
                                                class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                aria-describedby="PoRData_info">
                                                <thead>
                                                    <tr role="row">
                                                        <th>SL</th>
                                                        <th>Date</th>
                                                        <th>Order Id</th>
                                                        <th>Warehouse</th>
                                                        <th>Customer</th>
                                                        <th>Quntity</th>
                                                        <th>Price</th>
                                                        <th>Grand Total</th>
                                                    </tr>
                                                </thead>


                                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                    @forelse ($data['return'] as $item)
                                                        <tr class="">
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="returnProductDetails({{ $item->product_return->id }})"
                                                                data-toggle="modal" data-target="#returnModalDetails">
                                                                {{ $item->product_return->return_date }}</td>
                                                            <td class="text-center">

                                                                @php
                                                                    $extrastr = $item->product_return->order_id;
                                                                    if (strlen($item->product_return->order_id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(
                                                                                6 -
                                                                                    strlen(
                                                                                        $item->product_return->order_id,
                                                                                    ),
                                                                            ),
                                                                        );
                                                                    } else {
                                                                        $extrastr = substr(
                                                                            '0000000',
                                                                            0,
                                                                            floor(
                                                                                7 -
                                                                                    strlen(
                                                                                        $item->product_return->order_id,
                                                                                    ),
                                                                            ),
                                                                        );
                                                                    }
                                                                @endphp

                                                                @if ($item->product_return->order_id)
                                                                    <a
                                                                        href="{{ route('admin.returns.show', $item->product_return->id) }}">
                                                                        ORD-{{ date('Ymd', strtotime($item->product_return->return_date)) . '-' . $extrastr . $item->product_return->order_id }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="returnProductDetails({{ $item->product_return->id }})"
                                                                data-toggle="modal" data-target="#returnModalDetails">
                                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="customerView({{ $item->customer_id }})"
                                                                class="external" data-toggle="modal"
                                                                data-target="#customerModalView" tabindex="-1">
                                                                {{ $item->customer ? ucfirst($item->customer->name) : '' }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="returnProductDetails({{ $item->product_return->id }})"
                                                                data-toggle="modal" data-target="#returnModalDetails">
                                                                {{ $item->quantity }}</td>
                                                            <td class="text-center">
                                                                <div class="text-right"
                                                                    onClick="returnProductDetails({{ $item->product_return->id }})"
                                                                    data-toggle="modal" data-target="#returnModalDetails">
                                                                    {{ $item->price }}</div>
                                                            </td>
                                                            <td class="">
                                                                <div class="text-right">{{ $item->total_amount }}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td>No Date Found</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-default no-print pull-right"
                            style="margin-right:15px;" onclick="window.print();">
                            <i class="fa fa-print"></i> Print </button>
                        <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                    </div>
                    <div class="modal-body">

                        <span id="details_content"></span>


                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="quatationModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <span id="quotation_details_content"></span>

                </div>
            </div>
        </div>
        <div class="modal fade" id="quantityModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <span id="quantity_details_content"></span>
            </div>
        </div>

        {{-- Start Purcchase Details --}}
        <div class="modal fade" id="purchaseModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <span id="purchase_details_content"></span>

                </div>
            </div>
        </div>
        {{-- End Purcchase Details --}}
        {{-- Start Modal --}}
        <div class="modal fade" id="purchaseReturnModalDetails" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-default no-print pull-right"
                            style="margin-right:15px;" onclick="window.print();">
                            <i class="fa fa-print"></i> Print </button>
                        <h4 class="modal-title" id="myModalLabel">Purchase Return Details</h4>
                    </div>
                    <div class="modal-body">

                        <span id="purchase_return_details_content"></span>


                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        {{-- End Modal --}}
        <div class="modal fade" id="returnModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-default no-print pull-right"
                            style="margin-right:15px;" onclick="window.print();">
                            <i class="fa fa-print"></i> Print </button>
                        <h4 class="modal-title" id="myModalLabel">Return Product Details</h4>
                    </div>
                    <div class="modal-body">

                        <span id="return_details_content"></span>


                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="transferModalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-default no-print pull-right"
                            style="margin-right:15px;" onclick="window.print();">
                            <i class="fa fa-print"></i> Print </button>
                        <h4 class="modal-title" id="myModalLabel">Transfer Details</h4>
                    </div>
                    <div class="modal-body">

                        <span id="transfer_details_content"></span>


                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script type="text/javascript">
            // $(document).ready(function() {
            //     $(".image").click(function(event) {
            //         var box = $(this).closest(".sales-table");
            //         event.preventDefault();
            //         html2canvas(box, {
            //             onrendered: function(canvas) {
            //                 openImg(canvas.toDataURL());
            //             },
            //         });
            //         return false;
            //     });
            // });
            $('#image').click(function() {
                html2canvas($('.sales-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-sales-report.jpg';
                        a.click();
                    }
                });
            });
            $('#image1').click(function() {
                html2canvas($('.return-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-return-report.jpg';
                        a.click();
                    }
                });
            });
            $('#image2').click(function() {
                html2canvas($('.purchase-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-purchase-report.jpg';
                        a.click();
                    }
                });
            });
            $('#image3').click(function() {
                html2canvas($('.purchase-return-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-return-report.jpg';
                        a.click();
                    }
                });
            });
            $('#image4').click(function() {
                html2canvas($('.transfer-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-transfer-report.jpg';
                        a.click();
                    }
                });
            });
            $('#image5').click(function() {
                html2canvas($('.quotion-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-quotation-report.jpg';
                        a.click();
                    }
                });
            });
            $('#image6').click(function() {
                html2canvas($('.quantity-adjsutment-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'Product-quantity-adjsutment-report.jpg';
                        a.click();
                    }
                });
            });
        </script>
        <div class="clearfix"></div>
    </div>
    {{-- Start Insert Modal --}}
    <div class="modal fade" id="customerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Customer Details</h4>
                </div>
                <div class="modal-body">

                    <span id="customer_details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}
@endsection

@push('scripts')
    <script>
        function productDetails(productId) {
            console.log(productId);
            $.ajax({
                    url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                    type: 'GET',
                    data: {
                        id: productId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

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

        function returnProductDetails(rProductId) {
            // console.log(rProductId);
            $.ajax({
                    url: '{{ URL::route('admin.return.modal', 'rProductId') }}',
                    type: 'GET',
                    data: {
                        id: rProductId
                    },

                })
                .done(function(data) {

                    $("#return_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        };
    </script>
@endpush

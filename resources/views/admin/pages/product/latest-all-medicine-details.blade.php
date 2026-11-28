@extends('admin.layouts.master')
@section('title')
    Product Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Products</a></li>
                <li class="active">{{ $data['product']->name }}</li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <ul id="myTab" class="nav nav-tabs">
                <li class=""><a href="#details" class="tab-grey">Product Details</a></li>
                <li class=""><a href="#stockHistories" class="tab-grey">Stock Histories</a></li>
                <li class=""><a href="#chart" class="tab-grey">Chart</a></li>
                <li class="active"><a href="#sales" class="tab-grey">Sales</a></li>
                @if (count($data['ComboSales']) > 0)
                    <li class="active"><a href="#combo-sales" class="tab-grey">Combo Sales</a></li>
                @endif
                <li class=""><a href="#return" class="tab-grey">Return</a></li>
                <li class=""><a href="#purchases" class="tab-grey">Purchases</a></li>
                <li class=""><a href="#purchaseReturn" class="tab-grey">Purchases Return</a></li>
                <li class=""><a href="#transfers" class="tab-grey">Transfers</a></li>
                <li class=""><a href="#quotes" class="tab-grey">Quotations</a></li>
                <li class=""><a href="#quotes" class="tab-grey"></a></li>
                <li class=""><a href="#damages" class="tab-grey">Quantity Adjustments</a></li>
            </ul>

            <div class="tab-content">
                <div id="details" class="tab-pane" style="">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-file-text-o nb"></i>
                                {{ $data['product']->name }}</h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                                data-original-title="Actions"></i>
                                        </a>
                                        <ul class="dropdown-menu pull-right tasks-menus" role="menu"
                                            aria-labelledby="dLabel">
                                            <li>
                                                <a href=""> <i class="fa fa-edit"></i> Edit </a>
                                            </li>
                                            <li>
                                                <a href=""> <i class="fa fa-print"></i> Print Barcode/Label </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.product.details_pdf', $data['product']->id) }}"> <i
                                                        class="fa fa-download"></i> PDF </a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="#" class="bpo" title="<b>Delete Product</b>"
                                                    data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href=''>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                                                    data-html="true" data-placement="left">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Product Details</p>
                                    <div class="row">
                                        @php
                                            $detailFeatureImage = $data['product']->resolveFeatureImage();
                                            $detailGalleryImages = $data['product']->resolveGalleryImages();
                                        @endphp
                                        <div class="col-xs-5">
                                            @if ($detailFeatureImage)
                                                <img id="pr-image"
                                                    src="{{ $detailFeatureImage['url'] }}"
                                                    alt="Product-Image" class="img-responsive img-thumbnail">
                                            @endif
                                            <div id="multiimages" class="padding10">
                                                @forelse ($detailGalleryImages as $item)
                                                    <a href="{{ $item['url'] }}" data-toggle="lightbox">
                                                        <img src="{{ $item['url'] }}" alt=""
                                                            style="width:50px; height:50px;">
                                                    </a>
                                                @empty
                                                @endforelse

                                                <div class="clearfix"></div>
                                            </div>
                                        </div>
                                        <div class="col-xs-7">
                                            <div class="table-responsive">
                                                <table
                                                    class="table table-borderless table-striped dfTable table-right-left">
                                                    <tbody>
                                                        <tr>
                                                            <td style="background-color:#FFF; text-align:right">Barcode
                                                            </td>
                                                            <td style="background-color:#FFF; font-weight:100">QRcode</td>
                                                        </tr>
                                                        <tr>
                                                            @php
                                                                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                                            @endphp
                                                            <td style="">
                                                                {!! $generator->getBarcode($data['product']->sku, $generator::TYPE_CODE_128, 1, 50) !!} </td>
                                                            <td style="width:70%;">
                                                                {!! QrCode::size(100)->generate(route('admin.product.all_details', $data['product']->id)) !!}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Type</td>
                                                            <td>Standard</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Name</td>
                                                            <td>{{ $data['product']->name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>SKU</td>
                                                            <td>{{ $data['product']->sku }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Brand</td>
                                                            <td>{{ $data['product']->brand ? $data['product']->brand->brand_name : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Categories</td>
                                                            <td>
                                                                @forelse ($data['product']->categories as $item)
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
                                                                @forelse ($data['product']->categories as $item)
                                                                    {{ $item->name }},
                                                                @empty
                                                                    Category Not Found!
                                                                @endforelse

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>Unit</td>
                                                            <td>{{ $data['product']->unit->name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Last Purchase Cost</td>
                                                            <td>
                                                                @if ($data['product']->last_cost_price != '' || $data['product']->last_cost_price != 0.0)
                                                                    {{ $data['product']->last_cost_price }}
                                                                @else
                                                                    {{ $data['product']->cost_price }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Avg Cost</td>
                                                            <td>{{ $data['product']->cost_price }}</td>
                                                        </tr>


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="col-xs-12">
                                            <div class="row">
                                                <div class="col-xs-7">

                                                    <h3 class="bold">Warehouse Quantity</h3>
                                                    <div class="table-responsive">
                                                        <table
                                                            class="table table-bordered table-striped table-condensed dfTable warehous-info-table three-columns">
                                                            <thead>
                                                                <tr>
                                                                    <th>Warehouse Name dd</th>
                                                                    <th>Quantity (Racks)</th>
                                                                    <th>SH Price</th>
                                                                    <th>SH Offer Price</th>
                                                                    <th>Sale&nbsp;Price (for&nbsp;Eurasia)</th>
                                                                    <th>EU Offer Price</th>
                                                                    <th>EU Offer Start Date</th>
                                                                    <th>EU Offer End Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($data['product']->productPrices as $item)
                                                                    @if ($item->warehouse)
                                                                        <tr>
                                                                            <td>{{ ucfirst($item->warehouse->name) }}
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>{{ $item->quantity }}</strong>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>{{ number_format($item->price, 2) }}</strong>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>{{ $item->offer_price ? $item->offer_price : '' }}</strong>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>{{ $item->price_2 }}</strong>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>{{ $item->offer_price_2 ? $item->offer_price_2 : '' }}</strong>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>
                                                                                    {{ $item->offer_start_date_2 ? \Carbon\Carbon::parse($item->offer_start_date_2)->format('d-m-Y') : '' }}</strong>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <strong>
                                                                                    {{ $item->offer_end_date_2 ? \Carbon\Carbon::parse($item->offer_end_date_2)->format('d-m-Y') : '' }}</strong>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @empty
                                                                    Product Price Not Found!
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-xs-6">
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
                                                <a href="{{ route('admin.product.details_pdf', $data['product']->id) }}"
                                                    class="tip btn btn-primary" title="" data-original-title="PDF">
                                                    <i class="fa fa-download"></i>
                                                    <span class="hidden-sm hidden-xs">PDF</span>
                                                </a>
                                            </div>
                                            <div class="btn-group">
                                                <a href="{{ $data['product']->edit_route }}"
                                                    class="tip btn btn-warning tip" title=""
                                                    data-original-title="Edit Product">
                                                    <i class="fa fa-edit"></i>
                                                    <span class="hidden-sm hidden-xs">Edit</span>
                                                </a>
                                            </div>
                                            <div class="btn-group">
                                                <a href="#" class="tip btn btn-danger"
                                                    data-original-title="Delete Product"
                                                    onclick="
                                                        var cnfrm = confirm('Are you sure you want to delete this record?');
                                                        if(cnfrm){
                                                        event.preventDefault();
                                                        document.getElementById('delete-form-{{ $data['product']->id }}').submit();
                                                        }">
                                                    <i class="fa fa-trash-o"></i>
                                                    <span class="hidden-sm hidden-xs">Delete</span>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $data['product']->id }}"
                                                    action="{{ route('admin.products.destroy', [$data['product']->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
                                            </div>
                                        </div>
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
                <div id="stockHistories" class="tab-pane active">
                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>
                                {{ $data['product']->name }}</h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.sales_pdf') }}" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.sales_excel') }}" class="tip" title=""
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
                                                        <th>SL</th>
                                                        <th>Date </th>
                                                        <th>Reference Id </th>
                                                        <th>Reference Type </th>
                                                        <th>Action </th>
                                                        <th>Customer Name</th>
                                                        <th>Biller </th>
                                                        <th>SKU </th>
                                                        <th>Old Quantity </th>
                                                        <th>Change Quantity</th>
                                                        <th>Current Quantity </th>
                                                        <th>Warehouse</th>
                                                    </tr>
                                                </thead>
                                                <tbody role="alert" aria-live="polite" aria-relevant="all">

                                                    @foreach ($data['histories'] as $key => $history)
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $history->created_at->format('d-m-Y') }}</td>
                                                            <td>{{ $history->reference_id }}</td>
                                                            <td>{{ ucfirst($history->reference_type) }}</td>
                                                            <td>{{ $history->action == 'store' ? 'Create' : ucfirst($history->action) }}
                                                            </td>
                                                            <td>
                                                                @if (
                                                                    $history->reference_type != 'purchase' &&
                                                                        $history->reference_type != 'transfer' &&
                                                                        !$history->purchase &&
                                                                        $history->reference_type != 'adjustment')
                                                                    {{ optional(optional($history->sale)->customer)->name }}
                                                                @endif
                                                            </td>
                                                            <td>{{ $history->biller->name ?? '-' }}</td>
                                                            <td>{{ $history->sku }}</td>
                                                            <td>{{ $history->old_quantity }}</td>
                                                            <td>{{ $history->change_quantity }}</td>
                                                            <td>{{ $history->current_quantity }}</td>
                                                            <td>{{ $history->warehouse->name ?? '-' }}</td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="chart" class="tab-pane">
                    <script src="{{ asset('admin/js/hc/highcharts.js') }}"></script>
                    <script type="text/javascript">
                        $(function() {
                            Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function(color) {
                                return {
                                    radialGradient: {
                                        cx: 0.5,
                                        cy: 0.3,
                                        r: 0.7
                                    },
                                    stops: [
                                        [0, color],
                                        [1, Highcharts.Color(color).brighten(-0.3).get("rgb")],
                                    ],
                                };
                            });
                            var sold_chart = new Highcharts.Chart({
                                chart: {
                                    renderTo: "soldchart",
                                    type: "line",
                                    width: ($("#details").width() - 160) / 2,
                                },
                                credits: {
                                    enabled: false
                                },
                                title: {
                                    text: ""
                                },
                                xAxis: {
                                    categories: ["September 2021", "July 2021", "June 2021"],
                                },
                                yAxis: {
                                    min: 0,
                                    title: ""
                                },
                                legend: {
                                    enabled: false
                                },
                                tooltip: {
                                    shared: true,
                                    followPointer: true,
                                    formatter: function() {
                                        var s =
                                            '<div class="well well-sm hc-tip" style="margin-bottom:0;min-width:150px;"><h2 style="margin-top:0;">' +
                                            this.x +
                                            '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                                        $.each(this.points, function() {
                                            if (this.series.name == "Amount") {
                                                s +=
                                                    '<tr><td style="color:{series.color};padding:0">' +
                                                    this.series.name +
                                                    ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                    currencyFormat(this.y) +
                                                    "</b></td></tr>";
                                            } else {
                                                s +=
                                                    '<tr><td style="color:{series.color};padding:0">' +
                                                    this.series.name +
                                                    ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                    formatQuantity(this.y) +
                                                    "</b></td></tr>";
                                            }
                                        });
                                        s += "</table></div>";
                                        return s;
                                    },
                                    useHTML: true,
                                    borderWidth: 0,
                                    shadow: false,
                                    valueDecimals: site.settings.decimals,
                                    style: {
                                        fontSize: "14px",
                                        padding: "0",
                                        color: "#000000"
                                    },
                                },
                                series: [{
                                        type: "spline",
                                        name: "Sold",
                                        data: [
                                            ["September 2021", 6.0],
                                            ["July 2021", 26.0],
                                            ["June 2021", 25.0],
                                        ],
                                    },
                                    {
                                        type: "spline",
                                        name: "Amount",
                                        data: [
                                            ["September 2021", 5280.0],
                                            ["July 2021", 23610.0],
                                            ["June 2021", 22190.0],
                                        ],
                                    },
                                ],
                            });
                            $(window).resize(function() {
                                sold_chart.setSize($("#soldchart").width(), 450);
                            });
                            var purchased_chart = new Highcharts.Chart({
                                chart: {
                                    renderTo: "purchasedchart",
                                    type: "line",
                                    width: ($("#details").width() - 160) / 2
                                },
                                credits: {
                                    enabled: false
                                },
                                title: {
                                    text: ""
                                },
                                xAxis: {
                                    categories: ["July 2021", "June 2021", "May 2021"],
                                },
                                yAxis: {
                                    min: 0,
                                    title: ""
                                },
                                legend: {
                                    enabled: false
                                },
                                tooltip: {
                                    shared: true,
                                    followPointer: true,
                                    formatter: function() {
                                        var s =
                                            '<div class="well well-sm hc-tip" style="margin-bottom:0;min-width:150px;"><h2 style="margin-top:0;">' +
                                            this.x +
                                            '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                                        $.each(this.points, function() {
                                            if (this.series.name == "Amount") {
                                                s +=
                                                    '<tr><td style="color:{series.color};padding:0">' +
                                                    this.series.name +
                                                    ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                    currencyFormat(this.y) +
                                                    "</b></td></tr>";
                                            } else {
                                                s +=
                                                    '<tr><td style="color:{series.color};padding:0">' +
                                                    this.series.name +
                                                    ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                    formatQuantity(this.y) +
                                                    "</b></td></tr>";
                                            }
                                        });
                                        s += "</table></div>";
                                        return s;
                                    },
                                    useHTML: true,
                                    borderWidth: 0,
                                    shadow: false,
                                    valueDecimals: site.settings.decimals,
                                    style: {
                                        fontSize: "14px",
                                        padding: "0",
                                        color: "#000000"
                                    },
                                },
                                series: [{
                                        type: "spline",
                                        name: "Purchased",
                                        data: [
                                            ["July 2021", 23.0],
                                            ["June 2021", 28.0],
                                            ["May 2021", 48.0],
                                        ],
                                    },
                                    {
                                        type: "spline",
                                        name: "Amount",
                                        data: [
                                            ["July 2021", 20470.0],
                                            ["June 2021", 23800.0],
                                            ["May 2021", 40800.0],
                                        ],
                                    },
                                ],
                            });
                            $(window).resize(function() {
                                purchased_chart.setSize($("#purchasedchart").width(), 450);
                            });
                        });
                    </script>
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o nb"></i>Chart</h2>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row" style="margin-bottom: 15px;">
                                        <div class="col-sm-6">
                                            <div class="box" style="border-top: 1px solid #dbdee0;">
                                                <div class="box-header">
                                                    <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Sold
                                                    </h2>
                                                </div>
                                                <div class="box-content">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div id="soldchart" style="width: 100%; height: 450px;"
                                                                data-highcharts-chart="0">
                                                                <div class="highcharts-container" id="highcharts-0"
                                                                    style="
                                                                                                        position: relative;
                                                                                                        overflow: hidden;
                                                                                                        width: 100px;
                                                                                                        height: 450px;
                                                                                                        text-align: left;
                                                                                                        line-height: normal;
                                                                                                        z-index: 0;
                                                                                                        -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                                                                                                        touch-action: none;
                                                                                                    ">
                                                                    <svg version="1.1"
                                                                        style="font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif; font-size: 12px;"
                                                                        xmlns="http://www.w3.org/2000/svg" width="100"
                                                                        height="450">
                                                                        <desc>Created with Highcharts 4.1.4</desc>
                                                                        <defs>
                                                                            <clipPath id="highcharts-1">
                                                                                <rect x="0" y="0" width="523"
                                                                                    height="400">
                                                                                </rect>
                                                                            </clipPath>
                                                                            <radialGradient cx="0.5" cy="0.3"
                                                                                r="0.7" id="highcharts-4">
                                                                                <stop offset="0" stop-color="#7cb5ec"
                                                                                    stop-opacity="1"></stop>
                                                                                <stop offset="1"
                                                                                    stop-color="rgb(48,105,160)"
                                                                                    stop-opacity="1"></stop>
                                                                            </radialGradient>
                                                                            <radialGradient cx="0.5" cy="0.3"
                                                                                r="0.7" id="highcharts-5">
                                                                                <stop offset="0" stop-color="#434348"
                                                                                    stop-opacity="1"></stop>
                                                                                <stop offset="1"
                                                                                    stop-color="rgb(0,0,0)"
                                                                                    stop-opacity="1"></stop>
                                                                            </radialGradient>
                                                                        </defs>
                                                                        <rect x="0" y="0" width="579" height="450"
                                                                            strokeWidth="0" fill="#FFFFFF"
                                                                            class="highcharts-background">
                                                                        </rect>
                                                                        <g class="highcharts-grid" zIndex="1"></g>
                                                                        <g class="highcharts-grid" zIndex="1">
                                                                            <path fill="none" d="M 46 410.5 L 569 410.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 330.5 L 569 330.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 250.5 L 569 250.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 170.5 L 569 170.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 90.5 L 569 90.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 9.5 L 569 9.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                        </g>
                                                                        <g class="highcharts-axis" zIndex="2">
                                                                            <path fill="none"
                                                                                d="M 219.5 410 L 219.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none"
                                                                                d="M 394.5 410 L 394.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none"
                                                                                d="M 569.5 410 L 569.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none" d="M 45.5 410 L 45.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none" d="M 46 410.5 L 569 410.5"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                zIndex="7" visibility="visible">
                                                                            </path>
                                                                        </g>
                                                                        <g class="highcharts-axis" zIndex="2"></g>
                                                                        <g class="highcharts-series-group" zIndex="3">
                                                                            <g class="highcharts-series"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-1)">
                                                                                <path fill="none"
                                                                                    d="M 87.16666666666667 399.904 C 87.16666666666667 399.904 191.76666666666668 399.584 261.5 399.584 C 331.23333333333335 399.584 435.83333333333337 399.6 435.83333333333337 399.6"
                                                                                    stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                    stroke-width="2" zIndex="1"
                                                                                    stroke-linejoin="round"
                                                                                    stroke-linecap="round"></path>
                                                                                <path fill="none"
                                                                                    d="M 77.16666666666667 399.904 L 87.16666666666667 399.904 C 87.16666666666667 399.904 191.76666666666668 399.584 261.5 399.584 C 331.23333333333335 399.584 435.83333333333337 399.6 435.83333333333337 399.6 L 445.83333333333337 399.6"
                                                                                    stroke-linejoin="round"
                                                                                    visibility="visible"
                                                                                    stroke="rgba(192,192,192,0.0001)"
                                                                                    stroke-width="22" zIndex="2"
                                                                                    class="highcharts-tracker"
                                                                                    style="">
                                                                                </path>
                                                                            </g>
                                                                            <g class="highcharts-markers highcharts-tracker"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-2)"
                                                                                style="">
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                    d="M 435 395.6 C 440.328 395.6 440.328 403.6 435 403.6 C 429.672 403.6 429.672 395.6 435 395.6 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                    d="M 261 395.584 C 266.328 395.584 266.328 403.584 261 403.584 C 255.672 403.584 255.672 395.584 261 395.584 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                    d="M 87 395.904 C 92.328 395.904 92.328 403.904 87 403.904 C 81.672 403.904 81.672 395.904 87 395.904 Z">
                                                                                </path>
                                                                            </g>
                                                                            <g class="highcharts-series"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-1)">
                                                                                <path fill="none"
                                                                                    d="M 87.16666666666667 315.52 C 87.16666666666667 315.52 191.76666666666668 22.24000000000001 261.5 22.24000000000001 C 331.23333333333335 22.24000000000001 435.83333333333337 44.95999999999998 435.83333333333337 44.95999999999998"
                                                                                    stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                    stroke-width="2" zIndex="1"
                                                                                    stroke-linejoin="round"
                                                                                    stroke-linecap="round"></path>
                                                                                <path fill="none"
                                                                                    d="M 77.16666666666667 315.52 L 87.16666666666667 315.52 C 87.16666666666667 315.52 191.76666666666668 22.24000000000001 261.5 22.24000000000001 C 331.23333333333335 22.24000000000001 435.83333333333337 44.95999999999998 435.83333333333337 44.95999999999998 L 445.83333333333337 44.95999999999998"
                                                                                    stroke-linejoin="round"
                                                                                    visibility="visible"
                                                                                    stroke="rgba(192,192,192,0.0001)"
                                                                                    stroke-width="22" zIndex="2"
                                                                                    class="highcharts-tracker"
                                                                                    style="">
                                                                                </path>
                                                                            </g>
                                                                            <g class="highcharts-markers highcharts-tracker"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-2)"
                                                                                style="">
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                    d="M 435 40.95999999999998 L 439 44.95999999999998 435 48.95999999999998 431 44.95999999999998 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                    d="M 261 18.24000000000001 L 265 22.24000000000001 261 26.24000000000001 257 22.24000000000001 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                    d="M 87 311.52 L 91 315.52 87 319.52 83 315.52 Z">
                                                                                </path>
                                                                            </g>
                                                                        </g>
                                                                        <g class="highcharts-axis-labels highcharts-xaxis-labels"
                                                                            zIndex="7">
                                                                            <text x="133.16666666666669"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                text-anchor="middle"
                                                                                transform="translate(0,0)" y="429"
                                                                                opacity="1">
                                                                                <tspan>September 2021</tspan>
                                                                            </text>
                                                                            <text x="307.5"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                text-anchor="middle"
                                                                                transform="translate(0,0)" y="429"
                                                                                opacity="1">
                                                                                <tspan>July 2021</tspan>
                                                                            </text>
                                                                            <text x="481.8333333333333"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                text-anchor="middle"
                                                                                transform="translate(0,0)" y="429"
                                                                                opacity="1">
                                                                                <tspan>June 2021</tspan>
                                                                            </text>
                                                                        </g>
                                                                        <g class="highcharts-axis-labels highcharts-yaxis-labels"
                                                                            zIndex="7">
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="413"
                                                                                opacity="1">
                                                                                0k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="333"
                                                                                opacity="1">
                                                                                5k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="253"
                                                                                opacity="1">
                                                                                10k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="173"
                                                                                opacity="1">
                                                                                15k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="93"
                                                                                opacity="1">
                                                                                20k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="13"
                                                                                opacity="1">
                                                                                25k
                                                                            </text>
                                                                        </g>
                                                                        <g class="highcharts-tooltip" zIndex="8"
                                                                            style="cursor: default; padding: 0; white-space: nowrap;"
                                                                            transform="translate(0,-9999)">
                                                                            <path fill="rgba(249, 249, 249, .85)"
                                                                                d="M 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0">
                                                                            </path>
                                                                        </g>
                                                                    </svg>
                                                                    <div class="highcharts-tooltip"
                                                                        style="position: absolute; left: 0px; top: -9999px;">
                                                                        <span
                                                                            style="
                                                                                                                position: absolute;
                                                                                                                font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif;
                                                                                                                font-size: 14px;
                                                                                                                white-space: nowrap;
                                                                                                                color: rgb(0, 0, 0);
                                                                                                                margin-left: 0px;
                                                                                                                margin-top: 0px;
                                                                                                                left: 0px;
                                                                                                                top: 0px;
                                                                                                            "
                                                                            zindex="1"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="box" style="border-top: 1px solid #dbdee0;">
                                                <div class="box-header">
                                                    <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Purchased
                                                    </h2>
                                                </div>
                                                <div class="box-content">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div id="purchasedchart" style="width: 100%; height: 450px;"
                                                                data-highcharts-chart="1">
                                                                <div class="highcharts-container" id="highcharts-6"
                                                                    style="
                                                                                                        position: relative;
                                                                                                        overflow: hidden;
                                                                                                        width: 100px;
                                                                                                        height: 450px;
                                                                                                        text-align: left;
                                                                                                        line-height: normal;
                                                                                                        z-index: 0;
                                                                                                        -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                                                                                                        touch-action: none;
                                                                                                    ">
                                                                    <svg version="1.1"
                                                                        style="font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif; font-size: 12px;"
                                                                        xmlns="http://www.w3.org/2000/svg" width="100"
                                                                        height="450">
                                                                        <desc>Created with Highcharts 4.1.4</desc>
                                                                        <defs>
                                                                            <clipPath id="highcharts-7">
                                                                                <rect x="0" y="0" width="523"
                                                                                    height="400">
                                                                                </rect>
                                                                            </clipPath>
                                                                            <radialGradient cx="0.5" cy="0.3"
                                                                                r="0.7" id="highcharts-10">
                                                                                <stop offset="0" stop-color="#7cb5ec"
                                                                                    stop-opacity="1"></stop>
                                                                                <stop offset="1"
                                                                                    stop-color="rgb(48,105,160)"
                                                                                    stop-opacity="1"></stop>
                                                                            </radialGradient>
                                                                            <radialGradient cx="0.5" cy="0.3"
                                                                                r="0.7" id="highcharts-11">
                                                                                <stop offset="0" stop-color="#434348"
                                                                                    stop-opacity="1"></stop>
                                                                                <stop offset="1"
                                                                                    stop-color="rgb(0,0,0)"
                                                                                    stop-opacity="1"></stop>
                                                                            </radialGradient>
                                                                        </defs>
                                                                        <rect x="0" y="0" width="579" height="450"
                                                                            strokeWidth="0" fill="#FFFFFF"
                                                                            class="highcharts-background">
                                                                        </rect>
                                                                        <g class="highcharts-grid" zIndex="1"></g>
                                                                        <g class="highcharts-grid" zIndex="1">
                                                                            <path fill="none" d="M 46 410.5 L 569 410.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 366.5 L 569 366.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 321.5 L 569 321.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 277.5 L 569 277.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 232.5 L 569 232.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 188.5 L 569 188.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 143.5 L 569 143.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 99.5 L 569 99.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 54.5 L 569 54.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                            <path fill="none" d="M 46 9.5 L 569 9.5"
                                                                                stroke="#D8D8D8" stroke-width="1"
                                                                                zIndex="1" opacity="1"></path>
                                                                        </g>
                                                                        <g class="highcharts-axis" zIndex="2">
                                                                            <path fill="none"
                                                                                d="M 219.5 410 L 219.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none"
                                                                                d="M 394.5 410 L 394.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none"
                                                                                d="M 569.5 410 L 569.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none" d="M 45.5 410 L 45.5 420"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                opacity="1"></path>
                                                                            <path fill="none" d="M 46 410.5 L 569 410.5"
                                                                                stroke="#C0D0E0" stroke-width="1"
                                                                                zIndex="7" visibility="visible">
                                                                            </path>
                                                                        </g>
                                                                        <g class="highcharts-axis" zIndex="2"></g>
                                                                        <g class="highcharts-series-group" zIndex="3">
                                                                            <g class="highcharts-series"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-7)">
                                                                                <path fill="none"
                                                                                    d="M 87.16666666666667 399.79555555555555 C 87.16666666666667 399.79555555555555 191.76666666666668 399.79555555555555 261.5 399.75111111111113 C 331.23333333333335 399.70666666666665 435.83333333333337 399.5733333333333 435.83333333333337 399.5733333333333"
                                                                                    stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                    stroke-width="2" zIndex="1"
                                                                                    stroke-linejoin="round"
                                                                                    stroke-linecap="round"></path>
                                                                                <path fill="none"
                                                                                    d="M 77.16666666666667 399.79555555555555 L 87.16666666666667 399.79555555555555 C 87.16666666666667 399.79555555555555 191.76666666666668 399.79555555555555 261.5 399.75111111111113 C 331.23333333333335 399.70666666666665 435.83333333333337 399.5733333333333 435.83333333333337 399.5733333333333 L 445.83333333333337 399.5733333333333"
                                                                                    stroke-linejoin="round"
                                                                                    visibility="visible"
                                                                                    stroke="rgba(192,192,192,0.0001)"
                                                                                    stroke-width="22" zIndex="2"
                                                                                    class="highcharts-tracker"
                                                                                    style="">
                                                                                </path>
                                                                            </g>
                                                                            <g class="highcharts-markers highcharts-tracker"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-8)"
                                                                                style="">
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                    d="M 435 395.5733333333333 C 440.328 395.5733333333333 440.328 403.5733333333333 435 403.5733333333333 C 429.672 403.5733333333333 429.672 395.5733333333333 435 395.5733333333333 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                    d="M 261 395.75111111111113 C 266.328 395.75111111111113 266.328 403.75111111111113 261 403.75111111111113 C 255.672 403.75111111111113 255.672 395.75111111111113 261 395.75111111111113 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                    d="M 87 395.79555555555555 C 92.328 395.79555555555555 92.328 403.79555555555555 87 403.79555555555555 C 81.672 403.79555555555555 81.672 395.79555555555555 87 395.79555555555555 Z">
                                                                                </path>
                                                                            </g>
                                                                            <g class="highcharts-series"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-7)">
                                                                                <path fill="none"
                                                                                    d="M 87.16666666666667 218.04444444444445 C 87.16666666666667 218.04444444444445 191.76666666666668 218.04444444444445 261.5 188.44444444444446 C 331.23333333333335 158.84444444444446 435.83333333333337 37.333333333333314 435.83333333333337 37.333333333333314"
                                                                                    stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                    stroke-width="2" zIndex="1"
                                                                                    stroke-linejoin="round"
                                                                                    stroke-linecap="round"></path>
                                                                                <path fill="none"
                                                                                    d="M 77.16666666666667 218.04444444444445 L 87.16666666666667 218.04444444444445 C 87.16666666666667 218.04444444444445 191.76666666666668 218.04444444444445 261.5 188.44444444444446 C 331.23333333333335 158.84444444444446 435.83333333333337 37.333333333333314 435.83333333333337 37.333333333333314 L 445.83333333333337 37.333333333333314"
                                                                                    stroke-linejoin="round"
                                                                                    visibility="visible"
                                                                                    stroke="rgba(192,192,192,0.0001)"
                                                                                    stroke-width="22" zIndex="2"
                                                                                    class="highcharts-tracker"
                                                                                    style="">
                                                                                </path>
                                                                            </g>
                                                                            <g class="highcharts-markers highcharts-tracker"
                                                                                visibility="visible" zIndex="0.1"
                                                                                transform="translate(46,10) scale(1 1)"
                                                                                clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-8)"
                                                                                style="">
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                    d="M 435 33.333333333333314 L 439 37.333333333333314 435 41.333333333333314 431 37.333333333333314 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                    d="M 261 184.44444444444446 L 265 188.44444444444446 261 192.44444444444446 257 188.44444444444446 Z">
                                                                                </path>
                                                                                <path
                                                                                    fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                    d="M 87 214.04444444444445 L 91 218.04444444444445 87 222.04444444444445 83 218.04444444444445 Z">
                                                                                </path>
                                                                            </g>
                                                                        </g>
                                                                        <g class="highcharts-axis-labels highcharts-xaxis-labels"
                                                                            zIndex="7">
                                                                            <text x="133.16666666666669"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                text-anchor="middle"
                                                                                transform="translate(0,0)" y="429"
                                                                                opacity="1">
                                                                                <tspan>July 2021</tspan>
                                                                            </text>
                                                                            <text x="307.5"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                text-anchor="middle"
                                                                                transform="translate(0,0)" y="429"
                                                                                opacity="1">
                                                                                <tspan>June 2021</tspan>
                                                                            </text>
                                                                            <text x="481.8333333333333"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                text-anchor="middle"
                                                                                transform="translate(0,0)" y="429"
                                                                                opacity="1">
                                                                                <tspan>May 2021</tspan>
                                                                            </text>
                                                                        </g>
                                                                        <g class="highcharts-axis-labels highcharts-yaxis-labels"
                                                                            zIndex="7">
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="413"
                                                                                opacity="1">
                                                                                0k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="368"
                                                                                opacity="1">
                                                                                5k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="324"
                                                                                opacity="1">
                                                                                10k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="279"
                                                                                opacity="1">
                                                                                15k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="235"
                                                                                opacity="1">
                                                                                20k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="190"
                                                                                opacity="1">
                                                                                25k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="146"
                                                                                opacity="1">
                                                                                30k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="101"
                                                                                opacity="1">
                                                                                35k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="57"
                                                                                opacity="1">
                                                                                40k
                                                                            </text>
                                                                            <text x="31"
                                                                                style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                text-anchor="end"
                                                                                transform="translate(0,0)" y="13"
                                                                                opacity="1">
                                                                                45k
                                                                            </text>
                                                                        </g>
                                                                        <g class="highcharts-tooltip" zIndex="8"
                                                                            style="cursor: default; padding: 0; white-space: nowrap;"
                                                                            transform="translate(0,-9999)">
                                                                            <path fill="rgba(249, 249, 249, .85)"
                                                                                d="M 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0">
                                                                            </path>
                                                                        </g>
                                                                    </svg>
                                                                    <div class="highcharts-tooltip"
                                                                        style="position: absolute; left: 0px; top: -9999px;">
                                                                        <span
                                                                            style="
                                                                                                                position: absolute;
                                                                                                                font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif;
                                                                                                                font-size: 14px;
                                                                                                                white-space: nowrap;
                                                                                                                color: rgb(0, 0, 0);
                                                                                                                margin-left: 0px;
                                                                                                                margin-top: 0px;
                                                                                                                left: 0px;
                                                                                                                top: 0px;
                                                                                                            "
                                                                            zindex="1"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="sales" class="tab-pane active">
                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>
                                {{ $data['product']->name }}</h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.sales_pdf') }}" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.sales_excel') }}" class="tip" title=""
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
                                                    @php
                                                        $page_wise_total_quantity=0
                                                    @endphp
                                                    @forelse ($data['sales'] as $item)
                                                    @php
                                                        $page_wise_total_quantity+=$item->quantity;
                                                    @endphp
                                                        @if (isset($item->order->id))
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
                                                                    onClick="saleDetails({{ $item->order->id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ (float) $item->quantity, 5, '.', '' }}</td>
                                                                <td class="text-center"
                                                                    onClick="saleDetails({{ $item->order->id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $item->price }}</td>
                                                                <td class=""
                                                                    onClick="saleDetails({{ $item->order->id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    <div class="text-right">
                                                                        {{ $item->order->grand_total }}</div>
                                                                </td>
                                                                <td>
                                                                         
                                                                        @if ($item->status == 0)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-danger">Returned</span>
                                                                            </div>
                                                                        @elseif($item->status == 1)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-warning">Pending</span>
                                                                            </div>
                                                                        @elseif($item->status == 2)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-warning">Confirm</span>
                                                                            </div>
                                                                        @elseif($item->status == 3)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Hold</span>
                                                                            </div>
                                                                        @elseif($item->status == 4)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Shipped</span>
                                                                            </div>
                                                                        @elseif($item->status == 5)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Delivered</span>
                                                                            </div>
                                                                        @elseif($item->status == 6)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Partial Delivered</span>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                            </tr>
                                                        @endif
                                                    @empty
                                                        <tr>
                                                            <td>No Date found</td>
                                                        </tr>
                                                    @endforelse
                                                    <tr>
                                                        <td colspan="6" class="text-right">Total Orders</td>
                                                        <td class="text-center">{{ number_format($page_wise_total_quantity, 2) }}</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div>
                                                {{ $data['sales']->withQueryString()->fragment('sales')->links() }}
                                            </div>
                                            <br>
                                            <hr />
                                            <table class="table table-bordered table-hover table-striped table-condensed">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Total Sales Quantity</th>
                                                        <th>Total Sales Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">{{ ($data['sales_summary']->total_qty ?? 0) }}
                                                        </td>
                                                        <td class="text-center">{{ $data['sales_summary']->total_amount ?? 0 }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!-- Pagination Links -->
                                            <!--div>
                    {{ $data['sales']->links() }}
                                                    </div-->

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if (count($data['ComboSales']) > 0)
                    <div id="combo-sales" class="tab-pane active">
                        <div class="box sales-table">
                            <div class="box-header">
                                <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>
                                    {{ $data['product']->name }}</h2>

                                <div class="box-icon">
                                    <ul class="btn-tasks">
                                        <li class="dropdown">
                                            <a href="{{ route('admin.product.sales_pdf') }}" class="tip"
                                                title="" data-original-title="Download as PDF">
                                                <i class="icon fa fa-file-pdf-o"></i>
                                            </a>
                                        </li>
                                        <li class="dropdown">
                                            <a href="{{ route('admin.product.sales_excel') }}" class="tip"
                                                title="" data-original-title="Download as XLS">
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
                                            <div id="SlRData_wrapper" class="dataTables_wrapper form-inline"
                                                role="grid">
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
                                                        @php
                                                            $total_combo_orders = 0;
                                                        @endphp
                                                        @forelse ($data['ComboSales'] as $item)
                                                            @if (isset($item->order->id))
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
                                                                        {{ (float) $item->quantity * (float) ($data['combo_products'][$item->product_id]->offer_quantity ?? 1) }}
                                                                        @php $total_combo_orders+=(float) $item->quantity * (float) ($data['combo_products'][$item->product_id]->offer_quantity ?? 1); @endphp
                                                                    </td>
                                                                    <td class="text-center"
                                                                        onClick="saleDetails({{ $item->id }})"
                                                                        data-toggle="modal" data-target="#modalDetails">
                                                                        {{ $item->price }}</td>
                                                                    <td class=""
                                                                        onClick="saleDetails({{ $item->id }})"
                                                                        data-toggle="modal" data-target="#modalDetails">
                                                                        <div class="text-right">
                                                                            {{ $item->order->grand_total }}</div>
                                                                    </td>
                                                                    <td>
                                                                         
                                                                        @if ($item->status == 0)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-danger">Returned</span>
                                                                            </div>
                                                                        @elseif($item->status == 1)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-warning">Pending</span>
                                                                            </div>
                                                                        @elseif($item->status == 2)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-warning">Confirm</span>
                                                                            </div>
                                                                        @elseif($item->status == 3)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Hold</span>
                                                                            </div>
                                                                        @elseif($item->status == 4)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Shipped</span>
                                                                            </div>
                                                                        @elseif($item->status == 5)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Delivered</span>
                                                                            </div>
                                                                        @elseif($item->status == 6)
                                                                            <div class="text-center"><span
                                                                                    class=" label label-success">Partial Delivered</span>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @empty
                                                            <tr>
                                                                <td>No Date found</td>
                                                            </tr>
                                                        @endforelse
                                                        <tr>
                                                            <td colspan="6" class="text-right">Total Combo Orders</td>
                                                            <td class="text-center">{{ $total_combo_orders }}</td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div>
                                                    {{ $data['ComboSales']->withQueryString()->fragment('combo-sales')->links() }}
                                                </div>
                                                <hr />
                                                <table class="table table-bordered table-hover table-striped table-condensed">
                                                    <thead>
                                                        <tr role="row">
                                                            <th>Total Combo Sales Quantity</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-center">{{ ($data['ComboSales_summary']->total_qty ?? 0) }}
                                                            </td>
                                                            <td class="text-center"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div id="return" class="tab-pane">
                    <div class="box return-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-star nb"></i>{{ $data['product']->name }}
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.return_pdf') }}" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.return_excel') }}" id="xls2"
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
                                                        @if ($item->product_return->id)
                                                            )
                                                            <tr class="">
                                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                                <td class="text-center"
                                                                    onClick="returnProductDetails({{ $item->product_return->id }})"
                                                                    data-toggle="modal" data-target="#returnModalDetails">
                                                                    {{ $item->product_return->return_date }}</td>
                                                                <td class="text-center">

                                                                    @php
                                                                        $extrastr = $item->product_return->order_id;
                                                                        if (
                                                                            strlen($item->product_return->order_id) < 6
                                                                        ) {
                                                                            $extrastr = substr(
                                                                                '000000',
                                                                                0,
                                                                                floor(
                                                                                    6 -
                                                                                        strlen(
                                                                                            $item->product_return
                                                                                                ->order_id,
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
                                                                                            $item->product_return
                                                                                                ->order_id,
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
                                                                        data-toggle="modal"
                                                                        data-target="#returnModalDetails">
                                                                        {{ $item->price }}</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">{{ $item->total_amount }}
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @empty
                                                        <tr>
                                                            <td>No Date Found</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                            <div>
                                                {{ $data['return']->withQueryString()->fragment('return')->links() }}
                                            </div>
                                            <br>
                                            <hr />
                                            <table class="table table-bordered table-hover table-striped table-condensed">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Total Return Quantity</th>
                                                        <th>Total Return Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">{{ $data['return_summary']->total_qty }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $data['return_summary']->total_amount }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="purchases" class="tab-pane">
                    <div class="box purchase-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-star nb"></i> {{ $data['product']->name }}
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.purchase_pdf') }}" class="tip"
                                            title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.purchase_excel') }}" class="tip"
                                            title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image2" class="tip image" title=""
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
                                                        <th>Purchase Id</th>
                                                        <th>Quantity</th>
                                                        <th>Previous Cost</th>
                                                        <th>Price</th>
                                                        <th>Grand Total</th>
                                                    </tr>
                                                </thead>

                                                <tbody role="alert" aria-live="polite" aria-relevant="all">

                                                    @forelse ($data['purchase'] as $item)
                                                        @if ($item->purchase)
                                                            <tr>
                                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                                <td class="text-center"
                                                                    onClick="purchaseDetails({{ $item->purchase->id }})"
                                                                    data-toggle="modal"
                                                                    data-target="#purchaseModalDetails">
                                                                    {{ $item->purchase_date }}</td>
                                                                <td class="text-center">
                                                                    @php
                                                                        $extrastr = $item->purchase->id;
                                                                        if (strlen($item->purchase->id) < 6) {
                                                                            $extrastr = substr(
                                                                                '000000',
                                                                                0,
                                                                                floor(6 - strlen($item->purchase->id)),
                                                                            );
                                                                        }
                                                                    @endphp
                                                                    <a
                                                                        href="{{ route('admin.purchase.show', $item->purchase->id) }}">
                                                                        PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->purchase->id }}
                                                                    </a>
                                                                </td>
                                                                <td class="text-center"
                                                                    onClick="purchaseDetails({{ $item->purchase->id }})"
                                                                    data-toggle="modal"
                                                                    data-target="#purchaseModalDetails">
                                                                    {{ $item->quantity }}</td>
                                                                <td class="text-center"
                                                                    onClick="purchaseDetails({{ $item->purchase->id }})"
                                                                    data-toggle="modal"
                                                                    data-target="#purchaseModalDetails">
                                                                    {{ $item->previous_average_cost }}</td>
                                                                <td class="text-center"
                                                                    onClick="purchaseDetails({{ $item->purchase->id }})"
                                                                    data-toggle="modal"
                                                                    data-target="#purchaseModalDetails">
                                                                    {{ $item->purchase_cost }}</td>
                                                                <td>
                                                                    <div class="text-right"
                                                                        onClick="purchaseDetails({{ $item->purchase->id }})"
                                                                        data-toggle="modal"
                                                                        data-target="#purchaseModalDetails">
                                                                        {{ $item->total_cost }}
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @empty
                                                        <tr>
                                                            <td>No Date Found</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                            <div>
                                                {{ $data['purchase']->withQueryString()->fragment('purchases')->links() }}
                                            </div>
                                            <br>
                                            <hr />
                                            <table class="table table-bordered table-hover table-striped table-condensed">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Total Purchase Quantity</th>
                                                        <th>Total Purchase Amount</th>
                                                        <th>Total Purchase AVG Cost</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ $data['purchase_summary']->total_qty }}</td>
                                                        <td class="text-center">
                                                            {{ $data['purchase_summary']->total_amount }}</td>
                                                        <td class="text-center">
                                                            {{ number_format($data['product']->cost_price, 2) }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="purchaseReturn" class="tab-pane">
                    <div class="box purchase-return-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-star nb"></i> {{ $data['product']->name }}
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.purchase_return_pdf') }}" class="tip"
                                            title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.purchase_return_excel') }}" class="tip"
                                            title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image3" class="tip image" title=""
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
                                        <div id="PoRData_wrapper" class="dataTables_wrapper form-inline"
                                            role="grid">
                                            <table id=""
                                                class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                aria-describedby="PoRData_info">
                                                <thead>
                                                    <tr role="row">
                                                        <th>SL</th>
                                                        <th>Date</th>
                                                        <th>Purchase Id</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Grand Total</th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    @forelse ($data['purchase_return'] as $item)
                                                        <tr>
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="PurchaseReturnDetails({{ $item->purchase_return?->id }})"
                                                                data-toggle="modal"
                                                                data-target="#purchaseReturnModalDetails">
                                                                {{ $item->purchase_date }}</td>
                                                            <td class="text-center">
                                                                @if ($item->purchase_return?->purchase_id)
                                                                    @php
                                                                        $extrastr =
                                                                            $item->purchase_return?->purchase_id;
                                                                        if (
                                                                            strlen(
                                                                                $item->purchase_return?->purchase_id,
                                                                            ) < 6
                                                                        ) {
                                                                            $extrastr = substr(
                                                                                '000000',
                                                                                0,
                                                                                floor(
                                                                                    6 -
                                                                                        strlen(
                                                                                            $item->purchase_return
                                                                                                ?->purchase_id,
                                                                                        ),
                                                                                ),
                                                                            );
                                                                        }
                                                                    @endphp
                                                                    <a
                                                                        href="{{ route('admin.purchase.show', $item->purchase_return?->purchase_id) }}">
                                                                        PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->purchase_return?->purchase_id }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="PurchaseReturnDetails({{ $item->purchase_return?->id }})"
                                                                data-toggle="modal"
                                                                data-target="#purchaseReturnModalDetails">
                                                                {{ $item->quantity }}</td>
                                                            <td class="text-center"
                                                                onClick="PurchaseReturnDetails({{ $item->purchase_return?->id }})"
                                                                data-toggle="modal"
                                                                data-target="#purchaseReturnModalDetails">
                                                                {{ $item->purchase_cost }}</td>
                                                            <td>
                                                                <div class="text-right"
                                                                    onClick="PurchaseReturnDetails({{ $item->purchase_return?->id }})"
                                                                    data-toggle="modal"
                                                                    data-target="#purchaseReturnModalDetails">
                                                                    {{ $item->total_cost }}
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
                                            <div>
                                                {{ $data['purchase_return']->withQueryString()->fragment('purchaseReturn')->links() }}
                                            </div>
                                            <br>
                                            <hr />
                                            <table class="table table-bordered table-hover table-striped table-condensed">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Total Purchase Return Quantity</th>
                                                        <th>Total Purchase Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ $data['purchase_return_summary']->total_qty }}</td>
                                                        <td class="text-center">
                                                            {{ $data['purchase_return_summary']->total_amount }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="transfers" class="tab-pane">
                    <div class="box transfer-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-star-o nb"></i>{{ $data['product']->name }}</h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.tranfer_pdf') }}" id="pdf3"
                                            class="tip" title="" data-original-title="Download as PDF"><i
                                                class="icon fa fa-file-pdf-o"></i></a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.tranfer_excel') }}" id="xls3"
                                            class="tip" title="" data-original-title="Download as XLS"><i
                                                class="icon fa fa-file-excel-o"></i></a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image4" class="tip image" title=""
                                            data-original-title="Save Image"><i
                                                class="icon fa fa-file-picture-o"></i></a>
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
                                        <table id=""
                                            class="table table-bordered table-hover table-striped table-condensed dataTable"
                                            aria-describedby="TrRData_info">
                                            <thead>
                                                <tr role="row">
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Transfer Id</th>
                                                    <th>Warehouse (From)</th>
                                                    <th>Warehouse (To)</th>
                                                    <th>Quantity</th>
                                                </tr>
                                            </thead>


                                            <tbody role="alert" aria-live="polite" aria-relevant="all">

                                                @forelse ($data['transfer'] as $item)
                                                    @if ($item->transfer)
                                                        <tr class="" id="">
                                                            <td> {{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="transferDetails({{ $item?->transfer?->id }})"
                                                                data-toggle="modal" data-target="#transferModalDetails">
                                                                {{ $item?->transfer?->date ?? '' }}</td>
                                                            <td class="text-center">
                                                                @php
                                                                    $extrastr = $item?->transfer?->id;
                                                                    if (strlen($item?->transfer?->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item?->transfer?->id)),
                                                                        );
                                                                    } else {
                                                                        $extrastr = substr(
                                                                            '0000000',
                                                                            0,
                                                                            floor(7 - strlen($item?->transfer?->id)),
                                                                        );
                                                                    }
                                                                @endphp
                                                                <a
                                                                    href="{{ route('admin.transfer.show', $item?->transfer?->id) }}">
                                                                    TRF-{{ date('Ymd', strtotime($item?->transfer?->date)) . '-' . $extrastr . $item?->transfer?->id }}</a>
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="transferDetails({{ $item?->transfer?->id }})"
                                                                data-toggle="modal" data-target="#transferModalDetails">
                                                                {{ $item?->transfer?->warehouse ? ucfirst($item?->transfer?->warehouse?->name) : '' }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="transferDetails({{ $item?->transfer?->id }})"
                                                                data-toggle="modal" data-target="#transferModalDetails">
                                                                {{ $item?->transfer?->toWarehouse ? ucfirst($item?->transfer?->toWarehouse?->name) : '' }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="transferDetails({{ $item?->transfer?->id }})"
                                                                data-toggle="modal" data-target="#transferModalDetails">
                                                                {{ $item?->unit_quantity }}</td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td>No Data Found</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>
                                        </table>
                                        <div>
                                            {{ $data['transfer']->withQueryString()->fragment('transfers')->links() }}
                                        </div>
                                        <br>
                                        <hr />
                                        <table class="table table-bordered table-hover table-striped table-condensed">
                                            <thead>
                                                <tr role="row">
                                                    <th>Transfer from Warehouse</th>
                                                    <th>Transfer To Warehouse</th>
                                                    <th>Total Transfer Quantity</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $total_transfer_data = 0;
                                                $ti = 0;
                                            @endphp
                                            <tbody>
                                                @foreach ($data['transfer_summary'] as $trasnfer_data)
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ $trasnfer_data->from_warehouse_name }}</td>
                                                        <td class="text-center">{{ $trasnfer_data->to_warehouse_name }}
                                                        </td>
                                                        <td class="text-center">{{ $trasnfer_data->total_qty }}
                                                            @php
                                                                $total_transfer_data =
                                                                    $total_transfer_data + $trasnfer_data->total_qty;
                                                            @endphp
                                                        </td>
                                                    </tr>
                                                    {{ $ti++ }}
                                                @endforeach
                                                @if ($ti == 0)
                                                    <tr>
                                                        <td class="text-center" colspan="3">No transfer Found</td>

                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td colspan="2" class="text-right"><b>Total Quantity Transfer</b>
                                                    </td>
                                                    <td class="text-center"><b>{{ $total_transfer_data }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="quotes" class="tab-pane">
                    <div class="box quotion-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart-o nb"></i>{{ $data['product']->name }}
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.quatation_pdf') }}" class="tip"
                                            title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.quatation_excel') }}" class="tip"
                                            title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image5" class="tip image" title=""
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
                                        <div id="" class="dataTables_wrapper form-inline">
                                            <table id=""
                                                class="table table-bordered table-hover table-striped table-condensed dataTable">
                                                <thead>
                                                    <tr role="row">
                                                        <th>SL</th>
                                                        <th> Date </th>
                                                        <th> Reference No </th>
                                                        <th> Biller </th>
                                                        <th> Customer </th>
                                                        <th> Product (Qty) </th>
                                                        <th> Grand Total </th>
                                                        <th> Status </th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @forelse ($data['quotations'] as $item)
                                                        <tr class="odd">
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                {{ $item->quotation->quotation_date }}</td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                {{ ucfirst($item->quotation->reference_no) }}</td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                {{ ucfirst($item->quotation->biller->name) }}</td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                {{ ucfirst($item->quotation->customer ? $item->quotation->customer->name : '') }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                {{ $item->quotation->total_qty }}</td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                {{ $item->quotation->grand_total }}</td>
                                                            <td class="text-center"
                                                                onClick="quotationDetails({{ $item->quotation->id }})"
                                                                data-toggle="modal"
                                                                data-target="#quatationModalDetails">
                                                                @if ($item->quotation->order_status == 1)
                                                                    <span
                                                                        class="row_status label label-info">{{ 'Pending' }}</span>
                                                                @elseif($item->quotation->order_status == 2)
                                                                    <span
                                                                        class="row_status label label-seccess">{{ 'Sent' }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td>No Data Found!!!</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                            <div>
                                                {{ $data['quotations']->withQueryString()->fragment('quotes')->links() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="damages" class="tab-pane">
                    <div class="box quantity-adjsutment-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart-o nb"></i>{{ $data['product']->name }}
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.quantity_adjustment_pdf') }}" class="tip"
                                            title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.product.quantity_adjustment_excel') }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image6" class="tip image" title=""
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
                                        <div id="" class="dataTables_wrapper form-inline">
                                            <table id=""
                                                class="table table-bordered table-hover table-striped table-condensed dataTable">
                                                <thead>
                                                    <tr role="row">
                                                        <th>SL</th>
                                                        <th> Date </th>
                                                        <th> Reference No </th>
                                                        <th> Warehouse </th>
                                                        <th> Created By </th>
                                                        <th> Note </th>
                                                        <th> Type </th>
                                                        <th> Products </th>
                                                    </tr>
                                                </thead>


                                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                    @forelse ($data['quantity_adjustment'] as $item)
                                                        <tr>
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">{{ $item->quantity_adjustment->date }}
                                                            </td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">
                                                                {{ $item->quantity_adjustment->reference_no }}</td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">
                                                                {{ ucfirst($item->quantity_adjustment->warehouse->name) }}
                                                            </td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">
                                                                {{ ucfirst($item->quantity_adjustment->user->name) }}
                                                            </td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">{{ $item->quantity_adjustment->note }}
                                                            </td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">{{ $item->type }}
                                                            </td>
                                                            <td onClick="quantityAdjustmentDetails({{ $item->quantity_adjustment->id }})"
                                                                data-toggle="modal" data-target="#quantityModalDetails"
                                                                class="tip">
                                                                {{ $item->product->name }}-({{ $item->quantity }})
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td>No Data found!!!</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                            <div>
                                                {{ $data['quantity_adjustment']->withQueryString()->fragment('damages')->links() }}
                                            </div>
                                            <br>
                                            <hr />
                                            <table class="table table-bordered table-hover table-striped table-condensed">
                                                <thead>
                                                    <tr role="row">

                                                        <th>Total Addition Quantity</th>
                                                        <th>Total Substraction Quantity</th>
                                                        <th>Total Adjustments Quantity</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">{{ $data['adjustment_addition'] }}</td>
                                                        <td class="text-center">{{ $data['adjustment_subtraction'] }}
                                                        </td>
                                                        <td class="text-center">{{ $data['adjustment_summary'] }}</td>
                                                    </tr>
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
        <div class="modal fade" id="quatationModalDetails" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <span id="quotation_details_content"></span>

                </div>
            </div>
        </div>
        <div class="modal fade" id="quantityModalDetails" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <span id="quantity_details_content"></span>
            </div>
        </div>

        {{-- Start Purcchase Details --}}
        <div class="modal fade" id="purchaseModalDetails" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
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
        <div class="modal fade" id="returnModalDetails" tabindex="-1" role="dialog"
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
        <div class="modal fade" id="transferModalDetails" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-xs btn-default no-print pull-right"
                        style="margin-right:15px;" onclick="window.print();">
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
<style>
    .warehous-info-table th,
    .warehous-info-table td {
        text-align: center;
        width: calc(100% / 6);
        /* 6 columns → 100/6 = ~16.66% */
        white-space: nowrap;
        /* prevents text wrapping */
    }

    #stockHistories table tr td {
        text-align: center;
    }
</style>

@push('scripts')
    <script>
        function customerView(customerId) {
            // console.log(customerId);
            $.ajax({

                    url: '{{ URL::route('admin.customers.show', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId,
                    },

                })

                .done(function(data) {

                    $("#customer_details_content").html(data.html);
                    // console.log(data);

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

        function quotationDetails(id) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.quotation.modal.view') }}',
                    type: 'GET',
                    data: {
                        quotation_id: id
                    },

                })
                .done(function(data) {

                    $("#quotation_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function quantityAdjustmentDetails(qaId) {
            // console.log(qaId);
            $.ajax({
                    url: '{{ URL::route('admin.quantity_adjustments.show', 'qaId') }}',
                    type: 'GET',
                    data: {
                        id: qaId
                    },

                })
                .done(function(data) {

                    $("#quantity_details_content").html(data.html);
                    // console.log(data);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function purchaseDetails(purchasetId) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.modal', 'purchasetId') }}',
                    type: 'GET',
                    data: {
                        id: purchasetId
                    },

                })
                .done(function(data) {

                    $("#purchase_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function PurchaseReturnDetails(pReturntId) {
            // console.log(pReturntId);
            $.ajax({
                    url: '{{ URL::route('admin.purchasereturn.modal', 'pReturntId') }}',
                    type: 'GET',
                    data: {
                        id: pReturntId
                    },

                })
                .done(function(data) {

                    $("#purchase_return_details_content").html(data.html);
                    // console.log(data);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        };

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

        function transferDetails(transferId) {
            // console.log(transferId);
            $.ajax({
                    url: '{{ route('admin.transfer.modal', ':ID') }}'.replace(':ID', transferId),
                    type: 'GET',
                    data: {
                        id: transferId
                    },
                })
                .done(function(data) {

                    $("#transfer_details_content").html(data.html);
                    // console.log(data);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        };
    </script>
@endpush

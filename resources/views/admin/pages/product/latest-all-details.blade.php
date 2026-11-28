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
                <li class="active"><a href="#details" class="tab-grey">Product Details</a></li>
                <li class=""><a href="#stockHistories" class="tab-grey">Stock Histories</a></li>
                <li class=""><a href="#chart" class="tab-grey">Chart</a></li>
                <li class=""><a href="#sales" class="tab-grey">Sales</a></li>
                @if (!empty($data['has_combo']))
                    <li class=""><a href="#combo-sales" class="tab-grey">Combo Sales</a></li>
                @endif
                <li class=""><a href="#return" class="tab-grey">Return</a></li>
                <li class=""><a href="#purchases" class="tab-grey">Purchases</a></li>
                <li class=""><a href="#purchaseReturn" class="tab-grey">Purchases Return</a></li>
                <li class=""><a href="#transfers" class="tab-grey">Transfers</a></li>
                <li class=""><a href="#quotes" class="tab-grey">Quotations</a></li>
                <li class=""><a href="#damages" class="tab-grey">Quantity Adjustments</a></li>
            </ul>

            <div class="tab-content">
                <div id="details" class="tab-pane active" style="">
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
                                                                {!! $generator->getBarcode($data['product']->sku, $generator::TYPE_CODE_128, 1, 25) !!} </td>
                                                            <td style="width:70%;">
                                                                {!! QrCode::size(50)->generate(route('admin.product.all_details', $data['product']->id)) !!}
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
                                                                @if (!empty($data['last_purchase_cost']) && $data['last_purchase_cost'] > 0)
                                                                    {{ $data['last_purchase_cost'] }}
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
                                                <div class="col-xs-6">

                                                    <h3 class="bold">Warehouse Quantity</h3>
                                                    <div class="table-responsive">
                                                        <table
                                                            class="table table-bordered table-striped table-condensed dfTable warehous-info-table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Warehouse Name dd</th>
                                                                    <th>Quantity (Racks)</th>
                                                                    <th>SH Price</th>
                                                                    <th>SH Offer Price</th>
                                                                    <th>Sale Price (for Eurasia)</th>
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
                                                    @php
                                                        $hasSpecialPrices = $data['product']->productPrices->contains(function ($item) {
                                                            return $item->warehouse && (
                                                                !empty($item->special_price_sh)
                                                                || !empty($item->special_price_eu)
                                                                || !empty($item->special_price_start_date_sh)
                                                                || !empty($item->special_price_end_date_sh)
                                                                || !empty($item->special_price_start_date_eu)
                                                                || !empty($item->special_price_end_date_eu)
                                                            );
                                                        });
                                                    @endphp

                                                    @if ($hasSpecialPrices)
                                                        <h3 class="bold">Special Price</h3>
                                                        <div class="table-responsive">
                                                            <table
                                                                class="table table-bordered table-striped table-condensed dfTable warehous-info-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Warehouse</th>
                                                                        <th>Special Price SH</th>
                                                                        <th>Special Start Date SH</th>
                                                                        <th>Special End Date SH</th>
                                                                        <th>Special Price EU</th>
                                                                        <th>Special Start Date EU</th>
                                                                        <th>Special End Date EU</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($data['product']->productPrices as $item)
                                                                        @if ($item->warehouse)
                                                                            <tr>
                                                                                <td>{{ ucfirst($item->warehouse->name) }}</td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->special_price_sh ? $item->special_price_sh : '' }}</strong>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->special_price_start_date_sh ? \Carbon\Carbon::parse($item->special_price_start_date_sh)->format('d-m-Y') : '' }}</strong>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->special_price_end_date_sh ? \Carbon\Carbon::parse($item->special_price_end_date_sh)->format('d-m-Y') : '' }}</strong>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->special_price_eu ? $item->special_price_eu : '' }}</strong>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->special_price_start_date_eu ? \Carbon\Carbon::parse($item->special_price_start_date_eu)->format('d-m-Y') : '' }}</strong>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->special_price_end_date_eu ? \Carbon\Carbon::parse($item->special_price_end_date_eu)->format('d-m-Y') : '' }}</strong>
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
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
                <div id="stockHistories" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'stockHistories']) }}">
                </div>
                <div id="chart" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'chart']) }}">
                </div>
                <div id="sales" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'sales']) }}">
                </div>
                @if (!empty($data['has_combo']))
                    <div id="combo-sales" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'combo-sales']) }}">
                    </div>
                @endif

                <div id="return" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'return']) }}">
                </div>

                <div id="purchases" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'purchases']) }}">
                </div>

                <div id="purchaseReturn" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'purchaseReturn']) }}">
                </div>

                <div id="transfers" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'transfers']) }}">
                </div>

                <div id="quotes" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'quotes']) }}">
                </div>

                <div id="damages" class="tab-pane" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'damages']) }}">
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
    .warehous-info-table {
        width: 100%;
        table-layout: fixed;
    }

    .warehous-info-table th,
    .warehous-info-table td {
        text-align: center;
        vertical-align: middle !important;
        white-space: normal !important;
        word-break: break-word;
    }

    #stockHistories table tr td {
        text-align: center;
    }
</style>

@push('scripts')
    <script src="{{ asset('admin/js/hc/highcharts.js') }}"></script>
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

        function loadProductTab(selector, url) {
            var $pane = $(selector);
            if (!$pane.length) return;
            if ($pane.data('loading')) return;

            $pane.data('loading', true);
            $pane.html(
                '<div class="text-center" style="padding: 60px 20px;">' +
                '  <i class="fa fa-spinner fa-spin fa-3x fa-fw" style="color: #3c8dbc;"></i>' +
                '  <p style="margin-top: 15px; font-size: 15px; color: #555;">Loading tab data, please wait...</p>' +
                '</div>'
            );

            var requestUrl = url.split('#')[0];

            $.ajax({
                url: requestUrl,
                type: 'GET',
                dataType: 'html'
            })
            .done(function(html) {
                $pane.html(html);
                $pane.data('loaded', true);
                $pane.data('loading', false);
                $pane.find('.tip').tooltip();
            })
            .fail(function() {
                $pane.data('loading', false);
                $pane.html(
                    '<div class="alert alert-danger text-center" style="margin: 30px;">' +
                    '  <p><strong>Failed to load tab data.</strong></p>' +
                    '  <button type="button" class="btn btn-sm btn-default" onclick="loadProductTab(\'' + selector + '\', \'' + url + '\')">' +
                    '    <i class="fa fa-refresh"></i> Retry' +
                    '  </button>' +
                    '</div>'
                );
            });
        }

        $(document).on('shown.bs.tab', '#myTab a', function(e) {
            var target = $(e.target).attr('href');
            var $pane = $(target);
            var url = $pane.data('tab-url');
            if (url && !$pane.data('loaded')) {
                loadProductTab(target, url);
            }
        });

        $(document).on('click', '.tab-pane .pagination a', function(e) {
            e.preventDefault();
            var pageUrl = $(this).attr('href');
            if (!pageUrl || pageUrl === '#' || pageUrl.indexOf('javascript:') === 0) return;
            var $pane = $(this).closest('.tab-pane');
            var selector = '#' + $pane.attr('id');
            loadProductTab(selector, pageUrl);
            var $tabNav = $('#myTab');
            if ($tabNav.length) {
                $('html, body').animate({ scrollTop: $tabNav.offset().top - 20 }, 200);
            }
        });

        $(document).on('click', '.toggle-tab-filter', function(e) {
            e.preventDefault();
            $(this).closest('.box').find('.tab-filter-box').slideToggle(200);
        });

        $(document).on('submit', '.ajax-tab-filter-form', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            var tabUrl = $(this).data('tab-url');
            var targetPane = $(this).closest('.tab-pane');
            var selector = '#' + targetPane.attr('id');
            var separator = tabUrl.indexOf('?') !== -1 ? '&' : '?';
            loadProductTab(selector, tabUrl + separator + formData);
        });

        $(document).on('click', '.tab-filter-reset, .tab-clear-all', function(e) {
            e.preventDefault();
            var resetUrl = $(this).data('reset-url');
            var targetPane = $(this).closest('.tab-pane');
            var selector = '#' + targetPane.attr('id');
            loadProductTab(selector, resetUrl);
        });

        $(document).ready(function() {
            var activeHash = window.location.hash;
            if (activeHash && $(activeHash).length) {
                $('#myTab a[href="' + activeHash + '"]').tab('show');
                var $activePane = $(activeHash);
                var url = $activePane.data('tab-url');
                if (url && !$activePane.data('loaded')) {
                    loadProductTab(activeHash, url);
                }
            }
        });
    </script>
@endpush

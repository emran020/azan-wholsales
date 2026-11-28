<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
    }
</style>
<div class="row" style="width:20cm">
    <div class="col-xs-5">
        @php
            $pdfFeatureImage = $data['product']->resolveFeatureImage();
        @endphp
        @if ($pdfFeatureImage)
            <img id="pr-image" src="{{ $pdfFeatureImage['url'] }}"
                alt="Product-Image" class="img-responsive img-thumbnail">
        @endif
    </div>
    <div class="col-xs-7">
        <div class="table-responsive">
            <table class="table table-borderless table-striped table-right-left">
                <tbody>
                    <tr>
                        <td style="background-color:#FFF; text-align:right">Barcode</td>
                        <td style="background-color:#FFF; font-weight:100">QRcode</td>
                    </tr>
                    <tr>
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                        <td style="">
                            {!! $generator->getBarcode($data['product']->sku, $generator::TYPE_CODE_128, 1.5, 50) !!} </td>
                        <td style="width:70%;">
                            <img
                                src="data:image/png;base64, {{ base64_encode(QrCode::size(100)->generate(route('admin.product.all_details', $data['product']->id))) }} ">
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
                        <td>{{ $data['product']->cost_price }}</td>
                    </tr>
                    <tr>
                        <td>Avg Cost</td>
                        <td>{{ $data['product']->avg_cost }}</td>
                    </tr>


                </tbody>
            </table>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-xs-12">
        <div class="row">
            <div class="col-xs-12">

                <h3 class="bold">Warehouse Quantity</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed dfTable three-columns">
                        <thead>
                            <tr>
                                <th>Warehouse Name</th>
                                <th>Quantity (Racks)</th>
                                <th>Sale Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data['product']->productPrices as $item)
                                @if ($item->warehouse)
                                    <tr>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td class="text-center">
                                            <strong>{{ $item->quantity }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <strong>{{ number_format($item->price, 2) }}</strong>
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
            <div class="col-xs-7">
            </div>
        </div>
    </div>

    <div class="col-xs-12"></div>
</div>

<h3><b>{{ $result->name }}</b></h3>
@php
    $modalFeatureImage = $result->resolveFeatureImage();
    $modalGalleryImages = $result->resolveGalleryImages();
@endphp
<div class="row">
    <div class="col-xs-5">
        @if ($modalFeatureImage)
            <img id="pr-image" src="{{ $modalFeatureImage['url'] }}"
                alt="Product-Image" class="img-responsive img-thumbnail">
        @endif
        <div id="multiimages" class="padding10">
            @forelse ($modalGalleryImages as $item)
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
            <table class="table table-borderless table-striped dfTable table-right-left">
                <tbody>
                    <tr>
                        <td style="background-color:#FFF; text-align:right">Barcode</td>
                        <td style="background-color:#FFF; font-weight:100">QRcode</td>
                    </tr>
                    <tr>
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                        <td style="width:30%;">
                            {!! $generator->getBarcode($result->sku, $generator::TYPE_CODE_128, 1, 25) !!}
                        </td>
                        <td style="width:70%;">
                            {!! QrCode::size(50)->generate(route('admin.product.all_details', $result->id)) !!}
                        </td>
                    </tr>
                    <tr>
                        <td>Type</td>
                        <td>Standard</td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td>{{ $result->name }}</td>
                    </tr>
                    <tr>
                        <td>SKU</td>
                        <td>{{ $result->sku }}</td>
                    </tr>
                    <tr>
                        <td>Brand</td>
                        <td>{{ $result->brand ? $result->brand->brand_name : '' }}</td>
                    </tr>
                    <tr>
                        <td>Categories</td>
                        <td>
                            @forelse ($result->categories as $item)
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
                            @forelse ($result->categories as $item)
                                {{ $item->name }},
                            @empty
                                Category Not Found!
                            @endforelse

                        </td>
                    </tr>

                    @if ($result->product_type == 4)
                        <tr>
                            <td>Generic</td>
                            <td>{{ $result->generic ? $result->generic->name : 'Not set' }}</td>
                        </tr>
                        <tr>
                            <td>Product Form</td>
                            <td>{{ $result->productForm ? $result->productForm->name : 'Not set' }}</td>
                        </tr>
                        <tr>
                            <td>Cold Chain</td>
                            <td>
                                @if ($result->cold_chain)
                                    <span style="display:inline-flex; align-items:center; gap:5px; background:#e7f3fb; color:#1c7fb0; border:1px solid #bcdff5; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; white-space:nowrap;">
                                        <i class="fa fa-tint"></i> Cold Chain
                                    </span>
                                @else
                                    <span style="display:inline-flex; align-items:center; gap:5px; background:#fff6ea; color:#b96d0e; border:1px solid #f5dcb3; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; white-space:nowrap;">
                                        <i class="fa fa-sun-o"></i> Cold Chain Free
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td>Unit</td>
                        <td>{{ $result->unit ? $result->unit->name : 'Unit Not Found!' }}</td>
                    </tr>
                    <tr>
                        <td>Last Purchase Cost</td>
                        <td>
                            <strong>
								@if($result->last_cost_price=='' || $result->last_cost_price==0.00)
									{{ $result->cost_price }}
								@else
								{{ $result->last_cost_price }}
								@endif
							</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>Avg Cost</td>
                        <td>
                            <strong> {{ $result->cost_price }} </strong>
                        </td>
                    </tr>
					<tr>
                        <td>Whole Sale price</td>
                        <td>
                            <strong> {{ $result->wholesale_price }} </strong>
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

                <h3 class="bold">Warehouse Quantity</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed warehous-info-table">
                        <thead>
                            <tr>
                                <th>Warehouse</th>
                                <th>Quantity</th>
                                <th>SH Price</th>
                                <th>SH Offer</th>
                                <th>EU Price</th>
                                <th>EU Offer</th>
                                <th>Offer Start Date</th>
                                <th>Offer End Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($result->productPrices as $item)
                                @if ($item->warehouse)
                                    <tr>
                                        <td>{{ ucfirst($item->warehouse->name) }}</td>
                                        <td class="text-center"><strong>{{ $item->quantity }}</strong></td>
                                        <td class="text-center"><strong>{{ $item->price }}</strong></td>
                                        <td class="text-center">
                                            <strong>{{ $item->offer_price ? $item->offer_price : '' }}</strong>
                                        </td>
                                        <td class="text-center"><strong>{{ $item->price_2 }}</strong></td>
                                        <td class="text-center">
                                            <strong>{{ $item->offer_price_2 ? $item->offer_price_2 : '' }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <strong> {{ $item->offer_start_date_2 ? \Carbon\Carbon::parse($item->offer_start_date_2)->format('d-m-Y') : '' }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <strong> {{ $item->offer_end_date_2 ? \Carbon\Carbon::parse($item->offer_end_date_2)->format('d-m-Y') : '' }}</strong>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                Product Price Not Found!
                            @endforelse

                        </tbody>
                    </table>
                </div>

                @php
                    $hasSpecialPrices = $result->productPrices->contains(function ($item) {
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
                    <h3 class="bold" style="margin-top: 15px;">Special Price</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-condensed warehous-info-table">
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
                                @foreach ($result->productPrices as $item)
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
            <a href="{{ route('admin.product.print-product-label', $result->id) }}" target="_blank" class="tip btn btn-primary" title="" data-original-title="Print Barcode/Label">
                <i class="fa fa-print"></i>
                <span class="hidden-sm hidden-xs">Print Label</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.product.edit-product-label', $result->id) }}" target="_blank" class="tip btn btn-success" title="" data-original-title="Print Barcode/Label">
                <i class="fa fa-pencil"></i>
                <span class="hidden-sm hidden-xs">Edit Label</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-primary" title="" data-original-title="PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        @can('products-edit')
        <div class="btn-group">
            <a href="{{ $result->edit_route }}"
                class="tip btn btn-warning tip" title="" data-original-title="Edit Product">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        @endcan
        <div class="btn-group">
            <a href="{{$result->product_type == '1' ? route('admin.product.all_details', $result->id) : route('admin.combo-products.show', $result->id) }}" target="_blank" class="tip btn btn-info tip" title="" data-original-title="Go To Details">
                <i class="fa fa-eye"></i>
                <span class="hidden-sm hidden-xs">Go To Details</span>
            </a>
        </div>
        @can('products-delete')
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger" data-original-title="Delete Product"
                onclick="
                var cnfrm = confirm('Are you sure you want to delete this record?');
                if(cnfrm){
                event.preventDefault();
                document.getElementById('delete-form-{{ $result->id }}').submit();
                }">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>
            <form method="POST" id="delete-form-{{ $result->id }}"
                action="{{ route('admin.products.destroy', [$result->id]) }}">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="DELETE">
            </form>
        </div>
        @endcan
    </div>
</div>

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
</style>

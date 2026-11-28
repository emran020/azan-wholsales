<div class="box">
    <div class="box-content">
        <div class="row">
            <div class="row">
                <div class="col-xs-4">
                    @php
                        $modalFeatureImage = $data['product_details']->resolveFeatureImage();
                        $modalGalleryImages = $data['product_details']->resolveGalleryImages();
                    @endphp
                    @if ($modalFeatureImage)
                        <img id="pr-image"
                            src="{{ $modalFeatureImage['url'] }}"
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
                <div class="col-xs-8">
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
                                    <td style="width:40px">
                                        {!! $generator->getBarcode($data['product_details']->sku, $generator::TYPE_CODE_128, 1, 50) !!} </td>
                                    <td style="width:60%;">
                                        {!! QrCode::size(100)->generate(route('admin.group-products.show', $data['product_details']->id)) !!}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Type</td>
                                    <td>Standard</td>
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
                                        <strong> {{ $data['product_details']->productPrice->price ?? 0 }} </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Savers Hall Offer Price</td>
                                    <td>
                                        <strong> {{ $data['product_details']->productPrice->offer_price ?? 0 }} </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Eurasiasupplies Price</td>
                                    <td>
                                        <strong> {{ $data['product_details']->productPrice->price_2 ?? 0 }} </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Eurasiasupplies Offer Price</td>
                                    <td>
                                        <strong> {{ $data['product_details']->productPrice->offer_price_2 ?? 0 }} </strong>
                                    </td>
                                </tr>
{{-- 
                                <tr>
                                    <td>Warehouse Quantity</td>
                                    <td>
                                        @forelse ($data['product_details']->productPrices as $priceItem)
                                            @if ($priceItem->warehouse)
                                                <span>{{ ucfirst($priceItem->warehouse->name) }}: <strong>{{ $priceItem->quantity ?? 0 }}</strong></span><br>
                                            @endif
                                        @empty
                                            <strong> {{ $data['product_details']->productPrice->quantity ?? 0 }} </strong>
                                        @endforelse
                                    </td>
                                </tr> --}}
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
                                            <th>SKU</th>
                                            <th>Product Name</th>
                                            <th>SH Price</th>
                                            <th>EU Price</th>
                                            <th>Stock Quantity</th>
                                            <th>Offer Quantity</th>
                                            <th>Brand</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_sh_price = 0;
                                            $total_eu_price = 0;
                                            $total_offer_qty = 0;
                                        @endphp
                                        @forelse ($data['product_details']->comboProducts as $key => $item)
                                            @php
                                                $item_sh_price = $item->product->productPrice->price ?? 0;
                                                $item_eu_price = $item->product->productPrice->price_2 ?? 0;
                                                $item_offer_qty = $item->offer_quantity ?? 1;
                                                $total_sh_price += $item_sh_price * $item_offer_qty;
                                                $total_eu_price += $item_eu_price * $item_offer_qty;
                                                $total_offer_qty += $item_offer_qty;
                                            @endphp
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center" onclick="productDetails({{ $item->product->id }})"
                                                    data-toggle="modal" data-target="#modalDetails"
                                                    data-original-title="Details Product">{{ $item->product->sku }}
                                                </td>
                                                <td onclick="productDetails({{ $item->product->id }})" data-toggle="modal"
                                                    data-target="#modalDetails" data-original-title="Details Product">
                                                    {{ $item->product->name }}</td>
                                                <td class="text-center" onclick="productDetails({{ $item->product->id }})"
                                                    data-toggle="modal" data-target="#modalDetails"
                                                    data-original-title="Details Product">
                                                    {{ $item_sh_price }}
                                                </td>
                                                <td class="text-center" onclick="productDetails({{ $item->product->id }})"
                                                    data-toggle="modal" data-target="#modalDetails"
                                                    data-original-title="Details Product">
                                                    {{ $item_eu_price }}
                                                </td>
                                                <td onclick="productDetails({{ $item->product->id }})" data-toggle="modal"
                                                    data-target="#modalDetails" data-original-title="Details Product">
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
                                                <td class="text-center" onclick="productDetails({{ $item->product->id }})"
                                                    data-toggle="modal" data-target="#modalDetails"
                                                    data-original-title="Details Product">
                                                    {{ $item->offer_quantity }}</td>
                                                <td class="text-center" onclick="productDetails({{ $item->product->id }})"
                                                    data-toggle="modal" data-target="#modalDetails"
                                                    data-original-title="Details Product">
                                                    {{ $item->product->brand ? $item->product->brand->brand_name : 'No Brand Found!' }}
                                                </td>
                                            </tr>
                                        @empty
                                            Product Price Not Found!
                                        @endforelse

                                    </tbody>
                                    <tfoot>
                                        <tr style="background-color: #f9f9f9; font-weight: bold;">
                                            <td colspan="3" class="text-right">Total:</td>
                                            <td class="text-center">{{ $total_sh_price }}</td>
                                            <td class="text-center">{{ $total_eu_price }}</td>
                                            <td></td>
                                            <td class="text-center">{{ $total_offer_qty }}</td>
                                            <td></td>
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
                        <a href="#" class="tip btn btn-primary" title="" data-original-title="PDF">
                            <i class="fa fa-download"></i>
                            <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    @can('combo-products-edit')
                        <div class="btn-group">
                            <a href="{{ $data['product_details']->edit_route }}"
                                class="tip btn btn-warning tip" title="" data-original-title="Edit Product">
                                <i class="fa fa-edit"></i>
                                <span class="hidden-sm hidden-xs">Edit</span>
                            </a>
                        </div>
                    @endcan
                    @can('combo-products-delete')
                        <div class="btn-group">
                            <a href="#" class="tip btn btn-danger" data-original-title="Delete Product"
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

<div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                    onclick="window.print();">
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
    </script>
@endpush

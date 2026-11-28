<div class="box">
    <div class="box-content">
        <div class="row">
            <div class="row">
                <div class="col-xs-5">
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
                                    <td>Price</td>
                                    <td>
                                        @php
                                            $group_product_id = \App\Models\GroupProduct::where('group_product_id', $data['product_details']->id)
                                                ->pluck('product_id')
                                                ->toArray();
                                            $data['min_price'] = \App\Models\ProductPrice::whereIn('product_id', $group_product_id)->min('price');
                                            $data['max_price'] = \App\Models\ProductPrice::whereIn('product_id', $group_product_id)->max('price');
                                            
                                        @endphp
                                        <strong> {{ $data['min_price'] }} </strong> -
                                        <strong>{{ $data['max_price'] }}</strong>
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

                            <h3 class="bold">Under Group Product list</h3>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-condensed">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>SKU</th>
                                            <th>Product Name</th>
                                            <th>Brand</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data['product_details']->groupProducts as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center" onclick="productDetails({{ $item->product->id }})"
                                                    data-toggle="modal" data-target="#modalDetails"
                                                    data-original-title="Details Product">{{ $item->product->sku }}
                                                </td>
                                                <td style="vertical-align: middle;">
                                                    <a href="{{ route('admin.product.all_details', $item->product->id) }}"
                                                        target="_blank" class="text-primary"
                                                        style="text-decoration: none;">
                                                        {{ $item->product->name }}
                                                    </a>
                                                </td>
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
                    <div class="btn-group">
                        <a href="{{ $data['product_details']->edit_route }}"
                            class="tip btn btn-warning tip" title="" data-original-title="Edit Product">
                            <i class="fa fa-edit"></i>
                            <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div>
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

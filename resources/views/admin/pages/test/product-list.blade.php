<table class="table table-bordered table-hover table-striped reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th style="min-width:40px; width: 40px; text-align: center;">
                Image
            </th>
            <th>Sku</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Category</th>
            <th>Cost</th>
            <th>Quantity</th>
            <th>Total Quantity</th>
            <th style="width:100px;">Actions</th>
        </tr>
    </thead>
    <tbody id="tbody">
        @foreach ($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="">
                    <div class="text-center">
                        <a href="{{ $product->resolveFeatureImage()['url'] ?? '' }}"
                            data-toggle="lightbox">
                            @if ($product->productImages)
                                <img src="{{ $product->resolveFeatureImage()['url'] ?? '' }}" alt=""
                                    style="width:30px; height:30px;">
                                {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                            @endif
                        </a>
                    </div>
                </td>
                <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    {{ $product->sku }} </td>
                <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    {{ $product->name }}</td>
                <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    {{ $product->brand ? $product->brand->brand_name : '' }}</td>
                <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    {{ $product->categories[0]->name }}</td>
                <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    {{ $product->cost_price }}</td>

                <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    @php
                        $total_qty = 0;
                    @endphp
                    @forelse ($product->productPrices as $item)
                        <span>{{ ucfirst($item->warehouse->name) }}
                        </span>: <b>{{ $item->quantity }}
                        </b><br>
                        @php
                            $total_qty += $item->quantity;
                        @endphp
                    @empty
                        <span>Data Not Found!</span>
                    @endforelse
                </td>
                <td class="text-center" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                    data-target="#modalDetails" class="tip" data-original-title="Details Product">
                    <b>{{ $total_qty }}</b>
                </td>

                {{-- {{ Str::limit($brand->logo_description, 50) }} --}}
                <td>
                    <div class="text-center">
                        <div class="btn-group text-left">
                            <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                data-toggle="dropdown">Actions <span class="caret"></span></button>
                            <ul class="dropdown-menu pull-right" role="menu">
                                <li>
                                    <a href="{{ route('admin.product.all_details', $product->id) }}">
                                        <i class="fa fa-file-text"></i> Product All Details
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.sales.sales_search', $product->id) }}">
                                        <i class="fa fa-file"></i> Sale Details
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.products.edit', $product->id) }}">
                                        <i class="fa fa-edit"></i> Edit Product
                                    </a>
                                </li>
                                <li>
                                    <a class="" href="#" onclick="
                        var result = confirm('Are you sure you want to delete this record?');
                        if(result){
                        event.preventDefault();
                        document.getElementById('delete-form-{{ $product->id }}').submit();
                        }">
                                        <i class="fa fa-trash-o"></i> Delete Product
                                    </a>
                                    <form method="POST" id="delete-form-{{ $product->id }}"
                                        action="{{ route('admin.products.destroy', [$product->id]) }}">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="_method" value="DELETE">
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $products->links() }}
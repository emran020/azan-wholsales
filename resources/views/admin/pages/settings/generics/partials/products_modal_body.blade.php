<div id="generic-products-modal-root" data-assign-url="{{ route('admin.generics.assign-categories', $generic->id) }}">
    <div id="generic_modal_success_alert" class="alert alert-success" style="display:none; margin-bottom:12px; padding:9px 14px; border-radius:8px; font-size:13px;"></div>

    {{-- Active Categories (status = 1) Multi-Select --}}
    <div style="margin-bottom:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 14px;">
        <label for="generic_modal_category_id" style="font-size:12px; font-weight:700; color:#2d3748; margin-bottom:6px; display:block;">
            <i class="fa fa-sitemap" style="color:#667eea;"></i> Categories (Active) <span style="color:#e53e3e;">*</span>
        </label>
        <select class="form-control skip" name="category_id[]" id="generic_modal_category_id" multiple="multiple" required style="width:100%;">
            @foreach ($categories as $categoryOption)
                <option value="{{ $categoryOption['id'] }}" {{ in_array((int) $categoryOption['id'], $assignedCategoryIds ?? [], true) ? 'selected' : '' }}>
                    {{ $categoryOption['label'] }}
                </option>
            @endforeach
        </select>
        <div id="generic_modal_category_error" class="text-danger" style="display:none; font-size:12px; font-weight:600; margin-top:6px;"></div>
    </div>

    <div id="generic_modal_product_error" class="alert alert-danger" style="display:none; margin-bottom:12px; padding:8px 12px; border-radius:8px; font-size:12px; font-weight:600;"></div>

    {{-- Search & Count Bar --}}
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px 14px;">
        <form class="js-generic-products-search-form" action="{{ route('admin.generics.show', $generic->id) }}" method="GET" style="display:flex; flex:1; min-width:240px; gap:8px; margin:0;">
            <div style="position:relative; flex:1;">
                <i class="fa fa-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#a0aec0;"></i>
                <input type="text"
                       name="keyword"
                       value="{{ $keyword }}"
                       placeholder="Search products by name or SKU..."
                       class="form-control"
                       style="padding-left:30px; height:32px; border-radius:6px; border:1px solid #cbd5e0; font-size:13px;">
            </div>
            <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px; font-weight:600;">
                <i class="fa fa-search"></i> Search
            </button>
            @if($keyword !== '')
                <button type="button"
                        class="btn btn-default btn-sm js-generic-products-reset"
                        data-url="{{ route('admin.generics.show', $generic->id) }}"
                        style="border-radius:6px;">
                    <i class="fa fa-refresh"></i>
                </button>
            @endif
        </form>

        <div style="display:flex; align-items:center; gap:8px; font-size:12px; font-weight:600; color:#4a5568;">
            <span id="js-generic-selected-badge" style="display:none; background:#e6fffa; color:#234e52; border:1px solid #81e6d9; padding:4px 10px; border-radius:20px;">
                <span id="js-generic-selected-count">0</span> Selected
                <a href="#" class="js-generic-clear-selection" style="color:#c53030; margin-left:5px; text-decoration:none;" title="Clear selection">&times;</a>
            </span>
            <span style="background:#ebf4ff; color:#2b6cb0; padding:4px 10px; border-radius:20px;">
                {{ $products->total() }} {{ \Illuminate\Support\Str::plural('Product', $products->total()) }}
            </span>
        </div>
    </div>

    {{-- Products Table --}}
    <div style="border:1px solid #e2e8f0; border-radius:8px; overflow:hidden;">
        <div class="table-responsive">
            <table class="table table-hover table-condensed" style="margin:0;">
                <thead>
                    <tr style="background:#f7fafc;">
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; width:38px; text-align:center;">
                            <input type="checkbox"
                                   class="skip"
                                   id="js-generic-select-all-products"
                                   style="cursor:pointer; margin:0;"
                                   title="Select all products on this page"
                                   {{ $products->isEmpty() ? 'disabled' : '' }}>
                        </th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; width:42px;">#</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; width:52px; text-align:center;">Image</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; width:105px;">SKU</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px;">Product Name</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px;">Categories</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px;">Form / Pack</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px;">Brand</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; text-align:right; width:85px;">Price</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; text-align:center; width:92px;">Status</th>
                        <th style="font-size:12px; font-weight:700; color:#4a5568; padding:10px 12px; text-align:center; width:80px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $featureImage = $product->resolveFeatureImage();
                            $warehousePrice = $product->prices->first();
                            $isAssignedInCategoryProduct = in_array((int) $product->id, $assignedProductIds ?? [], true);
                            $detailsUrl = (int) $product->product_type === 4
                                ? route('admin.product.all-medecine-details', $product->id)
                                : route('admin.product.all-details', $product->id);
                        @endphp
                        <tr class="js-generic-product-row" data-product-id="{{ $product->id }}">
                            <td style="padding:10px 12px; vertical-align:middle; text-align:center;">
                                <input type="checkbox"
                                       class="skip js-generic-product-checkbox"
                                       name="product_ids[]"
                                       value="{{ $product->id }}"
                                       {{ $isAssignedInCategoryProduct ? 'checked' : '' }}
                                       style="cursor:pointer; margin:0;">
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; color:#718096; font-size:12px;">
                                {{ $products->firstItem() + $loop->index }}
                            </td>
                            <td style="padding:8px 12px; vertical-align:middle; text-align:center;">
                                @if (!empty($featureImage['url']))
                                    <img src="{{ $featureImage['url'] }}"
                                         alt="{{ $product->name }}"
                                         style="width:34px; height:34px; object-fit:cover; border-radius:6px; border:1px solid #e2e8f0;">
                                @else
                                    <div style="width:34px; height:34px; margin:0 auto; border-radius:6px; background:#edf2f7; color:#a0aec0; display:flex; align-items:center; justify-content:center;">
                                        <i class="fa fa-medkit"></i>
                                    </div>
                                @endif
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; font-size:12px;">
                                <code>{{ $product->sku ?: '—' }}</code>
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle;">
                                <div style="font-weight:600; color:#2d3748; font-size:13px;">{{ $product->name }}</div>
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; font-size:12px;">
                                @if ($product->categories->isNotEmpty())
                                    <div style="display:flex; flex-wrap:wrap; gap:4px; max-width:210px;">
                                        @foreach ($product->categories as $cat)
                                            <span style="background:#eef2ff; color:#434190; border:1px solid #c3dafe; font-size:11px; font-weight:600; padding:2px 7px; border-radius:12px;">
                                                {{ $cat->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color:#a0aec0;">—</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; font-size:12px; color:#4a5568;">
                                @if ($product->productForm)
                                    <span style="background:#edf2f7; color:#2d3748; font-size:11px; font-weight:600; padding:2px 8px; border-radius:12px;">
                                        {{ $product->productForm->name }}
                                    </span>
                                @endif
                                @if ($product->pack_label)
                                    <div style="font-size:11px; color:#718096; margin-top:2px;">{{ $product->pack_label }}</div>
                                @elseif (!$product->productForm)
                                    <span style="color:#a0aec0;">—</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; font-size:12px; color:#4a5568;">
                                {{ $product->brand?->brand_name ?: '—' }}
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; text-align:right; font-weight:600; font-size:13px; color:#2d3748;">
                                {{ $warehousePrice ? number_format((float) $warehousePrice->price, 2) : '0.00' }}
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; text-align:center;">
                                @if ((int) $product->status === 1)
                                    <span style="background:#c6f6d5; color:#276749; font-size:11px; font-weight:600; padding:3px 9px; border-radius:20px;">
                                        Published
                                    </span>
                                @else
                                    <span style="background:#feebc8; color:#9c4221; font-size:11px; font-weight:600; padding:3px 9px; border-radius:20px;">
                                        Unpublished
                                    </span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; vertical-align:middle; text-align:center;">
                                <div style="display:flex; gap:5px; justify-content:center;">
                                    <a href="{{ $detailsUrl }}"
                                       target="_blank"
                                       style="width:28px; height:28px; border-radius:6px; background:#ebf8ff; color:#2b6cb0; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; font-size:12px;"
                                       title="View Product Details">
                                        <i class="fa fa-file-text-o"></i>
                                    </a>
                                    @canany(['medicine-products-edit', 'products-edit'])
                                        <a href="{{ $product->edit_route }}"
                                           target="_blank"
                                           style="width:28px; height:28px; border-radius:6px; background:#ebf4ff; color:#3182ce; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; font-size:12px;"
                                           title="Edit Product">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endcanany
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="text-align:center; padding:32px 16px; color:#a0aec0;">
                                <i class="fa fa-medkit" style="font-size:26px; display:block; margin-bottom:8px; opacity:.45;"></i>
                                @if ($keyword !== '')
                                    No products found matching "<strong>{{ $keyword }}</strong>" for this generic.
                                @else
                                    No products are currently assigned to <strong>{{ $generic->name }}</strong>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($products->hasPages())
        <div class="js-generic-products-pagination" style="margin-top:12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <div style="font-size:12px; color:#718096;">
                Showing {{ $products->firstItem() }} – {{ $products->lastItem() }} of {{ $products->total() }} products
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    @endif
</div>

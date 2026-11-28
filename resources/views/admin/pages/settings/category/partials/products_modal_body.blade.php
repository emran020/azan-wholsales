@php
    $perPage = $perPage ?? 15;
@endphp
<div id="category-products-modal-root"
     data-total-products="{{ $products->total() }}"
     data-keyword="{{ $keyword }}"
     data-per-page="{{ $perPage }}">
    {{-- Search, Per-Page & Count Bar --}}
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px 14px;">
        <form class="js-category-products-search-form" action="{{ route('admin.categories.show', $category->id) }}" method="GET" style="display:flex; flex:1; min-width:240px; gap:8px; margin:0; align-items:center;">
            <div style="position:relative; flex:1;">
                <i class="fa fa-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#a0aec0;"></i>
                <input type="text"
                       name="keyword"
                       value="{{ $keyword }}"
                       placeholder="Search products by name or SKU..."
                       class="form-control"
                       style="padding-left:30px; height:32px; border-radius:6px; border:1px solid #cbd5e0; font-size:13px;">
            </div>
            <select name="per_page"
                    class="form-control skip js-category-products-per-page"
                    style="width:82px; height:32px; padding:2px 6px; border-radius:6px; border:1px solid #cbd5e0; font-size:12px;"
                    title="Items per page">
                @foreach ([15, 25, 50, 100] as $n)
                    <option value="{{ $n }}" {{ (int) $perPage === $n ? 'selected' : '' }}>{{ $n }}/pg</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px; font-weight:600;">
                <i class="fa fa-search"></i> Search
            </button>
            @if($keyword !== '')
                <button type="button"
                        class="btn btn-default btn-sm js-category-products-reset"
                        data-url="{{ route('admin.categories.show', $category->id) }}"
                        style="border-radius:6px;">
                    <i class="fa fa-refresh"></i>
                </button>
            @endif
        </form>

        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px; font-size:12px; font-weight:600; color:#4a5568;">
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
                            $detailsUrl = route('admin.product.all_details', $product->id);
                        @endphp
                        <tr>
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
                                        <i class="fa fa-cube"></i>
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
                                    <div class="category-table-badges">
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
                            <td colspan="10" style="text-align:center; padding:32px 16px; color:#a0aec0;">
                                <i class="fa fa-cubes" style="font-size:26px; display:block; margin-bottom:8px; opacity:.45;"></i>
                                @if ($keyword !== '')
                                    No products found matching "<strong>{{ $keyword }}</strong>" in this category.
                                @else
                                    No eligible products are currently assigned to <strong>{{ $category->name }}</strong>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($products->hasPages())
        <div class="js-category-products-pagination" style="margin-top:12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <div style="font-size:12px; color:#718096;">
                Showing {{ $products->firstItem() }} – {{ $products->lastItem() }} of {{ $products->total() }} products
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    @endif
</div>

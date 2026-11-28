@php
    $modalFeatureImage = $result->resolveFeatureImage();
@endphp
<h3 class="details-title">{{ $result->name }}</h3>
<div class="pd-top">
    <div class="pd-media">
        @if ($modalFeatureImage)
            <img id="pr-image" src="{{ $modalFeatureImage['url'] }}" alt="Product-Image">
        @else
            <div class="pd-media-empty"><i class="fa fa-picture-o"></i></div>
        @endif
    </div>
    <div class="pd-info">
        <div class="table-responsive">
            <table class="table table-borderless dfTable">
                <tbody>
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
                            <strong> {{ $result->avg_cost }} </strong>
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
</div>

<div class="pd-warehouse">
    <h3 class="details-section-title"><i class="fa fa-cubes"></i> Warehouse Quantity</h3>
        <div class="table-responsive">
            <table class="table table-condensed warehous-info-table">
                <thead>
                    <tr>
                        <th class="col-warehouse">Warehouse</th>
                        <th>Qty</th>
                        <th>SH Price</th>
                        <th>SH Offer</th>
                        <th>EU Price</th>
                        <th>EU Offer</th>
                        <th>EU Offer Period</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($result->productPrices as $item)
                        @if ($item->warehouse)
                            <tr>
                                <td class="col-warehouse">{{ ucfirst($item->warehouse->name) }}</td>
                                <td><span class="qty-pill">{{ $item->quantity }}</span></td>
                                <td>{{ $item->price }}</td>
                                <td>{{ $item->offer_price ? $item->offer_price : '—' }}</td>
                                <td>{{ $item->price_2 }}</td>
                                <td>{{ $item->offer_price_2 ? $item->offer_price_2 : '—' }}</td>
                                <td class="offer-period">
                                    @if ($item->offer_start_date_2 || $item->offer_end_date_2)
                                        {{ $item->offer_start_date_2 ? \Carbon\Carbon::parse($item->offer_start_date_2)->format('d-m-Y') : '—' }}
                                        <span class="period-arrow">&rarr;</span>
                                        {{ $item->offer_end_date_2 ? \Carbon\Carbon::parse($item->offer_end_date_2)->format('d-m-Y') : '—' }}
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="no-price">Product Price Not Found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
</div>

<style>
    /* Product details body — glass theme consistent with the Finalize Sale modal */
    #modalDetails .pd-top {
        display: flex;
        align-items: stretch;
        gap: 18px;
    }

    #modalDetails .pd-media {
        flex: 0 0 auto;
        width: 230px;
        max-width: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.6);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 14px;
        padding: 14px;
    }

    #modalDetails #pr-image {
        width: 200px !important;
        height: 200px !important;
        max-width: 100% !important;
        object-fit: cover;
        border-radius: 10px !important;
        background: rgba(255, 255, 255, 0.7);
        box-shadow: 0 6px 18px -6px rgba(15, 23, 42, 0.18);
        display: block;
    }

    #modalDetails .pd-media-empty {
        width: 200px;
        height: 200px;
        max-width: 100%;
        border-radius: 10px;
        border: 1px dashed rgba(203, 213, 225, 0.9);
        background: rgba(248, 250, 252, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #cbd5e1;
        font-size: 40px;
    }

    #modalDetails .pd-info {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
    }

    #modalDetails .pd-info .table-responsive {
        width: 100%;
    }

    #modalDetails .details-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        line-height: 1.3;
        margin: 0 0 10px 0;
        word-break: break-word;
    }

    @media (max-width: 600px) {
        #modalDetails .pd-top {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        #modalDetails .pd-media {
            width: 100%;
            max-width: 100%;
        }
        #modalDetails .pd-info {
            width: 100%;
        }
    }

    #modalDetails .dfTable {
        background: rgba(255, 255, 255, 0.6);
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.85);
        margin-bottom: 0;
        height: 100%;
    }

    #modalDetails .dfTable td {
        padding: 0 12px !important;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
        border-color: rgba(226, 232, 240, 0.75) !important;
    }

    #modalDetails .dfTable td:first-child {
        font-weight: 700;
        color: #64748b;
        width: 40%;
    }

    #modalDetails .details-section-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.01em;
        margin: 20px 0 10px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    #modalDetails .details-section-title i {
        color: #4f46e5;
    }

    #modalDetails .warehous-info-table {
        background: rgba(255, 255, 255, 0.6);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 0;
        width: 100%;
        table-layout: auto;
    }

    #modalDetails .warehous-info-table thead th {
        background: linear-gradient(135deg, rgba(238, 242, 255, 0.95) 0%, rgba(224, 231, 255, 0.7) 100%);
        color: #3730a3;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 8px 8px !important;
        border-bottom: 1px solid rgba(199, 210, 254, 0.8) !important;
        border-top: 0 !important;
        white-space: nowrap;
        text-align: center;
    }

    #modalDetails .warehous-info-table tbody td {
        padding: 7px 8px !important;
        font-size: 12.5px;
        color: #334155;
        border-top: 1px solid rgba(226, 232, 240, 0.7) !important;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
    }

    #modalDetails .warehous-info-table tbody tr:first-child td {
        border-top: 0 !important;
    }

    #modalDetails .warehous-info-table tbody tr:nth-child(even) {
        background: rgba(248, 250, 252, 0.6);
    }

    #modalDetails .warehous-info-table tbody tr:hover {
        background: rgba(238, 242, 255, 0.6);
    }

    #modalDetails .warehous-info-table .col-warehouse {
        text-align: left;
        font-weight: 700;
        color: #1e293b;
    }

    #modalDetails .warehous-info-table .qty-pill {
        display: inline-block;
        min-width: 34px;
        padding: 2px 9px;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.14) 0%, rgba(5, 150, 105, 0.14) 100%);
        color: #047857;
        font-weight: 800;
        font-size: 12px;
    }

    #modalDetails .warehous-info-table .offer-period {
        color: #475569;
        font-size: 12px;
    }

    #modalDetails .warehous-info-table .period-arrow {
        color: #94a3b8;
        margin: 0 3px;
    }

    #modalDetails .warehous-info-table .no-price {
        text-align: center;
        color: #94a3b8;
        font-style: italic;
        padding: 14px 8px !important;
    }
</style>


@foreach ($data as $item)
    @php
        $posImage = $item->resolveFeatureImage();
        $selectedPrice = $item->productPrices->firstWhere('warehouse_id', $warehouse_id);
        if ($warehouse_id == 1) {
            $qty = $item->productPrices->sum('quantity');
        } else {
            $qty = $selectedPrice ? $selectedPrice->quantity : 0;
        }
        $price = $selectedPrice ? $selectedPrice->price : ($item->productPrices->first()->price ?? 0);
    @endphp
    @if($qty > 0)
        <button type="button" onclick="addProduct({{ $item->id }})" title="{{ $item->name }}"
            class="btn-prni btn-default product pos-tip">
            <div class="p-thumb-wrap">
                <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                    alt="{{ $item->name }}" class="p-thumb">
                @if($item->weight)
                    <span class="p-weight">{{ $item->weight }}</span>
                @endif
            </div>
            <div class="p-title" title="{{ $item->name }}">{{ $item->name }}</div>
            @if(!empty($item->sku))
                <div class="p-sku" title="{{ $item->sku }}">{{ $item->sku }}</div>
            @endif
            <div class="p-footer">
                @if ($warehouse_id != 1)
                    <span class="p-price">৳{{ $price }}</span>
                @endif
                <span class="p-stock {{ $qty > 5 ? 'stk-ok' : 'stk-low' }}">{{ $warehouse_id == 1 ? 'Stock: ' . $qty : 'Stk: ' . $qty }}</span>
            </div>
        </button>
    @else
        <button type="button" onclick="alert('{{ addslashes($item->name) }} is out of stock.');" title="{{ $item->name }}"
            class="btn-prni btn-default product pos-tip out-of-stock">
            <div class="p-thumb-wrap">
                <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                    alt="{{ $item->name }}" class="p-thumb">
                <span class="p-badge-oos">Out</span>
                @if($item->weight)
                    <span class="p-weight">{{ $item->weight }}</span>
                @endif
            </div>
            <div class="p-title" title="{{ $item->name }}">{{ $item->name }}</div>
            @if(!empty($item->sku))
                <div class="p-sku" title="{{ $item->sku }}">{{ $item->sku }}</div>
            @endif
            <div class="p-footer">
                @if ($warehouse_id != 1)
                    <span class="p-price">৳{{ $price }}</span>
                @endif
                <span class="p-stock stk-zero">{{ $warehouse_id == 1 ? 'Stock: 0' : 'Stk: 0' }}</span>
            </div>
        </button>
    @endif
@endforeach
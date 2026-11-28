@foreach ($data as $item)
    @php
        $posImage = $item->resolveFeatureImage();
        $selectedPrice = $item->productPrices->firstWhere('warehouse_id', $warehouse_id);
        if ($warehouse_id == 1) {
            $qty = $item->productPrices->sum('quantity');
        } else {
            $qty = $selectedPrice ? $selectedPrice->quantity : 0;
        }
    @endphp
    @if($qty > 0)
        <button id="" type="button" value="" onclick="addProduct({{ $item->id }})" title=""
            class="btn-prni btn-default product pos-tip" style="height: auto; min-height: 110px; padding: 5px;">
            <div style="position: relative; display: inline-block;">
                <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                    alt="{{ $item->name }}" class="img-rounded">
                @if(!empty($item->weight))
                    <span
                        style="min-width:auto;height:auto;position: absolute; bottom: 0; right: 0; background-color: black; color: white; padding: 2px 4px; font-size: 10px; border-radius: 2px;">
                        {{ $item->weight }}
                    </span>
                @endif
            </div>
            <span>{{ $item->name }}</span>
            @if ($warehouse_id == 1)
                @if ($qty > 5)
                    <span style="font-size: 15px; display: block; color: #2ee04c; margin-top: 2px;">
                        Stock: <b>{{ $qty }}</b>
                    </span>
                @else
                    <span style="font-size: 15px; display: block; color: #e0332e; margin-top: 2px;">
                        Stock: <b>{{ $qty }}</b>
                    </span>
                @endif
            @else
                @if ($qty > 5)
                    <span style="font-size: 15px; display: block; color: #2ee04c; margin-top: 2px;">
                        Stock: <b>{{ $qty }}</b>
                    </span>
                @else
                    <span style="font-size: 15px; display: block; color: #e0332e; margin-top: 2px;">
                        Stock: <b>{{ $qty }}</b>
                    </span>
                @endif
                <span style="font-size: 12px; display: block; color: #555; margin-top: 2px;">
                    Price: <b>{{ $selectedPrice ? $selectedPrice->price : 0 }}</b>
                </span>
            @endif
        </button>
    @else
        <button id="" type="button" value="" onclick="alert('{{ addslashes($item->name) }} is out of stock.');" title=""
            class="btn-prni btn-default product pos-tip" style="height: auto; min-height: 110px; padding: 5px;">
            <div style="position: relative; display: inline-block;">
                <img src="{{ $posImage['url'] ?? asset('admin/images/no_image.png') }}"
                    alt="{{ $item->name }}" class="img-rounded">
                @if(!empty($item->weight))
                    <span
                        style="min-width:auto;height:auto;position: absolute; bottom: 0; right: 0; background-color: black; color: white; padding: 2px 4px; font-size: 10px; border-radius: 2px;">
                        {{ $item->weight }}
                    </span>
                @endif
            </div>
            <span>{{ $item->name }}</span>
            @if ($warehouse_id == 1)
                <span style="font-size: 15px; display: block; color: #555; margin-top: 2px;">
                    Stock: <b>0</b>
                </span>
            @else
                <span style="font-size: 15px; display: block; color: #555; margin-top: 2px;">
                    Stock: <b>0</b>
                </span>
                <span style="font-size: 12px; display: block; color: #555; margin-top: 2px;">
                    Price: <b>{{ $selectedPrice ? $selectedPrice->price : 0 }}</b>
                </span>
            @endif
        </button>
    @endif
@endforeach

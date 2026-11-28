@php
	$i=1;
@endphp
@forelse ($order_details as $item)
    @if ($item['quantity'] == 0)
    @else
        <tr id="rowId_{{ $item['product_id'] }}">
			<th class="text-center">
                {{ $i }}
            </th>
            <th onClick="productDetails({{ $item['product_id'] }})"
            data-toggle="modal" data-target="#modalDetails">
                {{ $item['product_sku'] }} - {{ $item['product_name'] }}
                <input type="hidden" name="product_id[]" id="productId_{{ $item['product_id'] }}" value="{{ $item['product_id'] }}">
                <input type="hidden" name="slid[]" id="slId_" value="{{ $i }}">
                <input type="hidden" name="product_name[]" value="{{ $item['product_name'] }}">
                <input type="hidden" name="product_sku[]" value="{{ $item['product_sku'] }}">
                <input type="hidden" name="product_type[]" value="{{ $item['product_type'] }}">
                <input type="hidden" name="brand_id[]" value="{{ $item['brand_id'] }}">
                <input type="hidden" name="product_size_id[]" value="{{ $item['product_size_id'] }}">
                <input type="hidden" name="product_color_id[]" value="{{ $item['product_color_id'] }}">
            </th>
            <th class="text-center">
                {{ $item['unit_price'] }}
                <input type="hidden" name="unit_price[]" value="{{ $item['unit_price'] }}">
            </th>

            <th class="text-center">
                {{ $item['price'] }}
                <input type="hidden" name="price[]" id="price_{{ $item['product_id'] }}" value="{{ $item['price'] }}">
				
				<input type="hidden" name="customer_price[]" id="customer_price_{{ $item['product_id'] }}" value="{{ $item['customer_price'] }}">
            </th>
            <th>
                <input type="number" name="quantity[]" id="quantity_{{ $item['product_id'] }}"
                    onKeyup="count_return_total({{ $item['product_id'] }})"
                    onChange="count_return_total({{ $item['product_id'] }})" value="{{ $item['quantity'] }}"
                    min="1" max="{{ $item['old_quantity'] }}" class="form-control">
            </th>
            <th class="text-right" id="subTotal_{{ $item['product_id'] }}">
                {{ number_format($item['total_amount'], 2) }}
                <input type="hidden" class="subTotal" name="total_amount[]"
                    id="total_amount_{{ $item['product_id'] }}" value="{{ $item['total_amount'] }}">
				
				<input type="hidden" class="customer_subTotal" name="customer_total_amount[]"
                    id="customer_total_amount_{{ $item['product_id'] }}" value="{{ $item['customer_total_amount'] }}">
            </th>
            <th>
                <input type="number" id="" onKeyup="" onChange="" value="{{ $item['old_quantity'] }}"
                    min="1" max="{{ $item['old_quantity'] }}" class="form-control" readonly>
            </th>

            <th class="text-right" id="">
                {{ number_format($item['old_quantity'] * $item['price'], 2) }}
                <input type="hidden" class="subTotalx" id=""
                    value="{{ $item['old_quantity'] * $item['price'] }}">

                <input type="hidden" class="" id=""
                    value="{{ $item['old_quantity'] * $item['customer_price'] }}">
            </th>
            <th style="width: 30px !important; text-align: center;">
                <!--i onClick="deleteRow({{ $item['product_id'] }})" class="fa fa-trash-o"
                    style="opacity:0.5; filter:alpha(opacity=50);"></!--i-->
                <input type="checkbox" {{ $item['is_checked'] ? 'checked' : '' }} name="delete_check[{{ $item['product_id'] }}]" onchange="add_is_checked({{ $item['product_id'] }})" id="delete_check_{{ $item['product_id'] }}" value="1" />
            </th>
        </tr>
		@php
			$i++;
		@endphp
    @endif
	
@empty
@endforelse

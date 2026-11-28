 @php
	$grand_qty = 0;
	$total = 0;
	$total_paid = 0;
	$total_due = 0;
	$total_profit = 0;
@endphp
@forelse ($reseller_sales as $item)
	@if ($item->order_status != 0)
		<tr>
 			@php
 				if(isset($selected_ids)){
					$isChecked = in_array($item->id, $selected_ids);
				}else{
					$isChecked = '';
				}
				
			@endphp
			<td class="text-center">
				<input type="checkbox" class="row-checkbox skip"
					name="order_check_box[{{ $item->id }}]" 
					{{ $isChecked ? 'checked' : '' }} />
			</td>
			<td class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails"
				name="date">
				{{ $item->order_date }}</td>
			<td class="text-center" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				@php
					$extrastr = $item->id;
					if (strlen($item->id) < 76) {
						$extrastr = substr(
							'0000000',
							0,
							floor(7 - strlen($item->id)),
						);
				} @endphp
				ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' .$extrastr.$item->id }}
				<input type="hidden" name="order_id[{{ $item->id }}]"
					value="{{ $item->id }}">
			</td>

			<td class="text-center" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				{{ ucfirst($item->warehouse->name) }}
			</td>
			<td class="text-right" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				@php
					$grand_qty += $item->total_qty;
				@endphp
				<strong>{{ $item->total_qty }}</strong>
			</td>
			<td class="text-right" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				@php
					$total += $item->grand_total;
				@endphp
				<strong>{{ $item->grand_total }}</strong>
			</td>
			<td class="text-right" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				@php
					$total_paid += $item->paid;
				@endphp
				<strong>{{ $item->paid }}</strong>
			</td>
			<td class="text-right" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				@php
					$total_due += $item->due;
				@endphp
				<strong>{{ $item->due }}</strong>
			</td>
			<td class="text-center" class="text-center"
				onClick="saleDetails({{ $item->id }})"
				data-toggle="modal" data-target="#modalDetails">
				<div class="text-center">

					@if ($item->payment_status == 2)
						<span class="label label-warning">
							{{ 'Partial' }}</span>
					@elseif($item->payment_status == 0)
						<span class="label label-danger">
							{{ 'Due' }}</span>
					@elseif($item->payment_status == 1)
						<span class="label label-success">
							{{ 'Paid' }}</span>
					@endif

				</div>
			</td>
			{{-- <td class="text-right" class="text-center">
				@php
					$total_profit +=
						$item->customer_sub_total - $item->sub_total;
				@endphp
				{{ $item->customer_sub_total - $item->sub_total }}
				<input type="hidden" name="profit[{{ $item->id }}]"
					value="{{ $item->customer_sub_total - $item->sub_total }}">
			</td> --}}

		</tr>
	@endif
@empty
	
	<tr>
		<td colspan="11" class="text-center">No Data Found</td>
	</tr>
@endforelse
	<tr>
		<td colspan="6"></td>
		<td>Delivery Amount:</td>
		<td><input type="number" name="delivery_amount" value=""></td>
		<td></td>
	</tr>

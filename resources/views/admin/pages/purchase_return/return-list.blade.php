@forelse ($purchase_details as $item)
    @if ($item['quantity'] == 0)
    @else
        <tr id="rowId_{{ $item['product_id'] }}">
            <th onClick="productDetails({{ $item['product_id'] }})"
                data-toggle="modal" data-target="#modalDetails">
                {{ $item['product_sku'] }} - {{ $item['product_name'] }}
                <input type="hidden" name="product_id[]" id="productId_" value="{{ $item['product_id'] }}">
            </th>
            <th class="text-center">
                {{ $item['purchase_date'] }}
                <input type="hidden" name="purchase_date[]" id="purchase_date_{{ $item['product_id'] }}"
                    value="{{ $item['purchase_date'] }}">
            </th>
            <th class="text-center">
                {{ $item['expire_date'] }}
                <input type="hidden" name="expire_date[]" value="{{ $item['expire_date'] }}">
            </th>
            <th class="text-center">
                {{ $item['previous_average_cost'] }}
                <input type="hidden" name="previous_average_cost[]"
                    id="previous_average_cost_{{ $item['product_id'] }}"
                    value="{{ $item['previous_average_cost'] }}">
            </th>
            <th class="text-center">
                {{ $item['purchase_cost'] }}
                <input type="hidden" name="purchase_cost[]" value="{{ $item['purchase_cost'] }}">
            </th>
            <th class="text-center">
                <input type="number"  name="quantity[]" id="quantity_{{ $item['product_id'] }}" class="form-control"
                    min="0"  onKeyup="count_return_total({{ $item['product_id'] }},{{ $item['max_qty'] }})"
                    onChange="count_return_total({{ $item['product_id'] }},{{ $item['max_qty'] }})" value="{{ $item['quantity'] }}">
                    <small class="{{ $item['max_qty'] >= 1 ? '' : 'text-danger'   }}">Now stock {{ $item['max_qty'] }}</small>
            </th>
            <th class="text-right" id="subTotal_{{ $item['product_id'] }}">
                {{ $item['total_cost'] }}
                <input type="hidden" class="subTotal" name="total_cost[]"
                    id="total_cost_{{ $item['product_id'] }}" value="{{ $item['total_cost'] }}">
            </th>
            <th style="width: 30px !important; text-align: center;">
                {{-- <i onClick="deleteRow({{ $item['product_id'] }})" class="fa fa-trash-o"
                    style="opacity:0.5; filter:alpha(opacity=50);"></i> --}}
                <input type="checkbox" onclick="checkmax({{ $item['product_id'] }},{{ $item['max_qty'] }},{{ $item['quantity'] }});"data-id="{{ $item['product_id'] }}" 
                        name="delete_check[]" id="delete_check_{{ $item['product_id'] }}" value="{{ $item['product_id'] }}" {{ $item['max_qty'] >= 1 ? '' : 'disabled' }}/>

            </th>
        </tr>
    @endif
@empty
@endforelse

<script>
    function count_return_total(product_id,max_qty) {
		const checkboxesState = {};

		// Store checkbox states before AJAX call
		$("input[name='delete_check[]']").each(function () {
			checkboxesState[$(this).val()] = $(this).is(":checked");
		});

		setTimeout(() => {
			const quantity = $(`#quantity_${product_id}`).val();
			const quantityInput = document.getElementById(`quantity_${product_id}`);
			if (quantity > 0) {
				$(`#delete_check_${product_id}`).prop("checked", true);
			} else {
				$(`#delete_check_${product_id}`).prop("checked", false);
				quantityInput.max = '';
			}

			$.ajax({
				type: "GET",
				url: '{{ URL::route('admin.purchase.total_return_update') }}',
				data: { product_id: product_id, return_quantity: quantity },
				success: function (response) {
					$('#tbody').html(response.html);

					// Reapply the checkbox states after the AJAX call
					for (const id in checkboxesState) {
						if (checkboxesState[id]) {
							$(`#delete_check_${id}`).prop("checked", true);
							quantityInput.max = max_qty;
						}
					}

					get_return_total_amount_quantity();
				},
				dataType: 'json',
				delay: 1000
			});
		}, 1000);
	}
        function get_return_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase.total_return') }}',
                data: {

                },
                success: function(result) {

                    console.log('gg',result);
                    
                    // alert(result.amount);
                    $("#totalReturnQuantity").html(result.quantity);
                    $("#grandTotalAmount").html(result.amount);

                    $("#total_return_quantity").val(result.quantity);
                    $("#grand_total_amount").val(result.amount);



                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }
		function checkmax(product_id,max_qty,order_qty) {
			//alert(product_id);
			const checkboxes = document.querySelectorAll("#delete_check_"+product_id);

			checkboxes.forEach((checkbox) => {
				checkbox.addEventListener("change", function () {
					const productId = product_id;
					const maxQuantity = max_qty;
					const quantityInput = document.getElementById(`quantity_${productId}`);

					if (this.checked) {
						quantityInput.disabled = false; // Enable the input
						quantityInput.max = maxQuantity; // Update the max value
						//quantityInput.value = maxQuantity; // Optionally set it to max
					} else {
						quantityInput.disabled = false; // Disable the input
						quantityInput.max = '';
						//quantityInput.value = order_qty; // Clear the input
					}
				});
			});
		}
</script>
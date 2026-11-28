@php 
		$total_expense=0;
	@endphp
@forelse ($data as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->expense_date }}</td>
        <td>{{ $item->expense_source }}</td>
        <td>{{ $item->expense_source_name }}</td>
        <td>{{ $item->sourceName ? $item->sourceName->item_name : '' }}</td>
        <td>{{ $item->transection_type }}</td>
        <td>{{ $item->expense_des }}</td>
        <td>{{ $item->expense_amount }}</td>
    </tr>
	@php 
		$total_expense=$total_expense+$item->expense_amount;
	@endphp
@empty
    <tr>
        <th colspan="8" class="text-center">
            <span class="text-danger"><strong>Data Not Match!</strong></span>
        </th>

    </tr>
@endforelse
	<tr>
        <th colspan="7" class="text-right">Total:</td>
        <th colspan="7" class="text-left">
            <span class="text-danger"><strong><b>{{ $total_expense }}</b></strong></span>
        </th>

    </tr>
	
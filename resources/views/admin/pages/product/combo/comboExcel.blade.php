<h2 class="text-center">Product Report</h2>
<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Product Name</th>
            <th>Sku</th>
            <th>Brand</th>
            <th>Category</th>
        </tr>
    </thead>
   
    <tbody>
        @foreach ($data as $product)
           <tr>
				<td class="text-center" >{{ $loop->iteration }}</td>
				<td class="" >{{ $product->name }}</td>
				<td class="text-center" >{{ $product->sku }} </td>
				<td class="text-center" >{{ $product->brand ? $product->brand->brand_name : '' }}</td>
				<td class="" >
						@foreach ($product->categories as $item)
							@if ($loop->index == 2)
							@break
						@endif
						<span class="label label-info">{{ $item->name }}</span><br>
					@endforeach
				</td>
				<td class="text-center">{{ $product->price }}</td>
			</tr>
        @endforeach
    </tbody>
    
</table>

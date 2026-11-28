@forelse ($singleProducts as $product)

    <tr>
        <td>
            <input type="checkbox" name="product_id[]" id="product" value="{{ $product->id }}">
        </td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->sku }}</td>
        <td>{{ $product->productColor ? $product->productColor->name : '' }}</td>
        <td>{{ $product->productSize ? $product->productSize->name : '' }}</td>
        <td>{{ $product->brand ? $product->brand->brand_name : '' }}</td>
    </tr>

@empty
    <span>Data not Fund!</span>
@endforelse

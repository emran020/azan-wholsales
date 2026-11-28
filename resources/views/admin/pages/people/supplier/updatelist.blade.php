<select name="supplier_id" id="supplier_id" class="form-control select">
    @foreach ($suppliers as $item)
        <option value="{{ $item->id }}" {{ $item->id == $supplier_id ? 'selected' : '' }}>
            {{ ucfirst($item->name) }} - {{ $item->phone }}
        </option>
    @endforeach
</select>

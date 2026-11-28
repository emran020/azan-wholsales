<label for="sub_category">Sub Category</label>

<select class="form-control" name="sub_category_id" id="sub_category" required>

    <option value="">Select One</option>
    @if ($subcategories)
        @forelse ($subcategories as $item)
        <option value="{{ $item->id }}">{{ $item->name }}</option>
        @empty
        <option value="">Data Not Found!</option>
        @endforelse
    @endif
   
</select>

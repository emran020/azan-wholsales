<form action="{{ route('admin.promo.update', $promoads->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">

        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="web_id">Select Web*</label>
            <select name="web_id" id="web_id" class="form-control validate" required>
                <option value="" disabled>Select Web</option>
                <option value="1" {{ $promoads->web_id == 1 ? 'selected' : '' }}>Saverspharma.com</option>
                <option value="2" {{ $promoads->web_id == 2 ? 'selected' : '' }}>Eurasiasupplies.com</option>
                <option value="3" {{ $promoads->web_id == 3 ? 'selected' : '' }}>Azanwholesale.com</option>
            </select>
        </div>

        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="name">Name or Title</label>
            <input type="text" id="name" name="name" class="form-control validate" value="{{ $promoads->name }}">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="url">URL</label>
            <input type="text" name="url" value="{{ $promoads->url }}" id="url" class="form-control validate" required>
        </div>


        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="short_description">Short Description</label>
            <textarea name="short_description" id="short_description" style="min-width: 100%"
                class="form-control">{{ $promoads->short_description }}</textarea>
        </div>


        <div class="md-form mb-4">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control">
            <div class="mt-2">
                <img src="{{ str_starts_with((string) $promoads->image, 'http') ? $promoads->image : (@App::make('url')->to('/') . $promoads->image) }}"
                    width="100" class="img-fluid img-thumbnail">

            </div>
        </div>
        @if ($promoads->title_image)
            <div class="md-form mb-4">
                <label for="title_image">Title Image</label>
                <input type="file" id="title_image" name="title_image" class="form-control">
                <div class="mt-2">
                    <img src="{{ str_starts_with((string) $promoads->title_image, 'http') ? $promoads->title_image : (@App::make('url')->to('/') . $promoads->title_image) }}"
                        width="100" class="img-fluid img-thumbnail">

                </div>
            </div>
        @endif
        <div class="md-form mb-4">
            <label for="box_position">Position (Row - Column)</label>
            <select name="box_position" class="form-control" required>
                @php $currentBox = $promoads->position_in_row . '-' . $promoads->position_in_column; @endphp
                <option value="1-1" {{ $currentBox == '1-1' ? 'selected' : '' }}>Row 1, Column 1</option>
                <option value="1-2" {{ $currentBox == '1-2' ? 'selected' : '' }}>Row 1, Column 2</option>
                <option value="1-3" {{ $currentBox == '1-3' ? 'selected' : '' }}>Row 1, Column 3</option>
                <option value="2-1" {{ $currentBox == '2-1' ? 'selected' : '' }}>Row 2, Column 1</option>
                <option value="2-2" {{ $currentBox == '2-2' ? 'selected' : '' }}>Row 2, Column 2</option>
                <option value="2-3" {{ $currentBox == '2-3' ? 'selected' : '' }}>Row 2, Column 3</option>
            </select>
        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
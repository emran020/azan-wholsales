<form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">Category Name</label>
                    <input type="text" name="name" value="{{ $cat->name }}" id="update_name"
                        class="form-control validate">
                    @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="slug">Slug</label>
                    <input type="text" name="slug" value="{{ $cat->slug }}" id="update_slug"
                        class="form-control validate">
                    @error('slug')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="error-msg" id="update_slug_error"></div>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="meta_title">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $cat->meta_title }}" id="meta_title"
                        class="form-control validate" required>
                    @error('meta_title')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword</label>
                    <input type="text" name="meta_keyword" value="{{ $cat->meta_keyword }}" id="meta_keyword"
                        class="form-control validate" required>
                    @error('meta_keyword')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="meta_description">Meta Description</label>
                    <input type="text" name="meta_description" value="{{ $cat->meta_description }}"
                        id="meta_description" class="form-control validate">
                    @error('meta_description')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label for="cover_photo">Cover Photo</label>
                    <input type="file" id="cover_photo" name="cover_photo" class="form-control">
                    <div class="mt-2">
                        <img src="{{ str_starts_with((string) $cat->cover_photo, 'http') ? $cat->cover_photo : (@App::make('url')->to('/') . $cat->cover_photo) }}" width="100"
                            class="img-fluid img-thumbnail">
                    </div>
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="cover_photo_description">Cover
                        Description</label>
                    <input type="text" name="cover_photo_description" value="{{ $cat->cover_photo_description }}"
                        id="cover_photo_description" class="form-control validate">
                </div>
            </div>
            <div class="col-md-6">
                @php
                    $selectedWebId = $cat->web_id
                        ? (int) $cat->web_id
                        : (($cat->status_2 == 1 && $cat->status == 0) ? 2 : 1);
                    $initialCategories = $selectedWebId === 2
                        ? $categories->where('status_2', 1)
                        : $categories->where('status', 1);
                    $statusField = $selectedWebId === 2 ? 'status_2' : 'status';
                @endphp
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="update_web_id">Website *</label>
                    <select id="update_web_id" name="web_id" class="form-control" required>
                        <option value="1" {{ $selectedWebId === 1 ? 'selected' : '' }}>SaversPharma</option>
                        <option value="2" {{ $selectedWebId === 2 ? 'selected' : '' }}>EurasiaSupplies</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="parent_id">Parent Category</label>
                    <select name="parent_id" id="update_parent_cateory" class="form-control select">
                        <option value="">Select Category</option>

                        @forelse($initialCategories as $category)
                            @if ($category->id != $cat->id)
                                <option value="{{ $category->id }}" {{ $cat->parent_id == $category->id ? 'selected' : '' }}>
                                    <strong>{{ Str::upper($category->name) }}</strong>
                                </option>
                                <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                    @forelse($category->subcategories->where($statusField, 1) as $subcategory)
                                        @if ($subcategory->id != $cat->id)
                                            <option value="{{ $subcategory->id }}" {{ $cat->parent_id == $subcategory->id ? 'selected' : '' }}>
                                                {{ $subcategory->name }}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </optgroup>
                            @endif
                        @empty
                        @endforelse
                    </select>

                    <script type="text/template" id="update_savers_parent_options">
                        <option value="">Select Category</option>
                        @forelse($categories->where('status', 1) as $category)
                            @if ($category->id != $cat->id)
                                <option value="{{ $category->id }}" {{ $cat->parent_id == $category->id ? 'selected' : '' }}>
                                    <strong>{{ Str::upper($category->name) }}</strong>
                                </option>
                                <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                    @forelse($category->subcategories->where('status', 1) as $subcategory)
                                        @if ($subcategory->id != $cat->id)
                                            <option value="{{ $subcategory->id }}" {{ $cat->parent_id == $subcategory->id ? 'selected' : '' }}>
                                                {{ $subcategory->name }}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </optgroup>
                            @endif
                        @empty
                        @endforelse
                    </script>

                    <script type="text/template" id="update_eurasia_parent_options">
                        <option value="">Select Category</option>
                        @forelse($categories->where('status_2', 1) as $category)
                            @if ($category->id != $cat->id)
                                <option value="{{ $category->id }}" {{ $cat->parent_id == $category->id ? 'selected' : '' }}>
                                    <strong>{{ Str::upper($category->name) }}</strong>
                                </option>
                                <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                    @forelse($category->subcategories->where('status_2', 1) as $subcategory)
                                        @if ($subcategory->id != $cat->id)
                                            <option value="{{ $subcategory->id }}" {{ $cat->parent_id == $subcategory->id ? 'selected' : '' }}>
                                                {{ $subcategory->name }}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </optgroup>
                            @endif
                        @empty
                        @endforelse
                    </script>
                </div>
                <div class="md-form mb-4">
                    <label for="update_showing_order">Sapharma Category Order</label>
                    <input type="number" id="update_showing_order" name="showing_order" class="form-control"
                        min="0" max="2147483647" step="1" value="{{ old('showing_order', $cat->showing_order) }}" placeholder="Automatic">
                    <small class="text-muted">Lower numbers appear first.</small>
                    @error('showing_order')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label for="update_showing_order_2">Eurasia Category Order</label>
                    <input type="number" id="update_showing_order_2" name="showing_order_2" class="form-control"
                        min="0" max="2147483647" step="1" value="{{ old('showing_order_2', $cat->showing_order_2) }}" placeholder="Automatic">
                    <small class="text-muted">Lower numbers appear first.</small>
                    @error('showing_order_2')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="top_menu">Top Menu</label>
                    <select id="top_menu" name="top_menu" class="form-control" required>
						<option value="0" {{ $cat->top_menu == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $cat->top_menu == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
				<div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="top_menu_2">Top Menu(EurasiaSupplies)</label>
                    <select id="top_menu_2" name="top_menu_2" class="form-control" required>
						<option value="0" {{ $cat->top_menu_2 == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $cat->top_menu_2 == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="home_view_category">Home View
                        Category</label>
                    <select id="home_view_category" name="home_view_category" class="form-control" required>
                        <option value="0" {{ $cat->home_view == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $cat->home_view == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="home_view_category_2">Home View (EurasiaSupplies)
                        Category</label>
                    <select id="home_view_category_2" name="home_view_category_2" class="form-control" required>
                        <option value="0" {{ $cat->home_view_2 == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $cat->home_view_2 == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="special_category">Special Category</label>
                    <select id="special_category" name="special_category" class="form-control" required>
                        <option value="0" {{ $cat->special == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $cat->special == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="special_category_image">Special
                        Category Image </label>
                    <input type="file" value="" id="special_category_image" name="special_category_image"
                        class="form-control">
                    <div class="mt-2">
                        <img src="{{ str_starts_with((string) $cat->special_category_image, 'http') ? $cat->special_category_image : (@App::make('url')->to('/') . $cat->special_category_image) }}" width="100"
                            class="img-fluid img-thumbnail">
                    </div>
                </div>

                <div class="md-form mb-4">
                    <label for="banner_photo">Banner Photo</label>
                    <input type="file" id="banner_photo" name="banner_photo" class="form-control">
                    <div class="mt-2">
                        <img src="{{ str_starts_with((string) $cat->banner_photo, 'http') ? $cat->banner_photo : (@App::make('url')->to('/') . $cat->banner_photo) }}" width="100"
                            class="img-fluid img-thumbnail">
                    </div>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="banner_photo_description">Banner
                        Description</label>
                    <input type="text" name="banner_photo_description" value="{{ $cat->banner_photo_description }}"
                        id="banner_photo_description" class="form-control validate">
                </div>
            </div>

        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Category</button>
    </div>

</form>

<script>
    if ($.fn.select2) {
        $("#update_parent_cateory").select2({ minimumResultsForSearch: 7 });
    }

    $("#update_web_id").on("change", function() {
        var webId = $(this).val();
        var optionsHtml = webId == "2"
            ? $("#update_eurasia_parent_options").html()
            : $("#update_savers_parent_options").html();

        var $parentSelect = $("#update_parent_cateory");
        if ($parentSelect.data("select2")) {
            $parentSelect.select2("destroy");
        }
        $parentSelect.html(optionsHtml);
        if ($.fn.select2) {
            $parentSelect.select2({ minimumResultsForSearch: 7 });
        }
    });

    $("#update_name").keyup(function() {
        // alert('OK');
        var Text = $(this).val();
        Text = Text.toLowerCase();
        Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

        $.ajax({
            type: "POST",
            url: "{{ route('admin.check.data') }}",
            data: {
                table_name: 'categories',
                colum_name: 'slug',
                colum_value: Text
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                console.log(res);
                if (res == 0) {
                    $("#update_slug").val(Text);

                } else {

                    $("#update_slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                }

            }
        });

    });

    $("#update_slug").keyup(function() {
        var Text = $(this).val();
        Text = Text.toLowerCase();
        Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

        $.ajax({
            type: "POST",
            url: "{{ route('admin.check.data') }}",
            data: {
                table_name: 'categories',
                colum_name: 'slug',
                colum_value: Text
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                console.log(res);
                if (res == 0) {
                    $("#update_slug").val(Text);
                    $("#update_slug_error").html(' ');
                } else {

                    $("#update_slug_error").html('<b style="color:red;">' + Text +
                        '</b> has already been used<br/>');
                }

            }
        });

    });
</script>

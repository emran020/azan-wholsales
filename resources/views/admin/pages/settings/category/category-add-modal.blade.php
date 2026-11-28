<div class="modal fade" id="modalAddCategoryForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Categories</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">
                                        Category Name
                                    </label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="slug">Slug </label>
                                    <input type="text" id="slug" name="slug" class="form-control validate"
                                        required>
                                    @error('slug')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="error-msg" id="slug_error"></div>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_title">Meta Title </label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword
                                    </label>
                                    <input type="text" name="meta_keyword" id="meta_keyword" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_description">Meta
                                        Description</label>
                                    <input type="text" name="meta_description" id="meta_description"
                                        class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo">Cover Photo </label>
                                    <input type="file" value="" id="cover_photo" name="cover_photo"
                                        class="form-control validate">
                                    @error('cover_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo_description">Cover
                                        Description</label>
                                    <input type="text" id="cover_photo_description" name="cover_photo_description"
                                        class="form-control">
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="web_id">Website *</label>
                                    <select id="web_id" name="web_id" class="form-control" required>
                                        <option value="1" selected>SaversPharma</option>
                                        <option value="2">EurasiaSupplies</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="parent_id">Parent Category</label>

                                    <select id="parent_id" name="parent_id" class="form-control select">
                                        <option value="">Select Category</option>

                                        @forelse($parent_categories->where('status', 1) as $category)
                                            <option value="{{ $category->id }}"> <strong>
                                                    {{ Str::upper($category->name) }}</strong></option>

                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">

                                                @forelse($category->subcategories->where('status', 1) as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                                    </option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </select>

                                    <script type="text/template" id="savers_parent_options">
                                        <option value="">Select Category</option>
                                        @forelse($parent_categories->where('status', 1) as $category)
                                            <option value="{{ $category->id }}"><strong>{{ Str::upper($category->name) }}</strong></option>
                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                                @forelse($category->subcategories->where('status', 1) as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </script>

                                    <script type="text/template" id="eurasia_parent_options">
                                        <option value="">Select Category</option>
                                        @forelse($parent_categories->where('status_2', 1) as $category)
                                            <option value="{{ $category->id }}"><strong>{{ Str::upper($category->name) }}</strong></option>
                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">
                                                @forelse($category->subcategories->where('status_2', 1) as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </script>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="showing_order">Sapharma Category Order</label>
                                    <input type="number" id="showing_order" name="showing_order" class="form-control"
                                        min="0" max="2147483647" step="1" value="{{ old('showing_order') }}" placeholder="Automatic">
                                    <small class="text-muted">Lower numbers appear first.</small>
                                    @error('showing_order')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label for="showing_order_2">Eurasia Category Order</label>
                                    <input type="number" id="showing_order_2" name="showing_order_2" class="form-control"
                                        min="0" max="2147483647" step="1" value="{{ old('showing_order_2') }}" placeholder="Automatic">
                                    <small class="text-muted">Lower numbers appear first.</small>
                                    @error('showing_order_2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu">Top Menu </label>
                                    <select id="top_menu" name="top_menu" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
								 <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu_2">Top Menu (EurasiaSupplies)</label>
                                    <select id="top_menu_2" name="top_menu_2" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category">Home View
                                        Category</label>
                                    <select id="home_view_category" name="home_view_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category_2">Home View (EurasiaSupplies)
                                        Category</label>
                                    <select id="home_view_category_2" name="home_view_category_2" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category">Special
                                        Category</label>
                                    <select id="special_category" name="special_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category_image">Special
                                        Category Image </label>
                                    <input type="file" value="" id="special_category_image"
                                        name="special_category_image" class="form-control">
                                    @error('special_category_image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo">Banner Photo
                                    </label>
                                    <input type="file" value="" id="banner_photo" name="banner_photo"
                                        class="form-control">
                                    @error('banner_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo_description">Banner
                                        Description</label>
                                    <input type="text" id="banner_photo_description" name="banner_photo_description"
                                        class="form-control">
                                </div>
                            </div>

                        </div>


                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).on("change", "#web_id", function () {
            var webId = $(this).val();
            var optionsHtml = webId == "2"
                ? $("#eurasia_parent_options").html()
                : $("#savers_parent_options").html();

            var $parentSelect = $("#parent_id");
            if ($parentSelect.data("select2")) {
                $parentSelect.select2("destroy");
            }
            $parentSelect.html(optionsHtml).val("");
            if ($.fn.select2) {
                $parentSelect.select2({ minimumResultsForSearch: 7 });
            }
        });
    </script>
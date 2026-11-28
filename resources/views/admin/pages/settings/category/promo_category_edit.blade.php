<form action="{{ route('admin.category.promo_update', $promo->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body mx-3">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label for="edit_web_id">Website *</label>
                    <select name="web_id" id="edit_web_id" class="form-control validate select input-xs" required>
                        <option value="">Select Website</option>
                        <option value="1" {{ old('web_id', $promo->web_id) == 1 ? 'selected' : '' }}>SaversPharma</option>
                        <option value="2" {{ old('web_id', $promo->web_id) == 2 ? 'selected' : '' }}>Eurasia</option>
                    </select>
                    @error('web_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="edit_category_id">Category Name *</label>
                    @php
                        $editWebId = (int) old('web_id', $promo->web_id);
                        $selectedCategoryId = old('category_id', $promo->category_id);
                        if ($editWebId === 1) {
                            $editInitialCategories = $categories->where('status', 1);
                        } elseif ($editWebId === 2) {
                            $editInitialCategories = $categories->where('status_2', 1);
                        } else {
                            $editInitialCategories = collect();
                        }
                        if ($selectedCategoryId && ! $editInitialCategories->contains('id', $selectedCategoryId)) {
                            $currentCategory = $categories->firstWhere('id', $selectedCategoryId);
                            if ($currentCategory) {
                                $editInitialCategories = $editInitialCategories->concat([$currentCategory]);
                            }
                        }
                        $hasSelectedInInitial = $editInitialCategories->contains('id', $selectedCategoryId);
                    @endphp

                    <select name="category_id" id="edit_category_id" class="form-control select2" required>
                        <option value="" disabled {{ !$hasSelectedInInitial ? 'selected' : '' }}>Select Category</option>
                        @foreach ($editInitialCategories as $category)
                            <option value="{{ $category->id }}"
                                {{ $selectedCategoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <script type="text/template" id="edit_empty_promo_category_options">
                        <option value="" selected disabled>Select Category</option>
                    </script>

                    <script type="text/template" id="edit_savers_promo_category_options">
                        @php
                            $saversCategories = $categories->where('status', 1);
                            $hasSelectedInSavers = $saversCategories->contains('id', $selectedCategoryId);
                        @endphp
                        <option value="" disabled {{ !$hasSelectedInSavers ? 'selected' : '' }}>Select Category</option>
                        @foreach ($saversCategories as $category)
                            <option value="{{ $category->id }}"
                                {{ $selectedCategoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </script>

                    <script type="text/template" id="edit_eurasia_promo_category_options">
                        @php
                            $eurasiaCategories = $categories->where('status_2', 1);
                            $hasSelectedInEurasia = $eurasiaCategories->contains('id', $selectedCategoryId);
                        @endphp
                        <option value="" disabled {{ !$hasSelectedInEurasia ? 'selected' : '' }}>Select Category</option>
                        @foreach ($eurasiaCategories as $category)
                            <option value="{{ $category->id }}"
                                {{ $selectedCategoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </script>

                    @error('category_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="image">Image</label>
                    <input type="file" id="image" name="image" class="form-control validate">

                    @if ($promo->image)
                        <div class="mt-2">
                            <img src="{{ str_starts_with((string) $promo->image, 'http') ? $promo->image : asset($promo->image) }}" alt="Promo Image" class="img-fluid"
                                style="width:50px; height:50px;">
                        </div>
                    @endif

                    @error('image')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="url">
                        Url</label>
                    <input type="text" id="url" name="url" class="form-control"
                        value="{{ old('url', $promo->url) }}">
                    @error('url')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Promo Category</button>
    </div>
</form>

<script>
    $(document).ready(function() {
        function initializeEditSelect2() {
            $('#edit_category_id').select2({
                placeholder: "Select Category",
                allowClear: true,
                width: '100%',
                dropdownParent: $('#modalEditForm')
            });
        }

        initializeEditSelect2();

        $('#edit_web_id').off('change.promoEdit').on('change.promoEdit', function() {
            var webId = $(this).val();
            var optionsHtml = $('#edit_empty_promo_category_options').html();
            if (webId == '1') {
                optionsHtml = $('#edit_savers_promo_category_options').html();
            } else if (webId == '2') {
                optionsHtml = $('#edit_eurasia_promo_category_options').html();
            }

            var $editCatSelect = $('#edit_category_id');
            if ($editCatSelect.data('select2')) {
                $editCatSelect.select2('destroy');
            }
            $editCatSelect.html(optionsHtml);
            initializeEditSelect2();
        });

        $('#modalEditForm').off('shown.bs.modal.promoEdit').on('shown.bs.modal.promoEdit', function() {
            if ($('#edit_category_id').hasClass('select2-hidden-accessible')) {
                $('#edit_category_id').select2('destroy');
            }
            initializeEditSelect2();
        });
    });
</script>

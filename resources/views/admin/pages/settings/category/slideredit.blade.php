<form action="{{ route('admin.category.slider_update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @php
        $noImage = asset('admin/images/no_image.png');
        $sliderImage = $slider->image;
        $sliderImageUrl = $sliderImage
            ? (str_starts_with((string) $sliderImage, 'http') ? $sliderImage : asset($sliderImage))
            : $noImage;
        $appImage = $slider->app_image;
        $appImageUrl = $appImage
            ? (str_starts_with((string) $appImage, 'http') ? $appImage : asset($appImage))
            : $noImage;
    @endphp
    <div class="modal-body slider-modal-section">
        <p class="text-muted" style="margin-bottom: 15px;">
            Please update the information below. The field labels marked with * are required input fields.
        </p>

        <div class="row">
            <div class="col-md-6">
                <div class="slider-form-group">
                    <label for="edit_web_id">Website *</label>
                    <select name="web_id" id="edit_web_id" class="form-control validate select input-xs" required="">
                        <option value="">Select Website</option>
                        <option value="1" {{ old('web_id', $slider->web_id) == 1 ? 'selected' : '' }}>SaversPharma</option>
                        <option value="2" {{ old('web_id', $slider->web_id) == 2 ? 'selected' : '' }}>Eurasia</option>
                    </select>
                    @error('web_id')
                        <div class="alert alert-danger" style="margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="slider-form-group">
                    <label for="edit_category_id">Category Name *</label>
                    @php
                        $editWebId = (int) old('web_id', $slider->web_id);
                        $selectedCategoryId = old('category_id', $slider->category_id);
                        if ($editWebId === 1) {
                            $editInitialCategories = $categories->where('status', 1);
                        } elseif ($editWebId === 2) {
                            $editInitialCategories = $categories->where('status_2', 1);
                        } else {
                            $editInitialCategories = collect();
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

                    <script type="text/template" id="edit_empty_slider_category_options">
                        <option value="" selected disabled>Select Category</option>
                    </script>

                    <script type="text/template" id="edit_savers_slider_category_options">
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

                    <script type="text/template" id="edit_eurasia_slider_category_options">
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
                        <div class="alert alert-danger" style="margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="slider-form-group">
                    <label for="edit_url">Slider Url</label>
                    <input type="text" id="edit_url" name="url" class="form-control"
                        placeholder="category/sun-protect-11"
                        value="{{ old('url', $slider->url) }}">
                    <small class="text-muted">Enter relative path without domain name (e.g. <code>category/sun-protect-11</code>).</small>
                    @error('url')
                        <div class="alert alert-danger" style="margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="slider-form-group">
                    <label for="edit_image">Slider Image</label>
                    <div class="image-upload-card">
                        <input type="file" id="edit_image" name="image" accept="image/*"
                            class="form-control validate"
                            onchange="previewSliderFile(this, 'edit_image_preview')">
                        <div class="image-preview-wrapper">
                            <img id="edit_image_preview"
                                src="{{ $sliderImageUrl }}"
                                alt="Slider Image Preview"
                                loading="lazy" decoding="async"
                                onerror="this.onerror=null;this.src='{{ $noImage }}';">
                        </div>
                        <small class="text-muted" style="display:block; margin-top:6px;">Recommended: Max 2MB </small>
                    </div>
                    @error('image')
                        <div class="alert alert-danger" style="margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="slider-form-group">
                    <label for="edit_app_image">App Image</label>
                    <div class="image-upload-card">
                        <input type="file" id="edit_app_image" name="app_image" accept="image/*"
                            class="form-control validate"
                            onchange="previewSliderFile(this, 'edit_app_image_preview')">
                        <div class="image-preview-wrapper">
                            <img id="edit_app_image_preview"
                                src="{{ $appImageUrl }}"
                                alt="App Image Preview"
                                loading="lazy" decoding="async"
                                onerror="this.onerror=null;this.src='{{ $noImage }}';">
                        </div>
                        <small class="text-muted" style="display:block; margin-top:6px;">Mobile app slider banner (Max 2MB)</small>
                    </div>
                    @error('app_image')
                        <div class="alert alert-danger" style="margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Update Slider Category</button>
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

        $('#edit_web_id').off('change.sliderEdit').on('change.sliderEdit', function() {
            var webId = $(this).val();
            var optionsHtml = $('#edit_empty_slider_category_options').html();
            if (webId == '1') {
                optionsHtml = $('#edit_savers_slider_category_options').html();
            } else if (webId == '2') {
                optionsHtml = $('#edit_eurasia_slider_category_options').html();
            }

            var $editCatSelect = $('#edit_category_id');
            if ($editCatSelect.data('select2')) {
                $editCatSelect.select2('destroy');
            }
            $editCatSelect.html(optionsHtml);
            initializeEditSelect2();
        });

        $('#modalEditForm').off('shown.bs.modal.sliderEdit').on('shown.bs.modal.sliderEdit', function() {
            if ($('#edit_category_id').hasClass('select2-hidden-accessible')) {
                $('#edit_category_id').select2('destroy');
            }
            initializeEditSelect2();
        });
    });
</script>

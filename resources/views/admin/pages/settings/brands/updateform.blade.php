@php
    $resolveMediaUrl = static function ($rawValue): ?string {
        $path = trim((string) $rawValue);
        if ($path === '') {
            return null;
        }
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        $relative = ltrim($path, '/');

        return $relative !== '' && is_file(public_path($relative))
            ? asset($relative)
            : null;
    };

    $editLogoUrl = $resolveMediaUrl($brand->logo);
    $editBannerUrl = $resolveMediaUrl($brand->banner);
    $editBannerAppUrl = $resolveMediaUrl($brand->banner_app);
    $editEuBannerUrl = $resolveMediaUrl($brand->eu_banner);
    $editEuBannerAppUrl = $resolveMediaUrl($brand->eu_banner_app);
@endphp

<form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" class="brand-modern-form">
    @csrf
    @method('PATCH')

    <div class="modal-body brand-modal-body">
        {{-- Section 1: Visibility & Ordering --}}
        @include('admin.pages.settings.brands.feature-for', [
            'featureForm' => 'edit',
            'selectedFeatures' => $brand->feature_for ?? [],
            'showingOrderSa' => $brand->showing_order_sa ?? null,
            'showingOrderEur' => $brand->showing_order_eur ?? null,
        ])

        {{-- Section 2: Brand Information --}}
        <div class="brand-form-section">
            <div class="brand-section-header">
                <span class="brand-section-icon"><i class="fa fa-tag"></i></span>
                <div>
                    <h5 class="brand-section-title">Brand Information</h5>
                    <p class="brand-section-subtitle">Core identity, URL slug, and brand overview</p>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-5">
                    <div class="brand-field-group">
                        <label class="brand-label" for="update_brand_name">Name <span class="brand-required">*</span></label>
                        <input type="text" name="brand_name" value="{{ $brand->brand_name }}" id="update_brand_name"
                            class="form-control brand-input validate" placeholder="Enter brand name" required>
                        <div class="brand-error-text" id="update_brand_name_error"></div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="brand-field-group">
                        <label class="brand-label" for="update_slug">Slug <span class="brand-required">*</span></label>
                        <input type="text" name="slug" value="{{ $brand->slug }}" id="update_slug"
                            class="form-control brand-input validate" placeholder="brand-slug" required>
                        <div class="brand-error-text" id="update_slug_error"></div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="brand-field-group">
                        <label class="brand-label" for="edit_code">Code</label>
                        <input type="text" id="edit_code" name="code" class="form-control brand-input validate"
                            placeholder="e.g. BR-01" value="{{ $brand->code }}">
                    </div>
                </div>
            </div>

            <div class="brand-field-group" style="margin-bottom: 0;">
                <label class="brand-label" for="edit_logo_description">Description</label>
                <textarea name="logo_description" id="edit_logo_description" rows="4"
                    class="form-control brand-input skip"
                    placeholder="Write a short description about this brand...">{{ $brand->logo_description }}</textarea>
            </div>
        </div>

        {{-- Section 3: Brand Logo & Banners --}}
        <div class="brand-form-section">
            <div class="brand-section-header">
                <span class="brand-section-icon"><i class="fa fa-picture-o"></i></span>
                <div>
                    <h5 class="brand-section-title">Brand Logo &amp; Banners</h5>
                    <p class="brand-section-subtitle">Uploaded images keep their original resolution (JPG, PNG, WEBP, GIF, SVG &mdash; max 5 MB)</p>
                </div>
            </div>

            {{-- Brand Logo --}}
            <div class="brand-media-group">
                <div class="brand-upload-card {{ $editLogoUrl ? 'has-image' : '' }}">
                    <div class="brand-upload-card-top">
                        <label class="brand-label" for="edit_logo" style="margin: 0;">Logo</label>
                        <div style="display:flex; align-items:center; gap:8px;">
                            @if ($editLogoUrl)
                                <a href="{{ $editLogoUrl }}" target="_blank" rel="noopener" class="brand-view-full-link" title="Open full size">
                                    <i class="fa fa-external-link"></i> Full Size
                                </a>
                            @endif
                            <span class="brand-platform-badge badge-logo"><i class="fa fa-certificate"></i> Brand Logo</span>
                        </div>
                    </div>
                    <label class="brand-dropzone">
                        <input type="file" id="edit_logo" name="logo" class="brand-file-input js-brand-image-input"
                            accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                        <div class="brand-preview-box">
                            <img src="{{ $editLogoUrl ?? '' }}" alt="Logo preview"
                                class="js-brand-preview-img"
                                style="{{ $editLogoUrl ? '' : 'display:none;' }}">
                            <div class="brand-preview-placeholder js-brand-preview-placeholder" style="{{ $editLogoUrl ? 'display:none;' : '' }}">
                                <i class="fa fa-cloud-upload"></i>
                                <span>Click to upload brand logo</span>
                            </div>
                        </div>
                        <div class="brand-upload-meta">
                            <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> {{ $editLogoUrl ? 'Replace Logo' : 'Choose File' }}</span>
                            <span class="brand-file-info js-brand-file-info">{{ $editLogoUrl ? 'Current logo uploaded' : 'No file selected' }}</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Savers Pharma Banners --}}
            <div class="brand-site-banner-box site-savers">
                <div class="brand-site-banner-heading">
                    <span class="site-dot dot-savers"></span> Savers Pharma Banners
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="brand-upload-card {{ $editBannerUrl ? 'has-image' : '' }}">
                            <div class="brand-upload-card-top">
                                <label class="brand-label" for="edit_banner" style="margin: 0;">Banner Photo (Savers Pharma)</label>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    @if ($editBannerUrl)
                                        <a href="{{ $editBannerUrl }}" target="_blank" rel="noopener" class="brand-view-full-link">
                                            <i class="fa fa-external-link"></i>
                                        </a>
                                    @endif
                                    <span class="brand-platform-badge badge-web"><i class="fa fa-desktop"></i> Web</span>
                                </div>
                            </div>
                            <label class="brand-dropzone">
                                <input type="file" id="edit_banner" name="banner" class="brand-file-input js-brand-image-input"
                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                <div class="brand-preview-box">
                                    <img src="{{ $editBannerUrl ?? '' }}" alt="Savers Banner preview"
                                        class="js-brand-preview-img"
                                        style="{{ $editBannerUrl ? '' : 'display:none;' }}">
                                    <div class="brand-preview-placeholder js-brand-preview-placeholder" style="{{ $editBannerUrl ? 'display:none;' : '' }}">
                                        <i class="fa fa-picture-o"></i>
                                        <span>Upload Savers web banner</span>
                                    </div>
                                </div>
                                <div class="brand-upload-meta">
                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> {{ $editBannerUrl ? 'Replace' : 'Choose' }}</span>
                                    <span class="brand-file-info js-brand-file-info">{{ $editBannerUrl ? 'Current banner uploaded' : 'No file selected' }}</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="brand-upload-card {{ $editBannerAppUrl ? 'has-image' : '' }}">
                            <div class="brand-upload-card-top">
                                <label class="brand-label" for="edit_banner_app" style="margin: 0;">Banner Photo (Savers Pharma) App</label>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    @if ($editBannerAppUrl)
                                        <a href="{{ $editBannerAppUrl }}" target="_blank" rel="noopener" class="brand-view-full-link">
                                            <i class="fa fa-external-link"></i>
                                        </a>
                                    @endif
                                    <span class="brand-platform-badge badge-app"><i class="fa fa-mobile"></i> App</span>
                                </div>
                            </div>
                            <label class="brand-dropzone">
                                <input type="file" id="edit_banner_app" name="banner_app" class="brand-file-input js-brand-image-input"
                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                <div class="brand-preview-box">
                                    <img src="{{ $editBannerAppUrl ?? '' }}" alt="Savers App Banner preview"
                                        class="js-brand-preview-img"
                                        style="{{ $editBannerAppUrl ? '' : 'display:none;' }}">
                                    <div class="brand-preview-placeholder js-brand-preview-placeholder" style="{{ $editBannerAppUrl ? 'display:none;' : '' }}">
                                        <i class="fa fa-mobile"></i>
                                        <span>Upload Savers app banner</span>
                                    </div>
                                </div>
                                <div class="brand-upload-meta">
                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> {{ $editBannerAppUrl ? 'Replace' : 'Choose' }}</span>
                                    <span class="brand-file-info js-brand-file-info">{{ $editBannerAppUrl ? 'Current banner uploaded' : 'No file selected' }}</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Eurasia Banners --}}
            <div class="brand-site-banner-box site-eurasia" style="margin-bottom: 0;">
                <div class="brand-site-banner-heading">
                    <span class="site-dot dot-eurasia"></span> Eurasia Banners
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="brand-upload-card {{ $editEuBannerUrl ? 'has-image' : '' }}">
                            <div class="brand-upload-card-top">
                                <label class="brand-label" for="edit_eu_banner" style="margin: 0;">Banner Photo (Eurasia)</label>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    @if ($editEuBannerUrl)
                                        <a href="{{ $editEuBannerUrl }}" target="_blank" rel="noopener" class="brand-view-full-link">
                                            <i class="fa fa-external-link"></i>
                                        </a>
                                    @endif
                                    <span class="brand-platform-badge badge-web"><i class="fa fa-desktop"></i> Web</span>
                                </div>
                            </div>
                            <label class="brand-dropzone">
                                <input type="file" id="edit_eu_banner" name="eu_banner" class="brand-file-input js-brand-image-input"
                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                <div class="brand-preview-box">
                                    <img src="{{ $editEuBannerUrl ?? '' }}" alt="Eurasia Banner preview"
                                        class="js-brand-preview-img"
                                        style="{{ $editEuBannerUrl ? '' : 'display:none;' }}">
                                    <div class="brand-preview-placeholder js-brand-preview-placeholder" style="{{ $editEuBannerUrl ? 'display:none;' : '' }}">
                                        <i class="fa fa-picture-o"></i>
                                        <span>Upload Eurasia web banner</span>
                                    </div>
                                </div>
                                <div class="brand-upload-meta">
                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> {{ $editEuBannerUrl ? 'Replace' : 'Choose' }}</span>
                                    <span class="brand-file-info js-brand-file-info">{{ $editEuBannerUrl ? 'Current banner uploaded' : 'No file selected' }}</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="brand-upload-card {{ $editEuBannerAppUrl ? 'has-image' : '' }}">
                            <div class="brand-upload-card-top">
                                <label class="brand-label" for="edit_eu_banner_app" style="margin: 0;">Banner Photo (Eurasia) App</label>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    @if ($editEuBannerAppUrl)
                                        <a href="{{ $editEuBannerAppUrl }}" target="_blank" rel="noopener" class="brand-view-full-link">
                                            <i class="fa fa-external-link"></i>
                                        </a>
                                    @endif
                                    <span class="brand-platform-badge badge-app"><i class="fa fa-mobile"></i> App</span>
                                </div>
                            </div>
                            <label class="brand-dropzone">
                                <input type="file" id="edit_eu_banner_app" name="eu_banner_app" class="brand-file-input js-brand-image-input"
                                    accept=".jpg,.jpeg,.png,.webp,.gif,.jfif,.svg">
                                <div class="brand-preview-box">
                                    <img src="{{ $editEuBannerAppUrl ?? '' }}" alt="Eurasia App Banner preview"
                                        class="js-brand-preview-img"
                                        style="{{ $editEuBannerAppUrl ? '' : 'display:none;' }}">
                                    <div class="brand-preview-placeholder js-brand-preview-placeholder" style="{{ $editEuBannerAppUrl ? 'display:none;' : '' }}">
                                        <i class="fa fa-mobile"></i>
                                        <span>Upload Eurasia app banner</span>
                                    </div>
                                </div>
                                <div class="brand-upload-meta">
                                    <span class="brand-upload-btn"><i class="fa fa-folder-open-o"></i> {{ $editEuBannerAppUrl ? 'Replace' : 'Choose' }}</span>
                                    <span class="brand-file-info js-brand-file-info">{{ $editEuBannerAppUrl ? 'Current banner uploaded' : 'No file selected' }}</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: SEO & Meta Details --}}
        <div class="brand-form-section" style="margin-bottom: 0;">
            <div class="brand-section-header">
                <span class="brand-section-icon"><i class="fa fa-search"></i></span>
                <div>
                    <h5 class="brand-section-title">SEO &amp; Meta Information</h5>
                    <p class="brand-section-subtitle">Optional search engine metadata for brand pages</p>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <div class="brand-field-group">
                        <label class="brand-label" for="edit_meta_title">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ $brand->meta_title }}" id="edit_meta_title"
                            class="form-control brand-input validate" placeholder="SEO page title">
                        @error('meta_title')
                            <div class="brand-error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="brand-field-group">
                        <label class="brand-label" for="edit_meta_keyword">Meta Keyword</label>
                        <input type="text" name="meta_keyword" value="{{ $brand->meta_keyword }}" id="edit_meta_keyword"
                            class="form-control brand-input validate" placeholder="keyword1, keyword2">
                        @error('meta_keyword')
                            <div class="brand-error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="brand-field-group" style="margin-bottom: 0;">
                <label class="brand-label" for="edit_meta_description">Meta Description</label>
                <textarea name="meta_description" id="edit_meta_description" rows="2"
                    class="form-control brand-input skip"
                    placeholder="Brief meta description for search engines...">{{ $brand->meta_description }}</textarea>
                @error('meta_description')
                    <div class="brand-error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="modal-footer brand-modal-footer">
        <button type="button" class="btn btn-default brand-btn-cancel" data-dismiss="modal">
            Cancel
        </button>
        <button type="submit" class="btn btn-primary brand-btn-submit">
            <i class="fa fa-check"></i> Update Brand
        </button>
    </div>
</form>

<script>
    (function () {
        var originalBrandSlug = @json((string) $brand->slug);
        var slugTimer = null;

        if ($.fn.redactor) {
            $('#edit_logo_description').redactor({
                buttons: ['formatting', '|', 'alignleft', 'aligncenter', 'alignright', 'justify', '|', 'bold', 'italic', 'underline', '|', 'unorderedlist', 'orderedlist', '|', 'link', '|', 'html'],
                formattingTags: ['p', 'pre', 'h3', 'h4'],
                minHeight: 110
            });
        }

        $('#update_brand_name').on('keyup', function () {
            var slugText = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            clearTimeout(slugTimer);
            slugTimer = setTimeout(function () {
                if (!slugText || slugText === originalBrandSlug) {
                    $('#update_slug').val(slugText || originalBrandSlug);
                    $('#update_slug_error').html('');
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'slug',
                        colum_value: slugText
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function (res) {
                        if (res == 0) {
                            $('#update_slug').val(slugText);
                        } else {
                            $('#update_slug').val(slugText + '-' + (Math.floor(Math.random() * 5) + 1));
                        }
                        $('#update_slug_error').html('');
                    }
                });
            }, 500);
        });

        $('#update_slug').on('keyup', function () {
            var slugText = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            clearTimeout(slugTimer);
            slugTimer = setTimeout(function () {
                if (!slugText || slugText === originalBrandSlug) {
                    $('#update_slug_error').html('');
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'slug',
                        colum_value: slugText
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function (res) {
                        if (res == 0) {
                            $('#update_slug').val(slugText);
                            $('#update_slug_error').html('');
                        } else {
                            $('#update_slug_error').html('<strong>' + $('<div>').text(slugText).html() + '</strong> has already been used.');
                        }
                    }
                });
            }, 500);
        });
    })();
</script>

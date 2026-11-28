@extends('admin.layouts.master')

@section('title')
    Add Campaign Offer
@endsection
@push('styles')
    <link href="image.css" rel="stylesheet" type="text/css" />
    <!-- CSS -->
    <link href="{{ asset('admin') }}/smart_wizard/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* product details scroll style */
        .descripDiv {
            max-height: 690px;
            overflow-y: auto;
        }

        /* image preview style */
        input[type="file"] {
            display: block;
        }

        .imageThumb {
            max-height: 75px;
            max-width: 75px;
            border: 2px solid;
            padding: 1px;
            cursor: pointer;
        }

        .pip {
            display: inline-block;
            margin: 10px 10px 0 0;
        }

        .remove {
            display: block;
            background: #444;
            border: 1px solid black;
            color: white;
            text-align: center;
            cursor: pointer;
        }

        .remove:hover {
            background: white;
            color: black;
        }

        .remove-promo-btn {
            z-index: 9999;
        }
    </style>
    <script src="{{ asset('admin') }}/smart_wizard/jquery.min.js"></script>
@endpush
@section('content')
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Campaign Offer</h2>
        <div class="box-icon">
        </div>

    </div>
    <div id="smartwizard" style="width: 70%; margin:0px auto;">
        <ul class="nav">
            <li>
                <a class="nav-link" href="#step-1">
                    Campaign Offer Information
                </a>
            </li>

            <li>
                <a class="nav-link" href="#step-2">
                    Campaign Promo
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-3">
                    Campaign Offer Products
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-4">
                    Campaign Special Offer
                </a>
            </li>
        </ul>

        <form action="{{ route('admin.campaignoffer.store') }}" method="POST" enctype="multipart/form-data"
            id="campaignOfferForm">
            @csrf
            <div class="tab-content" style="height: 690px">


                <div id="step-1" class="tab-pane" role="tabpanel" style="height: 690px">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="title">Title</label>
                            <input class="form-control" type="text" name="title" id="title" required>
                            <span id="title_error"></span>

                            <label for="slug">Slug</label>
                            <input class="form-control" type="text" name="slug" id="slug">
                            <span id="slug_error"></span>
                            <label for="announcement">Announcement</label>
                            <input type="text" class="form-control" name="announcement" id="announcement">
                            <span id="announcement_error"></span>

                        </div>

                        <div class="col-md-6">
                            <label>Web Banner Images</label>
                            <input class="form-control" type="file" name="banner_image[]" id="banner_image" multiple accept="image/*">
                            <span id="banner_image_error"></span>
                            <div id="web_banner_preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;"></div>

                            <label style="margin-top:12px;">App Banner Images</label>
                            <input class="form-control" type="file" name="app_banner_image[]" id="app_banner_image" multiple accept="image/*">
                            <span id="app_banner_image_error"></span>
                            <div id="app_banner_preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;"></div>
                            <label for="web_id">Select Web</label>
                            <select class="form-control" name="web_id" id="web_id" required>
                                <option value="">Select Web</option>
                                <option value="1">
                                    saverspharma.com</option>
                                <option value="2">
                                    EurasiaSupplies.com</option>
                            </select>
                            <span id="web_id_error"></span>

                            <label for="start_date">Start Date & Time</label>
                            <input class="form-control" type="datetime-local" name="start_date" id="start_date" required>
                            <span id="start_date_error"></span>


                            <label for="end_date">End Date & Time</label>
                            <input class="form-control" type="datetime-local" name="end_date" id="end_date" required>
                            <span id="end_date_error"></span>
                        </div>
                    </div>
                </div>

                <script>
                    function setupBannerPreview(inputId, previewId) {
                        document.getElementById(inputId).addEventListener('change', function () {
                            var preview = document.getElementById(previewId);
                            preview.innerHTML = '';
                            Array.from(this.files).forEach(function (file) {
                                var reader = new FileReader();
                                reader.onload = function (e) {
                                    var img = document.createElement('img');
                                    img.src = e.target.result;
                                    img.style.cssText = 'width:80px;height:80px;object-fit:cover;border:2px solid #ddd;border-radius:4px;';
                                    preview.appendChild(img);
                                };
                                reader.readAsDataURL(file);
                            });
                        });
                    }
                    setupBannerPreview('banner_image', 'web_banner_preview');
                    setupBannerPreview('app_banner_image', 'app_banner_preview');
                </script>

                {{-- Campaign Proms --}}
                <div id="step-2" class="tab-pane" role="tabpanel" style="height: 690px">
                    <div class="descripDiv">
                        <div id="promoContainer">
                            <!-- Default Promo Item -->
                            <div class="promo-item"
                                style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; position: relative;">
                                <button type="button" class="btn btn-danger btn-sm remove-promo-btn"
                                    style="position: absolute; top: 10px; right: 10px;">
                                    <i class="fa fa-trash"></i> Remove
                                </button>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="title_promo">Title</label>
                                        <input class="form-control" type="text" name="title_promo[]" required>
                                        <span class="title_promo_error"></span>

                                        <label for="url_promo">URL </label>
                                        <input class="form-control" type="text" name="url_promo[]" required>
                                        <span class="url_promo_error"></span>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="image_promo">Image</label>
                                        <input class="form-control" type="file" name="image_promo[]" required>
                                        <span class="image_promo_error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status_promo">Status</label>
                                        <select class="form-control" name="status_promo[]" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <span class="status_promo_error"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="button" id="addPromoBtn" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> Add Promo
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                        $(document).ready(function() {
                            // Add new promo section
                            $('#addPromoBtn').on('click', function() {
                                var promoHtml = `
                                    <div class="promo-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; position: relative;">
                                        <button type="button" class="btn btn-danger btn-sm remove-promo-btn" style="position: absolute; top: 10px; right: 10px;">
                                            <i class="fa fa-trash"></i> Remove
                                        </button>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label>Title</label>
                                                <input class="form-control" type="text" name="title_promo[]" required>
                                                <span class="title_promo_error"></span>

                                                <label>URL</label>
                                                <input class="form-control" type="text" name="url_promo[]" required>
                                                <span class="url_promo_error"></span>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Image</label>
                                                <input class="form-control" type="file" name="image_promo[]" required>
                                                <span class="image_promo_error"></span>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Status</label>
                                                <select class="form-control" name="status_promo[]" required>
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                                <span class="status_promo_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                `;
                                $('#promoContainer').append(promoHtml);
                            });

                            // Remove promo section
                            $(document).on('click', '.remove-promo-btn', function() {
                                if ($('.promo-item').length > 1) {
                                    $(this).closest('.promo-item').remove();
                                } else {
                                    alert('At least one promo is required!');
                                }
                            });
                        });
                    </script>
                </div>

                {{-- Campaign Offer Product --}}
                <div id="step-3" class="tab-pane" role="tabpanel" style="height: 690px">
                    <div class="descripDiv">
                        <div id="campaignOfferProductContainer">
                            <div class="campaign-offer-product-item"
                                style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; position: relative;">
                                <button type="button" class="btn btn-danger btn-sm remove-campaign-offer-product-btn"
                                    style="position: absolute; top: 0; right: 0; display: none;">
                                    <i class="fa fa-trash"></i> Remove
                                </button>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Title</label>
                                        <input class="form-control" type="text" name="offrer_product_title[]"
                                            required>
                                        <span class="text-danger offrer_product_title_error"></span>

                                        <label>Button Text </label>
                                        <input class="form-control" type="text" name="offrer_product_button_text[]"
                                            required>
                                        <span class="text-danger offrer_product_button_text_error"></span>

                                        <label>Background Color (#)</label>
                                        <div class="input-group" style="margin-bottom: 5px;">
                                            <span class="input-group-addon" style="padding: 2px 6px;" title="Color Picker">
                                                <input type="color" class="color-picker-input" style="width: 28px; height: 26px; padding: 0; border: none; cursor: pointer; background: transparent;" value="#ffffff">
                                            </span>
                                            <input class="form-control bg-color-text-input" type="text" name="offrer_product_background_color[]"
                                                placeholder="#ffffff">
                                            <span class="input-group-btn">
                                                <button type="button" class="btn btn-default clear-color-btn" title="Clear Color" style="height: 34px;">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span class="text-danger background_color_error"></span>

                                        <label>Status</label>
                                        <select class="form-control" name="status_product[]" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <span class="status_product_error"></span>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Button URL</label>
                                        <input class="form-control" type="text" name="offrer_product_button_url[]"
                                            required>
                                        <span class="text-danger offrer_product_button_url_error"></span>

                                        <div class="row" style="margin-top: 10px;">
                                            <div class="col-md-12">
                                                <label>Search Product</label>
                                                <input class="form-control product-search-input" type="text"
                                                    placeholder="Type product name or code">
                                                <span class="text-danger product_selection_error"></span>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 10px;">
                                            <div class="col-md-12">
                                                <table class="table table-bordered table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Code</th>
                                                            <th>Product Name</th>
                                                            <th style="width: 30px !important; text-align: center;">Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="product-table-body">
                                                        {{-- Selected products will appear here --}}
                                                    </tbody>
                                                </table>
                                                <input type="hidden" name="product_id[]" class="section-product-ids"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="button" id="addCampaignOfferProductBtn" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> Add Campaign Offer Product
                                </button>
                            </div>
                        </div>

                        {{-- ===== Special Offers Section ===== --}}
                        <div class="row" style="margin-top: 20px;">
                            <div class="col-md-12">
                                <div style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; background: #fafafa;">
                                    <label style="font-weight: 600; font-size: 14px;">
                                        <i class="fa fa-star text-warning"></i> Link Special Offers
                                        <small class="text-muted">(optional — select one or more)</small>
                                    </label>
                                    <select name="special_offer_ids[]" id="special_offer_ids"
                                            class="form-control select2-special-offers" multiple>
                                        @foreach($specialOffers as $offer)
                                            <option value="{{ $offer->id }}">{{ $offer->title }}</option>
                                        @endforeach
                                    </select>
                                    @if($specialOffers->isEmpty())
                                        <p class="text-muted" style="margin-top:6px; font-size:12px;">
                                            No active special offers available.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Campaign Special Offer (Optional) --}}
                <div id="step-4" class="tab-pane" role="tabpanel" style="height: 690px">
                    <div class="descripDiv">
                        <p class="text-muted" style="margin-bottom: 12px;">
                            <i class="fa fa-info-circle"></i> All fields in Campaign Special Offer are optional (not mandatory).
                        </p>
                        <div id="campaignSpecialOfferContainer">
                            <div class="campaign-special-offer-item"
                                style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; position: relative;">
                                <button type="button" class="btn btn-danger btn-sm remove-campaign-special-offer-btn"
                                    style="position: absolute; top: 10px; right: 10px; z-index: 9999;">
                                    <i class="fa fa-trash"></i> Remove
                                </button>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Banner Image</label>
                                        <input class="form-control special-offer-banner-input" type="file"
                                            name="special_offer_banner_image[]" accept="image/*">
                                        <div class="special-offer-banner-preview" style="margin-top: 8px;"></div>

                                        <label style="margin-top: 10px;">Mobile Banner Image</label>
                                        <input class="form-control special-offer-mobile-banner-input" type="file"
                                            name="special_offer_mobile_banner_image[]" accept="image/*">
                                        <div class="special-offer-mobile-banner-preview" style="margin-top: 8px;"></div>

                                        <label style="margin-top: 10px;">URL</label>
                                        <input class="form-control" type="text" name="special_offer_url[]"
                                            placeholder="https://...">
                                    </div>

                                    <div class="col-md-6">
                                        <label>Start Date & Time</label>
                                        <input class="form-control" type="datetime-local"
                                            name="special_offer_start_date[]">

                                        <label style="margin-top: 10px;">End Date & Time</label>
                                        <input class="form-control" type="datetime-local"
                                            name="special_offer_end_date[]">

                                        <label style="margin-top: 10px;">Status</label>
                                        <select class="form-control" name="status_special_offer[]">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="button" id="addCampaignSpecialOfferBtn" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> Add Special Offer
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                        $(document).ready(function() {
                            $('#addCampaignSpecialOfferBtn').on('click', function() {
                                var html = `
                                    <div class="campaign-special-offer-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; position: relative;">
                                        <button type="button" class="btn btn-danger btn-sm remove-campaign-special-offer-btn" style="position: absolute; top: 10px; right: 10px; z-index: 9999;">
                                            <i class="fa fa-trash"></i> Remove
                                        </button>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label>Banner Image</label>
                                                <input class="form-control special-offer-banner-input" type="file" name="special_offer_banner_image[]" accept="image/*">
                                                <div class="special-offer-banner-preview" style="margin-top: 8px;"></div>

                                                <label style="margin-top: 10px;">Mobile Banner Image</label>
                                                <input class="form-control special-offer-mobile-banner-input" type="file" name="special_offer_mobile_banner_image[]" accept="image/*">
                                                <div class="special-offer-mobile-banner-preview" style="margin-top: 8px;"></div>

                                                <label style="margin-top: 10px;">URL</label>
                                                <input class="form-control" type="text" name="special_offer_url[]" placeholder="https://...">
                                            </div>
                                            <div class="col-md-6">
                                                <label>Start Date & Time</label>
                                                <input class="form-control" type="datetime-local" name="special_offer_start_date[]">

                                                <label style="margin-top: 10px;">End Date & Time</label>
                                                <input class="form-control" type="datetime-local" name="special_offer_end_date[]">

                                                <label style="margin-top: 10px;">Status</label>
                                                <select class="form-control" name="status_special_offer[]">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                `;
                                $('#campaignSpecialOfferContainer').append(html);
                            });

                            $(document).on('click', '.remove-campaign-special-offer-btn', function() {
                                var $item = $(this).closest('.campaign-special-offer-item');
                                if ($('.campaign-special-offer-item').length > 1) {
                                    $item.remove();
                                } else {
                                    $item.find('input').val('');
                                    $item.find('select').val('1');
                                    $item.find('.special-offer-banner-preview, .special-offer-mobile-banner-preview').empty();
                                }
                            });

                            $(document).on('change', '.special-offer-banner-input, .special-offer-mobile-banner-input', function() {
                                var input = this;
                                var $preview = $(this).hasClass('special-offer-banner-input')
                                    ? $(this).siblings('.special-offer-banner-preview')
                                    : $(this).siblings('.special-offer-mobile-banner-preview');
                                $preview.empty();
                                if (input.files && input.files[0]) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                        $preview.html('<img src="' + e.target.result + '" style="width: 100px; height: 100px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px;">');
                                    };
                                    reader.readAsDataURL(input.files[0]);
                                }
                            });
                        });
                    </script>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    function initProductAutocomplete(inputElement) {
                        $(inputElement).autocomplete({
                            minLength: 3,
                            source: function(request, response) {
                                $.ajax({
                                    type: "get",
                                    url: '{{ URL::route('admin.product.search_product') }}',
                                    data: {
                                        term: request.term
                                    },
                                    success: response,
                                    dataType: 'json',
                                    maxResults: 10,
                                    delay: 100
                                });
                            },
                            autoFocus: true,
                            select: function(event, ui) {
                                var product_id = ui.item.data;
                                var $section = $(this).closest('.campaign-offer-product-item');
                                var $tableBody = $section.find('.product-table-body');
                                var $hiddenInput = $section.find('.section-product-ids');
                                var $searchInput = $(this);

                                if (product_id > 0) {
                                    var existingIds = $hiddenInput.val() ? $hiddenInput.val().split(',') : [];
                                    if (existingIds.includes(product_id.toString())) {
                                        alert('This product is already added in this section.');
                                        $searchInput.val('');
                                        return false;
                                    }

                                    $.ajax({
                                        type: "get",
                                        url: '{{ URL::route('admin.product.search_combo_product_details') }}',
                                        data: {
                                            id: product_id,
                                            sale_quantity: 1,
                                            type: 1
                                        },
                                        success: function(response) {
                                            $searchInput.val('');
                                            if (response.data == 0) {
                                                alert(response.msg);
                                            } else {
                                                var rowHtml = `<tr class="product-row" data-id="${response.product_id}">
                                                        <td>${response.sku}</td>
                                                        <td>${response.name}</td>
                                                        <td style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                                            <i class="fa fa-trash-o remove-product-row"></i>
                                                        </td>
                                                    </tr>`;
                                                $tableBody.append(rowHtml);
                                                existingIds.push(response.product_id);
                                                $hiddenInput.val(existingIds.join(','));
                                            }
                                        },
                                        dataType: 'json'
                                    });
                                }
                                return false;
                            }
                        });
                    }

                    // Initialize first section
                    initProductAutocomplete('.product-search-input');

                    // Add new section
                    $('#addCampaignOfferProductBtn').on('click', function() {
                        var $container = $('#campaignOfferProductContainer');
                        var $firstItem = $container.find('.campaign-offer-product-item').first();
                        var $clone = $firstItem.clone();

                        $clone.find('input').val('');
                        $clone.find('.color-picker-input').val('#ffffff');
                        $clone.find('select').val('1'); // Reset status to Active
                        $clone.find('.product-table-body').empty();
                        $clone.find('.text-danger').html('');

                        var $newSearchInput = $clone.find('.product-search-input');
                        $newSearchInput.removeClass('ui-autocomplete-input').removeAttr('autocomplete');

                        $container.append($clone);
                        initProductAutocomplete($newSearchInput);
                        toggleRemoveButtons();
                    });

                    // Helper to normalize color to #rrggbb hex
                    function normalizeHex(colorStr) {
                        if (!colorStr) return '#ffffff';
                        colorStr = colorStr.trim();
                        var matchRgb = colorStr.match(/rgba?\s*\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})/i);
                        if (matchRgb) {
                            var r = Math.min(255, Math.max(0, parseInt(matchRgb[1], 10))).toString(16).padStart(2, '0');
                            var g = Math.min(255, Math.max(0, parseInt(matchRgb[2], 10))).toString(16).padStart(2, '0');
                            var b = Math.min(255, Math.max(0, parseInt(matchRgb[3], 10))).toString(16).padStart(2, '0');
                            return ('#' + r + g + b).toLowerCase();
                        }
                        var raw = colorStr.replace('#', '');
                        if (/^[a-f0-9]{6}$/i.test(raw)) {
                            return ('#' + raw).toLowerCase();
                        }
                        if (/^[a-f0-9]{3}$/i.test(raw)) {
                            return ('#' + raw[0] + raw[0] + raw[1] + raw[1] + raw[2] + raw[2]).toLowerCase();
                        }
                        return '#ffffff';
                    }

                    // Sync color picker with text input
                    $(document).on('input change', '.color-picker-input', function() {
                        var hex = $(this).val();
                        $(this).closest('.input-group').find('.bg-color-text-input').val(hex);
                    });

                    // Sync text input with color picker
                    $(document).on('input change', '.bg-color-text-input', function() {
                        var val = $(this).val().trim();
                        var $group = $(this).closest('.input-group');
                        if (val) {
                            if (!val.startsWith('#') && /^[a-f0-9]{3,6}$/i.test(val)) {
                                val = '#' + val;
                                $(this).val(val);
                            }
                            var hex = normalizeHex(val);
                            $group.find('.color-picker-input').val(hex);
                        } else {
                            $group.find('.color-picker-input').val('#ffffff');
                        }
                    });

                    // Clear button
                    $(document).on('click', '.clear-color-btn', function() {
                        var $group = $(this).closest('.input-group');
                        $group.find('.bg-color-text-input').val('');
                        $group.find('.color-picker-input').val('#ffffff');
                    });

                    // Remove section
                    $(document).on('click', '.remove-campaign-offer-product-btn', function() {
                        if ($('.campaign-offer-product-item').length > 1) {
                            $(this).closest('.campaign-offer-product-item').remove();
                            toggleRemoveButtons();
                        } else {
                            alert('At least one product section is required!');
                        }
                    });

                    function toggleRemoveButtons() {
                        var $sections = $('.campaign-offer-product-item');
                        if ($sections.length > 1) {
                            $sections.find('.remove-campaign-offer-product-btn').show();
                        } else {
                            $sections.find('.remove-campaign-offer-product-btn').hide();
                        }
                    }

                    // Remove product row
                    $(document).on('click', '.remove-product-row', function() {
                        var $row = $(this).closest('tr');
                        var $section = $(this).closest('.campaign-offer-product-item');
                        var productId = $row.attr('data-id');
                        var $hiddenInput = $section.find('.section-product-ids');
                        var existingIds = $hiddenInput.val().split(',').filter(Boolean);

                        var index = existingIds.indexOf(productId.toString());
                        if (index !== -1) {
                            existingIds.splice(index, 1);
                        }
                        $hiddenInput.val(existingIds.join(','));
                        $row.remove();
                    });
                });
            </script>
        </form>
    </div>
    </div>
@endsection


@push('scripts')
    <!-- Slug Generator & Existence Check -->
    <script>
        $(document).ready(function() {
            $('#title').on('input', function() {
                var title = $(this).val();
                var slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-');
                $('#slug').val(slug);
                checkSlugExistence(slug);
            });

            $('#slug').on('input', function() {
                var slug = $(this).val();
                checkSlugExistence(slug);
            });

            function checkSlugExistence(slug) {
                if (slug.length > 0) {
                    $.ajax({
                        url: "{{ route('admin.check.data') }}",
                        type: "POST",
                        data: {
                            table_name: 'campaign_offers',
                            colum_name: 'slug',
                            colum_value: slug,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response == 1) {
                                $('#slug_error').html(
                                    '<b style="color:red;">Slug already exists</b><br/>');
                                $('#next-btn').addClass('disabled');
                                $('#slug').css('border-color', 'red');
                                $('#slug').addClass('is-invalid');
                                $('.sw-btn-next').addClass('disabled');
                            } else {
                                $('#slug_error').html(
                                    '<b style="color:green;">Slug is available</b><br/>');
                                $('#next-btn').removeClass('disabled');
                                $('#slug').css('border-color', 'green');
                                $('#slug').removeClass('is-invalid');
                                $('.sw-btn-next').removeClass('disabled');

                            }
                        }
                    });
                } else {
                    $('#slug_error').html('');
                    $('#slug').css('border-color', '');
                }
            }
        });
    </script>

    <!-- Include SmartWizard JavaScript source -->
    <script src="{{ asset('admin') }}/smart_wizard/jquery.smartWizard.min.js" type="text/javascript"></script>
    <!--Step From Code -->
    <script type="text/javascript">
        $(document).ready(function() {

            // Toolbar extra buttons
            var btnFinish = $('<button></button>').text('Finish')
                .addClass('btn btn-info btn-finish disabled')
                .on('click', function() {
                    if (validateStep3()) {
                        $('#campaignOfferForm').submit();
                    }
                });

            var btnCancel = $('<button></button>').text('Cancel')
                .addClass('btn btn-danger')
                .on('click', function() {
                    $('#smartwizard').smartWizard("reset");
                });

            // Step show event
            $("#smartwizard").on("showStep", function(e, anchorObject, stepNumber, stepDirection,
                stepPosition) {

                $("#prev-btn").removeClass('disabled');
                $("#next-btn").removeClass('disabled');
                if (stepPosition === 'first') {
                    $("#prev-btn").addClass('disabled');
                    $(".btn-finish").addClass('disabled');
                } else if (stepPosition === 'last') {
                    $("#next-btn").addClass('disabled');
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $("#prev-btn").removeClass('disabled');
                    $("#next-btn").removeClass('disabled');
                    if (stepNumber >= 2) {
                        $(".btn-finish").removeClass('disabled');
                    } else {
                        $(".btn-finish").addClass('disabled');
                    }
                }
            });

            // Smart Wizard
            $('#smartwizard').smartWizard({
                selected: 0,
                theme: 'arrows',
                // disabledSteps: [1,2],
                transition: {
                    animation: 'slide-bottom', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                },
                toolbarSettings: {
                    toolbarPosition: 'bottom', // both bottom
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });
            $("#prev-btn").on("click", function() {
                // Navigate previous
                $('#smartwizard').smartWizard("prev");
                return true;
            });

            $("#smartwizard").on("leaveStep", function(e, anchorObject, stepNumber, stepDirection) {
                // return confirm("Do you want to leave the step " + stepNumber + "?");

                switch (stepNumber) {
                    case (0):
                        if ($('#title').val() == "") {
                            $("#title_error").html(
                                '<b style="color:red;">Title field is required</b><br/>');
                            return false;
                        } else if ($('#banner_image').val() == "") {
                            $("#banner_image_error").html(
                                '<b style="color:red;">Banner Image field is required</b><br/>');
                            return false;
                        } else if ($('#start_date').val() == "") {
                            $("#start_date_error").html(
                                '<b style="color:red;">Start Date field is required</b><br/>');
                            return false;
                        } else if ($('#end_date').val() == "") {
                            $("#end_date_error").html(
                                '<b style="color:red;">End Date field is required</b><br/>');
                            return false;
                        } else if ($('#web_id').val() == "") {
                            $("#web_id_error").html(
                                '<b style="color:red;">Web is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (1): {
                        return validateStep2();
                    }
                    break;
                    case (2): {
                        return validateStep3();
                    }
                    break;
                    default:
                }


            });

            $("#next-btn").on("click", function() {
                // Navigate next
                $('#smartwizard').smartWizard("next");
                return true;

            });


            function onFinishCallback() {
                $.ajax({
                    type: 'POST',
                    url: 'index.cfm?action=addClassData&nolayout',
                    data: $('#classEditForm').serialize(),
                    cache: false,
                    success: function() {
                        alert("successful post");
                        /*$("#editPage").jqmHide();*/
                    }
                });
            }

            $("#animation").on("change", function() {
                // Change theme
                var options = {
                    transition: {
                        animation: $(this).val()
                    },
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            $("#theme_selector").on("change", function() {
                // Change theme
                var options = {
                    theme: $(this).val()
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            // Smart Wizard 2nd
            $('#smartwizard2').smartWizard({
                selected: 0,
                theme: 'dots',
                enableURLhash: false,
                transition: {
                    animation: 'slide-horizontal', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                },
                toolbarSettings: {
                    toolbarPosition: 'both', // both bottom
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });

            // Ajax content loading with "stepContent" event
            $("#smartwizard").on("stepContent", function(e, anchorObject, stepIndex, stepDirection) {
                // good way to remove disabled class in btn-finish
                if (stepIndex >= 2) {
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $(".btn-finish").addClass('disabled');
                }

                // console.log(stepIndex);
                var result = $('#step-' + stepIndex + ' form').serialize();

                // Ajax call to fetch your content
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.combo-product.receive') }}",
                    data: result,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // alert("successful post");
                        // JSON.stringify(console.log(res));
                        /*$("#editPage").jqmHide();*/
                    }
                });
            });

            // SmartWizard initialize
            $('#smartwizard').smartWizard();

        });
    </script>

    <script>
        function getProductList() {
            var keyword = $('#product_search').val();
            // console.log(product_id);
            $.ajax({
                    url: '{{ URL::route('admin.single.products') }}',
                    type: 'GET',
                    data: {
                        keyword: keyword
                    },

                })

                .done(function(data) {

                    $("#single_products").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true,
                paging: false,
                "bPaginate": false,
                order: [
                    [2, 'desc']
                ],
            });


        });
    </script>

    <script>
        const dt = new DataTransfer(); // Permet de manipuler les fichiers de l'input file
        $(document).ready(function() {
            if (window.File && window.FileList && window.FileReader) {
                $("#image").on('change', function(e) {
                    var files = e.target.files,
                        filesLength = files.length,
                        image_url = e.target.result;
                    for (var i = 0; i < this.files.length; i++) {
                        var f = files[i]
                        let fileBloc = $('<span/>', {
                                class: 'file-block'
                            }),
                            fileName = $('<span/>', {
                                class: 'name',
                            });
                        var fileReader = new FileReader();
                        fileReader.onload = (function(e) {
                            fileBloc.append(
                                    `<span class="pip">
                                        <img class="imageThumb" src="${e.target.result}" title="${e.target.name}"/><br/>
                                        <span class="remove file-delete">Remove</span>
                                    </span>`
                                )
                                .append(fileName);
                            $("#filesList > #files-names").append(fileBloc);
                        });
                        fileReader.readAsDataURL(f);


                    };
                    // Ajout des fichiers dans l'objet DataTransfer
                    for (let file of this.files) {
                        dt.items.add(file);
                    }
                    // Mise à jour des fichiers de l'input file après ajout
                    this.files = dt.files;

                    // EventListener pour le bouton de suppression créé
                    $('span.file-delete').click(function() {
                        let name = $(this).next('span.name').text();
                        // Supprimer l'affichage du nom de fichier
                        $(this).parent().remove();
                        for (let i = 0; i < dt.items.length; i++) {
                            // Correspondance du fichier et du nom
                            if (name === dt.items[i].getAsFile().name) {
                                // Suppression du fichier dans l'objet DataTransfer
                                dt.items.remove(i);
                                continue;
                            }
                        }
                        // Mise à jour des fichiers de l'input file après suppression
                        document.getElementById('image').files = dt.files;
                    });
                });
            } else {
                alert("Your browser doesn't support to File API")
            }
        });
    </script>

    {{-- add new --}}

    <script>
        function validateStep2() {
            var hasError = false;
            $('.promo-item').each(function() {
                var row = $(this);
                var title = row.find('input[name="title_promo[]"]').val();
                var url = row.find('input[name="url_promo[]"]').val();
                var image = row.find('input[name="image_promo[]"]').val();
                if (title == "") {
                    row.find('.title_promo_error').html('<b style="color:red;">Title field is required</b><br/>');
                    hasError = true;
                } else {
                    row.find('.title_promo_error').html('');
                }
                if (url == "") {
                    row.find('.url_promo_error').html('<b style="color:red;">URL field is required</b><br/>');
                    hasError = true;
                } else {
                    row.find('.url_promo_error').html('');
                }
                if (image == "" && row.find('img').length == 0) {
                    row.find('.image_promo_error').html('<b style="color:red;">Image field is required</b><br/>');
                    hasError = true;
                } else {
                    row.find('.image_promo_error').html('');
                }
            });
            return !hasError;
        }

        function validateStep3() {
            var hasError = false;
            $('.campaign-offer-product-item').each(function() {
                var section = $(this);
                var title = section.find('input[name="offrer_product_title[]"]').val();
                var btnText = section.find('input[name="offrer_product_button_text[]"]').val();
                var btnUrl = section.find('input[name="offrer_product_button_url[]"]').val();
                var productIds = section.find('.section-product-ids').val();
                if (title == "") {
                    section.find('.offrer_product_title_error').html(
                        '<b style="color:red;">Title is required</b><br/>');
                    hasError = true;
                } else {
                    section.find('.offrer_product_title_error').html('');
                }
                if (btnText == "") {
                    section.find('.offrer_product_button_text_error').html(
                        '<b style="color:red;">Button text is required</b><br/>');
                    hasError = true;
                } else {
                    section.find('.offrer_product_button_text_error').html('');
                }
                if (btnUrl == "") {
                    section.find('.offrer_product_button_url_error').html(
                        '<b style="color:red;">Button URL is required</b><br/>');
                    hasError = true;
                } else {
                    section.find('.offrer_product_button_url_error').html('');
                }
                if (!productIds || productIds == "") {
                    section.find('.product_selection_error').html(
                        '<b style="color:red;">At least one product is required</b><br/>');
                    hasError = true;
                } else {
                    section.find('.product_selection_error').html('');
                }

                var bgColor = section.find('.bg-color-text-input').val();
                if (bgColor && bgColor.trim() !== '') {
                    var val = bgColor.trim();
                    var isValid = /^#([a-f0-9]{3}|[a-f0-9]{6})$/i.test(val)
                               || /^rgba?\s*\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\)$/i.test(val);
                    if (!isValid) {
                        section.find('.background_color_error').html(
                            '<b style="color:red;">Please enter a valid Hex color code starting with # (e.g. #3b82f6)</b><br/>');
                        hasError = true;
                    } else {
                        section.find('.background_color_error').html('');
                    }
                } else {
                    section.find('.background_color_error').html('');
                }
            });
            return !hasError;
        }

        // ---- Select2 for Special Offers ----
        if (typeof $.fn.select2 !== 'undefined') {
            $('.select2-special-offers').select2({
                placeholder: 'Select special offers...',
                allowClear: true,
                width: '100%',
            });
        }
    </script>
@endpush

@extends('admin.layouts.master')

@section('title')
    Edit Special Offer
@endsection

@push('styles')
    <style>
        .imageThumb {
            max-height: 150px;
            max-width: 100%;
            border: 2px solid #ddd;
            padding: 5px;
            margin-top: 10px;
        }
        .remove-img {
            display: block;
            background: #444;
            color: #fff;
            text-align: center;
            cursor: pointer;
            padding: 2px;
            width: fit-content;
            margin: 5px auto 0;
            border-radius: 3px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.special-offers.index') }}">Special Offer</a></li>
                <li class="active">Edit Special Offer</li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Edit Special Offer</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please update the information below. The field labels marked with * are required input fields.</p>
                    
                    @include('admin.alert_message')

                    <form id="specialOfferForm" action="{{ route('admin.special-offers.update', $specialOffer->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title *</label>
                                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $specialOffer->title) }}" required>
                                    @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="slug">Slug *</label>
                                    <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $specialOffer->slug) }}" required>
                                    <span id="slug_error"></span>
                                    @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group text-center">
                                    <label for="bg_image" style="display: block; text-align: left;">Banner Image (1920x500 recommended)</label>
                                    <input type="file" name="bg_image" id="bg_image" class="form-control" accept="image/*">
                                    <div id="image-preview">
                                        @if($specialOffer->bg_image)
                                            <div class="pip">
                                                <img class="imageThumb" src="{{ media_url($specialOffer->bg_image) }}"/>
                                                <span class="remove-img" onclick="$('#bg_image').val(''); $('#image-preview').empty();">Remove</span>
                                            </div>
                                        @endif
                                    </div>
                                    @error('bg_image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group text-center">
                                    <label for="app_bg_image" style="display: block; text-align: left;">App Banner Image</label>
                                    <input type="file" name="app_bg_image" id="app_bg_image" class="form-control" accept="image/*">
                                    <div id="app_image-preview">
                                        @if($specialOffer->app_bg_image)
                                            <div class="pip">
                                                <img class="imageThumb" src="{{ media_url($specialOffer->app_bg_image) }}"/>
                                                <span class="remove-img" onclick="$('#app_bg_image').val(''); $('#app_image-preview').empty();">Remove</span>
                                            </div>
                                        @endif
                                    </div>
                                    @error('app_bg_image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group border-top pt-3" style="border-top: 1px solid #eee; margin-top: 20px; padding-top: 15px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                        <label style="font-weight: bold; font-size: 1.1em; margin: 0;">Linked Products</label>
                                        <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#discountModal">Grab by % Discount</button>
                                    </div>
                                    <input type="text" id="product_search" class="form-control" placeholder="Search by SKU or Name (Min 3 characters)">

                            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                    <table class="table table-bordered table-striped mt-3" id="selected-products-table" style="margin-top: 15px;">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>SKU</th>
                                                <th>Name</th>
                                                <th>Quantity</th>
                                                <th>Sale Price</th>
                                                <th>Special Price</th>
                                                <th>Priority</th>
                                                <th style="width: 50px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="selected-products-body">
                                            @foreach($specialOffer->products as $product)
                                                <tr id="prod-{{ $product->id }}">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $product->sku }} <input type="hidden" name="product_ids[]" value="{{ $product->id }}"></td>
                                                    <td>{{ $product->name }}</td>
                                                    <td>{{ $product->quantity }}</td>
                                                    <td>{{ $product->productPrices->first()->price_2 ?? 0 }}</td>
                                                    <td>
                                                        <input type="text" name="special_price_eu[]" class="form-control" value="{{ $product->productPrices->first()->special_price_eu ?? 0 }}">
                                                        <div class="mt-2" style="margin-top: 5px; display: none;">
                                                            <input type="datetime-local" name="special_price_start_date_eu[]" class="form-control input-sm" value="{{ $product->productPrices->first()->special_price_start_date_eu ?? $specialOffer->start_date_time }}" placeholder="Start Date">
                                                            <input type="datetime-local" name="special_price_end_date_eu[]" class="form-control input-sm mt-1" style="margin-top: 5px;" value="{{ $product->productPrices->first()->special_price_end_date_eu ?? $specialOffer->end_date_time }}" placeholder="End Date">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="checkbox" name="priority[{{ $product->id }}]" class="form-control" value="1" {{ $product->pivot->priority ? 'checked' : '' }} placeholder="Priority" style="width: 20px; height: 20px; margin: 0 auto;">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-danger btn-xs" onclick="$('#prod-{{ $product->id }}').remove();">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                            </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="web_id">Select Website *</label>
                                    <select name="web_id" id="web_id" class="form-control" required>
                                        <option value="">Select Website</option>
                                        <option value="1" {{ old('web_id', $specialOffer->web_id) == 1 ? 'selected' : '' }}>saverspharma.com</option>
                                        <option value="2" {{ old('web_id', $specialOffer->web_id) == 2 ? 'selected' : '' }}>EurasiaSupplies.com</option>
                                    </select>
                                    @error('web_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="start_date_time">Start Date & Time</label>
                                    <input type="datetime-local" name="start_date_time" id="start_date_time" class="form-control" value="{{ old('start_date_time', $specialOffer->start_date_time ? date('Y-m-d\TH:i', strtotime($specialOffer->start_date_time)) : '') }}">
                                    @error('start_date_time') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="end_date_time">End Date & Time</label>
                                    <input type="datetime-local" name="end_date_time" id="end_date_time" class="form-control" value="{{ old('end_date_time', $specialOffer->end_date_time ? date('Y-m-d\TH:i', strtotime($specialOffer->end_date_time)) : '') }}">
                                    @error('end_date_time') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="button_text">Button Text</label>
                                    <input type="text" name="button_text" id="button_text" class="form-control" value="{{ old('button_text', $specialOffer->button_text) }}">
                                    @error('button_text') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="button_link">Button Link</label>
                                    <input type="text" name="button_link" id="button_link" class="form-control" value="{{ old('button_link', $specialOffer->button_link) }}">
                                    @error('button_link') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="offer_text">Offer Text</label>
                                    <input type="text" name="offer_text" id="offer_text" class="form-control" value="{{ old('offer_text', $specialOffer->offer_text) }}">
                                    @error('offer_text') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                  <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="1" {{ old('status', $specialOffer->status) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $specialOffer->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="text_visibility">Text Visibility</label>
                                        <div class="checkbox-field">
                                            <input type="hidden" name="text_visibility" value="0">
                                            <input type="checkbox" name="text_visibility" id="text_visibility" value="1" {{ (int) old('text_visibility', $specialOffer->text_visibility) === 1 ? 'checked' : '' }}>
                                        @error('text_visibility') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>

                        <div class="form-actions" style="border-top: 1px solid #eee; padding-top: 20px; text-align: right;">
                            <input type="hidden" name="products_data" id="products_data">
                            <a href="{{ route('admin.special-offers.index') }}" class="btn btn-default">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Special Offer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<!-- Discount Grab Modal -->
<div class="modal fade" id="discountModal" tabindex="-1" role="dialog" aria-labelledby="discountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="discountModalLabel" style="display: inline-block;">Grab Products by Discount Percentage</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-inline mb-3" style="margin-bottom: 15px;">
            <label for="discount_percentage" class="mr-2" style="margin-right: 10px;">Discount Percentage (%)</label>
            <input type="number" class="form-control mr-2" id="discount_percentage" placeholder="e.g. 50" style="margin-right: 10px;">
            <button type="button" class="btn btn-primary" id="btn-fetch-discount-products">Fetch Products</button>
        </div>
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table class="table table-bordered table-striped" id="fetched-discount-products-table">
                <thead>
                    <tr>
                        <th style="width: 30px;"><input type="checkbox" id="select-all-discount-products"></th>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Stock</th>
                        <th>Sale Price</th>
                        <th>Offer Price</th>
                    </tr>
                </thead>
                <tbody id="fetched-discount-products-body">
                    <!-- Products will be listed here -->
                </tbody>
            </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="btn-add-selected-products">Add Selected</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#specialOfferForm').on('submit', function(e) {
                var products = [];
                $('#selected-products-body tr').each(function() {
                    var row = $(this);
                    products.push({
                        id: row.find('input[type="hidden"][name^="product_ids"]').val(),
                        special_price_eu: row.find('input[name^="special_price_eu"]').val(),
                        start_date: row.find('input[name^="special_price_start_date_eu"]').val(),
                        end_date: row.find('input[name^="special_price_end_date_eu"]').val(),
                        priority: row.find('input[type="checkbox"][name^="priority"]').is(':checked') ? 1 : 0
                    });
                    // Remove names so they don't get submitted individually
                    row.find('input').removeAttr('name'); 
                });
                $('#products_data').val(JSON.stringify(products));
            });
            // Slug existence check (manual only for edit to avoid confusion)
            // Auto-generate slug from title
            $('#title').on('input', function() {
                var title = $(this).val();
                var slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
                $('#slug').val(slug);
                checkSlugExistence(slug);
            });

            $('#start_date_time, #end_date_time').on('change', function() {
                let startDate = $('#start_date_time').val();
                let endDate = $('#end_date_time').val();
                $('input[name="special_price_start_date_eu[]"]').val(startDate);
                $('input[name="special_price_end_date_eu[]"]').val(endDate);
            });

            $('#slug').on('input', function() {
                checkSlugExistence($(this).val());
            });

            function checkSlugExistence(slug) {
                if (slug.length > 0) {
                    $.post("{{ route('admin.check.data') }}", {
                        table_name: 'special_offers',
                        colum_name: 'slug',
                        colum_value: slug,
                        excluded_id: "{{ $specialOffer->id }}",
                        _token: "{{ csrf_token() }}"
                    }, function(res) {
                        if (res == 1) {
                            $('#slug_error').html('<b class="text-danger">Slug already exists</b>');
                            $('#slug').css('border-color', 'red');
                        } else {
                            $('#slug_error').html('<b class="text-success">Slug is available</b>');
                            $('#slug').css('border-color', 'green');
                        }
                    });
                } else {
                    $('#slug_error').html('');
                    $('#slug').css('border-color', '');
                }
            }

            // Image preview
            $('#bg_image').on('change', function(e) {
                var files = e.target.files;
                $('#image-preview').empty();
                if (files && files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#image-preview').append(`
                            <div class="pip">
                                <img class="imageThumb" src="${e.target.result}"/>
                                <span class="remove-img" onclick="$('#bg_image').val(''); $('#image-preview').empty();">Remove</span>
                            </div>
                        `);
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            // Product selection
            $('#product_search').on('keydown', function(e) {
                if (e.keyCode == 13) {
                    e.preventDefault();
                    var term = $(this).val().trim();
                    if (term.length >= 3) {
                        $.ajax({
                            url: "{{ route('admin.product.new-search-product') }}",
                            dataType: "json",
                            data: { term: term },
                            success: function(results) {
                                if (results && results.length > 0) {
                                    var item = results[0];
                                    var productId = item.data;
                                    var sku = item.sku;
                                    var name = item.name;
                                    var quantity = item.quantity;
                                    if (productId > 0) {
                                        if (quantity > 0) {
                                            let salePrice = item.sale_price;
                                            let specialPrice = item.special_price_eu;
                                            addProductRow(productId, sku, name, quantity, salePrice, specialPrice);
                                        } else {
                                            alert('Product out of stock!');
                                        }
                                    }
                                    $('#product_search').val('').autocomplete('close');
                                } else {
                                    alert('No product found for: ' + term);
                                }
                            }
                        });
                    }
                    return false;
                }
            }).autocomplete({
                minLength: 3,
                source: function(request, response) {
                    $.ajax({
                        url: "{{ route('admin.product.new-search-product') }}",
                        dataType: "json",
                        data: { term: request.term },
                        success: response
                    });
                },
                select: function(event, ui) {
                    var productId = ui.item.data;
                    var sku = ui.item.sku;
                    var name = ui.item.name;
                    var quantity = ui.item.quantity;
                    if (productId > 0) {
                        if (quantity > 0) {
                            let salePrice = ui.item.sale_price;
                            let specialPrice = ui.item.special_price_eu;
                            addProductRow(productId, sku, name, quantity, salePrice, specialPrice);
                        } else {
                            alert('Product out of stock!');
                        }
                    }
                    $(this).val('');
                    return false;
                }
            });

            function addProductRow(id, sku, name, quantity, salePrice, specialPrice) {
                let i = ++$('#selected-products-body tr').length;
                // Prevent duplicate addition
                if ($(`#prod-${id}`).length > 0) {
                    alert('Product already added');
                    return;
                }

                let startDate = $('#start_date_time').val();
                let endDate = $('#end_date_time').val();

                var html = `
                    <tr id="prod-${id}">
                        <td>${i}</td>
                        <td>${sku} <input type="hidden" name="product_ids[]" value="${id}"></td>
                        <td>${name}</td>
                        <td>${quantity}</td>
                        <td>${salePrice}</td>
                        <td>
                            <input type="text" name="special_price_eu[]" class="form-control" value="${specialPrice}" placeholder="Price">
                            <div class="mt-2" style="margin-top: 5px; display: none;">
                                <input type="datetime-local" name="special_price_start_date_eu[]" class="form-control input-sm" value="${startDate}" placeholder="Start Date">
                                <input type="datetime-local" name="special_price_end_date_eu[]" class="form-control input-sm mt-1" style="margin-top: 5px;" value="${endDate}" placeholder="End Date">
                            </div>
                        </td>
                        <td>
                            <input type="checkbox" name="priority[${id}]" class="form-control" value="1" placeholder="Priority" style="width: 20px; height: 20px; margin: 0 auto;">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-xs" onclick="$('#prod-${id}').remove();">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#selected-products-body').append(html);
            }

            // Discount Grab Logic
            $('#btn-fetch-discount-products').on('click', function() {
                let percentage = $('#discount_percentage').val();
                if(!percentage) {
                    alert('Please enter a discount percentage');
                    return;
                }
                
                let btn = $(this);
                btn.text('Fetching...').prop('disabled', true);
                $('#fetched-discount-products-body').empty();
                
                $.ajax({
                    url: "{{ route('admin.product.discount-products') }}",
                    type: "GET",
                    data: { percentage: percentage },
                    success: function(response) {
                        if(response && response.length > 0) {
                            let html = '';
                            let addedAny = false;
                            response.forEach(function(item) {
                                // Only show if not already in the list
                                if ($('#prod-' + item.id).length === 0) {
                                    addedAny = true;
                                    html += `
                                        <tr>
                                            <td><input type="checkbox" class="discount-product-checkbox" data-product='${JSON.stringify(item)}'></td>
                                            <td>${item.sku}</td>
                                            <td>${item.name}</td>
                                            <td>${item.quantity}</td>
                                            <td>${item.sale_price}</td>
                                            <td>${item.special_price_eu}</td>
                                        </tr>
                                    `;
                                }
                            });
                            
                            if (addedAny) {
                                $('#fetched-discount-products-body').append(html);
                                // Initialize iCheck if it exists
                                if ($.fn.iCheck) {
                                    $('.discount-product-checkbox').iCheck({
                                        checkboxClass: 'icheckbox_square-blue',
                                        radioClass: 'iradio_square-blue'
                                    });
                                }
                            } else {
                                $('#fetched-discount-products-body').append('<tr><td colspan="6" class="text-center">All matching products are already in the list.</td></tr>');
                            }
                        } else {
                            $('#fetched-discount-products-body').append('<tr><td colspan="6" class="text-center">No products found with this discount.</td></tr>');
                        }
                    },
                    error: function() {
                        alert('Error fetching products.');
                    },
                    complete: function() {
                        btn.text('Fetch Products').prop('disabled', false);
                    }
                });
            });

            $('#select-all-discount-products').on('ifChecked', function() {
                $('.discount-product-checkbox').iCheck('check');
            });

            $('#select-all-discount-products').on('ifUnchecked', function() {
                $('.discount-product-checkbox').iCheck('uncheck');
            });

            $('#select-all-discount-products').on('change', function() {
                let checked = $(this).prop('checked');
                $('.discount-product-checkbox').prop('checked', checked);
                if ($.fn.iCheck) {
                    if (checked) {
                        $('.discount-product-checkbox').iCheck('check');
                    } else {
                        $('.discount-product-checkbox').iCheck('uncheck');
                    }
                }
            });

            $('#btn-add-selected-products').on('click', function() {
                let addedCount = 0;
                $('.discount-product-checkbox:checked').each(function() {
                    let item = $(this).data('product');
                    if ($('#prod-' + item.id).length === 0) {
                        addProductRow(item.id, item.sku, item.name, item.quantity, item.sale_price, item.special_price_eu);
                        addedCount++;
                    }
                });
                
                if(addedCount > 0) {
                    $('#discountModal').modal('hide');
                    // clear modal
                    $('#fetched-discount-products-body').empty();
                    $('#discount_percentage').val('');
                    $('#select-all-discount-products').prop('checked', false);
                    alert(addedCount + ' products added to the list.');
                } else {
                    alert('Please select products that are not already in the list.');
                }
            });
        });
    </script>
@endpush

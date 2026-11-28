@extends('admin.layouts.master')

@section('title')
    @if (isset($edit))
        Update
    @else
        Add
    @endif Home Page Flash
@endsection
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">
                    @if (isset($edit))
                        Update
                    @else
                        Add
                    @endif Home Page Flash
                </li>
                <li class="right_log hidden-xs"> <span class="hidden-sm"></span>
                </li>
            </ul>
        </div>
    </div>


    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>
                @if (isset($edit))
                    Update
                @else
                    Add
                @endif Home Page Flash
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    @if (isset($edit))
                        <form action="{{ route('admin.homeoffer.update', $edit->id) }}" enctype="multipart/form-data"
                              method="post">
                            @csrf
                            @method('PUT')
                            @else
                                <form action="{{ route('admin.homeoffer.store') }}" enctype="multipart/form-data"
                                      method="post">
                                    @csrf
                                    @endif
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Select Web</label>
                                                    <select class="form-control" name="web_id" required>
                                                        <option value="">Select Web</option>
                                                        <option value="1" {{ old('web_id', $edit->web_id ?? null) == 1 ? 'selected' : '' }}>
                                                            saverspharma.com</option>
                                                        <option value="2" {{ old('web_id', $edit->web_id ?? null) == 2 ? 'selected' : '' }}>
                                                            EurasiaSupplies.com</option>
                                                    </select>

                                                    @error('web_id')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Title</label>
                                                    <input type="text" name="title" value="{{ @$edit->title }}"
                                                           class="form-control input-tip " required id="title">
                                                    @error('title')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="attachment">Image</label>
                                                    <span class="file-input file-input-new">
                                        <input type="file" name="image" data-browse-label="Browse ..."
                                               {{ isset($edit) ? '' : 'required' }} data-show-upload="false"
                                               data-show-preview="false" class="form-control file">
                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="description">Short Description</label>
                                                    <input type="text" name="description" value="{{ @$edit->description }}"
                                                           class="form-control input-tip " id="description" required>
                                                    @error('description')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="price_text">Price Text</label>
                                                    <input type="text" name="price_text" value="{{ @$edit->price_text }}"
                                                           class="form-control input-tip" id="price_text" required>
                                                    @error('price_text')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="button_text">Button Text</label>
                                                    <input type="text" name="button_text" value="{{ @$edit->button_text }}"
                                                           class="form-control input-tip" id="button_text" required>
                                                    @error('button_text')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="row" id="bt">
                                                <div class="col-md-12">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="meta_description">Starting Date & Time</label>
                                                            <div>
                                                                <input type="text" id="start_date_time" name="start_date_time"
                                                                       placeholder="YYYY-MM-DD hh:mm AM" value="{{ @$edit->start_date_time }}"
                                                                       class="form-control" required>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="meta_description">Ending Date & Time</label>
                                                            <div>
                                                                <input name="end_date_time" id="end_date_time" type="text"
                                                                       placeholder="YYYY-MM-DD hh:mm AM" value="{{ @$edit->end_date_time }}"
                                                                       class="form-control" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="button_link">Button Link</label>
                                                            <input type="text" name="button_link" value="{{ @$edit->button_link }}"
                                                                   class="form-control input-tip" id="button_link">
                                                            @error('button_link')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="row" id="bt">
                                                <div class="col-md-12">
                                                    <label class="table-label">Flash Products </label>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="input-group wide-tip">
                                                                <div class="input-group-addon"
                                                                     style="padding-left: 10px; padding-right: 10px;">
                                                                    <i class="fa fa-barcode addIcon fa-2x"></i>
                                                                </div>
                                                                <input type="text" name="add_item" value="" id="add_item"
                                                                       class="form-control ui-autocomplete-input input-lg"
                                                                       placeholder="Please add products for Flash Sale" autocomplete="on">

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="control-group table-group">
                                                                <div class="controls table-controls">
                                                                    <table id="slTable"
                                                                           class="table items table-striped table-bordered table-condensed table-hover">
                                                                        <thead>

                                                                        <tr>
                                                                            <th>sku</th>
                                                                            <th>Product</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody class="ui-sortable">
                                                                        @if (isset($edit->products))
                                                                            @foreach ($edit->products as $items)
                                                                                <tr id="rowId_{{ $items->id }}">
                                                                                    <td onclick="productDetails(999)"
                                                                                        data-toggle="modal"
                                                                                        data-target="#modalDetails">
                                                                                        {{ $items->sku }}
                                                                                        <input type="hidden" name="product_id[]"
                                                                                               id="checkDuplicate_{{ $items->id }}"
                                                                                               value="{{ $items->id }}">
                                                                                    </td>
                                                                                    <td onclick="productDetails(999)"
                                                                                        data-toggle="modal"
                                                                                        data-target="#modalDetails">
                                                                                        {{ $items->name }}</td>
                                                                                    <td
                                                                                        style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                                                                        <i class="fa fa-trash-o"
                                                                                           style="opacity:0.5; filter:alpha(opacity=50);"
                                                                                           onclick="removeRow({{ $items->id }})"><i></i></i>
                                                                                    </td>
                                                                            @endforeach
                                                                        @endif

                                                                        </tbody>

                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="fprom-group"><input type="submit" value="Submit" id=""
                                                                                class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                                    <a href="{{ route('admin.adjustment_details_session_forget') }}"
                                                       class="btn btn-danger">Reset</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Include Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#start_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d h:i K", // Format: 2025-09-09 10:00 AM
            time_24hr: false // Use 12-hour format with AM/PM
        });
        flatpickr("#end_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d h:i K", // Format: 2025-09-09 10:00 AM
            time_24hr: false // Use 12-hour format with AM/PM
        });
    </script>

    {{-- add new --}}

    <script>
        $("#add_item").autocomplete({

            minLength: 4,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var customer_id = $('#customer_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Warehouse');

                } else if (customer_id == '') {

                    alert('Please Select Customer');
                } else {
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
                }
            },
            autoFocus: true,
            open: function(event) {},
            close: function() {},
            focus: function(event, ui) {
                if (ui.item.total_item == 1) {
                    var product_id = ui.item.data;
                    var warehouse_id = $('#warehouse_id').val();
                    var customer_id = $('#customer_id').val();
                    var titems = parseInt($('#titem').val());
                    // console.log(titems);
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_combo_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            sale_quantity: 1,
                            customer_id: customer_id,
                            type: 1
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {

                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                if (ckdup) {
                                    alert('Alrady add this item');
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.sku}
                                    <input type="hidden" name="product_id[]" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                </td>
                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                     ${response.name}
                                </td>
                                <td style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                </td>
                            </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);
                                }
                            }

                            $(event.target).autocomplete("close");
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            },
            open: function() {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function(event, ui) {
                var product_id = ui.item.data;
                var warehouse_id = $('#warehouse_id').val();
                var customer_id = $('#customer_id').val();
                var titems = parseInt($('#titem').val());
                // console.log(titems);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_combo_product_details') }}',
                    data: {
                        id: product_id,
                        warehouse_id: warehouse_id,
                        sale_quantity: 1,
                        customer_id: customer_id,
                        type: 1
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {

                            var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                            if (ckdup) {
                                alert('Alrady add this item');
                            } else {

                                $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${response.sku}
                                    <input type="hidden" name="product_id[]" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                </td>
                                <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                     ${response.name}
                                </td>
                                <td style="width: 30px !important; text-align: center; color: red; cursor: pointer">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                </td>
                            </tr>`);
                                var ntitems = titems + 1;
                                $('#titems').html(ntitems);
                                $('#titem').val(ntitems);



                            }
                        }

                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function removeRow(id) {
            var row = $(`#rowId_${id}`);
            row.remove();

        }
    </script>
@endpush

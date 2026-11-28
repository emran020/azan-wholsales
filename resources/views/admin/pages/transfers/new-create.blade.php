@php use Illuminate\Support\Facades\Session; @endphp
@extends('admin.layouts.master') @section('title')
    Add Transfer
@endsection @section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a>
                </li>
                <li class="active">Add Transfer</li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Transfer</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.transfer.store') }}" enctype="multipart/form-data" method="post"
                          onsubmit="this.querySelector('#submitBtn').disabled = true;">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="{{ date('Y-m-d') }}"
                                               class="form-control input-tip " id="order_date" data-bv-field="order_date">
                                        @error('order_date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" value=""
                                               class="form-control input-tip" id="reference_no">
                                        @error('reference_no')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="transfer_status">Status</label>
                                        <select name="transfer_status" id="transfer_status" class="form-control select">
                                            <option value="pending">Pending</option>
                                            <option value="complete">Completed</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">From Warehouse</label>
                                                    <select name="warehouse_id" id="warehouse_id"
                                                        class="form-control select"
                                                        {{ $headerInfo ? 'disabled' : '' }}
                                                        required>
                                                        <option value="">Please Select Warehouse</option>
                                                        @foreach ($warehouses as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{
                                                                    ($headerInfo && $headerInfo['warehouseId'] == $item->id) ||
                                                                    (request()->warehouse_id == $item->id)
                                                                    ? 'selected' : ''
                                                                }}>
                                                                {{ ucfirst($item->name) }}
                                                            </option>
                                                        @endforeach
                                                </select>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="to_warehouse_id">To Warehouse <span>*</span></label>
                                                    <select class="form-control select" name="to_warehouse_id" id="to_warehouse_id"
                                                        {{ $headerInfo ? 'disabled' : '' }}
                                                    >
                                                        <option value="">Please Select Warehouse</option>
                                                        @foreach ($warehouses as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{
                                                                    ($headerInfo && $headerInfo['toWarehouseId'] == $item->id) ||
                                                                    (request()->warehouse_id == $item->id)
                                                                    ? 'selected' : ''
                                                                }}>
                                                                {{ ucfirst($item->name) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i>
                                                </div>
                                                <input type="text" name="add_item" value="" onclick="set_null();"
                                                       class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                       placeholder="Please add products to Transfer list" autocomplete="on">
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                       data-original-title="Add Product Manually" tabindex="-1"> <i
                                                            class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i>
                                                    </a>
                                                </div>
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="sellGiftCard" class="tip" title=""
                                                       data-original-title="Sell Gift Card" tabindex="-1"> <i
                                                            class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Transfer Items</label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                   class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="width:5%">Sl</th>
                                                        <th style="width:50%">Product Name & SKU</th>
                                                        <th>Available Qty</th>
                                                        <th>Quantity</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable" id="product-table">
                                                    @php
                                                        $cart_quantity = 1;
                                                        $totalItem = 0;
                                                        $sl = 0;
                                                    @endphp
                                                    @foreach ($items as $key => $item)
                                                        @php
                                                            $sl++;
                                                        @endphp
                                                        @if (true)
                                                            <tr id="rowId_{{ $item['product_id'] }}">
                                                                <th class="text-center">{{ $sl }} </th>
                                                                <input type="hidden"
                                                                       id="exist_order_{{ $item['product_id'] }}"
                                                                       value="{{ ($item['exist_order_id'] ?? false) ? $item['quantity'] : 0 }}">
                                                                <th onClick="productDetails({{ $item['product_id'] }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{$item['sku']}} - {{ $item['name'] }}
                                                                    <input type="hidden"
                                                                           id="checkDuplicate_{{ $item['product_id'] }}"
                                                                           value="{{ $item['product_id'] }}"
                                                                           name="product_id[]">
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $item['available_quantity'] }}
                                                                </th>

                                                                <th class="text-center">
                                                                    <input type="number" name="unit_quantity[]"
                                                                           value="{{ $item['quantity'] }}" min="0"
                                                                           id="unit_quantity_{{ $item['product_id'] }}"
                                                                           class="form-control unit-quantity" style="width:80px;"
                                                                           onKeyup="changeValue({{ $item['product_id'] }}, 'quantity', this)"
                                                                           oninput="changeValue({{ $item['product_id'] }}, 'quantity', this)"
                                                                           onchange="changeValue({{ $item['product_id'] }}, 'quantity', this)">

                                                                </th>
                                                                <th style="text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                       style="opacity:0.5; filter:alpha(opacity=50); cursor:pointer;"
                                                                       onclick="removeRow({{ $item['product_id'] }})"></i>
                                                                </th>
                                                                <input type="hidden" class="error_count" value="0">
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="3" class="text-right"> <strong>Total
                                                                Quantity : </strong></th>

                                                        <th>&nbsp;&nbsp;&nbsp;
                                                            <strong id="total_transfer_qty"> {{ $invoiceAmounts['quantity'] ?? 0  }}</strong>
                                                            <input type="hidden" name="total_transfer_quantity"
                                                                   id="transfer_total_qty">
                                                        </th>
                                                        <th class="text-center">
                                                            <input type="hidden" id="cart_quantity"
                                                                   name="cart_quantity">
                                                        </th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <input type="hidden" name="total_items" value="" id="total_items"
                                       required="required" data-bv-field="total_items">
                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="note">Note</label>
                                                <div>
                                                    <textarea name="note" class="form-control" id="note" dir="ltr"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id="submitBtn"
                                               class="btn btn-primary add-transfer" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.transfer-add-cash-destroy') }}" class="btn btn-danger"
                                           id="reset" tabindex="-1">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal');

@endsection
@push('scripts')
    <script>
        const searchProductUrl = "{{ route('admin.product.search_product') }}";
        const updateSearchProductUrl = "{{ route('admin.update-search-product-details-new') }}";
        const updateSalePrice = "{{ route('admin.update-sale-price') }}";
        const removeProductUrl = "{{ route('admin.transfer-remove-product-from-cart') }}";

        $("#add_item").autocomplete({
            minLength: 2,
            autoFocus: true,
            source: function (request, response) {
                $.ajax({
                    type: "GET",
                    url: searchProductUrl, // your search route
                    data: {term: request.term},
                    dataType: "json",
                    success: response
                });
            },

            select: function (event, ui) {
                const product_id = ui.item.data;
                const isReseller = 0;
                $("#add_item").val('');

                if ($(`#unit_quantity_${product_id}`).length) {
                    alert("This product is already in the cart");
                    $(this).val('');
                    return;
                }

                const customerId = $('#customer_id').val();
                const warehouse_id = $('#warehouse_id').val();
                const to_warehouse_id = $('#to_warehouse_id').val();
                const transfer_status = $('#transfer_status').val();
                const reference_no = $('#reference_no').val();
                const web_id = parseInt($('#web_id').val());
                const saleType = 'transfer';
                const input = $('#add_customer');

                if(warehouse_id === to_warehouse_id) {
                    alert("Your warehouse id is same");
                    return;
                }

                if(warehouse_id == null || warehouse_id === '' || to_warehouse_id == null || to_warehouse_id === '') {
                    alert("Please select warehouse_id");
                    return;
                } else {
                    if (warehouse_id == 1 && saleType !== 'transfer') {
                        console.log('web_id', web_id);
                        if(isNaN(web_id)) {
                            alert("Please select web");
                            return;
                        }
                    }
                }

                $.ajax({
                    type: "GET",
                    url: updateSearchProductUrl, // product details route
                    data: {
                        id: product_id,
                        customerId,
                        warehouse_id,
                        to_warehouse_id,
                        transfer_status,
                        web_id,
                        isReseller,
                        sale_quantity: 1,
                        saleType,
                        reference_no
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.quantity <= 0) {
                            alert("Product out of stock!");
                            return;
                        }

                        if (response.product.wholesale_price == 0 && isReseller != null) {
                            alert("Please Wholesale price add this product");
                            return;
                        }

                        const {
                            order_id,
                            product_id,
                            sku,
                            name,
                            cost_price,
                            last_cost_price,
                            unit_price,
                            sale_price,
                            quantity: max_quantity,
                            warehouse_id,
                            available_quantity
                        } = response.product;

                        const product = {
                            order_id,
                            product_id,
                            sku,
                            name,
                            cost_price,
                            last_cost_price,
                            unit_price,
                            sale_price,
                            quantity: 1,
                            available_quantity,
                            max_quantity,
                            warehouse_id,
                            sub_total: sale_price,
                            wholesale_price: sale_price,
                        };
                        addProductRow(product);
                        console.log(response.invoice_amount);
                        updateSalesTotalAmountQuantity(response.invoice_amount);
                        $('#warehouse_id').prop('disabled', true);
                        $('#to_warehouse_id').prop('disabled', true);
                        $('#web_id').prop('disabled', true);
                        input.prop('readonly', true);
                        $('#shipping_charge').val(0);
                        $('#order_discount').val(0);
                        $('#paid').val(0);
                    }
                });

                return false;
            },
            focus: function (event, ui) {
                event.preventDefault();
            }
        });

        let debounceTimer;

        function changeValue (productId, changedField, el) {
            let currentRow = $(el).closest('tr');
            $('#product-table tr')
                .not(currentRow)
                .find('.unit-quantity')
                .prop('disabled', true);
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                validateAndUpdate(productId, changedField, el);

            }, 1000);
        }
        let lastInvalid = false;
        let lastQuantityInvalid = false;

        function validateAndUpdate(productId, changedField, el) {
            let currentRow = $(el).closest('tr');
            let quantityPriceField = $("#unit_quantity_" + productId);
            let oldQty = 0;
            let customerPrice = 0;
            let salePrice = 0;
            let quantity = parseInt(quantityPriceField.val());

            const errorLog = [];

            if (changedField === "quantity") {
                if (Number.isNaN(quantity) || quantity === 0) {
                    quantityPriceField.css("border", "2px solid red");
                    errorLog.push("Quantity cannot be less than 1");
                }
            }

            $.ajax({
                type: "GET",
                url: updateSalePrice,
                data: {
                    orderId: null,
                    productId,
                    salePrice,
                    customerPrice,
                    quantity,
                    oldQty,
                    type: 'transfer'
                },
                dataType: 'json',
                success: function (response) {
                    updateSalesTotalAmountQuantity(response.invoice_amount);
                    $("#subTotal_" + productId).html(response.invoice_amount.sub_total);
                    $("#quantity_" + productId).html(response.invoice_amount.quantity);
                    $("#due").val(response.invoice_amount.due);
                    $('#shipping_charge').val(0);
                    $('#order_discount').val(0);
                    $('#paid').val(0);
                    if (!Number.isNaN(salePrice) && salePrice > 0) {
                        salePriceField.css("border", "");
                        $("#update-sale").prop("disabled", false);
                    }
                    if (!Number.isNaN(quantity) && quantity > 0) {
                        quantityPriceField.css("border", "");
                        $("#update-sale").prop("disabled", false);
                    }

                    $('#product-table tr')
                        .find('.unit-quantity')
                        .prop('disabled', false);
                    currentRow.find('.error_count').val(0);
                },

                error: function (xhr) {
                    if (xhr.status === 422) {
                        currentRow.find('.error_count').val(1);
                        let errors = xhr.responseJSON.errors;
                        if (errors.quantity) {
                            quantityPriceField.css("border", "2px solid red");
                        }
                    }
                }
            });
        }

        function updateSalesTotalAmountQuantity(invoiceAmounts) {
            $("#total_transfer_qty").html(invoiceAmounts.total_quantity);
        }

        function addProductRow(product) {
            $('.ui-sortable').prepend(renderProductRow(product));
        }

        function renderProductRow(product) {
            let rowCount = $('#product-table tr').length;

            return `
            <tr id="rowId_${product.product_id}">
                <th class="text-center">${rowCount + 1}</th>
                <th onClick="productDetails(${product.product_id})" data-toggle="modal" data-target="#modalDetails">
                    ${product.sku} - ${product.name}
                    <input type="hidden" name="checkDuplicate" id="checkDuplicate_${product.product_id}" value="${product.product_id}">
                </th>
                <th class="text-center">${product.available_quantity}</th>
                <th class="text-right">
                    <input type="number" name="unit_quantity" class="form-control unit-quantity" style="width: 80px"
                    id="unit_quantity_${product.product_id}" value="${product.quantity}" min="1"
                    onKeyup="changeValue(${product.product_id},${product.quantity}, this)"
                    oninput="changeValue(${product.product_id},${product.quantity}, this)"
                    onChange="changeValue(${product.product_id},${product.quantity}, this)"
                    max="${product.available_quantity}">
                    <input type="hidden" class="error_count" value="0">
                </th>
                <th style="width: 30px; text-align: center;">
                    <i class="fa fa-trash-o text-danger" style="cursor:pointer;" onclick="removeRow(${product.product_id})"></i>
                </th>
            </tr>`;
        }

        function removeRow(productId) {
            if (!confirm("Are you sure you want to remove this product?")) return;
            $.ajax({
                type: "GET",
                url: removeProductUrl,
                data: {
                    productId: productId,
                    type: 'transfer'
                },
                success: function (response) {
                    $(`#rowId_${productId}`).remove();
                    $("#total_transfer_qty").html(response.invoice_amount.total_quantity);
                    $("#total_transfer_quantity").val(response.invoice_amount.total_quantity);
                },
                error: function (xhr, status, error) {
                    console.error("Error removing product:", error);
                    alert("An error occurred while removing the product.");
                }
            });
        }

        function checkValue() {
            let totalRow = $('#product-table tr').length;
            if (totalRow === 0) {
                alert('Select Minimum One Product in the cart');
                return false;
            }
        }

        $('#submitBtn').click(function () {

            let totalError = 0;

            $('.error_count').each(function () {
                totalError += parseInt($(this).val()) || 0;
            });

            if (totalError > 0) {
                alert('Please fix errors before submitting.');
                return false;
            }

        });

        $(document).on('keydown', 'form', function(e) {
            if (e.keyCode === 13) {
                e.preventDefault();
                return false;
            }
        });
    </script>
@endpush

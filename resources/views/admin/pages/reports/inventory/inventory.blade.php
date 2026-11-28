@extends('admin.layouts.master')
@section('title')
    Inventory Report
@endsection
@push('styles')
    <style>
        .inventory-table-scroll {
            max-height: 75vh;
            overflow-y: auto;
            overflow-x: auto;
        }
        #examplee {
            border-collapse: separate;
            border-spacing: 0;
        }
        #examplee thead th {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 15;
            background-color: #428BCA !important;
            color: #ffffff !important;
            border-top: 1px solid #357EBD !important;
            border-bottom: 2px solid #357EBD !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.12);
        }
        #examplee tfoot th,
        #examplee tfoot td {
            position: -webkit-sticky;
            position: sticky;
            bottom: 0;
            z-index: 15;
            background-color: #f5f5f5 !important;
            color: #333333 !important;
            border-top: 2px solid #cccccc !important;
            border-bottom: 1px solid #dddddd !important;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.08);
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Inventory Report</a></li>
                <li class="active">Inventory Summmery </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box inventory-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Inventory Report
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.inventory.all_inventory_excel', ['product_id' => request()->product_id, 'warehoue_id' => request()->warehoue_id, 'sub_warehouse_id' => request()->sub_warehouse_id,  'brand_id' => request()->brand_id, 'category_id' => request()->category_id, 'group_by' => request()->group_by, 'quantity_sort' => request()->quantity_sort]) }}"
                            class="tip" title="" data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.inventory.all_inventory_pdf', ['product_id' => request()->product_id, 'warehoue_id' => request()->warehoue_id, 'sub_warehouse_id' => request()->sub_warehouse_id,  'brand_id' => request()->brand_id, 'category_id' => request()->category_id, 'group_by' => request()->group_by, 'quantity_sort' => request()->quantity_sort]) }}"
                            class="tip" title="" data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please customize the report below</p>

                    <div id="form" class="mb-3" style="display: {{ (request()->search == 1 || request()->category_id || request()->quantity_sort) ? 'block' : 'none' }};">

                        <form action="{{ route('admin.inventory.index') }}" method="get" enctype="multipart/form-data">
                            <input type="hidden" name="search" value="1">
                            <div class="row">
                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form">
                                        <label for="add_item">Product</label>
                                        <input type="text" class="form-control" name="add_item"
                                            value="{{ request('add_item') }}" id="add_item"
                                            placeholder="Enter Product Name or SKU for Search" autocomplete="on">
                                        <input type="hidden" id="product_id" name="product_id"
                                            value="{{ request()->product_id }}">

                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form">
                                        <label class="form-label" for="category_id">Category</label>
                                        <select name="category_id" id="category_id" class="form-control select">
                                            <option value="">All Categories</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ request()->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                                @foreach ($category->subcategories as $subcategory)
                                                    <option value="{{ $subcategory->id }}"
                                                        {{ request()->category_id == $subcategory->id ? 'selected' : '' }}>
                                                        &nbsp;&nbsp;— {{ $subcategory->name }}
                                                    </option>
                                                    @foreach ($subcategory->subcategories as $subsubcategory)
                                                        <option value="{{ $subsubcategory->id }}"
                                                            {{ request()->category_id == $subsubcategory->id ? 'selected' : '' }}>
                                                            &nbsp;&nbsp;&nbsp;&nbsp;—— {{ $subsubcategory->name }}
                                                        </option>
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form">
                                        <label class="form-label" for="brand">Brand</label>
                                        <select class="form-control select" name="brand_id" id="brand">
                                            <option value=""> -----Select Brand----- </option>
                                            @forelse ($brands as $brand)
                                                <option value="{{ $brand->id }}"
                                                    {{ request()->brand_id == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->brand_name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form">
                                        <label data-error="wrong" data-success="right" for="warehoue_id">Warehouse </label>
                                        <select name="warehoue_id" id="warehoue_id" class="form-control" onchange="toggleDependentDropdown(this)">
                                            <option value="">Select Warehouse</option>
                                            @forelse ($warehouse as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ request()->warehoue_id == $item->id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4" id="dependent_dropdown_container" style="display: {{ request()->warehoue_id == 1 ? 'block' : 'none' }};">
                                    <div class="mb-2 md-form">
                                        <label for="sub_warehouse_id">Sub-Warehouse</label>
                                        <select name="sub_warehouse_id" id="sub_warehouse_id" class="form-control">
                                            <option value="">Select Sub-Warehouse</option>
                                            <option value="1" {{ request()->sub_warehouse_id == '1' ? 'selected' : '' }}>Savers Hall</option>
                                            <option value="2" {{ request()->sub_warehouse_id == '2' ? 'selected' : '' }}>Eurasia Supplies</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form">
                                        <label for="group_by">View Mode</label>
                                        <select name="group_by" id="group_by" class="form-control">
                                            <option value="0" {{ request()->group_by == '0' ? 'selected' : '' }}>Warehouse-wise</option>
                                            <option value="1" {{ request()->group_by == '1' ? 'selected' : '' }}>Group by Product</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form">
                                        <label class="form-label" for="quantity_sort">Quantity Sort</label>
                                        <select name="quantity_sort" id="quantity_sort" class="form-control">
                                            <option value="">Default</option>
                                            <option value="asc" {{ request()->quantity_sort == 'asc' ? 'selected' : '' }}>Low to High (ASC)</option>
                                            <option value="desc" {{ request()->quantity_sort == 'desc' ? 'selected' : '' }}>High to Low (DESC)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4">
                                    <div class="mb-2 md-form" style="margin-top: 30px">
                                        <button type="submit" class="btn btn-primary btn-sm mb-2" tooltip="Search"><i
                                                class="fa fa-filter"></i> Search</button>
                                        <a href="{{ route('admin.inventory.index') }}"
                                            class="btn btn-danger btn-sm mb-2" style="margin-left: 5px;"
                                            tooltip="Clear"><i class="fa fa-refresh"></i> Clear</a>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="clearfix " style="margin-bottom: 20px"></div>

                    <div class="table-responsive">

                            <table id="examplee"
                                class="table table-striped table-bordered table-condensed table-hover reports-table">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Product SKU</th>
                                        <th>Product Name</th>
                                        <th>Brand</th>
                                        <th>Color</th>
                                        <th>Size</th>
                                        @if (!request()->group_by)
                                        <th>Warehouse</th>
                                        @endif
                                        <th>Wholesale Price</th>
                                        <th>Average Sale Price</th>
                                        <th>Last Sale Price</th>
                                        <th>Sale Price</th>
                                        <th>Cost Price</th>
                                        <th>Last Purchase</th>
                                        <th class="text-center" style="white-space: nowrap;">
                                            <a href="{{ request()->fullUrlWithQuery(['quantity_sort' => request('quantity_sort') == 'desc' ? 'asc' : 'desc', 'search' => 1]) }}"
                                                title="Sort by Quantity" style="color: inherit; text-decoration: none; display: inline-block;">
                                                Quantity
                                                @if (request('quantity_sort') == 'asc')
                                                    <i class="fa fa-sort-amount-asc text-primary"></i>
                                                @elseif (request('quantity_sort') == 'desc')
                                                    <i class="fa fa-sort-amount-desc text-primary"></i>
                                                @else
                                                    <i class="fa fa-sort text-muted" style="opacity: 0.5;"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                            @php
                                $total_quantity = 0;
                                $total_price = 0;
                            @endphp
                            <tbody>
                                @foreach ($products as $item)
                                    @php
                                        if (request()->group_by) {
                                            $display_price = $item->wholesale_price;
                                        } else {
                                            $display_price = $item->price;
                                            if (request()->sub_warehouse_id == 1) {
                                                if (!empty($item->offer_start_date) && !empty($item->offer_end_date) && date('Y-m-d') >= date('Y-m-d', strtotime($item->offer_start_date)) && date('Y-m-d') <= date('Y-m-d', strtotime($item->offer_end_date))) {
                                                    $display_price = $item->offer_price;
                                                }
                                            } elseif (request()->sub_warehouse_id == 2) {
                                                $display_price = $item->price_2;
                                                if (!empty($item->offer_start_date_2) && !empty($item->offer_end_date_2) && date('Y-m-d') >= date('Y-m-d', strtotime($item->offer_start_date_2)) && date('Y-m-d') <= date('Y-m-d', strtotime($item->offer_end_date_2))) {
                                                    $display_price = $item->offer_price_2;
                                                }
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->sku }}</td>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails" class="tip" data-original-title="" style="cursor: pointer">{{ $item->name }}</td>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails" class="tip" data-original-title="" style="cursor: pointer">{{ $item->brand_name }}</td>
                                        <td class="text-center">
                                            {{ ucfirst($item->color_name) }}
                                        </td>
                                        <td class="text-center">
                                            {{ ucfirst($item->size_name) }}
                                        </td>
                                        @if (!request()->group_by)
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails" class="tip" data-original-title="" style="cursor: pointer">{{ ucfirst($item->warehouse_name) }}</td>
                                        @endif
                                        <td class="text-right">{{ $item->wholesale_price ?? 0 }}</td>
                                        <td class="text-right">{{ $item->avg_sale_price !== null ? number_format((float) $item->avg_sale_price, 2, '.', '') : 'N/A' }}</td>
                                        <td class="text-right">{{ $item->last_sale_price ?? 'N/A' }}</td>
                                        <td class="text-right">{{ $display_price }}</td>
                                        <td class="text-right">{{ $item->cost_price }}</td>
                                        <td class="text-right">{{ $item->last_purchase_cost ?? 'N/A' }}</td>
                                        <td class="text-right">{{ $item->quantity }}</td>
                                        <td class="text-right">
                                            {{ number_format($item->cost_price * $item->quantity, 2) }}</td>
                                    </tr>

                                    @php
                                        $total_quantity += $item->quantity;
                                        $total_price += $item->quantity * $item->cost_price;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot>

                                <tr>
                                    <th colspan="{{ request()->group_by ? 12 : 13 }}" class="text-right">Total:</th>
                                    <th class="text-right">{{ $total_quantity }}</th>
                                    <th class="text-right">{{ number_format($total_price, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="table-responsive" style="margin-top: 15px;">
                        <table class="table mt-3 table-striped table-bordered table-condensed table-hover reports-table">

                            @php
                                if (isset($inventorySummary)) {
                                    $t_quantity = $inventorySummary['total_quantity'] ?? 0;
                                    $t_cost = $inventorySummary['total_cost'] ?? 0;
                                    $t_sale = $inventorySummary['total_sale'] ?? 0;
                                } else {
                                    $t_quantity = 0;
                                    $t_sale = 0;
                                    $t_cost = 0;
                                    foreach ($all_products as $product) {
                                        if (request()->group_by) {
                                            $display_price_all = 0;
                                        } else {
                                            $display_price_all = $product->price;
                                            if (request()->sub_warehouse_id == 1) {
                                                if (!empty($product->offer_start_date) && !empty($product->offer_end_date) && date('Y-m-d') >= date('Y-m-d', strtotime($product->offer_start_date)) && date('Y-m-d') <= date('Y-m-d', strtotime($product->offer_end_date))) {
                                                    $display_price_all = $product->offer_price;
                                                }
                                            } elseif (request()->sub_warehouse_id == 2) {
                                                $display_price_all = $product->price_2;
                                                if (!empty($product->offer_start_date_2) && !empty($product->offer_end_date_2) && date('Y-m-d') >= date('Y-m-d', strtotime($product->offer_start_date_2)) && date('Y-m-d') <= date('Y-m-d', strtotime($product->offer_end_date_2))) {
                                                    $display_price_all = $product->offer_price_2;
                                                }
                                            }
                                        }

                                        $t_quantity += $product->quantity;
                                        $t_sale += $product->quantity * $display_price_all;
                                        $t_cost += $product->quantity * $product->cost_price;
                                    }
                                }
                            @endphp
                            <thead>
                                <tr>
                                    <th>Total Quantity </th>
                                    <th>Total Cost </th>
                                    <th>Total Sale </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td>{{ number_format($t_quantity) }} </td>
                                    <td>{{ number_format($t_cost, 2) }} </td>
                                    <td>{{ number_format($t_sale, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $products->links() }}</div>
                    </div>
                    {{-- <div class="text-end">{{ $products->links() }}</div> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                // $('#form').hide();
                $('.toggle_down').click(function() {
                    $("#form").slideDown();
                    return false;
                });
                $('.toggle_up').click(function() {
                    $("#form").slideUp();
                    return false;
                });
            });

            $("#add_item").autocomplete({

                minLength: 2,
                source: function(request, response) {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_product_for_purchase') }}',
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
                open: function(event) {},
                close: function() {},
                focus: function(event, ui) {

                },
                select: function(event, ui) {
                    var product_id = ui.item.data;
                    $("#product_id").val(product_id);

                }
            });
            $('#image').click(function() {
                html2canvas($('.inventory-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'inventory-report.jpg';
                        a.click();
                    }
                });
            });
            $(document).ready(function() {
                $('#example').DataTable({
                    responsive: true
                });
            });

            function productDetails(productId) {
                $.ajax({
                        url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                        type: 'GET',
                        data: {
                            id: productId
                        },

                    })

                    .done(function(data) {

                        $("#details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function toggleDependentDropdown(selectElement) {
                var container = document.getElementById('dependent_dropdown_container');
                if (selectElement.value == '1') {
                    container.style.display = 'block';
                } else {
                    container.style.display = 'none';
                    var subWarehouse = document.getElementById('sub_warehouse_id');
                    if (subWarehouse) {
                        subWarehouse.value = '';
                    }
                }
            }
        </script>
    @endpush
@endsection

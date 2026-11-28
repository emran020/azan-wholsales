@extends('admin.layouts.master')
@section('title')
    Combo Product List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">Combo Products List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('combo-products-create')
                                <li>
                                    <a href="{{ route('admin.combo-products.create') }}">
                                        <i class="fa fa-plus"></i> Add Combo Products </a>
                                </li>
                            @endcan
                            <li>
                                <a href="{{ route('admin.product.product_excel_by_combo') }}" target="_blank">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="">
                        <form id="filter-form" action="{{ route('admin.combo-products.index') }}" method="GET">

                            <table class="table">
                                <tr>
                                    <th style="width: 255px">
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th></th>
                                    {{-- <th style="width: 300px">
                                        <input type="text" name="keyword"  onkeyup="getProductsByFilter()" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on" value="{{ request()->keyword }}">
                                    </th> --}}
                                    <th style="width: 300px">
                                        <input type="text" name="keyword" value="" onclick="set_null();"
                                            id="keyword" class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on">
                                    </th>
                                </tr>
                            </table>

                        </form>
                        <table id="example" class="table table-bordered table-hover table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Image</th>
                                    <th>Sku</th>
                                    <th>Name</th>
                                    <th>Brand</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Status<small>(Eurasia)</small></th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    @php
                                        $comboImage = $product->resolveFeatureImage();
                                    @endphp
                                    <tr>
                                        <td class="text-center" onClick="comboProductDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{-- @php
                                                $i = $products->perPage() * ($products->currentPage() - 1);
                                            @endphp --}}
                                            {{-- {{ $i }} --}}
                                            {{-- {{ $loop->iteration + $i }} --}}
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center">
                                            <div class="text-center">
                                                @if ($comboImage)
                                                    <a href="{{ $comboImage['url'] }}"
                                                        data-toggle="lightbox">
                                                        <img src="{{ $comboImage['url'] }}"
                                                            alt="" style="width:30px; height:30px;">
                                                        {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center" onClick="comboProductDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $product->sku }} </td>
                                        <td class="" onClick="comboProductDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $product->name }}</td>
                                        <td class="text-center" onClick="comboProductDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $product->brand ? $product->brand->brand_name : '' }}</td>
                                        <td class="" onClick="comboProductDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @foreach ($product->categories as $item)
                                                @if ($loop->index == 2)
                                                    @break
                                                @endif
                                                <span class="label label-info">{{ $item->name }}</span><br>
                                            @endforeach
                                        </td>
                                        <td class="text-center" onClick="comboProductDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $group_product_id = \App\Models\GroupProduct::where(
                                                    'group_product_id',
                                                    $product->id,
                                                )
                                                    ->pluck('product_id')
                                                    ->toArray();
                                                $data['min_price'] = \App\Models\ProductPrice::whereIn(
                                                    'product_id',
                                                    $group_product_id,
                                                )->min('price');
                                                $data['max_price'] = \App\Models\ProductPrice::whereIn(
                                                    'product_id',
                                                    $group_product_id,
                                                )->max('price');

                                            @endphp
                                            <strong> {{ $data['min_price'] }} </strong> -
                                            <strong>{{ $data['max_price'] }}</strong>
                                        </td>

                                        <td class="text-center">
                                            @if ($product->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($product->status_2 == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="text-left btn-group">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.combo-products.show', $product->id) }}"><i
                                                                    class="fa fa-file-text"></i>Product Details
                                                            </a>
                                                        </li>
                                                        @can('combo-products-edit')
                                                        <li>
                                                            <a href="{{ route('admin.combo-products.edit', $product->id) }}"
                                                                class="tip" data-original-title="Edit Product"><i
                                                                    class="fa fa-edit"></i>Edit Product
                                                            </a>
                                                        </li>
                                                        @endcan
                                                        <li>
                                                            @if ($product->status == 0)
                                                                <a
                                                                    href="{{ route('admin.product.publishcombo', $product->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> Publish
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.product.unpublishcombo', $product->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            @if ($product->status_2 == 0)
                                                                <a
                                                                    href="{{ route('admin.product.publishcombo.eurasia', $product->id) }}">
                                                                    <i class="fa fa-toggle-off"></i>
                                                                    Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.product.unpublishcombo.eurasia', $product->id) }}">
                                                                    <i class="fa fa-toggle-on"></i>
                                                                    UnPublish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        @can('combo-products-delete')
                                                            <li>
                                                                <a class="" href="#"
                                                                    onclick="
                                                                    var result = confirm('Are you sure you want to delete this record?');
                                                                    if(result){
                                                                    event.preventDefault();
                                                                    document.getElementById('delete-form-{{ $product->id }}').submit();
                                                                    }">
                                                                    <i class="fa fa-trash-o"></i>Delete Product
                                                                </a>
                                                                <form method="POST" id="delete-form-{{ $product->id }}"
                                                                    action="{{ route('admin.group-products.destroy', [$product->id]) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                </form>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $products->links() }}</div>
                        </div>
                    </div>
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
                    <h4 class="modal-title" id="myModalLabel">Group Product Details</h4>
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
@endsection
@push('scripts')
    <script>
        function comboProductDetails(gProductId) {
            console.log(gProductId);
            $.ajax({
                    url: '{{ URL::route('admin.combo.modal') }}',
                    type: 'GET',
                    data: {
                        id: gProductId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        };

        $("#keyword").autocomplete({

            minLength: 2,
            source: function(request, response) {

                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_combo_product') }}',
                    data: {
                        term: request.term
                    },
                    success: response,
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            },

            // response: function(event, ui){
            // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
            // },
            //minLength: 2,
            autoFocus: true,
            open: function(event) {},
            close: function() {},
            focus: function(event, ui) {

            },
            open: function() {
                //
            },
            select: function(event, ui) {
                var keyword = ui.item.value;
                $('#keyword').val(keyword);
                $('#filter-form').submit();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.products.index') }}',
                    data: {
                        keyword: keyword
                    },
                    success: function(response) {
                        $('#tbody').html(response.html);

                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function getProductsByFilter() {
            $('#filter-form').submit();
        }

        // function set_null() {
        document.getElementById("add_item").value = "";
        // }

        $(document).ready(function() {
            // var table = $('#example').DataTable({
            //     responsive: true
            // });


        });
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush

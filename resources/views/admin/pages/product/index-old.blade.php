@extends('admin.layouts.master')
@section('title')
    Product List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">List Products</li>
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
                            <li>
                                <a href="{{ route('admin.products.create') }}">
                                    <i class="fa fa-plus"></i>Add Products </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="{{ route('admin.product.create_csv') }}">
                                    <i class="fa fa-plus"></i>Add Products by CSV </a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.products.index') }}">
                                    <i class="fa fa-building-o">
                                    </i> All Warehouses
                                </a>
                            </li>
                            <li class="divider">
                            </li>
                            @foreach ($warehouses as $item)
                                <li>
                                    <a href="{{ route('admin.product.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building">
                                        </i>{{ ucfirst($item->name) }}
                                    </a>
                                </li>
                            @endforeach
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
                        <table id="example" class="table table-bordered table-hover table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Image</th>
                                    <th>Sku</th>
                                    <th>Name</th>
                                    <th>Brand</th>
                                    <th>Category</th>
                                    <th>Cost</th>
                                    <th style="min-width:150px;">Quantity</th>
                                    <th>Total Qty</th>
                                    <th>Status</th>
                                    <th>Status<small>(Eurasia)</small></th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @if ($product->productImages->isNotEmpty())
                                                    <a href="{{ $product->resolveFeatureImage()['url'] ?? '' }}"
                                                        data-toggle="lightbox">
                                                        <img src="{{ $product->resolveFeatureImage()['url'] ?? '' }}"
                                                            alt="" style="width:30px; height:30px;">
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                                            data-target="#modalDetails"> {{ $product->sku }} </td>
                                        <td class="" onClick="productDetails({{ $product->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $product->name }}</td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $product->brand ? $product->brand->brand_name : '' }}</td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @forelse ($product->categories as $item)
                                                @if ($loop->index == 2)
                                                @break
                                            @endif
                                            <span class="label label-info">{{ $item->name }}</span><br>
                                        @empty
                                        @endforelse

                                    </td>
                                    <td class="" onClick="productDetails({{ $product->id }})"
                                        data-toggle="modal" data-target="#modalDetails">{{ $product->cost_price }}</td>

                                    <td class="" onClick="productDetails({{ $product->id }})"
                                        data-toggle="modal" data-target="#modalDetails">
                                        @php
                                            $total_qty = 0;
                                        @endphp
                                        @forelse ($product->productPrices as $item)
                                            @if ($item->warehouse)
                                                <span>{{ ucfirst($item->warehouse->name) }}
                                                </span>: <b>{{ $item->quantity }}
                                                </b><br>
                                            @endif

                                            @php
                                                $total_qty += $item->quantity;
                                            @endphp
                                        @empty
                                            <span>Data Not Found!</span>
                                        @endforelse
                                    </td>
                                    <td class="text-center" onClick="productDetails({{ $product->id }})"
                                        data-toggle="modal" data-target="#modalDetails"><b>{{ $total_qty }}</b>
                                    </td>
                                    <td>
                                        @if ($product->status == 1)
                                            <span class="label label-info">Published</span>
                                        @else
                                            <span class="label label-warning">Unpublish</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->status_2 == 1)
                                            <span class="label label-info">Published</span>
                                        @else
                                            <span class="label label-warning">Unpublish</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <div class="btn-group text-left">
                                                <button type="button"
                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span
                                                        class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">

                                                    <li>
                                                        <a
                                                            href="{{ route('admin.product.all_details', $product->id) }}">
                                                            <i class="fa fa-file-text"></i> Product All Details
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('admin.sales.sales_search', $product->id) }}">
                                                            <i class="fa fa-heart"></i> Sale Details
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.products.edit', $product->id) }}">
                                                            <i class="fa fa-edit"></i> Edit Product
                                                        </a>
                                                    </li>
                                                    <li>
                                                        @if ($product->status == 0)
                                                            @if ($product->cost_price == 0)
                                                                <a onclick="aleartCostPrice()">
                                                                    <i class="fa fa-toggle-on"></i> Publish
                                                                </a>
                                                            @else
                                                                <a href="#"
                                                                    onclick="event.preventDefault(); document.getElementById('publish-form-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-toggle-on"></i> Publish
                                                                </a>
                                                                <form method="POST" id="publish-form-{{ $product->id }}"
                                                                    action="{{ route('admin.product.publish', $product->id) }}">
                                                                    {{ csrf_field() }}
                                                                </form>
                                                            @endif
                                                        @else
                                                            <a  href="#"
                                                                onclick="event.preventDefault(); document.getElementById('unpublish-form-{{ $product->id }}').submit();">
                                                                <i class="fa fa-toggle-off"></i> UnPublish
                                                            </a>
                                                            <form method="POST" id="unpublish-form-{{ $product->id }}"
                                                                action="{{ route('admin.product.unpublish', $product->id) }}">
                                                                {{ csrf_field() }}
                                                            </form>
                                                        @endif
                                                    </li>
                                                    <li>
                                                        @if ($product->status_2 == 0)
                                                            @if ($product->cost_price == 0)
                                                                <a onclick="aleartCostPrice()">
                                                                    <i class="fa fa-toggle-on"></i> Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a href="{{ route('admin.product.publish.eurasia', $product->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        @else
                                                            <a  href="{{ route('admin.product.unpublish.eurasia', $product->id) }}">
                                                                <i class="fa fa-toggle-off"></i> UnPublish<small>(Eurasia)</small>
                                                            </a>
                                                        @endif
                                                    </li>
                                                    <li>
                                                        <a class="" href="#"
                                                            onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $product->id }}').submit();}">
                                                            <i class="fa fa-trash-o"></i> Delete Product
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $product->id }}"
                                                            action="{{ route('admin.products.destroy', [$product->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="_method" value="DELETE">
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
@endsection
@push('scripts')
<script>
    function productDetails(productId) {
        // console.log(productId);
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


    function getProductsByFilter() {
        setTimeout(() => {
            $('#filter-form').submit();
        }, 2000);
    }

    function set_null() {
        document.getElementById("add_item").value = "";
    }

    function aleartCostPrice() {
        alert("Please Update Cost Price");
    }

    $(document).ready(function() {
        var table = $('#example').DataTable({
            responsive: true
        });


    });
</script>
@endpush

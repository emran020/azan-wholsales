@extends('admin.layouts.master')
@section('title')
    Stock Notified Products
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Product</a></li>
                <li class="active">Stock Notified Products</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Stock Notified Products
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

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

                    <form id="filter-form" action="{{ route('admin.product.stock_notify') }}" method="GET">

                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Notified
                                            From</label>
                                        <select name="web_id" onchange="getProductsByFilter()" id="warehouse_id"
                                            class="form-control">
                                            <option value="">All</option>
                                            <option value="1" {{ request()->web_id == 1 ? 'selected' : '' }}>
                                                saverspharma.com
                                            </option>
                                            <option value="2" {{ request()->web_id == 2 ? 'selected' : '' }}>
                                                eurasiasupplies.com
                                            </option>
                                            {{-- @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                </th>


                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="form-control validate"
                                            value="{{ request()->start_date ? request()->start_date : '' }}"
                                            onchange="getProductsByFilter()">
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" onchange="getProductsByFilter()"
                                            id="end_date" class="form-control"
                                            value="{{ request()->end_date ? request()->end_date : date('Y-m-d') }}">
                                    </div>
                                </th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                            onkeyup="getProductsByFilter()" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search by product SKU"
                                            autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>

                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        Sl
                                    </th>
                                    <th>Date</th>
                                    <th>Notified Products</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Notified from</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">


                                @forelse ($data as $item)
                                    @if ($item->product)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $item->date }}</td>
                                            <td onClick="productDetails({{ $item->product_id }})" data-toggle="modal"
                                                data-target="#modalDetails">
                                                <strong>{{ $item->product->sku }}</strong> - {{ $item->product->name }}
                                            </td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->phone }}</td>
                                            @if ($item->web_id)
                                                <td>{{ $item->web_id == 1 ? 'saverspharma.com' : 'eurasiasupplies.com' }}
                                                </td>
                                            @else
                                                <td><br></td>
                                            @endif

                                            <td class="">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">

                                                        <li>
                                                            <a href="">
                                                                <i class="fa fa-edit"></i>Edit Customer
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                            <tr>
                                <td colspan="12" class="text-center">No Data found !</td>
                            </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal')
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });

        function getProductsByFilter() {
            setTimeout(() => {
                $('#filter-form').submit();
            }, 2000);
        }
    </script>
@endpush

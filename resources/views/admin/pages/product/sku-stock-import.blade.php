@extends('admin.layouts.master')
@section('title')
    Import SKU Stock
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active"> Import SKU Stock</li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-file-excel-o"></i>Import SKU Stock</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    @include('admin.alert_message')
                    <form action="{{ route('admin.product.sku_stock_export') }}" class="form-horizontal"
                        enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="well well-small">
                                    <p>
                                        <span class="text-warning">The uploaded file must contain only the SKU column.</span>
                                        <br>Based on the uploaded SKUs, the system will generate and download an excel file
                                        with
                                        <span class="text-info">(SKU, Product Name, Wholesale Price, Total Stock)</span>.
                                        <br>Total Stock is calculated by adding the quantity of all warehouses.
                                    </p>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="sku_file">Upload file (only SKU column) </label>
                                        <input type="file" data-browse-label="browse" name="sku_file"
                                            class="form-control file" data-show-upload="false" data-show-preview="false"
                                            id="sku_file" required="required" />
                                        @error('sku_file')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <input type="submit" name="import" value="Generate & Download"
                                            class="btn btn-primary">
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
@endpush

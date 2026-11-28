@extends('admin.layouts.master')
@section('title')
    Add Product by CSV
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active"> Add Product by CSV</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Product by CSV</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    @include('admin.alert_message')
                    <form action="{{ route('admin.product.store_csv') }}" class="form-horizontal"
                        enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="well well-small">
                                    <a href="{{ asset('csv') }}/sample_product.csv" download="sample_product.csv"
                                        class="btn btn-primary pull-right">
                                        <i class="fa fa-download"></i> Download Sample File
                                    </a>
                                    <p>
                                        <span class="text-warning">The first line in downloaded csv file should
                                            remain as it is. Please do not change the order of
                                            columns.</span>
                                        <br>The correct column order is
                                        <span class="text-info">(Sku, Name, Product type, Cost price, Stock alert,
                                            Top selling, Group display type, Brand, Category, Product size,
                                            Product color, <br> Product unit, Manufacture country, Product created date,
                                            Product expire date, Packaging, mfr part number, Description, Short
                                            description, Specifications, <br> Warning, Meta title, Meta keyword,
                                            Meta description)
                                        </span> &amp; you must follow this.<br>
                                        Please make sure the csv file is UTF-8 encoded and not saved with byte order
                                        mark (BOM).
                                    </p>
                                    <span class="text-primary">System will check if the code belong to any product
                                        then will update that product otherwise will add new product.</span>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="csv_file">Upload file </label>
                                        <input type="file" data-browse-label="browse" name="product_file"
                                            class="form-control file" data-show-upload="false" data-show-preview="false"
                                            id="csv_file" required="required" />
                                    </div>

                                    <div class="form-group">
                                        <input type="submit" name="import" value="Import" class="btn btn-primary">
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

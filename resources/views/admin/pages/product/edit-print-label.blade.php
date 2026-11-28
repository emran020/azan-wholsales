@extends('admin.layouts.master')
@section('title')
    Print Product Label
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active"><a href="">Label</a></li>
                <li>Print Product Label</li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Print Product Label</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="{{ route('admin.product.edit-product-label', 77) }}" id="printForm" method="POST"
                          onSubmit="return checkValue()">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Top Title </label>
                                    <input type="text" value="Importer & Distributor" name="top_title" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Warehouse </label>
                                    <input type="text" value="Azan Wholesale" name="warehouse" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="">Address </label>
                                <input type="text" value="48 North Road, Dhanmondi, Dhaka" name="address" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="">SKU</label>
                                <input type="text" name="sku" id="sku" value="{{$product->sku}}" class="form-control">
                            </div>
                            <div class="col-md-1">
                                <label for="">Show Barcode</label>
                                <input type="checkbox" name="show_sku" id="show-sku" class="form-control" value="1"  placeholder="Enter Sku No">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Product Name</label>
                                <input type="text" name="name" value="{{$product->name}}" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="">MRP</label>
                                <input type="text" name="mrp" value="{{$product->productPrice->price_2}}" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="">BDS No</label>
                                <input type="text" value="" name="bds_no" id="bds_no" class="form-control">
                            </div>
                            <div class="col-md-1">
                                <label style="display: block" for="">BSTI Logo</label>
                                <input type="checkbox" name="bsti" id="bsti" class="form-control" value="1"  placeholder="Enter BDS No">
                            </div>
                            <div class="col-md-1">
                                <label style="display: block" for="">Bangla</label>
                                <input type="checkbox" name="bangla" id="bangla" class="form-control" value="1" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">MFG DATE</label>
                                <input type="date" value="{{ $product->product_created_date }}" name="mfg_date" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="">EXP DATE</label>
                                <input type="date" name="exp_date" value="{{ $product->product_exp_date }}" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2" style="margin-top: 20px;">
                                <button type="submit" class="form-control btn btn-primary">Print</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    document.getElementById('printForm').addEventListener('submit', function (e) {

        const showSku = document.getElementById('show-sku').checked;
        const sku = document.getElementById('sku').value.trim();
        const bsti = document.getElementById('bsti').checked;
        const bdsNo = document.getElementById('bds_no').value.trim();

        if (bsti && bdsNo === '') {
            e.preventDefault();

            alert('BDS No field is required.');

            document.getElementById('bds_no').focus();
        }
        if (showSku && sku === '') {
            e.preventDefault();

            alert('SKU field is required.');

            document.getElementById('sku').focus();
        }
    });
</script>
@endpush


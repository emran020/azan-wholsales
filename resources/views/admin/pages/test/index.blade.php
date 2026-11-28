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
                                <a href="">
                                    <i class="fa fa-plus"></i> Add Products </a>
                            </li>
                            <li>
                                <a href="admin/system_settings/import_categories" data-toggle="modal"
                                    data-target="#myModal">
                                    <i class="fa fa-plus"></i> Import Product
                                </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Products </a>
                            </li>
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
                    <div class="table-responsive">
                        <form action="{{ route('admin.products.index') }}" method="GET">

                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 20%">
                                        <input type="text" class="form-control keyTest" id="per_page"
                                            onKeyup="getProductsByfilter()" name="per_page" value="{{ @$per_page }}"
                                            placeholder="Per page">
                                    </th>
                                    <th style="width: 20%">
                                        <input type="text" class="form-control keyTest" id="keyword"
                                            onKeyup="getProductsByfilter()" name="keyword" value="{{ @$keyword }}"
                                            placeholder="Search by Name or SKU">
                                    </th>
                                    <th style="width: 10%">
                                        <input type="submit" class="btn btn-info btn-block" value="Search">
                                    </th>
                                    <th></th>
                                </tr>
                            </table>

                        </form>
                        <div id="tableData">
                            @include('admin.pages.test.product-list')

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
    <script type="text/javascript">
        $(function() {
            $('#tableData').on('click', '.pagination a', function(e) {
                e.preventDefault();

                var url = $(this).attr('href');
                console.log(url);
                getSingleProducts(url);
                window.history.pushState("", "", url);
            });

            function getSingleProducts(url) {
                $.ajax({
                    url: url
                }).done(function(data) {
                    $('#tableData').html(data.html);
                }).fail(function() {
                    alert('Product list could not be loaded.');
                });
            }

        });
        function getProductsByfilter() { 
           var per_page = $('#per_page').val();
           var keyword = $('#keyword').val();
           $.ajax({
                url: '{{ URL::route('test.index') }}',
                type: 'GET',
                data: {
                    per_page: per_page,
                    keyword: keyword,
                },

            }).done(function(data) {
                $('#tabledata').html(data.html);
            }).fail(function() {
                alert('Product list could not be loaded.');
            });
         }
    </script>
@endpush


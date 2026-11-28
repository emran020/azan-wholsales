@extends('admin.layouts.master')
@section('title')
    Expense Category List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">System Settings</a></li>
                <li class="active">List Expense Category</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Expense Category
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#addExpCateModalForm">
                                    <i class="fa fa-plus"></i> Add Expense Category </a>
                            </li>
                            <li>
                                <a href="admin/system_settings/import_categories" data-toggle="modal"
                                    data-target="#myModal">
                                    <i class="fa fa-plus"></i> Import Expense Categories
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
                                    Expense Categories </a>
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
                        excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Category Code</th>
                                    <th>Category Name</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($expensecat as $expensecategory)
                                    <tr>
                                        <div class="odd">
                                            <td class="">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="">{{ $expensecategory->code }}</td>
                                            <td class="">{{ $expensecategory->name }}</td>
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="http://localhost/azanholesale/admin/products/print_barcodes/?category=110"
                                                        title="" class="tip"
                                                        data-original-title="Print Barcodes"><i class="fa fa-print"></i></a>
                                                    <a href=""
                                                        onclick="editexpCatModal({{ $expensecategory->id }})"
                                                        data-toggle="modal" data-target="#editExpCateModalForm"
                                                        class="tip" data-original-title="Edit Expense Category"><i
                                                            class="fa fa-edit"></i></a>

                                                    <a class="" href="#"
                                                        onclick="
                                                    var result = confirm('Are you sure you want to delete this record?');

                                                    if(result){
                                                    event.preventDefault();
                                                    document.getElementById('delete-form-{{ $expensecategory->id }}').submit();
                                                    }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>

                                                    <form method="POST" id="delete-form-{{ $expensecategory->id }}"
                                                        action="{{ route('admin.expense_categories.destroy', [$expensecategory->id]) }}">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="_method" value="DELETE">
                                                    </form>
                                                </div>
                                            </td>
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="addExpCateModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Categories</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>
                <form action="{{ route('admin.expense_categories.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="code">Category Code</label>
                            <input type="text" id="code" name="code" class="form-control validate">
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Category Name</label>
                            <input type="text" id="name" name="name" class="form-control validate" required>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Expense Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editExpCateModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Expense Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateExpCateModalForm">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editexpCatModal(expcatId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.expense_categories.edit', 'expcatId') }}',
                    type: 'GET',
                    data: {
                        id: expcatId
                    },

                })

                .done(function(data) {

                    $("#UpdateExpCateModalForm").html(data.html);
                    //console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>
@endpush

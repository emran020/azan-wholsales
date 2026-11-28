@extends('admin.layouts.master')
@section('title')
    Chart Account List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Chart Account</a></li>
                <li class="active">List Chart Account </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Chart Account
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('chart_acounts-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#modalAccountADD">
                                        <i class="fa fa-plus"></i> Add Account </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Account by CSV </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            @can('chart_acounts-delete')
                                <li>
                                    <a href="#" id="delete" data-action="delete">
                                        <i class="fa fa-trash-o"></i> Delete
                                        Account </a>
                                </li>
                            @endcan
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <h3> <strong>List of Revenue Accounts</strong></h3>
                                <table id="" class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                        <tr>
                                            {{-- <th style="min-width:30px; width: 30px; text-align: center;">
                                                <input class="checkbox checkth" type="checkbox" name="check" />
                                            </th> --}}
                                            <th style="width:50px;">Sl</th>
                                            <th>Account No</th>
                                            <th>Revenue Account</th>
                                            <th style="width:100px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody role="alert" aria-live="polite" aria-relevant="all">
                                        @foreach ($incomeItems as $item)
                                            <tr>
                                                {{-- <td class="">
                                                <div class="text-center">
                                                    <div class="icheckbox_square-blue" style="position: relative;"
                                                        aria-checked="false" aria-disabled="false">
                                                        <input class="checkbox multi-select input-xs" type="checkbox"
                                                            name="val[]" value="110"
                                                            style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                        <ins class="iCheck-helper"
                                                            style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                        </ins>
                                                    </div>
                                                </div>
                                            </td> --}}
                                                <td class="">{{ $loop->iteration }}</td>
                                                <td class="">{{ $item->item_name }}</td>
                                                <td class="">{{ $item->item_for }}</td>
                                                <td class="">
                                                    <div class="text-center">
                                                        @can('chart_acounts-edit')
                                                            <a href="" onclick="accountEditForm({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalAccountEditForm"
                                                                class="tip" data-original-title="Edit Customer"><i
                                                                    class="fa fa-edit"></i>
                                                            </a>
                                                        @endcan
                                                        @can('chart_acounts-delete')
                                                            <a class="" href="#"
                                                                onclick="
                                                     var result = confirm('Are you sure you want to delete this record?');
                                                    if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();
                                                                            }">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $item->id }}"
                                                                action="{{ route('admin.chart_acounts.destroy', [$item->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        @endcan
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <h3><strong>List of Expense Accounts</strong></h3>
                                <table id="" class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                        <tr>
                                            <th style="width:50px;">Sl</th>
                                            <th>Account No</th>
                                            <th>Expense Account</th>
                                            <th style="width:100px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody role="alert" aria-live="polite" aria-relevant="all">
                                        @foreach ($expenseItems as $item)
                                            <tr>
                                                <td class="">{{ $loop->iteration }}</td>
                                                <td class="">{{ $item->item_name }}</td>
                                                <td class="">{{ $item->item_for }}</td>
                                                <td class="">
                                                    <div class="text-center">
                                                        @can('chart_acounts-edit')
                                                            <a href="" onclick="accountEditForm({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalAccountEditForm"
                                                                class="tip" data-original-title="Edit Account"><i
                                                                    class="fa fa-edit"></i>
                                                            </a>
                                                        @endcan
                                                        @can('chart_acounts-delete')
                                                            <a class="" href="#"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $item->id }}"
                                                                action="{{ route('admin.chart_acounts.destroy', [$item->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        @endcan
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
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalAccountADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Account</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please add the information below. The field labels marked with * are required.</p>
                </div>
                <form action="{{ route('admin.chart_acounts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="item_name">Account Name</label>
                                    <input type="text" name="item_name" id="item_name" class="form-control validate"
                                        required>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="item_for">Type</label>
                                    <select name="item_for" id="item_for" class="form-control">
                                        <option value="Revenue">Revenue</option>
                                        <option value="Expense">Expense</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <br><br>
                                </div>


                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Add Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}


    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalAccountEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Account</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateFormModal">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function accountEditForm(accountId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.chart_acounts.edit', 'accountId') }}',
                    type: 'GET',
                    data: {
                        id: accountId
                    },

                })

                .done(function(data) {

                    $("#UpdateFormModal").html(data.html);
                    // console.log(data);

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

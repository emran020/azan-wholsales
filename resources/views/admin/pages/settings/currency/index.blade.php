@extends('admin.layouts.master')
@section('title')
Pos Sales
@endsection
@section('content')
<div class="row">
<div class="col-sm-12 col-md-12">
<ul class="breadcrumb">
    <li><a href="#">Home</a></li>
    <li><a href="#">System Settings</a></li>
    <li class="active">Currencies</li>
    <li class="right_log hidden-xs">
        Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
    </li>
</ul>
</div>
</div>
<div class="box">
<div class="box-header">
<h2 class="blue"><i class="fa-fw fa fa-money"></i>Currencies</h2>
<div class="box-icon">
    <ul class="btn-tasks">
        <li class="dropdown">
            <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                    data-placement="left" title="" data-original-title="Actions"></i></a>
            <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                <li><a href="" data-toggle="modal" data-target="#addCurrencyModalForm"><i class="fa fa-plus"></i>Add Currency</a>
                </li>
                <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                </li>
                <li class="divider"></li>
                <li><a href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i>Delete Currencies</a>
                </li>
            </ul>
        </li>
    </ul>
</div>
</div>
<div class="box-content">
<div class="row">
    <div class="col-lg-12">
        <p class="introtext">Please use the table below to navigate or filter the results. You
            can download the table as excel and pdf.
        </p>
        @include('admin.alert_message')
        <div class="table-responsive">
            <div>
                <table id="example" class="table table-bordered table-hover table-striped reports-table dataTable">
                    <thead>
                        <tr role="row">
                            <th class="sorting_asc" aria-label="Name: activate to sort column ascending">
                                Currency Code
                            </th>
                            <th class="sorting"
                                aria-label="Percentage: activate to sort column ascending">Currency
                                Name
                            </th>
                            <th class="sorting"
                                aria-label="Percentage: activate to sort column ascending">Exchange
                                Rate
                            </th>
                            <th class="sorting"
                                aria-label="Percentage: activate to sort column ascending">Symbol
                            </th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody role="alert" aria-live="polite" aria-relevant="all">
                        @forelse ($currency as $currencies)
                            <tr class="odd">
                                <td class=" sorting_1">{{ $currencies->code }}</td>
                                <td class="">{{ $currencies->currency_name }}</td>
                                <td class="">{{ $currencies->exchange_rate }}</td>
                                <td class="">{{ $currencies->symbol }}</td>
                                <td class="">
                                    <div class="text-center">
                                        <a href="" onclick="editCurrencyModal({{ $currencies->id }})"
                                            data-toggle="modal" data-target="#editCurrenctModalForm"
                                            class="tip"
                                            data-original-title="Edit Expense Category"><i
                                                class="fa fa-edit"></i></a>

                                        <a class="" href="#" onclick="
                                            var result = confirm('Are you sure you want to delete this record?');

                                            if(result){
                                            event.preventDefault();
                                            document.getElementById('delete-form-{{ $currencies->id }}').submit();
                                            }">
                                            <i class="fa fa-trash-o"></i>
                                        </a>

                                        <form method="POST" id="delete-form-{{ $currencies->id }}"
                                            action="{{ route('admin.currencies.destroy', [$currencies->id]) }}">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="_method" value="DELETE">
                                        </form>
                                    </div>
                                </td>
                            @empty
                        @endforelse
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addCurrencyModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Currencies</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>
                <form action="{{ route('admin.currencies.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-4">
                            <label for="code">Currency Code</label>
                            <input type="text" id="code" name="code" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label for="currency_name">Currency Name</label>
                            <input type="text" id="currency_name" name="currency_name" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label for="exchange_rate">Exchange Rate</label>
                            <input type="text" id="exchange_rate" name="exchange_rate" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label for="symbol">Symbol</label>
                            <input type="text" id="symbol" name="symbol" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <input type="checkbox" id="auto_update" name="auto_update" class="form-control validate">
                            <label for="auto_update">Auto Update Rate</label>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Currencies</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editCurrenctModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Currency</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateCurrencyModalForm">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}

@endsection
@push('scripts')

<script>
    function editCurrencyModal(currencyId) {
        // console.log(brandId);
        $.ajax({
                url: '{{ URL::route('admin.currencies.edit', 'currencyId') }}',
                type: 'GET',
                data: {
                    id: currencyId
                },

            })

            .done(function(data) {

                $("#UpdateCurrencyModalForm").html(data.html);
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
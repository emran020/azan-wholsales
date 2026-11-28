@extends('admin.layouts.master')
@section('title')
    Unit List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">System Settings</a></li>
                <li class="active">List Unit</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Unit
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('units-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addUnitsModalForm">
                                        <i class="fa fa-plus"></i> Add Units </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                            </li>
                            <li class="divider"></li>
                            @can('units-delete')
                                <li>
                                    <a href="#" id="delete" data-action="delete">
                                        <i class="fa fa-trash-o"></i> Delete Units </a>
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
                        excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Unit Code</th>
                                    <th>Unit Name</th>
                                    <th>Base Unit</th>
                                    <th>Unit Value</th>
                                    <th>Operator</th>
                                    <th>Operation Value</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($units as $unit)
                                    <tr>
                                        <div class="odd">
                                            <td class="">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="">{{ $unit->code }}</td>
                                            <td class="">{{ $unit->name }}</td>
                                            <td class="">{{ $unit->base_unit }}</td>
                                            <td class="">{{ $unit->operator }}</td>
                                            <td class="">{{ $unit->unit_value }}</td>
                                            <td class="">{{ $unit->operation_value }}</td>
                                            <td>
                                                @if ($unit->status == 0)
                                                    <span onclick="getUnitID({{ $unit->id }})" data-toggle="modal"
                                                        data-target="#activeModal" class="row_status label label-danger">
                                                        <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                    </span>
                                                @elseif ($unit->status == 1)
                                                    <span onclick="getUnitID({{ $unit->id }})" data-toggle="modal"
                                                        data-target="#deactiveModal" class="row_status label label-success">
                                                        <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="">
                                                <div class="text-center">
                                                    <a href="#" title="" class="tip" data-original-title="Print Barcodes"><i
                                                            class="fa fa-print"></i>
                                                    </a>
                                                    @can('units-edit')
                                                        <a href="" onclick="editUnitModal({{ $unit->id }})" data-toggle="modal"
                                                            data-target="#editUnitsModalFOrm" class="tip"
                                                            data-original-title="Edit Unit"><i class="fa fa-edit"></i></a>
                                                    @endcan
                                                    {{-- @can('units-delete')
                                                    <a class="" href="#" onclick="
                                                            var result = confirm('Are you sure you want to delete this record?');

                                                            if(result){
                                                            event.preventDefault();
                                                            document.getElementById('delete-form-{{ $unit->id }}').submit();
                                                            }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>

                                                    <form method="POST" id="delete-form-{{ $unit->id }}"
                                                        action="{{ route('admin.units.destroy', [$unit->id]) }}">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="_method" value="DELETE">
                                                    </form>
                                                    @endcan --}}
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

    <div class="modal fade" id="addUnitsModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Units</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>
                <form action="{{ route('admin.units.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="code">Unit Code</label>
                            <input type="text" id="code" name="code" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Unit Name</label>
                            <input type="text" id="name" name="name" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="base_unit">Base Unit</label>
                            <input type="text" id="base_unit" name="base_unit" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="unit_value">Unit Value</label>
                            <input type="text" id="unit_value" name="unit_value" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="operator">Operator</label>
                            <input type="text" id="operator" name="operator" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="operation_value">Operation Value</label>
                            <input type="text" id="operation_value" name="operation_value" class="form-control validate"
                                required>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Unit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editUnitsModalFOrm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Unit</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateUnitsModalFOrm">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}

    <div class="modal fade" id="deactiveModal" tabindex="-1" role="dialog" aria-labelledby="deactiveModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Deactive</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Deactive --}}
                <form action="{{ route('admin.unit.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="unit_id" id="deactive_unit_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the unit?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Deactivate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Deactive --}}
            </div>
        </div>
    </div>
    <div class="modal fade" id="activeModal" tabindex="-1" role="dialog" aria-labelledby="activeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Active</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Deactive --}}
                <form action="{{ route('admin.unit.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="unit_id" id="active_unit_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the unit?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="1" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Activate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Deactive --}}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function editUnitModal(unitId) {
            // console.log(brandId);
            $.ajax({
                url: '{{ URL::route('admin.units.edit', 'unitId') }}',
                type: 'GET',
                data: {
                    id: unitId
                },

            })

                .done(function (data) {

                    $("#UpdateUnitsModalFOrm").html(data.html);
                    //console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getUnitID(unitID) {
            // console.log(unitID);
            $('#deactive_unit_id').val(unitID);
            $('#active_unit_id').val(unitID);
        }
        $(document).ready(function () {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>
@endpush
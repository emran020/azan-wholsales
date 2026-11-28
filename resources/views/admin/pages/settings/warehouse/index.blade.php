@extends('admin.layouts.master')
@section('title')
    Warehouse List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Warehouse</a></li>
                <li class="active">Warehouse List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Warehouse
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('warehouses-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addWareHouseModalForm">
                                        <i class="fa fa-plus"></i> Add Warehouse </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            @can('warehouses-delete')
                                <li>
                                    <a href="#" id="delete" data-action="delete">
                                        <i class="fa fa-trash-o"></i> Delete
                                        Warehouse </a>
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
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price Group</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($warehouses as $warehouse)
                                    @php
                                        $warehousePhotoUrl = str_starts_with((string) $warehouse->photo, 'http') ? $warehouse->photo : (@App::make('url')->to('/') . $warehouse->photo);
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ $warehousePhotoUrl }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ $warehousePhotoUrl }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="sorting_1">{{ ucfirst($warehouse->name) }}</td>
                                        <td class="">{{ $warehouse->type }}</td>
                                        <td class="">{{ $warehouse->phone }}</td>
                                        <td class="">{{ $warehouse->email }}</td>
                                        <td class="">{!! $warehouse->address !!}</td>
                                        <td>
                                            @if ($warehouse->status == 0)
                                                <span onclick="getWarehouseID({{ $warehouse->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($warehouse->status == 1)
                                                <span onclick="getWarehouseID({{ $warehouse->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @can('warehouses-edit')
                                                    <a href="" onclick="editWarehouseModal({{ $warehouse->id }})"
                                                        data-toggle="modal" data-target="#editWareHouseModalForm" class="tip"
                                                        data-original-title="Edit Warehouse"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                {{-- <a class="" href="#" onclick="
                                                var result = confirm('Are you sure you want to delete this record?');
                                                if(result){
                                                event.preventDefault();
                                                document.getElementById('delete-form-{{ $warehouse->id }}').submit();
                                                }">
                                             <i class="fa fa-trash-o"></i>
                                             </a>
                                             <form method="POST" id="delete-form-{{ $warehouse->id }}"
                                                action="{{ route('admin.warehouses.destroy', [$warehouse->id]) }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="_method" value="DELETE">
                                             </form> --}}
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


    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addWareHouseModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Warehouse</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.warehouses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{--  --}}
                    <div class="modal-body mx-3">

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="code">Code</label>
                            <input type="text" id="code" name="code" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="type">Price Group</label>
                            <select name="type" id="type" class="form-control">
                                <option value="retailer">Retailer</option>
                                <option value="wholesaler">Wholesaler</option>
                                <option value="shop">Shop</option>
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="type">Phone</label>
                            <input type="text" name="phone" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="type">Email</label>
                            <input type="email" name="email" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="address">Address</label>
                            <textarea name="address" id="address" cols="30" rows="10" style="width: 565px; height:148px;"></textarea>
                        </div>
                        <div class="md-form mb-4">
                            <label for="map">Warehouse logo</label>
                            <input type="file" id="photo" name="photo" class="form-control">
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Warehouse</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editWareHouseModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Warehouse</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateWareHouseModalForm">
                </div>

                {{-- End Update Modal --}}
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
                {{-- Start  Deactive --}}
                <form action="{{ route('admin.warehouse.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="warehouse_id" id="deactive_warehouse_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the warehouse?</p>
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
                {{-- End  Deactive --}}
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
                {{-- Start  Deactive --}}
                <form action="{{ route('admin.warehouse.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="warehouse_id" id="active_warehouse_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the warehouse?</p>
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
                {{-- End  Deactive --}}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function editWarehouseModal(warehouseId) {
            if ($('#edit_warehouse_address').length && $('#edit_warehouse_address').data('redactor')) {
                $('#edit_warehouse_address').redactor('destroy');
            }

            $.ajax({
                    url: '{{ URL::route('admin.warehouses.edit', 'warehouseId') }}',
                    type: 'GET',
                    data: {
                        id: warehouseId
                    },
                })
                .done(function(data) {
                    $("#UpdateWareHouseModalForm").html(data.html);
                    $('#edit_warehouse_address').redactor({
                        buttons: [
                            'formatting',
                            '|',
                            'alignleft',
                            'aligncenter',
                            'alignright',
                            'justify',
                            '|',
                            'bold',
                            'italic',
                            'underline',
                            '|',
                            'unorderedlist',
                            'orderedlist',
                            '|',
                            'link',
                            '|',
                            'html',
                        ],
                        formattingTags: ['p', 'pre', 'h3', 'h4'],
                        minHeight: 120,
                    });
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getWarehouseID(warehouseID) {
            // console.log(warehouseID);
            $('#deactive_warehouse_id').val(warehouseID);
            $('#active_warehouse_id').val(warehouseID);
        }
    </script>
@endpush

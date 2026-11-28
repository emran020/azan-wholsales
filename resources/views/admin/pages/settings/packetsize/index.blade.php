@extends('admin.layouts.master')
@section('title')
    packet Size
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Packet Size</a></li>
                <li class="active">Packet Size List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Packet Size</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('packet-size-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addSizeModalForm">
                                        <i class="fa fa-plus"></i> Add Packet Size </a>
                                </li>
                            @endcan
                            @can('packet-size-delete')
                                <li class="divider"></li>
                                <li>
                                    <a href="#" id="delete" data-action="delete">
                                        <i class="fa fa-trash-o"></i> Delete Packet Size </a>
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
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th style="width:200px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($packetsize as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->price }}</td>
                                        <td class="text-center">

                                            @if ($item->status == 1)
                                                <strong class="text-success">Active</strong>
                                            @else
                                                <strong class="text-warning">InActive</strong>
                                            @endif

                                        </td>
                                        <td class="">
                                            <div class="text-center">

                                                @if ($item->status == 1)
                                                    <a href="{{ route('admin.packetsize.status', $item->id) }}">
                                                        <i class="fa fa-unlock"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.packetsize.status', $item->id) }}">
                                                        <i class="fa fa-lock"></i>
                                                    </a>
                                                @endif
                                                <span> &nbsp; &nbsp; &nbsp; </span>
                                                @can('packet-size-edit')
                                                    <a href="" onclick="editSizeModal({{ $item->id }})" data-toggle="modal"
                                                        data-target="#editSizeModalForm" class="tip"
                                                        data-original-title="Edit Product Color"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                <span> &nbsp; </span>
                                                {{-- @can('packet-size-delete')
                                                <a class="" href="#"
                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit(); }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $item->id }}"
                                                    action="{{ route('admin.packetsize.destroy', [$item->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
                                                @endcan --}}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $packetsize->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addSizeModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Packet Size</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <form action="{{ route('admin.packetsize.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-12">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="price">Price</label>
                            <input type="text" name="price" id="price" class="form-control validate" required>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Packet Size</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editSizeModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Packet Size</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateSizeModalForm">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editSizeModal(sizeId) {
            // console.log(brandId);
            $.ajax({
                url: '{{ URL::route('admin.packetsize.edit', 'sizeId') }}',
                type: 'GET',
                data: {
                    id: sizeId
                },

            })

                .done(function (data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSizeModalForm").html(data.html);
                    //    console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

    </script>
@endpush
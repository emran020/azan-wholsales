@extends('admin.layouts.master')
@section('title')
    EuTube List
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>EuTube</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('eutube-create')
                                <li>
                                    <a href="" data-toggle="modal" data-target="#modalEutubeADD">
                                        <i class="fa fa-plus"></i> Add EuTube </a>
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
                    <p class="introtext">Please update the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Embeded_Code</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($eutubes as $eutube)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">{{ $eutube->embeded_code }}</td></a>
                                        <td class="text-center">
                                            @if ($eutube->status == 0)
                                                <span onclick="getStufID({{ $eutube->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($eutube->status == 1)
                                                <span onclick="getStufID({{ $eutube->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                {{-- <a href="{{ route('admin.abcdefgh.edit', $blog->id) }}">Test</a> --}}
                                                @can('eutube-edit')
                                                    <a href="" onclick="editEuTubeModal({{ $eutube->id }})"
                                                        data-toggle="modal" data-target="#modalEutubeEditForm" class="tip"
                                                        data-original-title="Edit EuTube"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('eutube-delete')
                                                    <a class="" href="#"
                                                        onclick="
                                                    var result = confirm('Are you sure you want to delete this record?');
                                                    if(result){
                                                    event.preventDefault();
                                                    document.getElementById('delete-form-{{ $eutube->id }}').submit();
                                                    }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                    <form method="POST" id="delete-form-{{ $eutube->id }}"
                                                        action="{{ route('admin.eutube.destroy', [$eutube->id]) }}">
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

        {{-- Start Insert Modal --}}
        <div class="modal fade" id="modalEutubeADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Eutube</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>
                    <form action="{{ route('admin.eutube.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body mx-3 col-md-12">

                            <div class="md-form mb-4">
                                <label for="embeded_code">Embeded_Code</label>
                                <input type="text" name="embeded_code" id="embeded_code" class="form-control validate"
                                    required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="status">Status</label>
                                <input type="text" name="status" id="status" class="form-control validate">
                            </div>

                        </div>

                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary">Add EuTube</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}

        {{-- Start Edit Modal --}}
        <div class="modal fade" id="modalEutubeEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add EuTube</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>

                    {{-- Start Update Modal --}}
                    <div id="UpdateEutubeFormModal">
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
                    <form action="{{ route('admin.eutube.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="eutube_id" id="deactive_eutube_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to deactivate the eutube?</p>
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
                    <form action="{{ route('admin.eutube.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="eutube_id" id="active_eutube_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to activate the eutube?</p>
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
    </div>
@endsection

@push('scripts')
    <script>
        function editEuTubeModal(eutubeId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.eutube.edit', 'eutubeId') }}',
                    type: 'GET',
                    data: {
                        id: eutubeId
                    },

                })

                .done(function(data) {

                    $("#UpdateEutubeFormModal").html(data.html);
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

        function getStufID(eutubeID) {
            // console.log(eutubeID);
            $('#deactive_eutube_id').val(eutubeID);
            $('#active_eutube_id').val(eutubeID);
        }
    </script>
@endpush

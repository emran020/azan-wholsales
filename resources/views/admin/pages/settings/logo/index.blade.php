@extends('admin.layouts.master')
@section('title')
    Logo List
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li><li><a href="#">Logo</a></li><li class="active">Logo List</li><li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
        </ul>
    </div>
</div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Logo</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="" data-toggle="modal" data-target="#addLogoModalForm">
                                    <i class="fa fa-plus"></i> Add Logo </a>
                            </li>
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
                                    <th>SL</th>
                                    <th>Title</th>
                                    <th>Logo</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                {{-- @foreach ($eutubes as $eutube) --}}
                                    <tr>
                                        <td>1</td>
                                        <td class="">111</td></a>
                                        <td class="">111</td>
                                        <td class="">1111</td>
                                        <td class="">
                                            <div class="text-center">
                                                {{-- <a href="{{ route('admin.abcdefgh.edit', $blog->id) }}">Test</a> --}}
                                                <a href="" onclick="editLogoModalForm"
                                                    data-toggle="modal" data-target="#editLogoModalForm" class="tip"
                                                    data-original-title="Edit EuTube"><i class="fa fa-edit"></i>
                                                </a>
{{-- 
                                                <a class="" href="#" onclick="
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
                                                </form> --}}
                                            </div>
                                        </td>
                                    </tr>
                                {{-- @endforeach --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

{{-- Start Insert Modal --}}
{{-- <div class="modal fade" id="addLogoModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="modal-body mx-3 col-md-12">

                <div class="md-form mb-4">
                    <label for="embeded_code">Embeded_Code</label>
                    <input type="text" name="embeded_code" id="embeded_code" class="form-control validate" required>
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
</div> --}}
{{-- End Insert Modal --}}

{{-- Start Edit Modal --}}
{{-- <div class="modal fade" id="editLogoModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
            <p>Please update the information below. The field labels marked with * are required input fields.</p>
        </div> --}}

        {{-- Start Update Modal --}}
        {{-- <div id="UpdateLogoModalForm">
        </div> --}}

        {{-- End Update Modal --}}
    {{-- </div>
</div>
</div> --}}
{{-- End Edit Modal --}}

@endsection
{{-- 
@push('scripts')
        <script>
            function editLogoModalForm(eutubeId) {
                // console.log(brandId);
                $.ajax({
                        url: '{{ URL::route('admin.eutube.edit', 'eutubeId') }}',
                        type: 'GET',
                        data: {
                            id: eutubeId
                        },

                    })

                    .done(function(data) {

                        $("#UpdateLogoModalForm").html(data.html);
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

@endpush --}}
  

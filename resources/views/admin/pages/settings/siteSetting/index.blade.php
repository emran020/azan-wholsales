@extends('admin.layouts.master')
@section('title')
    Site Setting
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Site Setting</a></li>
                <li class="active">Site Settings List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                @include('admin.alert_message')
                <div class="table-responsive">
                    <table id="example" class="table table-bordered table-hover table-striped reports-table">
                        <thead>
                            <tr>
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    SL
                                </th>
                                <th style="min-width:40px; width: 40px; text-align: center;">
                                    Domain </th>
                                <th>Title</th>
                                <th>Slug</th>
                                <th style="width:100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                            @foreach ($siteSettings as $siteSetting)
                                <tr>
                                    <div class="odd">
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">{{ $siteSetting->web_id == 1 ? 'Saverspharma.com' : ($siteSetting->web_id == 2 ? 'Eurasiasupplies.com' : 'Azanwholesale.com') }}</td>
                                        <td class=""><a
                                                href="{{ route('admin.site-settings.details', $siteSetting->id) }}"
                                                data-toggle="tooltip" data-placement="right"
                                                title="Click for Details">{{ $siteSetting->title }}</a></td>
                                        <td class="">{{ $siteSetting->slug }}</td>
                                        <td>
                                            @can('sitesettings-edit')
                                            <a href="" onclick="editSiteModal({{ $siteSetting->id }})" data-toggle="modal"
                                                data-target="#editSiteSettingModalForm" class="tip"
                                                data-original-title="Edit Site Setting"><i class="fa fa-edit"></i></a>
                                                @endcan
                                        </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editSiteSettingModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Site Settings </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateSiteSettingModalFOrm">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editSiteModal(setitngId) {
            //console.log(setitngId);
            $.ajax({
                    url: '{{ URL::route('admin.site', 'setitngId') }}',
                    type: 'GET',
                    data: {
                        id: setitngId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSiteSettingModalFOrm").html(data.html);
                    console.log(data);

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

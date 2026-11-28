@extends('admin.layouts.master')
@section('title')
    Site Setting Details
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li><li><a href="#">Follow Us</a></li><li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
        </ul>
    </div>
</div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                @include('admin.alert_message')
                <div class="table-responsive">
                    
                    <table id="example" class="table table-bordered table-hover table-striped reports-table">
                        @php
                            $segment = Request::segment(4);
                        @endphp
                        <caption style="font-size: 18px"><b>{{$siteSetting->title}}</b></caption>
                        <thead>
                            <tr>
                                <th>SL</th>
                                @if ($segment == 3 || $segment == 4 || $segment == 6 || $segment == 10)
                                    <th>
                                        Image </th>
                                @endif

                                @if ($segment == 1 || $segment == 2 || $segment == 6 || $segment == 10)
                                    <th>Title</th>
                                @endif
                                @if ($segment == 5 || $segment == 7 || $segment == 8 || $segment == 9)
                                    <th>Icon</th>
                                @endif
                                @if ($segment!=8)
                                <th>URL</th>   
                                @endif
                                
                                @if ($segment == 4)
                                    <th>Info</th>
                                @endif
                                <th style="width:100px;">Actions</th>

                            </tr>
                        </thead>
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                            @foreach ($siteSettingsDetials as $siteSettingsDetial)
                                @php
                                    $settingDetailImageUrl = str_starts_with((string) $siteSettingsDetial->image, 'http') ? $siteSettingsDetial->image : (asset('storage/images/setting') . '/' . $siteSettingsDetial->image);
                                    $settingDetailIconUrl = str_starts_with((string) $siteSettingsDetial->icon, 'http') ? $siteSettingsDetial->icon : (asset('storage/images/setting') . '/' . $siteSettingsDetial->icon);
                                @endphp
                                <tr>
                                    <div>
                                        <td>{{ $loop->iteration }}</td>
                                        @if ($segment == 3 || $segment == 4 || $segment == 6 || $segment == 10)
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="{{ $settingDetailImageUrl }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ $settingDetailImageUrl }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td>
                                        @endif
                                        @if ($segment == 1 || $segment == 2 || $segment == 6 || $segment == 10)
                                            <td class="">{{ $siteSettingsDetial->title }}</td>
                                        @endif

                                        @if ($segment == 5 || $segment == 7 || $segment == 8 || $segment == 9)
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="{{ $settingDetailIconUrl }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ $settingDetailIconUrl }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td>
                                        @endif
                                        @if ($segment!=8)
                                        <td class="">{{ $siteSettingsDetial->url }}</td>
                                        @endif
                                        
                                        @if ($segment == 4)
                                            <td class="">{{ $siteSettingsDetial->short_info }}</td>
                                        @endif


                                        <td class="">
                                            <div class="text-center">
                                                @can('site-update')
                                                <a href="" onclick="editSiteSettingModal({{ $siteSettingsDetial->id }})"
                                                    data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                    data-original-title="Edit siteSetting"><i
                                                        class="fa fa-edit"></i></a>
                                                        @endcan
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
    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Site Settings Details</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateFormModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}
@endsection
@push('scripts')

    <script>
        function editSiteSettingModal(setitngId) {
            console.log(setitngId);
            $.ajax({
                    url: '{{ URL::route('admin.sitesettings.edit', 'setitngId') }}',
                    type: 'GET',
                    data: {
                        id: setitngId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateFormModal").html(data.html);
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

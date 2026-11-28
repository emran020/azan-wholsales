@extends('admin.layouts.master')
@section('title')
    Pop Up List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Forntend</a></li>
                <li class="active">Pop Up</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Pop Up</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('pop-up-create')
                                <li>
                                    <a href="{{ route('admin.pop-up.create') }}"> <i class="fa fa-plus"></i> Add Pop Up </a>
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
                                    <th>SL</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Url</th>
                                    <th>Web Site</th>
                                    <th>Page Url</th>
                                    <th>Start Date & Time</th>
                                    <th>End Date & Time</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($popups as $popup)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="">{{ $popup->title }}</td>
                                        @php
                                            // A migrated popup comes back from the model as a full signed S3
                                            // URL; only a legacy local path still needs the app origin.
                                            $popupImageUrl = str_starts_with((string) $popup->image, 'http')
                                                ? $popup->image
                                                : (@App::make('url')->to('/') . $popup->image);
                                        @endphp
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $popupImageUrl }}"
                                                    data-toggle="lightbox">
                                                    <img src="{{ $popupImageUrl }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $popup->url }}</td>
                                        <td class="">
                                            {{ $popup->web_id == 1 ? 'Saverspharma.com' : 'EurasiaSupplies.com' }}</td>
                                        <td class="">{{ $popup->page_url }}</td>
                                        <td class="">{{ $popup->start_date_time }}</td>
                                        <td class="">{{ $popup->end_date_time }}</td>
                                        <td class="text-center">
                                            @can('pop-up-edit')
                                                @if ($popup->status == 0)
                                                    <a href="javascript:void(0)" title="Active"
                                                        onclick="if(confirm('Are you sure you want to active this Pop Up?')) { document.getElementById('activePopupForm{{ $popup->id }}').submit(); }">
                                                        <i class="fa fa-toggle-off"></i>
                                                    </a>
                                                    <form id="activePopupForm{{ $popup->id }}"
                                                        action="{{ route('admin.pop-up.status') }}" method="post"
                                                        style="display: none;">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $popup->id }}">
                                                        <input type="hidden" name="status" value="1">
                                                    </form>
                                                @elseif ($popup->status == 1)
                                                    <a href="javascript:void(0)" title="Inactive"
                                                        onclick="if(confirm('Are you sure you want to inactive this Pop Up?')) { document.getElementById('deactivePopupForm{{ $popup->id }}').submit(); }">
                                                        <i class="fa fa-toggle-on"></i>
                                                    </a>
                                                    <form id="deactivePopupForm{{ $popup->id }}"
                                                        action="{{ route('admin.pop-up.status') }}" method="post"
                                                        style="display: none;">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $popup->id }}">
                                                        <input type="hidden" name="status" value="0">
                                                    </form>
                                                @endif
                                            @endcan
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="javascript:void(0)" class="tip show-popup"
                                                    data-id="{{ $popup->id }}" data-original-title="Show Ofer"><i
                                                        class="fa fa-eye"></i>
                                                </a>
                                                @can('pop-up-edit')
                                                    <a href="{{ route('admin.pop-up.edit', $popup->id) }}" class="tip"
                                                        data-original-title="Edit Ofer"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('pop-up-delete')
                                                    <a class="" href="#"
                                                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $popup->id }}').submit(); }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                    <form method="POST" id="delete-form-{{ $popup->id }}"
                                                        action="{{ route('admin.pop-up.delete', [$popup->id]) }}">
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

    <!-- Pop Up Show Modal -->
    <div class="modal fade" id="showPopupModal" tabindex="-1" role="dialog" aria-labelledby="showPopupModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="showPopupModalLabel">Pop Up Details</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">Title</th>
                                <td id="view_title"></td>
                            </tr>
                            <tr>
                                <th>Image</th>
                                <td id="view_image"></td>
                            </tr>
                            <tr>
                                <th>URL</th>
                                <td id="view_url"></td>
                            </tr>
                            <tr>
                                <th>Website</th>
                                <td id="view_website"></td>
                            </tr>
                            <tr>
                                <th>Page URL</th>
                                <td id="view_page_url"></td>
                            </tr>
                            <tr>
                                <th>Start Date & Time</th>
                                <td id="view_start_date_time"></td>
                            </tr>
                            <tr>
                                <th>End Date & Time</th>
                                <td id="view_end_date_time"></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td id="view_status"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#example').DataTable();

            $(document).on('click', '.show-popup', function() {
                var id = $(this).data('id');
                var url = "{{ route('admin.pop-up.show', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var popup = response.data;
                            $('#view_title').text(popup.title);
                            $('#view_url').text(popup.url);
                            $('#view_page_url').text(popup.page_url);
                            $('#view_start_date_time').text(popup.start_date_time);
                            $('#view_end_date_time').text(popup.end_date_time);
                            $('#view_website').text(popup.web_id == 1 ? 'saverspharma.com' :
                                'EurasiaSupplies.com');
                            $('#view_status').text(popup.status == 1 ? 'Active' : 'Inactive');

                            var imageUrl = (popup.image || '').startsWith('http') ?
                                popup.image :
                                "{{ @App::make('url')->to('/') }}/" + popup.image;
                            $('#view_image').html('<img src="' + imageUrl +
                                '" style="width: 100px; height: 100px;">');

                            $('#showPopupModal').modal('show');
                        }
                    }
                });
            });
        });
    </script>
@endpush

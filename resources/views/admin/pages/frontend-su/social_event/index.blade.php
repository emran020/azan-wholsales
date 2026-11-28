@extends('admin.layouts.master')
@section('title')
    Social Events List
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Social Events</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('social_events-create')
                            <li>
                                <a href="" data-toggle="modal" data-target="#modalEventsADD">
                                    <i class="fa fa-plus"></i> Add Social Events </a>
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
                                    <th>Image</th>
                                    <th>Web</th>
                                    <th>Name</th>
                                    <th>Link</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($socialEvents as $event)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ media_url($event->image) }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ media_url($event->image) }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">
                                            @if($event->web_id == 1) EurasiaSupplies
                                            @elseif($event->web_id == 2) SaversPharma
                                            @elseif($event->web_id == 3) AzanWholesale
                                            @else N/A
                                            @endif
                                        </td>
                                        <td class="">{{ $event->name }}</td></a>
                                        <td class="">{{ $event->url }}</td>
                                        <td class="">
                                            @if ($event->status == 0)
                                                <a href="{{ route('admin.socialevents.status',[$event->id,1]) }}">
                                                    <i class="fa fa-toggle-off"></i>
                                                </a>
                                            @elseif ($event->status == 1)
                                                <a href="{{ route('admin.socialevents.status',[$event->id,0]) }}">
                                                    <i class="fa fa-toggle-on"></i>
                                                </a>
                                            @endif

                                        <td class="">
                                            <div class="text-center">
                                                @can('social_events-edit')
                                                <a href="" onclick="editEventModal({{ $event->id }})"
                                                    data-toggle="modal" data-target="#editEventModal" class="tip"
                                                    data-original-title="Edit Category"><i class="fa fa-edit"></i>
                                                </a>
                                                @endcan
                                                @can('social_events-delete')
                                                <a class="" href="#"
                                                    onclick="
                                                            var result = confirm('Are you sure you want to delete this record?');

                                                            if(result){
                                                                event.preventDefault();
                                                                document.getElementById('delete-form-{{ $event->id }}').submit();
                                                            }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $event->id }}"
                                                    action="{{ route('admin.social_events.destroy', [$event->id]) }}">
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
        <div class="modal fade" id="modalEventsADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Social Events</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>
                    <form action="{{ route('admin.social_events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body mx-3 col-md-12">

                            <div class="md-form mb-4">
                                <label for="web_id">Select Web *</label>
                                <select name="web_id" id="web_id" class="form-control" required>
                                    <option value="" disabled selected>Select Web</option>
                                    <option value="1">EurasiaSupplies</option>
                                    <option value="2">SaversPharma</option>
                                    <option value="3">AzanWholesale</option>
                                </select>
                            </div>
                            <div class="md-form mb-4">
                                <label for="title1">Name</label>
                                <input type="text" name="name" id="title1" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="image_1">Image</label>
                                <input type="file" id="image_1" name="image" class="form-control"
                                    accept="image/png, image/gif, image/jpeg">
                            </div>
                            <div class="md-form mb-4">
                                <label for="url1">Link</label>
                                <input type="text" name="url" id="url1" class="form-control validate"
                                    required>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <div class="modal-footer d-flex justify-content-center">
                                <button class="btn btn-primary">Add Event</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}


        {{-- Start Edit Modal --}}
        <div class="modal fade" id="editEventModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Update</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>
                    {{-- Start Update Modal --}}
                    <div id="UpdateEventFormModal">
                    </div>

                    {{-- End Update Modal --}}
                </div>
            </div>
        </div>
        {{-- End Edit Modal --}}
    </div>
@endsection

@push('scripts')
    <script>
        function editEventModal(eventId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.social_events.edit', 'eventId') }}',
                    type: 'GET',
                    data: {
                        id: eventId
                    },

                })

                .done(function(data) {

                    $("#UpdateEventFormModal").html(data.html);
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

@extends('admin.layouts.master')
@section('title')
    Sliders List
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Slider</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('sliders-create')
                                <li>
                                    <a href="" data-toggle="modal" data-target="#modalSliderADD">
                                        <i class="fa fa-plus"></i> Add Slider </a>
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
                                    <th>Web</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Link</th>
                                    <th>Caption</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($sliders as $slider)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>{{ $slider->web_id == 1 ? 'SaversPharma' : 'Eurasia'}}</td>
                                        <td class="">{{ $slider->title }}</td></a>
                                        @php
                                            $sliderPhotoUrl = str_starts_with((string) $slider->photo, 'http') ? $slider->photo : (@App::make('url')->to('/') . $slider->photo);
                                        @endphp
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ $sliderPhotoUrl }}" data-toggle="lightbox"><img
                                                        src="{{ $sliderPhotoUrl }}" alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $slider->url }}</td>
                                        <td class="">{{ $slider->photo_alt }}</td>
                                        <td class="">{{ $slider->photo_description }}</td>
                                        <td class="text-center">
                                            @if ($slider->status == 0)
                                                <span onclick="getStufID({{ $slider->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($slider->status == 1)
                                                <span onclick="getStufID({{ $slider->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            @can('sliders-edit')
                                                <div class="text-center">
                                                    <a href="" onclick="editSliderModal({{ $slider->id }})" data-toggle="modal"
                                                        data-target="#modalSliderEditForm" class="tip"
                                                        data-original-title="Edit Category"><i class="fa fa-edit"></i>
                                                    </a>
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
        <div class="modal fade" id="modalSliderADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Slider</h4>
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
                                <label for="title">Title</label>
                                <input type="text" name="title" id="title" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="web_id">Website</label>
                                <select name="web_id" id="web_id" class="form-control validate" required>
                                    <option value="">Select Website</option>
                                    <option value="1">SaversPharma</option>
                                    <option value="2">Eurasia</option>
                                </select>
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo">Image</label>
                                <input type="file" id="photo" name="photo" class="form-control">
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo_mobile">App Image</label>
                                <input type="file" id="photo_mobile" name="photo_mobile" class="form-control">
                            </div>
                            <div class="md-form mb-4">
                                <label for="url">Link</label>
                                <input type="text" name="url" id="url" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo_alt">Caption</label>
                                <input type="text" name="photo_alt" id="photo_alt" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo_description">Description</label>
                                <input type="text" name="photo_description" id="photo_description"
                                    class="form-control validate">
                            </div>

                        </div>

                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary">Add Slider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}


        {{-- Start Edit Modal --}}
        <div class="modal fade" id="modalSliderEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Update Slider</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    {{-- Start Update Modal --}}
                    <div id="UpdateSliderFormModal">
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
                    {{-- Start Deactive --}}
                    <form action="{{ route('admin.slider.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="slider_id" id="deactive_slider_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to deactivate the slider?</p>
                            <div class="form-group">
                                <label class="checkbox" for="status">
                                    <input type="checkbox" name="status" checked value="0"> Yes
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
                    <form action="{{ route('admin.slider.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="slider_id" id="active_slider_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to activate the slider?</p>
                            <div class="form-group">
                                <label class="checkbox" for="status">
                                    <input type="checkbox" name="status" checked value="1"> Yes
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
    </div>
@endsection

@push('scripts')
    <script>
        function editSliderModal(sliderId) {
            // console.log(brandId);
            $.ajax({
                url: '{{ URL::route('admin.sliders.edit', 'sliderId') }}',
                type: 'GET',
                data: {
                    id: sliderId
                },

            })

                .done(function (data) {

                    $("#UpdateSliderFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        $(document).ready(function () {
            var table = $('#example').DataTable({
                responsive: true
            });
        });

        function getStufID(sliderID) {
            // console.log(sliderID);
            $('#deactive_slider_id').val(sliderID);
            $('#active_slider_id').val(sliderID);
        }
    </script>
@endpush
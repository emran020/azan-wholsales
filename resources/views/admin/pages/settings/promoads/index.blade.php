@extends('admin.layouts.master')
@section('title')
    Promo Ads List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Promo Ads </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Promo Ads List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    @can('promo-create')
                        <li class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                    data-original-title="Actions"></i>
                            </a>
                            <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                <li>
                                    <a href="#" onclick="resetPaymentModal()" data-toggle="modal"
                                        data-target="#modalCreateForm">
                                        <i class="fa fa-plus"></i>Add Promo Ad </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can only update the table row data.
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
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Image
                                    </th>
                                    <th>Name or Title</th>
                                    <th>Short Description</th>
                                    <th>Url</th>
                                    <th>Title Image</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @php
                                    $segment = Request::segment(3);
                                @endphp
                                @foreach ($promoads as $promoad)
                                    @php
                                        $promoadImageUrl = str_starts_with((string) $promoad->image, 'http') ? $promoad->image : (@App::make('url')->to('/') . $promoad->image);
                                        $promoadTitleImageUrl = str_starts_with((string) $promoad->title_image, 'http') ? $promoad->title_image : (@App::make('url')->to('/') . $promoad->title_image);
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>
                                            @if($promoad->web_id == 1) Saverspharma.com
                                            @elseif($promoad->web_id == 2) Eurasiasupplies.com
                                            @elseif($promoad->web_id == 3) Azanwholesale.com
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ $promoadImageUrl }}" data-toggle="lightbox"><img
                                                        src="{{ $promoadImageUrl }}" alt=""
                                                        style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $promoad->name }}</td>
                                        <td class="">{{ $promoad->short_description }}</td>
                                        <td class="">{{ $promoad->url }}</td>
                                        <td class="">
                                            @if ($promoad->title_image)
                                                <div class="text-center">
                                                    <a href="{{ $promoadTitleImageUrl }}" data-toggle="lightbox"><img
                                                            src="{{ $promoadTitleImageUrl }}" alt=""
                                                            style="width:30px; height:30px;"></a>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $promoad->position_in_column }}</td>
                                        <td>
                                            @if ($promoad->status == 0)
                                                <span onclick="getPromoadID({{ $promoad->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($promoad->status == 1)
                                                <span onclick="getPromoadID({{ $promoad->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @can('promo-edit')
                                                <a href="" onclick="editPromoAdsModal({{ $promoad->id }})" data-toggle="modal"
                                                    data-target="#modalEditForm" class="tip" data-original-title="Edit Promo Ads"><i
                                                        class="fa fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('promo-delete')
                                                {{-- <a class="" href="#"
                                                    onclick="
                                                                                                                                    var result = confirm('Are you sure you want to delete this record?');
                                                                                                                                    if(result){
                                                                                                                                    event.preventDefault();
                                                                                                                                    document.getElementById('delete-form-{{ $promoad->id }}').submit();
                                                                                                                                    }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $promoad->id }}"
                                                    action="{{ route('admin.brands.destroy', [$promoad->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form> --}}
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
    </div>

    {{-- Start Create Modal --}}
    <div class="modal fade" id="modalCreateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Create Promo Ad</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.promo.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="web_id">Select Web*</label>
                            <select name="web_id" id="create_web_id" class="form-control validate" required>
                                <option value="" disabled selected>Select Web</option>
                                <option value="1">Saverspharma.com</option>
                                <option value="2">Eurasiasupplies.com</option>
                                <option value="3">Azanwholesale.com</option>
                            </select>
                        </div>
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="name">Name or Title</label>
                            <input type="text" id="create_name" name="name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="url">URL</label>
                            <input type="text" name="url" id="create_url" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="short_description">Short Description</label>
                            <textarea name="short_description" id="create_short_description" style="min-width: 100%"
                                class="form-control"></textarea>
                        </div>
                        <div class="md-form mb-4">
                            <label for="image">Image*</label>
                            <input type="file" id="create_image" name="image" class="form-control" required>
                        </div>
                        <div class="md-form mb-4">
                            <label for="title_image">Title Image</label>
                            <input type="file" id="create_title_image" name="title_image" class="form-control">
                        </div>
                        <div class="md-form mb-4">
                            <label for="create_box_position">Position (Row - Column)</label>
                            <select name="box_position" id="create_box_position" class="form-control" required>
                                <option value="" disabled selected>Select Position</option>
                                <option value="1-1">Row 1, Column 1</option>
                                <option value="1-2">Row 1, Column 2</option>
                                <option value="1-3">Row 1, Column 3</option>
                                <option value="2-1">Row 2, Column 1</option>
                                <option value="2-2">Row 2, Column 2</option>
                                <option value="2-3">Row 2, Column 3</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Create Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Promo Ads</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdatePromoAddMoadalForm">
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
                <form action="{{ route('admin.promo.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="promoad_id" id="deactive_promoad_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the promoad?</p>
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
                <form action="{{ route('admin.promo.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="promoad_id" id="active_promoad_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the promoad?</p>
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
        function editPromoAdsModal(promoId) {
            //console.log(promoId);
            $.ajax({
                url: '{{ URL::route('admin.promo.edit', 'promoId') }}',
                type: 'GET',
                data: {
                    id: promoId
                },

            })

                .done(function (data) {

                    $("#UpdatePromoAddMoadalForm").html(data.html);
                    console.log(data);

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
        function getPromoadID(promoadID) {
            // console.log(promoadID);
            $('#deactive_promoad_id').val(promoadID);
            $('#active_promoad_id').val(promoadID);
        }
    </script>
@endpush
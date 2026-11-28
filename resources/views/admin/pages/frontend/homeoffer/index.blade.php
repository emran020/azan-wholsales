@extends('admin.layouts.master')
@section('title')
    Sample Page List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Forntend</a></li>
                <li class="active">Pages</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Home Page Offer</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('homeoffer-create')
                                <li>
                                    <a href="{{ route('admin.homeoffer.create') }}"> <i class="fa fa-plus"></i> Add Offer </a>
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
                                    <th>Web Site</th>
                                    <th>Banner image</th>
                                    <th>Description</th>
                                    <th>Price Text</th>
                                    <th>Start Date & Time</th>
                                    <th>End Date & Time</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($offers as $offer)
                                    @php
                                        $offerBannerUrl = str_starts_with((string) $offer->banner_image, 'http') ? $offer->banner_image : (@App::make('url')->to('/') . $offer->banner_image);
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="">{{ $offer->title }}</td>
                                        <td class="">{{ $offer->web_id == 1 ? 'Saverspharma.com' : 'EurasiaSupplies.com' }}</td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $offerBannerUrl }}"
                                                    data-toggle="lightbox">
                                                    <img src="{{ $offerBannerUrl }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $offer->description }}</td>
                                        <td class="">{{ $offer->price_text }}</td>
                                        <td class="">{{ $offer->start_date_time }}</td>
                                        <td class="">{{ $offer->end_date_time }}</td>
                                        <td class="text-center">
                                            @can('homeoffer-edit')
                                                @if ($offer->status == 0)
                                                    <a href="{{ route('admin.homeoffer.status', [$offer->id, 1]) }}">
                                                        <i class="fa fa-toggle-off"></i>
                                                    </a>
                                                @elseif ($offer->status == 1)
                                                    <a href="{{ route('admin.homeoffer.status', [$offer->id, 0]) }}">
                                                        <i class="fa fa-toggle-on"></i>
                                                    </a>
                                                @endif
                                            @else
                                                @if ($offer->status == 0)
                                                    <i class="fa fa-toggle-off text-muted"></i>
                                                @elseif ($offer->status == 1)
                                                    <i class="fa fa-toggle-on text-success"></i>
                                                @endif
                                            @endcan
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @can('homeoffer-edit')
                                                    <a href="{{ route('admin.homeoffer.edit', $offer->id) }}" class="tip"
                                                        data-original-title="Edit Ofer"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('homeoffer-delete')
                                                    <a class="" href="#"
                                                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $offer->id }}').submit(); }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                    <form method="POST" id="delete-form-{{ $offer->id }}"
                                                        action="{{ route('admin.homeoffer.delete', [$offer->id]) }}">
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
@endsection

@push('scripts')
@endpush

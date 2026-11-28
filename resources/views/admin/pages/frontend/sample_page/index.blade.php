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
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Sample Page</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.page.create') }}"> <i class="fa fa-plus"></i> Add Page </a>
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
                                    <th>Image</th>
                                    <th>Web</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Meta title</th>
                                    <th>Meta keyword</th>
                                    <th>Meta description</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($pages as $page)
                                    @php
                                        $pageImageUrl = str_starts_with((string) $page->image, 'http') ? $page->image : (@App::make('url')->to('/') . $page->image);
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $pageImageUrl }}"
                                                    data-toggle="lightbox">
                                                    <img src="{{ $pageImageUrl }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">
                                            @if($page->web_id == 1) EurasiaSupplies
                                            @elseif($page->web_id == 2) SaversPharma
                                            @elseif($page->web_id == 3) AzanWholesale
                                            @else N/A
                                            @endif
                                        </td>
                                        <td class="">{{ $page->title }}</td></a>
                                        <td class="">{{ $page->slug }}</td>
                                        <td class="">{{ $page->meta_title }}</td>
                                        <td class="">{{ $page->meta_keyword }}</td>
                                        <td class="">{!! Str::of($page->meta_description)->words(25, ' >>>') !!}</td>
                                        <td class="">{!! Str::of($page->description)->words(25, ' >>>') !!}</td>
                                        <td class="text-center">
                                            @if ($page->status == 0)
                                                <a href="{{ route('admin.page.status',[$page->id,1]) }}">
                                                    <i class="fa fa-toggle-off"></i>
                                                </a>
                                            @elseif ($page->status == 1)
                                                <a href="{{ route('admin.page.status',[$page->id,0]) }}">
                                                    <i class="fa fa-toggle-on"></i>
                                                </a>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ route('admin.page.edit', $page->id) }}" class="tip"
                                                    data-original-title="Edit Page"><i class="fa fa-edit"></i>
                                                </a>

                                                <a class="" href="#"
                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $page->id }}').submit(); }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $page->id }}"
                                                    action="{{ route('admin.page.delete', [$page->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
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

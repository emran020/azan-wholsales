@extends('admin.layouts.master')
@section('title')
    Blogs List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">Print Barcodes</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Blog</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="" data-toggle="modal" data-target="#modalBlogADD">
                                    <i class="fa fa-plus"></i> Add Blog </a>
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
                                    <th>Title</th>
                                    <th>Url</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($blogs as $blog)
                                    @php
                                        $blogImageUrl = str_starts_with((string) $blog->image, 'http') ? $blog->image : (@App::make('url')->to('/') . $blog->image);
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ $blogImageUrl }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ $blogImageUrl }}" alt=""
                                                        style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $blog->title }}</td></a>
                                        <td class="">{{ $blog->url }}</td>
                                        <td class="text-center">
                                            @if ($blog->status == 0)
                                                <span onclick="getStufID({{ $blog->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($blog->status == 1)
                                                <span onclick="getStufID({{ $blog->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                {{-- <a href="{{ route('admin.abcdefgh.edit', $blog->id) }}">Test</a> --}}
                                                <a href="" onclick="editBlogModal({{ $blog->id }})"
                                                    data-toggle="modal" data-target="#modalBlogEditForm" class="tip"
                                                    data-original-title="Edit Blog"><i class="fa fa-edit"></i>
                                                </a>

                                                <a class="" href="#"
                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $blog->id }}').submit(); }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $blog->id }}"
                                                    action="{{ route('admin.blogs.destroy', [$blog->id]) }}">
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

        {{-- Start Insert Modal --}}
        <div class="modal fade" id="modalBlogADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Blog</h4>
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
                                <label for="title">Title </label>
                                <input type="text" name="title" id="title" class="form-control validate"
                                    required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="image">Image</label>
                                <input type="file" id="image" name="image" class="form-control">
                            </div>
                            <div class="md-form mb-4">
                                <label for="url">Url</label>
                                <input type="text" name="url" id="url" class="form-control validate"
                                    required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                        </div>

                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary">Add Blog</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}

        {{-- Start Edit Modal --}}
        <div class="modal fade" id="modalBlogEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Edit Blog</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>

                    {{-- Start Update Modal --}}
                    <div id="BlogUpdateFormModal">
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
                    <form action="{{ route('admin.blog.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="blog_id" id="deactive_blog_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to deactivate the blog?</p>
                            <div class="form-group">
                                <label class="checkbox" for="status">
                                    <input type="checkbox" name="status" value="0"  checked> Yes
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
                    <form action="{{ route('admin.blog.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="blog_id" id="active_blog_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to activate the blog?</p>
                            <div class="form-group">
                                <label class="checkbox" for="status">
                                    <input type="checkbox" name="status" value="1"  checked> Yes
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
        function editBlogModal(blogId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.blogs.edit', 'blogId') }}',
                    type: 'GET',
                    data: {
                        id: blogId
                    },

                })

                .done(function(data) {

                    $("#BlogUpdateFormModal").html(data.html);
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

        function getStufID(blogID) {
            // console.log(blogID);
            $('#deactive_blog_id').val(blogID);
            $('#active_blog_id').val(blogID);
        }
    </script>
@endpush

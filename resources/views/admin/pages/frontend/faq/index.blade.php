@extends('admin.layouts.master')
@section('title')
    FAQ List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Forntend</a></li>
                <li class="active">FAQ</li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-question-circle"></i>FAQ</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('faq-create')
                                <li>
                                    <a href="{{ route('admin.faqs.create') }}"> <i class="fa fa-plus"></i> Add FAQ </a>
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
                    <p class="introtext">Active FAQs are shown on the storefront in ascending order of position.</p>
                    @include('admin.alert_message')

                    <ul class="nav nav-tabs" style="margin-bottom:15px;">
                        <li class="{{ isset($storefronts[$webId]) ? '' : 'active' }}">
                            <a href="{{ route('admin.faqs.index') }}">All</a>
                        </li>
                        @foreach ($storefronts as $id => $label)
                            <li class="{{ $webId === $id ? 'active' : '' }}">
                                <a href="{{ route('admin.faqs.index', ['web_id' => $id]) }}">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Web Site</th>
                                    <th>Question (English / বাংলা)</th>
                                    <th>Answer</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($faqs as $faq)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="">{{ $faq->storefront_label }}</td>
                                        <td class="">
                                            {{ $faq->title }}
                                            @if (filled($faq->title_bn) && filled($faq->descriptions_bn))
                                                <br><small class="text-muted">{{ $faq->title_bn }}</small>
                                            @else
                                                {{-- Rows from before Bangla existed, or from azanapi's own admin. --}}
                                                <br><span class="label label-warning">Bangla missing</span>
                                            @endif
                                        </td>
                                        <td class="">{{ \Illuminate\Support\Str::limit(strip_tags($faq->descriptions), 120) }}</td>
                                        <td class="text-center">{{ $faq->position }}</td>
                                        <td class="text-center">
                                            @can('faq-edit')
                                                <a href="javascript:void(0)" title="{{ $faq->status ? 'Inactive' : 'Active' }}"
                                                    onclick="if(confirm('Are you sure you want to {{ $faq->status ? 'inactive' : 'active' }} this FAQ?')) { document.getElementById('faqStatusForm{{ $faq->id }}').submit(); }">
                                                    <i class="fa {{ $faq->status ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                                </a>
                                                <form id="faqStatusForm{{ $faq->id }}"
                                                    action="{{ route('admin.faqs.status', $faq->id) }}" method="post"
                                                    style="display: none;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ $faq->status ? 0 : 1 }}">
                                                </form>
                                            @else
                                                <i class="fa {{ $faq->status ? 'fa-toggle-on text-success' : 'fa-toggle-off text-muted' }}"></i>
                                            @endcan
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @can('faq-edit')
                                                    <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="tip"
                                                        data-original-title="Edit FAQ"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('faq-delete')
                                                    <a class="" href="#"
                                                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $faq->id }}').submit(); }">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                    <form method="POST" id="delete-form-{{ $faq->id }}"
                                                        action="{{ route('admin.faqs.destroy', $faq->id) }}">
                                                        @csrf
                                                        @method('DELETE')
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
    <script>
        $(document).ready(function() {
            // Keep the server's storefront/position order instead of sorting by SL.
            $('#example').DataTable({ order: [] });
        });
    </script>
@endpush

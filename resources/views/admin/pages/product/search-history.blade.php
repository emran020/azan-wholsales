@extends('admin.layouts.master')
@section('title')
    Search History
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Search History</a></li>
                <li class="active">Search History </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::{{ \Request::ip() }} <span class="hidden-sm">( Last login at: 04/11/2021 15:11
                        )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box search-history-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Search History
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.search_history.excel', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.search_history.pdf', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <form id="filter-form" action="{{ route('admin.search.history') }}" method="GET" style="margin-bottom: 20px;">
                        <div class="row">
                            <div class="col-md-2 col-sm-6">
                                <label for="per_page">Per Page</label>
                                <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
                                    <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                    <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                    <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="filter_country">Country</label>
                                <select name="country" id="filter_country" class="form-control" onchange="this.form.submit()">
                                    <option value="">All Countries</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c }}" {{ request('country') == $c ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5 col-sm-8">
                                <label for="filter_search">Search</label>
                                <input type="text" id="filter_search" name="search" class="form-control" placeholder="Search by keyword, IP address, browser..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2 col-sm-4" style="padding-top: 25px;">
                                <button type="submit" class="btn btn-primary" title="Search"><i class="fa fa-search"></i> Search</button>
                                @if(request('search') || request('country') || (request('per_page') && request('per_page') != 50))
                                    <a href="{{ route('admin.search.history') }}" class="btn btn-default" title="Reset"><i class="fa fa-refresh"></i> Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="historyTable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Key Word</th>
                                    <th>IP Address</th>
                                    <th>Country Name</th>
                                    <th>Browser Name</th>
                                    <th>Date & Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td class="text-center">{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                                        <td>{{ $item->search_word }}</td>
                                        <td class="text-center">{{ $item->ip_address }}</td>
                                        <td class="text-center">{{ $item->country_name }}</td>
                                        <td class="text-center">{{ $item->browser_name }}</td>
                                        <td class="text-center">{{ date('d/m/Y H:i a ', strtotime($item->created_at)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                Showing {{ $data->firstItem() ?? 0 }} to {{ $data->lastItem() ?? 0 }} of {{ $data->total() }} entries
                            </div>
                            <div class="text-right col-sm-6 col-md-6">
                                {{ $data->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        $('#image').click(function() {
            html2canvas($('.search-history-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'search-history.jpg';
                    a.click();
                }
            });
        });
    </script>
@endpush

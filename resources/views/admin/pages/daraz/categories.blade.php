@extends('admin.layouts.master')
@section('title') Daraz Category Mapping @endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.daraz.settings') }}">Daraz Integration</a></li>
            <li class="active">Category Mapping</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="height:auto; min-height:50px; padding:12px 20px;">
        <h2 style="float:none; margin:0; padding:0; font-size:18px; font-weight:700;"><i class="fa fa-sitemap" style="border:none; width:auto; height:auto; margin:0 6px 0 0; padding:0;"></i> Daraz Category Mapping</h2>
    </div>
    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')
        @include('admin.pages.daraz._nav')

        {{-- Live Daraz Leaf Category Finder --}}
        <div class="panel panel-info" style="margin-bottom:16px;">
            <div class="panel-heading" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
                <strong><i class="fa fa-search"></i> Find Daraz Leaf Category ID (Live from Daraz API)</strong>
                <button type="button" id="btnRefreshDarazCats" class="btn btn-default btn-xs">
                    <i class="fa fa-refresh"></i> Reload Tree from Daraz
                </button>
            </div>
            <div class="panel-body">
                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    <input type="text" id="darazCatSearch" class="form-control" style="flex:1; min-width:240px; height:34px;"
                           placeholder="Type keyword to search Daraz leaf categories (e.g. skincare, shampoo, soap, cream, vitamin)...">
                    <button type="button" id="btnSearchDarazCats" class="btn btn-info" style="height:34px;">
                        <i class="fa fa-search"></i> Search Daraz Categories
                    </button>
                </div>
                <div id="darazCatStatus" class="text-muted" style="font-size:12px; margin-top:6px;">
                    Click <strong>Search Daraz Categories</strong> to fetch leaf categories from Daraz Bangladesh, then click any result to auto-fill the mapping form below.
                </div>
                <div id="darazCatResults" style="max-height:220px; overflow-y:auto; margin-top:8px; display:none; border:1px solid #e2e8f0; border-radius:4px;"></div>
            </div>
        </div>

        @can('daraz-manage')
        <form method="POST" action="{{ route('admin.daraz.categories.store') }}" class="well well-sm">
            @csrf
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Local Category <small class="text-muted">(Eurasia Active)</small></label>
                    <select id="localCategorySelect" name="local_category_id" class="form-control" style="width:100%;" required>
                        <option value="">-- Search &amp; Select Local Category --</option>
                        @foreach($localCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} (#{{ $cat->id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label>Daraz Leaf Category ID</label>
                    <input type="number" id="inputDarazCatId" name="daraz_category_id" class="form-control" style="height:34px;" placeholder="e.g. 10000123" required>
                </div>
                <div class="col-md-3 form-group">
                    <label>Daraz Category Name (optional)</label>
                    <input type="text" id="inputDarazCatName" name="daraz_category_name" class="form-control" style="height:34px;" placeholder="e.g. Health & Beauty > Skincare">
                </div>
                <div class="col-md-2 form-group" style="padding-top:24px;">
                    <button type="submit" class="btn btn-primary btn-block" style="height:34px;"><i class="fa fa-plus"></i> Save Mapping</button>
                </div>
            </div>
        </form>
        @endcan

        <form method="GET" action="{{ route('admin.daraz.categories') }}"
              style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:10px 14px; margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:8px; flex:1; min-width:260px; max-width:520px;">
                <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control" style="flex:1; height:34px;"
                       placeholder="Search mapped categories by Local Category, Daraz Category ID, or Daraz Name...">
                <button type="submit" class="btn btn-primary" style="height:34px; padding:0 14px;">
                    <i class="fa fa-search"></i> Search
                </button>
                @if(!empty($search))
                    <a href="{{ route('admin.daraz.categories') }}" class="btn btn-default" style="height:34px; line-height:32px; padding:0 12px;">
                        <i class="fa fa-times"></i> Reset
                    </a>
                @endif
            </div>
            <div style="font-size:12px; color:#718096;">
                Total Mapped: <strong>{{ number_format($mappings->total()) }}</strong>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Local Category</th>
                        <th>Daraz Category ID</th>
                        <th>Daraz Category Name</th>
                        <th>Updated</th>
                        @can('daraz-manage')
                        <th style="width:90px;">Action</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse($mappings as $m)
                    <tr>
                        <td>{{ $m->id }}</td>
                        <td>{{ $m->local_category_name ?? ('Category #' . $m->local_category_id) }} <small class="text-muted">(#{{ $m->local_category_id }})</small></td>
                        <td><code>{{ $m->daraz_category_id }}</code></td>
                        <td>{{ $m->daraz_category_name ?? '-' }}</td>
                        <td>{{ $m->updated_at ? $m->updated_at->format('Y-m-d H:i') : '-' }}</td>
                        @can('daraz-manage')
                        <td>
                            <form method="POST" action="{{ route('admin.daraz.categories.delete', $m->id) }}" onsubmit="return confirm('Remove this category mapping?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</button>
                            </form>
                        </td>
                        @endcan
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No category mappings configured yet. Products will use Default Daraz Category ID from Settings.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $mappings->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    if ($.fn.select2) {
        $('#localCategorySelect').select2({
            placeholder: '-- Search & Select Local Category --',
            allowClear: true,
            width: '100%'
        });
    }
});

(function () {
    var treeUrl = @json(route('admin.daraz.categories.daraz-tree'));
    var $input = document.getElementById('darazCatSearch');
    var $status = document.getElementById('darazCatStatus');
    var $results = document.getElementById('darazCatResults');
    var $btnSearch = document.getElementById('btnSearchDarazCats');
    var $btnRefresh = document.getElementById('btnRefreshDarazCats');

    function fetchCategories(refresh) {
        var q = ($input.value || '').trim();
        $status.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Fetching Daraz leaf categories...';
        $results.style.display = 'none';

        var url = treeUrl + '?q=' + encodeURIComponent(q) + (refresh ? '&refresh=1' : '');
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.ok) {
                    $status.innerHTML = '<span class="text-danger">' + (data.message || 'Failed to fetch categories') + '</span>';
                    return;
                }
                $status.innerHTML = 'Showing <strong>' + data.items.length + '</strong> of <strong>' + data.count + '</strong> matching leaf categories (total on Daraz: ' + data.total + '). Click any row to select:';
                if (!data.items.length) {
                    $results.innerHTML = '<div style="padding:10px; color:#718096;">No matching Daraz leaf categories found.</div>';
                    $results.style.display = 'block';
                    return;
                }
                var html = '<table class="table table-condensed table-hover" style="margin:0; font-size:12px;"><tbody>';
                data.items.forEach(function (item) {
                    html += '<tr style="cursor:pointer;" data-id="' + item.id + '" data-path="' + item.path.replace(/"/g, '&quot;') + '">'
                        + '<td style="width:110px;"><code>' + item.id + '</code></td>'
                        + '<td>' + item.path + '</td>'
                        + '<td style="width:70px; text-align:right;"><span class="label label-primary">Select</span></td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
                $results.innerHTML = html;
                $results.style.display = 'block';

                $results.querySelectorAll('tr[data-id]').forEach(function (tr) {
                    tr.addEventListener('click', function () {
                        var idEl = document.getElementById('inputDarazCatId');
                        var nameEl = document.getElementById('inputDarazCatName');
                        if (idEl) idEl.value = tr.getAttribute('data-id');
                        if (nameEl) nameEl.value = tr.getAttribute('data-path');
                        $status.innerHTML = '<span class="text-success"><i class="fa fa-check"></i> Selected Daraz Category <strong>#' + tr.getAttribute('data-id') + '</strong> (' + tr.getAttribute('data-path') + '). Now pick a Local Category and click <strong>Save Mapping</strong>.</span>';
                    });
                });
            })
            .catch(function (err) {
                $status.innerHTML = '<span class="text-danger">Error: ' + err.message + '</span>';
            });
    }

    if ($btnSearch) $btnSearch.addEventListener('click', function () { fetchCategories(false); });
    if ($btnRefresh) $btnRefresh.addEventListener('click', function () { fetchCategories(true); });
    if ($input) {
        $input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                fetchCategories(false);
            }
        });
    }
})();
</script>
@endpush

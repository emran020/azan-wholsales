@extends('admin.layouts.master')
@section('title') AI Skills @endsection

@section('content')
<div class="row"><div class="col-sm-12">
    <ul class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
        <li><a href="#">AI</a></li>
        <li class="active">Skills</li>
    </ul>
</div></div>

<div class="box">
    <div class="box-header" style="padding:16px 20px;">
        <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">AI Skills</h2>
        <small style="color:#718096;">Each skill is one AI job. Prompts are edited here, not deployed.</small>
    </div>
    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')

        <form method="GET" style="margin-bottom:16px; display:flex; gap:10px; max-width:420px;">
            <input type="text" name="keyword" value="{{ $keyword }}" class="form-control" placeholder="Search by key or name">
            <button class="btn btn-default">Search</button>
        </form>

        <table class="table table-bordered">
            <thead style="background:#f8fafc;">
                <tr><th>Key</th><th>Name</th><th>Live version</th><th>Model</th><th>Status</th><th style="width:90px;"></th></tr>
            </thead>
            <tbody>
            @forelse($skills as $skill)
                @php($live = $skill->publishedVersion)
                <tr>
                    <td><code>{{ $skill->key }}</code></td>
                    <td>{{ $skill->name }}<br><small style="color:#718096;">{{ $skill->description }}</small></td>
                    <td>{{ $live ? 'v'.$live->version : '—' }}</td>
                    <td>{{ $live?->model ?? '—' }}</td>
                    <td>
                        @if(! $skill->is_active)
                            <span class="label label-default">Inactive</span>
                        @elseif($live)
                            <span class="label label-success">Live</span>
                        @else
                            <span class="label label-warning">No published version</span>
                        @endif
                    </td>
                    <td><a href="{{ route('admin.ai.skills.show', $skill->id) }}" class="btn btn-xs btn-primary">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; color:#718096;">No skills yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $skills->links() }}
    </div>
</div>
@endsection

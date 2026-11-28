@extends('admin.layouts.master')
@section('title') AI Drafts @endsection

@section('content')
<div class="row"><div class="col-sm-12">
    <ul class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
        <li><a href="#">AI</a></li>
        <li class="active">Drafts</li>
    </ul>
</div></div>

<div class="box">
    <div class="box-header" style="padding:16px 20px;">
        <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">AI Drafts</h2>
        <small style="color:#718096;">Nothing the model writes reaches a live field until someone approves it here.</small>
    </div>
    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')

        <div style="margin-bottom:16px;">
            @foreach(['pending' => 'Pending ('.$pendingCount.')', 'approved' => 'Approved', 'rejected' => 'Rejected', 'failed' => 'Failed'] as $key => $label)
                <a href="{{ route('admin.ai.drafts.index', ['status' => $key]) }}"
                   class="btn btn-xs {{ $status === $key ? 'btn-primary' : 'btn-default' }}">{{ $label }}</a>
            @endforeach
        </div>

        <table class="table table-bordered">
            <thead style="background:#f8fafc;">
                <tr><th style="width:150px;">Record</th><th style="width:130px;">Field</th><th>Generated text</th><th style="width:180px;">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($drafts as $draft)
                <tr>
                    <td>
                        <small style="color:#718096;">{{ class_basename($draft->subject_type) }}</small><br>
                        #{{ $draft->subject_id }}<br>
                        <small style="color:#718096;">{{ $draft->created_at?->diffForHumans() }}</small>
                    </td>
                    <td><code>{{ $draft->field }}</code><br><small style="color:#718096;">{{ $draft->skill_key }}</small></td>
                    <td>
                        @if($draft->needsHuman())
                            <span class="label label-warning">NEEDS_HUMAN</span>
                            <div style="font-size:12.5px; color:#8a5d06; margin-top:6px;">
                                The model judged the product data too thin for a safe summary. Write this one by hand.
                            </div>
                        @elseif($draft->status === 'failed')
                            <span style="color:#b4341f; font-size:12.5px;">{{ $draft->note }}</span>
                        @else
                            <div style="white-space:pre-wrap;">{{ $draft->content }}</div>
                        @endif

                        @if($draft->status === 'approved' && filled($draft->previous_content))
                            <details style="margin-top:8px;">
                                <summary style="font-size:12px; color:#718096; cursor:pointer;">Replaced text</summary>
                                <div style="font-size:12.5px; color:#718096; white-space:pre-wrap;">{{ $draft->previous_content }}</div>
                            </details>
                        @endif
                    </td>
                    <td>
                        @if($draft->isPending())
                            @can('ai-text-approve')
                                @unless($draft->needsHuman())
                                <form method="POST" action="{{ route('admin.ai.drafts.approve', $draft->id) }}" style="display:inline; margin:0;">
                                    @csrf<button class="btn btn-xs btn-success">Approve</button>
                                </form>
                                @endunless
                                <form method="POST" action="{{ route('admin.ai.drafts.reject', $draft->id) }}" style="display:inline; margin:0 0 0 4px;">
                                    @csrf<button class="btn btn-xs btn-danger">Reject</button>
                                </form>
                            @else
                                <small style="color:#718096;">Needs ai-text-approve</small>
                            @endcan
                        @else
                            <span class="label label-{{ $draft->status === 'approved' ? 'success' : 'default' }}">{{ $draft->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#718096;">Nothing here.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $drafts->links() }}
    </div>
</div>
@endsection

@extends('admin.layouts.master')
@section('title') {{ $skill->name }} @endsection

@section('content')
@php($live = $skill->versions->firstWhere('is_published', true))
@php($latest = $skill->versions->first())

<div class="row"><div class="col-sm-12">
    <ul class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
        <li><a href="{{ route('admin.ai.skills.index') }}">AI Skills</a></li>
        <li class="active">{{ $skill->name }}</li>
    </ul>
</div></div>

<div class="box">
    <div class="box-header" style="padding:16px 20px;">
        <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">{{ $skill->name }}</h2>
        <small style="color:#718096;"><code>{{ $skill->key }}</code> — {{ $skill->description }}</small>
    </div>
    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')

        @if($errors->any())
        <div class="alert alert-danger"><ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul></div>
        @endif

        {{-- Preview result --}}
        @if(session('preview'))
        @php($p = session('preview'))
        <div style="border:1px solid {{ $p['status'] === 'success' ? '#3f7d3a' : '#b4341f' }}; border-radius:8px; margin-bottom:20px;">
            <div style="background:#f8fafc; padding:10px 14px; font-weight:600; font-size:13px;">
                Preview — {{ $p['status'] }} · {{ $p['model'] }} · {{ $p['tokens'] }} tokens · {{ $p['latency'] }}ms
            </div>
            <div style="padding:14px;">
                <div style="font-size:12px; color:#718096; margin-bottom:6px;">Input: {{ $p['input'] }}</div>
                <pre style="white-space:pre-wrap; margin:0;">{{ $p['status'] === 'success' ? $p['text'] : $p['error'] }}</pre>
            </div>
        </div>
        @endif

        {{-- Versions --}}
        <h4 style="font-size:15px; font-weight:700;">Versions</h4>
        <table class="table table-bordered">
            <thead style="background:#f8fafc;">
                <tr><th style="width:70px;">Version</th><th>Provider / model</th><th>Effort</th><th>Max tokens</th><th>Status</th><th style="width:150px;"></th></tr>
            </thead>
            <tbody>
            @foreach($skill->versions as $v)
                <tr>
                    <td>v{{ $v->version }}</td>
                    <td>{{ $v->provider_key ?? 'default provider' }} / <code>{{ $v->model }}</code></td>
                    <td>{{ $v->effort ?? '—' }}</td>
                    <td>{{ $v->max_tokens }}</td>
                    <td>
                        @if($v->is_published)
                            <span class="label label-success">Live</span>
                        @else
                            <span class="label label-default">Draft</span>
                        @endif
                    </td>
                    <td>
                        @can('ai-skill-edit')
                        @unless($v->is_published)
                        <div style="display:flex; gap:6px;">
                            <form method="POST" action="{{ route('admin.ai.skills.publish', [$skill->id, $v->id]) }}" style="margin:0;">
                                @csrf<button class="btn btn-xs btn-success">Publish</button>
                            </form>
                            {{-- The live version has no delete button: removing it
                                 would leave the skill with nothing to run. --}}
                            <form method="POST" action="{{ route('admin.ai.skills.versions.destroy', [$skill->id, $v->id]) }}" style="margin:0;"
                                  onsubmit="return confirm('Delete version v{{ $v->version }}? This cannot be undone.');">
                                @csrf @method('DELETE')<button class="btn btn-xs btn-danger">Delete</button>
                            </form>
                        </div>
                        @endunless
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{-- Preview form --}}
        @can('ai-skill-edit')
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin:20px 0;">
            <h4 style="font-size:14px; font-weight:700; margin-top:0;">Try the live version</h4>
            <form method="POST" action="{{ route('admin.ai.skills.preview', $skill->id) }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
                @csrf
                <div style="flex:1; min-width:260px;">
                    <textarea name="sample_input" rows="2" class="form-control skip" placeholder="Sample input, e.g. Product: Napa 500mg, brand Beximco">{{ old('sample_input') }}</textarea>
                </div>
                <button class="btn btn-primary">Run preview</button>
            </form>
            <small style="color:#718096;">Runs the published version and records the cost like any other call.</small>
        </div>

        {{-- New version --}}
        <h4 style="font-size:15px; font-weight:700;">New version</h4>
        <div style="background:#faf1de; border:1px solid #d9a63f; border-radius:8px; padding:10px 14px; margin-bottom:14px; font-size:12.5px; color:#8a5d06;">
            Saving always creates a new version. Published prompts are never edited in place — the system prompt is the cached prefix, and changing it would throw away every cache hit.
        </div>
        <form method="POST" action="{{ route('admin.ai.skills.versions.store', $skill->id) }}">
            @csrf
            <div class="row">
                <div class="col-sm-3">
                    <label style="font-size:12px; font-weight:600;">Provider</label>
                    <select name="provider_key" id="skill-provider" class="form-control">
                        <option value="">Use default provider{{ $defaultProviderKey ? ' ('.$defaultProviderKey.')' : '' }}</option>
                        @foreach($providers as $p)
                            <option value="{{ $p->key }}" @selected(old('provider_key', $latest?->provider_key) === $p->key)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <label style="font-size:12px; font-weight:600;">Model</label>
                    {{-- Filled by the script below from the provider's own
                         catalogue, and refilled whenever the provider changes. --}}
                    <select name="model" id="skill-model" class="form-control"></select>
                    <input type="text" name="custom_model" id="skill-model-custom" class="form-control"
                           style="display:none; margin-top:6px;" placeholder="exact model id">
                    <small id="skill-model-note" style="display:none; color:#8a5d06;"></small>
                </div>
                <div class="col-sm-3">
                    <label style="font-size:12px; font-weight:600;">Effort</label>
                    <select name="effort" class="form-control">
                        <option value="">—</option>
                        @foreach(['low','medium','high','xhigh','max'] as $e)
                            <option value="{{ $e }}" @selected(old('effort', $latest?->effort) === $e)>{{ $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <label style="font-size:12px; font-weight:600;">Max tokens</label>
                    <input type="number" name="max_tokens" class="form-control" value="{{ old('max_tokens', $latest?->max_tokens ?? 1024) }}">
                </div>
            </div>
            <div style="margin-top:12px;">
                <label style="font-size:12px; font-weight:600;">System prompt</label>
                <textarea name="system_prompt" rows="18" class="form-control skip" style="font-family:monospace; font-size:12.5px; white-space:pre;">{{ old('system_prompt', $latest?->system_prompt) }}</textarea>
            </div>
            <div style="margin-top:12px;">
                <label style="font-size:12px; font-weight:600;">Guardrails (notes for humans)</label>
                <input type="text" name="guardrails" class="form-control" value="{{ old('guardrails', $latest?->guardrails) }}">
            </div>
            <div style="margin-top:14px;">
                <label style="font-weight:normal;"><input type="checkbox" name="publish" value="1"> Publish immediately</label>
                <button type="submit" class="btn btn-primary" style="margin-left:12px;">Save version</button>
            </div>
        </form>
        @endcan
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var MODELS  = @json($modelsByProvider);
    var DEFAULT = @json($defaultProviderKey);
    var SAVED   = @json(old('model', $latest?->model));

    var providerEl = document.getElementById('skill-provider');
    var modelEl    = document.getElementById('skill-model');
    var customEl   = document.getElementById('skill-model-custom');
    var noteEl     = document.getElementById('skill-model-note');

    if (!providerEl || !modelEl) return;

    /** An empty provider means "whichever is default", so show that one's list. */
    function listFor(key) {
        return MODELS[key || DEFAULT] || [];
    }

    /**
     * @param preferred      which model to select if the new list has it
     * @param keepUnlisted   whether a model the list does not have survives
     */
    function render(preferred, keepUnlisted) {
        var models = listFor(providerEl.value).slice();
        var wanted = preferred;

        modelEl.innerHTML = '';

        if (wanted && models.indexOf(wanted) === -1) {
            if (keepUnlisted) {
                // First paint: the saved model stays selectable even when the
                // vendor does not list it, because dropping it here would
                // silently rewrite what this skill runs on.
                models = [wanted].concat(models);
            } else {
                // A deliberate provider change: carrying a model from the old
                // vendor across is never what was meant.
                wanted = models[0] || '';
            }
        }

        models.forEach(function (model) {
            var option = document.createElement('option');
            option.value = model;
            option.textContent = model;
            option.selected = model === wanted;
            modelEl.appendChild(option);
        });

        var custom = document.createElement('option');
        custom.value = '__custom__';
        custom.textContent = 'Custom…';
        modelEl.appendChild(custom);

        toggleCustom();
        warn();
    }

    function toggleCustom() {
        var isCustom = modelEl.value === '__custom__';
        customEl.style.display = isCustom ? 'block' : 'none';
        if (!isCustom) customEl.value = '';
        else customEl.focus();
    }

    /**
     * The chosen model is only sent as written when this skill pins a
     * provider. Left on the default, a provider that does not serve the model
     * gets its own default instead — worth saying here rather than leaving it
     * to be discovered in the usage log.
     */
    function warn() {
        var key = providerEl.value || DEFAULT;
        var known = listFor(key);
        var model = modelEl.value;

        if (!model || model === '__custom__' || known.length === 0 || known.indexOf(model) !== -1) {
            noteEl.style.display = 'none';
            return;
        }

        noteEl.style.display = 'block';
        noteEl.textContent = key + ' does not list this model'
            + (providerEl.value ? '. Calls will fail unless the id is right.'
                                : ', so calls will fall back to its own default model.');
    }

    providerEl.addEventListener('change', function () { render(modelEl.value, false); });
    modelEl.addEventListener('change', function () { toggleCustom(); warn(); });

    render(SAVED, true);
})();
</script>
@endpush

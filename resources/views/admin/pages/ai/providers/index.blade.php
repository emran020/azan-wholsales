@extends('admin.layouts.master')
@section('title') AI Providers @endsection

@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="#">AI</a></li>
            <li class="active">Providers</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="background:linear-gradient(135deg,#1f5c4a 0%,#5fbfa0 100%); border-radius:8px; padding:8px 12px; display:inline-flex;">
                <i class="fa fa-magic" style="color:#fff; font-size:18px;"></i>
            </div>
            <div>
                <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">AI Providers</h2>
                <small style="color:#718096;">Choose a vendor, store its key, and switch AI on or off.</small>
            </div>
        </div>

        @can('ai-settings-edit')
        <form method="POST" action="{{ route('admin.ai.settings.toggle') }}" style="margin:0;">
            @csrf
            <button type="submit"
                style="border:none; border-radius:8px; padding:10px 20px; font-size:13px; font-weight:700; cursor:pointer; color:#fff;
                       background:{{ $aiEnabled ? 'linear-gradient(135deg,#3f7d3a,#5fbfa0)' : 'linear-gradient(135deg,#8a94a6,#aab3c0)' }};">
                <i class="fa fa-power-off"></i>
                AI is {{ $aiEnabled ? 'ON' : 'OFF' }} — click to turn {{ $aiEnabled ? 'off' : 'on' }}
            </button>
        </form>
        @endcan
    </div>

    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')

        {{--
            A standing summary, not a flash message: the page's alerts fade
            after ten seconds, which is how "nothing happened" looks when a
            click was in fact refused. This stays until the cause is fixed.
        --}}
        @php($blocked = $aiEnabled && $usableCount === 0)
        <div style="border-radius:8px; padding:12px 16px; margin-bottom:20px; font-size:13px;
                    background:{{ $blocked ? '#faf1de' : ($aiEnabled ? '#eef8f2' : '#f1f3f6') }};
                    border:1px solid {{ $blocked ? '#d9a63f' : ($aiEnabled ? '#5fbfa0' : '#cbd2dc') }};
                    color:{{ $blocked ? '#8a5d06' : ($aiEnabled ? '#1f5c4a' : '#4a5568') }};">
            @if($blocked)
                <strong>AI is on, but nothing can run yet.</strong>
                No provider is both enabled and holding an API key, so every call is refused before it reaches a vendor.
                Save a key below, then press <em>Enable</em> on that row.
            @elseif($aiEnabled)
                <strong>AI is on.</strong>
                {{ $usableCount }} {{ \Illuminate\Support\Str::plural('provider', $usableCount) }} ready.
                Default: <code>{{ $defaultProvider ?: 'none' }}</code>.
            @else
                <strong>AI is switched off.</strong>
                No feature will call a model, whatever is configured below.
                {{ $usableCount }} {{ \Illuminate\Support\Str::plural('provider', $usableCount) }} would be ready once it is on.
            @endif
        </div>

        {{-- Default provider --}}
        @can('ai-settings-edit')
        <form method="POST" action="{{ route('admin.ai.settings.default-provider') }}"
              style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin-bottom:20px; display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
            @csrf
            <div style="flex:1; min-width:220px;">
                <label style="display:block; font-size:12px; font-weight:600; color:#4a5568; margin-bottom:6px;">Default provider</label>
                <select name="default_provider" class="form-control" style="height:38px;">
                    @foreach($providers as $p)
                        <option value="{{ $p->key }}" @selected($defaultProvider === $p->key)>
                            {{ $p->name }}{{ $p->isUsable() ? '' : ' — not usable yet' }}
                        </option>
                    @endforeach
                </select>
                <small style="color:#718096;">Used when a skill does not pin a provider of its own.</small>
            </div>
            <button type="submit" class="btn btn-primary" style="height:38px;">Save</button>
        </form>
        @endcan

        {{--
            Every form lives outside the table and each control points at one
            by id. A <form> wrapping a <tr> is not valid HTML: the parser
            hoists it out of the table, and which controls stay attached to it
            then varies by browser.
        --}}
        @can('ai-provider-edit')
        <div style="display:none;">
            @foreach($providers as $provider)
                <form id="ai-provider-save-{{ $provider->id }}" method="POST"
                      action="{{ route('admin.ai.providers.update', $provider->id) }}">@csrf @method('PUT')</form>
                <form id="ai-provider-toggle-{{ $provider->id }}" method="POST"
                      action="{{ route('admin.ai.providers.toggle', $provider->id) }}">@csrf</form>
                <form id="ai-provider-verify-{{ $provider->id }}" method="POST"
                      action="{{ route('admin.ai.providers.verify', $provider->id) }}">@csrf</form>
                <form id="ai-provider-models-{{ $provider->id }}" method="POST"
                      action="{{ route('admin.ai.providers.models.refresh', $provider->id) }}">@csrf</form>
            @endforeach
        </div>
        @endcan

        {{-- Providers --}}
        <div style="overflow-x:auto;">
        <table class="table table-bordered" style="min-width:980px;">
            <thead style="background:#f8fafc;">
                <tr>
                    <th style="width:190px;">Provider</th>
                    <th style="width:210px;">API key</th>
                    <th style="width:260px;">Default model</th>
                    <th>Base URL</th>
                    <th style="width:110px;">Status</th>
                    <th style="width:90px;">Save</th>
                </tr>
            </thead>
            <tbody>
            @foreach($providers as $provider)
                @php($formId = 'ai-provider-save-'.$provider->id)
                @php($models = $provider->modelOptions())
                <tr>
                    <td>
                        <strong>{{ $provider->name }}</strong><br>
                        <small style="color:#718096;">{{ $provider->key }} · {{ $provider->driver }}</small>
                        @if($provider->hasFreeTier())
                            <br><span class="label label-info" style="font-size:10px;">free tier</span>
                        @endif
                    </td>
                    <td>
                        <input type="password" name="api_key" class="form-control" autocomplete="new-password"
                               form="{{ $formId }}"
                               placeholder="{{ $provider->maskedKey() }}"
                               @cannot('ai-provider-edit') disabled @endcannot>
                        @if($provider->usesDefaultKey())
                            <small style="color:#1f5c4a;">Using the key from this deployment's environment.</small>
                        @elseif($provider->hasKey())
                            <small style="color:#718096;">Leave blank to keep the stored key.</small>
                        @elseif($provider->consoleUrl())
                            <small style="color:#718096;">
                                No key yet —
                                <a href="{{ $provider->consoleUrl() }}" target="_blank" rel="noopener noreferrer">get one{{ $provider->hasFreeTier() ? ' free' : '' }}</a>
                            </small>
                        @endif
                    </td>
                    <td>
                        {{-- A dropdown of everything this vendor offers, with
                             a free-text escape hatch for a model released
                             after this list was last refreshed. --}}
                        <select name="default_model" class="form-control js-ai-model" form="{{ $formId }}"
                                data-custom="#ai-custom-model-{{ $provider->id }}"
                                @cannot('ai-provider-edit') disabled @endcannot>
                            @foreach($models as $model)
                                <option value="{{ $model }}" @selected($provider->default_model === $model)>{{ $model }}</option>
                            @endforeach
                            <option value="__custom__">Custom…</option>
                        </select>
                        <input type="text" id="ai-custom-model-{{ $provider->id }}" name="custom_model"
                               class="form-control" form="{{ $formId }}" style="display:none; margin-top:6px;"
                               placeholder="exact model id"
                               @cannot('ai-provider-edit') disabled @endcannot>
                        <small style="color:#718096;">
                            {{ count($models) }} {{ \Illuminate\Support\Str::plural('model', count($models)) }}
                            @if($provider->hasLiveModels())
                                · live from {{ $provider->key }}
                            @else
                                · shipped list, press Refresh models for the vendor's own
                            @endif
                        </small>
                    </td>
                    <td>
                        <input type="text" name="base_url" class="form-control" form="{{ $formId }}"
                               value="{{ old('base_url', $provider->base_url) }}" placeholder="driver default"
                               @cannot('ai-provider-edit') disabled @endcannot>
                    </td>
                    <td>
                        @if($provider->isUsable())
                            <span class="label label-success">Enabled</span>
                        @elseif($provider->is_enabled)
                            <span class="label label-warning">No key</span>
                        @else
                            <span class="label label-default">Disabled</span>
                        @endif
                    </td>
                    <td>
                        @can('ai-provider-edit')
                        <button type="submit" form="{{ $formId }}" class="btn btn-xs btn-primary">Save</button>
                        @endcan
                    </td>
                </tr>
                @can('ai-provider-edit')
                <tr>
                    <td colspan="6" style="background:#fbfbfa; padding:8px 12px;">
                        <button type="submit" form="ai-provider-toggle-{{ $provider->id }}"
                                class="btn btn-xs {{ $provider->is_enabled ? 'btn-warning' : 'btn-success' }}">
                            {{ $provider->is_enabled ? 'Disable' : 'Enable' }}
                        </button>
                        <button type="submit" form="ai-provider-verify-{{ $provider->id }}"
                                class="btn btn-xs btn-default" style="margin-left:6px;">Test connection</button>
                        <button type="submit" form="ai-provider-models-{{ $provider->id }}"
                                class="btn btn-xs btn-default" style="margin-left:6px;">Refresh models</button>
                    </td>
                </tr>
                @endcan
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

<script>
    // "Custom…" swaps the dropdown for a free-text box. The select still
    // submits __custom__; the request swaps in the typed value.
    $(function () {
        $('.js-ai-model').on('change', function () {
            var custom = $($(this).data('custom'));
            if ($(this).val() === '__custom__') {
                custom.show().trigger('focus');
            } else {
                custom.hide().val('');
            }
        });
    });
</script>
@endsection

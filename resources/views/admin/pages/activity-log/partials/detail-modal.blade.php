@php
    $oldValues = $log->oldValues();
    $newValues = $log->newValues();
    $extraValues = $log->extraValues();
    $metaValues = $log->metaValues();
    $diffKeys = array_values(array_unique(array_merge(array_keys($oldValues), array_keys($newValues))));

    $formatValue = static function ($value): string {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (is_array($value) || is_object($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        return (string) $value;
    };
@endphp

<div class="row" style="margin-bottom: 15px;">
    <div class="col-sm-6">
        <table class="table table-condensed table-bordered" style="margin-bottom: 0;">
            <tr>
                <th style="width: 130px;">Log ID</th>
                <td>#{{ $log->id }}</td>
            </tr>
            <tr>
                <th>Module / Event</th>
                <td>
                    <span class="label label-default">{{ $log->log_name ?: 'default' }}</span>
                    <span class="label label-info">{{ $log->event ?: 'logged' }}</span>
                </td>
            </tr>
            <tr>
                <th>Subject</th>
                <td>
                    <code>{{ $log->subjectLabel() }}</code>
                    @if ($log->subject_type)
                        <br><small class="text-muted">{{ $log->subject_type }}</small>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Timestamp</th>
                <td>{{ $log->created_at?->format('d M Y, h:i:s A') }}</td>
            </tr>
        </table>
    </div>

    <div class="col-sm-6">
        <table class="table table-condensed table-bordered" style="margin-bottom: 0;">
            <tr>
                <th style="width: 130px;">Performed By</th>
                <td>
                    @if ($log->causer)
                        <strong>{{ $log->causer->name }}</strong> ({{ $log->causer->email }})
                    @else
                        <span class="text-muted">System / Guest</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>IP / Method</th>
                <td>
                    {{ $metaValues['ip'] ?? '—' }}
                    @if (! empty($metaValues['method']))
                        <span class="label label-default">{{ $metaValues['method'] }}</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Route / Source</th>
                <td>
                    {{ $metaValues['route'] ?? ($metaValues['source'] ?? '—') }}
                </td>
            </tr>
            <tr>
                <th>Batch UUID</th>
                <td>
                    @if ($log->batch_uuid)
                        <a href="{{ route('admin.activity-logs.index', ['batch_uuid' => $log->batch_uuid]) }}">
                            <code>{{ $log->batch_uuid }}</code>
                        </a>
                    @else
                        —
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="well well-sm" style="margin-bottom: 15px;">
    <strong>Description:</strong> {{ $log->description }}
    @if (! empty($metaValues['url']))
        <br><small class="text-muted"><strong>URL:</strong> {{ $metaValues['url'] }}</small>
    @endif
</div>

@if (count($diffKeys) > 0)
    <h5 style="font-weight: bold; margin-top: 10px;"><i class="fa fa-exchange"></i> Field Changes</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-condensed">
            <thead>
                <tr>
                    <th style="width: 25%;">Field</th>
                    <th style="width: 37.5%;">Old Value</th>
                    <th style="width: 37.5%;">New Value</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($diffKeys as $key)
                    <tr>
                        <td><code>{{ $key }}</code></td>
                        <td style="word-break: break-word; background: #fff5f5;">
                            {{ array_key_exists($key, $oldValues) ? $formatValue($oldValues[$key]) : '—' }}
                        </td>
                        <td style="word-break: break-word; background: #f0fff4;">
                            {{ array_key_exists($key, $newValues) ? $formatValue($newValues[$key]) : '—' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if (count($extraValues) > 0)
    <h5 style="font-weight: bold; margin-top: 10px;"><i class="fa fa-info-circle"></i> Event Context</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-condensed">
            <thead>
                <tr>
                    <th style="width: 30%;">Key</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($extraValues as $key => $value)
                    <tr>
                        <td><code>{{ $key }}</code></td>
                        <td style="word-break: break-word;">{{ $formatValue($value) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if ($batchLogs->isNotEmpty())
    <h5 style="font-weight: bold; margin-top: 10px;">
        <i class="fa fa-link"></i> Other Actions in Same Request Batch ({{ $batchLogs->count() }})
    </h5>
    <ul class="list-group" style="margin-bottom: 0;">
        @foreach ($batchLogs as $related)
            <li class="list-group-item">
                <span class="label label-default">{{ $related->log_name }}</span>
                <span class="label label-info">{{ $related->event }}</span>
                {{ $related->description }}
                <span class="pull-right text-muted">#{{ $related->id }}</span>
            </li>
        @endforeach
    </ul>
@endif

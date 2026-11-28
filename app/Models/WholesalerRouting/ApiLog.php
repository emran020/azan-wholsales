<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    public const DIRECTION_INBOUND = 'INBOUND';
    public const DIRECTION_OUTBOUND = 'OUTBOUND';

    public $timestamps = false;

    protected $table = 'api_logs';

    protected $fillable = [
        'direction',
        'channel',
        'actor_id',
        'correlation_id',
        'method',
        'endpoint',
        'request_headers',
        'request_payload',
        'response_payload',
        'status_code',
        'execution_time_ms',
        'created_at',
    ];

    protected $casts = [
        'request_headers' => 'array',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'status_code' => 'integer',
        'execution_time_ms' => 'integer',
        'created_at' => 'datetime',
    ];

    public function getConnectionName(): ?string
    {
        return config('wholesaler-routing.api_logs.connection')
            ?: config('activitylog.database_connection')
            ?: config('database.default');
    }
}

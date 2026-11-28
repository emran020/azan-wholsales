<?php

declare(strict_types=1);

namespace App\Models\Ai;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiRequest extends Model
{
    protected $fillable = [
        'uuid', 'feature', 'ai_skill_id', 'ai_skill_version_id', 'user_id',
        'subject_type', 'subject_id', 'provider', 'model', 'effort',
        'input_tokens', 'output_tokens', 'cache_read_tokens', 'cache_creation_tokens',
        'cost_usd', 'latency_ms', 'status', 'stop_reason', 'error_code', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'input_tokens' => 'integer',
            'output_tokens' => 'integer',
            'cache_read_tokens' => 'integer',
            'cache_creation_tokens' => 'integer',
            'latency_ms' => 'integer',
            'cost_usd' => 'decimal:6',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(AiSkill::class, 'ai_skill_id');
    }
}

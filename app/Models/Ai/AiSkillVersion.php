<?php

declare(strict_types=1);

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Immutable once published — the system prompt is the cached prefix, so
 * editing it in place would silently invalidate every cache hit.
 */
class AiSkillVersion extends Model
{
    protected $fillable = [
        'ai_skill_id', 'version', 'provider_key', 'model', 'effort', 'max_tokens',
        'system_prompt', 'output_schema', 'guardrails',
        'is_published', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'output_schema' => 'array',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'max_tokens' => 'integer',
            'version' => 'integer',
        ];
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(AiSkill::class, 'ai_skill_id');
    }
}

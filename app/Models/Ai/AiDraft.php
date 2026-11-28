<?php

declare(strict_types=1);

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AiDraft extends Model
{
    protected $fillable = [
        'subject_type', 'subject_id', 'field', 'content', 'previous_content',
        'status', 'skill_key', 'ai_request_id', 'generated_by',
        'reviewed_by', 'reviewed_at', 'note',
    ];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * The model is told to answer NEEDS_HUMAN when the data will not support a
     * safe factual summary; such a draft must never be approvable.
     */
    public function needsHuman(): bool
    {
        return trim((string) $this->content) === 'NEEDS_HUMAN';
    }
}

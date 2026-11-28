<?php

declare(strict_types=1);

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AiSkill extends Model
{
    protected $fillable = ['key', 'name', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function versions(): HasMany
    {
        return $this->hasMany(AiSkillVersion::class)->orderByDesc('version');
    }

    /** The version a run should use. */
    public function publishedVersion(): HasOne
    {
        return $this->hasOne(AiSkillVersion::class)
            ->where('is_published', true)
            ->latestOfMany('version');
    }
}

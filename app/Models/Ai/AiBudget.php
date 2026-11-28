<?php

declare(strict_types=1);

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;

class AiBudget extends Model
{
    protected $fillable = ['scope', 'scope_key', 'period', 'limit_usd', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}

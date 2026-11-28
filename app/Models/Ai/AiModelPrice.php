<?php

declare(strict_types=1);

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;

class AiModelPrice extends Model
{
    protected $fillable = [
        'provider', 'model', 'input_per_mtok', 'output_per_mtok',
        'cache_read_per_mtok', 'cache_write_per_mtok', 'effective_from',
    ];

    protected function casts(): array
    {
        return ['effective_from' => 'date'];
    }
}

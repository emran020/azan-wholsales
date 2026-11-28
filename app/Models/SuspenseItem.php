<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuspenseItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [''];

    public function suspense(): BelongsTo
    {
        return $this->belongsTo(Suspense::class, 'suspense_id');
    }
}

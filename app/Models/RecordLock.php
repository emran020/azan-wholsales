<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecordLock extends Model
{
    protected $guarded = [];

    protected $casts = [
        'locked_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}

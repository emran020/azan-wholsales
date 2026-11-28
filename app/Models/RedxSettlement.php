<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class RedxSettlement extends Model
{
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(RedxSettlementItem::class);
    }

    public function created_by_user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

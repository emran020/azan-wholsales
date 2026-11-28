<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerAddress extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $guarded = [];

    public function division():BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
    public function district():BelongsTo
    {
        return $this->belongsTo(District::class);
    }
    public function area():BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}

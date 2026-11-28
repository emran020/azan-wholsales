<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function productReceiveds(): HasMany
    {
        return $this->hasMany(ProductReceived::class);
    }
}

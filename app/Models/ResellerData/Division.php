<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Division extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function product_order(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }
}

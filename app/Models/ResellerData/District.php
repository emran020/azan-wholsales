<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    use SoftDeletes;
    use HasFactory;

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }
    public function product_order(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }
}

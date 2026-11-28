<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductColor extends Model
{
    use SoftDeletes;
    use HasFactory;

    public function product(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaxRate extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function product_order(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }
    public function product_order(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function scopeWithFilters($query, $keyword)
    {
        return $query->when($keyword, function ($query) use ($keyword) {
            $query->where('district_name', 'LIKE', "%$keyword%")
            ->orWhere('bn_name', 'LIKE', "%$keyword%");
        });
    }
}

<?php

namespace App\Models\ResellerData;

use App\Models\ResellerData\Brand;
use App\Models\ResellerData\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function subcategories(): HasMany
    {
        return $this->hasMany('App\Models\ResellerData\Category', 'parent_id');
    }
    public function parent()
    {
        return $this->belongsTo('App\Models\ResellerData\Category', 'parent_id');
    }
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(Brand::class);
    }
    

    public function scopeWithFilters($query, $category)
    {
        // \Log::info($category);

        return $query->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            });
    }
}

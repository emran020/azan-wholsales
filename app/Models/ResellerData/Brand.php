<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ResellerData\Category;

class Brand extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function categories(): belongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeWithFilters($query, $keyword)
    {
        // \Log::info($brand);
        if ($keyword=='#') {
            return $query->where('brand_name','regexp', '\'^[0-9]+\'');
        }else{
            return $query->where('brand_name','like', $keyword.'%');
        } 
       
           
    }
}

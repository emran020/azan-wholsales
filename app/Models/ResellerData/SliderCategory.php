<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderCategory extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    
}
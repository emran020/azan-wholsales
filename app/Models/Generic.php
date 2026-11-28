<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Generic extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_controlled' => 'boolean',
        'is_antibiotics' => 'boolean',
        'supervised_at' => 'datetime',
        'modified_at' => 'datetime',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_generic', 'generic_id', 'category_id')
            ->withTimestamps();
    }
}

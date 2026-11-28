<?php

namespace App\Models;

use App\Models\Brand;
use App\Models\Product;
use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes, HasFactory, HasS3Upload;
    protected $guarded = [];

    /**
     * S3 replacement for the legacy `use File;` local-disk uploads in
     * CategoryController. Sizes match the original Intervention resize
     * calls. `special_category_image` is uploaded from two different
     * places with two different historical sizes (the main category
     * form: 1550x400, the separate "Special Category" quick-edit modal:
     * 152x150) into the same column — both are kept as tagged variants
     * so neither is lost; nothing currently reads this field though
     * (commented out in every app's CategoryResource).
     */
    protected array $uploadFields = [
        'cover_photo' => [
            'multiple' => false,
            'folder' => 'public/categories/{id}/cover',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'cover_photo' => ['width' => 360, 'height' => 400],
            ],
        ],
        'banner_photo' => [
            'multiple' => false,
            'folder' => 'public/categories/{id}/banner',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'banner_photo' => ['width' => 1550, 'height' => 400],
            ],
        ],
        'special_category_image' => [
            'multiple' => false,
            'folder' => 'public/categories/{id}/special',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'banner' => ['width' => 1550, 'height' => 400],
                'tile' => ['width' => 152, 'height' => 150],
            ],
        ],
    ];

    /**
     * Stay plain string attributes for every existing consumer: signed S3
     * URL once migrated, legacy raw column value until then.
     */
    public function getCoverPhotoAttribute($value)
    {
        return $this->getFileUrl('cover_photo') ?? $value;
    }

    public function getBannerPhotoAttribute($value)
    {
        return $this->getFileUrl('banner_photo') ?? $value;
    }

    public function getSpecialCategoryImageAttribute($value)
    {
        return $this->getFileUrl('special_category_image') ?? $value;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleted(function ($category) {
            $category->subcategories()->delete();
        });
    }

    public function subcategories(): HasMany
    {
        return $this->hasMany('App\Models\Category', 'parent_id');
    }
    public function parent() {
        return $this->belongsTo('App\Models\Category','parent_id');
    }
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(Brand::class);
    }
    public function generics(): BelongsToMany
    {
        return $this->belongsToMany(Generic::class, 'category_generic', 'category_id', 'generic_id')
            ->withTimestamps();
    }

}

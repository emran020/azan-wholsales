<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductColor extends Model
{
    use SoftDeletes, HasFactory, HasS3Upload;
    protected $guarded = [];

    protected array $uploadFields = [
        'color_image' => [
            'multiple' => false,
            'folder' => 'public/product-colors/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'color_image' => ['width' => 40, 'height' => 40],
            ],
        ],
    ];

    public function getColorImageAttribute($value)
    {
        return $this->getFileUrl('color_image') ?? $value;
    }

   public function product(): HasMany
   {
       return $this->hasMany(Product::class);
   }
}

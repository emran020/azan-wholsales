<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCategory extends Model
{
    use HasFactory;
    use HasS3Upload;

    protected $guarded = [];

    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/promo-categories/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
            'max_size_kb' => 2048,
            'variants' => [
                'image' => ['width' => 960, 'height' => 400],
            ],
        ],
    ];

    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
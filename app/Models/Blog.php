<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasS3Upload;
    protected $guarded = [];

    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/blogs/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'image' => ['width' => 380, 'height' => 214],
            ],
        ],
    ];

    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }
}

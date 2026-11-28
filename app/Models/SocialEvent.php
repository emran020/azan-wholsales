<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class SocialEvent extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasS3Upload;
    protected $guarded = [];

    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/social-events/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'image' => ['width' => 290, 'height' => 290],
            ],
        ],
    ];

    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }
}

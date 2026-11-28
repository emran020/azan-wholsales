<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
    use HasS3Upload;
    protected $fillable=[
        'title',
        'slug',
        'meta_title',
        'image',
        'meta_keyword',
        'meta_description',
        'description',
        'web_id',
        'status',
    ];

    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/pages/{id}',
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

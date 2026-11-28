<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Slider extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasS3Upload;
    protected $guarded = [];

    /**
     * Both images share one folder per slider — the `files` row's
     * entity_field is what tells the desktop photo from the app one, and
     * every stored name is a uuid, so they can't collide.
     */
    protected array $uploadFields = [
        'photo' => [
            'multiple' => false,
            'folder' => 'public/sliders/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 10240,
        ],
        'photo_mobile' => [
            'multiple' => false,
            'folder' => 'public/sliders/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 10240,
        ],
    ];

    public function getPhotoAttribute($value)
    {
        return $this->getFileUrl('photo') ?? $value;
    }

    public function getPhotoMobileAttribute($value)
    {
        return $this->getFileUrl('photo_mobile') ?? $value;
    }
}

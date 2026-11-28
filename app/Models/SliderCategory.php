<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderCategory extends Model
{
    use HasFactory;
    use HasS3Upload;

    protected $guarded = [];

    /**
     * sliderStore() historically resized to 1960x800, sliderUpdate() to
     * 960x400 (same ~2.4:1 aspect ratio, just different resolution) — using
     * the larger of the two so nothing already relying on the bigger size
     * gets a blurrier upscaled image.
     */
    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/slider-categories/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
            'max_size_kb' => 2048,
            // 'variants' => [
            //     'image' => ['width' => 1960, 'height' => 800],
            // ],
        ],
        // No variants: the app banner's target size isn't fixed anywhere in
        // the codebase, so the original is stored as uploaded rather than
        // resized to the web slider's 1960x800.
        'app_image' => [
            'multiple' => false,
            'folder' => 'public/slider-categories/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
            'max_size_kb' => 2048,
        ],
    ];

    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }

    public function getAppImageAttribute($value)
    {
        return $this->getFileUrl('app_image') ?? $value;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
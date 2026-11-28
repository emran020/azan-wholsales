<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class PromoAd extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasS3Upload;
    protected $guarded = [];

    /**
     * Records #1/#2 historically resized `image` to 760x400 (wider "hero"
     * slots), every other record to 500x300 — depends on the specific row,
     * not the field, so this overrides HasS3Upload's static property lookup
     * with a per-instance one.
     */
    public function getUploadFields(): array
    {
        $mainImageSize = ['width' => null, 'height' => null];

        return [
            'image' => [
                'multiple' => false,
                'folder' => 'public/promo-ads/{id}',
                'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
                'max_size_kb' => 2048,
                'variants' => [
                    'image' => $mainImageSize,
                ],
            ],
            'title_image' => [
                'multiple' => false,
                'folder' => 'public/promo-ads/{id}/title',
                'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
                'max_size_kb' => 2048,
                'variants' => [
                    'title_image' => ['width' => null, 'height' => null],
                ],
            ],
        ];
    }

    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }

    public function getTitleImageAttribute($value)
    {
        return $this->getFileUrl('title_image') ?? $value;
    }
}

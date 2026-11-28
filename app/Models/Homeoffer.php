<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homeoffer extends Model
{
    use HasFactory;
    use HasS3Upload;

    /**
     * Upload field key is 'image' (not 'banner_image') because that's the
     * actual <input name="image"> in the create/edit form; the DB column
     * it maps to for display is banner_image.
     */
    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/homeoffers/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'image' => ['width' => 500, 'height' => 400],
            ],
        ],
    ];

    public function getBannerImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }

    protected $fillable=[
        'title',
        'description',
        'product_ids',
        'price_text',
        'start_date_time',
        'end_date_time',
        'button_text',
        'button_link',
        'banner_image',
        'banner_thumb',
        // Without this the form's storefront choice was silently dropped and
        // every offer fell back to the column default (2), so savers never
        // had a home offer of its own.
        'web_id',
        'status',
    ];
}

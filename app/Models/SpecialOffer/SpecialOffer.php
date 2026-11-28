<?php

namespace App\Models\SpecialOffer;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialOffer extends Model
{
    use HasFactory, SoftDeletes, HasS3Upload;

    protected $fillable = [
        'title',
        'slug',
        'bg_image',
        'app_bg_image',
        'product_id',
        'button_text',
        'button_link',
        'web_id',
        'start_date_time',
        'end_date_time',
        'offer_text',
        'text_visibility',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'text_visibility' => 'boolean',
    ];

    /**
     * Field keys match both the DB columns and the form input names, so
     * HasS3Upload picks these up on save with no controller work.
     *
     * No variants: the legacy upload passed null dimensions, i.e. no resize.
     */
    protected array $uploadFields = [
        'bg_image' => [
            'multiple' => false,
            'folder' => 'public/special-offers/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
        'app_bg_image' => [
            'multiple' => false,
            'folder' => 'public/special-offers/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
    ];

    /**
     * S3-first URLs (signed, live from the file manager); fall back to the raw
     * column value for offers not yet migrated to S3.
     */
    public function getBgImageAttribute($value)
    {
        return $this->getFileUrl('bg_image') ?? $value;
    }

    public function getAppBgImageAttribute($value)
    {
        return $this->getFileUrl('app_bg_image') ?? $value;
    }

    /**
     * The products that belong to the special offer.
     */
    public function products()
    {
        return $this->belongsToMany(\App\Models\Product::class, 'special_offer_products', 'special_offer_id', 'product_id');
    }

    /**
     * Get the featured product associated with the special offer.
     */
    public function featuredProduct()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }
}

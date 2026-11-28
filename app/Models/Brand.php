<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Brand extends Model
{
    use \EurasiaCore\Models\Concerns\HasBrandFeatures;

    use HasFactory, SoftDeletes, HasS3Upload;
    protected $guarded = ['id'];

    /**
     * S3 replacement for the legacy `use File;` local-disk uploads in
     * BrandController. Uploaded files are stored at their original resolution
     * without forced resizing.
     */
    protected array $uploadFields = [
        'logo' => [
            'multiple' => false,
            'folder' => 'public/brands/{id}/logo',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
        'banner' => [
            'multiple' => false,
            'folder' => 'public/brands/{id}/banner',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
        'banner_app' => [
            'multiple' => false,
            'folder' => 'public/brands/{id}/banner-app',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
        'eu_banner' => [
            'multiple' => false,
            'folder' => 'public/brands/{id}/eu-banner',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
        'eu_banner_app' => [
            'multiple' => false,
            'folder' => 'public/brands/{id}/eu-banner-app',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
    ];

    /**
     * `logo` and banner attributes stay plain strings for every existing
     * consumer (blade views, BrandResource in azanapi/eurapi/saversapi):
     * once a brand's media is uploaded/migrated to S3 this returns a live
     * signed URL; until then it falls back to the original raw column value.
     */
    public function getLogoAttribute($value)
    {
        return $this->getFileUrl('logo') ?? $value;
    }

    public function getBannerAttribute($value)
    {
        return $this->getFileUrl('banner') ?? $value;
    }

    public function getBannerAppAttribute($value)
    {
        return $this->getFileUrl('banner_app') ?? $value;
    }

    public function getEuBannerAttribute($value)
    {
        return $this->getFileUrl('eu_banner') ?? $value;
    }

    public function getEuBannerAppAttribute($value)
    {
        return $this->getFileUrl('eu_banner_app') ?? $value;
    }

    public function categories(): belongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
    // ---brand report--- //
    public function product_order_item(): HasOne
    {
        return $this->hasOne(ProductOrderItem::class);
    }
    public function product_purchase_item(): HasOne
    {
        return $this->hasOne(PurchaseItem::class);
    }

}

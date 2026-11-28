<?php

namespace App\Models\Campaign;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignSpecialOffer extends Model
{
    use HasFactory, SoftDeletes, HasS3Upload;

    protected $table = 'campaign_special_offers';

    protected $fillable = [
        'user_id',
        'campaign_offer_id',
        'banner_image',
        'mobile_banner_image',
        'url',
        'start_date_time',
        'end_date_time',
        'status',
        'created_by',
        'updated_by',
    ];

    protected array $uploadFields = [
        'banner_image' => [
            'multiple' => false,
            'folder' => 'public/campaign-special-offers/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 10240,
        ],
        'mobile_banner_image' => [
            'multiple' => false,
            'folder' => 'public/campaign-special-offers/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 10240,
        ],
    ];

    /**
     * S3-first image URL (signed, live from the file manager); falls back to
     * the raw column value for rows not yet migrated to S3.
     */
    public function getBannerImageAttribute($value)
    {
        return $this->getFileUrl('banner_image') ?? $value;
    }

    public function getMobileBannerImageAttribute($value)
    {
        return $this->getFileUrl('mobile_banner_image') ?? $value;
    }

    public function campaignOffer()
    {
        return $this->belongsTo(CampaignOffer::class, 'campaign_offer_id');
    }
}


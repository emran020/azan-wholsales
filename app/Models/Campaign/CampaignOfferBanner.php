<?php

namespace App\Models\Campaign;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignOfferBanner extends Model
{
    use HasFactory, SoftDeletes, HasS3Upload;

    protected $table = 'campaign_offer_banners';

    protected $fillable = [
        'campaign_offer_id',
        'type',
        'image_path',
        'sort_order',
        'status',
        'created_by',
    ];

    /**
     * Every banner is its own row, so each gets its own folder — a campaign's
     * web and app banners sit side by side under different ids rather than in
     * one campaign folder, because resolveFolder() only exposes the record's
     * own id, not its parent's.
     *
     * No variants: banners were never resized on the way in, and the migrate
     * command tags any field that has variants as file_format 'image', so
     * declaring one here would only risk a mismatch with the reader.
     */
    protected array $uploadFields = [
        'image_path' => [
            'multiple' => false,
            'folder' => 'public/campaign-banners/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
            'max_size_kb' => 10240,
        ],
    ];

    /**
     * S3-first image URL (signed, live from the file manager); falls back to
     * the raw column value for banners not yet migrated to S3.
     */
    public function getImagePathAttribute($value)
    {
        return $this->getFileUrl('image_path') ?? $value;
    }

    /**
     * Relationship: belongs to a CampaignOffer
     */
    public function campaignOffer()
    {
        return $this->belongsTo(CampaignOffer::class);
    }
}

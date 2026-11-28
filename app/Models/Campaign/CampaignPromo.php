<?php

namespace App\Models\Campaign;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignPromo extends Model
{
    use HasFactory, SoftDeletes, HasS3Upload;
    protected $table = 'campaign_promos';
    protected $fillable = [
        'title',
        'user_id',
        'campaign_offer_id',
        'promo_image',
        'url',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * 1000x1000 keeps the size the legacy upload path produced.
     *
     * The variant key must stay 'image': the migrate command hardcodes
     * file_format 'image' for any field that declares variants, and the
     * reader looks for that same key first — any other name would leave
     * migrated promos unreadable.
     */
    protected array $uploadFields = [
        'promo_image' => [
            'multiple' => false,
            'folder' => 'public/campaign-promos/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
            'max_size_kb' => 10240,
            'variants' => [
                'image' => ['width' => null, 'height' => null],
            ],
        ],
    ];

    /**
     * S3-first image URL (signed, live from the file manager); falls back to
     * the raw column value for promos not yet migrated to S3.
     */
    public function getPromoImageAttribute($value)
    {
        return $this->getFileUrl('promo_image') ?? $value;
    }
}

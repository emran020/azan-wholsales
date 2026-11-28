<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class SiteSettingDetails extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasS3Upload;
    protected $guarded = [];

    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/site-setting-details/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
        ],
        'icon' => [
            'multiple' => false,
            'folder' => 'public/site-setting-details/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
        ],
    ];

    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }

    public function getIconAttribute($value)
    {
        return $this->getFileUrl('icon') ?? $value;
    }

    public function siteSetting():BelongsTo
    {
        return $this->belongsTo(SiteSetting::class,'site_setting_id');
    }

}

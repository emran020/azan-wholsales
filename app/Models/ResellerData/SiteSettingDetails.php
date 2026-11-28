<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class SiteSettingDetails extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function siteSetting():BelongsTo
    {
        return $this->belongsTo(SiteSetting::class,'site_setting_id');
    }

}

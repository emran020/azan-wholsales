<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Model;

class ResellerLandingSettings extends Model
{

    protected $table = 'reseller_landing_settings';

    protected $fillable = [
        'site_name',
        'site_logo',
        'copyright',
        'slogan',
        'meta_description',
        'meta_keywords',
        'facebook',
        'google',
        'google_plus',
        'twiter',
        'youtube',
        'instagram',
        'contact',
        'email',
        'webmail',
        'address',
        'about_site',
              
    ];
}

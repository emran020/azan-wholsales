<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ResellerInfo extends Authenticatable
{
    use Notifiable;
    use HasApiTokens;
    protected $table = 'resellers';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'nid',
        'password',
        'logo',
        'status',
        'avatar',
        'admin_status',
        'remember_token',
        'reseller_percentage',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

     public function stores()
    {
        return $this->hasMany(ResellerStoresInfo::class);
    }
}

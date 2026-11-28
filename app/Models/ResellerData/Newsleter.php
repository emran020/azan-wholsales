<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Newsleter extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'email',
    ];
}

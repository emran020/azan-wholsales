<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasS3Upload;
    protected $guarded = [];

    protected array $uploadFields = [
        'photo' => [
            'multiple' => false,
            'folder' => 'public/warehouses/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'photo' => ['width' => 500, 'height' => null],
            ],
        ],
    ];

    public function getPhotoAttribute($value)
    {
        return $this->getFileUrl('photo') ?? $value;
    }


    public function productPrice(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function productQuantity(): HasMany
    {
        return $this->hasMany(ProductQuantity::class);
    }

    public function product_order(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }

    public function outgoingTransfers()
    {
        return $this->hasMany(Transfer::class, 'warehouse_id');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(Transfer::class, 'to_warehouse_id');
    }
}

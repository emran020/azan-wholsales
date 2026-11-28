<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMismatch extends Model
{
    protected $fillable = [
        'transfer_id',
        'product_id',
        'reason_type',
        'quantity',
        'total_adjustment_quantity',
        'note'
    ];

    // Relationships
    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

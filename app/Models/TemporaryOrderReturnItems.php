<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemporaryOrderReturnItems extends Model
{
    protected $table = 'temporary_order_return_items'; // Specify the table name
    protected $fillable = ['product_order_id', 'order_items']; // Define fillable fields
    public $timestamps = true; // Enable timestamps (created_at, updated_at)
}

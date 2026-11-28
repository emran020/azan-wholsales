<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResellerInvoice extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'reseller_id',
        'warehouse_id',
        'biller_id',
        'product_id',
        'sale_ids',
		'delivery_amount',
        'order_id',
        'order_item_id',
        'reseller_store_id',
        'reseller_invoice_id',
        'date',
    ];

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id', 'id');
    }

    // public function resellerStore(): BelongsTo
    // {
    //     return $this->belongsTo(ResellerStore::class, 'reseller_store_id', 'reseller_store_id');
    // }

    public function resellerStore(): BelongsTo
    {
        return $this->belongsTo(ResellerStore::class, 'reseller_id', 'reseller_id');
    }

    public function resellerPayment(): BelongsTo
    {
        return $this->belongsTo(ResellerPayment::class, 'reseller_invoice_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class, 'order_id', 'id');
    }

    public function orderItems(): BelongsTo
    {
        return $this->belongsTo(ProductOrderItem::class, 'order_item_id', 'id');
    }
}
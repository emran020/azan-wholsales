<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerRefund extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'refund_amount' => 'decimal:2',
        'customer_refund_amount' => 'decimal:2',
        'reseller_profit_adjustment' => 'decimal:2',
        'delivery_method' => 'integer',
        'status' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class, 'order_id');
    }

    public function return(): BelongsTo
    {
        return $this->belongsTo(ProductReturn::class, 'return_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Generate unique voucher / invoice number (e.g. CRF-202610-00001)
     */
    public static function generateInvoiceNo(): string
    {
        $prefix = 'CRF-' . date('Ym') . '-';
        $latest = static::withTrashed()
            ->where('refund_invoice', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->refund_invoice, $matches)) {
            $number = (int)$matches[1] + 1;
        } else {
            $number = 1;
        }

        return $prefix . str_pad((string)$number, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Scope for filter queries
     */
    public function scopeWithFilters($query, $filters)
    {
        return $query
            ->when(!empty($filters['start_date']), function ($q) use ($filters) {
                $q->whereDate('date', '>=', $filters['start_date']);
            })
            ->when(!empty($filters['end_date']), function ($q) use ($filters) {
                $q->whereDate('date', '<=', $filters['end_date']);
            })
            ->when(!empty($filters['warehouse_id']), function ($q) use ($filters) {
                $q->where('warehouse_id', $filters['warehouse_id']);
            })
            ->when(!empty($filters['reseller_id']), function ($q) use ($filters) {
                $q->where('reseller_id', $filters['reseller_id']);
            })
            ->when(isset($filters['delivery_method']) && $filters['delivery_method'] !== '' && $filters['delivery_method'] !== null, function ($q) use ($filters) {
                $q->where('delivery_method', $filters['delivery_method']);
            })
            ->when(isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null, function ($q) use ($filters) {
                $q->where('status', $filters['status']);
            })
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $keyword = trim($filters['search']);
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('refund_invoice', 'like', "%{$keyword}%")
                        ->orWhere('transaction_reference', 'like', "%{$keyword}%")
                        ->orWhereHas('order', function ($o) use ($keyword) {
                            $o->where('reference_no', 'like', "%{$keyword}%")
                              ->orWhere('id', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('customer', function ($c) use ($keyword) {
                            $c->where('name', 'like', "%{$keyword}%")
                              ->orWhere('phone', 'like', "%{$keyword}%");
                        });
                });
            });
    }
}

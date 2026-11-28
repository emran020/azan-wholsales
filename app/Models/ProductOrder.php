<?php

namespace App\Models;

use App\Models\Common\StockHistory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class ProductOrder extends Model
{
    use SoftDeletes, HasFactory;

    protected $guarded = [];

    protected $appends = [
        'attachment_url',
    ];

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'entity', 'entity_type', 'entity_id');
    }

    public function attachmentFile(): ?File
    {
        if ($this->relationLoaded('files')) {
            return $this->files->firstWhere('entity_field', 'attachment')
                ?: $this->files->firstWhere('entity_field', 'attachfile')
                ?: $this->files->firstWhere('entity_field', 'prescription_file')
                ?: $this->files->first();
        }

        return $this->files()->whereIn('entity_field', ['attachment', 'attachfile', 'prescription_file'])->first()
            ?: $this->files()->first();
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        $file = $this->attachmentFile();
        if ($file && $file->url) {
            return $file->url;
        }

        if (empty($this->attachment)) {
            return null;
        }

        if (str_starts_with((string) $this->attachment, 'http://') || str_starts_with((string) $this->attachment, 'https://')) {
            return (string) $this->attachment;
        }

        try {
            return Storage::disk('s3')->temporaryUrl(
                (string) $this->attachment,
                now()->addMinutes((int) config('file-manager.temporary_url_minutes', 1440))
            );
        } catch (\Throwable $e) {
            try {
                return Storage::disk('s3')->url((string) $this->attachment);
            } catch (\Throwable $e2) {
                return asset((string) $this->attachment);
            }
        }
    }


    protected static function boot()
    {
        parent::boot();

        static::observe(\App\Observers\ProductOrderObserver::class);

        static::deleted(function ($order) {
            $order->order_items()->delete();
        });
    }

    public function order_items(): HasMany
    {
        return $this->hasMany(ProductOrderItem::class)
            ->orderBy('id', 'desc');
    }

    public function order_items_by_id(): HasMany
    {
        return $this->hasMany(ProductOrderItem::class, 'order_id');
    }
    public function customer_payments(): HasMany
    {
        return $this->hasMany(CustomerPayment::class, 'sales_id');
    }
    public function customer_payment(): HasOne
    {
        return $this->hasOne(CustomerPayment::class, 'sales_id');
    }

	public function reseller_payments(): HasMany
    {
        return $this->hasMany(ResellerPayment::class, 'sales_id');
    }
    public function reseller_payment(): HasOne
    {
        return $this->hasOne(ResellerPayment::class, 'sales_id');
    }
    public function product_returns(): HasMany
    {
        return $this->hasMany(ProductReturn::class, 'order_id');
    }
    public function product_return(): HasOne
    {
        return $this->hasOne(ProductReturn::class, 'order_id');
    }

    public function customer_refunds(): HasMany
    {
        return $this->hasMany(CustomerRefund::class, 'order_id');
    }

    public function customer_refund(): HasOne
    {
        return $this->hasOne(CustomerRefund::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function orderWarehouse()
    {
        return $this->belongsTo(Warehouse::class)->whereColumn(
            'warehouses.id',
            'product_orders.warehouse_id'
        );
    }
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function billing_area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function billing_district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function tax_rate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'tax_rate_id');
    }
    public function product_delivery(): HasOne
    {
        return $this->hasOne(ProductDelivery::class);
    }

	public function packetsize(): BelongsTo
	{
		return $this->belongsTo(PacketSize::class, 'packet_size_id');
	}

    public function scopeWithFilters($query, $start_date, $end_date, $warehouse_id, $web_id, $traffic_source, $note_text, $order_status)
    {
        /*when status 0 then not run starus Query for when filter
        thats why change status value
        */
        if ($order_status == 0 && $order_status != null) {
            $order_status = -1;
        }else{
			//$order_status=5;
		}

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('order_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('order_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
			->when($web_id, function ($query) use ($web_id) {
				if ($web_id == 4) {
					$query->whereIn('web_id', [1, 2]);
				} elseif ($web_id == 3) {
					$query->where(function ($q) {
						$q->where('web_id', 3)->orWhereNull('web_id');
					});
				} else {
					$query->where('web_id', $web_id);
				}
			})
			->when($traffic_source, function ($query) use ($traffic_source) {

                $query->where('trafic_source', 'like', "%{$traffic_source}%");
            })
			->when($note_text, function ($query) use ($note_text) {

                $query->where('sale_note', 'like', "%{$note_text}%");
            })
            ->when($order_status, function ($query) use ($order_status) {
                if ($order_status == -1) {
                    $query->where('order_status', 0);
                } else {
                    $query->where('order_status', $order_status);
                }
            });
    }

    public function scopeWithSaleFilters($query, $keyword)
    {
        if (!$keyword) {
            return $query;
        }

        $result = substr($keyword, 0, 4);
        $lenth = strlen($keyword);
        if ($result == 'ORD-') {
            if ($lenth == 19) {
                $rest = str_replace('ORD-', '', $keyword);
                $rest = substr($rest, 9);
            } else {
                $remove_number = $lenth - 7;
                $rest = substr($keyword, $remove_number);
            }
            $keyword = $rest;
            return $query->where("id", $keyword);
        } else {
            if (ctype_digit($keyword) && strlen($keyword) >= 3 && strlen($keyword) <= 7) {
                // Filter by numeric ID
                return $query->where(function ($q) use ($keyword) {
                    $q->where("id", $keyword)
                        ->orWhere("reference_no", 'LIKE', "%$keyword%")
                        ->orWhere("reseller_order_id", 'LIKE', "%$keyword%");
                });
            } else {
                return $query->where(function ($q) use ($keyword) {
                    $q->where("name", 'LIKE', "%$keyword%")
                        ->orWhere("phone", 'LIKE', "%$keyword%")
                        ->orWhere("reference_no", 'LIKE', "%$keyword%")
                        ->orWhere("reseller_order_id", 'LIKE', "%$keyword%")
                        ->orWhere("trafic_source", 'LIKE', "%$keyword%");
                });
            }
        }
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class, 'reference_id')
            ->where('reference_type', 'sale');
    }

    public function scopeWithCustomerReportFilters($query, $customer_id, $start_date, $end_date, $order_status = null, $payment_status = null)
    {
        return $query->where('customer_id', $customer_id)
            ->whereBetween('order_date', [$start_date, $end_date])
            ->when($order_status !== null && $order_status !== '', function ($query) use ($order_status) {
                $query->where('order_status', $order_status);
            }, function ($query) {
                $query->where('order_status', '!=', 0);
            })
            ->when($payment_status !== null && $payment_status !== '', function ($query) use ($payment_status) {
                $query->where('payment_status', $payment_status);
            });
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class, 'order_id');
    }

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id');
    }

    public function resellerStoreAddress(): BelongsTo
    {
        return $this->belongsTo(ResellerStoreAddress::class, 'store_address_id');
    }
    public function resellerStore(): BelongsTo
    {
        return $this->belongsTo(ResellerStore::class, 'reseller_store_id');
    }

    /**
     * Amounts the reseller collected from the customer directly.
     * When reseller_receive_status = 1 on the order, use this to
     * get the total already-collected amount to deduct from profit.
     */
    public function resellerPaymentReceives(): HasMany
    {
        return $this->hasMany(ResellerPaymentReceive::class, 'order_id');
    }

    /**
     * Extra delivery charges for this order.
     */
    public function extra_delivery_charges(): HasMany
    {
        return $this->hasMany(ExtraDeliveryCharge::class, 'order_id');
    }

    /**
     * Latest extra delivery charge for this order.
     */
    public function latest_extra_delivery_charge(): HasOne
    {
        return $this->hasOne(ExtraDeliveryCharge::class, 'order_id')->latestOfMany();
    }

    /**
     * Check if the order payment status is paid or has payments collected.
     */
    public function isPaid(): bool
    {
        if ((int) $this->delivary_method === 1) {
            if ((int) $this->customer_payment_status === 1 || (int) $this->payment_status === 1) {
                return true;
            }
            if ((float) $this->customer_paid > 0 || (float) $this->paid > 0) {
                return true;
            }
            if ($this->relationLoaded('customer_payments')) {
                return $this->customer_payments->isNotEmpty();
            }
            return $this->customer_payments()->exists();
        }

        if ((int) $this->payment_status === 1) {
            return true;
        }

        if ((float) $this->paid > 0) {
            return true;
        }

        if ($this->relationLoaded('customer_payments')) {
            return $this->customer_payments->isNotEmpty();
        }

        return $this->customer_payments()->exists();
    }

    /**
     * Check if the order has any product returns.
     */
    public function hasReturns(): bool
    {
        if ($this->relationLoaded('product_returns')) {
            return $this->product_returns->isNotEmpty();
        }

        return $this->product_returns()->exists();
    }
}

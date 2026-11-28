<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use HasFactory, SoftDeletes, HasS3Upload;

    protected $guarded = ['id'];

    public const STATUS_PENDING = 'pending';
    public const STATUS_REVIEWING = 'reviewing';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_COMPLETED = 'completed';

    protected array $uploadFields = [
        'prescriptions' => [
            'multiple' => true,
            'folder' => 'private/prescriptions/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
            'max_size_kb' => 2048,
        ],
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'entity', 'entity_type', 'entity_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => '<span class="label label-warning" style="background:#f39c12;color:#fff;padding:4px 8px;border-radius:4px;">Pending</span>',
            self::STATUS_REVIEWING => '<span class="label label-info" style="background:#3498db;color:#fff;padding:4px 8px;border-radius:4px;">Reviewing</span>',
            self::STATUS_APPROVED => '<span class="label label-success" style="background:#2ecc71;color:#fff;padding:4px 8px;border-radius:4px;">Approved</span>',
            self::STATUS_REJECTED => '<span class="label label-danger" style="background:#e74c3c;color:#fff;padding:4px 8px;border-radius:4px;">Rejected</span>',
            self::STATUS_COMPLETED => '<span class="label label-primary" style="background:#9b59b6;color:#fff;padding:4px 8px;border-radius:4px;">Completed</span>',
            default => '<span class="label label-default">' . htmlspecialchars(ucfirst($this->status)) . '</span>',
        };
    }
}

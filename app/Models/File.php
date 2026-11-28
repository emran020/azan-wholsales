<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    protected $fillable = [
        'entity_type',
        'entity_id',
        'entity_field',
        'file_format',
        's3_key',
        'file_name',
        'mime_type',
        'file_size',
        'disk',
        'sort_order',
        'is_default',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'entity_id' => 'integer',
        'file_size' => 'integer',
        'sort_order' => 'integer',
        'is_default' => 'boolean',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    protected $appends = [
        'url',
    ];

    public function entity(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'entity_type', 'entity_id');
    }

    public function getUrlAttribute(): ?string
    {
        if (empty($this->s3_key)) {
            return null;
        }

        if ($this->disk === 's3') {
            $hasCdnUrl = (bool) config('filesystems.disks.s3.url');
            $isPrivate = str_contains((string) $this->s3_key, '/private/')
                || str_starts_with((string) $this->s3_key, 'private/')
                || str_contains((string) $this->s3_key, 'orders/')
                || str_contains((string) $this->s3_key, 'prescriptions/')
                || ! str_contains((string) $this->s3_key, '/public/');

            if ($hasCdnUrl && ! $isPrivate) {
                return Storage::disk('s3')->url($this->s3_key);
            }

            try {
                // Same window the file manager signs with, so a URL's lifetime
                // doesn't depend on which read path produced it.
                return Storage::disk('s3')->temporaryUrl(
                    $this->s3_key,
                    now()->addMinutes((int) config('file-manager.temporary_url_minutes', 1440))
                );
            } catch (\Throwable $e) {
                return Storage::disk('s3')->url($this->s3_key);
            }
        }

        try {
            return Storage::disk($this->disk ?? 'public')->url($this->s3_key);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

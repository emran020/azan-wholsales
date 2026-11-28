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

        $defaultDisk = (string) config('file-manager.default_disk', 'public');
        $disk = (! empty($this->disk) && $this->disk !== 's3' && is_array(config("filesystems.disks.{$this->disk}")))
            ? (string) $this->disk
            : $defaultDisk;

        if ($disk === 'public') {
            return asset('storage/'.ltrim((string) $this->s3_key, '/'));
        }

        try {
            return Storage::disk($disk)->url($this->s3_key);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

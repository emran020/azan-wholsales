<?php

namespace App\Models\Popup;

use App\Traits\HasS3Upload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Popup extends Model
{
    use HasFactory, SoftDeletes, HasS3Upload;
    protected $table = 'pop_ups';

    protected $fillable = [
        'title',
        'image',
        'url',
        'web_id',
        'start_date_time',
        'end_date_time',
        'page_url',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * Field key is 'image' (the DB column), not the form's 'popup_image'
     * input name — that keeps files.entity_field lined up with the storefront
     * API accessors and lets the migrate command run with --column=image.
     * The controllers attach the upload explicitly because the names differ.
     *
     * No variants: popups were never resized on the way in.
     */
    protected array $uploadFields = [
        'image' => [
            'multiple' => false,
            'folder' => 'public/popups/{id}',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 5120,
        ],
    ];

    /**
     * S3-first image URL (signed, live from the file manager); falls back to
     * the raw column value for popups not yet migrated to S3.
     */
    public function getImageAttribute($value)
    {
        return $this->getFileUrl('image') ?? $value;
    }
}

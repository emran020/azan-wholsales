<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

interface S3UploadServiceInterface
{
    /**
     * @return array{s3_key: string, file_name: string, mime_type: string|null, file_size: int, disk: string}
     */
    public function upload(UploadedFile $file, string $folder, string $disk, string $visibility = 'private'): array;

    public function delete(string $key, string $disk): bool;

    public function publicUrl(string $key, string $disk): string;

    public function temporaryUrl(string $key, string $disk, ?int $minutes = null): string;
}

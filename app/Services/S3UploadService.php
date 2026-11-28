<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\S3UploadServiceInterface;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class S3UploadService implements S3UploadServiceInterface
{
    /**
     * @return array{s3_key: string, file_name: string, mime_type: string|null, file_size: int, disk: string}
     */
    public function upload(UploadedFile $file, string $folder, string $disk, string $visibility = 'private'): array
    {
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $fileName = Str::uuid()->toString().'.'.$extension;
        $key = $this->normalizeFolder($folder).'/'.$fileName;

        $storedPath = Storage::disk($disk)->putFileAs(
            dirname($key),
            $file,
            basename($key),
            ['visibility' => $visibility]
        );

        if ($storedPath === false) {
            throw new RuntimeException('Unable to upload file to storage.');
        }

        return [
            's3_key' => $key,
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'file_size' => (int) $file->getSize(),
            'disk' => $disk,
        ];
    }

    public function delete(string $key, string $disk): bool
    {
        if ($key === '') {
            return false;
        }

        return Storage::disk($disk)->delete($key);
    }

    public function publicUrl(string $key, string $disk): string
    {
        return Storage::disk($disk)->url($key);
    }

    public function temporaryUrl(string $key, string $disk, ?int $minutes = null): string
    {
        $expiration = CarbonImmutable::now()->addMinutes(
            $minutes ?? (int) config('file-manager.temporary_url_minutes', 1440)
        );

        if (method_exists(Storage::disk($disk), 'temporaryUrl')) {
            return Storage::disk($disk)->temporaryUrl($key, $expiration);
        }

        return $this->publicUrl($key, $disk);
    }

    private function normalizeFolder(string $folder): string
    {
        $folder = trim(str_replace('\\', '/', $folder), '/');

        if ($folder === '' || str_contains($folder, '..')) {
            throw new RuntimeException('Invalid upload folder.');
        }

        return $folder;
    }
}

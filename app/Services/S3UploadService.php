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
    public function upload(UploadedFile $file, string $folder, string $disk, string $visibility = 'public'): array
    {
        $resolvedDisk = $this->resolveDisk($disk);
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $fileName = Str::uuid()->toString().'.'.$extension;
        $key = $this->normalizeFolder($folder).'/'.$fileName;

        $storedPath = Storage::disk($resolvedDisk)->putFileAs(
            dirname($key),
            $file,
            basename($key),
            ['visibility' => $visibility]
        );

        if ($storedPath === false) {
            throw new RuntimeException('Unable to upload file to local storage.');
        }

        return [
            's3_key' => $key,
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'file_size' => (int) $file->getSize(),
            'disk' => $resolvedDisk,
        ];
    }

    public function delete(string $key, string $disk): bool
    {
        if ($key === '') {
            return false;
        }

        return Storage::disk($this->resolveDisk($disk))->delete($key);
    }

    public function publicUrl(string $key, string $disk): string
    {
        $resolvedDisk = $this->resolveDisk($disk);

        if ($resolvedDisk === 'public') {
            return asset('storage/'.ltrim($key, '/'));
        }

        return Storage::disk($resolvedDisk)->url($key);
    }

    public function temporaryUrl(string $key, string $disk, ?int $minutes = null): string
    {
        $resolvedDisk = $this->resolveDisk($disk);

        if (config("filesystems.disks.{$resolvedDisk}.driver") === 'local') {
            return $this->publicUrl($key, $resolvedDisk);
        }

        $expiration = CarbonImmutable::now()->addMinutes(
            $minutes ?? (int) config('file-manager.temporary_url_minutes', 1440)
        );

        try {
            if (method_exists(Storage::disk($resolvedDisk), 'temporaryUrl')) {
                return Storage::disk($resolvedDisk)->temporaryUrl($key, $expiration);
            }
        } catch (\Throwable $e) {
            // Fall back to public local URL
        }

        return $this->publicUrl($key, $resolvedDisk);
    }

    private function resolveDisk(string $disk): string
    {
        $defaultDisk = (string) config('file-manager.default_disk', 'public');

        if ($disk === '' || $disk === 's3' || ! is_array(config("filesystems.disks.{$disk}"))) {
            return $defaultDisk;
        }

        return $disk;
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

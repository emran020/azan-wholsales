<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\FileManagerServiceInterface;
use App\Contracts\FileRepositoryInterface;
use App\Contracts\S3UploadServiceInterface;
use App\Models\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image as InterventionImage;
use RuntimeException;
use Throwable;

class FileManagerService implements FileManagerServiceInterface
{
    public function __construct(
        private readonly FileRepositoryInterface $files,
        private readonly S3UploadServiceInterface $storage
    ) {
    }

    /**
     * @param array<string, mixed> $uploads
     */
    public function attachFiles(Model $model, array $uploads): Collection
    {
        $created = collect();

        DB::transaction(function () use ($model, $uploads, $created): void {
            foreach ($uploads as $field => $payload) {
                $config = $this->fieldConfig($model, (string) $field);
                $uploadedFiles = $this->normalizePayload($payload, (bool) ($config['multiple'] ?? false));
                $nextSortOrder = $this->nextSortOrder($model, (string) $field);
                $variants = $config['variants'] ?? null;
                $fieldOffset = $created->count();

                foreach ($uploadedFiles as $index => $file) {
                    $this->validateUpload($file, $config, (string) $field);
                    $sortOrder = $nextSortOrder + $index;

                    if (is_array($variants) && $variants !== []) {
                        foreach ($variants as $format => $dimensions) {
                            $variantFile = $this->makeVariantFile(
                                $file,
                                $dimensions['width'] ?? null,
                                $dimensions['height'] ?? null
                            );

                            $created->push($this->uploadAndRecord(
                                $model,
                                (string) $field,
                                $variantFile,
                                $config,
                                $sortOrder,
                                (string) $format
                            ));
                        
                            if ($variantFile !== $file) {
                                @unlink($variantFile->getRealPath());
                            }
                        }

                        continue;
                    }

                    $created->push($this->uploadAndRecord($model, (string) $field, $file, $config, $sortOrder, null));
                }

                if ($config['is_default'] ?? false) {
                    $this->clearOtherDefaults(
                        $model,
                        $created->slice($fieldOffset)->pluck('id')->all()
                    );
                }
            }
        });

        return $created;
    }

    /**
     * Leave exactly one default per entity.
     *
     * Scoped to the whole entity rather than the field, because the flag also
     * marks the chosen photo in the legacy `image` gallery — a product must not
     * end up with a default feature image and a default gallery image at once.
     *
     * @param  array<int, int>  $keepIds
     */
    private function clearOtherDefaults(Model $model, array $keepIds): void
    {
        File::query()
            ->where('entity_type', $model->getMorphClass())
            ->where('entity_id', $model->getKey())
            ->when($keepIds !== [], fn ($query) => $query->whereNotIn('id', $keepIds))
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function uploadAndRecord(
        Model $model,
        string $field,
        UploadedFile $file,
        array $config,
        int $sortOrder,
        ?string $format
    ): File {
        $metadata = $this->storage->upload(
            $file,
            $this->resolveUploadFolder($model, (string) $config['folder']),
            (string) ($config['disk'] ?? config('file-manager.default_disk', 'public')),
            (string) ($config['visibility'] ?? config('file-manager.default_visibility', 'public'))
        );

        return $this->files->create([
            'entity_type' => $model->getMorphClass(),
            'entity_id' => $model->getKey(),
            'entity_field' => $field,
            'file_format' => $format,
            'sort_order' => $sortOrder,
            // Every variant of the default photo is flagged, matching what
            // MigrateProductDocumentsToS3 wrote — resolveFeatureImage() looks
            // for is_default = 1 and then picks the "image" format from it.
            'is_default' => (bool) ($config['is_default'] ?? false),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
            ...$metadata,
        ]);
    }

    /**
     * Resizes an uploaded image into a variant matching the legacy
     * normal/large/thumb/thumb2 sizes. A null width/height pair (the
     * "large_image" variant) keeps the original, unresized file.
     */
    private function makeVariantFile(UploadedFile $file, ?int $width, ?int $height): UploadedFile
    {
        $extension = strtolower((string) $file->getClientOriginalExtension()) ?: 'jpg';

        if (($width === null && $height === null) || $extension === 'svg') {
            return $file;
        }
        $tempPath = sys_get_temp_dir().'/'.uniqid('variant_', true).'.'.$extension;

        InterventionImage::make($file->getRealPath())
            ->resize($width, $height, function ($constraint) use ($width, $height): void {
                if ($width === null || $height === null) {
                    $constraint->aspectRatio();
                }
            })
            ->save($tempPath);

        return new UploadedFile($tempPath, $file->getClientOriginalName(), $file->getMimeType(), null, true);
    }
    /**
     * Replaces the files for a given field on the model.
     */
    public function replaceFiles(Model $model, string $field, mixed $files): Collection
    {
        return DB::transaction(function () use ($model, $field, $files): Collection {
            $this->deleteFiles($model, $field);

            return $this->attachFiles($model, [$field => $files]);
        });
    }

    /**
     * @param array<string, mixed> $uploads
     */
    public function syncFiles(Model $model, array $uploads): Collection
    {
        return DB::transaction(function () use ($model, $uploads): Collection {
            foreach (array_keys($uploads) as $field) {
                $this->deleteFiles($model, (string) $field);
            }

            return $this->attachFiles($model, $uploads);
        });
    }

    public function deleteFiles(Model $model, ?string $field = null): int
    {
        $records = $this->files->getByModel($model, $field);

        foreach ($records as $record) {
            /** @var File $record */
            $this->storage->delete($record->s3_key, $record->disk);
            $this->files->delete($record);
        }

        return $records->count();
    }

    /**
     * @param array<int, int|string> $fileIds
     */
    public function deleteFileIds(Model $model, array $fileIds): int
    {
        $ids = collect($fileIds)
            ->map(fn (int|string $id): string => (string) Str::after((string) $id, 's3:'))
            ->filter(fn (string $id): bool => ctype_digit($id))
            ->map(fn (string $id): int => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return 0;
        }

        $requested = File::query()
            ->where('entity_type', $model->getMorphClass())
            ->where('entity_id', $model->getKey())
            ->whereIn('id', $ids->all())
            ->get();

        $records = $this->withFormatSiblings($requested);

        foreach ($records as $record) {
            /** @var File $record */
            $this->storage->delete($record->s3_key, $record->disk);
            $this->files->delete($record);
        }

        return $records->count();
    }

    /**
     * Expands a set of files to include their sibling format variants (same
     * entity/field/sort_order), so deleting one size of an image (e.g. the
     * "image" variant shown in the UI) removes all 4 generated sizes together.
     *
     * @return Collection<int, File>
     */
    private function withFormatSiblings(Collection $files): Collection
    {
        if ($files->isEmpty()) {
            return $files;
        }

        return $files
            ->groupBy(fn (File $file): string => $file->entity_type.'|'.$file->entity_id.'|'.$file->entity_field.'|'.$file->sort_order)
            ->flatMap(function (Collection $group) {
                /** @var File $first */
                $first = $group->first();

                return File::query()
                    ->where('entity_type', $first->entity_type)
                    ->where('entity_id', $first->entity_id)
                    ->where('entity_field', $first->entity_field)
                    ->where('sort_order', $first->sort_order)
                    ->get();
            })
            ->unique('id')
            ->values();
    }

    public function getFiles(Model $model, string $field, ?string $format = null): Collection
    {
        $format ??= $this->defaultFormat($model, $field);

        $matches = $this->filesFromLoadedRelation($model, $field, $format)
            ?? $this->filesFromRepository($model, $field, $format);

        return $matches->map(fn (File $file): array => $this->formatFile($file));
    }

    /**
     * @return array{id: int, url: string, name: string, size: int, mime_type: string|null, disk: string, key: string}|null
     */
    public function getFile(Model $model, string $field, ?string $format = null): ?array
    {
        $format ??= $this->defaultFormat($model, $field);

        // Must not fall through to a query when the relation was eager
        // loaded but legitimately has no match (e.g. a not-yet-migrated
        // Brand's logo) — `?->first()` would return null for that case
        // too, which `??` can't tell apart from "not eager loaded at all".
        $loaded = $this->filesFromLoadedRelation($model, $field, $format);
        $file = $loaded !== null ? $loaded->first() : $this->firstFileFromRepository($model, $field, $format);

        return $file instanceof File ? $this->formatFile($file) : null;
    }

    private function filesFromRepository(Model $model, string $field, ?string $format): Collection
    {
        $matches = $this->files->getByModel($model, $field, $format);

        return $matches->isNotEmpty() || $format === null
            ? $matches
            : $this->files->getByModel($model, $field, null);
    }

    private function firstFileFromRepository(Model $model, string $field, ?string $format): ?File
    {
        return $this->files->firstByModel($model, $field, $format)
            ?? ($format !== null ? $this->files->firstByModel($model, $field, null) : null);
    }

    private function filesFromLoadedRelation(Model $model, string $field, ?string $format): ?Collection
    {
        if (! $model->relationLoaded('files')) {
            return null;
        }

        $fieldFiles = $model->getRelation('files')->where('entity_field', $field)->values();

        if ($format === null || $fieldFiles->isEmpty()) {
            return $fieldFiles;
        }

        $formatted = $fieldFiles->where('file_format', $format)->values();

        return $formatted->isNotEmpty() ? $formatted : $fieldFiles;
    }

    public function getFileUrl(Model $model, string $field): ?string
    {
        return $this->getFile($model, $field)['url'] ?? null;
    }

    private function defaultFormat(Model $model, string $field): ?string
    {
        $fields = $this->modelUploadFields($model);
        $variants = $fields[$field]['variants'] ?? null;

        if (! is_array($variants) || $variants === []) {
            return null;
        }

        return array_key_exists('image', $variants) ? 'image' : array_key_first($variants);
    }

    /**
     * @return array<string, mixed>
     */
    private function fieldConfig(Model $model, string $field): array
    {
        $fields = $this->modelUploadFields($model);

        if (! is_array($fields) || ! isset($fields[$field]) || ! is_array($fields[$field])) {
            throw ValidationException::withMessages([
                $field => "Upload field [{$field}] is not configured on ".get_class($model).'.',
            ]);
        }

        if (! isset($fields[$field]['folder'])) {
            throw new RuntimeException("Upload field [{$field}] must define a folder.");
        }

        return $fields[$field];
    }

    private function resolveUploadFolder(Model $model, string $folder): string
    {
        $folder = strtr($folder, [
            '{id}' => (string) $model->getKey(),
            '{model}' => Str::kebab(class_basename($model)),
            '{table}' => $model->getTable(),
        ]);

        $basePath = $this->normalizePath((string) config('file-manager.base_path', ''));
        $folder = $this->normalizePath($folder);

        return $basePath === '' ? $folder : $basePath.'/'.$folder;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function modelUploadFields(Model $model): array
    {
        if (method_exists($model, 'getUploadFields')) {
            $fields = $model->getUploadFields();

            return is_array($fields) ? $fields : [];
        }

        if (! property_exists($model, 'uploadFields')) {
            return [];
        }

        $fields = (fn (): mixed => $this->uploadFields ?? [])->call($model);

        return is_array($fields) ? $fields : [];
    }

    /**
     * @return array<int, UploadedFile>
     */
    private function normalizePayload(mixed $payload, bool $multiple): array
    {
        $files = is_array($payload) ? array_values($payload) : [$payload];

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                throw ValidationException::withMessages([
                    'files' => 'Every upload payload must be an uploaded file.',
                ]);
            }
        }

        if (! $multiple && count($files) > 1) {
            throw ValidationException::withMessages([
                'files' => 'This upload field only accepts one file.',
            ]);
        }

        return $files;
    }

    /**
     * @param array<string, mixed> $config
     */
    private function validateUpload(UploadedFile $file, array $config, string $field): void
    {
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $mimeType = (string) $file->getMimeType();
        $allowedExtensions = array_map('strtolower', $config['allowed'] ?? []);
        $maxSizeKb = (int) ($config['max_size_kb'] ?? config('file-manager.default_max_size_kb', 10240));

        if ($extension === '' || str_contains($extension, '/') || str_contains($extension, '\\') || str_contains($extension, '..')) {
            throw ValidationException::withMessages([$field => 'Invalid file extension.']);
        }

        if (in_array($extension, config('file-manager.blocked_extensions', []), true)) {
            throw ValidationException::withMessages([$field => 'Executable file uploads are not allowed.']);
        }

        if ($allowedExtensions !== [] && ! in_array($extension, $allowedExtensions, true)) {
            throw ValidationException::withMessages([$field => 'This file extension is not allowed.']);
        }

        if (in_array($mimeType, config('file-manager.blocked_mime_types', []), true)) {
            throw ValidationException::withMessages([$field => 'This file type is not allowed.']);
        }

        $allowedMimeTypes = config("file-manager.extension_mime_types.{$extension}", []);

        if ($allowedMimeTypes !== [] && ! in_array($mimeType, $allowedMimeTypes, true)) {
            throw ValidationException::withMessages([$field => 'The file MIME type does not match the extension.']);
        }

        if ((int) ceil(((int) $file->getSize()) / 1024) > $maxSizeKb) {
            throw ValidationException::withMessages([$field => 'The uploaded file is too large.']);
        }
    }

    private function nextSortOrder(Model $model, string $field): int
    {
        $existing = $this->files->getByModel($model, $field);

        return $existing->isEmpty() ? 0 : ((int) $existing->max('sort_order') + 1);
    }

    /**
     * Every S3 upload goes through with a private ACL (no upload field
     * overrides `visibility`), regardless of whether its folder happens to
     * be named "public/..." — so URLs must always be signed for S3, or the
     * browser gets an S3 AccessDenied on a plain/unsigned URL.
     *
     * @return array{id: int, url: string|null, public_url: string, name: string, size: int, mime_type: string|null, disk: string, key: string}
     */
    private function formatFile(File $file): array
    {
        $publicUrl = $this->storage->publicUrl($file->s3_key, (string) ($file->disk ?? 'public'));
        $isS3Driver = config("filesystems.disks.{$file->disk}.driver") === 's3';
        $hasCdnUrl = (bool) config('filesystems.disks.s3.url');
        $isPrivate = str_contains((string) $file->s3_key, '/private/')
            || str_starts_with((string) $file->s3_key, 'private/')
            || str_contains((string) $file->s3_key, 'orders/')
            || str_contains((string) $file->s3_key, 'prescriptions/')
            || ! str_contains((string) $file->s3_key, '/public/');

        return [
            'id' => (int) $file->id,
            'url' => ($isS3Driver && (! $hasCdnUrl || $isPrivate))
                ? $this->signedUrlOrNull($file)
                : $publicUrl,
            'public_url' => $publicUrl,
            'name' => $file->file_name,
            'size' => (int) $file->file_size,
            'mime_type' => $file->mime_type,
            'disk' => $file->disk,
            'key' => $file->s3_key,
        ];
    }

    /**
     * A misconfigured or unavailable S3 disk must not take down an entire
     * response (product list, home page, ...) just because one file's URL
     * couldn't be signed.
     */
    private function signedUrlOrNull(File $file): ?string
    {
        try {
            return $this->storage->temporaryUrl($file->s3_key, $file->disk);
        } catch (Throwable $e) {
            Log::warning('Failed to generate signed S3 URL for file.', [
                'file_id' => $file->id,
                's3_key' => $file->s3_key,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function normalizePath(string $path): string
    {
        return trim(str_replace('\\', '/', $path), '/');
    }
}

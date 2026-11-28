<?php

declare(strict_types=1);

namespace App\Traits;

use App\Contracts\FileManagerServiceInterface;
use App\Models\File;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait HasS3Upload
{
    protected static bool $processingS3UploadEvents = false;

    public static function bootHasS3Upload(): void
    {
        static::saved(function (self $model): void {
            $model->processS3UploadsFromCurrentRequest();
        });

        static::deleting(function (self $model): void {
            app(FileManagerServiceInterface::class)->deleteFiles($model);
        });
    }

    public function initializeHasS3Upload(): void
    {
        if ($this->shouldAppendS3FilesToArray()) {
            $this->append(['uploaded_files', 'file_urls']);
        }
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'entity', 'entity_type', 'entity_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @param array<string, mixed> $uploads
     */
    public function attachFiles(array $uploads): Collection
    {
        return app(FileManagerServiceInterface::class)->attachFiles($this, $uploads);
    }

    public function replaceFiles(string $field, mixed $files): Collection
    {
        return app(FileManagerServiceInterface::class)->replaceFiles($this, $field, $files);
    }

    /**
     * @param array<string, mixed> $uploads
     */
    public function syncFiles(array $uploads): Collection
    {
        return app(FileManagerServiceInterface::class)->syncFiles($this, $uploads);
    }

    public function deleteFiles(?string $field = null): int
    {
        return app(FileManagerServiceInterface::class)->deleteFiles($this, $field);
    }

    public function getFiles(string $field, ?string $format = null): Collection
    {
        return app(FileManagerServiceInterface::class)->getFiles($this, $field, $format);
    }

    /**
     * @return array{id: int, url: string, name: string, size: int, mime_type: string|null, disk: string, key: string}|null
     */
    public function getFile(string $field, ?string $format = null): ?array
    {
        return app(FileManagerServiceInterface::class)->getFile($this, $field, $format);
    }

    public function getFileUrl(string $field): ?string
    {
        return app(FileManagerServiceInterface::class)->getFileUrl($this, $field);
    }

    /**
     * @return array<string, mixed>
     */
    public function getUploadedFilesAttribute(): array
    {
        $files = [];

        foreach ($this->getUploadFields() as $field => $config) {
            $fieldFiles = $this->getFiles((string) $field)->values();
            $files[(string) $field] = (bool) ($config['multiple'] ?? false)
                ? $fieldFiles->all()
                : $fieldFiles->first();
        }

        return $files;
    }

    /**
     * @return array<string, mixed>
     */
    public function getFileUrlsAttribute(): array
    {
        return collect($this->uploaded_files)
            ->map(fn (mixed $files): mixed => is_array($files) && array_is_list($files)
                ? collect($files)->pluck('url')->all()
                : ($files['url'] ?? null))
            ->all();
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getUploadFields(): array
    {
        return property_exists($this, 'uploadFields') && is_array($this->uploadFields)
            ? $this->uploadFields
            : [];
    }

    protected function processS3UploadsFromCurrentRequest(): void
    {
        if (static::$processingS3UploadEvents || ! $this->shouldAutoHandleS3Uploads()) {
            return;
        }

        if (! app()->bound('request')) {
            return;
        }

        $request = request();

        if (! $request instanceof Request || ! $this->requestHasS3Work($request)) {
            return;
        }

        static::$processingS3UploadEvents = true;

        try {
            $this->deleteRequestedS3Files($request);
            $this->uploadRequestedS3Files($request);
        } finally {
            static::$processingS3UploadEvents = false;
        }
    }

    protected function shouldAutoHandleS3Uploads(): bool
    {
        if (property_exists($this, 'autoS3Upload')) {
            return (bool) $this->autoS3Upload;
        }

        return true;
    }

    protected function shouldAppendS3FilesToArray(): bool
    {
        if (property_exists($this, 'appendS3Files')) {
            return (bool) $this->appendS3Files;
        }

        return (bool) config('file-manager.append_to_models', true);
    }

    protected function requestHasS3Work(Request $request): bool
    {
        if ($this->s3UploadsFromRequest($request) !== []) {
            return true;
        }

        return $this->requestedS3FileIds($request) !== []
            || $this->requestedS3DeleteFields($request) !== [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function s3UploadsFromRequest(Request $request): array
    {
        $uploads = [];

        foreach (array_keys($this->getUploadFields()) as $field) {
            if ($request->hasFile((string) $field)) {
                $uploads[(string) $field] = $request->file((string) $field);
            }
        }

        return $uploads;
    }

    protected function deleteRequestedS3Files(Request $request): void
    {
        foreach ($this->requestedS3DeleteFields($request) as $field) {
            $this->deleteFiles($field);
        }

        $fileIds = $this->requestedS3FileIds($request);

        if ($fileIds !== []) {
            app(FileManagerServiceInterface::class)->deleteFileIds($this, $fileIds);
        }
    }

    protected function uploadRequestedS3Files(Request $request): void
    {
        $uploadedByField = [];

        foreach ($this->s3UploadsFromRequest($request) as $field => $files) {
            $config = $this->getUploadFields()[$field] ?? [];
            $uploadedByField[$field] = (bool) ($config['multiple'] ?? false) && ! $this->shouldReplaceS3Field($request, $field)
                ? $this->attachFiles([$field => $files])
                : $this->replaceFiles($field, $files);
        }

        $this->syncS3FileColumns($uploadedByField);
    }

    /**
     * @param array<string, Collection> $uploadedByField
     */
    protected function syncS3FileColumns(array $uploadedByField): void
    {
        $updates = [];

        foreach ($uploadedByField as $field => $files) {
            $config = $this->getUploadFields()[$field] ?? [];
            $column = $config['column'] ?? null;
            $file = $files->first();

            if (is_string($column) && $column !== '' && $file instanceof File) {
                $updates[$column] = $file->url;
            }
        }

        if ($updates === []) {
            return;
        }

        static::withoutEvents(function () use ($updates): void {
            $this->forceFill($updates)->saveQuietly();
        });
    }

    protected function shouldReplaceS3Field(Request $request, string $field): bool
    {
        return $request->boolean("replace_{$field}")
            || in_array($field, $this->arrayInput($request, 'replace_uploads'), true)
            || in_array($field, $this->arrayInput($request, 'replace_files'), true)
            || in_array($field, $this->arrayInput($request, 'sync_uploads'), true)
            || in_array($field, $this->arrayInput($request, 'sync_files'), true);
    }

    /**
     * @return array<int, int|string>
     */
    protected function requestedS3FileIds(Request $request): array
    {
        return array_values(array_unique(array_merge(
            $this->arrayInput($request, 'delete_file_ids'),
            $this->arrayInput($request, 'delete_files'),
            $this->arrayInput($request, 'remove_file_ids'),
            $this->arrayInput($request, 'remove_files')
        )));
    }

    /**
     * @return array<int, string>
     */
    protected function requestedS3DeleteFields(Request $request): array
    {
        $fields = array_keys($this->getUploadFields());
        $requestedFields = array_merge(
            $this->arrayInput($request, 'delete_upload_fields'),
            $this->arrayInput($request, 'delete_file_fields'),
            $this->arrayInput($request, 'remove_upload_fields'),
            $this->arrayInput($request, 'remove_file_fields')
        );

        return collect($requestedFields)
            ->map(fn (mixed $field): string => (string) $field)
            ->filter(fn (string $field): bool => in_array($field, $fields, true))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<int, mixed>
     */
    protected function arrayInput(Request $request, string $key): array
    {
        $value = $request->input($key, []);

        if ($value === null || $value === '') {
            return [];
        }

        return is_array($value) ? collect($value)->flatten()->values()->all() : [$value];
    }
}

<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface FileManagerServiceInterface
{
    /**
     * @param array<string, mixed> $uploads
     */
    public function attachFiles(Model $model, array $uploads): Collection;

    public function replaceFiles(Model $model, string $field, mixed $files): Collection;

    /**
     * @param array<string, mixed> $uploads
     */
    public function syncFiles(Model $model, array $uploads): Collection;

    public function deleteFiles(Model $model, ?string $field = null): int;

    /**
     * @param array<int, int|string> $fileIds
     */
    public function deleteFileIds(Model $model, array $fileIds): int;

    public function getFiles(Model $model, string $field, ?string $format = null): Collection;

    /**
     * @return array{id: int, url: string, name: string, size: int, mime_type: string|null, disk: string, key: string}|null
     */
    public function getFile(Model $model, string $field, ?string $format = null): ?array;

    public function getFileUrl(Model $model, string $field): ?string;
}

<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\FileRepositoryInterface;
use App\Models\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class FileRepository implements FileRepositoryInterface
{
    /**
     * @param array<string, mixed> $attributes
     */
    public function create(array $attributes): File
    {
        return File::query()->create($attributes);
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public function bulkInsert(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        File::query()->insert($rows);
    }

    public function getByModel(Model $model, ?string $field = null, ?string $format = null): Collection
    {
        return File::query()
            ->where('entity_type', $model->getMorphClass())
            ->where('entity_id', $model->getKey())
            ->when($field !== null, fn ($query) => $query->where('entity_field', $field))
            ->when($format !== null, fn ($query) => $query->where('file_format', $format))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function firstByModel(Model $model, string $field, ?string $format = null): ?File
    {
        return File::query()
            ->where('entity_type', $model->getMorphClass())
            ->where('entity_id', $model->getKey())
            ->where('entity_field', $field)
            ->when($format !== null, fn ($query) => $query->where('file_format', $format))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();
    }

    public function delete(File $file): bool
    {
        return (bool) $file->delete();
    }

    public function deleteByModel(Model $model, ?string $field = null): int
    {
        return File::query()
            ->where('entity_type', $model->getMorphClass())
            ->where('entity_id', $model->getKey())
            ->when($field !== null, fn ($query) => $query->where('entity_field', $field))
            ->delete();
    }
}

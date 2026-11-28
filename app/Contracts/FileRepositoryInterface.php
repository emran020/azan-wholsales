<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface FileRepositoryInterface
{
    /**
     * @param array<string, mixed> $attributes
     */
    public function create(array $attributes): File;

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public function bulkInsert(array $rows): void;

    public function getByModel(Model $model, ?string $field = null, ?string $format = null): Collection;

    public function firstByModel(Model $model, string $field, ?string $format = null): ?File;

    public function delete(File $file): bool;

    public function deleteByModel(Model $model, ?string $field = null): int;
}

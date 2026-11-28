<?php

namespace App\Repositories\Contracts;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BrandRepositoryInterface
{
    public function listing(?string $keyword, int $perPage): LengthAwarePaginator;
    public function findOrFail(int $id): Brand;
    public function create(array $data): Brand;
    public function update(int $id, array $data): void;
    public function delete(int $id): void;
    public function hasProducts(int $id): bool;
    public function publish(int $id, string $column, int $status): void;
}

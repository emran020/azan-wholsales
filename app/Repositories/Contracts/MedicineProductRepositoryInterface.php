<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface MedicineProductRepositoryInterface
{
    public function paginate(string $keyword = '', int $perPage = 10, array $filters = []): LengthAwarePaginator;

    public function findOrFail(int $id, array $with = []): Product;

    public function create(array $data, array $categoryIds, array $prices): Product;

    public function update(int $id, array $data, array $categoryIds, array $prices): Product;

    public function delete(int $id): void;

    public function slugExists(string $slug): bool;

    public function skuExists(string $sku): bool;

    public function generateUniqueMedicineSku(): string;

    public function activeBrands(): Collection;

    public function activeWarehouses(): Collection;

    /**
     * All lookup data needed to render the create/edit Medicine forms.
     *
     * @return array<string, Collection>
     */
    public function formOptions(bool $onlyActiveWarehouses = false): array;
}

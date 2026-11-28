<?php

namespace App\Repositories\Contracts;

interface GenericRepositoryInterface
{
    public function all(string $keyword = '', int $perPage = 25);

    public function findOrFail(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id): void;

    public function allActive();

    public function activeCategories();

    public function productsForGeneric(int $genericId, string $keyword = '', int $perPage = 15);

    /**
     * @return array<int, int>
     */
    public function assignedCategoryIdsForGeneric(int $genericId): array;

    /**
     * @return array<int, int>
     */
    public function productIdsInCategoryProduct(int $genericId): array;

    public function assignCategoriesToProducts(array $categoryIds, array $productIds): int;

    /**
     * @return array{inserted: int, deleted: int, skipped: int, generic_inserted: int, generic_deleted: int}
     */
    public function syncCategoriesForGenericProducts(int $genericId, array $categoryIds, array $checkedProductIds): array;
}

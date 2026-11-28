<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BulkCategoryImportRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function filterProducts(array $filters, int $perPage = 25): LengthAwarePaginator;

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<int, int>  $excludedProductIds
     * @return array<int, int>
     */
    public function resolveFilteredProductIds(array $filters, array $excludedProductIds = []): array;

    /**
     * @param  array<int, int>  $productIds
     * @param  array<int, int>  $categoryIds
     * @return array{product_count: int, category_count: int, inserted: int, deleted: int, skipped: int}
     */
    public function assignCategoriesToProducts(array $productIds, array $categoryIds, string $mode = 'attach'): array;

    /**
     * @param  array<int, int>  $productIds
     * @param  array<int, int>  $categoryIds
     * @return array{product_count: int, category_count: int, deleted: int}
     */
    public function removeCategoriesFromProducts(array $productIds, array $categoryIds): array;

    /**
     * @return array{
     *     categories: array<int, array{id: int, name: string, label: string, depth: int, site: string, site_tag: string}>,
     *     brands: Collection<int, \App\Models\Brand>,
     *     generics: Collection<int, \App\Models\Generic>,
     *     product_forms: Collection<int, \App\Models\ProductForm>,
     *     warehouses: Collection<int, \App\Models\Warehouse>,
     *     product_types: array<int, string>
     * }
     */
    public function getFilterOptions(): array;

    /**
     * @return Collection<int, Category>
     */
    public function getCategories(): Collection;

    public function findByCode(string $code): ?Category;

    public function findBySlug(string $slug): ?Category;

    public function findByName(string $name, ?int $parentId = null): ?Category;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Category;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Category $category, array $data): Category;
}

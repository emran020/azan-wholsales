<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Generic;
use App\Models\Product;
use App\Repositories\Contracts\GenericRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GenericRepository implements GenericRepositoryInterface
{
    public function __construct(protected Generic $model) {}

    public function all(string $keyword = '', int $perPage = 25)
    {
        return $this->model
            ->withCount('products')
            ->when($keyword, fn($q) => $q->where('name', 'LIKE', "%{$keyword}%"))
            ->orderBy('name', 'ASC')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findOrFail(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): void
    {
        $this->model->where('id', $id)->update($data);
    }

    public function delete(int $id): void
    {
        $generic = $this->model->findOrFail($id);
        if (Schema::hasTable('category_generic')) {
            $generic->categories()->detach();
        }
        $generic->delete();
    }

    public function allActive()
    {
        return $this->model
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get(['id', 'name']);
    }

    public function activeCategories()
    {
        $all = Category::query()
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->get(['id', 'parent_id', 'name', 'status']);

        $byId = $all->keyBy('id');
        $childrenByParent = [];
        $roots = [];

        foreach ($all as $cat) {
            $parentId = (int) ($cat->parent_id ?? 0);
            if ($parentId > 0 && $byId->has($parentId) && $parentId !== (int) $cat->id) {
                $childrenByParent[$parentId][] = $cat;
            } else {
                $roots[] = $cat;
            }
        }

        $options = [];
        $visited = [];

        $walk = function ($cat, int $depth, ?string $parentName) use (&$walk, &$options, &$visited, &$childrenByParent): void {
            $id = (int) $cat->id;
            if (isset($visited[$id])) {
                return;
            }
            $visited[$id] = true;

            if ($depth === 0) {
                $label = mb_strtoupper((string) $cat->name);
            } else {
                $arrows = str_repeat('➡ ', $depth);
                $label = $arrows . $cat->name . ($parentName ? " ({$parentName})" : '');
            }

            $options[] = [
                'id'    => $id,
                'name'  => (string) $cat->name,
                'label' => $label,
                'depth' => $depth,
            ];

            foreach ($childrenByParent[$id] ?? [] as $child) {
                $walk($child, $depth + 1, (string) $cat->name);
            }
        };

        foreach ($roots as $root) {
            $walk($root, 0, null);
        }

        return collect($options);
    }

    public function productsForGeneric(int $genericId, string $keyword = '', int $perPage = 15)
    {
        $trimmedKeyword = trim($keyword);

        return Product::query()
            ->with([
                'brand:id,brand_name',
                'categories' => fn ($query) => $query
                    ->where('categories.status', 1)
                    ->distinct()
                    ->orderBy('categories.name', 'ASC'),
                'productForm:id,name',
                'unit:id,name',
                'prices',
                'files',
                'productImages',
            ])
            ->where('generic_id', $genericId)
            ->withFilters($trimmedKeyword)
            ->orderByDesc('id')
            ->paginate(max(1, min($perPage, 100)))
            ->withPath(route('admin.generics.show', $genericId))
            ->appends($trimmedKeyword !== '' ? ['keyword' => $trimmedKeyword] : []);
    }

    public function assignedCategoryIdsForGeneric(int $genericId): array
    {
        if (Schema::hasTable('category_generic')) {
            $genericCategoryIds = DB::table('category_generic')
                ->join('categories', 'categories.id', '=', 'category_generic.category_id')
                ->where('category_generic.generic_id', $genericId)
                ->where('categories.status', 1)
                ->whereNull('categories.deleted_at')
                ->distinct()
                ->orderBy('categories.name')
                ->pluck('category_generic.category_id')
                ->map(static fn ($id): int => (int) $id)
                ->values()
                ->all();

            if ($genericCategoryIds !== []) {
                return $genericCategoryIds;
            }
        }

        return DB::table('category_product')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->join('categories', 'categories.id', '=', 'category_product.category_id')
            ->where('products.generic_id', $genericId)
            ->whereNull('products.deleted_at')
            ->where('categories.status', 1)
            ->whereNull('categories.deleted_at')
            ->distinct()
            ->orderBy('categories.name')
            ->pluck('category_product.category_id')
            ->map(static fn ($id): int => (int) $id)
            ->values()
            ->all();
    }

    public function productIdsInCategoryProduct(int $genericId): array
    {
        return DB::table('category_product')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->join('categories', 'categories.id', '=', 'category_product.category_id')
            ->where('products.generic_id', $genericId)
            ->whereNull('products.deleted_at')
            ->where('categories.status', 1)
            ->whereNull('categories.deleted_at')
            ->distinct()
            ->pluck('category_product.product_id')
            ->map(static fn ($id): int => (int) $id)
            ->values()
            ->all();
    }

    public function assignCategoriesToProducts(array $categoryIds, array $productIds): int
    {
        $categoryIds = array_values(array_unique(array_filter(
            array_map('intval', $categoryIds),
            static fn (int $id): bool => $id > 0
        )));
        $productIds = array_values(array_unique(array_filter(
            array_map('intval', $productIds),
            static fn (int $id): bool => $id > 0
        )));

        if ($categoryIds === [] || $productIds === []) {
            return 0;
        }

        return DB::transaction(function () use ($categoryIds, $productIds): int {
            $existingPairs = DB::table('category_product')
                ->whereIn('category_id', $categoryIds)
                ->whereIn('product_id', $productIds)
                ->lockForUpdate()
                ->get(['category_id', 'product_id'])
                ->mapWithKeys(static fn ($row): array => [((int) $row->category_id) . ':' . ((int) $row->product_id) => true])
                ->all();

            $rowsToInsert = [];

            foreach ($categoryIds as $categoryId) {
                foreach ($productIds as $productId) {
                    $key = $categoryId . ':' . $productId;
                    if (! isset($existingPairs[$key])) {
                        $rowsToInsert[] = [
                            'category_id' => $categoryId,
                            'product_id'  => $productId,
                        ];
                        $existingPairs[$key] = true;
                    }
                }
            }

            if ($rowsToInsert !== []) {
                foreach (array_chunk($rowsToInsert, 1000) as $chunk) {
                    DB::table('category_product')->insert($chunk);
                }
            }

            return count($rowsToInsert);
        });
    }

    public function syncCategoriesForGenericProducts(int $genericId, array $categoryIds, array $checkedProductIds): array
    {
        $categoryIds = array_values(array_unique(array_filter(
            array_map('intval', $categoryIds),
            static fn (int $id): bool => $id > 0
        )));
        $checkedProductIds = array_values(array_unique(array_filter(
            array_map('intval', $checkedProductIds),
            static fn (int $id): bool => $id > 0
        )));

        return DB::transaction(function () use ($genericId, $categoryIds, $checkedProductIds): array {
            $allGenericProductIds = Product::query()
                ->where('generic_id', $genericId)
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->values()
                ->all();

            $activeCategoryIds = Category::query()
                ->where('status', 1)
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->values()
                ->all();

            $checkedSet = array_flip($checkedProductIds);
            $validCheckedIds = array_values(array_filter(
                $allGenericProductIds,
                static fn (int $pid): bool => isset($checkedSet[$pid])
            ));
            $uncheckedIds = array_values(array_diff($allGenericProductIds, $validCheckedIds));

            $deletedCount = 0;

            // 1. Delete active category links from unchecked products of this generic
            if ($uncheckedIds !== [] && $activeCategoryIds !== []) {
                foreach (array_chunk($uncheckedIds, 1000) as $productChunk) {
                    $deletedCount += DB::table('category_product')
                        ->whereIn('product_id', $productChunk)
                        ->whereIn('category_id', $activeCategoryIds)
                        ->delete();
                }
            }

            if ($validCheckedIds === [] || $categoryIds === []) {
                $genericSync = $this->syncCategoryGenericPivot($genericId, [], $activeCategoryIds);

                return [
                    'inserted'         => 0,
                    'deleted'          => $deletedCount,
                    'skipped'          => 0,
                    'generic_inserted' => $genericSync['inserted'],
                    'generic_deleted'  => $genericSync['deleted'],
                ];
            }

            // 2. Sync category_generic pivot for this generic_id & selected category_ids
            $genericSync = $this->syncCategoryGenericPivot($genericId, $categoryIds, $activeCategoryIds);

            // 3. Delete deselected active categories from checked products
            $deselectedActiveCategoryIds = array_values(array_diff($activeCategoryIds, $categoryIds));
            if ($deselectedActiveCategoryIds !== []) {
                foreach (array_chunk($validCheckedIds, 1000) as $productChunk) {
                    $deletedCount += DB::table('category_product')
                        ->whereIn('product_id', $productChunk)
                        ->whereIn('category_id', $deselectedActiveCategoryIds)
                        ->delete();
                }
            }

            // 4. Lock existing pairs and insert only missing (category_id, product_id) pairs
            $existingPairs = DB::table('category_product')
                ->whereIn('category_id', $categoryIds)
                ->whereIn('product_id', $validCheckedIds)
                ->lockForUpdate()
                ->get(['category_id', 'product_id'])
                ->mapWithKeys(static fn ($row): array => [((int) $row->category_id) . ':' . ((int) $row->product_id) => true])
                ->all();

            $rowsToInsert = [];
            $skippedCount = 0;

            foreach ($categoryIds as $categoryId) {
                foreach ($validCheckedIds as $productId) {
                    $key = $categoryId . ':' . $productId;
                    if (isset($existingPairs[$key])) {
                        $skippedCount++;
                        continue;
                    }

                    $rowsToInsert[] = [
                        'category_id' => $categoryId,
                        'product_id'  => $productId,
                    ];
                    $existingPairs[$key] = true;
                }
            }

            if ($rowsToInsert !== []) {
                foreach (array_chunk($rowsToInsert, 1000) as $chunk) {
                    DB::table('category_product')->insert($chunk);
                }
            }

            return [
                'inserted'         => count($rowsToInsert),
                'deleted'          => $deletedCount,
                'skipped'          => $skippedCount,
                'generic_inserted' => $genericSync['inserted'],
                'generic_deleted'  => $genericSync['deleted'],
            ];
        });
    }

    /**
     * Sync (generic_id, category_id) rows in `category_generic` without duplicates.
     *
     * @param  array<int, int>  $categoryIds
     * @param  array<int, int>  $activeCategoryIds
     * @return array{inserted: int, deleted: int}
     */
    private function syncCategoryGenericPivot(int $genericId, array $categoryIds, array $activeCategoryIds): array
    {
        if (! Schema::hasTable('category_generic')) {
            return ['inserted' => 0, 'deleted' => 0];
        }

        $deleted = 0;

        if ($categoryIds === []) {
            if ($activeCategoryIds !== []) {
                $deleted = DB::table('category_generic')
                    ->where('generic_id', $genericId)
                    ->whereIn('category_id', $activeCategoryIds)
                    ->delete();
            }

            return ['inserted' => 0, 'deleted' => $deleted];
        }

        $deselectedCategoryIds = array_values(array_diff($activeCategoryIds, $categoryIds));
        if ($deselectedCategoryIds !== []) {
            $deleted = DB::table('category_generic')
                ->where('generic_id', $genericId)
                ->whereIn('category_id', $deselectedCategoryIds)
                ->delete();
        }

        $existingCategoryIds = DB::table('category_generic')
            ->where('generic_id', $genericId)
            ->whereIn('category_id', $categoryIds)
            ->lockForUpdate()
            ->pluck('category_id')
            ->mapWithKeys(static fn ($cid): array => [(int) $cid => true])
            ->all();

        $now = now();
        $rowsToInsert = [];

        foreach ($categoryIds as $categoryId) {
            if (! isset($existingCategoryIds[$categoryId])) {
                $rowsToInsert[] = [
                    'category_id' => $categoryId,
                    'generic_id'  => $genericId,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                $existingCategoryIds[$categoryId] = true;
            }
        }

        if ($rowsToInsert !== []) {
            DB::table('category_generic')->insert($rowsToInsert);
        }

        return [
            'inserted' => count($rowsToInsert),
            'deleted'  => $deleted,
        ];
    }
}

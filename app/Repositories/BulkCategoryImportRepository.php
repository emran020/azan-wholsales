<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Generic;
use App\Models\Product;
use App\Models\ProductForm;
use App\Models\Warehouse;
use App\Repositories\Contracts\BulkCategoryImportRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BulkCategoryImportRepository implements BulkCategoryImportRepositoryInterface
{
    public const PRODUCT_TYPES = [
        1 => 'Single Product',
        2 => 'Group Product',
        3 => 'Combo Product',
        4 => 'Medicine Product',
    ];

    public function filterProducts(array $filters, int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->buildFilteredProductsQuery($filters)
            ->with([
                'brand:id,brand_name',
                'categories' => fn ($q) => $q->distinct()->orderBy('categories.name', 'ASC'),
                'generic:id,name',
                'productForm:id,name',
                'unit:id,name',
                'files',
                'productImages',
            ]);

        // Sorting
        $sort = (string) ($filters['sort'] ?? 'id_desc');
        match ($sort) {
            'id_asc'     => $query->orderBy('products.id', 'ASC'),
            'name_asc'   => $query->orderBy('products.name', 'ASC')->orderByDesc('products.id'),
            'name_desc'  => $query->orderBy('products.name', 'DESC')->orderByDesc('products.id'),
            'sku_asc'    => $query->orderBy('products.sku', 'ASC')->orderByDesc('products.id'),
            'sku_desc'   => $query->orderBy('products.sku', 'DESC')->orderByDesc('products.id'),
            'price_asc'  => $query->orderByRaw('COALESCE(pp.selling_price, 0) ASC')->orderByDesc('products.id'),
            'price_desc' => $query->orderByRaw('COALESCE(pp.selling_price, 0) DESC')->orderByDesc('products.id'),
            'cost_asc'   => $query->orderByRaw('COALESCE(products.cost_price, 0) ASC')->orderByDesc('products.id'),
            'cost_desc'  => $query->orderByRaw('COALESCE(products.cost_price, 0) DESC')->orderByDesc('products.id'),
            'stock_desc' => $query->orderByRaw('COALESCE(pp.total_stock, 0) DESC')->orderByDesc('products.id'),
            'stock_asc'  => $query->orderByRaw('COALESCE(pp.total_stock, 0) ASC')->orderByDesc('products.id'),
            default      => $query->orderByDesc('products.id'),
        };

        return $query
            ->paginate(max(1, min($perPage, 200)))
            ->withQueryString();
    }

    public function resolveFilteredProductIds(array $filters, array $excludedProductIds = []): array
    {
        $query = $this->buildFilteredProductsQuery($filters);

        if ($excludedProductIds !== []) {
            $query->whereNotIn('products.id', $excludedProductIds);
        }

        return $query
            ->pluck('products.id')
            ->map(static fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function assignCategoriesToProducts(array $productIds, array $categoryIds, string $mode = 'attach'): array
    {
        $productIds = array_values(array_unique(array_filter(
            array_map('intval', $productIds),
            static fn (int $id): bool => $id > 0
        )));

        $categoryIds = array_values(array_unique(array_filter(
            array_map('intval', $categoryIds),
            static fn (int $id): bool => $id > 0
        )));

        if ($productIds === [] || $categoryIds === []) {
            return [
                'product_count'  => count($productIds),
                'category_count' => count($categoryIds),
                'inserted'       => 0,
                'deleted'        => 0,
                'skipped'        => 0,
            ];
        }

        // Only operate on existing, non-deleted products
        $validProductIds = [];
        foreach (array_chunk($productIds, 1000) as $chunk) {
            $ids = Product::query()
                ->whereIn('id', $chunk)
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->all();
            $validProductIds = array_merge($validProductIds, $ids);
        }
        $validProductIds = array_values(array_unique($validProductIds));

        if ($validProductIds === []) {
            return [
                'product_count'  => 0,
                'category_count' => count($categoryIds),
                'inserted'       => 0,
                'deleted'        => 0,
                'skipped'        => 0,
            ];
        }

        return DB::transaction(function () use ($validProductIds, $categoryIds, $mode): array {
            $deletedCount = 0;

            if ($mode === 'sync') {
                foreach (array_chunk($validProductIds, 1000) as $productChunk) {
                    $deletedCount += DB::table('category_product')
                        ->whereIn('product_id', $productChunk)
                        ->whereNotIn('category_id', $categoryIds)
                        ->delete();
                }
            }

            $existingPairs = [];
            foreach (array_chunk($validProductIds, 1000) as $productChunk) {
                $chunkPairs = DB::table('category_product')
                    ->whereIn('category_id', $categoryIds)
                    ->whereIn('product_id', $productChunk)
                    ->lockForUpdate()
                    ->get(['category_id', 'product_id']);

                foreach ($chunkPairs as $row) {
                    $existingPairs[((int) $row->category_id) . ':' . ((int) $row->product_id)] = true;
                }
            }

            $rowsToInsert = [];
            $skippedCount = 0;

            foreach ($categoryIds as $categoryId) {
                foreach ($validProductIds as $productId) {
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
                'product_count'  => count($validProductIds),
                'category_count' => count($categoryIds),
                'inserted'       => count($rowsToInsert),
                'deleted'        => $deletedCount,
                'skipped'        => $skippedCount,
            ];
        });
    }

    public function removeCategoriesFromProducts(array $productIds, array $categoryIds): array
    {
        $productIds = array_values(array_unique(array_filter(
            array_map('intval', $productIds),
            static fn (int $id): bool => $id > 0
        )));

        $categoryIds = array_values(array_unique(array_filter(
            array_map('intval', $categoryIds),
            static fn (int $id): bool => $id > 0
        )));

        if ($productIds === [] || $categoryIds === []) {
            return [
                'product_count'  => count($productIds),
                'category_count' => count($categoryIds),
                'deleted'        => 0,
            ];
        }

        // Only operate on existing, non-deleted products
        $validProductIds = [];
        foreach (array_chunk($productIds, 1000) as $chunk) {
            $ids = Product::query()
                ->whereIn('id', $chunk)
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->all();
            $validProductIds = array_merge($validProductIds, $ids);
        }
        $validProductIds = array_values(array_unique($validProductIds));

        if ($validProductIds === []) {
            return [
                'product_count'  => 0,
                'category_count' => count($categoryIds),
                'deleted'        => 0,
            ];
        }

        $deletedCount = DB::transaction(function () use ($validProductIds, $categoryIds): int {
            $deleted = 0;

            foreach (array_chunk($validProductIds, 1000) as $productChunk) {
                $deleted += DB::table('category_product')
                    ->whereIn('product_id', $productChunk)
                    ->whereIn('category_id', $categoryIds)
                    ->delete();
            }

            return $deleted;
        });

        return [
            'product_count'  => count($validProductIds),
            'category_count' => count($categoryIds),
            'deleted'        => $deletedCount,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function buildFilteredProductsQuery(array $filters): Builder
    {
        $today = now()->toDateString();
        $warehouseId = ($filters['warehouse_id'] ?? '') !== '' ? (int) $filters['warehouse_id'] : null;

        $priceSubquery = DB::table('product_prices')
            ->whereNull('deleted_at')
            ->when($warehouseId !== null, fn ($q) => $q->where('warehouse_id', $warehouseId))
            ->groupBy('product_id')
            ->selectRaw(
                $warehouseId !== null
                    ? 'product_id,
                       COALESCE(SUM(quantity), 0) as total_stock,
                       COALESCE(MAX(price), 0) as selling_price,
                       COALESCE(MAX(CASE WHEN offer_price > 0 AND offer_start_date <= ? AND offer_end_date >= ? THEN offer_price END), 0) as active_offer_price'
                    : 'product_id,
                       COALESCE(SUM(quantity), 0) as total_stock,
                       COALESCE(MAX(CASE WHEN warehouse_id = 1 THEN price END), MAX(price), 0) as selling_price,
                       COALESCE(MAX(CASE WHEN warehouse_id = 1 AND offer_price > 0 AND offer_start_date <= ? AND offer_end_date >= ? THEN offer_price END), 0) as active_offer_price',
                [$today, $today]
            );

        $query = Product::query()
            ->leftJoinSub($priceSubquery, 'pp', 'pp.product_id', '=', 'products.id')
            ->select([
                'products.*',
                DB::raw('COALESCE(pp.total_stock, 0) as total_stock'),
                DB::raw('COALESCE(pp.selling_price, 0) as selling_price'),
                DB::raw('COALESCE(pp.active_offer_price, 0) as active_offer_price'),
            ]);

        // Keyword search: Name, SKU, Barcode, Slug, or numeric ID
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $query->where(function (Builder $q) use ($keyword): void {
                $q->where('products.name', 'LIKE', "%{$keyword}%")
                    ->orWhere('products.sku', 'LIKE', "%{$keyword}%")
                    ->orWhere('products.bar_code', 'LIKE', "%{$keyword}%")
                    ->orWhere('products.slug', 'LIKE', "%{$keyword}%");

                if (ctype_digit($keyword)) {
                    $q->orWhere('products.id', (int) $keyword);
                }
            });
        }

        // Category filter (supports single or multiple IDs, 'uncategorized', and 'categorized')
        $rawCategoryFilter = $filters['category_id'] ?? [];
        if (! is_array($rawCategoryFilter)) {
            $rawCategoryFilter = $rawCategoryFilter !== '' ? [(string) $rawCategoryFilter] : [];
        }

        $categoryValues = array_values(array_unique(array_filter(
            array_map(static fn ($v): string => trim((string) $v), $rawCategoryFilter),
            static fn (string $v): bool => $v !== ''
        )));

        if ($categoryValues !== []) {
            $includeUncategorized = in_array('uncategorized', $categoryValues, true);
            $includeCategorized = in_array('categorized', $categoryValues, true);
            $numericCategoryIds = array_values(array_unique(array_map(
                'intval',
                array_filter($categoryValues, static fn (string $v): bool => ctype_digit($v) && (int) $v > 0)
            )));

            if (! ($includeUncategorized && $includeCategorized)) {
                $query->where(function (Builder $q) use ($includeUncategorized, $includeCategorized, $numericCategoryIds): void {
                    if ($includeCategorized) {
                        $q->orWhereHas('categories');
                    } elseif ($numericCategoryIds !== []) {
                        $q->orWhereHas('categories', fn (Builder $sub) => $sub->whereIn('categories.id', $numericCategoryIds));
                    }

                    if ($includeUncategorized) {
                        $q->orWhereDoesntHave('categories');
                    }
                });
            }
        }

        // Match ALL Categories filter (AND logic: product must have every selected category assigned)
        $rawCategoryAll = $filters['category_all_ids'] ?? [];
        if (! is_array($rawCategoryAll)) {
            $rawCategoryAll = $rawCategoryAll !== '' ? [(string) $rawCategoryAll] : [];
        }
        $requiredCategoryIds = array_values(array_unique(array_map(
            'intval',
            array_filter(
                array_map(static fn ($v): string => trim((string) $v), $rawCategoryAll),
                static fn (string $v): bool => ctype_digit($v) && (int) $v > 0
            )
        )));

        foreach ($requiredCategoryIds as $requiredCategoryId) {
            $query->whereHas('categories', fn (Builder $sub) => $sub->where('categories.id', $requiredCategoryId));
        }

        // Brand filter (specific ID or no brand)
        $brandFilter = (string) ($filters['brand_id'] ?? '');
        if ($brandFilter === 'none') {
            $query->where(function (Builder $q): void {
                $q->whereNull('products.brand_id')
                    ->orWhere('products.brand_id', 0);
            });
        } elseif ($brandFilter !== '' && ctype_digit($brandFilter)) {
            $query->where('products.brand_id', (int) $brandFilter);
        }

        // Product type filter (defaults to Single Product = 1; 'all' shows all types)
        $productType = (string) ($filters['product_type'] ?? '1');
        if ($productType !== '' && $productType !== 'all' && ctype_digit($productType)) {
            $query->where('products.product_type', (int) $productType);
        }

        // Generic filter
        if (($filters['generic_id'] ?? '') !== '') {
            $query->where('products.generic_id', (int) $filters['generic_id']);
        }

        // Product form filter
        if (($filters['product_form_id'] ?? '') !== '') {
            $query->where('products.product_form_id', (int) $filters['product_form_id']);
        }

        // Stock status filter
        $stockStatus = (string) ($filters['stock_status'] ?? '');
        if ($stockStatus === 'in_stock') {
            $query->whereRaw('COALESCE(pp.total_stock, 0) > 0');
        } elseif ($stockStatus === 'out_of_stock') {
            $query->whereRaw('COALESCE(pp.total_stock, 0) <= 0');
        } elseif ($stockStatus === 'low_stock') {
            $query->whereRaw(
                "COALESCE(pp.total_stock, 0) > 0 AND COALESCE(pp.total_stock, 0) <= CASE WHEN CAST(COALESCE(NULLIF(products.stock_aleart, ''), '0') AS UNSIGNED) > 0 THEN CAST(products.stock_aleart AS UNSIGNED) ELSE 10 END"
            );
        }

        // Stock range filter
        if (($filters['stock_min'] ?? '') !== '') {
            $query->whereRaw('COALESCE(pp.total_stock, 0) >= ?', [(float) $filters['stock_min']]);
        }
        if (($filters['stock_max'] ?? '') !== '') {
            $query->whereRaw('COALESCE(pp.total_stock, 0) <= ?', [(float) $filters['stock_max']]);
        }

        // Price range filter
        if (($filters['price_min'] ?? '') !== '') {
            $query->whereRaw('COALESCE(pp.selling_price, 0) >= ?', [(float) $filters['price_min']]);
        }
        if (($filters['price_max'] ?? '') !== '') {
            $query->whereRaw('COALESCE(pp.selling_price, 0) <= ?', [(float) $filters['price_max']]);
        }

        // Active offer filter
        if (($filters['has_offer'] ?? '') === '1') {
            $query->whereRaw('COALESCE(pp.active_offer_price, 0) > 0');
        } elseif (($filters['has_offer'] ?? '') === '0') {
            $query->whereRaw('COALESCE(pp.active_offer_price, 0) <= 0');
        }

        // Status (SaversPharma)
        if (($filters['status'] ?? '') !== '') {
            $query->where('products.status', (int) $filters['status']);
        }

        // Status (Eurasia)
        if (($filters['status_2'] ?? '') !== '') {
            $query->where('products.status_2', (int) $filters['status_2']);
        }

        // Cold chain
        if (($filters['cold_chain'] ?? '') !== '') {
            $query->where('products.cold_chain', (int) $filters['cold_chain']);
        }

        // Boolean product flags
        $flag = (string) ($filters['flag'] ?? '');
        if ($flag !== '') {
            match ($flag) {
                'featured'                => $query->where('products.featured', 1),
                'top_selling'             => $query->where('products.top_selling', 1),
                'hide_shop'               => $query->where('products.hide_shop', 1),
                'hide_pos'                => $query->where('products.hide_pos', 1),
                'preorder_enabled'        => $query->where('products.preorder_enabled', 1),
                'age_restriction_enabled' => $query->where('products.age_restriction_enabled', 1),
                default                   => null,
            };
        }

        // Created date range
        if (($filters['date_from'] ?? '') !== '') {
            $query->whereDate('products.created_at', '>=', (string) $filters['date_from']);
        }
        if (($filters['date_to'] ?? '') !== '') {
            $query->whereDate('products.created_at', '<=', (string) $filters['date_to']);
        }

        return $query;
    }

    public function getFilterOptions(): array
    {
        return [
            'categories'    => $this->buildCategoryTreeOptions(),
            'brands'        => Brand::query()->orderBy('brand_name', 'ASC')->get(['id', 'brand_name']),
            'generics'      => Generic::query()->orderBy('name', 'ASC')->get(['id', 'name']),
            'product_forms' => ProductForm::query()->orderBy('name', 'ASC')->get(['id', 'name']),
            'warehouses'    => Warehouse::query()->where('status', 1)->orderBy('id', 'ASC')->get(['id', 'name']),
            'product_types' => self::PRODUCT_TYPES,
        ];
    }

    public function getCategories(): Collection
    {
        return Category::query()
            ->select(['id', 'code', 'name', 'slug', 'parent_id', 'web_id'])
            ->orderBy('name')
            ->get();
    }

    public function findByCode(string $code): ?Category
    {
        return Category::query()
            ->where('code', $code)
            ->first();
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::query()
            ->where('slug', $slug)
            ->first();
    }

    public function findByName(string $name, ?int $parentId = null): ?Category
    {
        return Category::query()
            ->where('name', $name)
            ->when(
                $parentId === null,
                fn ($query) => $query->whereNull('parent_id'),
                fn ($query) => $query->where('parent_id', $parentId),
            )
            ->first();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category->fresh() ?? $category;
    }

    /**
     * @return array<int, array{id: int, name: string, label: string, depth: int, site: string, site_tag: string}>
     */
    private function buildCategoryTreeOptions(): array
    {
        $all = Category::query()
            ->orderBy('name', 'ASC')
            ->get(['id', 'parent_id', 'name', 'status', 'status_2']);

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

            $status = (int) ($cat->status ?? 0);
            $status2 = (int) ($cat->status_2 ?? 0);

            if ($status === 1 && $status2 === 1) {
                $site = 'all';
                $siteTag = '[All]';
            } elseif ($status === 1) {
                $site = 'savers';
                $siteTag = '[Savers]';
            } elseif ($status2 === 1) {
                $site = 'eurasia';
                $siteTag = '[Eurasia]';
            } else {
                $site = 'unpublish';
                $siteTag = '[Unpublish]';
            }

            $options[] = [
                'id'       => $id,
                'name'     => (string) $cat->name,
                'label'    => $label,
                'depth'    => $depth,
                'site'     => $site,
                'site_tag' => $siteTag,
            ];

            foreach ($childrenByParent[$id] ?? [] as $child) {
                $walk($child, $depth + 1, (string) $cat->name);
            }
        };

        foreach ($roots as $root) {
            $walk($root, 0, null);
        }

        foreach ($all as $cat) {
            if (! isset($visited[(int) $cat->id])) {
                $walk($cat, 0, null);
            }
        }

        return $options;
    }
}

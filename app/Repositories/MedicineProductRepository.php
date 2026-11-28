<?php

namespace App\Repositories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ManufactureCountry;
use App\Models\Product;
use App\Models\ProductAvailability;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Warehouse;
use App\Repositories\Contracts\MedicineProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MedicineProductRepository implements MedicineProductRepositoryInterface
{
    private const PRODUCT_TYPE = 4;

    public function __construct(protected Product $model) {}

    public function paginate(string $keyword = '', int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with([
                'brand',
                'categories',
                'unit',
                'generic',
                'productForm',
                'productPrices' => fn ($query) => $query->with('warehouse'),
                // Row thumbnails resolve S3 first with a legacy fallback; load
                // both sources up front instead of querying per row.
                'files',
                'productImages',
            ])
            ->where('product_type', self::PRODUCT_TYPE)
            ->when($filters['generic_id'] ?? null, fn ($query, $genericId) => $query->where('generic_id', $genericId))
            ->when($filters['product_form_id'] ?? null, fn ($query, $formId) => $query->where('product_form_id', $formId))
            ->when($filters['brand_id'] ?? null, fn ($query, $brandId) => $query->where('brand_id', $brandId))
            ->when(($filters['cold_chain'] ?? '') !== '', fn ($query) => $query->where('cold_chain', (bool) $filters['cold_chain']))
            ->when(($filters['status'] ?? '') !== '', fn ($query) => $query->where('status', (int) $filters['status']))
            ->orderBy('id', 'DESC')
            ->withFilters($keyword)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findOrFail(int $id, array $with = []): Product
    {
        return $this->model
            ->with($with)
            ->where('product_type', self::PRODUCT_TYPE)
            ->findOrFail($id);
    }

    public function create(array $data, array $categoryIds, array $prices): Product
    {
        Brand::findOrFail($data['brand_id']);

        $product = $this->model->create($data);

        $this->syncCategories($product, $data['brand_id'] ?? null, $categoryIds);

        $product->productPrices()->createMany($prices);

        return $product;
    }

    public function update(int $id, array $data, array $categoryIds, array $prices): Product
    {
        $product = $this->model->where('product_type', self::PRODUCT_TYPE)->findOrFail($id);
        $product->update($data);

        if ($categoryIds !== []) {
            $product->categories()->detach();

            if ($brand = Brand::find($data['brand_id'] ?? null)) {
                $brand->categories()->detach();
            }

            $this->syncCategories($product, $data['brand_id'] ?? null, $categoryIds);
        }

        if ($prices !== []) {
            $product->productPrices()->forceDelete();
            $product->productPrices()->createMany($prices);
        }

        return $product;
    }

    public function delete(int $id): void
    {
        $product = $this->model->where('product_type', self::PRODUCT_TYPE)->findOrFail($id);
        $product->categories()->detach();
        $product->productPrices()->delete();
        $product->delete();
    }

    public function slugExists(string $slug): bool
    {
        return $this->model->where('slug', $slug)->exists();
    }

    public function skuExists(string $sku): bool
    {
        return $this->model->withTrashed()->where('sku', $sku)->exists();
    }

    public function generateUniqueMedicineSku(): string
    {
        $maxNum = (int) $this->model->withTrashed()
            ->where('sku', 'like', 'MED-%')
            ->selectRaw("MAX(CAST(SUBSTRING(sku, 5) AS UNSIGNED)) as max_num")
            ->value('max_num');

        $next = max($maxNum + 1, 1);
        $candidate = 'MED-' . $next;

        while ($this->skuExists($candidate)) {
            $next++;
            $candidate = 'MED-' . $next;
        }

        return $candidate;
    }

    public function activeBrands(): Collection
    {
        return Brand::orderBy('brand_name', 'ASC')->get();
    }

    public function activeWarehouses(): Collection
    {
        return Warehouse::where('status', 1)->get();
    }

    /**
     * @return array<string, Collection>
     */
    public function formOptions(bool $onlyActiveWarehouses = false): array
    {
        return [
            'catgories' => Category::with([
                'subcategories' => fn ($query) => $query->with('subcategories'),
                'parent',
            ])->orderBy('name', 'ASC')->whereNull('parent_id')->get(),
            'brands' => $this->activeBrands(),
            'colors' => ProductColor::orderBy('name', 'ASC')->get(),
            'sizes' => ProductSize::orderBy('name', 'ASC')->get(),
            'm_countries' => ManufactureCountry::all(),
            'warehouses' => $onlyActiveWarehouses
                ? Warehouse::where('status', 1)->orderBy('id', 'ASC')->get()
                : Warehouse::orderBy('id', 'ASC')->get(),
            'product_units' => ProductUnit::orderBy('id', 'ASC')->get(),
            'product_availability' => ProductAvailability::orderBy('title', 'ASC')->get(),
        ];
    }

    private function syncCategories(Product $product, ?int $brandId, array $categoryIds): void
    {
        if ($categoryIds === []) {
            return;
        }

        $product->categories()->attach($categoryIds);

        if ($brandId && ($brand = Brand::find($brandId))) {
            $brand->categories()->attach($categoryIds);
        }
    }
}

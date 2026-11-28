<?php

namespace App\Repositories;

use App\Models\Brand;
use App\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BrandRepository implements BrandRepositoryInterface
{
    public function listing(?string $keyword, int $perPage): LengthAwarePaginator
    {
        return Brand::with('files')->when($keyword, function ($query) use ($keyword) {
            $query->where(fn ($query) => $query->where('brand_name', 'LIKE', "%{$keyword}%")
                ->orWhere('slug', 'LIKE', "%{$keyword}%"));
        })->orderByDesc('id')->paginate($perPage)->withQueryString();
    }

    public function findOrFail(int $id): Brand
    {
        return Brand::findOrFail($id);
    }

    public function create(array $data): Brand
    {
        return Brand::create($data);
    }

    public function update(int $id, array $data): void
    {
        // Instance update fires the saved event required by HasS3Upload.
        $this->findOrFail($id)->update($data);
    }

    public function delete(int $id): void
    {
        $this->findOrFail($id)->delete();
    }

    public function hasProducts(int $id): bool
    {
        return $this->findOrFail($id)->products()->exists();
    }

    public function publish(int $id, string $column, int $status): void
    {
        DB::transaction(function () use ($id, $column, $status) {
            $brand = $this->findOrFail($id);
            $brand->update([$column => $status]);
            foreach ($brand->products as $product) {
                $product->update([$column => $status]);
            }
        });
    }
}

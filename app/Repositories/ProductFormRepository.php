<?php

namespace App\Repositories;

use App\Models\ProductForm;
use App\Repositories\Contracts\ProductFormRepositoryInterface;

class ProductFormRepository implements ProductFormRepositoryInterface
{
    public function __construct(protected ProductForm $model) {}

    public function all(string $keyword = '', int $perPage = 25)
    {
        return $this->model
            ->when($keyword, fn($q) => $q->where('name', 'LIKE', "%{$keyword}%")
                ->orWhere('name_bn', 'LIKE', "%{$keyword}%"))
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
        $this->model->findOrFail($id)->delete();
    }

    public function allActive()
    {
        return $this->model
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get(['id', 'name', 'name_bn']);
    }
}

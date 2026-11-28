<?php

namespace App\Repositories\Contracts;

interface ProductFormRepositoryInterface
{
    public function all(string $keyword = '', int $perPage = 25);

    public function findOrFail(int $id);

    public function create(array $data);

    public function update(int $id, array $data): void;

    public function delete(int $id): void;

    public function allActive();
}

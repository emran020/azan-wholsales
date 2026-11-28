<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Ai\AiBudget;
use Illuminate\Support\Collection;

interface AiBudgetRepositoryInterface
{
    public function allActive(): Collection;

    /** Budgets that apply to one call, most specific first. */
    public function applicableTo(string $feature, ?int $userId): Collection;

    public function upsert(array $data): AiBudget;

    public function delete(int $id): void;
}

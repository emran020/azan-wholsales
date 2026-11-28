<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiBudget;
use App\Repositories\Contracts\AiBudgetRepositoryInterface;
use Illuminate\Support\Collection;

class AiBudgetRepository implements AiBudgetRepositoryInterface
{
    public function __construct(protected AiBudget $model) {}

    public function allActive(): Collection
    {
        return $this->model->where('is_active', true)->orderBy('scope')->get();
    }

    public function applicableTo(string $feature, ?int $userId): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->where(function ($q) use ($feature, $userId): void {
                $q->where('scope', 'global')
                    ->orWhere(fn ($w) => $w->where('scope', 'feature')->where('scope_key', $feature));

                if ($userId !== null) {
                    $q->orWhere(fn ($w) => $w->where('scope', 'user')->where('scope_key', (string) $userId));
                }
            })
            ->get();
    }

    public function upsert(array $data): AiBudget
    {
        return $this->model->updateOrCreate(
            [
                'scope' => $data['scope'],
                'scope_key' => $data['scope_key'] ?? null,
                'period' => $data['period'],
            ],
            ['limit_usd' => $data['limit_usd'], 'is_active' => $data['is_active'] ?? true],
        );
    }

    public function delete(int $id): void
    {
        $this->model->findOrFail($id)->delete();
    }
}

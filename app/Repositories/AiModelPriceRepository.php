<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiModelPrice;
use App\Repositories\Contracts\AiModelPriceRepositoryInterface;
use DateTimeInterface;
use Illuminate\Support\Collection;

class AiModelPriceRepository implements AiModelPriceRepositoryInterface
{
    public function __construct(protected AiModelPrice $model) {}

    public function all(): Collection
    {
        return $this->model->orderBy('model')->orderByDesc('effective_from')->get();
    }

    public function effectiveFor(string $model, ?DateTimeInterface $on = null): ?AiModelPrice
    {
        return $this->model
            ->where('model', $model)
            ->where('effective_from', '<=', $on ?? now())
            ->orderByDesc('effective_from')
            ->first();
    }

    public function upsert(array $data): AiModelPrice
    {
        return $this->model->updateOrCreate(
            ['model' => $data['model'], 'effective_from' => $data['effective_from']],
            $data,
        );
    }
}

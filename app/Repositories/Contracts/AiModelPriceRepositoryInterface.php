<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Ai\AiModelPrice;
use Illuminate\Support\Collection;

interface AiModelPriceRepositoryInterface
{
    public function all(): Collection;

    /** The price row in force for a model on a given date, or null. */
    public function effectiveFor(string $model, ?\DateTimeInterface $on = null): ?AiModelPrice;

    public function upsert(array $data): AiModelPrice;
}

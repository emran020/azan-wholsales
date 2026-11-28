<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Data\Ai\AiUsage;
use App\Repositories\Contracts\AiModelPriceRepositoryInterface;

/**
 * Turns token counts into dollars using the price row that was in force,
 * so a published price change never requires a deploy and never rewrites
 * the cost of calls already made.
 */
class CostCalculator
{
    private const PER_MILLION = 1_000_000;

    public function __construct(private readonly AiModelPriceRepositoryInterface $prices) {}

    public function costOf(string $model, AiUsage $usage): float
    {
        $price = $this->prices->effectiveFor($model);

        // No price row yet: log the call at zero rather than guessing a rate.
        if ($price === null) {
            return 0.0;
        }

        $cost = $usage->inputTokens * (float) $price->input_per_mtok
            + $usage->outputTokens * (float) $price->output_per_mtok
            + $usage->cacheReadTokens * (float) $price->cache_read_per_mtok
            + $usage->cacheCreationTokens * (float) $price->cache_write_per_mtok;

        return round($cost / self::PER_MILLION, 6);
    }
}

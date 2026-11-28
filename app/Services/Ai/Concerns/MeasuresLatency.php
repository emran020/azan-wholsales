<?php

declare(strict_types=1);

namespace App\Services\Ai\Concerns;

trait MeasuresLatency
{
    protected function elapsedMs(float $startedAt): int
    {
        return (int) round((microtime(true) - $startedAt) * 1000);
    }
}

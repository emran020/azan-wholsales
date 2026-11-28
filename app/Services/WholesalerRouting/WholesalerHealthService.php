<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting;

use App\Models\WholesalerRouting\OrderRouting;
use App\Models\WholesalerRouting\Wholesaler;
use Illuminate\Support\Facades\Cache;

class WholesalerHealthService
{
    public function recordSuccess(string $wholesalerId): void
    {
        $this->incrementMetric($wholesalerId, 'success');
    }

    public function recordFailure(string $wholesalerId): void
    {
        $this->incrementMetric($wholesalerId, 'fail');
    }

    public function recentFailureRate(string $wholesalerId): float
    {
        $ok = (int) Cache::get($this->key($wholesalerId, 'success'), 0);
        $fail = (int) Cache::get($this->key($wholesalerId, 'fail'), 0);
        $total = $ok + $fail;

        if ($total === 0) {
            return 0.0;
        }

        return round(($fail / $total) * 100, 2);
    }

    public function isPenalized(Wholesaler $wholesaler): bool
    {
        $threshold = (float) config('wholesaler-routing.routing.health_penalty_failure_rate', 20.0);
        $minScore = (float) config('wholesaler-routing.routing.min_healthy_score', 70.0);

        return $this->recentFailureRate($wholesaler->id) >= $threshold
            || (float) $wholesaler->health_score < $minScore;
    }

    public function recalculateAll(): void
    {
        $since = now()->subHours(24);
        $wholesalers = Wholesaler::query()->get();

        foreach ($wholesalers as $wholesaler) {
            $stats = OrderRouting::query()
                ->where('wholesaler_id', $wholesaler->id)
                ->where('created_at', '>=', $since)
                ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'SUCCESS' THEN 1 ELSE 0 END) as ok")
                ->first();

            $total = (int) ($stats->total ?? 0);
            $score = $total > 0 ? round(((int) $stats->ok / $total) * 100, 2) : 100.00;

            $wholesaler->forceFill(['health_score' => $score])->save();
        }
    }

    private function incrementMetric(string $wholesalerId, string $bucket): void
    {
        $ttl = now()->addMinutes((int) config('wholesaler-routing.routing.health_window_minutes', 15));
        $key = $this->key($wholesalerId, $bucket);
        $current = (int) Cache::get($key, 0);
        Cache::put($key, $current + 1, $ttl);
    }

    private function key(string $wholesalerId, string $bucket): string
    {
        return "wholesaler:health:{$wholesalerId}:{$bucket}";
    }
}

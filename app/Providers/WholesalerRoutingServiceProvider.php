<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\WholesalerRouting\Adapters\WholesalerAdapterManager;
use App\Services\WholesalerRouting\ApiLogService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class WholesalerRoutingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ApiLogService::class);
        $this->app->singleton(WholesalerAdapterManager::class);
    }

    public function boot(): void
    {
        RateLimiter::for('reseller-api', function (Request $request) {
            $reseller = $request->attributes->get('authenticated_reseller');
            $limit = (int) ($reseller?->rate_limit_per_min ?: 120);
            $key = $reseller ? 'reseller:'.$reseller->id : 'ip:'.$request->ip();

            return Limit::perMinute(max(10, $limit))->by($key);
        });
    }
}

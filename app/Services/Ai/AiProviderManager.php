<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Models\Ai\AiProvider;
use App\Repositories\Contracts\AiProviderRepositoryInterface;
use App\Repositories\Contracts\AiSettingRepositoryInterface;
use App\Services\Ai\Contracts\AiProviderDriver;
use App\Services\Ai\Providers\AnthropicDriver;
use App\Services\Ai\Providers\GeminiDriver;
use App\Services\Ai\Providers\OpenAiCompatibleDriver;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

/**
 * Picks which vendor answers a call and hands back its driver.
 *
 * Resolution order: the provider a skill pins, then the configured default,
 * then the first usable one. "Usable" means enabled and holding a key, so a
 * provider that is switched on but has no key is skipped rather than failing
 * at call time.
 */
class AiProviderManager
{
    /** @var array<string, class-string<AiProviderDriver>> */
    private const DRIVERS = [
        'anthropic' => AnthropicDriver::class,
        'openai_compatible' => OpenAiCompatibleDriver::class,
        'gemini' => GeminiDriver::class,
    ];

    public function __construct(
        private readonly AiProviderRepositoryInterface $providers,
        private readonly AiSettingRepositoryInterface $settings,
    ) {}

    public function enabled(): bool
    {
        return $this->settings->aiEnabled();
    }

    /** @return list<string> */
    public function availableDrivers(): array
    {
        return array_keys(self::DRIVERS);
    }

    /**
     * @param  string|null  $preferredKey  the provider a skill pinned, if any
     * @return AiProvider|null  null when nothing is usable
     */
    public function resolve(?string $preferredKey = null): ?AiProvider
    {
        if ($preferredKey !== null) {
            $pinned = $this->providers->findByKey($preferredKey);

            // A pinned provider that is off is an error the operator should
            // see, not something to silently reroute to another vendor —
            // skills are pinned precisely when the vendor matters.
            return $pinned?->isUsable() ? $pinned : null;
        }

        if ($default = $this->settings->defaultProvider()) {
            $provider = $this->providers->findByKey($default);

            if ($provider?->isUsable()) {
                return $provider;
            }
        }

        return $this->providers->usable()->first();
    }

    /**
     * The vendor's own catalogue, cached so opening the settings screen does
     * not call out to four vendors every time.
     *
     * @return list<string>
     */
    public function modelsFor(AiProvider $provider, bool $refresh = false): array
    {
        $cacheKey = AiProvider::modelsCacheKey($provider->key);

        if ($refresh) {
            Cache::forget($cacheKey);
        }

        if (! $provider->hasKey()) {
            return [];
        }

        $models = Cache::remember(
            $cacheKey,
            (int) config('ai.models_cache_ttl', 86400),
            fn (): array => $this->driverFor($provider)->listModels($provider),
        );

        // An empty answer means the vendor could not be reached; caching that
        // would keep the dropdown stale until the TTL expired.
        if ($models === []) {
            Cache::forget($cacheKey);
        }

        return $models;
    }

    public function driverFor(AiProvider $provider): AiProviderDriver
    {
        $class = self::DRIVERS[$provider->driver] ?? null;

        if ($class === null) {
            throw new RuntimeException("No driver registered for [{$provider->driver}].");
        }

        return app($class);
    }
}

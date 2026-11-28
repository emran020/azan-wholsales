<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiSetting;
use App\Repositories\Contracts\AiSettingRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class AiSettingRepository implements AiSettingRepositoryInterface
{
    private const CACHE_KEY = 'ai.settings';
    private const CACHE_TTL = 300;

    public function __construct(protected AiSetting $model) {}

    public function get(string $key, ?string $default = null): ?string
    {
        return $this->cached()[$key] ?? $default;
    }

    public function set(string $key, ?string $value): void
    {
        $this->model->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    public function aiEnabled(): bool
    {
        // Off unless explicitly turned on, so a fresh install never spends money.
        return $this->get('ai_enabled') === '1';
    }

    public function defaultProvider(): ?string
    {
        return $this->get('default_provider');
    }

    /** @return array<string, string|null> */
    private function cached(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
            self::CACHE_TTL,
            fn (): array => $this->model->pluck('value', 'key')->all(),
        );
    }
}

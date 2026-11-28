<?php

declare(strict_types=1);

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AiProvider extends Model
{
    protected $fillable = [
        'key', 'name', 'driver', 'is_enabled', 'api_key',
        'base_url', 'default_model', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            // Encrypted at rest: a database dump must not hand over live keys.
            'api_key' => 'encrypted',
        ];
    }

    /**
     * The key a call actually uses: the one an operator stored, else the one
     * the deployment supplies through config/ai.php.
     *
     * Every driver reads this rather than api_key, so a container that ships
     * with a key in its environment works with nothing typed into the UI.
     */
    public function resolvedApiKey(): ?string
    {
        $stored = (string) $this->api_key;

        if ($stored !== '') {
            return $stored;
        }

        $default = (string) config("ai.providers.{$this->key}.default_key", '');

        return $default !== '' ? $default : null;
    }

    public function hasKey(): bool
    {
        return filled($this->resolvedApiKey());
    }

    /** True when the key comes from the environment, not from this row. */
    public function usesDefaultKey(): bool
    {
        return blank($this->api_key) && $this->hasKey();
    }

    /** Never render the key; the UI shows this instead. */
    public function maskedKey(): string
    {
        $key = (string) $this->resolvedApiKey();

        if ($key === '') {
            return 'not set';
        }

        return str_repeat('•', 8).substr($key, -4);
    }

    public function isUsable(): bool
    {
        return $this->is_enabled && $this->hasKey();
    }

    /** @return array<string, mixed> */
    public function settings(): array
    {
        return (array) config("ai.providers.{$this->key}", []);
    }

    public function consoleUrl(): ?string
    {
        return $this->settings()['console'] ?? null;
    }

    public function hasFreeTier(): bool
    {
        return (bool) ($this->settings()['free'] ?? false);
    }

    public static function modelsCacheKey(string $providerKey): string
    {
        return "ai.models.{$providerKey}";
    }

    /**
     * Everything the Default model dropdown should offer: whatever the vendor
     * last reported, the catalogue shipped in config, and the value already
     * saved on this row — so a model chosen before the vendor dropped it is
     * never silently replaced by the first option in the list.
     *
     * @return list<string>
     */
    public function modelOptions(): array
    {
        $live = (array) Cache::get(self::modelsCacheKey($this->key), []);
        $configured = (array) ($this->settings()['models'] ?? []);
        $current = filled($this->default_model) ? [(string) $this->default_model] : [];

        $all = array_values(array_unique(array_filter(array_map(
            static fn ($model): string => trim((string) $model),
            [...$current, ...$live, ...$configured],
        ))));

        sort($all, SORT_NATURAL | SORT_FLAG_CASE);

        return $all;
    }

    /** Whether the list above came from the vendor rather than from config. */
    public function hasLiveModels(): bool
    {
        return filled(Cache::get(self::modelsCacheKey($this->key)));
    }
}

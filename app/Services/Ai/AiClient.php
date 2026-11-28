<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Data\Ai\AiResult;
use App\Models\Ai\AiProvider;
use Illuminate\Support\Facades\Log;

/**
 * The single door to every model vendor.
 *
 * Nothing above this calls a driver directly, so the master switch and the
 * provider choice cannot be bypassed by adding a feature. It never throws for
 * a vendor failure — callers get an AiResult carrying the status, because a
 * half-finished call still has usage worth recording.
 */
class AiClient
{
    public function __construct(private readonly AiProviderManager $manager) {}

    /** Which vendor would answer right now, if any. */
    public function resolveProvider(?string $preferredKey = null): ?AiProvider
    {
        return $this->manager->resolve($preferredKey);
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     * @param  array<string, mixed>|null  $outputSchema
     */
    public function send(
        string $systemPrompt,
        array $messages,
        string $model,
        int $maxTokens,
        ?string $effort = null,
        ?array $outputSchema = null,
        ?string $preferredProvider = null,
        bool $webSearch = false,
    ): AiResult {
        if (! $this->manager->enabled()) {
            return AiResult::failed($model, 0, 'ai_disabled',
                'AI is switched off. Turn it on under Settings → AI.');
        }

        $provider = $this->manager->resolve($preferredProvider);

        if ($provider === null) {
            return AiResult::failed($model, 0, 'no_provider', $preferredProvider !== null
                ? "Provider [{$preferredProvider}] is not enabled, or has no API key."
                : 'No AI provider is enabled with an API key.');
        }

        $driver = $this->manager->driverFor($provider);
        if ($webSearch) {
            if (!$driver instanceof \App\Services\Ai\Providers\GeminiDriver) {
                return AiResult::failed($model, 0, 'research_unavailable',
                    'Product web research requires an enabled Gemini provider with Google Search support.');
            }
            return $driver->send(
                provider: $provider, systemPrompt: $systemPrompt, messages: $messages,
                model: $this->modelFor($provider, $model, $preferredProvider), maxTokens: $maxTokens,
                effort: $effort, webSearch: true,
            );
        }

        return $driver->send(
            provider: $provider,
            systemPrompt: $systemPrompt,
            messages: $messages,
            model: $this->modelFor($provider, $model, $preferredProvider),
            maxTokens: $maxTokens,
            effort: $effort,
            outputSchema: $outputSchema,
        );
    }

    /**
     * Which model id to send to the vendor that actually answered.
     *
     * A skill version stores a model name, and separately may pin a provider.
     * When it pins one, that model was chosen for that vendor and is used as
     * written. When it does not, the provider is whatever happens to be
     * usable today — and a model id is vendor-specific, so carrying the
     * skill's name across to a different vendor asks Groq for claude-opus-5
     * and earns a 404. In that case the answering provider's own default
     * model is the only id known to exist there.
     *
     * The swap only happens when the vendor's catalogue is known and does not
     * list the model. A skill that must have one exact model on one exact
     * vendor pins the provider, and is then never rewritten.
     */
    private function modelFor(AiProvider $provider, string $requested, ?string $pinnedProvider): string
    {
        if ($requested === '') {
            return (string) $provider->default_model;
        }

        if ($pinnedProvider !== null) {
            return $requested;
        }

        // The provider's own list, not a live fetch: this runs on every
        // generation, and the shipped catalogue already knows that no Claude
        // model is served by Groq. "Refresh models" widens it where a vendor
        // has shipped something newer.
        $catalogue = $provider->modelOptions();

        if ($catalogue === [] || in_array($requested, $catalogue, true)) {
            return $requested;
        }

        $fallback = (string) $provider->default_model;

        if ($fallback === '') {
            return $requested;
        }

        Log::info('AI model substituted for the answering provider.', [
            'provider' => $provider->key,
            'requested' => $requested,
            'used' => $fallback,
        ]);

        return $fallback;
    }

    /**
     * Which models this vendor offers right now.
     *
     * @return list<string>
     */
    public function models(AiProvider $provider, bool $refresh = false): array
    {
        return $this->manager->modelsFor($provider, $refresh);
    }

    /** Credential check for the settings screen. */
    public function verify(AiProvider $provider): bool
    {
        return $this->manager->driverFor($provider)->verify($provider);
    }
}

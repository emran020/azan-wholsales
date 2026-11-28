<?php

declare(strict_types=1);

namespace App\Services\Ai\Providers;

use App\Data\Ai\AiResult;
use App\Data\Ai\AiUsage;
use App\Models\Ai\AiProvider;
use App\Services\Ai\Concerns\MeasuresLatency;
use App\Services\Ai\Contracts\AiProviderDriver;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Google Generative Language API. Differs from the other two in three ways
 * that matter here: the system prompt is its own field, the assistant role is
 * called "model", and a blocked request returns candidates with a
 * finishReason of SAFETY rather than an error status.
 */
class GeminiDriver implements AiProviderDriver
{
    use MeasuresLatency;

    private const DEFAULT_BASE_URL = 'https://generativelanguage.googleapis.com/v1beta';

    public function send(
        AiProvider $provider,
        string $systemPrompt,
        array $messages,
        string $model,
        int $maxTokens,
        ?string $effort = null,
        ?array $outputSchema = null,
        bool $webSearch = false,
    ): AiResult {
        $startedAt = microtime(true);

        $payload = [
            'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents' => array_map(
                fn (array $m): array => [
                    'role' => ($m['role'] === 'assistant') ? 'model' : 'user',
                    'parts' => [['text' => (string) $m['content']]],
                ],
                $messages,
            ),
            'generationConfig' => ['maxOutputTokens' => $maxTokens],
        ];

        if ($webSearch) {
            $payload['tools'] = [['google_search' => new \stdClass()], ['url_context' => new \stdClass()]];
        }

        if ($level = $this->thinkingLevel($effort)) {
            $payload['generationConfig']['thinkingConfig'] = ['thinkingLevel' => $level];
        }

        if ($outputSchema !== null) {
            $payload['generationConfig']['responseMimeType'] = 'application/json';
            $payload['generationConfig']['responseSchema'] = $outputSchema;
        }

        try {
            $response = Http::timeout((int) config('ai.timeout', 120))
                ->withHeaders(['x-goog-api-key' => (string) $provider->resolvedApiKey()])
                ->post($this->baseUrl($provider)."/models/{$model}:generateContent", $payload);
        } catch (Throwable $e) {
            return AiResult::failed($model, $this->elapsedMs($startedAt), class_basename($e), $e->getMessage());
        }

        $latencyMs = $this->elapsedMs($startedAt);

        if ($response->failed()) {
            return AiResult::failed(
                $model,
                $latencyMs,
                'http_'.$response->status(),
                (string) ($response->json('error.message') ?? $response->body()),
            );
        }

        $body = $response->json();

        $usage = new AiUsage(
            inputTokens: (int) ($body['usageMetadata']['promptTokenCount'] ?? 0),
            outputTokens: (int) ($body['usageMetadata']['candidatesTokenCount'] ?? 0),
            cacheReadTokens: (int) ($body['usageMetadata']['cachedContentTokenCount'] ?? 0),
        );

        $candidate = $body['candidates'][0] ?? null;
        $finish = $candidate['finishReason'] ?? null;

        if ($candidate === null || in_array($finish, ['SAFETY', 'PROHIBITED_CONTENT', 'BLOCKLIST'], true)) {
            return AiResult::refused(
                $usage,
                $model,
                $latencyMs,
                $finish ?? 'blocked',
                (string) ($body['promptFeedback']['blockReason'] ?? 'Blocked by the provider safety filter.'),
            );
        }

        $text = '';
        foreach ($candidate['content']['parts'] ?? [] as $part) {
            if (empty($part['thought'])) {
                $text .= (string) ($part['text'] ?? '');
            }
        }

        return AiResult::success(
            text: $text,
            structured: $webSearch ? [
                'grounding' => $candidate['groundingMetadata'] ?? [],
                'url_context' => $candidate['urlContextMetadata'] ?? [],
                'citations' => $candidate['citationMetadata'] ?? [],
            ] : $this->decodeJson($text),
            usage: $usage,
            model: (string) ($body['modelVersion'] ?? $model),
            stopReason: $finish,
            latencyMs: $latencyMs,
        );
    }

    public function verify(AiProvider $provider): bool
    {
        try {
            return Http::timeout(15)
                ->withHeaders(['x-goog-api-key' => (string) $provider->resolvedApiKey()])
                ->get($this->baseUrl($provider).'/models')
                ->successful();
        } catch (Throwable) {
            return false;
        }
    }

    public function listModels(AiProvider $provider): array
    {
        try {
            $response = Http::withHeaders(['x-goog-api-key' => (string) $provider->resolvedApiKey()])
                ->timeout(20)
                ->get($this->baseUrl($provider).'/models', ['pageSize' => 200]);
        } catch (Throwable) {
            return [];
        }

        if ($response->failed()) {
            return [];
        }

        $models = [];

        foreach ((array) $response->json('models', []) as $model) {
            // Embedding and tuning endpoints come back in the same list; only
            // models that can answer a prompt belong in this dropdown.
            if (! in_array('generateContent', (array) ($model['supportedGenerationMethods'] ?? []), true)) {
                continue;
            }

            // The API returns "models/gemini-2.0-flash"; requests take the
            // bare id, which is also what an operator recognises.
            $models[] = (string) str_replace('models/', '', (string) ($model['name'] ?? ''));
        }

        return array_values(array_filter($models));
    }

    /**
     * A skill's effort, in the only three values Gemini takes.
     *
     * maxOutputTokens covers reasoning as well as the visible answer here, so
     * a model left to think at its own length spends most of a small budget
     * before it writes anything — that is what truncated descriptions
     * mid-sentence. xhigh and max exist on our scale but not on Gemini's, and
     * sending either is a 400, so they clamp to high. An unknown or unset
     * effort sends no thinkingConfig at all and leaves the model's default
     * alone.
     */
    private function thinkingLevel(?string $effort): ?string
    {
        return match ($effort) {
            'low' => 'low',
            'medium' => 'medium',
            'high', 'xhigh', 'max' => 'high',
            default => null,
        };
    }

    private function baseUrl(AiProvider $provider): string
    {
        return rtrim($provider->base_url ?: self::DEFAULT_BASE_URL, '/');
    }

    private function decodeJson(string $text): ?array
    {
        if ($text === '') {
            return null;
        }

        $decoded = json_decode($text, true);

        return json_last_error() === JSON_ERROR_NONE && is_array($decoded) ? $decoded : null;
    }
}

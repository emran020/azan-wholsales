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
 * Chat Completions shape. OpenAI defined it and xAI (Grok) mirrors it, so
 * both run through this one driver with different base URLs rather than two
 * near-identical classes.
 */
class OpenAiCompatibleDriver implements AiProviderDriver
{
    use MeasuresLatency;

    private const DEFAULT_BASE_URL = 'https://api.openai.com/v1';

    public function send(
        AiProvider $provider,
        string $systemPrompt,
        array $messages,
        string $model,
        int $maxTokens,
        ?string $effort = null,
        ?array $outputSchema = null,
    ): AiResult {
        $startedAt = microtime(true);

        $payload = [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ...$messages,
            ],
            'max_completion_tokens' => $maxTokens,
        ];

        if ($outputSchema !== null) {
            $payload['response_format'] = [
                'type' => 'json_schema',
                'json_schema' => ['name' => 'result', 'schema' => $outputSchema, 'strict' => true],
            ];
        }

        try {
            $response = Http::withToken((string) $provider->resolvedApiKey())
                ->timeout((int) config('ai.timeout', 120))
                ->post($this->baseUrl($provider).'/chat/completions', $payload);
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
        $choice = $body['choices'][0] ?? [];
        $text = (string) ($choice['message']['content'] ?? '');

        $usage = new AiUsage(
            inputTokens: (int) ($body['usage']['prompt_tokens'] ?? 0),
            outputTokens: (int) ($body['usage']['completion_tokens'] ?? 0),
            // Cached prompt tokens are reported inside the prompt total here,
            // unlike Anthropic where they are a separate counter.
            cacheReadTokens: (int) ($body['usage']['prompt_tokens_details']['cached_tokens'] ?? 0),
        );

        // This shape has no refusal stop reason; a declined request comes back
        // as an empty message with finish_reason "content_filter".
        if (($choice['finish_reason'] ?? null) === 'content_filter') {
            return AiResult::refused($usage, $model, $latencyMs, 'content_filter', 'Blocked by the provider content filter.');
        }

        return AiResult::success(
            text: $text,
            structured: $this->decodeJson($text),
            usage: $usage,
            model: (string) ($body['model'] ?? $model),
            stopReason: $choice['finish_reason'] ?? null,
            latencyMs: $latencyMs,
        );
    }

    public function verify(AiProvider $provider): bool
    {
        try {
            return Http::withToken((string) $provider->resolvedApiKey())
                ->timeout(15)
                ->get($this->baseUrl($provider).'/models')
                ->successful();
        } catch (Throwable) {
            return false;
        }
    }

    public function listModels(AiProvider $provider): array
    {
        try {
            $response = Http::withToken((string) $provider->resolvedApiKey())
                ->timeout(20)
                ->get($this->baseUrl($provider).'/models');
        } catch (Throwable) {
            return [];
        }

        if ($response->failed()) {
            return [];
        }

        $ids = array_map(
            static fn (array $model): string => (string) ($model['id'] ?? ''),
            (array) $response->json('data', []),
        );

        return array_values(array_filter($ids, fn (string $id): bool => $id !== '' && $this->answersChat($id)));
    }

    /**
     * Whether an id from /models can answer a chat completion.
     *
     * The endpoint lists everything the account can reach — speech, embedding,
     * moderation and guard models included — and none of those accept a chat
     * request. There is no field marking which is which, so the name is all
     * there is to go on. A wrong guess only hides an option from a dropdown
     * that still accepts a typed id, which is the cheap direction to err in.
     */
    private function answersChat(string $id): bool
    {
        $notChat = [
            'whisper', 'tts', 'text-to-speech', 'speech', 'orpheus', 'audio',
            'embed', 'embedding', 'rerank', 'moderation', 'guard',
            'dall-e', 'image', 'video', 'sora', 'transcribe',
        ];

        $haystack = strtolower($id);

        foreach ($notChat as $marker) {
            if (str_contains($haystack, $marker)) {
                return false;
            }
        }

        return true;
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

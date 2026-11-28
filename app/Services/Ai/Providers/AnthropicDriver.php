<?php

declare(strict_types=1);

namespace App\Services\Ai\Providers;

use Anthropic\Client;
use Anthropic\Messages\Message;
use Anthropic\Models\ModelInfo;
use App\Data\Ai\AiResult;
use App\Data\Ai\AiUsage;
use App\Models\Ai\AiProvider;
use App\Services\Ai\Concerns\MeasuresLatency;
use App\Services\Ai\Contracts\AiProviderDriver;
use Throwable;

/** Uses the official Anthropic PHP SDK. */
class AnthropicDriver implements AiProviderDriver
{
    use MeasuresLatency;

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

        try {
            $message = $this->client($provider)->messages->create(
                maxTokens: $maxTokens,
                messages: $messages,
                model: $model,
                // The system prompt is the cached prefix, so it must stay
                // byte-identical between calls; it is always a published
                // skill version and never has request data spliced into it.
                system: [[
                    'type' => 'text',
                    'text' => $systemPrompt,
                    'cacheControl' => ['type' => 'ephemeral'],
                ]],
                outputConfig: $this->outputConfig($effort, $outputSchema),
                thinking: ['type' => 'adaptive'],
            );
        } catch (Throwable $e) {
            return AiResult::failed($model, $this->elapsedMs($startedAt), class_basename($e), $e->getMessage());
        }

        return $this->toResult($message, $this->elapsedMs($startedAt));
    }

    public function verify(AiProvider $provider): bool
    {
        try {
            $this->client($provider)->messages->create(
                maxTokens: 1,
                messages: [['role' => 'user', 'content' => 'hi']],
                model: $provider->default_model ?: 'claude-haiku-4-5',
            );

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    public function listModels(AiProvider $provider): array
    {
        try {
            // 100 is the endpoint's maximum page size and comfortably more
            // models than Anthropic has ever offered at once, so one page is
            // the whole catalogue.
            $page = $this->client($provider)->models->list(limit: 100);
        } catch (Throwable) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (ModelInfo $model): string => $model->id,
            $page->getItems(),
        )));
    }

    private function client(AiProvider $provider): Client
    {
        return new Client(
            apiKey: (string) $provider->resolvedApiKey(),
            baseUrl: $provider->base_url ?: null,
        );
    }

    /** @return array<string, mixed> */
    private function outputConfig(?string $effort, ?array $outputSchema): array
    {
        $config = [];

        if (filled($effort)) {
            $config['effort'] = $effort;
        }

        if ($outputSchema !== null) {
            $config['format'] = ['type' => 'json_schema', 'schema' => $outputSchema];
        }

        return $config;
    }

    private function toResult(Message $message, int $latencyMs): AiResult
    {
        $usage = AiUsage::fromSdk($message->usage);

        // A refusal arrives as HTTP 200 with no usable content, so it has to
        // be checked before the text is read.
        if ($message->stopReason === 'refusal') {
            return AiResult::refused(
                $usage,
                $message->model,
                $latencyMs,
                $message->stopDetails?->category,
                $message->stopDetails?->explanation,
            );
        }

        $text = '';
        foreach ($message->content as $block) {
            if (($block->type ?? null) === 'text') {
                $text .= $block->text;
            }
        }

        return AiResult::success(
            text: $text,
            structured: $this->decodeJson($text),
            usage: $usage,
            model: $message->model,
            stopReason: $message->stopReason,
            latencyMs: $latencyMs,
        );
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

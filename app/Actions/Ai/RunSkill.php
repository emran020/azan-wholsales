<?php

declare(strict_types=1);

namespace App\Actions\Ai;

use App\Data\Ai\AiResult;
use App\Models\Ai\AiSkillVersion;
use App\Repositories\Contracts\AiRequestRepositoryInterface;
use App\Repositories\Contracts\AiSkillRepositoryInterface;
use App\Services\Ai\AiClient;
use App\Services\Ai\BudgetGuard;
use App\Services\Ai\CostCalculator;
use Illuminate\Support\Str;

/**
 * Runs one skill and records what it cost.
 *
 * Every AI feature calls this rather than AiClient directly, so a feature
 * cannot be added that skips the budget check or the usage log.
 */
final class RunSkill
{
    public function __construct(
        private readonly AiSkillRepositoryInterface $skills,
        private readonly AiRequestRepositoryInterface $requests,
        private readonly AiClient $client,
        private readonly CostCalculator $cost,
        private readonly BudgetGuard $budget,
    ) {}

    /**
     * @param  string  $skillKey   e.g. product.short_description
     * @param  string  $userPrompt the varying part — never in the cached prefix
     * @param  array{user_id?: int|null, subject_type?: string|null, subject_id?: int|numeric-string|null}  $context
     */
    public function handle(string $skillKey, string $userPrompt, array $context = []): AiResult
    {
        // Laravel's integer validation accepts numeric form strings without casting them.
        if (isset($context['subject_id'])) {
            $context['subject_id'] = (int) $context['subject_id'];
        }
        $userId = $context['user_id'] ?? null;
        $policy = new \App\Services\Ai\ProductDescriptionPolicy();
        $fallback = new \App\Services\Ai\ProductDescriptionFallback();
        $isDescription = $policy->applies($skillKey);
        $inputFacts = json_decode($userPrompt, true);
        $inputFacts = is_array($inputFacts) ? $inputFacts : [];
        unset($inputFacts['Web research'], $inputFacts['Research sources'], $inputFacts['Full ingredient list'], $inputFacts['Ingredient source']);
        $version = $this->skills->publishedVersion($skillKey);

        if ($version === null) {
            $failure = $this->recordAndReturn(
                AiResult::failed(config('ai.model'), 0, 'skill_unavailable',
                    "No published version for skill [{$skillKey}]."),
                $skillKey, null, $context,
            );
            return $isDescription ? $this->fallbackDescription($failure, $inputFacts, $skillKey) : $failure;
        }

        if ($reason = $this->budget->blockReason($skillKey, $userId)) {
            $failure = $this->recordAndReturn(
                AiResult::failed($version->model, 0, 'budget_exceeded', $reason),
                $skillKey, $version, $context,
            );
            return $isDescription ? $this->fallbackDescription($failure, $inputFacts, $skillKey) : $failure;
        }

        $research = null;
        $facts = [];
        $systemPrompt = $version->system_prompt;
        if ($isDescription) {
            $facts = $inputFacts;
            // Only server-created research can supply evidence, never a form field.
            $researcher = app(\App\Services\Ai\ProductResearch::class);
            $research = $researcher->search($facts);
            $this->recordAndReturn($research, $skillKey, $version, $context, $researcher->providerKey());
            if (!$research->isSuccess()) {
                $research = $fallback->research($research);
            }
            // Research spend counts against the same feature before the writing call.
            if ($reason = $this->budget->blockReason($skillKey, $userId)) {
                $failure = $this->recordAndReturn(AiResult::failed($version->model, 0, 'budget_exceeded', $reason),
                    $skillKey, $version, $context);
                return $this->fallbackDescription($failure, $facts, $skillKey, $research);
            }
            $facts['Web research'] = $research->text;
            $facts['Research sources'] = json_encode($research->structured['sources'], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            if (!empty($research->structured['full_ingredients'])) {
                $facts['Full ingredient list'] = $research->structured['full_ingredients']['text'];
                $facts['Ingredient source'] = $research->structured['full_ingredients']['source_url'];
            }
            $userPrompt = json_encode($facts, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $systemPrompt = $policy->writingPrompt($systemPrompt, $skillKey === 'product.description', !empty($research->structured['no_exact_match']));
        }

        $result = $this->client->send(
            systemPrompt: $systemPrompt,
            messages: [['role' => 'user', 'content' => $userPrompt]],
            model: $version->model,
            maxTokens: $skillKey === 'product.description' && !empty($facts['Full ingredient list'])
                ? max($version->max_tokens, 4096 + (int) ceil(strlen($facts['Full ingredient list']) / 2))
                : $version->max_tokens,
            effort: $version->effort,
            outputSchema: $version->output_schema,
            preferredProvider: $version->provider_key,
        );

        if ($isDescription && $result->isSuccess()) {
            $bestEffort = $research !== null && !empty($research->structured['no_exact_match']);
            $issue = $policy->issue($result->text, $facts, $skillKey === 'product.description', $bestEffort);
            if ($issue === null && app(\App\Services\Ai\DescriptionDuplicateCheck::class)->matches(
                $result->text, (string) ($facts['Name'] ?? ''), $context['subject_id'] ?? null,
                substr($skillKey, strlen('product.')),
                $facts,
            )) {
                $issue = 'This description closely repeats another recent product. Add product-specific facts and regenerate or write it from the label.';
            }
            if ($issue !== null) {
                $result = $result->rejected('description_quality', $issue);
            }
        }

        $this->recordAndReturn($result, $skillKey, $version, $context);
        if ($isDescription && !$result->isSuccess()) {
            return $this->fallbackDescription($result, $facts, $skillKey, $research);
        }
        if ($research !== null && $result->isSuccess()) {
            return AiResult::success($result->text, array_merge($result->structured ?? [], [
                'research' => $research->structured,
            ]), $result->usage, $result->model, $result->stopReason, $result->latencyMs + $research->latencyMs);
        }
        return $result;
    }

    private function fallbackDescription(AiResult $failure, array $facts, string $skillKey, ?AiResult $research = null): AiResult
    {
        $fallback = new \App\Services\Ai\ProductDescriptionFallback();
        $result = $fallback->description($failure, $facts, $skillKey === 'product.description');
        $metadata = $research?->structured ?? $fallback->research($failure)->structured;
        $metadata['best_effort'] = true;
        $metadata['warning'] = empty($metadata['sources']) ? $fallback::WARNING
            : 'The writing model could not produce a usable description. A summary was prepared from available catalogue facts. Please review carefully against the product label before accepting.';

        return AiResult::success($result->text, ['research' => $metadata], $result->usage,
            $result->model, $result->stopReason, $result->latencyMs + ($research?->latencyMs ?? 0));
    }

    /** The vendor that actually answered, for the usage log. */
    private function providerKeyFor(?AiSkillVersion $version): ?string
    {
        return $this->client->resolveProvider($version?->provider_key)?->key;
    }

    private function recordAndReturn(
        AiResult $result,
        string $skillKey,
        ?AiSkillVersion $version,
        array $context,
        ?string $providerKey = null,
    ): AiResult {
        $this->requests->record([
            'uuid' => (string) Str::uuid(),
            'feature' => $skillKey,
            'ai_skill_id' => $version?->ai_skill_id,
            'ai_skill_version_id' => $version?->id,
            'user_id' => $context['user_id'] ?? null,
            'subject_type' => $context['subject_type'] ?? null,
            'subject_id' => $context['subject_id'] ?? null,
            'provider' => $providerKey ?? $this->providerKeyFor($version),
            'model' => $result->model,
            'effort' => $version?->effort,
            'input_tokens' => $result->usage->inputTokens,
            'output_tokens' => $result->usage->outputTokens,
            'cache_read_tokens' => $result->usage->cacheReadTokens,
            'cache_creation_tokens' => $result->usage->cacheCreationTokens,
            'cost_usd' => $this->cost->costOf($result->model, $result->usage),
            'latency_ms' => $result->latencyMs,
            'status' => $result->status,
            'stop_reason' => $result->stopReason,
            'error_code' => $result->errorCode,
            'error_message' => $result->errorMessage,
        ]);

        return $result;
    }
}

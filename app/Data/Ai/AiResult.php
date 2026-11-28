<?php

declare(strict_types=1);

namespace App\Data\Ai;

/**
 * What a skill run produced. Callers check isSuccess() before reading text —
 * a refusal comes back as HTTP 200 with stop_reason "refusal", not as an
 * exception, so treating every 200 as usable text would surface an empty
 * string to the user.
 */
final readonly class AiResult
{
    private function __construct(
        public string $status,          // success | refused | failed
        public string $text,
        public ?array $structured,
        public AiUsage $usage,
        public string $model,
        public ?string $stopReason,
        public int $latencyMs,
        public ?string $errorCode,
        public ?string $errorMessage,
    ) {}

    public static function success(
        string $text,
        ?array $structured,
        AiUsage $usage,
        string $model,
        ?string $stopReason,
        int $latencyMs,
    ): self {
        return new self('success', $text, $structured, $usage, $model, $stopReason, $latencyMs, null, null);
    }

    public static function refused(
        AiUsage $usage,
        string $model,
        int $latencyMs,
        ?string $category,
        ?string $explanation,
    ): self {
        return new self('refused', '', null, $usage, $model, 'refusal', $latencyMs, $category, $explanation);
    }

    public static function failed(string $model, int $latencyMs, string $code, string $message): self
    {
        return new self('failed', '', null, AiUsage::empty(), $model, null, $latencyMs, $code, $message);
    }

    /** Preserve billed usage when a successful vendor response fails local validation. */
    public function rejected(string $code, string $message, ?AiUsage $usage = null, ?int $latencyMs = null): self
    {
        return new self('failed', '', null, $usage ?? $this->usage, $this->model, $this->stopReason,
            $latencyMs ?? $this->latencyMs, $code, $message);
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }

    /** An evidence retry still incurs the previous attempt's billable usage. */
    public function withPreviousAttempt(self $previous): self
    {
        return new self($this->status, $this->text, $this->structured, new AiUsage(
            inputTokens: $this->usage->inputTokens + $previous->usage->inputTokens,
            outputTokens: $this->usage->outputTokens + $previous->usage->outputTokens,
            cacheReadTokens: $this->usage->cacheReadTokens + $previous->usage->cacheReadTokens,
            cacheCreationTokens: $this->usage->cacheCreationTokens + $previous->usage->cacheCreationTokens,
        ), $this->model, $this->stopReason, $this->latencyMs + $previous->latencyMs,
            $this->errorCode, $this->errorMessage);
    }
}

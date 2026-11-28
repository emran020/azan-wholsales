<?php

declare(strict_types=1);

namespace App\Data\Ai;

use Anthropic\Messages\Usage;

/** Token counts from one call, flattened for logging and costing. */
final readonly class AiUsage
{
    public function __construct(
        public int $inputTokens = 0,
        public int $outputTokens = 0,
        public int $cacheReadTokens = 0,
        public int $cacheCreationTokens = 0,
    ) {}

    public static function fromSdk(Usage $usage): self
    {
        return new self(
            inputTokens: $usage->inputTokens,
            outputTokens: $usage->outputTokens,
            cacheReadTokens: $usage->cacheReadInputTokens ?? 0,
            cacheCreationTokens: $usage->cacheCreationInputTokens ?? 0,
        );
    }

    public static function empty(): self
    {
        return new self();
    }

    /** Combine billable calls made inside one skill run. */
    public function plus(self $other): self
    {
        if ($other->inputTokens === 0 && $other->outputTokens === 0
            && $other->cacheReadTokens === 0 && $other->cacheCreationTokens === 0) {
            return $this;
        }

        return new self(
            inputTokens: $this->inputTokens + $other->inputTokens,
            outputTokens: $this->outputTokens + $other->outputTokens,
            cacheReadTokens: $this->cacheReadTokens + $other->cacheReadTokens,
            cacheCreationTokens: $this->cacheCreationTokens + $other->cacheCreationTokens,
        );
    }
}

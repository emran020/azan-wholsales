<?php

declare(strict_types=1);

namespace App\Data\Ai;

/** Resolved ingredient list for the writer, plus the tokens spent producing it. */
final readonly class IngredientVerification
{
    public function __construct(
        public ?array $list,
        public ?SourceVerification $failure,
        public AiUsage $usage = new AiUsage(),
        public int $latencyMs = 0,
    ) {}
}

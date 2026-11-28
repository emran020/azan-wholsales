<?php

declare(strict_types=1);

namespace App\Data\Ai;

/** Product facts that a source page actually supports, and the page that did. */
final readonly class FactVerification
{
    /**
     * @param  list<string>  $facts
     * @param  array<string, string>  $sources  fact => verifying URL
     */
    public function __construct(
        public array $facts,
        public array $sources,
        public ?SourceVerification $failure,
    ) {}

    public function isVerified(): bool
    {
        return $this->facts !== [];
    }

    /** @return list<string> */
    public function sourceUrls(): array
    {
        return array_values(array_unique(array_values($this->sources)));
    }
}

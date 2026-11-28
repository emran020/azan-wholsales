<?php

declare(strict_types=1);

namespace App\Data\Ai;

/** A fetched source page, or the reason it could not be read. */
final readonly class SourcePage
{
    private function __construct(
        public ?string $url,
        public ?string $body,
        public ?SourceVerification $failure,
    ) {}

    public static function ok(string $url, string $body): self
    {
        return new self($url, $body, null);
    }

    public static function failed(SourceVerification $failure): self
    {
        return new self(null, null, $failure);
    }

    public function isOk(): bool
    {
        return $this->body !== null && $this->url !== null;
    }
}

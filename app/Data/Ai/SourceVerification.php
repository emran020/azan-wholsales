<?php

declare(strict_types=1);

namespace App\Data\Ai;

/**
 * The outcome of checking text against a public source page.
 *
 * A bare null could not tell an editor whether the page was missing, refused
 * access or simply did not contain the claimed text, and each of those needs a
 * different answer: search again, open the page by hand, or stop trusting the
 * model's attribution.
 */
final readonly class SourceVerification
{
    public const VERIFIED = 'verified';

    public const NO_URLS = 'no_urls';

    public const BLOCKED = 'blocked';

    public const UNREACHABLE = 'unreachable';

    public const TIMEOUT = 'timeout';

    public const TOO_LARGE = 'too_large';

    public const UNSUPPORTED = 'unsupported';

    public const MISMATCH = 'mismatch';

    public const EMPTY_TEXT = 'empty_text';

    public function __construct(
        public string $status,
        public ?string $url,
        public string $message,
    ) {}

    public static function verified(string $url): self
    {
        return new self(self::VERIFIED, $url, 'The source page confirms the checked text.');
    }

    public static function failed(string $status, string $message, ?string $url = null): self
    {
        return new self($status, $url, $message);
    }

    public function isVerified(): bool
    {
        return $this->status === self::VERIFIED;
    }
}

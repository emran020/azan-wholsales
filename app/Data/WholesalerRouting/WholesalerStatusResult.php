<?php

declare(strict_types=1);

namespace App\Data\WholesalerRouting;

final readonly class WholesalerStatusResult
{
    /**
     * @param array<string, mixed> $rawResponse
     */
    public function __construct(
        public bool $found,
        public ?string $status = null,
        public ?string $trackingNumber = null,
        public ?string $carrier = null,
        public array $rawResponse = [],
    ) {
    }
}

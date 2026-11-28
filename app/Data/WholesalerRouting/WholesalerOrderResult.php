<?php

declare(strict_types=1);

namespace App\Data\WholesalerRouting;

final readonly class WholesalerOrderResult
{
    /**
     * @param array<string, mixed> $rawResponse
     */
    public function __construct(
        public bool $success,
        public ?string $wholesalerOrderId = null,
        public ?string $trackingNumber = null,
        public ?string $carrier = null,
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
        public int $httpStatus = 200,
        public int $latencyMs = 0,
        public array $rawResponse = [],
    ) {
    }
}

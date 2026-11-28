<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

interface AiSettingRepositoryInterface
{
    public function get(string $key, ?string $default = null): ?string;

    public function set(string $key, ?string $value): void;

    /** Master switch: when off, no feature may call a model. */
    public function aiEnabled(): bool;

    public function defaultProvider(): ?string;
}

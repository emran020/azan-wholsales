<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Ai\AiProvider;
use Illuminate\Support\Collection;

interface AiProviderRepositoryInterface
{
    /** Every provider, for the settings screen. */
    public function all(): Collection;

    /** Enabled providers that also have a key, i.e. actually callable. */
    public function usable(): Collection;

    public function findByKey(string $key): ?AiProvider;

    public function findOrFail(int $id): AiProvider;

    /** Save settings; an empty api_key leaves the stored key untouched. */
    public function update(int $id, array $data): AiProvider;

    public function setEnabled(int $id, bool $enabled): AiProvider;
}

<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Ai\AiRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AiRequestRepositoryInterface
{
    public function record(array $data): AiRequest;

    /**
     * Filters: feature, provider, model, status, user_id, from, to, q.
     * q is a free-text match across feature, provider, model, status,
     * error code/message, uuid and the user's name or email.
     */
    public function paginated(array $filters = [], int $perPage = 50): LengthAwarePaginator;

    /** Distinct feature / provider / model / status values present in the log. */
    public function filterOptions(): array;

    /** Users who have made at least one call. */
    public function usersWithCalls(): Collection;

    /** Total spend in a window, optionally narrowed to one feature or user. */
    public function spend(\DateTimeInterface $since, ?string $feature = null, ?int $userId = null): float;

    /** Spend per feature in a window, for the cost dashboard. */
    public function spendByFeature(\DateTimeInterface $since): Collection;

    /**
     * Share of input tokens served from cache in a window. A value near zero
     * means prompt caching is not working.
     */
    public function cacheHitRate(\DateTimeInterface $since): float;
}

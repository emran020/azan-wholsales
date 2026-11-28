<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Ai\AiDraft;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AiDraftRepositoryInterface
{
    public function paginated(array $filters = [], int $perPage = 25): LengthAwarePaginator;

    public function findOrFail(int $id): AiDraft;

    public function create(array $data): AiDraft;

    public function pendingCount(): int;

    /** Write the draft onto its subject and close it out. */
    public function approve(int $id, int $reviewerId): AiDraft;

    public function reject(int $id, int $reviewerId, ?string $note = null): AiDraft;
}

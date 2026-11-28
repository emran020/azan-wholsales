<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Data\ActivityLog\ActivityLogData;
use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ActivityLogRepositoryInterface
{
    public function record(ActivityLogData $data): ActivityLog;

    public function listing(array $filters, int $perPage = 50): LengthAwarePaginator;

    public function findOrFail(int $id): ActivityLog;

    public function forSubject(string $subjectType, int|string $subjectId, int $limit = 20): Collection;

    public function byBatch(string $batchUuid, ?int $excludeId = null): Collection;

    /**
     * @return array{log_names: Collection<int, string>, events: Collection<int, string>, users: Collection<int, \App\Models\User>}
     */
    public function filterOptions(): array;

    public function prune(?int $olderThanDays = null, ?string $logName = null): int;
}

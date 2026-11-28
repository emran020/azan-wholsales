<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Data\ActivityLog\ActivityLogData;
use App\Models\ActivityLog;
use App\Models\User;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ActivityLogRepository implements ActivityLogRepositoryInterface
{
    public function record(ActivityLogData $data): ActivityLog
    {
        $log = new ActivityLog();
        $log->forceFill($data->toRecordArray());
        $log->save();

        return $log;
    }

    public function listing(array $filters, int $perPage = 50): LengthAwarePaginator
    {
        $query = ActivityLog::query()->with(['causer:id,name,email']);

        if (! empty($filters['log_name'])) {
            $query->where('log_name', (string) $filters['log_name']);
        }

        if (! empty($filters['event'])) {
            $query->where('event', (string) $filters['event']);
        }

        if (! empty($filters['causer_id'])) {
            $query->where('causer_id', (int) $filters['causer_id']);
        }

        if (! empty($filters['subject_type'])) {
            $subjectType = trim((string) $filters['subject_type']);
            $query->where(function (Builder $q) use ($subjectType) {
                $q->where('subject_type', $subjectType)
                    ->orWhere('subject_type', 'LIKE', '%\\' . $subjectType);
            });
        }

        if (isset($filters['subject_id']) && $filters['subject_id'] !== '' && $filters['subject_id'] !== null) {
            $query->where('subject_id', $filters['subject_id']);
        }

        if (! empty($filters['batch_uuid'])) {
            $query->where('batch_uuid', (string) $filters['batch_uuid']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', (string) $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', (string) $filters['date_to']);
        }

        if (! empty($filters['keyword'])) {
            $keyword = trim((string) $filters['keyword']);
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('description', 'LIKE', "%{$keyword}%")
                    ->orWhere('log_name', 'LIKE', "%{$keyword}%")
                    ->orWhere('event', 'LIKE', "%{$keyword}%")
                    ->orWhere('properties', 'LIKE', "%{$keyword}%");

                if (is_numeric($keyword)) {
                    $q->orWhere('subject_id', (int) $keyword);
                }
            });
        }

        return $query
            ->orderByDesc('id')
            ->paginate(max(1, min($perPage, 200)))
            ->withQueryString();
    }

    public function findOrFail(int $id): ActivityLog
    {
        return ActivityLog::with(['causer:id,name,email', 'subject'])->findOrFail($id);
    }

    public function forSubject(string $subjectType, int|string $subjectId, int $limit = 20): Collection
    {
        return ActivityLog::with(['causer:id,name,email'])
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function byBatch(string $batchUuid, ?int $excludeId = null): Collection
    {
        return ActivityLog::query()
            ->where('batch_uuid', $batchUuid)
            ->when($excludeId !== null, fn (Builder $q) => $q->where('id', '!=', $excludeId))
            ->orderBy('id')
            ->get();
    }

    public function filterOptions(): array
    {
        $logNames = ActivityLog::query()
            ->whereNotNull('log_name')
            ->where('log_name', '!=', '')
            ->distinct()
            ->orderBy('log_name')
            ->pluck('log_name');

        $events = ActivityLog::query()
            ->whereNotNull('event')
            ->where('event', '!=', '')
            ->distinct()
            ->orderBy('event')
            ->pluck('event');

        $users = User::query()
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return [
            'log_names' => $logNames,
            'events'    => $events,
            'users'     => $users,
        ];
    }

    public function prune(?int $olderThanDays = null, ?string $logName = null): int
    {
        $isUnfilteredDeleteAll = ($olderThanDays === null || $olderThanDays <= 0)
            && ($logName === null || $logName === '');

        if ($isUnfilteredDeleteAll) {
            $totalDeleted = ActivityLog::query()->count();
            if ($totalDeleted > 0) {
                // Hard-truncate table to physically reclaim InnoDB disk space and reset AUTO_INCREMENT.
                ActivityLog::query()->truncate();
            }

            return $totalDeleted;
        }

        $query = ActivityLog::query();

        if ($logName !== null && $logName !== '') {
            $query->where('log_name', $logName);
        }

        if ($olderThanDays !== null && $olderThanDays > 0) {
            $query->where('created_at', '<', now()->subDays($olderThanDays));
        }

        $totalDeleted = 0;

        do {
            $ids = (clone $query)->orderBy('id')->limit(2000)->pluck('id');
            if ($ids->isEmpty()) {
                break;
            }

            // Hard SQL DELETE directly on the activity_log table (no SoftDeletes).
            $totalDeleted += ActivityLog::query()->whereIn('id', $ids)->forceDelete();
        } while ($ids->count() === 2000);

        return $totalDeleted;
    }
}

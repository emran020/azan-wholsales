<?php

declare(strict_types=1);

namespace App\Http\Controllers\ActivityLog;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityLog\CleanActivityLogRequest;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ActivityLogCleanController extends Controller
{
    public function __construct(
        private readonly ActivityLogRepositoryInterface $activityLogs,
    ) {
        $this->middleware('role:SuperAdmin');
    }

    public function __invoke(CleanActivityLogRequest $request)
    {
        $olderThanDays = $request->olderThanDays();
        $logName = $request->targetLogName();

        $deletedCount = $this->activityLogs->prune($olderThanDays, $logName);

        $retentionLabel = $olderThanDays === null
            ? 'all logs'
            : "older than {$olderThanDays} day(s)";
        $moduleLabel = $logName ?? 'all modules';

        // Record cleanup audit in application log file so the activity_log database table stays truly clean/empty.
        Log::info('Activity logs hard-deleted from database', [
            'deleted_count'     => $deletedCount,
            'older_than_days'   => $olderThanDays,
            'target_module'     => $moduleLabel,
            'performed_by_id'   => $request->user()?->id,
            'performed_by_name' => $request->user()?->name,
            'ip'                => $request->ip(),
        ]);

        return redirect()
            ->route('admin.activity-logs.index')
            ->with('success', "Permanently deleted {$deletedCount} activity log record(s) from database ({$retentionLabel}, {$moduleLabel}).");
    }
}

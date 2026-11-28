<?php

declare(strict_types=1);

namespace App\Http\Controllers\ActivityLog;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Http\Request;

class ActivityLogShowController extends Controller
{
    public function __construct(
        private readonly ActivityLogRepositoryInterface $activityLogs,
    ) {
        $this->middleware('permission:activity-log-view|activity-log-list');
    }

    public function __invoke(Request $request, int $id)
    {
        $log = $this->activityLogs->findOrFail($id);

        $batchLogs = $log->batch_uuid
            ? $this->activityLogs->byBatch($log->batch_uuid, $log->id)
            : collect();

        if ($request->ajax() || $request->wantsJson()) {
            $html = view('admin.pages.activity-log.partials.detail-modal', [
                'log'       => $log,
                'batchLogs' => $batchLogs,
            ])->render();

            return response()->json(['html' => $html]);
        }

        return redirect()->route('admin.activity-logs.index', ['keyword' => $log->id]);
    }
}

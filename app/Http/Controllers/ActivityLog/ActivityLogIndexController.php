<?php

declare(strict_types=1);

namespace App\Http\Controllers\ActivityLog;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityLog\FilterActivityLogRequest;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;

class ActivityLogIndexController extends Controller
{
    public function __construct(
        private readonly ActivityLogRepositoryInterface $activityLogs,
    ) {
        $this->middleware('permission:activity-log-list');
    }

    public function __invoke(FilterActivityLogRequest $request)
    {
        $logs = $this->activityLogs->listing(
            filters: $request->filters(),
            perPage: $request->perPage(50),
        );

        $options = $this->activityLogs->filterOptions();

        return view('admin.pages.activity-log.index', [
            'logs'      => $logs,
            'logNames'  => $options['log_names'],
            'events'    => $options['events'],
            'users'     => $options['users'],
        ]);
    }
}
